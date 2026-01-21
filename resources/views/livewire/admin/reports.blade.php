<div class="flex flex-col gap-6">
    <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Laporan Parkir</h2>

    {{-- Filter Section --}}
    <div class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
        <div class="grid gap-4 md:grid-cols-4">
            <flux:input wire:model="filterFromDate" label="Dari Tanggal" type="date" />
            <flux:input wire:model="filterToDate" label="Hingga Tanggal" type="date" />
            
            <flux:select wire:model="filterTipeKendaraan" label="Tipe Kendaraan">
                <flux:select.option value="">Semua</flux:select.option>
                @foreach($tipeKendaraans as $tipe)
                    <flux:select.option value="{{ $tipe->id }}">{{ $tipe->nama_tipe }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model="filterZona" label="Zona">
                <flux:select.option value="">Semua</flux:select.option>
                @foreach($zonas as $zona)
                    <flux:select.option value="{{ $zona->id }}">{{ $zona->nama_zona }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <div class="flex gap-2 mt-4">
            <flux:button wire:click="loadData" variant="primary">Filter</flux:button>
            <flux:button wire:click="exportPdf" icon="document-text">Export PDF</flux:button>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid gap-6 md:grid-cols-3">
        <div class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
            <h3 class="text-zinc-500 text-sm font-medium">Total Transaksi</h3>
            <p class="text-3xl font-bold mt-2 text-zinc-900 dark:text-white">{{ $summary['total_transaksi'] ?? 0 }}</p>
        </div>

        <div class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
            <h3 class="text-zinc-500 text-sm font-medium">Total Pendapatan</h3>
            <p class="text-3xl font-bold mt-2 text-red-600">Rp {{ number_format($summary['total_pendapatan'] ?? 0, 0, ',', '.') }}</p>
        </div>

        <div class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
            <h3 class="text-zinc-500 text-sm font-medium">Rata-rata Durasi</h3>
            <p class="text-3xl font-bold mt-2 text-zinc-900 dark:text-white">{{ $summary['rata_rata_durasi_menit'] ?? 0 }} menit</p>
        </div>
    </div>

    {{-- Transactions Table --}}
    <div class="overflow-hidden bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
        <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
            <thead class="bg-zinc-50 dark:bg-zinc-900">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Plat Nomor</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Zona</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Waktu Masuk</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Waktu Keluar</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Durasi</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Total Bayar</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Metode</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-zinc-800 divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse($transactions as $trx)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-zinc-900 dark:text-white">{{ $trx->kendaraan->plat_nomor }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">{{ $trx->zona->nama_zona }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">{{ $trx->waktu_masuk->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">{{ $trx->waktu_keluar->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">{{ $trx->durasi }} menit</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-zinc-900 dark:text-white">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">{{ ucfirst($trx->metode_pembayaran) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-sm text-zinc-500">Belum ada transaksi ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
