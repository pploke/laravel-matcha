@php
    $paymentStatus = $order->payment_status ?? 'UNPAID';
    $isPaid = $paymentStatus === 'PAID';
    $isCancelled = $order->order_status === 'CANCELLED';
    $isExpired = in_array($paymentStatus, ['EXPIRED', 'CANCELLED', 'CANCEL', 'REFUNDED', 'DENIED', 'deny'], true);
    $isFinal = $isPaid || $isExpired || $isCancelled;

    $badgeClasses = match (true) {
        $isPaid => 'bg-emerald-100 text-emerald-800',
        $isExpired || $isCancelled => 'bg-rose-100 text-rose-800',
        default => 'bg-amber-100 text-amber-800',
    };

    $badgeLabel = match ($paymentStatus) {
        'PAID' => 'LUNAS',
        'PENDING' => 'MENUNGGU PEMBAYARAN',
        'UNPAID' => 'BELUM DIBAYAR',
        'EXPIRED' => 'KEDALUWARSA',
        'CANCELLED' => 'DIBATALKAN',
        'CANCEL' => 'DIBATALKAN',
        'DENIED' => 'DITOLAK',
        'deny' => 'DITOLAK',
        'REFUNDED' => 'DIKEMBALIKAN',
        default => strtoupper((string) $paymentStatus),
    };

    $snapToken = $order->isCashPayment() ? null : $order->payment?->snap_token;
    $tokenExpired = $order->payment?->expires_at?->isPast() ?? false;
    $canPay = ! $isFinal;
    $hasUsableToken = $snapToken && ! $tokenExpired;
    $isCash = $order->isCashPayment();

    $snapUrl = config('services.midtrans.snap_base_url', 'https://app.sandbox.midtrans.com/snap/snap.js');

    $totalBayar = $order->total_amount ?? $order->subtotal;
    $orderCode = $order->order_number ?? $order->code;
    $step = $isPaid ? 3 : ($isFinal ? 1 : 2);
@endphp

<x-layouts.dashboard :nav="\App\Support\Navigation::konsumen()" role-label="Konsumen"
    title="Pembayaran Pesanan" subtitle="Selesaikan pembayaran pesanan Anda" :show-cart="false">

    {{-- Langkah: Pesanan dibuat → Pembayaran → Selesai --}}
    <ol class="mx-auto mb-6 flex max-w-3xl items-center gap-2 text-xs font-semibold" aria-label="Tahap pesanan">
        @foreach ([1 => 'Pesanan dibuat', 2 => 'Pembayaran', 3 => 'Selesai'] as $n => $label)
            @php $done = $step > $n || ($n === 3 && $isPaid); $now = $step === $n && ! $done; @endphp
            <li class="flex flex-1 items-center gap-2">
                <span data-step="{{ $n }}" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $done ? 'bg-matcha-700 text-white' : ($now ? 'bg-matcha-900 text-white ring-4 ring-matcha-100' : 'bg-stone-200 text-stone-500') }}">
                    @if ($done) <i class="bi bi-check-lg"></i> @else {{ $n }} @endif
                </span>
                <span class="{{ $done || $now ? 'text-matcha-900' : 'text-stone-400' }}">{{ $label }}</span>
                @if ($n < 3) <span class="h-px flex-1 border-t border-dashed {{ $step > $n ? 'border-matcha-500' : 'border-stone-300' }}"></span> @endif
            </li>
        @endforeach
    </ol>

    <div class="mx-auto grid max-w-3xl gap-5 lg:max-w-5xl lg:grid-cols-12">
        {{-- Kolom kiri: status & pembayaran --}}
        <div class="lg:col-span-7">
            <div class="rounded-3xl border border-matcha-100 bg-white p-5 shadow-soft sm:p-6">
                <div class="flex items-start justify-between gap-3 border-b border-dashed border-matcha-200 pb-4">
                    <div>
                        <h2 class="text-lg font-extrabold text-matcha-900">Pesanan {{ $orderCode }}</h2>
                        <p class="text-xs text-stone-500">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }}</p>
                        <p class="mt-1.5 inline-flex items-center rounded-full bg-matcha-50 px-2.5 py-1 text-xs font-semibold text-matcha-800">
                            <i class="bi {{ $order->payment_method_icon }} mr-1.5"></i>{{ $order->payment_method_label }}
                        </p>
                    </div>
                    <span id="payment-status-badge" class="shrink-0 rounded-full px-3 py-1 text-center text-xs font-bold {{ $badgeClasses }}">
                        {{ $badgeLabel }}
                    </span>
                </div>

                @if($order->order_status === 'CANCELLED' && $order->payment_status === 'PAID')
                    <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800" role="alert">
                        <div class="font-bold"><i class="bi bi-exclamation-triangle mr-1"></i> Pembayaran diterima setelah pesanan dibatalkan — perlu refund</div>
                        <p class="mt-1 text-xs">
                            Dana sudah tercatat lunas di Midtrans, tetapi pesanan tetap dibatalkan dan stok tidak dipotong ulang.
                            Silakan hubungi gerai untuk proses refund.
                        </p>
                    </div>
                @endif

                {{-- Hitung mundur kedaluwarsa --}}
                @if(! $isFinal && $order->payment && $order->payment->expires_at)
                    <div class="mt-5 flex items-center justify-between rounded-2xl border border-dashed border-amber-300 bg-amber-50 px-4 py-3 text-xs text-amber-800">
                        <span><i class="bi bi-clock mr-1"></i> Selesaikan pembayaran sebelum:</span>
                        <span id="countdown" data-countdown class="text-base font-extrabold tabular-nums">Memuat...</span>
                    </div>
                @endif

                {{-- Aksi pembayaran / status --}}
                <div class="mt-5" id="action-container">
                    @if($isPaid)
                        <div class="rounded-2xl bg-emerald-50 p-6 text-center">
                            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-500 text-3xl text-white shadow-lift"><i class="bi bi-check-lg"></i></span>
                            <h3 class="mt-3 text-lg font-extrabold text-emerald-900">Pembayaran Selesai</h3>
                            <p class="mt-1 text-sm text-emerald-800">Terima kasih! Pembayaran sebesar <strong>Rp {{ number_format($totalBayar, 0, ',', '.') }}</strong> sudah kami terima dan pesananmu sedang diproses.</p>
                            <div class="mt-4 flex flex-wrap justify-center gap-2">
                                <a href="{{ route('orders.history') }}" class="btn-matcha !rounded-full no-underline">Lihat Riwayat Pesanan</a>
                                <a href="{{ route('katalog.index') }}" class="btn-outline-matcha !rounded-full no-underline">Pesan Lagi</a>
                            </div>
                        </div>
                    @elseif($isCancelled || $isExpired)
                        <div class="rounded-2xl bg-rose-50 p-5 text-center text-sm font-medium text-rose-800">
                            <i class="bi bi-x-circle text-3xl"></i>
                            <p class="mt-2">Pesanan ini sudah tidak dapat dibayar ({{ $badgeLabel }}). Silakan buat pesanan baru.</p>
                            <a href="{{ route('katalog.index') }}" class="btn-matcha mt-4 !rounded-full no-underline">Pilih Menu Lagi</a>
                        </div>
                    @elseif($isCash)
                        <div class="rounded-2xl border border-matcha-200 bg-matcha-50 p-4 text-left">
                            <div class="flex items-center gap-2 text-sm font-bold text-matcha-900">
                                <i class="bi bi-cash-coin text-lg text-matcha-700"></i> Pembayaran Tunai
                            </div>
                            <p class="mt-2 text-sm text-stone-600">
                                @if($order->delivery_type === 'ambil')
                                    Silakan bayar tunai di gerai saat mengambil pesanan.
                                @else
                                    Silakan siapkan uang tunai dan bayar saat pesanan diantar (COD).
                                @endif
                            </p>
                            <div class="mt-3 flex items-center justify-between rounded-xl bg-white px-3 py-2 text-sm">
                                <span class="text-stone-600">Total yang harus dibayar</span>
                                <span class="font-bold text-matcha-700">Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
                            </div>
                            <p class="mt-3 text-xs text-stone-500">
                                Status pembayaran akan diperbarui oleh admin setelah uang tunai diterima. Tidak ada pembayaran online yang perlu diselesaikan.
                            </p>
                        </div>
                        <a href="{{ route('orders.history') }}" class="btn-matcha mt-4 !rounded-full no-underline">Lihat Riwayat Pesanan</a>
                    @else
                        @if($hasUsableToken)
                            <div id="pay-intro" class="rounded-2xl border border-matcha-200 bg-matcha-50/60 p-5 text-center">
                                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-matcha-700 text-2xl text-white"><i class="bi bi-credit-card-2-front"></i></span>
                                <p class="mt-3 text-sm text-stone-600">Total tagihan</p>
                                <p class="text-3xl font-extrabold text-matcha-900">Rp {{ number_format($totalBayar, 0, ',', '.') }}</p>
                                <button id="pay-button" type="button"
                                    class="mt-4 flex w-full items-center justify-center gap-2 rounded-full bg-matcha-700 py-3.5 text-sm font-bold text-white shadow-md transition hover:bg-matcha-800 active:scale-[0.98]">
                                    <i class="bi bi-lock-fill"></i> Bayar Sekarang via Midtrans
                                </button>
                                <p class="mt-3 text-xs text-stone-500"><i class="bi bi-shield-check mr-1"></i>Pembayaran diproses aman oleh Midtrans. Status diperbarui otomatis.</p>
                            </div>
                        @else
                            @if($paymentError)
                                <div class="mb-4 rounded-xl bg-rose-50 p-4 text-left text-sm text-rose-800">
                                    <div class="font-semibold">Gagal menyiapkan pembayaran</div>
                                    <div class="mt-1 break-words">{{ $paymentError }}</div>
                                </div>
                            @else
                                <div class="mb-4 rounded-xl bg-amber-50 p-4 text-center text-sm text-amber-800">
                                    Token pembayaran belum tersedia. Klik tombol di bawah untuk membuatnya.
                                </div>
                            @endif

                            <form method="POST" action="{{ route('payment.token', $order) }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-full bg-matcha-700 py-3.5 text-sm font-bold text-white shadow-md transition hover:bg-matcha-800">
                                    <i class="bi bi-arrow-clockwise"></i> Buat Pembayaran
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('orders.history') }}" class="mt-4 block text-center text-sm font-semibold text-matcha-700 hover:underline">Cek Status di Riwayat Pesanan</a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kolom kanan: ringkasan pesanan --}}
        <div class="lg:col-span-5">
            <div class="rounded-3xl border border-matcha-100 bg-white p-5 shadow-soft lg:sticky lg:top-20">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-matcha-900">Ringkasan Pesanan</h3>
                    <span class="text-xs text-stone-400">{{ $order->items->sum('quantity') }} item</span>
                </div>

                <ul class="mt-4 space-y-2">
                    @foreach($order->items as $item)
                        <li class="flex items-center gap-3 rounded-2xl border border-dashed border-matcha-300 p-2.5">
                            <div class="h-11 w-11 shrink-0 overflow-hidden rounded-full ring-2 ring-matcha-100">
                                <x-drink-image :src="$item->product?->image" :tone="$item->product?->getAttributes()['tone'] ?? 'latte'" :alt="$item->product->name ?? 'Produk'" :rounded="false" />
                            </div>
                            <div class="min-w-0 flex-1 leading-tight">
                                <div class="truncate text-[13px] font-bold text-matcha-900">{{ $item->product->name ?? 'Produk' }}</div>
                                <div class="text-[11px] text-stone-500">
                                    {{ $item->quantity }}×@if($item->variant) · {{ $item->variant->variant_name }}@endif
                                </div>
                            </div>
                            <span class="shrink-0 text-[13px] font-extrabold text-matcha-700">Rp {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>

                <dl class="mt-4 space-y-2 border-t border-dashed border-matcha-200 pt-4 text-sm">
                    @if($order->shipping_fee > 0)
                        <div class="flex justify-between">
                            <dt class="text-stone-500">Ongkir</dt>
                            <dd class="font-semibold text-stone-900">Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</dd>
                        </div>
                    @endif
                    @if($order->delivery_type === 'antar')
                        @if($order->distance_km !== null)
                            <div class="flex justify-between">
                                <dt class="text-stone-500">Jarak rute</dt>
                                <dd class="font-semibold text-stone-900">{{ number_format((float) $order->distance_km, 1, ',', '.') }} km</dd>
                            </div>
                        @endif
                        @if($order->estimated_minutes !== null)
                            <div class="flex justify-between">
                                <dt class="text-stone-500">Estimasi tiba</dt>
                                <dd class="font-semibold text-stone-900">± {{ $order->estimated_minutes }} menit</dd>
                            </div>
                        @endif
                        @if($order->delivery_status)
                            <div class="flex justify-between">
                                <dt class="text-stone-500">Status pengantaran</dt>
                                <dd class="font-semibold text-stone-900">{{ $order->delivery_status_label }}</dd>
                            </div>
                        @endif
                    @endif
                </dl>
                <div class="mt-3 flex items-center justify-between border-t border-dashed border-matcha-200 pt-3">
                    <span class="text-xs font-extrabold uppercase tracking-wide text-matcha-900">Total Tagihan</span>
                    <span class="text-xl font-extrabold text-matcha-900">Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Pop-up pembayaran Midtrans --}}
    @if(! $isCash && $hasUsableToken && $canPay)
        <dialog id="pay-dialog" class="modal-matcha !max-w-md !overflow-hidden !rounded-3xl !p-0" aria-labelledby="pay-dialog-title">
            <div class="flex max-h-[92vh] flex-col bg-matcha-50">
                {{-- Header tipis: judul + tombol tutup --}}
                <div class="flex shrink-0 items-center justify-between gap-3 border-b border-matcha-100 bg-white px-5 py-3">
                    <div class="min-w-0">
                        <h3 id="pay-dialog-title" class="text-base font-extrabold leading-tight text-matcha-900">Pembayaran {{ $order->payment_method_label }}</h3>
                        <p class="truncate text-xs text-stone-500">Pesanan {{ $orderCode }}</p>
                    </div>
                    <button type="button" id="pay-dialog-close" aria-label="Tutup pembayaran"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-matcha-50 text-matcha-800 transition hover:bg-matcha-100 focus-visible:outline-2 focus-visible:outline-matcha-600">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                {{-- Area pembayaran Midtrans (di-embed oleh Snap) --}}
                <div class="min-h-0 flex-1 overflow-y-auto px-4 pb-3 pt-4">
                    <div class="overflow-hidden rounded-2xl bg-white shadow-soft ring-1 ring-matcha-200">
                        <div id="snap-midtrans"></div>
                    </div>
                    <div id="pending-note" hidden class="mt-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
                        <i class="bi bi-hourglass-split mr-1"></i> Menunggu pembayaran. Selesaikan sesuai instruksi di atas, halaman ini akan otomatis berubah saat pembayaran diterima.
                    </div>
                </div>

                {{-- Footer --}}
                <div class="flex shrink-0 items-center justify-between gap-3 border-t border-matcha-100 bg-white px-6 py-3 text-xs text-stone-500">
                    <span class="inline-flex items-center gap-1.5"><i class="bi bi-shield-lock-fill text-matcha-700"></i>Pembayaran aman via Midtrans</span>
                    <button type="button" id="snap-reload" class="font-semibold text-matcha-700 hover:underline">Muat ulang</button>
                </div>
            </div>
        </dialog>
    @endif

    {{-- Popup konfirmasi pembayaran selesai --}}
    <dialog id="paid-dialog" class="modal-matcha text-center">
        <div class="px-2 py-4 sm:px-6">
            <span class="paid-check mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-emerald-500 text-4xl text-white shadow-lift">
                <i class="bi bi-check-lg"></i>
            </span>
            <h3 class="mt-4 text-xl font-extrabold text-matcha-900">Pembayaran Berhasil!</h3>
            <p class="mt-1 text-sm text-stone-500">Terima kasih, pembayaranmu sudah kami terima.</p>

            <dl class="mt-5 space-y-2 rounded-2xl border border-dashed border-matcha-300 bg-matcha-50/60 p-4 text-sm">
                <div class="flex justify-between gap-3"><dt class="text-stone-500">No. Pesanan</dt><dd class="font-bold text-matcha-900">{{ $orderCode }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-stone-500">Metode</dt><dd class="font-semibold text-matcha-900">{{ $order->payment_method_label }}</dd></div>
                <div class="flex justify-between gap-3 border-t border-dashed border-matcha-200 pt-2"><dt class="font-semibold text-matcha-900">Total dibayar</dt><dd class="text-base font-extrabold text-matcha-700">Rp {{ number_format($totalBayar, 0, ',', '.') }}</dd></div>
            </dl>

            <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:justify-center">
                <a href="{{ route('orders.history') }}" class="btn-matcha !rounded-full no-underline">Lihat Riwayat Pesanan</a>
                <button type="button" id="paid-close" class="btn-outline-matcha !rounded-full">Tutup</button>
            </div>
        </div>
    </dialog>

    <style>
        @keyframes paid-pop { 0% { transform: scale(.3); opacity: 0; } 60% { transform: scale(1.12); opacity: 1; } 100% { transform: scale(1); } }
        #paid-dialog[open] .paid-check { animation: paid-pop .7s cubic-bezier(.16, 1, .3, 1) both; }
        @keyframes pay-rise { from { opacity: 0; transform: translateY(18px) scale(.97); } to { opacity: 1; transform: none; } }
        #pay-dialog[open] { animation: pay-rise .35s cubic-bezier(.16, 1, .3, 1) both; }
        #pay-dialog::backdrop { background: rgba(23, 58, 10, .55); backdrop-filter: blur(4px); }
        /* Tinggi area Midtrans dikunci agar selalu muat di pop-up (panel "Order details" tidak kepotong) */
        #pay-dialog { --snap-h: clamp(360px, calc(92vh - 175px), 640px); }
        #pay-dialog #snap-midtrans { height: var(--snap-h); overflow: hidden; }
        #pay-dialog #snap-midtrans > * { width: 100% !important; max-width: 100% !important; height: 100% !important; }
        #pay-dialog #snap-midtrans iframe { display: block; width: 100% !important; height: 100% !important; border: 0; }
    </style>

    @if(! $isCash && $hasUsableToken && $canPay)
        <script src="{{ $snapUrl }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    @endif

    <script type="text/javascript">
        (function () {
            const orderId = {{ $order->id }};
            const initialStatus = @json($paymentStatus);
            const isFinal = @json($isFinal);
            const isCash = @json($isCash);
            const snapToken = @json($hasUsableToken ? $snapToken : null);
            const paidKey = 'matcha_paid_popup_' + orderId;
            const dialog = document.getElementById('paid-dialog');

            // Popup "Pembayaran Berhasil" (sekali per pesanan)
            let paidShown = false;
            const showPaid = function () {
                if (paidShown || !dialog) return;
                paidShown = true;
                try { sessionStorage.setItem(paidKey, '1'); } catch (e) {}
                if (typeof dialog.showModal === 'function') dialog.showModal();
            };
            const afterPaid = function () { location.reload(); };
            document.getElementById('paid-close')?.addEventListener('click', function () { dialog.close(); });
            dialog?.addEventListener('close', function () { if (paidShown && initialStatus !== 'PAID') afterPaid(); });

            // Halaman dibuka saat sudah lunas (mis. kembali dari Midtrans): tampilkan popup sekali
            if (initialStatus === 'PAID') {
                let seen = false;
                try { seen = sessionStorage.getItem(paidKey) === '1'; } catch (e) {}
                if (!seen) showPaid();
            }

            let pollInterval = null;
            const refreshStatus = function (reloadOnChange) {
                return fetch(`/payments/${orderId}/status`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                    .then(function (response) { return response.ok ? response.json() : null; })
                    .then(function (data) {
                        if (reloadOnChange !== false && data && data.payment_status && data.payment_status !== initialStatus) {
                            if (data.payment_status === 'PAID') {
                                if (pollInterval) clearInterval(pollInterval);
                                showPaid();
                            } else {
                                location.reload();
                            }
                        }
                        return data;
                    })
                    .catch(function () { return null; });
            };

            const onPaid = function () {
                if (pollInterval) clearInterval(pollInterval);
                refreshStatus(false).finally(showPaid);
            };

            // 1. Pop-up pembayaran Midtrans
            const payButton = document.getElementById('pay-button');
            const payDialog = document.getElementById('pay-dialog');
            const pendingNote = document.getElementById('pending-note');
            let embedded = false;

            const closePay = function () { if (payDialog && payDialog.open) payDialog.close(); };

            const callbacks = {
                onSuccess: function () { closePay(); onPaid(); },
                onPending: function () { if (pendingNote) pendingNote.hidden = false; refreshStatus(true); },
                onClose: function () { refreshStatus(true); },
                onError: function () { refreshStatus(true); }
            };

            const openSnap = function () {
                if (typeof window.snap === 'undefined') {
                    alert('Skrip Midtrans belum termuat. Periksa koneksi internet lalu muat ulang halaman.');
                    return;
                }
                if (payDialog && typeof window.snap.embed === 'function') {
                    if (typeof payDialog.showModal === 'function' && !payDialog.open) payDialog.showModal();
                    // Embed hanya sekali; saat dibuka lagi, tampilan sebelumnya dipertahankan
                    if (!embedded) {
                        embedded = true;
                        window.snap.embed(snapToken, Object.assign({ embedId: 'snap-midtrans' }, callbacks));
                    }
                } else {
                    window.snap.pay(snapToken, callbacks);
                }
            };

            if (payButton && snapToken) {
                payButton.addEventListener('click', openSnap);
                document.getElementById('snap-reload')?.addEventListener('click', function () { location.reload(); });
                document.getElementById('pay-dialog-close')?.addEventListener('click', closePay);
                // Klik di luar kartu (backdrop) menutup pop-up
                payDialog?.addEventListener('click', function (e) { if (e.target === payDialog) closePay(); });
                payDialog?.addEventListener('close', function () { refreshStatus(true); });
            }

            // 2. Countdown timer
            const countdownEls = document.querySelectorAll('[data-countdown]');
            const setCountdown = function (text) { countdownEls.forEach(function (el) { el.textContent = text; }); };
            @if(! $isFinal && $order->payment && $order->payment->expires_at)
                const expiresAt = new Date(@json($order->payment->expires_at->toIso8601String())).getTime();

                const timerInterval = setInterval(function () {
                    const distance = expiresAt - Date.now();

                    if (distance < 0) {
                        clearInterval(timerInterval);
                        setCountdown('Waktu habis');
                        refreshStatus(true);
                        return;
                    }

                    const minutes = Math.floor(distance / 60000);
                    const seconds = Math.floor((distance % 60000) / 1000);
                    setCountdown(`${minutes}m ${seconds < 10 ? '0' : ''}${seconds}s`);
                }, 1000);
            @endif

            // 3. Polling status (sinkron ke Midtrans, tanpa perlu webhook).
            //    Pesanan tunai juga dipantau agar perubahan dari admin terlihat.
            if (! isFinal) {
                pollInterval = setInterval(function () { refreshStatus(true); }, isCash ? 5000 : 3000);
                window.addEventListener('beforeunload', function () { clearInterval(pollInterval); });
            }
        })();
    </script>
</x-layouts.dashboard>
