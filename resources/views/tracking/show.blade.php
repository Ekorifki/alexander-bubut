@extends('layouts.public')

@section('title', 'Tracking Pesanan — PT Alexander Cipta Karya')

@section('content')
@php
    $initialTab = request('tab', 'progres');
    $pct = match ($wo?->status_wo) {
        'Selesai' => 100,
        'Menunggu End Progress' => 95,
        'Proses' => 60,
        default => 10,
    };
    $canUpload = in_array($wo?->nota?->status_pembayaran, ['Belum Bayar', 'DP', 'Ditolak'], true);
@endphp
<div
    x-data="{
        activeTab: '{{ $initialTab }}',
        previewUrl: null,
        fileName: '',
        demoProof: '',
        proofError: '',
        lightbox: { open: false, src: '', title: '' },
        handleProof(file) {
            this.proofError = '';
            this.demoProof = '';
            if (!file) return;
            if (!/\.(jpe?g|png)$/i.test(file.name)) { this.proofError = 'Hanya menerima JPG atau PNG.'; return; }
            if (file.size > 5 * 1024 * 1024) { this.proofError = 'Ukuran maksimal 5 MB.'; return; }
            this.fileName = file.name;
            this.previewUrl = URL.createObjectURL(file);
        },
        useDemoProof() {
            this.proofError = '';
            this.demoProof = '/assets/images/about-storefront.jpg';
            this.previewUrl = this.demoProof;
            this.fileName = 'bukti-transfer-demo.jpg';
        },
        clearProof() {
            this.previewUrl = null;
            this.fileName = '';
            this.demoProof = '';
            if (this.$refs.proofInput) this.$refs.proofInput.value = '';
        }
    }"
    class="min-h-screen bg-soft-blue text-navy py-6 sm:py-10 px-4"
>
    <div class="max-w-lg mx-auto space-y-4">
        <!-- Brand Header -->
        <div class="no-print flex items-center justify-between">
            <a href="{{ route('landing') }}" class="inline-flex flex-col leading-none">
                <span class="font-mono-tech text-[8.5px] font-semibold uppercase tracking-[0.18em] text-slate-500 mb-0.5">Bengkel Mesin &amp; Bubut</span>
                <img src="{{ asset('assets/logo/alexander.svg') }}" alt="PT Alexander Cipta Karya" class="h-6 w-auto">
            </a>
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-primary">
                <i data-lucide="home" class="w-3.5 h-3.5"></i>
                <span>Beranda</span>
            </a>
        </div>

        @if (! $wo)
            <!-- INVALID / NOT FOUND TOKEN -->
            <div class="card p-7 text-center animate-fade-up">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 border border-amber-200 mb-4">
                    <i data-lucide="search-x" class="w-7 h-7"></i>
                </div>
                <h1 class="font-display text-lg font-bold text-navy">Tautan Pelacakan Tidak Valid</h1>
                <p class="text-xs text-slate-600 mt-1.5">Pesanan tidak ditemukan untuk kode <code class="font-mono-tech font-bold text-primary">{{ $token ?: '(kosong)' }}</code>.</p>

                <form action="{{ route('tracking.show') }}" method="GET" class="mt-5 flex gap-2">
                    <input name="token" type="text" placeholder="Masukkan Kode WO..." class="form-input text-sm">
                    <button type="submit" class="btn btn-primary btn-sm shrink-0">Cek</button>
                </form>

                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-center gap-3 text-xs">
                    <a href="{{ route('tracking.show', ['token' => 'DEMO-WO-001']) }}" class="font-mono-tech font-bold text-primary hover:underline">Demo: DEMO-WO-001 &rarr;</a>
                </div>
            </div>
        @else
            <!-- VALID WORK ORDER: Compact Parcel-Tracker Header -->
            <section class="no-print card p-5 bg-white">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="font-mono-tech text-[11px] font-bold text-primary bg-surface-indigo px-2.5 py-0.5 rounded-md">{{ $wo->id_work_order }}</span>
                        <h1 class="font-display text-lg font-bold text-navy mt-1.5">{{ $wo->pelanggan->nama_pelanggan }}</h1>
                    </div>
                    <x-status-badge :status="$wo->status_wo" />
                </div>
                <div class="mt-4 flex items-center gap-3">
                    <div class="flex-1 h-2 rounded-full bg-slate-200 overflow-hidden">
                        <div class="h-full rounded-full {{ $pct === 100 ? 'bg-emerald-500' : 'bg-primary' }}" style="width: {{ $pct }}%"></div>
                    </div>
                    <span class="font-mono-tech text-xs font-bold text-primary">{{ $pct }}%</span>
                </div>
            </section>

            <!-- 2 Tabs -->
            <div class="no-print grid grid-cols-2 gap-1.5 rounded-2xl bg-white p-1.5 border border-slate-200 shadow-2xs">
                <button type="button" @click="activeTab = 'progres'" class="flex items-center justify-center gap-2 rounded-xl py-2.5 text-xs font-bold cursor-pointer" :class="activeTab === 'progres' ? 'bg-primary text-white shadow-xs' : 'text-slate-600 hover:bg-soft-blue'">
                    <i data-lucide="activity" class="w-4 h-4"></i>
                    <span>Progres</span>
                </button>
                <button type="button" @click="activeTab = 'nota'" class="flex items-center justify-center gap-2 rounded-xl py-2.5 text-xs font-bold cursor-pointer" :class="activeTab === 'nota' ? 'bg-primary text-white shadow-xs' : 'text-slate-600 hover:bg-soft-blue'">
                    <i data-lucide="receipt-text" class="w-4 h-4"></i>
                    <span>Nota</span>
                </button>
            </div>

            <!-- TAB 1: PROGRES -->
            <div x-show="activeTab === 'progres'" class="space-y-4">
                <section class="card p-5">
                    <p class="font-mono-tech text-[10.5px] font-bold uppercase text-slate-400 mb-3">Item Pekerjaan</p>
                    <div class="space-y-2">
                        @foreach ($wo->barang as $item)
                            <div class="rounded-xl bg-soft-blue/70 border border-blue-border px-3.5 py-2 flex items-center justify-between text-xs">
                                <span class="font-bold text-navy">{{ $item->nama_barang }}</span>
                                <span class="font-mono-tech text-primary font-semibold">{{ $item->jumlah }} {{ $item->satuan }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="card p-5">
                    <h2 class="font-display text-base font-bold text-navy mb-4">Riwayat Progres</h2>
                    @if ($wo->progres->isEmpty())
                        <div class="rounded-xl bg-amber-50/70 border border-amber-200 p-5 text-center text-xs text-amber-900">
                            <p class="font-bold">Pesanan sedang dalam antrean</p>
                            <p class="mt-1 text-amber-800/85">Belum ada pembaruan progres dari workshop.</p>
                        </div>
                    @else
                        <div class="relative pl-5 space-y-5 before:content-[''] before:absolute before:left-[7px] before:top-2 before:bottom-2 before:w-[2px] before:bg-slate-200">
                            @foreach ($wo->progres as $log)
                                <article class="relative">
                                    <span class="absolute -left-5 top-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-white border-2 border-primary">
                                        <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                                    </span>
                                    <div class="rounded-xl border border-slate-200 bg-white p-3.5">
                                        <div class="flex flex-wrap items-center justify-between gap-1.5 mb-1.5">
                                            <x-status-badge :status="$log->status_progres" class="text-[10px] py-0.5 px-2" />
                                            <span class="font-mono-tech text-[10.5px] text-slate-400">{{ $log->tanggal_update->format('d M Y, H:i') }}</span>
                                        </div>
                                        <p class="text-xs text-slate-700 leading-relaxed">{{ $log->catatan_pengerjaan }}</p>
                                        @if ($log->dokumentasi_progres)
                                            <button type="button" @click="lightbox = { open: true, src: @js($log->dokumentasi_progres), title: @js($log->catatan_pengerjaan) }" class="group relative mt-3 block w-full overflow-hidden rounded-xl border border-slate-200 bg-navy cursor-pointer">
                                                <img src="{{ $log->dokumentasi_progres }}" alt="Progres" class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-500">
                                            </button>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            <!-- TAB 2: NOTA -->
            <div x-show="activeTab === 'nota'" class="space-y-4" style="display: none">
                @if (! $wo->nota)
                    <div class="card p-7 text-center">
                        <p class="font-display text-base font-bold text-navy">Nota Belum Tersedia</p>
                        <p class="text-xs text-slate-500 mt-1">Nota akan terbit setelah pengerjaan selesai.</p>
                    </div>
                @else
                    <section id="printable-nota" class="card p-5 bg-white">
                        <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-200">
                            <div>
                                <p class="font-mono-tech text-[10.5px] font-bold text-primary">{{ $wo->nota->id_nota }}</p>
                                <h2 class="font-display text-lg font-bold text-navy mt-0.5">Nota Pembayaran</h2>
                            </div>
                            <x-status-badge :status="$wo->nota->status_pembayaran" />
                        </div>

                        <div class="mt-4 divide-y divide-slate-100 text-xs">
                            @foreach ($wo->nota->rincian_biaya ?? [] as $it)
                                <div class="py-2.5 flex items-start justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-navy">{{ $it['nama'] }}</p>
                                        <p class="font-mono-tech text-[11px] text-slate-400">{{ $it['qty'] }} &times; Rp {{ number_format($it['harga_satuan'], 0, ',', '.') }}</p>
                                    </div>
                                    <span class="font-mono-tech font-bold text-navy">Rp {{ number_format($it['qty'] * $it['harga_satuan'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 pt-3.5 border-t border-slate-200 flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-600">Total Tagihan</span>
                            <span class="font-display text-xl font-bold text-navy">Rp {{ number_format($wo->nota->total_biaya, 0, ',', '.') }}</span>
                        </div>

                        <div class="no-print mt-4">
                            <button type="button" onclick="window.print()" class="btn btn-soft btn-sm w-full">
                                <i data-lucide="printer" class="w-4 h-4"></i>
                                <span>Cetak PDF</span>
                            </button>
                        </div>
                    </section>

                    @if ($wo->nota->status_pembayaran === 'Ditolak')
                        <div class="no-print rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-900 font-semibold">
                            Bukti sebelumnya ditolak — silakan unggah ulang bukti transfer yang jelas di bawah.
                        </div>
                    @endif

                    @if ($canUpload)
                        <form action="{{ route('tracking.upload-proof', $wo->qr_token) }}" method="POST" enctype="multipart/form-data" class="no-print card p-5 bg-white space-y-3">
                            @csrf
                            <input type="hidden" name="demo_proof" :value="demoProof">

                            <div class="flex items-center justify-between">
                                <h3 class="font-display text-sm font-bold text-navy">Unggah Bukti</h3>
                                <button type="button" @click="useDemoProof()" class="text-[11px] font-semibold text-primary hover:underline cursor-pointer">Bukti Demo</button>
                            </div>

                            <div class="rounded-xl bg-soft-blue border border-blue-border px-3.5 py-2.5 text-xs font-mono-tech text-navy font-semibold">
                                BCA 046-882-9910 &bull; PT Alexander Cipta Karya
                            </div>

                            <div x-show="!previewUrl" @click="$refs.proofInput.click()" class="rounded-xl border-2 border-dashed border-slate-300 bg-soft-blue/40 hover:border-primary p-5 text-center cursor-pointer">
                                <input x-ref="proofInput" type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,image/jpeg,image/png" @change="handleProof($event.target.files[0])" class="hidden">
                                <i data-lucide="upload-cloud" class="w-6 h-6 text-primary mx-auto mb-1.5"></i>
                                <p class="text-xs font-semibold text-navy">Tarik foto ke sini (JPG/PNG &middot; Maks 5MB)</p>
                            </div>

                            <div x-show="previewUrl" class="rounded-xl border border-blue-border bg-soft-blue/60 p-3 flex items-center gap-3" style="display: none">
                                <img :src="previewUrl" alt="Preview" class="h-14 w-14 rounded-lg object-cover border border-slate-200 shrink-0">
                                <p class="text-xs font-bold text-navy truncate flex-1" x-text="fileName"></p>
                                <button type="button" @click="clearProof()" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 cursor-pointer"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                            </div>

                            <p x-show="proofError" class="text-xs font-semibold text-rose-600" x-text="proofError" style="display: none"></p>
                            @error('bukti_pembayaran') <p class="text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror

                            <button type="submit" :disabled="!previewUrl" class="btn btn-primary w-full py-2.5">Unggah Bukti</button>
                        </form>
                    @endif
                @endif
            </div>
        @endif

        <footer class="no-print text-center pt-4 pb-6 text-[11px] text-slate-400">
            &copy; 2026 PT Alexander Cipta Karya
        </footer>
    </div>

    <!-- Lightbox -->
    <div x-show="lightbox.open" role="dialog" aria-modal="true" @click="lightbox.open = false" @keydown.escape.window="lightbox.open = false" class="fixed inset-0 z-[95] flex items-center justify-center bg-navy-footer/92 backdrop-blur-md p-4" style="display: none">
        <div @click.stop class="relative max-w-3xl w-full rounded-2xl overflow-hidden bg-navy border border-blue-400/25 shadow-2xl">
            <button type="button" @click="lightbox.open = false" class="absolute top-3 right-3 z-10 flex h-9 w-9 items-center justify-center rounded-xl bg-navy/85 text-white hover:bg-primary cursor-pointer"><i data-lucide="x" class="w-4 h-4"></i></button>
            <img :src="lightbox.src" :alt="lightbox.title" class="w-full max-h-[75vh] object-contain bg-navy-footer">
            <div x-show="lightbox.title" class="px-5 py-3 border-t border-blue-900/60 text-xs font-bold text-white" x-text="lightbox.title"></div>
        </div>
    </div>
</div>
@endsection
