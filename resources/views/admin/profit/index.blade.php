{{-- PRK-132: Halaman laporan laba (laba kotor & laba bersih) dengan filter periode. --}}
@php
    $rp = fn ($n) => ($n < 0 ? '-Rp ' : 'Rp ') . number_format(abs($n), 0, ',', '.');
@endphp

<x-layouts.dashboard :nav="\App\Support\Navigation::admin()" role-label="Admin"
    title="Laporan Laba" :subtitle="'Laba kotor dan laba bersih · ' . $periodLabel">

    <div class="w-full space-y-4">

        {{-- Peringatan verifikasi HPP (PRK-129) --}}
        @if ($costIssues->isNotEmpty())
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
                <div class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-500 text-white">
                        <i class="bi bi-exclamation-lg"></i>
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="text-sm font-bold text-amber-900">{{ $costIssues->count() }} produk perlu dicek HPP-nya</div>
                        <p class="text-xs text-amber-800">Laba kurang akurat jika HPP belum diisi atau tidak masuk akal.</p>
                        <ul class="mt-2 space-y-0.5 text-xs text-amber-900">
                            @foreach ($costIssues as $row)
                                <li>
                                    <a href="{{ route('admin.products.edit', $row['product']) }}" class="font-semibold underline">{{ $row['product']->name }}</a>
                                    · {{ $row['issue'] }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Filter periode --}}
        <div class="card-soft space-y-4 p-5">
            <div class="inline-flex flex-wrap rounded-xl border border-matcha-200 bg-white p-1">
                @foreach ($periods as $key => $label)
                    @if ($key !== 'custom')
                        <a href="{{ route('admin.profit.index', ['period' => $key]) }}"
                            class="rounded-lg px-4 py-1.5 text-sm font-semibold no-underline transition {{ $period === $key ? 'bg-matcha-700 text-white' : 'text-matcha-800 hover:bg-matcha-100' }}">
                            {{ $label }}
                        </a>
                    @endif
                @endforeach
            </div>

            <form action="{{ route('admin.profit.index') }}" method="GET" class="flex flex-wrap items-end gap-3">
                <input type="hidden" name="period" value="custom">
                <div>
                    <label for="start" class="mb-1 block text-sm font-semibold text-matcha-800">Dari Tanggal</label>
                    <input type="date" id="start" name="start" value="{{ $start }}" required
                        class="rounded-xl border border-matcha-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="end" class="mb-1 block text-sm font-semibold text-matcha-800">Sampai Tanggal</label>
                    <input type="date" id="end" name="end" value="{{ $end }}" required
                        class="rounded-xl border border-matcha-200 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="btn-matcha !py-2">
                    <i class="bi bi-search"></i> Tampilkan
                </button>
            </form>
        </div>

        {{-- Ringkasan --}}
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card label="Penjualan Bersih" :value="$rp($report['net_sales'])"
                :note="number_format($report['units'], 0, ',', '.') . ' item terjual'" icon="bi-cash-stack" />
            <x-stat-card label="Total HPP" :value="$rp($report['cogs'])"
                note="Harga pokok penjualan" tone="muted" icon="bi-box-seam" />
            <x-stat-card label="Laba Kotor" :value="$rp($report['gross_profit'])"
                :note="'Margin ' . $report['gross_margin'] . '%'" :tone="$report['gross_profit'] < 0 ? 'warn' : 'up'" icon="bi-graph-up-arrow" />
            <x-stat-card label="Laba Bersih" :value="$rp($report['net_profit'])"
                :note="'Margin ' . $report['net_margin'] . '%'" :tone="$report['net_profit'] < 0 ? 'warn' : 'up'" icon="bi-wallet2" />
        </div>

        {{-- Perhitungan laba --}}
        <div class="card-soft p-5">
            <x-section-title title="Perhitungan Laba"
                desc="Hanya pesanan berstatus Selesai. Ongkir tidak dihitung sebagai penjualan." />

            <div class="overflow-x-auto">
                <table class="table-matcha">
                    <tbody>
                        <tr>
                            <td>Penjualan produk</td>
                            <td class="text-right">{{ $rp($report['gross_sales']) }}</td>
                        </tr>
                        @if ($report['discount'] > 0)
                            <tr>
                                <td>Diskon</td>
                                <td class="text-right">- {{ $rp($report['discount']) }}</td>
                            </tr>
                        @endif
                        <tr class="font-semibold">
                            <td>Penjualan bersih</td>
                            <td class="text-right">{{ $rp($report['net_sales']) }}</td>
                        </tr>
                        <tr>
                            <td>HPP (harga modal saat pesanan dibuat)</td>
                            <td class="text-right">- {{ $rp($report['cogs']) }}</td>
                        </tr>
                        <tr class="font-bold text-matcha-900">
                            <td>Laba kotor</td>
                            <td class="text-right">{{ $rp($report['gross_profit']) }}</td>
                        </tr>
                        <tr>
                            <td>Biaya operasional (pengeluaran)</td>
                            <td class="text-right">- {{ $rp($report['operating_expenses']) }}</td>
                        </tr>
                        <tr class="font-bold text-matcha-900">
                            <td>Laba bersih</td>
                            <td class="text-right">{{ $rp($report['net_profit']) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if ($report['excluded_expenses'] > 0)
                <p class="mt-3 text-xs text-stone-500">
                    Pengeluaran kategori {{ implode(', ', $excludedCategories) }} sebesar {{ $rp($report['excluded_expenses']) }}
                    tidak dikurangkan lagi karena sudah tercermin di HPP.
                </p>
            @endif
        </div>

        {{-- Laba per produk --}}
        <div class="card-soft p-5">
            <x-section-title title="Laba per Produk" desc="Diurutkan dari laba kotor terbesar." />

            <div class="overflow-x-auto">
                <table class="table-matcha">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Terjual</th>
                            <th>Penjualan</th>
                            <th>HPP</th>
                            <th>Laba Kotor</th>
                            <th>Margin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($report['products'] as $row)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="h-11 w-11 shrink-0 overflow-hidden rounded-xl border border-matcha-100 bg-matcha-50">
                                            <x-drink-image :src="$row->image_url ?? null" :alt="$row->name" :rounded="false" />
                                        </div>
                                        <span class="font-semibold text-matcha-900">{{ $row->name }}</span>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap">{{ number_format($row->units, 0, ',', '.') }} item</td>
                                <td class="whitespace-nowrap">{{ $rp($row->revenue) }}</td>
                                <td class="whitespace-nowrap">{{ $rp($row->cogs) }}</td>
                                <td class="whitespace-nowrap font-semibold {{ $row->profit < 0 ? 'text-red-600' : '' }}">{{ $rp($row->profit) }}</td>
                                <td class="whitespace-nowrap">{{ $row->margin }}%</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-stone-400">Belum ada penjualan selesai pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Biaya operasional per kategori --}}
        <div class="card-soft p-5">
            <x-section-title title="Biaya Operasional" desc="Pengeluaran pada periode terpilih, per kategori." />

            <div class="overflow-x-auto">
                <table class="table-matcha">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Jumlah Catatan</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($report['expenses'] as $row)
                            <tr>
                                <td class="font-semibold text-matcha-900">{{ $row->category }}</td>
                                <td>{{ $row->count }}</td>
                                <td class="whitespace-nowrap">{{ $rp($row->total) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 text-center text-stone-400">Belum ada pengeluaran pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-layouts.dashboard>
