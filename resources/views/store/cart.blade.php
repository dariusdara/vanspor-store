@extends('layouts.store')
@section('title', 'Sepetim')

@section('content')
<div class="container-x pt-10 lg:pt-14">
    <p class="eyebrow">// {{ $lines->sum('qty') }} parça</p>
    <h1 class="h-display text-5xl lg:text-8xl mt-2 leading-[0.9]">Sepetim</h1>
    @if($lines->isEmpty())
        <div class="mt-10 py-24 text-center border-2 border-dashed border-ink bg-white">
            <span class="inline-block text-tas-300">@include('partials.icon', ['name' => 'bag', 'class' => 'h-16 w-16', 'sw' => 1.2])</span>
            <p class="h-display text-4xl mt-4">Sepet bomboş.</p>
            <p class="mt-2 text-tas-700">Yeni drop'a bir göz at, sokak seni bekliyor.</p>
            <a href="{{ route('shop') }}" class="btn-primary mt-6">Alışverişe başla</a>
        </div>
    @else
        <div class="mt-10 grid lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8">
                <div class="hidden sm:grid grid-cols-12 pb-3 border-b-2 border-ink font-mono text-[11px] font-bold uppercase tracking-wider text-tas-500">
                    <span class="col-span-6">Ürün</span><span class="col-span-3 text-center">Adet</span><span class="col-span-3 text-right">Toplam</span>
                </div>
                @foreach($lines as $l)
                    <div class="grid grid-cols-12 gap-4 items-center py-6 border-b-2 border-ink/10">
                        <div class="col-span-12 sm:col-span-6 flex gap-4">
                            <a href="{{ route('product', $l->product) }}" class="w-24 shrink-0 aspect-[4/5] bg-tas-100 overflow-hidden border-2 border-ink"><img src="{{ $l->image }}" alt="{{ $l->product->name }}" class="h-full w-full object-cover"></a>
                            <div class="min-w-0">
                                <a href="{{ route('product', $l->product) }}" class="font-display uppercase text-lg leading-tight hover:text-kirmizi">{{ $l->product->name }}</a>
                                <p class="font-mono text-[11px] text-tas-500 mt-1">{{ $l->product->code }}</p>
                                <p class="text-sm text-tas-700 mt-1">@if($l->color)Renk: {{ $l->color }}@endif @if($l->size) · {{ $l->size }}@endif</p>
                                <p class="font-mono text-sm mt-1">{{ tl($l->unit) }}</p>
                                <form method="post" action="{{ route('cart.remove', $l->key) }}" class="mt-2">@csrf @method('DELETE')
                                    <button class="inline-flex items-center gap-1 text-xs text-tas-500 hover:text-kirmizi">@include('partials.icon', ['name' => 'trash', 'class' => 'h-3.5 w-3.5']) Kaldır</button>
                                </form>
                            </div>
                        </div>
                        <form method="post" action="{{ route('cart.update', $l->key) }}" class="col-span-7 sm:col-span-3 flex sm:justify-center" x-data="{ q: {{ $l->qty }} }">
                            @csrf @method('PATCH')
                            <div class="flex items-center border-2 border-ink h-11 bg-white">
                                <button type="submit" name="qty" :value="q - 1" value="{{ $l->qty - 1 }}" class="h-full w-10 grid place-items-center hover:bg-ink hover:text-white" aria-label="Azalt">@include('partials.icon', ['name' => 'minus', 'class' => 'h-4 w-4'])</button>
                                <span class="w-10 text-center font-mono font-bold">{{ $l->qty }}</span>
                                <button type="submit" name="qty" :value="q + 1" value="{{ $l->qty + 1 }}" class="h-full w-10 grid place-items-center hover:bg-ink hover:text-white disabled:opacity-30" @disabled($l->qty >= 10) aria-label="Arttır">@include('partials.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])</button>
                            </div>
                        </form>
                        <p class="col-span-5 sm:col-span-3 text-right font-mono font-bold text-lg">{{ tl($l->total) }}</p>
                    </div>
                @endforeach
                <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 mt-6 font-mono text-xs font-bold uppercase tracking-wider hover:text-kirmizi"><span class="rotate-180">@include('partials.icon', ['name' => 'arrow', 'class' => 'h-4 w-4'])</span> Alışverişe devam et</a>
            </div>
            @include('store.partials.summary', ['cta' => true])
        </div>
    @endif
</div>
@endsection
