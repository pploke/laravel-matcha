{{-- Panel "Pesanan Saya" di katalog. Isinya diisi lewat JS dari halaman keranjang, tanpa refresh. --}}
<aside data-order-panel data-source="{{ route('cart.index') }}" data-cart-url="{{ route('cart.index') }}"
    class="self-start rounded-3xl border border-matcha-100 bg-white p-4 shadow-soft xl:sticky xl:top-20">
    <div class="flex items-center justify-between">
        <h3 class="text-base font-extrabold text-matcha-900">Pesanan Saya</h3>
        <span data-order-count class="text-xs text-stone-400">0 item</span>
    </div>

    <div data-order-loading class="mt-4 space-y-2">
        <div class="h-[66px] animate-pulse rounded-2xl bg-matcha-50"></div>
        <div class="h-[66px] animate-pulse rounded-2xl bg-matcha-50"></div>
    </div>

    <div data-order-empty hidden class="mt-4 rounded-2xl border border-dashed border-matcha-200 px-4 py-8 text-center">
        <i class="bi bi-bag text-3xl text-matcha-300"></i>
        <p class="mt-2 text-sm font-semibold text-matcha-900">Belum ada pesanan</p>
        <p class="mt-0.5 text-xs text-stone-500">Pilih menu lalu tekan “Tambah ke pesanan”.</p>
    </div>

    <ul data-order-items hidden class="mt-4 max-h-[calc(100vh-24rem)] min-h-[4rem] space-y-2 overflow-y-auto pr-0.5"></ul>

    <div class="mt-4 space-y-2 border-t border-dashed border-matcha-200 pt-4 text-xs">
        <div class="flex justify-between">
            <span class="text-stone-500">Subtotal</span>
            <span data-order-subtotal class="font-semibold text-stone-800">Rp 0</span>
        </div>
        <div class="flex justify-between">
            <span class="text-stone-500">Ongkir</span>
            <span class="font-semibold text-stone-500">Dihitung saat checkout</span>
        </div>
    </div>
    <div class="mt-3 flex items-center justify-between border-t border-dashed border-matcha-200 pt-3">
        <span class="text-xs font-extrabold uppercase tracking-wide text-matcha-900">Total</span>
        <span data-order-total class="text-lg font-extrabold text-matcha-900">Rp 0</span>
    </div>

    <button type="button" data-order-commit disabled
        class="mt-4 flex w-full items-center justify-center gap-2 rounded-full bg-matcha-700 py-3 text-sm font-bold text-white transition hover:bg-matcha-800 active:scale-[0.98] disabled:cursor-not-allowed disabled:bg-stone-300">
        <i class="bi bi-bag-plus"></i> Tambah Pesanan
    </button>
    <p data-order-hint class="mt-2 text-center text-[11px] text-stone-400">Tambahkan menu dulu, lalu tekan Tambah Pesanan.</p>
    <a data-order-cart-link hidden href="{{ route('cart.index') }}"
        class="mt-2 block text-center text-xs font-semibold text-matcha-700 no-underline hover:underline">Lihat keranjang &amp; checkout →</a>
</aside>
