<?php

namespace App\Livewire\Petugas;

use App\Models\Kendaraan;
use App\Models\TipeKendaraan;
use App\Models\TransaksiParkir;
use App\Models\ZonaParkir;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Entry extends Component
{
    public $plat_nomor;
    public $tipe_kendaraan_id;
    public $zona_id;

    public $zonas;
    public $tipes;

    public function mount()
    {
        $this->zonas = ZonaParkir::all();
        $this->tipes = TipeKendaraan::all();
        
        // Default select if available
        if($this->tipes->isNotEmpty()) {
            $this->tipe_kendaraan_id = $this->tipes->first()->id;
        }
    }

    public function submit()
    {
        $this->validate([
            'plat_nomor' => 'required|string|max:15|uppercase',
            'tipe_kendaraan_id' => 'required|exists:tipe_kendaraans,id',
            'zona_id' => 'required|exists:zona_parkirs,id',
        ]);

        // Check availability strictly? Optional. For now, just logging.
        // Check if vehicle is already parked?
        $existing = Kendaraan::where('plat_nomor', $this->plat_nomor)
                    ->where('status', 'parkir')
                    ->first();
        
        if ($existing) {
            $this->addError('plat_nomor', 'Kendaraan ini sedang parkir statusnya.');
            return;
        }

        // Create or Update Kendaraan
        $kendaraan = Kendaraan::updateOrCreate(
            ['plat_nomor' => $this->plat_nomor],
            [
                'tipe_kendaraan_id' => $this->tipe_kendaraan_id,
                'status' => 'parkir'
            ]
        );

        // Create Transaction
        TransaksiParkir::create([
            'kendaraan_id' => $kendaraan->id,
            'zona_id' => $this->zona_id,
            'waktu_masuk' => now(),
        ]);

        session()->flash('status', 'Kendaraan Masuk Berhasil Dicatat: ' . $this->plat_nomor);
        $this->reset('plat_nomor');
    }

    public function render()
    {
        return view('livewire.petugas.entry');
    }
}
