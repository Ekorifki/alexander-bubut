@extends('layouts.public')

@section('title', 'Masuk — PT Alexander Cipta Karya')

@section('content')
<div
    x-data="{
        username: @js(old('username', '')),
        password: '',
        showPassword: false,
        quickFill(u) {
            this.username = u;
            this.password = 'password123';
        }
    }"
    class="min-h-screen flex bg-canvas"
>
    <!-- LEFT PANEL: Logo + Workshop Photo + 1-Line Tagline -->
    <aside class="hidden lg:flex lg:w-[46%] relative overflow-hidden bg-navy text-white flex-col justify-between p-12">
        <img src="{{ asset('assets/images/login-workshop-bg.jpg') }}" alt="Workshop PT Alexander Cipta Karya" class="absolute inset-0 h-full w-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-br from-[#0B1E47]/92 via-[#0B1E47]/80 to-[#1D4ED8]/65"></div>

        <div class="relative z-10">
            <a href="{{ route('landing') }}" class="inline-flex flex-col leading-none">
                <span class="font-mono-tech text-[10px] font-semibold uppercase tracking-[0.22em] text-blue-200/85 mb-1">Bengkel Mesin &amp; Bubut</span>
                <img src="{{ asset('assets/logo/alexander.svg') }}" alt="PT Alexander Cipta Karya" class="h-9 w-auto object-contain">
            </a>
        </div>

        <div class="relative z-10 max-w-sm">
            <h1 class="font-display text-3xl font-bold leading-tight text-white">
                Sistem Work Order &amp; Tracking Workshop.
            </h1>
        </div>

        <div class="relative z-10 text-xs text-blue-200/70">
            &copy; 2026 PT Alexander Cipta Karya
        </div>
    </aside>

    <!-- RIGHT PANEL: Minimalist Form -->
    <main class="flex-1 flex flex-col justify-between bg-white px-5 sm:px-10 lg:px-14 py-8">
        <div class="flex items-center justify-between gap-4 max-w-sm w-full mx-auto">
            <a href="{{ route('landing') }}" class="lg:hidden inline-flex">
                <img src="{{ asset('assets/logo/alexander.svg') }}" alt="PT Alexander Cipta Karya" class="h-6 w-auto">
            </a>
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-primary lg:ml-0 ml-auto">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Beranda</span>
            </a>
        </div>

        <div class="w-full max-w-sm mx-auto my-auto py-8 animate-fade-up">
            <h2 class="font-display text-3xl font-bold text-navy mb-6">Masuk</h2>

            @if ($errors->any())
                <div class="mb-4 flex items-center gap-2.5 rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-rose-700">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <p class="text-xs font-medium">{{ $errors->first() }}</p>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="username" class="form-label">Username</label>
                    <input id="username" name="username" x-model="username" type="text" required autocomplete="username" placeholder="admin / marketing / produksi" class="form-input">
                </div>

                <div>
                    <label for="password" class="form-label">Password</label>
                    <div class="relative">
                        <input id="password" name="password" x-model="password" :type="showPassword ? 'text' : 'password'" required autocomplete="current-password" placeholder="••••••••" class="form-input pr-11">
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 p-1 text-slate-400 hover:text-navy cursor-pointer">
                            <i :data-lucide="showPassword ? 'eye-off' : 'eye'" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-full py-3 mt-1">Masuk</button>
            </form>

            <!-- 3 Compact Demo Pills -->
            <div class="mt-7 pt-5 border-t border-slate-100">
                <p class="font-mono-tech text-[10.5px] font-semibold uppercase tracking-wider text-slate-400 mb-2.5">Akun Demo</p>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" @click="quickFill('admin')" class="rounded-full border border-blue-border bg-soft-blue hover:bg-primary hover:text-white hover:border-primary px-3 py-1.5 text-xs font-semibold text-navy transition-colors cursor-pointer">Admin</button>
                    <button type="button" @click="quickFill('marketing')" class="rounded-full border border-blue-border bg-soft-blue hover:bg-primary hover:text-white hover:border-primary px-3 py-1.5 text-xs font-semibold text-navy transition-colors cursor-pointer">Marketing</button>
                    <button type="button" @click="quickFill('produksi')" class="rounded-full border border-blue-border bg-soft-blue hover:bg-primary hover:text-white hover:border-primary px-3 py-1.5 text-xs font-semibold text-navy transition-colors cursor-pointer">Produksi</button>
                </div>
            </div>
        </div>

        <div class="max-w-sm w-full mx-auto text-center text-xs text-slate-400">
            <a href="{{ route('tracking.show', ['token' => 'DEMO-WO-001']) }}" class="font-semibold text-primary hover:underline">Lacak Pesanan &rarr;</a>
        </div>
    </main>
</div>
@endsection
