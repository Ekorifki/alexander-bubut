@extends('layouts.app', ['activeNav' => 'nota', 'pageTitle' => 'Nota'])

@section('title', 'Nota & Pembayaran')

@section('content')
<div class="space-y-6">
    <!-- Status Tabs + Create CTA -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="inline-flex flex-wrap items-center gap-1 rounded-xl bg-white border border-slate-200 p-1 shadow-2xs">
            @foreach (['Semua', 'Belum Bayar', 'Menunggu Validasi', 'DP', 'Lunas', 'Ditolak'] as $st)
                <a
                    href="{{ route('admin.nota.index', ['status' => $st, 'q' => $q]) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $status === $st ? 'bg-primary text-white shadow-xs' : 'text-slate-600 hover:bg-soft-blue hover:text-navy' }}"
                >
                    <span>{{ $st }}</span>
                    @if ($st === 'Menunggu Validasi' && $pendingValidationCount > 0)
                        <span class="font-mono-tech px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $status === $st ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">{{ $pendingValidationCount }}</span>
                    @endif
                </a>
            @endforeach
        </div>

        <a href="{{ route('admin.nota.create') }}" class="btn btn-primary btn-sm self-start lg:self-auto">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Buat Nota</span>
        </a>
    </div>

    <section class="card overflow-hidden">
        <div class="px-5 sm:px-6 py-3.5 bg-soft-blue/60 border-b border-slate-200/80 flex items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.nota.index') }}" class="relative w-full max-w-xs">
                <input type="hidden" name="status" value="{{ $status }}">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input name="q" value="{{ $q }}" type="search" placeholder="Cari Nota / WO / Pelanggan..." class="w-full rounded-xl bg-white border border-slate-200 pl-10 pr-4 py-2 text-sm text-navy focus:border-primary focus:outline-none">
            </form>
            <span class="font-mono-tech text-xs text-slate-500">{{ $notas->count() }} nota</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-mono-tech uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-5">No. Nota</th>
                        <th class="py-3 px-5">Pelanggan</th>
                        <th class="py-3 px-5">Total</th>
                        <th class="py-3 px-5">Status</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($notas as $nota)
                        <tr class="hover:bg-soft-blue/45 transition-colors">
                            <td class="py-3.5 px-5">
                                <p class="font-mono-tech text-xs font-bold text-primary">{{ $nota->id_nota }}</p>
                                <p class="font-mono-tech text-[11px] text-slate-400">{{ $nota->id_work_order }}</p>
                            </td>
                            <td class="py-3.5 px-5 font-semibold text-navy">{{ $nota->workOrder?->pelanggan?->nama_pelanggan ?? '-' }}</td>
                            <td class="py-3.5 px-5 font-mono-tech text-xs font-bold text-navy">Rp {{ number_format($nota->total_biaya, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-5"><x-status-badge :status="$nota->status_pembayaran" /></td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    @if ($nota->status_pembayaran === 'Menunggu Validasi')
                                        <a href="{{ route('admin.nota.show', $nota->id_nota) }}" class="btn btn-primary btn-sm">Validasi</a>
                                    @else
                                        <a href="{{ route('admin.nota.show', $nota->id_nota) }}" class="p-2 rounded-lg text-slate-500 hover:bg-surface-indigo hover:text-primary" title="Pratinjau / Cetak"><i data-lucide="printer" class="w-4 h-4"></i></a>
                                    @endif
                                    <a href="{{ route('admin.nota.edit', $nota->id_nota) }}" class="p-2 rounded-lg text-slate-500 hover:bg-surface-indigo hover:text-primary" title="Edit"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-sm font-bold text-navy">Tidak ada nota</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
