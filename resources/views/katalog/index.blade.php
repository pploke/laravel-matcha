@php
    $levels = $sweetness ?? ['25%', '50%', '100%'];
    $pickChoice = 'border text-xs font-bold transition border-matcha-200 bg-white text-stone-600 hover:border-matcha-500 peer-checked:border-matcha-700 peer-checked:bg-matcha-700 peer-checked:text-white peer-disabled:cursor-not-allowed peer-disabled:opacity-50';
@endphp

<x-layouts.dashboard :nav="\App\Support\Navigation::konsumen()" role-label="Konsumen"
    title="Katalog Menu" subtitle="Pilih minuman favorit dan sesuaikan dengan selera Anda">
    <div class="w-full">
        @if ($products->isEmpty())
            <div class="card-soft p-10 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-matcha-100 text-2xl text-matcha-700">
                    <i class="bi bi-cup-straw"></i>
                </span>
                <h2 class="mt-3 text-base font-bold text-matcha-900">Belum ada menu</h2>
                <p class="mt-1 text-sm text-stone-500">Menu akan tampil di sini setelah admin menambahkannya.</p>
            </div>
        @else
            <div id="katalog" class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_21rem]">
                {{-- Kolom utama: detail/kustomisasi menu terpilih + daftar menu --}}
                <div class="min-w-0 space-y-5">
                    <div class="card-soft scroll-mt-20 p-5 sm:p-6" id="menu-detail">
                        {{-- Panel kustomisasi (satu form per produk, yang tampil hanya produk terpilih) --}}
                        @foreach ($products as $product)
                            @php
                                $product->loadMissing('variants');
                                $variants = $product->variants;
                                $defaultVariant = $variants->first(fn ($v) => $v->stock > 0) ?? $variants->first();
                                $allOut = $variants->isNotEmpty() && $variants->every(fn ($v) => $v->stock <= 0);
                                $pTone = $product->getAttributes()['tone'] ?? $product->tone;
                            @endphp
                            <form method="POST" action="{{ route('cart.add') }}" hidden
                                data-product-panel="{{ $product->id }}" data-base="{{ (int) $product->base_price }}">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="qty" value="1">

                                <div class="grid gap-5 sm:grid-cols-[11rem_minmax(0,1fr)] sm:gap-7">
                                    <div class="mx-auto aspect-square w-44 overflow-hidden rounded-full bg-matcha-50 shadow-soft ring-4 ring-matcha-100 sm:w-full">
                                        <x-drink-image :src="$product->image" :tone="$pTone" :alt="$product->name" :rounded="false" />
                                    </div>

                                    <div class="min-w-0">
                                        <h3 class="text-2xl font-extrabold leading-tight text-matcha-900">{{ $product->name }}</h3>
                                        <p class="mt-1 text-sm text-stone-500">{{ $product->description ?: 'Matcha premium yang disiapkan segar untukmu.' }}</p>

                                        @if ($variants->isNotEmpty())
                                            <div class="mt-4">
                                                <div class="mb-1.5 text-[11px] font-bold uppercase tracking-wide text-stone-500">Ukuran / Varian</div>
                                                <div class="flex flex-wrap gap-2">
                                                    @foreach ($variants as $variant)
                                                        <label class="cursor-pointer" title="{{ $variant->stock <= 0 ? 'Stok habis' : 'Stok tersisa '.$variant->stock }}">
                                                            <input type="radio" name="product_variant_id" value="{{ $variant->id }}"
                                                                data-add="{{ (int) $variant->additional_price }}" class="peer sr-only"
                                                                @checked($defaultVariant && $defaultVariant->id === $variant->id)
                                                                @disabled($variant->stock <= 0)>
                                                            <span class="{{ $pickChoice }} inline-flex h-8 min-w-10 items-center justify-center rounded-full px-4">{{ $variant->variant_name }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                                @if ($allOut)
                                                    <p class="mt-1.5 text-[11px] font-semibold text-red-600">Semua varian sedang habis.</p>
                                                @endif
                                            </div>
                                        @endif

                                        <div class="mt-4">
                                            <div class="mb-1.5 text-[11px] font-bold uppercase tracking-wide text-stone-500">Tingkat kemanisan</div>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach ($levels as $level)
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="sweet" value="{{ $level }}" class="peer sr-only" @checked($level === '50%')>
                                                        <span class="{{ $pickChoice }} inline-flex rounded-full px-4 py-1.5">{{ $level }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="mt-4">
                                            <label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wide text-stone-500" for="catatan-{{ $product->id }}">Catatan tambahan</label>
                                            <input id="catatan-{{ $product->id }}" name="note" type="text" maxlength="255" class="input-matcha !py-2 !text-xs" placeholder="Contoh: es sedikit">
                                        </div>

                                        <button type="submit" @disabled($allOut)
                                            class="mt-5 flex w-full items-center justify-between overflow-hidden rounded-full bg-matcha-900 py-1 pl-6 pr-6 text-sm font-bold text-white transition hover:bg-matcha-800 active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-50 sm:max-w-sm">
                                            <span data-total>Rp {{ number_format((int) $product->base_price + (int) ($defaultVariant->additional_price ?? 0), 0, ',', '.') }}</span>
                                            <span class="flex items-center gap-2 border-l border-white/30 py-2.5 pl-5"><i class="bi bi-plus-lg"></i> Tambah ke pesanan</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        @endforeach
                    </div>

                    <div class="card-soft p-5 sm:p-6">
                        <h2 class="text-base font-bold text-matcha-900">Semua Menu</h2>
                        <p class="text-xs text-stone-500">Pilih produk untuk melihat detail dan varian.</p>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($products as $product)
                                <x-product-card :product="$product" :selectable="true" />
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Kolom kanan: pesanan langsung muncul tanpa refresh --}}
                <x-order-sidebar />
            </div>
        @endif
    </div>
</x-layouts.dashboard>
