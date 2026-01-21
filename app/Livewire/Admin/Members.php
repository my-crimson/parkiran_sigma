<?php

namespace App\Livewire\Admin;

use App\Models\Member;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Members extends Component
{
    public $members = [];
    public $showModal = false;
    public $editMode = false;
    public $memberId;

    public $form = [
        'nama' => '',
        'plat_nomor' => '',
        'berlaku_hingga' => '',
    ];

    public function mount()
    {
        $this->loadMembers();
    }

    public function loadMembers()
    {
        $this->members = Member::all()->toArray();
    }

    public function create()
    {
        $this->reset('form', 'memberId', 'editMode');
        $this->showModal = true;
    }

    public function edit($id)
    {
        $member = Member::find($id);
        $this->memberId = $id;
        $this->form = [
            'nama' => $member->nama,
            'plat_nomor' => $member->plat_nomor,
            'berlaku_hingga' => $member->berlaku_hingga,
        ];
        $this->editMode = true;
        $this->showModal = true;
    }

    public function store()
    {
        $this->validate([
            'form.nama' => 'required|string|max:255',
            'form.plat_nomor' => 'required|string|max:15|uppercase',
            'form.berlaku_hingga' => 'required|date',
        ]);

        if ($this->editMode) {
            $member = Member::find($this->memberId);
            $member->update($this->form);
            session()->flash('status', 'Member berhasil diperbarui.');
        } else {
            Member::create($this->form);
            session()->flash('status', 'Member berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->loadMembers();
    }

    public function delete($id)
    {
        Member::destroy($id);
        session()->flash('status', 'Member berhasil dihapus.');
        $this->loadMembers();
    }

    public function render()
    {
        return view('livewire.admin.members');
    }
}
