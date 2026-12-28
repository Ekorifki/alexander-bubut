@extends('layouts.public')

@section('title', '403 — Akses Ditolak')

@section('content')
@php
    $role = auth()->user()?->role;
    $homeUrl = match ($role) {
        'admin' => route('admin.dashboard'),
        'marketing' => route('marketing.dashboard'),
        'produksi' => route('produksi.dashboard'),
        default => route('login'),
    };
@endphp
<div class="min-h-screen bg-canvas flex items-center justify-center px-5 py-12">
    <div class="w-full max-w-md rounded-2xl bg-white border border-slate-200/80 shadow-sm p-8 text-center animate-fade-up">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-600 border border-rose-200 mb-4">
            <i data-lucide="shield-alert" class="w-7 h-7"></i>
        </div>
        <span class="font-mono-tech text-xs font-bold uppercase tracking-widest text-rose-600">403 // AKSES DITOLAK</span>
        <h1 class="font-display text-2xl font-bold text-navy mt-2">Akses Terbatas</h1>
        <p class="mt-2 text-sm text-slate-600">
            Peran Anda saat ini (<strong class="text-navy uppercase">{{ $role ?? 'Tamu' }}</strong>) tidak memiliki izin untuk membuka halaman ini.
        </p>
        <div class="mt-6 flex items-center justify-center gap-2.5">
            <a href="{{ $homeUrl }}" class="btn btn-primary btn-sm">Dashboard</a>
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-neutral btn-sm">Ganti Akun</button>
                </form>
            @endauth
        </div>
    </div>
</div>
@endsection
