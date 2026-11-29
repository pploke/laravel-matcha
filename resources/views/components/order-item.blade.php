@props(['row', 'editable' => true])

{{-- Kartu satu menu di panel "Pesanan Saya" (gaya kartu bergaris putus-putus) --}}
<li data-order-row data-row-id="{{ $row['row_id'] }}"
    class="flex items-center gap-3 rounded-2xl border border-dashed border-matcha-300 bg-white p-2.5">
    <div class="h-12 w-12 shrink-0 overflow-hidden rounded-full ring-2 ring-matcha-100">
        <x-drink-image :src="$row['image']" :tone="$row['tone']" :alt="$row['name']" :rounded="false" />
    </div>

    <div class="min-w-0 flex-1 leading-tight">
        <div class="truncate text-[13px] font-bold text-matcha-900" title="{{ $row['name'] }}">{{ $row['name'] }}</div>
        <div class="mt-0.5 truncate text-[11px] text-stone-500">
            {{ $row['variant_name'] ?? 'Tanpa varian' }} · Manis {{ $row['sweet'] }}@if (! empty($row['note'])) · {{ $row['note'] }}@endif
        </div>
        <div class="mt-1 flex items-center justify-between gap-2">
            <span class="text-[13px] font-extrabold text-matcha-700">Rp {{ number_format((int) $row['unit_price'], 0, ',', '.') }}</span>

            @if ($editable)
                <span class="flex items-center gap-1.5">
                    <form method="POST" action="{{ route('cart.update', $row['row_id']) }}" class="flex items-center gap-1.5">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="qty" value="{{ $row['qty'] }}">
                        <button type="button" aria-label="Kurangi" data-qty-step="-1" @disabled($row['qty'] <= 1)
                            class="flex h-5 w-5 items-center justify-center rounded-full bg-matcha-100 text-matcha-800 transition hover:bg-matcha-200 disabled:cursor-not-allowed disabled:opacity-40">
                            <i class="bi bi-dash text-xs"></i>
                        </button>
                        <span class="w-4 text-center text-xs font-bold text-matcha-900">{{ $row['qty'] }}</span>
                        <button type="button" aria-label="Tambah" data-qty-step="1" data-qty-max="{{ $row['stock'] ?? 99 }}"
                            @disabled($row['qty'] >= ($row['stock'] ?? 99))
                            class="flex h-5 w-5 items-center justify-center rounded-full bg-matcha-100 text-matcha-800 transition hover:bg-matcha-200 disabled:cursor-not-allowed disabled:opacity-40">
                            <i class="bi bi-plus text-xs"></i>
                        </button>
                    </form>
                    <form method="POST" action="{{ route('cart.remove', $row['row_id']) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" aria-label="Hapus {{ $row['name'] }}" title="Hapus"
                            class="flex h-5 w-5 items-center justify-center rounded-full text-stone-400 transition hover:bg-red-50 hover:text-red-600">
                            <i class="bi bi-x-lg text-[10px]"></i>
                        </button>
                    </form>
                </span>
            @else
                <span class="rounded-full bg-matcha-50 px-2 py-0.5 text-[11px] font-bold text-matcha-800">×{{ $row['qty'] }}</span>
            @endif
        </div>
    </div>
</li>
