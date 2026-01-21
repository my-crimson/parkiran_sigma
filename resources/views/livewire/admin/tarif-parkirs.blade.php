<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Manajemen Tarif Parkir</h2>
        <flux:button variant="primary" wire:click="create" icon="plus">Tambah Tarif</flux:button>
    </div>

    @if (session('status'))
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
            <span class="font-medium">Sukses!</span> {{ session('status') }}
        </div>
    @endif

    <div class="overflow-hidden bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
        <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
            <thead class="bg-zinc-50 dark:bg-zinc-900">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Tipe Kendaraan</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Harga/Jam</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Diskon Member (%)</th>
                    <th scope="col" class="px-10 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-zinc-800 divide-y divide-zinc-200 dark:divide-zinc-700">
                @foreach($tarifs as $tarif)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-zinc-900 dark:text-white">{{ $tarif['tipe_kendaraan']['nama_tipe'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">Rp {{ number_format($tarif['harga_per_jam'], 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">{{ $tarif['diskon_member'] }}%</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex gap-2">
                                <flux:button size="sm" icon="pencil-square" wire:click="edit({{ $tarif['id'] }})" />
                                <flux:button size="sm" variant="danger" icon="trash" wire:click="delete({{ $tarif['id'] }})" wire:confirm="Yakin ingin menghapus?" />
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <flux:modal wire:model="showModal">
        <div class="min-w-[400px] flex flex-col gap-4">
            <h3 class="text-lg font-bold">{{ $editMode ? 'Edit Tarif' : 'Tambah Tarif' }}</h3>
            
            <flux:select wire:model="form.tipe_kendaraan_id" label="Tipe Kendaraan" placeholder="Pilih...">
                @foreach($tipes as $tipe)
                    <flux:select.option value="{{ $tipe->id }}">{{ $tipe->nama_tipe }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:input wire:model.number="form.harga_per_jam" label="Harga Per Jam" type="number" placeholder="0" />
            <flux:input wire:model.number="form.diskon_member" label="Diskon Member (%)" type="number" placeholder="0" min="0" max="100" />
            
            <div class="flex justify-end gap-2">
                <flux:button wire:click="$set('showModal', false)">Batal</flux:button>
                <flux:button variant="primary" wire:click="store">Simpan</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
