import './bootstrap';

/* ==========================================================================
   Interaksi halaman (pengganti js/ui.js, js/shell.js, dan event handler FE).
   Semua memakai atribut data-*, jadi Blade tinggal menaruh atributnya.
   ========================================================================== */

// Elemen .reveal muncul halus saat masuk layar
function revealAll() {
    const els = document.querySelectorAll('.reveal:not(.is-visible)');
    if (typeof IntersectionObserver === 'undefined') {
        els.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15 },
    );
    els.forEach((el) => io.observe(el));
}

document.addEventListener('DOMContentLoaded', revealAll);

document.addEventListener('click', (e) => {
    // Drawer sidebar mobile
    if (e.target.closest('[data-drawer-open]')) document.getElementById('drawer')?.classList.remove('hidden');
    if (e.target.closest('[data-drawer-close]')) document.getElementById('drawer')?.classList.add('hidden');

    // Grup menu sidebar (dropdown)
    const toggle = e.target.closest('[data-group-toggle]');
    if (toggle) {
        const key = toggle.dataset.groupToggle;
        const open = toggle.getAttribute('aria-expanded') !== 'true';
        document.querySelectorAll(`[data-group="${key}"]`).forEach((g) => {
            g.querySelector('[data-group-toggle]').setAttribute('aria-expanded', open);
            g.querySelector('[data-chevron]').classList.toggle('rotate-180', open);
            const panel = g.querySelector('[data-panel]');
            panel.classList.toggle('grid-rows-[1fr]', open);
            panel.classList.toggle('opacity-100', open);
            panel.classList.toggle('grid-rows-[0fr]', !open);
            panel.classList.toggle('opacity-0', !open);
        });
    }

    // Slider produk di landing
    const slide = e.target.closest('[data-slider]');
    if (slide) {
        document.getElementById('produk-slider')?.scrollBy({ left: Number(slide.dataset.slider) * 280, behavior: 'smooth' });
    }

    // Scroll halus ke bagian di landing
    const scroll = e.target.closest('[data-scroll-to]');
    if (scroll) {
        e.preventDefault();
        document.getElementById(scroll.dataset.scrollTo)?.scrollIntoView({ behavior: 'smooth' });
    }

    // Tampil/sembunyi sandi
    const pw = e.target.closest('[data-toggle-password]');
    if (pw) {
        const input = document.getElementById(pw.dataset.togglePassword);
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        pw.setAttribute('aria-label', show ? 'Sembunyikan sandi' : 'Tampilkan sandi');
        pw.querySelector('i').className = 'bi ' + (show ? 'bi-eye-slash' : 'bi-eye');
    }

    // Stepper jumlah di keranjang (kirim form PATCH)
    const step = e.target.closest('[data-qty-step]');
    if (step && !step.closest('[data-order-panel]')) {
        const form = step.closest('form');
        const input = form.querySelector('input[name="qty"]');
        const max = Number(step.dataset.qtyMax || 99);
        const next = Math.min(max, Math.max(1, Number(input.value) + Number(step.dataset.qtyStep)));
        if (next !== Number(input.value)) {
            input.value = next;
            form.submit();
        }
    }

    // Modal <dialog>
    const open = e.target.closest('[data-open-dialog]');
    if (open) document.getElementById(open.dataset.openDialog)?.showModal();
    const close = e.target.closest('[data-close-dialog]');
    if (close) close.closest('dialog')?.close();
    if (e.target instanceof HTMLDialogElement && e.target.classList.contains('modal-matcha')) e.target.close();
});

// Konfirmasi sebelum submit (data-confirm="pesan")
document.addEventListener('submit', (e) => {
    const msg = e.target.dataset?.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
});

// Katalog: pilih produk, atur varian, hitung harga
function initKatalog() {
    const root = document.getElementById('katalog');
    if (!root) return;
    const money = (v) => 'Rp ' + Math.round(v).toLocaleString('id-ID');
    const cards = root.querySelectorAll('[data-select-product]');
    const panels = root.querySelectorAll('[data-product-panel]');

    const select = (id) => {
        cards.forEach((c) => c.classList.toggle('ring-2', c.dataset.selectProduct === String(id)));
        cards.forEach((c) => c.classList.toggle('ring-matcha-600', c.dataset.selectProduct === String(id)));
        panels.forEach((p) => {
            const on = p.dataset.productPanel === String(id);
            p.hidden = !on;
            if (on) recalc(p);
        });
    };

    const recalc = (panel) => {
        const base = Number(panel.dataset.base);
        const checked = panel.querySelector('input[name="product_variant_id"]:checked');
        const add = checked ? Number(checked.dataset.add) : 0;
        panel.querySelector('[data-total]').textContent = money(base + add);
    };

    cards.forEach((c) =>
        c.addEventListener('click', (e) => {
            if (e.target.closest('a')) return;
            select(c.dataset.selectProduct);
            document.getElementById('menu-detail')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }),
    );
    panels.forEach((p) => p.addEventListener('change', () => recalc(p)));

    // Tambah ke pesanan tanpa refresh halaman: panel kanan langsung ter-update
    panels.forEach((p) =>
        p.addEventListener('submit', async (e) => {
            const api = window.matchaOrderPanel;
            if (!api) return; // tanpa panel: biarkan submit biasa
            e.preventDefault();
            const btn = p.querySelector('button[type="submit"]');
            if (btn?.disabled) return;
            const before = api.count();
            btn.disabled = true;
            try {
                const res = await fetch(p.action, { method: 'POST', body: new FormData(p), credentials: 'same-origin' });
                if (!res.ok && !res.redirected) throw new Error('http ' + res.status);
                await api.refresh();
                if (api.count() > before) {
                    api.toast('Ditambahkan ke pesanan ✓');
                    api.flash();
                } else {
                    api.toast('Gagal menambahkan, stok mungkin tidak cukup.', true);
                }
            } catch (err) {
                api.toast('Gagal menambahkan. Periksa koneksi lalu coba lagi.', true);
            } finally {
                btn.disabled = false;
            }
        }),
    );

    const wanted = new URLSearchParams(location.search).get('produk');
    const first = root.querySelector('[data-select-product]');
    select(wanted && root.querySelector(`[data-select-product="${wanted}"]`) ? wanted : first?.dataset.selectProduct);
}

// Admin produk: filter kategori
function initFilterKategori() {
    const sel = document.getElementById('filter-kategori');
    if (!sel) return;
    sel.addEventListener('change', () => {
        document.querySelectorAll('[data-kategori]').forEach((tr) => {
            tr.hidden = sel.value !== '' && tr.dataset.kategori !== sel.value;
        });
    });
}

// Checkout: antar/ambil, peta titik pengantaran, dan ongkir berbasis jarak rute
function initCheckout() {
    const form = document.getElementById('checkout-form');
    if (!form) return;
    const subtotal = Number(form.dataset.subtotal);
    const money = (v) => 'Rp ' + Math.round(v).toLocaleString('id-ID');
    const fields = document.getElementById('checkout-fields');

    const el = {
        map: form.querySelector('[data-shipping-map]'),
        useLocation: form.querySelector('[data-use-location]'),
        mapHint: form.querySelector('[data-map-hint]'),
        latInput: form.querySelector('[data-customer-lat-input]'),
        lngInput: form.querySelector('[data-customer-lng-input]'),
        loading: form.querySelector('[data-estimate-loading]'),
        ok: form.querySelector('[data-estimate-ok]'),
        distance: form.querySelector('[data-estimate-distance]'),
        eta: form.querySelector('[data-estimate-eta]'),
        breakdown: form.querySelector('[data-estimate-breakdown]'),
        reject: form.querySelector('[data-estimate-reject]'),
        rejectMessage: form.querySelector('[data-estimate-reject-message]'),
        shippingLabel: form.querySelector('[data-shipping-label]'),
        submitError: form.querySelector('[data-shipping-submit-error]'),
        submitButton: form.querySelector('button[type="submit"]'),
    };

    const paymentLabels = {
        CASH: 'Tunai',
        QRIS: 'QRIS',
        BANK_TRANSFER: 'Transfer Bank',
    };
    const paymentNotes = {
        CASH: 'Pembayaran tunai dilakukan langsung di gerai / saat pesanan diantar.',
        QRIS: 'Kamu akan diarahkan ke Midtrans untuk scan QRIS setelah pesanan dibuat.',
        BANK_TRANSFER: 'Kamu akan diarahkan ke Midtrans untuk pembayaran Virtual Account setelah pesanan dibuat.',
    };

    let mapApi = null;
    let shippingEstimate = null;
    let estimateTimer = null;
    let estimateController = null;
    let submitLabel = 'Buat Pesanan';

    const hide = (node) => { if (node) node.hidden = true; };
    const show = (node) => { if (node) node.hidden = false; };
    const isAntar = () => (form.querySelector('[data-type]:checked')?.value || 'antar') === 'antar';

    const setButtonLoading = (loading) => {
        if (!el.submitButton) return;

        // Pesanan antar hanya bisa disubmit setelah server mengembalikan estimasi valid.
        const locked = isAntar() && shippingEstimate === null;
        const disabled = loading || locked;

        el.submitButton.disabled = disabled;
        el.submitButton.setAttribute('aria-disabled', String(disabled));

        const label = el.submitButton.querySelector('[data-submit-label]');
        if (label) {
            label.textContent = loading
                ? 'Memproses...'
                : locked ? 'Tentukan Lokasi Pengantaran' : submitLabel;
        }
    };

    const showSubmitError = (message) => {
        if (!el.submitError) return;
        el.submitError.textContent = message;
        show(el.submitError);
    };

    const setEstimateState = (state, payload) => {
        [el.loading, el.ok, el.reject].forEach(hide);

        if (state === 'loading') {
            show(el.loading);
            return;
        }
        if (state === 'reject' || state === 'error') {
            if (el.rejectMessage) el.rejectMessage.textContent = payload || 'Lokasi ini di luar jangkauan pengantaran.';
            show(el.reject);
            return;
        }
        if (state !== 'ok') return;

        const distance = Number(payload.distance_km || 0);
        const billable = Number(payload.billable_km || 0);
        const fee = Number(payload.shipping_fee || 0);

        if (el.distance) el.distance.textContent = `${distance.toFixed(1).replace('.', ',')} km`;
        if (el.eta) el.eta.textContent = `± ${payload.estimated_minutes} menit`;
        if (el.breakdown) {
            el.breakdown.textContent = billable > 0
                ? `Gratis 3 km pertama · ${billable} km × Rp 2.000 = ${money(fee)}`
                : 'Gratis untuk jarak sampai 3 km';
        }
        show(el.ok);
    };

    const sync = (animate) => {
        const antar = isAntar();
        const method = form.querySelector('[data-payment-method]:checked')?.value || 'CASH';
        const isCash = method === 'CASH';
        const shipping = antar && shippingEstimate ? Number(shippingEstimate.shipping_fee) : 0;

        form.querySelectorAll('[data-antar]').forEach((node) => (node.hidden = !antar));
        form.querySelectorAll('[data-ambil]').forEach((node) => (node.hidden = antar));
        form.querySelectorAll('[data-label-antar]').forEach((node) => (node.hidden = !antar));
        form.querySelectorAll('[data-label-ambil]').forEach((node) => (node.hidden = antar));

        const address = document.getElementById('address');
        if (address) address.required = antar;
        const detail = document.getElementById('customer_address_detail');
        if (detail) detail.required = antar;

        if (el.shippingLabel) {
            el.shippingLabel.textContent = !antar
                ? 'Gratis'
                : (shippingEstimate ? money(shipping) : 'Belum dihitung');
        }
        form.querySelector('[data-type-label]').textContent = antar ? 'Diantar' : 'Ambil sendiri';
        form.querySelector('[data-total]').textContent = money(subtotal + shipping);
        form.querySelector('[data-payment-method-label]').textContent = paymentLabels[method] || 'Tunai';
        form.querySelector('[data-payment-note]').textContent = paymentNotes[method] || paymentNotes.CASH;

        submitLabel = isCash ? 'Buat Pesanan' : 'Buat Pesanan & Bayar';
        if (form.dataset.submitting !== '1') setButtonLoading(false);

        if (animate && fields) {
            fields.classList.remove('animate-fade-up');
            void fields.offsetWidth;
            fields.classList.add('animate-fade-up');
        }
    };

    const requestEstimate = async () => {
        const lat = Number(el.latInput?.value);
        const lng = Number(el.lngInput?.value);
        if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;

        if (estimateController) estimateController.abort();
        estimateController = new AbortController();
        const controller = estimateController;

        shippingEstimate = null;
        setEstimateState('loading');
        sync(false);

        try {
            const params = new URLSearchParams({
                type: 'antar',
                lat: String(lat),
                lng: String(lng),
            });
            const response = await fetch(`/shipping/estimate?${params.toString()}`, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller.signal,
            });
            const payload = await response.json().catch(() => ({}));

            if (!response.ok) {
                const message = response.status === 422
                    ? (payload.message || 'Lokasi ini di luar jangkauan pengantaran.')
                    : 'Gagal menghitung ongkir. Silakan coba lagi.';
                setEstimateState('reject', message);
                sync(false);
                return;
            }

            shippingEstimate = payload;
            setEstimateState('ok', payload);
            hide(el.submitError);
            sync(false);
        } catch (error) {
            if (error.name === 'AbortError') return;
            shippingEstimate = null;
            setEstimateState('error', 'Gagal menghitung ongkir. Silakan coba lagi.');
            sync(false);
        }
    };

    const scheduleEstimate = (lat, lng) => {
        if (el.latInput) el.latInput.value = String(lat);
        if (el.lngInput) el.lngInput.value = String(lng);
        clearTimeout(estimateTimer);
        estimateTimer = setTimeout(requestEstimate, 500);
    };

    const handlePoint = (lat, lng) => {
        if (mapApi) mapApi.setPoint(lat, lng);
        scheduleEstimate(lat, lng);
    };

    // Peta dimuat malas hanya di halaman checkout yang punya container peta.
    if (el.map) {
        const store = {
            lat: Number(el.map.dataset.storeLat),
            lng: Number(el.map.dataset.storeLng),
        };
        const initialLat = Number(el.map.dataset.initialLat);
        const initialLng = Number(el.map.dataset.initialLng);
        const hasInitial = Number.isFinite(initialLat)
            && Number.isFinite(initialLng)
            && Boolean(el.latInput?.value);

        import('./shipping-map')
            .then(({ createShippingMap }) => {
                mapApi = createShippingMap({
                    mapEl: el.map,
                    store,
                    initial: hasInitial ? { lat: initialLat, lng: initialLng } : null,
                    onPointChange: handlePoint,
                });
                if (isAntar()) mapApi.invalidateSize();
                if (hasInitial) requestEstimate();
                if (el.mapHint) el.mapHint.textContent = 'Klik peta atau geser pin untuk memilih lokasi.';
            })
            .catch(() => {
                el.map.innerHTML = '<div class="flex h-full items-center justify-center px-4 text-center text-xs text-stone-500">Peta gagal dimuat. Gunakan tombol “Gunakan Lokasi Saya”.</div>';
                if (el.mapHint) el.mapHint.textContent = 'Peta tidak tersedia; gunakan geolokasi.';
            });
    }

    el.useLocation?.addEventListener('click', () => {
        if (!navigator.geolocation) {
            if (el.mapHint) el.mapHint.textContent = 'Browser tidak mendukung geolokasi.';
            return;
        }
        if (el.mapHint) el.mapHint.textContent = 'Mencari lokasi...';
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const { latitude, longitude } = position.coords;
                if (el.mapHint) {
                    el.mapHint.textContent = `Lokasi: ${latitude.toFixed(5)}, ${longitude.toFixed(5)}`;
                }
                handlePoint(latitude, longitude);
            },
            () => {
                if (el.mapHint) el.mapHint.textContent = 'Lokasi gagal diambil. Izinkan akses lokasi lalu coba lagi.';
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });

    // Guard submit: antar wajib punya titik lokasi dan estimasi yang valid.
    form.addEventListener('submit', (event) => {
        if (isAntar()) {
            const lat = Number(el.latInput?.value);
            const lng = Number(el.lngInput?.value);
            if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                event.preventDefault();
                showSubmitError('Tentukan titik lokasi pengantaran di peta terlebih dahulu.');
                el.map?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            if (!shippingEstimate) {
                event.preventDefault();
                showSubmitError(el.rejectMessage?.textContent || 'Tunggu hasil perhitungan ongkir terlebih dahulu.');
                return;
            }
        }
        if (form.dataset.submitting === '1') {
            event.preventDefault();
            return;
        }
        form.dataset.submitting = '1';
        setButtonLoading(true);
    });

    form.querySelectorAll('[data-type]').forEach((radio) => radio.addEventListener('change', () => {
        if (radio.checked) {
            if (radio.value === 'antar') {
                requestAnimationFrame(() => mapApi?.focus());
            } else {
                clearTimeout(estimateTimer);
                if (estimateController) estimateController.abort();
                shippingEstimate = null;
                setEstimateState('idle');
            }
        }
        sync(true);
    }));
    form.querySelectorAll('[data-payment-method]').forEach((radio) => radio.addEventListener('change', () => sync(false)));

    sync(false);
}


// ---------------------------------------------------------------------------
// Panel "Pesanan Saya": pembatas antar-pesanan + update tanpa refresh
// ---------------------------------------------------------------------------
const BATCH_KEY = 'matcha_order_batches';

const batchStore = {
    read() {
        try {
            const d = JSON.parse(localStorage.getItem(BATCH_KEY));
            if (d && typeof d.n === 'number' && d.rows && typeof d.rows === 'object') return d;
        } catch (err) { /* abaikan */ }
        return { n: 1, rows: {} };
    },
    write(d) {
        try { localStorage.setItem(BATCH_KEY, JSON.stringify(d)); } catch (err) { /* abaikan */ }
    },
    // Buang id yang sudah tidak ada di keranjang; reset kalau keranjang kosong.
    sync(ids) {
        if (!ids.length) {
            const fresh = { n: 1, rows: {} };
            this.write(fresh);
            return fresh;
        }
        const d = this.read();
        Object.keys(d.rows).forEach((id) => { if (!ids.includes(id)) delete d.rows[id]; });
        this.write(d);
        return d;
    },
    // Menu yang belum punya nomor pesanan = menu baru. Commit = jadikan satu pesanan.
    pending(ids) {
        const d = this.sync(ids);
        return ids.filter((id) => !(id in d.rows));
    },
    commit(ids) {
        const d = this.sync(ids);
        const pending = ids.filter((id) => !(id in d.rows));
        if (pending.length) {
            pending.forEach((id) => { d.rows[id] = d.n; });
            d.n += 1;
            this.write(d);
        }
        return pending.length;
    },
};

// Susun ulang <li data-order-row> dalam list menjadi grup per pesanan, dengan pembatas.
function applyBatches(list) {
    if (!list) return;
    const rows = [...list.querySelectorAll('li[data-order-row]')];
    list.querySelectorAll('li[data-batch-head]').forEach((h) => h.remove());
    if (!rows.length) return;

    const d = batchStore.sync(rows.map((r) => r.dataset.rowId));
    const groups = new Map();
    rows.forEach((r) => {
        const key = r.dataset.rowId in d.rows ? d.rows[r.dataset.rowId] : d.n;
        if (!groups.has(key)) groups.set(key, []);
        groups.get(key).push(r);
    });
    const keys = [...groups.keys()].sort((a, b) => a - b);

    list.innerHTML = '';
    keys.forEach((key, i) => {
        if (keys.length > 1) {
            const isNew = i === keys.length - 1;
            const head = document.createElement('li');
            head.dataset.batchHead = '';
            head.setAttribute('role', 'presentation');
            head.className = 'flex items-center gap-2 pt-2 first:pt-0';
            head.innerHTML =
                '<span class="h-px flex-1 border-t border-dashed border-matcha-300"></span>' +
                `<span class="flex items-center gap-1.5 rounded-full ${isNew ? 'bg-matcha-700 text-white' : 'bg-matcha-100 text-matcha-800'} px-3 py-1 text-[11px] font-bold">` +
                `<i class="bi ${isNew ? 'bi-stars' : 'bi-check2-circle'}"></i>Pesanan ${i + 1}${isNew ? ' · Menu baru' : ''}</span>` +
                '<span class="h-px flex-1 border-t border-dashed border-matcha-300"></span>';
            list.appendChild(head);
        }
        groups.get(key).forEach((r) => list.appendChild(r));
    });
}

function initOrderPanel() {
    const money = (v) => 'Rp ' + Math.round(v).toLocaleString('id-ID');
    const panel = document.querySelector('[data-order-panel]');

    // Halaman keranjang & checkout: cukup beri pembatas
    document.querySelectorAll('ul[data-order-page]').forEach(applyBatches);
    const cartList = document.querySelector('ul[data-order-page="cart"]');
    if (cartList) {
        // Melihat keranjang = pesanan sudah "dikunci"; menu yang ditambah setelahnya jadi pesanan baru.
        const ids = [...cartList.querySelectorAll('li[data-order-row]')].map((r) => r.dataset.rowId);
        const lock = () => batchStore.commit(ids);
        window.addEventListener('pagehide', lock);
        document.querySelector('[data-order-add-more]')?.addEventListener('click', lock);
        document.querySelector('a[href*="checkout"]')?.addEventListener('click', lock);
    }
    if (!document.querySelector('[data-compact-source]') && !panel) return;

    // Toast kecil
    const toast = (msg, isError = false) => {
        let t = document.getElementById('order-toast');
        if (!t) {
            t = document.createElement('div');
            t.id = 'order-toast';
            t.setAttribute('role', 'status');
            document.body.appendChild(t);
        }
        t.className = `fixed bottom-5 left-1/2 z-50 -translate-x-1/2 rounded-full px-5 py-2.5 text-sm font-semibold text-white shadow-lift transition-all duration-300 ${isError ? 'bg-red-600' : 'bg-matcha-900'}`;
        t.textContent = msg;
        t.style.opacity = '1';
        clearTimeout(t._timer);
        t._timer = setTimeout(() => { t.style.opacity = '0'; }, 2600);
    };

    if (!panel) return;

    const el = {
        loading: panel.querySelector('[data-order-loading]'),
        empty: panel.querySelector('[data-order-empty]'),
        list: panel.querySelector('[data-order-items]'),
        count: panel.querySelector('[data-order-count]'),
        subtotal: panel.querySelector('[data-order-subtotal]'),
        total: panel.querySelector('[data-order-total]'),
        commit: panel.querySelector('[data-order-commit]'),
        hint: panel.querySelector('[data-order-hint]'),
        cartLink: panel.querySelector('[data-order-cart-link]'),
    };
    let currentCount = 0;

    const render = (doc) => {
        const src = doc.querySelector('[data-compact-source]');
        const rows = src ? [...src.querySelectorAll('li[data-order-row]')] : [];
        currentCount = Number(src?.dataset.count || 0);
        const subtotal = Number(src?.dataset.subtotal || 0);

        el.list.innerHTML = '';
        rows.forEach((r) => el.list.appendChild(document.importNode(r, true)));
        applyBatches(el.list);

        el.loading.hidden = true;
        el.empty.hidden = rows.length > 0;
        el.list.hidden = rows.length === 0;
        el.count.textContent = `${currentCount} item`;
        el.subtotal.textContent = money(subtotal);
        el.total.textContent = money(subtotal);

        const pending = batchStore.pending(rows.map((r) => r.dataset.rowId)).length;
        el.commit.disabled = pending === 0;
        el.hint.textContent = pending
            ? `${pending} menu baru siap ditambahkan ke pesananmu.`
            : rows.length
                ? 'Pilih menu lain untuk menambah pesanan baru.'
                : 'Tambahkan menu dulu, lalu tekan Tambah Pesanan.';
        el.cartLink.hidden = rows.length === 0;
    };

    const refresh = async () => {
        const res = await fetch(panel.dataset.source, { credentials: 'same-origin', headers: { Accept: 'text/html' } });
        if (!res.ok) throw new Error('http ' + res.status);
        const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
        render(doc);
    };

    const send = async (form) => {
        panel.classList.add('opacity-70', 'pointer-events-none');
        try {
            await fetch(form.action, { method: 'POST', body: new FormData(form), credentials: 'same-origin' });
            await refresh();
        } catch (err) {
            toast('Gagal memperbarui pesanan.', true);
        } finally {
            panel.classList.remove('opacity-70', 'pointer-events-none');
        }
    };

    panel.addEventListener('click', (e) => {
        const step = e.target.closest('[data-qty-step]');
        if (step && !step.disabled) {
            const form = step.closest('form');
            const input = form.querySelector('input[name="qty"]');
            const max = Number(step.dataset.qtyMax || 99);
            const next = Math.min(max, Math.max(1, Number(input.value) + Number(step.dataset.qtyStep)));
            if (next !== Number(input.value)) {
                input.value = next;
                send(form);
            }
        }
    });
    panel.addEventListener('submit', (e) => {
        e.preventDefault();
        send(e.target);
    });

    el.commit.addEventListener('click', () => {
        const ids = [...el.list.querySelectorAll('li[data-order-row]')].map((r) => r.dataset.rowId);
        batchStore.commit(ids);
        window.location.href = panel.dataset.cartUrl;
    });

    window.matchaOrderPanel = {
        refresh,
        count: () => currentCount,
        toast,
        flash: () => {
            panel.classList.add('ring-2', 'ring-matcha-400');
            setTimeout(() => panel.classList.remove('ring-2', 'ring-matcha-400'), 900);
        },
    };

    refresh().catch(() => {
        el.loading.hidden = true;
        el.empty.hidden = false;
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initOrderPanel();
    initCheckout();
    initKatalog();
    initFilterKategori();
});
