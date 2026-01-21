<?php

namespace App\Livewire\Admin;

use App\Models\ZonaParkir;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Flux\Flux;

#[Layout('layouts.app')]
class Zones extends Component
{
    public $zones;
    public $showModal = false;
    public $editMode = false;
    public $zonaId;
    
    public $form = [
        'nama_zona' => '',
        'lokasi' => '',
        'kapasitas' => '',
    ];

    public function mount()
    {
        $this->loadZones();
    }

    public function loadZones()
    {
        $this->zones = ZonaParkir::all();
    }

    public function create()
    {
        $this->reset('form', 'zonaId', 'editMode');
        $this->showModal = true;
    }

    public function edit($id)
    {
        $zona = ZonaParkir::find($id);
        $this->zonaId = $id;
        $this->form = [
            'nama_zona' => $zona->nama_zona,
            'lokasi' => $zona->lokasi,
            'kapasitas' => $zona->kapasitas,
        ];
        $this->editMode = true;
        $this->showModal = true;
    }

    public function store()
    {
        $this->validate([
            'form.nama_zona' => 'required',
            'form.lokasi' => 'required',
            'form.kapasitas' => 'required|integer',
        ]);

        if ($this->editMode) {
            $zona = ZonaParkir::find($this->zonaId);
            $zona->update($this->form);
            session()->flash('status', 'Zona berhasil diperbarui.');
        } else {
            ZonaParkir::create($this->form);
            session()->flash('status', 'Zona berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->loadZones();
    }

    public function delete($id)
    {
        ZonaParkir::destroy($id);
        session()->flash('status', 'Zona berhasil dihapus.');
        $this->loadZones();
    }

    public function render()
    {
        return view('livewire.admin.zones');
    }
}
