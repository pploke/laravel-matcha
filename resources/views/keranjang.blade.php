<x-layouts.dashboard :nav="\App\Support\Navigation::konsumen()" role-label="Konsumen"
    title="Keranjang Belanja" subtitle="Periksa pilihan menu sebelum melanjutkan pembayaran">
    @php $totalQty = collect($rows ?? [])->sum('qty'); @endphp
    <div class="w-full">
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="card-soft p-5 sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold text-matcha-900">Keranjang Saya</h2>
                            <p class="text-xs text-stone-500">Ubah jumlah atau hapus menu sebelum melanjutkan pembayaran.</p>
                        </div>
                        @if (! empty($rows))
                            <span class="shrink-0 rounded-full bg-matcha-100 px-3 py-1 text-xs font-bold text-matcha-800">{{ $totalQty }} item</span>
                        @endif
                    </div>

                    @if (empty($rows))
                        <div class="py-14 text-center">
                            <i class="bi bi-bag text-4xl text-matcha-300"></i>
                            <p class="mt-2 text-sm text-stone-500">Keranjang kamu masih kosong.</p>
                            <a href="{{ route('katalog.index') }}" class="btn-matcha mt-4 no-underline">Lihat Katalog Menu</a>
                        </div>
                    @else
                        {{-- Daftar menu. Pembatas antar-pesanan disisipkan JS (data-order-items). --}}
                        <ul data-order-items data-order-page="cart" class="mt-4 space-y-3">
                            @foreach ($rows as $row)
                                <li data-order-row data-row-id="{{ $row['row_id'] }}"
                                    class="flex flex-wrap items-center gap-4 rounded-2xl border border-dashed border-matcha-300 bg-white p-3 sm:flex-nowrap">
                                    <div class="h-16 w-16 shrink-0 overflow-hidden rounded-full ring-2 ring-matcha-100">
                                        <x-drink-image :src="$row['image']" :tone="$row['tone']" :alt="$row['name']" :rounded="false" />
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="truncate text-sm font-bold text-matcha-900">{{ $row['name'] }}</div>
                                        <div class="text-xs text-stone-500">
                                            {{ $row['variant_name'] ?? 'Tanpa varian' }} • Manis {{ $row['sweet'] }}@if (! empty($row['note'])) • {{ $row['note'] }}@endif
                                            @if ($row['stock'] !== null) • Stok {{ $row['stock'] }}@endif
                                        </div>
                                        <div class="mt-1 text-sm font-extrabold text-matcha-700">Rp {{ number_format((int) $row['unit_price'], 0, ',', '.') }}</div>
                                    </div>

                                    {{-- Stepper jumlah (mengirim PATCH ke cart.update) --}}
                                    <form method="POST" action="{{ route('cart.update', $row['row_id']) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="qty" value="{{ $row['qty'] }}">
                                        <button type="button" aria-label="Kurangi" data-qty-step="-1" @disabled($row['qty'] <= 1)
                                            class="flex h-7 w-7 items-center justify-center rounded-full bg-matcha-100 text-matcha-800 transition hover:bg-matcha-200 disabled:cursor-not-allowed disabled:opacity-40">
                                            <i class="bi bi-dash text-sm"></i>
                                        </button>
                                        <span class="w-5 text-center text-sm font-bold">{{ $row['qty'] }}</span>
                                        <button type="button" aria-label="Tambah" data-qty-step="1" data-qty-max="{{ $row['stock'] ?? 99 }}"
                                            @disabled($row['qty'] >= ($row['stock'] ?? 99))
                                            class="flex h-7 w-7 items-center justify-center rounded-full bg-matcha-100 text-matcha-800 transition hover:bg-matcha-200 disabled:cursor-not-allowed disabled:opacity-40">
                                            <i class="bi bi-plus text-sm"></i>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('cart.remove', $row['row_id']) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full px-2.5 py-1 text-xs font-semibold text-red-600 transition hover:bg-red-50">Hapus</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ route('katalog.index') }}" data-order-add-more
                            class="mt-4 inline-flex items-center gap-1.5 rounded-full border border-dashed border-matcha-400 px-4 py-2 text-sm font-semibold text-matcha-700 no-underline transition hover:bg-matcha-50 hover:text-matcha-900">
                            <i class="bi bi-plus-lg"></i> Tambah menu lain
                        </a>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="rounded-3xl border border-matcha-100 bg-white p-5 shadow-soft lg:sticky lg:top-20">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-extrabold text-matcha-900">Ringkasan Pesanan</h3>
                        <span class="text-xs text-stone-400">{{ $totalQty }} item</span>
                    </div>
                    <dl class="mt-4 space-y-2 border-t border-dashed border-matcha-200 pt-4 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-stone-500">Subtotal</dt>
                            <dd class="font-semibold">Rp {{ number_format((int) ($subtotal ?? 0), 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-stone-500">Ongkir</dt>
                            <dd class="text-right text-xs font-semibold text-stone-600">Dihitung saat checkout (jika diantar)</dd>
                        </div>
                    </dl>
                    <div class="mt-4 flex items-center justify-between border-t border-dashed border-matcha-200 pt-4">
                        <span class="text-xs font-extrabold uppercase tracking-wide text-matcha-900">Total sementara</span>
                        <span class="text-xl font-extrabold text-matcha-900">Rp {{ number_format((int) ($subtotal ?? 0), 0, ',', '.') }}</span>
                    </div>
                    @if (empty($rows))
                        <button type="button" disabled class="mt-5 flex w-full items-center justify-center rounded-full bg-stone-300 py-3.5 text-sm font-bold text-white">Lanjut Checkout</button>
                    @else
                        <a href="{{ route('checkout.index') }}"
                            class="mt-5 flex w-full items-center justify-center gap-2 rounded-full bg-matcha-700 py-3.5 text-sm font-bold text-white no-underline transition hover:bg-matcha-800 active:scale-[0.98]">
                            Lanjut Checkout <i class="bi bi-arrow-right"></i>
                        </a>
                    @endif
                    <p class="mt-3 text-center text-[11px] text-stone-400"><i class="bi bi-shield-check mr-1"></i>Pembayaran aman &amp; terverifikasi</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Sumber data panel "Pesanan Saya" di katalog (dibaca JS, tidak ditampilkan) --}}
    <div data-compact-source data-count="{{ (int) $totalQty }}" data-subtotal="{{ (int) ($subtotal ?? 0) }}" hidden>
        <ul>
            @foreach ($rows ?? [] as $row)
                <x-order-item :row="$row" />
            @endforeach
        </ul>
    </div>
</x-layouts.dashboard>
