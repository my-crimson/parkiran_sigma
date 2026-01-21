<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
})->name('home');

Route::get('/dashboard', \App\Livewire\Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Petugas Routes
Route::get('/petugas/entry', \App\Livewire\Petugas\Entry::class)->middleware(['auth'])->name('petugas.entry');
Route::get('/petugas/exit', \App\Livewire\Petugas\ExitPage::class)->middleware(['auth'])->name('petugas.exit');

// Admin Routes
Route::middleware(['auth', \App\Http\Middleware\AdminOnly::class])->prefix('admin')->group(function () {
    Route::get('/zones', \App\Livewire\Admin\Zones::class)->name('admin.zones');
    Route::get('/tipe-kendaraans', \App\Livewire\Admin\TipeKendaraans::class)->name('admin.tipe-kendaraans');
    Route::get('/tarif-parkirs', \App\Livewire\Admin\TarifParkirs::class)->name('admin.tarif-parkirs');
    Route::get('/members', \App\Livewire\Admin\Members::class)->name('admin.members');
    Route::get('/users', \App\Livewire\Admin\ManageUsers::class)->name('admin.users');
    Route::get('/reports', \App\Livewire\Admin\Reports::class)->name('admin.reports');
});

// Owner Routes
Route::get('/owner/dashboard', \App\Livewire\Owner\Dashboard::class)->middleware(['auth'])->name('owner.dashboard');

require __DIR__.'/settings.php';
