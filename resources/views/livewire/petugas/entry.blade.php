<div class="flex flex-col gap-6 max-w-xl mx-auto mt-10 p-6 bg-white dark:bg-zinc-800 rounded-xl shadow-sm border border-zinc-200 dark:border-zinc-700">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Input Kendaraan Masuk</h2>
    </div>

    @if (session('status'))
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
            <span class="font-medium">Sukses!</span> {{ session('status') }}
        </div>
    @endif

    <form wire:submit="submit" class="flex flex-col gap-4">
        {{-- Plat Nomor --}}
        <flux:input 
            wire:model="plat_nomor" 
            label="Plat Nomor" 
            placeholder="B 1234 XYZ" 
            required
            autofocus 
        />

        {{-- Tipe Kendaraan --}}
        <flux:select wire:model="tipe_kendaraan_id" label="Tipe Kendaraan" placeholder="Pilih Tipe...">
            @foreach($tipes as $tipe)
                <flux:select.option value="{{ $tipe->id }}">{{ $tipe->nama_tipe }}</flux:select.option>
            @endforeach
        </flux:select>

        {{-- Zona --}}
        <flux:select wire:model="zona_id" label="Zona Parkir" placeholder="Pilih Zona...">
            @foreach($zonas as $zona)
                <flux:select.option value="{{ $zona->id }}">
                    {{ $zona->nama_zona }} (Sisa: {{ $zona->kapasitas - \App\Models\TransaksiParkir::where('zona_id', $zona->id)->whereNull('waktu_keluar')->count() }})
                </flux:select.option>
            @endforeach
        </flux:select>
        
        <div class="flex justify-end mt-4">
            <flux:button variant="primary" type="submit">Catat Masuk</flux:button>
        </div>
    </form>
</div>
