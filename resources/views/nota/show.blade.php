@extends('layouts.app', ['activeNav' => 'nota', 'pageTitle' => $nota->id_nota])

@section('title', $nota->id_nota)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- LEFT (7 cols): Printable Invoice Document -->
    <div class="lg:col-span-7 space-y-4">
        <div class="no-print flex items-center justify-between">
            <a href="{{ route('admin.nota.index') }}" class="btn btn-neutral btn-sm">&larr; Kembali</a>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.nota.edit', $nota->id_nota) }}" class="btn btn-soft btn-sm">Edit</a>
                <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak PDF</span>
                </button>
            </div>
        </div>

        <section id="printable-nota" class="card p-6 sm:p-8 bg-white text-navy">
            <div class="flex flex-wrap items-start justify-between gap-4 pb-6 border-b-2 border-navy">
                <div>
                    <span class="font-mono-tech text-[9px] font-bold uppercase tracking-[0.2em] text-slate-500 block mb-1">Bengkel Mesin &amp; Bubut</span>
                    <img src="{{ asset('assets/logo/alexander.svg') }}" alt="PT Alexander Cipta Karya" class="h-8 w-auto">
                    <p class="text-xs text-slate-500 mt-2">Jl. Supriyadi, Purwokerto, Kab. Banyumas</p>
                    <p class="font-mono-tech text-[11px] text-slate-500">+62 812-2817-8282 &bull; (0281) 633002</p>
                </div>
                <div class="text-left sm:text-right">
                    <p class="font-display text-2xl font-bold text-navy">NOTA</p>
                    <p class="font-mono-tech text-xs font-bold text-primary mt-1">{{ $nota->id_nota }}</p>
                    <p class="font-mono-tech text-[11px] text-slate-500 mt-0.5">{{ $nota->tanggal_nota->format('Y-m-d') }}</p>
                    <div class="mt-3"><x-status-badge :status="$nota->status_pembayaran" /></div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 py-5 border-b border-slate-200 text-xs">
                <div>
                    <p class="font-mono-tech text-[10px] uppercase text-slate-400">Pelanggan</p>
                    <p class="font-bold text-sm text-navy mt-1">{{ $nota->workOrder?->pelanggan?->nama_pelanggan }}</p>
                    <p class="text-slate-600 mt-0.5">{{ $nota->workOrder?->pelanggan?->alamat_pelanggan }}</p>
                </div>
                <div class="text-right">
                    <p class="font-mono-tech text-[10px] uppercase text-slate-400">Work Order</p>
                    <p class="font-mono-tech font-bold text-sm text-navy mt-1">{{ $nota->id_work_order }}</p>
                    <p class="font-mono-tech text-slate-500 mt-0.5">{{ $nota->workOrder?->pelanggan?->nomor_telepon }}</p>
                </div>
            </div>

            <table class="w-full text-left border-collapse mt-5 text-xs">
                <thead>
                    <tr class="border-b border-slate-300 text-[10.5px] font-mono-tech uppercase text-slate-500">
                        <th class="py-2.5">Deskripsi</th>
                        <th class="py-2.5 text-center">Qty</th>
                        <th class="py-2.5 text-right">Harga</th>
                        <th class="py-2.5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($nota->rincian_biaya ?? [] as $it)
                        <tr>
                            <td class="py-3 font-semibold text-navy">{{ $it['nama'] }}</td>
                            <td class="py-3 text-center font-mono-tech">{{ $it['qty'] }}</td>
                            <td class="py-3 text-right font-mono-tech">Rp {{ number_format($it['harga_satuan'], 0, ',', '.') }}</td>
                            <td class="py-3 text-right font-mono-tech font-bold text-navy">Rp {{ number_format($it['qty'] * $it['harga_satuan'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-5 pt-4 border-t-2 border-slate-200 flex items-center justify-between">
                <span class="text-xs font-bold text-slate-600">Total Tagihan</span>
                <span class="font-display text-xl font-bold text-navy">Rp {{ number_format($nota->total_biaya, 0, ',', '.') }}</span>
            </div>
        </section>
    </div>

    <!-- RIGHT (5 cols): Payment Validation Panel -->
    <div class="no-print lg:col-span-5 space-y-5">
        <section class="card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-base font-bold text-navy">Validasi Pembayaran</h2>
                <x-status-badge :status="$nota->status_pembayaran" />
            </div>

            <div class="rounded-xl bg-soft-blue border border-blue-border p-4">
                <p class="text-[11px] font-mono-tech uppercase text-slate-500">Total</p>
                <p class="font-display text-2xl font-bold text-navy mt-0.5">Rp {{ number_format($nota->total_biaya, 0, ',', '.') }}</p>
            </div>

            @if ($nota->bukti_pembayaran)
                <button type="button" @click="openLightbox(@js($nota->bukti_pembayaran), 'Bukti Pembayaran {{ $nota->id_nota }}')" class="group relative block w-full overflow-hidden rounded-xl border border-slate-200 bg-navy cursor-pointer">
                    <img src="{{ $nota->bukti_pembayaran }}" alt="Bukti Transfer" class="w-full h-60 object-cover group-hover:scale-105 transition-transform duration-500">
                    <span class="absolute bottom-2.5 right-2.5 inline-flex items-center gap-1 rounded-lg bg-white/95 px-2.5 py-1 text-[11px] font-bold text-navy">
                        <i data-lucide="zoom-in" class="w-3.5 h-3.5 text-primary"></i>
                        <span>Zoom</span>
                    </span>
                </button>
            @else
                <div class="rounded-xl border border-dashed border-slate-300 bg-soft-blue/40 p-8 text-center text-xs text-slate-500">
                    Belum ada bukti transfer dari pelanggan.
                </div>
            @endif

            <form action="{{ route('admin.nota.validate', $nota->id_nota) }}" method="POST" class="grid grid-cols-3 gap-2 pt-2">
                @csrf
                <button type="submit" name="decision" value="Ditolak" class="btn btn-danger btn-sm w-full">Tolak</button>
                <button type="submit" name="decision" value="DP" class="btn btn-soft btn-sm border border-blue-border w-full">DP</button>
                <button type="submit" name="decision" value="Lunas" class="btn btn-sm bg-emerald-600 hover:bg-emerald-700 text-white w-full">Lunas</button>
            </form>
        </section>
    </div>
</div>
@endsection
