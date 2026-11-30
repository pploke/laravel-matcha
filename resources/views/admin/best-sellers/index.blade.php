{{-- PRK-126 + PRK-127: Halaman produk terlaris dengan filter periode. --}}
<x-layouts.dashboard :nav="\App\Support\Navigation::admin()" role-label="Admin"
    title="Produk Terlaris" :subtitle="'Peringkat produk berdasarkan jumlah terjual · ' . $periodLabel">

    <div class="w-full space-y-4">

        {{-- Filter periode (PRK-127) --}}
        <div class="card-soft space-y-4 p-5">
            <div class="inline-flex flex-wrap rounded-xl border border-matcha-200 bg-white p-1">
                @foreach ($periods as $key => $label)
                    @if ($key !== 'custom')
                        <a href="{{ route('admin.best-sellers.index', ['period' => $key]) }}"
                            class="rounded-lg px-4 py-1.5 text-sm font-semibold no-underline transition {{ $period === $key ? 'bg-matcha-700 text-white' : 'text-matcha-800 hover:bg-matcha-100' }}">
                            {{ $label }}
                        </a>
                    @endif
                @endforeach
            </div>

            <form action="{{ route('admin.best-sellers.index') }}" method="GET" class="flex flex-wrap items-end gap-3">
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
            <x-stat-card label="Produk Terlaris"
                :value="$summary['top']->name ?? '-'"
                :note="$summary['top'] ? number_format($summary['top']->total_sold, 0, ',', '.') . ' terjual' : null"
                icon="bi-trophy" />

            <x-stat-card label="Total Item Terjual"
                :value="number_format($summary['units'], 0, ',', '.')"
                note="Semua produk" icon="bi-box-seam" />

            <x-stat-card label="Jenis Produk Terjual"
                :value="$summary['products']"
                note="Produk berbeda" icon="bi-grid" />

            <x-stat-card label="Total Pendapatan"
                :value="'Rp ' . number_format($summary['revenue'], 0, ',', '.')"
                note="Pesanan selesai" icon="bi-cash-stack" />
        </div>

        {{-- Tabel peringkat (PRK-125) --}}
        <div class="card-soft p-5">
            <x-section-title title="Peringkat Produk Terlaris"
                desc="Diurutkan dari jumlah terjual terbanyak. Hanya pesanan berstatus Selesai yang dihitung." />

            <div class="overflow-x-auto">
                <table class="table-matcha">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Produk</th>
                            <th>Jumlah Terjual</th>
                            <th>Jumlah Pesanan</th>
                            <th>Pendapatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($products as $i => $row)
                            @php($rank = $products->firstItem() + $i)
                            <tr>
                                <td class="whitespace-nowrap">
                                    @if ($rank <= 3)
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-matcha-700 text-xs font-bold text-white">{{ $rank }}</span>
                                    @else
                                        <span class="pl-2 font-semibold text-stone-500">{{ $rank }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="h-11 w-11 shrink-0 overflow-hidden rounded-xl border border-matcha-100 bg-matcha-50">
                                            <x-drink-image :src="$row->image_url ?? null" :alt="$row->name" :rounded="false" />
                                        </div>
                                        <span class="font-semibold text-matcha-900">{{ $row->name }}</span>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap font-semibold">{{ number_format($row->total_sold, 0, ',', '.') }} item</td>
                                <td class="whitespace-nowrap">{{ number_format($row->order_count, 0, ',', '.') }} pesanan</td>
                                <td class="whitespace-nowrap">Rp {{ number_format($row->revenue, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-stone-400">
                                    Belum ada produk terjual pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $products->links() }}</div>
        </div>

    </div>
</x-layouts.dashboard>
