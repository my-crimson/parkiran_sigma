<?php

namespace App\Livewire;

use App\Models\TransaksiParkir;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Carbon\Carbon;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();

        // Redirect if owner
        if ($user->role === 'owner') {
            return redirect()->route('owner.dashboard');
        }

        $currentlyParked = TransaksiParkir::whereNull('waktu_keluar')->count();
        $todayRevenue = TransaksiParkir::whereDate('waktu_keluar', Carbon::today())->sum('total_bayar');
        $todayTransactions = TransaksiParkir::whereDate('waktu_masuk', Carbon::today())->count();
        
        $recentVehicles = TransaksiParkir::with(['kendaraan', 'zona'])
                            ->whereNull('waktu_keluar')
                            ->latest('waktu_masuk')
                            ->take(10)
                            ->get();

        return view('livewire.dashboard', [
            'currentlyParked' => $currentlyParked,
            'todayRevenue' => $todayRevenue,
            'todayTransactions' => $todayTransactions,
            'recentVehicles' => $recentVehicles,
        ]);
    }
}
