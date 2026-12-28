@props(['active' => 'dashboard'])

@php
    $user = auth()->user();
    $role = $user?->role ?? 'admin';
    $homeRoute = match ($role) {
        'admin' => route('admin.dashboard'),
        'marketing' => route('marketing.dashboard'),
        'produksi' => route('produksi.dashboard'),
        default => route('landing'),
    };
    $pendingProgres = $role === 'admin' ? \App\Models\WorkOrder::where('status_wo', 'Menunggu End Progress')->count() : 0;
    $pendingNota = $role === 'admin' ? \App\Models\NotaPembayaran::where('status_pembayaran', 'Menunggu Validasi')->count() : 0;
    $firstProdWo = $role === 'produksi' ? (\App\Models\WorkOrder::orderByDesc('created_at')->value('id_work_order') ?? 'WO-2026-002') : null;

    $menu = match ($role) {
        'admin' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'href' => route('admin.dashboard'), 'badge' => 0],
            ['key' => 'wo', 'label' => 'Work Order', 'icon' => 'clipboard-list', 'href' => route('work-orders.create'), 'badge' => 0],
            ['key' => 'progres', 'label' => 'Progres', 'icon' => 'check-square', 'href' => route('admin.progres.index'), 'badge' => $pendingProgres],
            ['key' => 'nota', 'label' => 'Nota', 'icon' => 'receipt-text', 'href' => route('admin.nota.index'), 'badge' => $pendingNota],
        ],
        'marketing' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'href' => route('marketing.dashboard'), 'badge' => 0],
            ['key' => 'wo', 'label' => 'Work Order', 'icon' => 'clipboard-list', 'href' => route('work-orders.create'), 'badge' => 0],
        ],
        default => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'href' => route('produksi.dashboard'), 'badge' => 0],
            ['key' => 'progres', 'label' => 'Progres', 'icon' => 'wrench', 'href' => route('produksi.work-order.show', $firstProdWo), 'badge' => 0],
        ],
    };

    $initials = collect(explode(' ', $user?->nama_lengkap ?? 'U'))
        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<!-- DESKTOP FIXED SIDEBAR (>= lg, NO duplicate toggle inside header!) -->
<aside
    class="hidden lg:flex fixed inset-y-0 left-0 z-30 flex-col bg-navy text-white border-r border-blue-900/50 transition-all duration-300 ease-in-out print:hidden"
    :class="sidebarCollapsed ? 'w-20' : 'w-64'"
>
    <!-- Top Brand -->
    <div
        class="shrink-0 h-16 border-b border-white/10 flex items-center transition-all duration-300"
        :class="sidebarCollapsed ? 'justify-center px-2' : 'px-5'"
    >
        <a x-show="!sidebarCollapsed" href="{{ $homeRoute }}" class="inline-flex flex-col leading-none min-w-0">
            <span class="font-mono-tech text-[8px] font-semibold uppercase tracking-[0.2em] text-blue-200/75 mb-0.5 truncate">Bengkel Mesin &amp; Bubut</span>
            <img src="{{ asset('assets/logo/alexander.svg') }}" alt="PT Alexander Cipta Karya" class="h-6 w-auto object-contain object-left">
        </a>
        <a
            x-show="sidebarCollapsed"
            href="{{ $homeRoute }}"
            class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 border border-white/15 font-display text-lg font-extrabold text-crimson hover:bg-white/15 transition-colors"
            title="PT Alexander Cipta Karya"
            style="display: none"
        >A</a>
    </div>

    <!-- Scrollable Navigation -->
    <div class="flex-1 py-4 px-3 space-y-5" :class="sidebarCollapsed ? 'overflow-visible' : 'overflow-y-auto'">
        <div x-show="!sidebarCollapsed" class="px-3 py-2 rounded-xl bg-white/[0.06] border border-white/10 flex items-center justify-between">
            <span class="font-mono-tech text-[10px] uppercase tracking-wider text-blue-200/75">Role</span>
            <span class="font-mono-tech text-[11px] font-bold text-white uppercase">{{ $role }}</span>
        </div>

        <nav class="space-y-1.5">
            @foreach ($menu as $item)
                @php $isActive = $active === $item['key']; @endphp
                <a
                    href="{{ $item['href'] }}"
                    class="group relative flex items-center rounded-xl text-sm font-semibold transition-all duration-200 {{ $isActive ? 'bg-primary text-white shadow-[0_8px_20px_-6px_rgba(29,78,216,0.65)]' : 'text-slate-300 hover:bg-white/[0.08] hover:text-white' }}"
                    :class="sidebarCollapsed ? 'justify-center px-0 py-3' : 'gap-3 px-3.5 py-2.5'"
                >
                    <i data-lucide="{{ $item['icon'] }}" class="w-4.5 h-4.5 shrink-0"></i>
                    <span x-show="!sidebarCollapsed" class="flex-1 truncate">{{ $item['label'] }}</span>
                    @if ($item['badge'] > 0)
                        <span x-show="!sidebarCollapsed" class="font-mono-tech text-[10px] font-bold px-1.5 py-0.5 rounded-full {{ $isActive ? 'bg-white/20 text-white' : 'bg-amber-400/20 text-amber-300' }}">{{ $item['badge'] }}</span>
                        <span x-show="sidebarCollapsed" class="absolute top-1.5 right-2.5 h-2 w-2 rounded-full bg-amber-400 ring-2 ring-navy" style="display: none"></span>
                    @endif
                    <span x-show="sidebarCollapsed" class="pointer-events-none absolute left-full ml-3 z-50 rounded-lg bg-navy-footer px-2.5 py-1.5 text-xs font-semibold text-white shadow-xl border border-blue-800/80 whitespace-nowrap opacity-0 -translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-150" style="display: none">
                        {{ $item['label'] }}
                    </span>
                </a>
            @endforeach
        </nav>

        <div class="pt-4 border-t border-white/10 space-y-1.5">
            <a href="{{ route('tracking.show', ['token' => 'DEMO-WO-001']) }}" class="group relative flex items-center rounded-xl text-xs font-medium text-slate-300 hover:bg-white/[0.08] hover:text-white" :class="sidebarCollapsed ? 'justify-center px-0 py-2.5' : 'gap-3 px-3.5 py-2'">
                <i data-lucide="radar" class="w-4 h-4 text-[#60A5FA] shrink-0"></i>
                <span x-show="!sidebarCollapsed">Tracking</span>
                <span x-show="sidebarCollapsed" class="pointer-events-none absolute left-full ml-3 z-50 rounded-lg bg-navy-footer px-2.5 py-1.5 text-xs font-semibold text-white shadow-xl border border-blue-800/80 whitespace-nowrap opacity-0 -translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-150" style="display: none">Tracking</span>
            </a>
            <a href="{{ route('landing') }}" class="group relative flex items-center rounded-xl text-xs font-medium text-slate-300 hover:bg-white/[0.08] hover:text-white" :class="sidebarCollapsed ? 'justify-center px-0 py-2.5' : 'gap-3 px-3.5 py-2'">
                <i data-lucide="globe" class="w-4 h-4 text-[#60A5FA] shrink-0"></i>
                <span x-show="!sidebarCollapsed">Beranda</span>
                <span x-show="sidebarCollapsed" class="pointer-events-none absolute left-full ml-3 z-50 rounded-lg bg-navy-footer px-2.5 py-1.5 text-xs font-semibold text-white shadow-xl border border-blue-800/80 whitespace-nowrap opacity-0 -translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-150" style="display: none">Beranda</span>
            </a>
        </div>
    </div>

    <!-- Pinned Bottom Profile & Logout -->
    <div class="shrink-0 border-t border-white/10 bg-navy-footer/70 p-3">
        <div x-show="!sidebarCollapsed" class="space-y-3">
            <div class="flex items-center gap-2.5 px-1">
                <div class="h-9 w-9 rounded-full bg-primary text-white flex items-center justify-center font-mono-tech text-xs font-bold shrink-0">{{ $initials }}</div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-white truncate">{{ $user?->nama_lengkap }}</p>
                    <p class="text-[11px] text-blue-200/75 uppercase font-mono-tech truncate">{{ $role }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-600 border border-rose-400/25 px-3 py-2 text-xs font-semibold text-rose-200 hover:text-white transition-colors cursor-pointer">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>

        <div x-show="sidebarCollapsed" class="flex flex-col items-center gap-2" style="display: none">
            <div class="h-9 w-9 rounded-full bg-primary text-white flex items-center justify-center font-mono-tech text-xs font-bold" title="{{ $user?->nama_lengkap }}">{{ $initials }}</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="group relative flex h-9 w-9 items-center justify-center rounded-lg bg-rose-500/15 hover:bg-rose-600 text-rose-200 hover:text-white transition-colors cursor-pointer" aria-label="Logout">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    <span class="pointer-events-none absolute left-full ml-3 z-50 rounded-lg bg-navy-footer px-2.5 py-1.5 text-xs font-semibold text-white shadow-xl border border-blue-800/80 whitespace-nowrap opacity-0 -translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-150">Logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- MOBILE SLIDE-OVER DRAWER (< lg) -->
<div x-show="sidebarOpen" x-transition.opacity.duration.200ms @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-[1px] lg:hidden print:hidden" style="display: none"></div>

<aside
    class="fixed inset-y-0 left-0 z-50 w-64 bg-navy text-white flex flex-col justify-between border-r border-blue-900/50 transition-transform duration-300 ease-in-out lg:hidden print:hidden"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    <div class="shrink-0 h-16 px-4 border-b border-white/10 flex items-center justify-between">
        <a href="{{ $homeRoute }}" class="inline-flex flex-col leading-none">
            <span class="font-mono-tech text-[8px] font-semibold uppercase tracking-[0.2em] text-blue-200/75 mb-0.5">Bengkel Mesin &amp; Bubut</span>
            <img src="{{ asset('assets/logo/alexander.svg') }}" alt="PT Alexander Cipta Karya" class="h-6 w-auto object-contain">
        </a>
        <button type="button" @click="sidebarOpen = false" class="p-1.5 rounded-lg text-blue-200 hover:bg-white/10 cursor-pointer" aria-label="Tutup">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto p-4 space-y-5">
        <nav class="space-y-1.5">
            @foreach ($menu as $item)
                @php $isActive = $active === $item['key']; @endphp
                <a href="{{ $item['href'] }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold {{ $isActive ? 'bg-primary text-white' : 'text-slate-300 hover:bg-white/[0.08] hover:text-white' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0"></i>
                    <span class="flex-1">{{ $item['label'] }}</span>
                    @if ($item['badge'] > 0)
                        <span class="font-mono-tech text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-amber-400/20 text-amber-300">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>

    <div class="shrink-0 p-4 border-t border-white/10 bg-navy-footer/70 space-y-3">
        <div class="flex items-center gap-2.5">
            <div class="h-9 w-9 rounded-full bg-primary text-white flex items-center justify-center font-mono-tech text-xs font-bold shrink-0">{{ $initials }}</div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-bold text-white truncate">{{ $user?->nama_lengkap }}</p>
                <p class="text-[11px] text-blue-200/75 uppercase font-mono-tech">{{ $role }}</p>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-600 border border-rose-400/25 px-3 py-2 text-xs font-semibold text-rose-200 hover:text-white cursor-pointer">
                <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
