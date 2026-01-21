<div class="flex flex-col gap-6 max-w-xl mx-auto mt-10 p-6 bg-white dark:bg-zinc-800 rounded-xl shadow-sm border border-zinc-200 dark:border-zinc-700">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Proses Kendaraan Keluar</h2>
    </div>

    @if (session('status'))
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
            <span class="font-medium">Sukses!</span> {{ session('status') }}
        </div>
    @endif

    <form wire:submit="search" class="flex gap-2">
        <flux:input 
            wire:model="search_plat" 
            placeholder="Cari Plat Nomor..." 
            class="flex-1"
        />
        <flux:button type="submit" icon="magnifying-glass">Cari</flux:button>
    </form>
    @error('search_plat') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

    @if($transaction)
        <div class="border-t pt-4 border-zinc-200 dark:border-zinc-700 flex flex-col gap-3">
            <h3 class="font-semibold text-lg">Rincian Pembayaran</h3>
            
            <div class="grid grid-cols-2 gap-2 text-sm">
                <span class="text-zinc-500">Plat Nomor:</span>
                <span class="font-medium">{{ $transaction->kendaraan->plat_nomor }}</span>

                <span class="text-zinc-500">Tipe:</span>
                <span class="font-medium">{{ $transaction->kendaraan->tipeKendaraan->nama_tipe }}</span>

                <span class="text-zinc-500">Waktu Masuk:</span>
                <span>{{ $fee_details['waktu_masuk'] }}</span>

                <span class="text-zinc-500">Waktu Keluar:</span>
                <span>{{ $fee_details['waktu_keluar'] }}</span>

                <span class="text-zinc-500">Durasi:</span>
                <span>{{ $fee_details['durasi_jam'] }} Jam</span>

                <span class="text-zinc-500">Status Member:</span>
                <span class="{{ $fee_details['is_member'] ? 'text-green-600 font-bold' : 'text-zinc-400' }}">
                    {{ $fee_details['is_member'] ? 'YA' : 'TIDAK' }}
                </span>

                <span class="text-zinc-500">Total Tagihan:</span>
                <span class="text-xl font-bold text-red-600">Rp {{ number_format($fee_details['total_bayar'], 0, ',', '.') }}</span>
            </div>

            <flux:select wire:model="payment_method" label="Metode Pembayaran">
                <flux:select.option value="cash">Tunai</flux:select.option>
                <flux:select.option value="qris">QRIS</flux:option>
                <flux:select.option value="debit">Debit</flux:select.option>
            </flux:select>

            <flux:button wire:click="processExit" variant="primary" class="w-full mt-2">
                Bayar & Keluar
            </flux:button>
        </div>
    @endif
</div>
