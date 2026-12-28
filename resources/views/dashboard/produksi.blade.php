@extends('layouts.app', ['activeNav' => 'dashboard', 'pageTitle' => 'Dashboard Produksi'])

@section('title', 'Dashboard Produksi')

@section('content')
@php $currentStatus = request('status', 'Semua'); @endphp
<div class="space-y-6">
    <!-- 4 Minimalist KPI Cards -->
    <section class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach ([
            ['label' => 'Aktif', 'val' => $stats['aktif'], 'icon' => 'wrench'],
            ['label' => 'Antrean', 'val' => $stats['antrean'], 'icon' => 'clock'],
            ['label' => 'Diproses', 'val' => $stats['proses'], 'icon' => 'cog'],
            ['label' => 'Selesai', 'val' => $stats['selesai'], 'icon' => 'check-circle-2'],
        ] as $kpi)
            <div class="card p-5 flex items-center justify-between gap-4 hover:border-blue-border transition-colors">
                <div>
                    <p class="font-display text-3xl font-bold text-navy leading-none">{{ $kpi['val'] }}</p>
                    <p class="text-xs font-semibold text-slate-500 mt-2">{{ $kpi['label'] }}</p>
                </div>
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-surface-indigo text-primary border border-blue-border">
                    <i data-lucide="{{ $kpi['icon'] }}" class="w-5 h-5"></i>
                </span>
            </div>
        @endforeach
    </section>

    <section class="card overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-200/80 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <h2 class="font-display text-lg font-bold text-navy">Antrean Produksi</h2>
            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5">
                <form method="GET" action="{{ route('produksi.dashboard') }}" class="relative w-full sm:w-56">
                    <input type="hidden" name="status" value="{{ $currentStatus }}">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input name="q" value="{{ request('q') }}" type="search" placeholder="Cari WO / Pelanggan..." class="w-full rounded-xl bg-soft-blue border border-slate-200 pl-10 pr-4 py-1.5 text-sm text-navy focus:bg-white focus:border-primary focus:outline-none">
                </form>
                <div class="inline-flex items-center gap-1 rounded-xl bg-soft-blue border border-slate-200 p-1 self-start">
                    @foreach (['Semua', 'Antrean', 'Proses', 'Selesai'] as $st)
                        <a href="{{ route('produksi.dashboard', ['status' => $st, 'q' => request('q')]) }}" class="px-3 py-1 rounded-lg text-xs font-semibold {{ $currentStatus === $st ? 'bg-primary text-white shadow-xs' : 'text-slate-600 hover:text-navy' }}">{{ $st }}</a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($orders as $wo)
                @php
                    $latestPhoto = $wo->progres->first(fn ($p) => ! empty($p->dokumentasi_progres))?->dokumentasi_progres;
                    $pct = match ($wo->status_wo) {
                        'Selesai', 'Menunggu End Progress' => 100,
                        'Proses' => 60,
                        default => 10,
                    };
                @endphp
                <div class="p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-soft-blue/45 transition-colors">
                    <div class="flex items-center gap-4 min-w-0 flex-1">
                        <div class="h-14 w-14 rounded-xl overflow-hidden bg-surface-indigo border border-blue-border shrink-0 flex items-center justify-center">
                            @if ($latestPhoto)
                                <img src="{{ $latestPhoto }}" alt="{{ $wo->id_work_order }}" class="h-full w-full object-cover">
                            @else
                                <i data-lucide="wrench" class="w-5 h-5 text-primary/60"></i>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono-tech text-xs font-bold text-primary">{{ $wo->id_work_order }}</span>
                                <x-status-badge :status="$wo->status_wo" />
                            </div>
                            <h3 class="font-semibold text-sm text-navy mt-1 truncate">{{ $wo->pelanggan->nama_pelanggan }} — {{ $wo->barang->first()?->nama_barang ?? '-' }}</h3>
                            <div class="mt-2 flex items-center gap-2.5 max-w-xs">
                                <div class="flex-1 h-1.5 rounded-full bg-slate-200 overflow-hidden">
                                    <div class="h-full rounded-full {{ $pct === 100 ? 'bg-emerald-500' : ($pct > 10 ? 'bg-primary' : 'bg-amber-400') }}" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="font-mono-tech text-[11px] font-bold text-navy">{{ $pct }}%</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('produksi.work-order.show', $wo->id_work_order) }}" class="btn btn-primary btn-sm shrink-0 self-start sm:self-center">
                        <span>Progres</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            @empty
                <div class="py-12 text-center">
                    <p class="font-display text-sm font-bold text-navy">Data tidak ditemukan</p>
                    <a href="{{ route('produksi.dashboard') }}" class="btn btn-soft btn-sm mt-3">Reset</a>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
