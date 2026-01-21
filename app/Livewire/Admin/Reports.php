<?php

namespace App\Livewire\Admin;

use App\Models\TransaksiParkir;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Carbon\Carbon;

#[Layout('layouts.app')]
class Reports extends Component
{
    public $filterFromDate;
    public $filterToDate;
    public $filterTipeKendaraan = '';
    public $filterZona = '';

    public $transactions = [];
    public $summary = [];

    public function mount()
    {
        $this->filterFromDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->filterToDate = Carbon::now()->format('Y-m-d');
        $this->loadData();
    }

    public function loadData()
    {
        $query = TransaksiParkir::whereNotNull('waktu_keluar')
            ->whereBetween('waktu_keluar', [$this->filterFromDate . ' 00:00:00', $this->filterToDate . ' 23:59:59']);

        if ($this->filterTipeKendaraan) {
            $query->whereHas('kendaraan', fn($q) => $q->where('tipe_kendaraan_id', $this->filterTipeKendaraan));
        }

        if ($this->filterZona) {
            $query->where('zona_id', $this->filterZona);
        }

        $this->transactions = $query->with(['kendaraan', 'zona'])->orderByDesc('waktu_keluar')->get();

        // Calculate summary
        $totalTransactions = $this->transactions->count();
        $totalRevenue = $this->transactions->sum('total_bayar');
        $avgDuration = $this->transactions->avg('durasi');

        $this->summary = [
            'total_transaksi' => $totalTransactions,
            'total_pendapatan' => $totalRevenue,
            'rata_rata_durasi_menit' => round($avgDuration ?? 0, 2),
        ];
    }

    public function exportPdf()
    {
        // TODO: Implement PDF export
        session()->flash('status', 'PDF export akan segera tersedia.');
    }

    public function render()
    {
        return view('livewire.admin.reports', [
            'tipeKendaraans' => \App\Models\TipeKendaraan::all(),
            'zonas' => \App\Models\ZonaParkir::all(),
        ]);
    }
}
