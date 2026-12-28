@extends('layouts.app', ['activeNav' => 'progres', 'pageTitle' => 'Verifikasi Progres'])

@section('title', 'Verifikasi Progres')

@section('content')
<div class="space-y-6">
    <!-- Tabs -->
    <div class="inline-flex items-center gap-1 rounded-xl bg-white border border-slate-200 p-1 shadow-2xs">
        <a href="{{ route('admin.progres.index', ['tab' => 'pending']) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-semibold {{ $tab === 'pending' ? 'bg-primary text-white shadow-xs' : 'text-slate-600 hover:bg-soft-blue' }}">
            <span>Menunggu End Progress</span>
            <span class="font-mono-tech px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $tab === 'pending' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">{{ $pendingOrders->count() }}</span>
        </a>
        <a href="{{ route('admin.progres.index', ['tab' => 'all']) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-semibold {{ $tab === 'all' ? 'bg-primary text-white shadow-xs' : 'text-slate-600 hover:bg-soft-blue' }}">
            <span>Semua WO</span>
            <span class="font-mono-tech px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $tab === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $allOrders->count() }}</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- LEFT LIST (4 cols) -->
        <div class="lg:col-span-4 space-y-2.5">
            @forelse ($visibleOrders as $wo)
                <a
                    href="{{ route('admin.progres.index', ['tab' => $tab, 'wo' => $wo->id_work_order]) }}"
                    class="block rounded-2xl border p-4 transition-all {{ $selectedWo && $selectedWo->id_work_order === $wo->id_work_order ? 'bg-white border-primary ring-2 ring-primary/15 shadow-sm' : 'bg-white border-slate-200/80 hover:border-blue-border' }}"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono-tech text-xs font-bold text-primary">{{ $wo->id_work_order }}</span>
                        <x-status-badge :status="$wo->status_wo" />
                    </div>
                    <p class="font-bold text-sm text-navy mt-1.5 truncate">{{ $wo->pelanggan->nama_pelanggan }}</p>
                    <p class="text-xs text-slate-500 truncate mt-0.5">{{ $wo->barang->first()?->nama_barang ?? '-' }}</p>
                </a>
            @empty
                <div class="card p-8 text-center">
                    <p class="font-display text-sm font-bold text-navy">Semua Terverifikasi</p>
                    <a href="{{ route('admin.progres.index', ['tab' => 'all']) }}" class="btn btn-soft btn-sm mt-3">Lihat Semua</a>
                </div>
            @endforelse
        </div>

        <!-- RIGHT DETAIL (8 cols) -->
        <div class="lg:col-span-8">
            @if ($selectedWo)
                <div class="space-y-6">
                    <section class="card p-6">
                        <div class="flex flex-wrap items-start justify-between gap-4 pb-4 border-b border-slate-200/80">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono-tech text-xs font-bold text-primary bg-surface-indigo px-2.5 py-1 rounded-md">{{ $selectedWo->id_work_order }}</span>
                                    <x-status-badge :status="$selectedWo->status_wo" />
                                </div>
                                <h2 class="font-display text-xl font-bold text-navy mt-2">{{ $selectedWo->pelanggan->nama_pelanggan }}</h2>
                            </div>
                            <a href="{{ route('work-orders.show', $selectedWo->id_work_order) }}" class="btn btn-neutral btn-sm">Detail WO</a>
                        </div>

                        <div class="mt-4 flex items-center justify-between gap-3">
                            @if ($selectedWo->status_wo !== 'Selesai')
                                <span class="text-xs font-semibold text-amber-700">Menunggu pengesahan akhir</span>
                                <button
                                    type="button"
                                    @click="askConfirm({ title: 'Selesaikan {{ $selectedWo->id_work_order }}?', message: 'Status WO milik {{ $selectedWo->pelanggan->nama_pelanggan }} akan disahkan menjadi Selesai (Final).', action: '{{ route('admin.progres.end', $selectedWo->id_work_order) }}', method: 'POST', confirmText: 'Ya, Selesaikan', variant: 'primary' })"
                                    class="btn btn-primary btn-sm"
                                >
                                    <i data-lucide="check-square" class="w-4 h-4"></i>
                                    <span>Selesaikan</span>
                                </button>
                            @else
                                <span class="badge badge-emerald">Selesai (Final)</span>
                                @if ($selectedWo->nota)
                                    <a href="{{ route('admin.nota.show', $selectedWo->nota->id_nota) }}" class="btn btn-primary btn-sm">Kelola Nota &rarr;</a>
                                @else
                                    <a href="{{ route('admin.nota.create', ['wo' => $selectedWo->id_work_order]) }}" class="btn btn-primary btn-sm">Buat Nota &rarr;</a>
                                @endif
                            @endif
                        </div>
                    </section>

                    <section class="card p-6">
                        <h3 class="font-display text-base font-bold text-navy pb-4 mb-5 border-b border-slate-200/80">Dokumentasi Produksi</h3>
                        @forelse ($selectedWo->progres as $log)
                            <div class="flex flex-col sm:flex-row gap-4 rounded-xl border border-slate-200 p-4 mb-3 last:mb-0">
                                @if ($log->dokumentasi_progres)
                                    <button type="button" @click="openLightbox(@js($log->dokumentasi_progres), @js($log->catatan_pengerjaan))" class="shrink-0 cursor-pointer">
                                        <img src="{{ $log->dokumentasi_progres }}" alt="Dokumentasi" class="w-full sm:w-36 h-28 rounded-xl object-cover border border-slate-200">
                                    </button>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <x-status-badge :status="$log->status_progres" />
                                        <span class="font-mono-tech text-[11px] text-slate-400">{{ $log->tanggal_update->format('d M Y, H:i') }}</span>
                                    </div>
                                    <p class="text-xs text-slate-700 mt-2 leading-relaxed">{{ $log->catatan_pengerjaan }}</p>
                                    <p class="text-[11px] text-slate-400 mt-1.5">{{ $log->operator?->nama_lengkap ?? 'Produksi' }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-slate-300 bg-soft-blue/40 p-8 text-center text-xs text-slate-500">
                                Belum ada dokumentasi dari Produksi.
                            </div>
                        @endforelse
                    </section>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
