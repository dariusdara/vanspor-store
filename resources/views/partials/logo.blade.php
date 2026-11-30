@php($logo = setting('logo'))
@if($logo)
    <img src="{{ asset($logo) }}" alt="{{ setting('store_name') }}" class="h-9 w-auto">
@else
    <span class="inline-flex items-center gap-2 {{ $light ?? false ? 'text-white' : 'text-ink' }}">
        <span class="font-display text-[28px] leading-none tracking-[-.01em] uppercase">{{ \Illuminate\Support\Str::of(setting('store_name'))->before(' ') ?: 'VANSPOR' }}</span>
        <span class="-rotate-6 bg-kirmizi text-white font-mono text-[9px] font-bold tracking-[.12em] px-1.5 py-1 leading-none">{{ \Illuminate\Support\Str::of(setting('store_name'))->after(' ') ?: 'STORE' }}</span>
    </span>
@endif
