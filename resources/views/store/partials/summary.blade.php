<aside class="lg:col-span-4">
    <div class="bg-white border-2 border-ink shadow-hard p-6 lg:sticky lg:top-24">
        <h2 class="font-display uppercase text-3xl leading-none">Özet</h2>
        <p class="font-mono text-[11px] uppercase tracking-wider text-tas-500 mt-1">// sipariş özeti</p>
        @if(! ($cta ?? false))
            <ul class="mt-5 space-y-4 max-h-80 overflow-y-auto">
                @foreach($lines as $l)
                    <li class="flex gap-3">
                        <div class="relative w-14 shrink-0 aspect-[4/5] bg-tas-100 border-2 border-ink"><img src="{{ $l->image }}" alt="" class="h-full w-full object-cover"><span class="absolute -top-2 -right-2 h-5 min-w-5 px-1 bg-kirmizi text-white text-[10px] font-bold grid place-items-center">{{ $l->qty }}</span></div>
                        <div class="flex-1 min-w-0 text-sm"><p class="font-medium truncate">{{ $l->product->name }}</p><p class="text-xs text-tas-500">{{ $l->color }}@if($l->size) · {{ $l->size }}@endif</p></div>
                        <p class="text-sm font-semibold">{{ tl($l->total) }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
        <dl class="mt-6 space-y-3 text-sm font-mono">
            <div class="flex justify-between"><dt class="text-tas-700">Ara toplam</dt><dd class="font-semibold">{{ tl($totals['subtotal']) }}</dd></div>
            <div class="flex justify-between"><dt class="text-tas-700">Kargo</dt><dd class="font-semibold">{{ $totals['shipping'] > 0 ? tl($totals['shipping']) : 'Ücretsiz' }}</dd></div>
            @if($totals['shipping'] > 0)
                @php($pct = min(100, $totals['subtotal'] / max(1, $totals['free_limit']) * 100))
                <div class="pt-1"><div class="h-3 border-2 border-ink bg-white"><div class="h-full bg-kirmizi" style="width: {{ $pct }}%"></div></div><p class="mt-2 text-xs text-tas-500">Ücretsiz kargo için {{ tl($totals['free_limit'] - $totals['subtotal']) }} daha ekle.</p></div>
            @endif
            <div class="flex justify-between border-t-2 border-ink pt-4 text-base"><dt class="font-bold uppercase">Toplam</dt><dd class="font-bold text-2xl">{{ tl($totals['total']) }}</dd></div>
        </dl>
        @if($cta ?? false)
            <a href="{{ route('checkout') }}" class="btn-red w-full mt-6 h-14">Demo siparişe geç @include('partials.icon', ['name' => 'arrow', 'class' => 'h-4 w-4'])</a>
        @endif
        <div class="mt-5 flex gap-2.5 bg-asit border-2 border-ink p-3 text-xs text-ink">
            <span class="shrink-0 mt-0.5">@include('partials.icon', ['name' => 'info', 'class' => 'h-4 w-4'])</span>
            <p>Bu bir <strong>demo mağazadır</strong>. Gerçek ödeme alınmaz, kart veya banka bilgisi istenmez. Oluşturulan siparişler “DEMO” olarak işaretlenir.</p>
        </div>
    </div>
</aside>
