@php($logo = setting('logo'))
@if($logo)
    <img src="{{ asset($logo) }}" alt="{{ setting('store_name') }}" class="h-9 w-auto">
@else
    <span class="inline-flex items-center gap-2.5 {{ $light ?? false ? 'text-white' : 'text-ink' }}">
        <svg viewBox="0 0 40 40" class="h-9 w-9 shrink-0" aria-hidden="true">
            <rect width="40" height="40" fill="#7A1428"/>
            <path d="M9 9h6l5 14 5-14h6l-8.5 21h-5z" fill="#fff"/>
            <path d="M6 33q3.5-2.5 7 0t7 0 7 0 7 0" stroke="#C8102E" stroke-width="2.2" fill="none"/>
        </svg>
        <span class="leading-none">
            <span class="block font-display text-[19px] tracking-tight">{{ \Illuminate\Support\Str::of(setting('store_name'))->before(' ') ?: 'VANSPOR' }}</span>
            <span class="block text-[9px] font-semibold tracking-[.42em] mt-0.5 {{ $light ?? false ? 'text-white/70' : 'text-tas-500' }}">{{ \Illuminate\Support\Str::of(setting('store_name'))->after(' ') ?: 'STORE' }}</span>
        </span>
    </span>
@endif
