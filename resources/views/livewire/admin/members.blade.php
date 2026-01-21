<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Manajemen Member</h2>
        <flux:button variant="primary" wire:click="create" icon="plus">Tambah Member</flux:button>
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
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Nama</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Plat Nomor</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Berlaku Hingga</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-10 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-zinc-800 divide-y divide-zinc-200 dark:divide-zinc-700">
                @foreach($members as $member)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-zinc-900 dark:text-white">{{ $member['nama'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">{{ $member['plat_nomor'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">{{ \Carbon\Carbon::parse($member['berlaku_hingga'])->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if(\Carbon\Carbon::parse($member['berlaku_hingga'])->isFuture())
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Aktif</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">Expired</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex gap-2">
                                <flux:button size="sm" icon="pencil-square" wire:click="edit({{ $member['id'] }})" />
                                <flux:button size="sm" variant="danger" icon="trash" wire:click="delete({{ $member['id'] }})" wire:confirm="Yakin ingin menghapus?" />
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <flux:modal wire:model="showModal">
        <div class="min-w-[400px] flex flex-col gap-4">
            <h3 class="text-lg font-bold">{{ $editMode ? 'Edit Member' : 'Tambah Member' }}</h3>
            
            <flux:input wire:model="form.nama" label="Nama" placeholder="Contoh: John Doe" />
            <flux:input wire:model="form.plat_nomor" label="Plat Nomor" placeholder="B 1234 ABC" />
            <flux:input wire:model="form.berlaku_hingga" label="Berlaku Hingga" type="date" />
            
            <div class="flex justify-end gap-2">
                <flux:button wire:click="$set('showModal', false)">Batal</flux:button>
                <flux:button variant="primary" wire:click="store">Simpan</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
