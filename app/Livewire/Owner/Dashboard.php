<?php

namespace App\Livewire\Owner;

use App\Models\TransaksiParkir;
use App\Models\ZonaParkir;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Carbon\Carbon;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public $totalRevenue = 0;
    public $revenueThisMonth = 0;
    public $revenueThisWeek = 0;
    public $totalTransactions = 0;

    public $occupancyData = [];
    public $recentTransactions = [];

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        // Total revenue
        $this->totalRevenue = TransaksiParkir::whereNotNull('waktu_keluar')->sum('total_bayar');

        // This month revenue
        $this->revenueThisMonth = TransaksiParkir::whereNotNull('waktu_keluar')
            ->whereBetween('waktu_keluar', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth(),
            ])->sum('total_bayar');

        // This week revenue
        $this->revenueThisWeek = TransaksiParkir::whereNotNull('waktu_keluar')
            ->whereBetween('waktu_keluar', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek(),
            ])->sum('total_bayar');

        // Total transactions
        $this->totalTransactions = TransaksiParkir::whereNotNull('waktu_keluar')->count();

        // Occupancy per zone
        $this->occupancyData = ZonaParkir::all()->map(function ($zona) {
            $terisi = TransaksiParkir::where('zona_id', $zona->id)->whereNull('waktu_keluar')->count();
            return [
                'nama_zona' => $zona->nama_zona,
                'kapasitas' => $zona->kapasitas,
                'terisi' => $terisi,
                'tersedia' => max(0, $zona->kapasitas - $terisi),
                'persentase' => $zona->kapasitas > 0 ? ($terisi / $zona->kapasitas) * 100 : 0,
            ];
        });

        // Recent transactions
        $this->recentTransactions = TransaksiParkir::whereNotNull('waktu_keluar')
            ->with(['kendaraan', 'zona'])
            ->orderByDesc('waktu_keluar')
            ->limit(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.owner.dashboard');
    }
}
