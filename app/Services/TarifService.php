<?php

namespace App\Services;

use App\Models\TarifParkir;
use App\Models\Member;
use Carbon\Carbon;

class TarifService
{
    /**
     * Calculate parking fee based on duration and vehicle type
     */
    public function calculateFee(
        Carbon $entrytime,
        Carbon $exitTime,
        int $vehicleTypeId,
        string $platNomor = null
    ): array {
        $durationMinutes = $entrytime->diffInMinutes($exitTime);
        $durationHours = ceil($durationMinutes / 60);

        // Get Rate
        $tarif = TarifParkir::where('tipe_kendaraan_id', $vehicleTypeId)->first();
        $ratePerHour = $tarif?->harga_per_jam ?? 0;
        $discountPercent = $tarif?->diskon_member ?? 0;

        $grossTotal = $durationHours * $ratePerHour;

        // Check Member
        $isMember = $platNomor && Member::where('plat_nomor', $platNomor)
            ->where('berlaku_hingga', '>=', now()->format('Y-m-d'))
            ->exists();

        $discount = 0;
        if ($isMember) {
            $discount = $grossTotal * ($discountPercent / 100);
        }

        $netTotal = $grossTotal - $discount;

        return [
            'waktu_masuk' => $entrytime->format('H:i d/m/Y'),
            'waktu_keluar' => $exitTime->format('H:i d/m/Y'),
            'durasi_jam' => $durationHours,
            'durasi_menit' => $durationMinutes,
            'tarif_per_jam' => $ratePerHour,
            'is_member' => $isMember,
            'diskon_persen' => $discountPercent,
            'total_kotor' => $grossTotal,
            'diskon' => $discount,
            'total_bayar' => $netTotal
        ];
    }
}
