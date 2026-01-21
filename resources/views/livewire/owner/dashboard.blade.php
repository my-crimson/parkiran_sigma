<div class="flex flex-col gap-6">
    <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Dashboard Owner</h2>

    {{-- Stats Grid --}}
    <div class="grid gap-6 md:grid-cols-4">
        <div class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm">
            <h3 class="text-zinc-500 text-sm font-medium">Total Pendapatan</h3>
            <p class="text-3xl font-bold mt-2 text-red-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>

        <div class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm">
            <h3 class="text-zinc-500 text-sm font-medium">Pendapatan Bulan Ini</h3>
            <p class="text-3xl font-bold mt-2 text-red-600">Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}</p>
        </div>

        <div class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm">
            <h3 class="text-zinc-500 text-sm font-medium">Pendapatan Minggu Ini</h3>
            <p class="text-3xl font-bold mt-2 text-red-600">Rp {{ number_format($revenueThisWeek, 0, ',', '.') }}</p>
        </div>

        <div class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm">
            <h3 class="text-zinc-500 text-sm font-medium">Total Transaksi</h3>
            <p class="text-3xl font-bold mt-2 text-zinc-900 dark:text-white">{{ $totalTransactions }}</p>
        </div>
    </div>

    {{-- Occupancy Status --}}
    <div class="flex flex-col gap-4">
        <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Status Okupansi Zona</h3>
        
        <div class="grid gap-4 md:grid-cols-2">
            @foreach($occupancyData as $zona)
                <div class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="font-semibold text-zinc-900 dark:text-white">{{ $zona['nama_zona'] }}</h4>
                        <span class="text-2xl font-bold text-red-600">{{ round($zona['persentase']) }}%</span>
                    </div>
                    
                    <div class="w-full bg-zinc-200 dark:bg-zinc-700 rounded-full h-3">
                        <div class="bg-red-600 h-3 rounded-full" style="width: {{ $zona['persentase'] }}%"></div>
                    </div>
                    
                    <div class="grid grid-cols-3 gap-2 mt-3 text-sm">
                        <div>
                            <p class="text-zinc-500">Kapasitas</p>
                            <p class="font-bold text-zinc-900 dark:text-white">{{ $zona['kapasitas'] }}</p>
                        </div>
                        <div>
                            <p class="text-zinc-500">Terisi</p>
                            <p class="font-bold text-zinc-900 dark:text-white">{{ $zona['terisi'] }}</p>
                        </div>
                        <div>
                            <p class="text-zinc-500">Tersedia</p>
                            <p class="font-bold text-green-600">{{ $zona['tersedia'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Recent Transactions --}}
    <div class="flex flex-col gap-4">
        <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Transaksi Terbaru</h3>
        
        <div class="overflow-hidden bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
            <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                <thead class="bg-zinc-50 dark:bg-zinc-900">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Plat Nomor</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Zona</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Durasi</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Total Bayar</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Jam Keluar</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-zinc-800 divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($recentTransactions as $trx)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-zinc-900 dark:text-white">{{ $trx->kendaraan->plat_nomor }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">{{ $trx->zona->nama_zona }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">{{ $trx->durasi }} menit</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-zinc-900 dark:text-white">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">{{ $trx->waktu_keluar->format('H:i d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-zinc-500">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
