<?php

namespace App\Livewire\Admin;

use App\Models\TarifParkir;
use App\Models\TipeKendaraan;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class TarifParkirs extends Component
{
    public $tarifs = [];
    public $tipes = [];
    public $showModal = false;
    public $editMode = false;
    public $tarifId;

    public $form = [
        'tipe_kendaraan_id' => '',
        'harga_per_jam' => '',
        'diskon_member' => '',
    ];

    public function mount()
    {
        $this->tipes = TipeKendaraan::all();
        $this->loadTarifs();
    }

    public function loadTarifs()
    {
        $this->tarifs = TarifParkir::with('tipeKendaraan')->get()->toArray();
    }

    public function create()
    {
        $this->reset('form', 'tarifId', 'editMode');
        $this->showModal = true;
    }

    public function edit($id)
    {
        $tarif = TarifParkir::find($id);
        $this->tarifId = $id;
        $this->form = [
            'tipe_kendaraan_id' => $tarif->tipe_kendaraan_id,
            'harga_per_jam' => $tarif->harga_per_jam,
            'diskon_member' => $tarif->diskon_member,
        ];
        $this->editMode = true;
        $this->showModal = true;
    }

    public function store()
    {
        $this->validate([
            'form.tipe_kendaraan_id' => 'required|exists:tipe_kendaraans,id',
            'form.harga_per_jam' => 'required|numeric|min:0',
            'form.diskon_member' => 'required|numeric|min:0|max:100',
        ]);

        if ($this->editMode) {
            $tarif = TarifParkir::find($this->tarifId);
            $tarif->update($this->form);
            session()->flash('status', 'Tarif berhasil diperbarui.');
        } else {
            TarifParkir::create($this->form);
            session()->flash('status', 'Tarif berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->loadTarifs();
    }

    public function delete($id)
    {
        TarifParkir::destroy($id);
        session()->flash('status', 'Tarif berhasil dihapus.');
        $this->loadTarifs();
    }

    public function render()
    {
        return view('livewire.admin.tarif-parkirs');
    }
}
