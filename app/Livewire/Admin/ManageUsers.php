<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Hash;

#[Layout('layouts.app')]
class ManageUsers extends Component
{
    public $users = [];
    public $showModal = false;
    public $editMode = false;
    public $userId;

    public $form = [
        'name' => '',
        'email' => '',
        'password' => '',
        'role' => 'petugas',
    ];

    public $roles = ['admin', 'petugas', 'owner'];

    public function mount()
    {
        $this->loadUsers();
    }

    public function loadUsers()
    {
        $this->users = User::all()->toArray();
    }

    public function create()
    {
        $this->reset('form', 'userId', 'editMode');
        $this->form['role'] = 'petugas';
        $this->showModal = true;
    }

    public function edit($id)
    {
        $user = User::find($id);
        $this->userId = $id;
        $this->form = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => '',
            'role' => $user->role,
        ];
        $this->editMode = true;
        $this->showModal = true;
    }

    public function store()
    {
        if ($this->editMode) {
            $this->validate([
                'form.name' => 'required|string|max:255',
                'form.email' => 'required|email|unique:users,email,' . $this->userId,
                'form.role' => 'required|in:' . implode(',', $this->roles),
            ]);

            $user = User::find($this->userId);
            $user->update([
                'name' => $this->form['name'],
                'email' => $this->form['email'],
                'role' => $this->form['role'],
            ]);

            if ($this->form['password']) {
                $user->update(['password' => Hash::make($this->form['password'])]);
            }

            session()->flash('status', 'User berhasil diperbarui.');
        } else {
            $this->validate([
                'form.name' => 'required|string|max:255',
                'form.email' => 'required|email|unique:users,email',
                'form.password' => 'required|string|min:8',
                'form.role' => 'required|in:' . implode(',', $this->roles),
            ]);

            User::create([
                'name' => $this->form['name'],
                'email' => $this->form['email'],
                'password' => Hash::make($this->form['password']),
                'role' => $this->form['role'],
            ]);

            session()->flash('status', 'User berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->loadUsers();
    }

    public function delete($id)
    {
        User::destroy($id);
        session()->flash('status', 'User berhasil dihapus.');
        $this->loadUsers();
    }

    public function render()
    {
        return view('livewire.admin.manage-users');
    }
}
