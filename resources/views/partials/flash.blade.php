@php($flash = session('success') ?? session('error') ?? session('warning'))
@if($flash || session('cart_added') || $errors->any())
<div x-data="{ show: true }" x-init="setTimeout(() => show = false, {{ session('cart_added') ? 7000 : 5000 }})" x-show="show" x-transition
     class="fixed z-[60] bottom-4 inset-x-4 sm:inset-x-auto sm:right-6 sm:bottom-6 sm:w-96" role="status" aria-live="polite">
    @if(session('cart_added'))
        <div class="bg-ink text-white p-4 shadow-2xl">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 h-6 w-6 grid place-items-center bg-kirmizi shrink-0">@include('partials.icon', ['name' => 'check', 'class' => 'h-4 w-4', 'sw' => 2.5])</span>
                <div class="flex-1"><p class="text-sm font-semibold">Sepete eklendi</p><p class="text-xs text-white/70 mt-0.5">{{ session('cart_added') }}</p></div>
                <button @click="show = false" aria-label="Kapat">@include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])</button>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-2"><button @click="show = false" class="btn-outline-light h-10 text-xs">Alışverişe devam</button><a href="{{ route('cart.index') }}" class="btn-red h-10 text-xs">Sepete git</a></div>
        </div>
    @else
        <div class="flex items-start gap-3 p-4 shadow-2xl {{ session('error') || $errors->any() ? 'bg-kirmizi text-white' : (session('warning') ? 'bg-amber-400 text-ink' : 'bg-ink text-white') }}">
            <div class="flex-1 text-sm">
                @if($flash) <p class="font-medium">{{ $flash }}</p> @endif
                @if($errors->any() && ! $flash)
                    <p class="font-semibold">Lütfen formu kontrol edin:</p>
                    <ul class="mt-1 list-disc list-inside text-xs opacity-90">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                @endif
            </div>
            <button @click="show = false" aria-label="Kapat">@include('partials.icon', ['name' => 'x', 'class' => 'h-4 w-4'])</button>
        </div>
    @endif
</div>
@endif
