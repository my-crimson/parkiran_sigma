<?php

namespace App\Livewire\Admin;

use App\Models\TipeKendaraan;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class TipeKendaraans extends Component
{
    public $tipes = [];
    public $showModal = false;
    public $editMode = false;
    public $tipoId;

    public $form = [
        'nama_tipe' => '',
    ];

    public function mount()
    {
        $this->loadTipes();
    }

    public function loadTipes()
    {
        $this->tipes = TipeKendaraan::all()->toArray();
    }

    public function create()
    {
        $this->reset('form', 'tipoId', 'editMode');
        $this->showModal = true;
    }

    public function edit($id)
    {
        $tipe = TipeKendaraan::find($id);
        $this->tipoId = $id;
        $this->form = [
            'nama_tipe' => $tipe->nama_tipe,
        ];
        $this->editMode = true;
        $this->showModal = true;
    }

    public function store()
    {
        $this->validate([
            'form.nama_tipe' => 'required|string|max:255',
        ]);

        if ($this->editMode) {
            $tipe = TipeKendaraan::find($this->tipoId);
            $tipe->update($this->form);
            session()->flash('status', 'Tipe Kendaraan berhasil diperbarui.');
        } else {
            TipeKendaraan::create($this->form);
            session()->flash('status', 'Tipe Kendaraan berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->loadTipes();
    }

    public function delete($id)
    {
        TipeKendaraan::destroy($id);
        session()->flash('status', 'Tipe Kendaraan berhasil dihapus.');
        $this->loadTipes();
    }

    public function render()
    {
        return view('livewire.admin.tipe-kendaraans');
    }
}
