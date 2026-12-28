@extends('layouts.app', ['activeNav' => 'dashboard', 'pageTitle' => 'Dashboard Admin'])

@section('title', 'Dashboard Admin')

@section('content')
@php $currentStatus = request('status', 'Semua'); @endphp
<div class="space-y-6">
    <!-- 4 Minimalist KPI Cards -->
    <section class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach ([
            ['label' => 'WO Aktif', 'val' => $stats['aktif'], 'icon' => 'clipboard-list'],
            ['label' => 'Diproses', 'val' => $stats['proses'], 'icon' => 'cog'],
            ['label' => 'Perlu Validasi', 'val' => $stats['validasi'], 'icon' => 'shield-check'],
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

    <!-- Work Order Table Card -->
    <section class="card overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-200/80 flex items-center justify-between gap-4">
            <h2 class="font-display text-lg font-bold text-navy">Work Order</h2>
            <a href="{{ route('work-orders.create') }}" class="btn btn-primary btn-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Buat WO</span>
            </a>
        </div>

        <!-- Search & Status Filter Pills -->
        <div class="px-5 sm:px-6 py-3.5 bg-soft-blue/60 border-b border-slate-200/80 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="relative w-full md:max-w-xs">
                <input type="hidden" name="status" value="{{ $currentStatus }}">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input name="q" value="{{ request('q') }}" type="search" placeholder="Cari ID WO / Pelanggan..." class="w-full rounded-xl bg-white border border-slate-200 pl-10 pr-4 py-2 text-sm text-navy focus:border-primary focus:outline-none">
            </form>

            <div class="inline-flex items-center gap-1 rounded-xl bg-white border border-slate-200 p-1 self-start md:self-auto">
                @foreach (['Semua', 'Antrean', 'Proses', 'Selesai'] as $st)
                    <a
                        href="{{ route('admin.dashboard', ['status' => $st, 'q' => request('q')]) }}"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $currentStatus === $st ? 'bg-primary text-white shadow-xs' : 'text-slate-600 hover:bg-soft-blue hover:text-navy' }}"
                    >{{ $st }}</a>
                @endforeach
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-mono-tech uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-5">ID WO</th>
                        <th class="py-3 px-5">Pelanggan</th>
                        <th class="py-3 px-5">Status</th>
                        <th class="py-3 px-5">Nota</th>
                        <th class="py-3 px-5">Tanggal</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($orders as $wo)
                        <tr class="hover:bg-soft-blue/50 transition-colors">
                            <td class="py-3.5 px-5 font-mono-tech text-xs font-bold text-navy">{{ $wo->id_work_order }}</td>
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy">{{ $wo->pelanggan->nama_pelanggan }}</p>
                                <p class="text-xs text-slate-400 truncate max-w-[220px]">{{ $wo->barang->first()?->nama_barang ?? '-' }}</p>
                            </td>
                            <td class="py-3.5 px-5"><x-status-badge :status="$wo->status_wo" /></td>
                            <td class="py-3.5 px-5"><x-status-badge :status="$wo->nota?->status_pembayaran ?? ''" /></td>
                            <td class="py-3.5 px-5 font-mono-tech text-xs text-slate-500">{{ $wo->tanggal_wo->format('Y-m-d') }}</td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <a href="{{ route('work-orders.show', $wo->id_work_order) }}" class="p-2 rounded-lg text-slate-500 hover:bg-surface-indigo hover:text-primary" title="Detail"><i data-lucide="eye" class="w-4 h-4"></i></a>
                                    <a href="{{ route('work-orders.edit', $wo->id_work_order) }}" class="p-2 rounded-lg text-slate-500 hover:bg-surface-indigo hover:text-primary" title="Edit"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                                    <button type="button" @click="openQr(@js($wo->id_work_order), @js($wo->pelanggan->nama_pelanggan), @js($wo->qr_token), @js(url('/tracking?token='.$wo->qr_token)))" class="p-2 rounded-lg text-slate-500 hover:bg-surface-indigo hover:text-primary cursor-pointer" title="QR Code"><i data-lucide="qr-code" class="w-4 h-4"></i></button>
                                    <button type="button" @click="askConfirm({ title: 'Hapus {{ $wo->id_work_order }}?', message: 'Data Work Order milik {{ $wo->pelanggan->nama_pelanggan }} akan dihapus permanen.', action: '{{ route('work-orders.destroy', $wo->id_work_order) }}' })" class="p-2 rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600 cursor-pointer" title="Hapus"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <p class="font-display text-sm font-bold text-navy">Data tidak ditemukan</p>
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-soft btn-sm mt-3">Reset</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
