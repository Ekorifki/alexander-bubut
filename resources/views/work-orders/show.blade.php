@extends('layouts.app', ['activeNav' => 'wo', 'pageTitle' => $wo->id_work_order])

@section('title', $wo->id_work_order)

@section('content')
@php
    $trackingUrl = url('/tracking?token=' . $wo->qr_token);
    $isAdmin = auth()->user()->role === 'admin';
    $homeUrl = $isAdmin ? route('admin.dashboard') : route('marketing.dashboard');
    $woCreated = session('wo_created');
@endphp
<div
    x-data="{
        qrDataUrl: '',
        copied: false,
        createdModalOpen: {{ $woCreated ? 'true' : 'false' }},
        async init() {
            this.qrDataUrl = await window.QRCode.toDataURL(@js($trackingUrl), { width: 320, margin: 2, color: { dark: '#0B1E47', light: '#FFFFFF' } });
            window.refreshIcons?.();
        },
        downloadQr() {
            if (!this.qrDataUrl) return;
            const a = document.createElement('a');
            a.href = this.qrDataUrl;
            a.download = 'QR-{{ $wo->id_work_order }}.png';
            a.click();
        },
        copyLink() {
            navigator.clipboard?.writeText(@js($trackingUrl));
            this.copied = true;
            setTimeout(() => this.copied = false, 2000);
        }
    }"
    class="space-y-6"
>
    <!-- 2-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- LEFT (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
            <section class="card p-6">
                <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-slate-200/80">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono-tech text-xs font-bold text-primary bg-surface-indigo px-2.5 py-1 rounded-md">{{ $wo->id_work_order }}</span>
                            <x-status-badge :status="$wo->status_wo" />
                        </div>
                        <h2 class="font-display text-2xl font-bold text-navy mt-2">{{ $wo->pelanggan->nama_pelanggan }}</h2>
                        <p class="text-xs text-slate-500 mt-1">{{ $wo->pelanggan->alamat_pelanggan }}</p>
                    </div>
                    <div class="text-left sm:text-right">
                        <p class="font-mono-tech text-xs text-slate-400">Tanggal WO</p>
                        <p class="font-mono-tech text-sm font-bold text-navy mt-0.5">{{ $wo->tanggal_wo->format('Y-m-d') }}</p>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="rounded-xl bg-soft-blue border border-blue-border p-3.5">
                        <p class="text-slate-500">Telepon / WA</p>
                        <p class="font-mono-tech font-bold text-navy mt-1">{{ $wo->pelanggan->nomor_telepon }}</p>
                    </div>
                    <div class="rounded-xl bg-soft-blue border border-blue-border p-3.5">
                        <p class="text-slate-500">Estimasi Biaya</p>
                        <p class="font-mono-tech font-bold text-navy mt-1">Rp {{ number_format($wo->total_estimasi_biaya, 0, ',', '.') }}</p>
                    </div>
                </div>
            </section>

            <!-- Daftar Barang -->
            <section class="card overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200/80 flex items-center justify-between">
                    <h3 class="font-display text-base font-bold text-navy">Item Barang</h3>
                    <span class="font-mono-tech text-xs text-slate-500">{{ $wo->barang->count() }} item</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach ($wo->barang as $idx => $item)
                        <div class="px-6 py-4 flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-bold text-navy">{{ $item->nama_barang }}</p>
                                @if ($item->spesifikasi_barang)
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $item->spesifikasi_barang }}</p>
                                @endif
                            </div>
                            <span class="font-mono-tech text-xs font-semibold text-navy bg-slate-100 px-2.5 py-1 rounded-lg shrink-0">{{ $item->jumlah }} {{ $item->satuan }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- Progres Terbaru -->
            <section class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display text-base font-bold text-navy">Progres Terbaru</h3>
                    <span class="font-mono-tech text-xs text-slate-500">{{ $wo->progres->count() }} log</span>
                </div>

                @forelse ($wo->progres as $log)
                    <div class="flex flex-col sm:flex-row gap-4 rounded-xl border border-slate-200 p-4 mb-3 last:mb-0">
                        @if ($log->dokumentasi_progres)
                            <button type="button" @click="openLightbox(@js($log->dokumentasi_progres), @js($log->status_progres))" class="shrink-0 cursor-pointer">
                                <img src="{{ $log->dokumentasi_progres }}" alt="Progres" class="w-full sm:w-28 h-24 rounded-lg object-cover border border-slate-200">
                            </button>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <x-status-badge :status="$log->status_progres" />
                                <span class="font-mono-tech text-[11px] text-slate-400">{{ $log->tanggal_update->format('d M Y, H:i') }}</span>
                            </div>
                            <p class="text-xs text-slate-700 mt-2">{{ $log->catatan_pengerjaan }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">{{ $log->operator?->nama_lengkap ?? 'Produksi' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 bg-soft-blue/40 p-6 text-center text-xs text-slate-500">
                        Belum ada pembaruan progres.
                    </div>
                @endforelse
            </section>
        </div>

        <!-- RIGHT (4 cols) -->
        <div class="lg:col-span-4 space-y-6">
            <!-- QR Card -->
            <section class="card p-5 text-center">
                <p class="font-mono-tech text-[10.5px] font-bold uppercase tracking-wider text-primary">QR Tracking</p>
                <div class="my-3.5 flex justify-center">
                    <img x-show="qrDataUrl" :src="qrDataUrl" alt="QR {{ $wo->id_work_order }}" class="w-40 h-40 rounded-xl border border-slate-200 bg-white p-2">
                </div>
                <p class="font-mono-tech text-xs font-bold text-navy mb-4">{{ $wo->qr_token }}</p>
                <div class="space-y-2">
                    <button type="button" @click="downloadQr()" class="btn btn-primary btn-sm w-full">
                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                        <span>Unduh QR</span>
                    </button>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" @click="copyLink()" class="btn btn-soft btn-sm w-full">
                            <span x-text="copied ? 'Tersalin!' : 'Salin Link'"></span>
                        </button>
                        <a href="{{ $trackingUrl }}" target="_blank" class="btn btn-neutral btn-sm w-full">Buka</a>
                    </div>
                </div>
            </section>

            <!-- Nota Status -->
            <section class="card p-5">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-display text-sm font-bold text-navy">Nota</h3>
                    <x-status-badge :status="$wo->nota?->status_pembayaran ?? ''" />
                </div>
                <p class="font-display text-2xl font-bold text-navy">Rp {{ number_format($wo->nota?->total_biaya ?? $wo->total_estimasi_biaya, 0, ',', '.') }}</p>

                @if ($isAdmin)
                    <div class="mt-4 pt-4 border-t border-slate-100 space-y-2">
                        @if ($wo->status_wo !== 'Selesai')
                            <button
                                type="button"
                                @click="askConfirm({ title: 'Selesaikan {{ $wo->id_work_order }}?', message: 'Status WO akan menjadi Selesai (Final).', action: '{{ route('admin.progres.end', $wo->id_work_order) }}', method: 'POST', confirmText: 'Ya, Selesaikan', variant: 'primary' })"
                                class="btn btn-primary btn-sm w-full"
                            >
                                <i data-lucide="check-square" class="w-4 h-4"></i>
                                <span>Selesaikan</span>
                            </button>
                        @endif
                        @if ($wo->nota)
                            <a href="{{ route('admin.nota.show', $wo->nota->id_nota) }}" class="btn btn-soft btn-sm w-full">Kelola Nota &rarr;</a>
                        @elseif ($wo->status_wo === 'Selesai')
                            <a href="{{ route('admin.nota.create', ['wo' => $wo->id_work_order]) }}" class="btn btn-primary btn-sm w-full">Buat Nota &rarr;</a>
                        @endif
                    </div>
                @endif
            </section>

            <!-- Contextual Actions -->
            <section class="card p-4 grid grid-cols-2 gap-2">
                <a href="{{ route('work-orders.edit', $wo->id_work_order) }}" class="btn btn-neutral btn-sm w-full">
                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                    <span>Edit</span>
                </a>
                <button
                    type="button"
                    @click="askConfirm({ title: 'Hapus {{ $wo->id_work_order }}?', message: 'Work Order milik {{ $wo->pelanggan->nama_pelanggan }} akan dihapus permanen.', action: '{{ route('work-orders.destroy', $wo->id_work_order) }}' })"
                    class="btn btn-danger btn-sm w-full"
                >
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    <span>Hapus</span>
                </button>
            </section>
        </div>
    </div>

    <!-- Auto-Opened QR Success Modal After Creating WO -->
    @if ($woCreated)
        <div x-show="createdModalOpen" x-transition.opacity class="fixed inset-0 z-[94] flex items-center justify-center bg-navy/60 backdrop-blur-xs p-4" style="display: none">
            <div @click.outside="createdModalOpen = false" class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl border border-slate-200 text-center">
                <h3 class="font-display text-lg font-bold text-navy">{{ $woCreated['id'] }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $woCreated['customer'] }}</p>

                @if ($woCreated['gateway_sent'])
                    <div class="mt-3 rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-xs font-semibold text-emerald-700">
                        {{ $woCreated['gateway_message'] }}
                    </div>
                @else
                    <div class="mt-3 rounded-xl bg-amber-50 border border-amber-300 px-3 py-2 text-xs font-semibold text-amber-900">
                        {{ $woCreated['gateway_message'] }}
                    </div>
                @endif

                <div class="my-4 flex flex-col items-center">
                    <img x-show="qrDataUrl" :src="qrDataUrl" alt="QR" class="w-44 h-44 rounded-xl border border-slate-200 bg-white p-2">
                    <span class="mt-1.5 font-mono-tech text-[11px] font-semibold text-slate-500">{{ $woCreated['token'] }}</span>
                </div>

                <div class="space-y-2">
                    <button type="button" @click="downloadQr()" class="btn btn-primary btn-sm w-full">Unduh QR</button>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" @click="copyLink()" class="btn btn-soft btn-sm w-full"><span x-text="copied ? 'Tersalin!' : 'Salin Link'"></span></button>
                        <a href="{{ $woCreated['tracking_url'] }}" target="_blank" class="btn btn-neutral btn-sm w-full">Tracking</a>
                    </div>
                    <button type="button" @click="createdModalOpen = false" class="w-full py-1.5 text-xs font-semibold text-slate-500 hover:text-navy cursor-pointer">Tutup</button>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
