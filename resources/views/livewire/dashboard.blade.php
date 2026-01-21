<div class="flex flex-col gap-6">
    <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Dashboard {{ ucfirst(auth()->user()->role) }}</h2>

    {{-- Stats Grid --}}
    <div class="grid gap-6 md:grid-cols-3">
        <div class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm">
            <h3 class="text-zinc-500 text-sm font-medium">Kendaraan Sedang Parkir</h3>
            <p class="text-3xl font-bold mt-2 text-zinc-900 dark:text-white">{{ $currentlyParked }}</p>
        </div>

        <div class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm">
            <h3 class="text-zinc-500 text-sm font-medium">Transaksi Hari Ini</h3>
            <p class="text-3xl font-bold mt-2 text-zinc-900 dark:text-white">{{ $todayTransactions }}</p>
        </div>

        <div class="p-6 bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-sm">
            <h3 class="text-zinc-500 text-sm font-medium">Pendapatan Hari Ini</h3>
            <p class="text-3xl font-bold mt-2 text-red-600">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Tracking List --}}
    <div class="flex flex-col gap-4">
        <h3 class="text-lg font-bold text-zinc-900 dark:text-white">Kendaraan Sedang Parkir (Terbaru)</h3>
        
        <div class="overflow-hidden bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
            <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                <thead class="bg-zinc-50 dark:bg-zinc-900">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Plat Nomor</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Zona</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Waktu Masuk</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase tracking-wider">Durasi (Est)</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-zinc-800 divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($recentVehicles as $trx)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-zinc-900 dark:text-white">{{ $trx->kendaraan->plat_nomor }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                    {{ $trx->zona->nama_zona }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">{{ $trx->waktu_masuk->format('H:i d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500">
                                {{ $trx->waktu_masuk->diffForHumans(null, true) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-zinc-500">Belum ada kendaraan parkir saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
