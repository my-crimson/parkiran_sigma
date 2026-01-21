<?php

namespace App\Livewire\Petugas;

use App\Models\Kendaraan;
use App\Models\Member;
use App\Models\TarifParkir;
use App\Models\TransaksiParkir;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Carbon\Carbon;

#[Layout('layouts.app')]
class ExitPage extends Component
{
    public $search_plat;
    public $transaction;
    public $fee_details = [];
    public $payment_method = 'cash';

    public function search()
    {
        $this->validate([
            'search_plat' => 'required|string',
        ]);

        // Find active transaction for this car
        $kendaraan = Kendaraan::where('plat_nomor', $this->search_plat)->first();
        
        if (!$kendaraan) {
            $this->addError('search_plat', 'Kendaraan tidak ditemukan.');
            $this->transaction = null;
            return;
        }

        $trx = TransaksiParkir::where('kendaraan_id', $kendaraan->id)
                ->whereNull('waktu_keluar')
                ->latest()
                ->first();

        if (!$trx) {
            $this->addError('search_plat', 'Kendaraan tidak sedang parkir (atau sudah keluar).');
            $this->transaction = null;
            return;
        }

        $this->transaction = $trx;
        $this->calculateFee($trx);
    }

    public function calculateFee($trx)
    {
        $start = Carbon::parse($trx->waktu_masuk);
        $end = now();
        $durationMinutes = $start->diffInMinutes($end);
        $durationHours = ceil($durationMinutes / 60);

        // Get Rate
        $tarif = TarifParkir::where('tipe_kendaraan_id', $trx->kendaraan->tipe_kendaraan_id)->first();
        $ratePerHour = $tarif ? $tarif->harga_per_jam : 0;
        $discountPercent = $tarif ? $tarif->diskon_member : 0;

        $grossTotal = $durationHours * $ratePerHour;
        
        // Check Member
        $isMember = Member::where('plat_nomor', $trx->kendaraan->plat_nomor)
                    ->where('berlaku_hingga', '>=', now()->format('Y-m-d'))
                    ->exists();

        $discount = 0;
        if ($isMember) {
             // Assuming discount_member is percentage in DB based on seeding (10 -> 10%)
             // Or if it's amount. Seeder said '10'. Let's assume percentage.
             $discount = $grossTotal * ($discountPercent / 100);
        }

        $netTotal = $grossTotal - $discount;

        $this->fee_details = [
            'waktu_masuk' => $start->format('H:i d/m/Y'),
            'waktu_keluar' => $end->format('H:i d/m/Y'),
            'durasi_jam' => $durationHours,
            'tarif_per_jam' => $ratePerHour,
            'is_member' => $isMember,
            'diskon' => $discount,
            'total_bayar' => $netTotal
        ];
    }

    public function processExit()
    {
        if (!$this->transaction) return;

        $trx = $this->transaction;
        
        $trx->update([
            'waktu_keluar' => now(),
            'durasi' => $this->fee_details['durasi_jam'] * 60, // save minutes
            'total_bayar' => $this->fee_details['total_bayar'],
            'metode_pembayaran' => $this->payment_method,
        ]);

        $trx->kendaraan->update(['status' => 'keluar']);

        session()->flash('status', 'Transaksi Selesai. Total: Rp ' . number_format($this->fee_details['total_bayar']));
        
        $this->reset(['search_plat', 'transaction', 'fee_details']);
    }

    public function render()
    {
        return view('livewire.petugas.exit');
    }
}
