@props(['title' => 'Dashboard'])

@php
    $role = auth()->user()?->role ?? 'admin';
    $roleBadge = match ($role) {
        'admin' => ['label' => 'Admin', 'cls' => 'bg-blue-50 text-primary border-blue-200'],
        'marketing' => ['label' => 'Marketing', 'cls' => 'bg-sky-50 text-sky-700 border-sky-200'],
        default => ['label' => 'Produksi', 'cls' => 'bg-amber-50 text-amber-700 border-amber-200'],
    };
@endphp

<header class="sticky top-0 z-20 bg-white/90 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-8 h-16 flex items-center justify-between gap-4 print:hidden">
    <div class="flex items-center gap-3 min-w-0">
        <!-- Mobile Drawer Trigger -->
        <button
            type="button"
            @click="sidebarOpen = true"
            class="lg:hidden p-2 rounded-xl bg-surface-indigo text-navy hover:bg-blue-100 cursor-pointer"
            aria-label="Menu"
        >
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>

        <!-- SINGLE Desktop Collapse/Expand Toggle -->
        <button
            type="button"
            @click="toggleSidebar()"
            class="hidden lg:inline-flex p-2 rounded-xl text-slate-500 hover:bg-surface-indigo hover:text-primary transition-colors cursor-pointer"
            :title="sidebarCollapsed ? 'Buka Sidebar' : 'Tutup Sidebar'"
            aria-label="Toggle Sidebar"
        >
            <i :data-lucide="sidebarCollapsed ? 'panel-left-open' : 'panel-left-close'" class="w-4.5 h-4.5"></i>
        </button>

        <h1 class="font-display text-lg sm:text-xl font-bold text-navy truncate">{{ $title }}</h1>
    </div>

    <div class="flex items-center gap-2.5 shrink-0">
        <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold {{ $roleBadge['cls'] }}">
            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
            {{ $roleBadge['label'] }}
        </span>
    </div>
</header>
