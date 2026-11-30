@extends('layouts.admin')
@section('title', 'Ana sayfa bannerları')
@section('actions')<a href="{{ route('admin.banners.create') }}" class="a-btn-primary">+ Yeni banner</a>@endsection
@section('content')
<p class="text-sm text-tas-500 mb-4">Bannerlar ana sayfadaki hero alanında bu sırayla döner. İlk bannerın başlığı yerine Ayarlar'daki “Ana sayfa sloganı” gösterilir.</p>
<div class="space-y-3">
    @forelse($banners as $b)
        <div class="a-card p-3 flex flex-col sm:flex-row gap-4 sm:items-center">
            <div class="relative w-full sm:w-56 h-32 rounded overflow-hidden bg-ink shrink-0">@if($b->image)<img src="{{ asset($b->image) }}" class="h-full w-full object-cover" alt="">@endif<span class="absolute top-2 left-2 rounded bg-white px-1.5 text-xs font-bold">#{{ $loop->iteration }}</span></div>
            <div class="flex-1 min-w-0">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-tas-500">{{ $b->eyebrow }}</p>
                <p class="font-semibold">{{ $b->title }}</p>
                <p class="text-sm text-tas-500 line-clamp-1">{{ $b->subtitle }}</p>
                <p class="text-xs mt-1">{!! $b->is_active ? '<span class="text-emerald-700 font-semibold">Aktif</span>' : '<span class="text-tas-500">Pasif</span>' !!} · Buton: {{ $b->button_text ?: '–' }} → <span class="font-mono">{{ $b->button_url }}</span></p>
            </div>
            <div class="flex gap-1.5 shrink-0">
                <form method="post" action="{{ route('admin.banners.move', [$b, 'yukari']) }}">@csrf @method('PATCH')<button class="a-btn-ghost h-8 px-2" @disabled($loop->first) title="Yukarı taşı">@include('partials.icon', ['name' => 'up', 'class' => 'h-4 w-4'])</button></form>
                <form method="post" action="{{ route('admin.banners.move', [$b, 'asagi']) }}">@csrf @method('PATCH')<button class="a-btn-ghost h-8 px-2" @disabled($loop->last) title="Aşağı taşı">@include('partials.icon', ['name' => 'down', 'class' => 'h-4 w-4'])</button></form>
                <a href="{{ route('admin.banners.edit', $b) }}" class="a-btn-ghost h-8">Düzenle</a>
                <form method="post" action="{{ route('admin.banners.destroy', $b) }}" onsubmit="return confirm('Banner silinsin mi?')">@csrf @method('DELETE')<button class="a-btn-danger h-8">Sil</button></form>
            </div>
        </div>
    @empty
        <div class="a-card p-10 text-center text-tas-500">Henüz banner yok.</div>
    @endforelse
</div>
@endsection
