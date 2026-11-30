@extends('layouts.admin')
@section('title', 'Şifre değiştir')
@section('content')
<div class="max-w-lg a-card p-6">
    @if(auth()->user()->must_change_password)
        <div class="mb-5 rounded-md bg-amber-50 border border-amber-200 p-3 text-sm text-amber-900">Bu bir ilk giriş. Panelin geri kalanını kullanmadan önce demo şifrenizi kendi belirlediğiniz güçlü bir şifreyle değiştirin.</div>
    @endif
    <form method="post" action="{{ route('admin.password.update') }}" class="space-y-4">
        @csrf @method('PUT')
        <div><label class="a-label">Mevcut şifre</label><input type="password" name="current_password" class="a-input" required autocomplete="current-password"></div>
        <div><label class="a-label">Yeni şifre</label><input type="password" name="password" class="a-input" required autocomplete="new-password" minlength="10"><p class="text-xs text-tas-500 mt-1">En az 10 karakter, harf ve rakam içermeli.</p></div>
        <div><label class="a-label">Yeni şifre (tekrar)</label><input type="password" name="password_confirmation" class="a-input" required autocomplete="new-password"></div>
        <button class="a-btn-primary">Şifreyi güncelle</button>
    </form>
</div>
@endsection
