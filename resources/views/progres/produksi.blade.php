@extends('layouts.app', ['activeNav' => 'progres', 'pageTitle' => 'Progres ' . $wo->id_work_order])

@section('title', 'Progres ' . $wo->id_work_order)

@section('content')
<div
    x-data="{
        status: 'Proses',
        previewUrl: null,
        fileName: '',
        demoPhoto: '',
        photoError: '',
        dragging: false,
        handleFile(file) {
            this.photoError = '';
            this.demoPhoto = '';
            if (!file) return;
            if (!/\.(jpe?g|png)$/i.test(file.name)) {
                this.photoError = 'Hanya menerima JPG atau PNG.';
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                this.photoError = 'Ukuran foto maksimal 5 MB.';
                return;
            }
            this.fileName = file.name;
            this.previewUrl = URL.createObjectURL(file);
        },
        useDemo() {
            this.photoError = '';
            this.demoPhoto = '/assets/images/progres-pembubutan-presisi.jpg';
            this.previewUrl = this.demoPhoto;
            this.fileName = 'progres-pembubutan-presisi.jpg (Demo)';
        },
        clearPhoto() {
            this.previewUrl = null;
            this.fileName = '';
            this.demoPhoto = '';
            if (this.$refs.fileInput) this.$refs.fileInput.value = '';
        }
    }"
    class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
>
    <!-- LEFT (6 cols): WO Summary + Form Update Progres -->
    <div class="lg:col-span-6 space-y-6">
        <section class="card p-5">
            <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-200/80">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono-tech text-xs font-bold text-primary bg-surface-indigo px-2.5 py-0.5 rounded-md">{{ $wo->id_work_order }}</span>
                        <x-status-badge :status="$wo->status_wo" />
                    </div>
                    <h2 class="font-display text-lg font-bold text-navy mt-2">{{ $wo->pelanggan->nama_pelanggan }}</h2>
                </div>
                <a href="{{ route('produksi.dashboard') }}" class="btn btn-neutral btn-sm">Kembali</a>
            </div>
            <div class="mt-3 space-y-2">
                @foreach ($wo->barang as $item)
                    <div class="rounded-xl bg-soft-blue/70 border border-blue-border px-3.5 py-2 flex items-center justify-between text-xs">
                        <span class="font-bold text-navy">{{ $item->nama_barang }}</span>
                        <span class="font-mono-tech text-primary font-semibold">{{ $item->jumlah }} {{ $item->satuan }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="card p-5 sm:p-6">
            <h3 class="font-display text-base font-bold text-navy pb-4 mb-5 border-b border-slate-200/80">Update Progres</h3>

            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('produksi.work-order.store', $wo->id_work_order) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="status_progres" :value="status">
                <input type="hidden" name="demo_photo" :value="demoPhoto">

                <div>
                    <label class="form-label">Status <span class="text-rose-600">*</span></label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach ([
                            ['val' => 'Antrean', 'label' => 'Antrean'],
                            ['val' => 'Proses', 'label' => 'Proses'],
                            ['val' => 'Selesai — Siap Verifikasi Admin', 'label' => 'Selesai'],
                        ] as $opt)
                            <button
                                type="button"
                                @click="status = '{{ $opt['val'] }}'"
                                class="rounded-xl border px-3 py-2.5 text-xs font-bold transition-all cursor-pointer"
                                :class="status === '{{ $opt['val'] }}' ? 'border-primary bg-primary text-white shadow-xs' : 'border-slate-200 bg-white text-slate-600 hover:border-primary/40'"
                            >{{ $opt['label'] }}</button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="catatan_pengerjaan" class="form-label">Catatan <span class="text-rose-600">*</span></label>
                    <textarea id="catatan_pengerjaan" name="catatan_pengerjaan" rows="3" required placeholder="Catatan singkat pengerjaan..." class="form-input resize-none">{{ old('catatan_pengerjaan') }}</textarea>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="form-label mb-0">Foto</label>
                        <button type="button" @click="useDemo()" class="text-[11px] font-semibold text-primary hover:underline cursor-pointer">Foto Demo</button>
                    </div>

                    <div
                        x-show="!previewUrl"
                        @dragover.prevent="dragging = true"
                        @dragleave.prevent="dragging = false"
                        @drop.prevent="dragging = false; $refs.fileInput.files = $event.dataTransfer.files; handleFile($event.dataTransfer.files[0])"
                        @click="$refs.fileInput.click()"
                        class="rounded-xl border-2 border-dashed p-5 text-center transition-all cursor-pointer"
                        :class="dragging ? 'border-primary bg-surface-indigo' : 'border-slate-300 bg-soft-blue/40 hover:border-primary'"
                    >
                        <input x-ref="fileInput" type="file" name="dokumentasi_progres" accept=".jpg,.jpeg,.png,image/jpeg,image/png" @change="handleFile($event.target.files[0])" class="hidden">
                        <i data-lucide="upload-cloud" class="w-6 h-6 text-primary mx-auto mb-2"></i>
                        <p class="text-xs font-semibold text-navy">Tarik foto ke sini (JPG/PNG &middot; Maks 5MB)</p>
                    </div>

                    <div x-show="previewUrl" class="rounded-xl border border-blue-border bg-soft-blue/60 p-3 flex items-center gap-3" style="display: none">
                        <img :src="previewUrl" alt="Preview" class="h-14 w-16 rounded-lg object-cover border border-slate-200 shrink-0">
                        <p class="text-xs font-bold text-navy truncate flex-1" x-text="fileName"></p>
                        <button type="button" @click="clearPhoto()" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 cursor-pointer"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                    </div>

                    <p x-show="photoError" class="mt-1 text-xs font-medium text-rose-600" x-text="photoError" style="display: none"></p>
                </div>

                <button type="submit" class="btn btn-primary w-full py-2.5">Simpan</button>
            </form>
        </section>
    </div>

    <!-- RIGHT (6 cols): Vertical Timeline -->
    <div class="lg:col-span-6">
        <section class="card p-5 sm:p-6">
            <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-200/80">
                <h3 class="font-display text-base font-bold text-navy">Riwayat Progres</h3>
                <span class="font-mono-tech text-xs font-bold text-primary bg-surface-indigo px-2.5 py-0.5 rounded-full">{{ $wo->progres->count() }}</span>
            </div>

            @if ($wo->progres->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-300 bg-soft-blue/40 p-8 text-center text-xs text-slate-500">
                    Belum ada riwayat progres.
                </div>
            @else
                <div class="relative pl-6 space-y-5 before:content-[''] before:absolute before:left-[9px] before:top-2 before:bottom-2 before:w-[2px] before:bg-slate-200">
                    @foreach ($wo->progres as $log)
                        <article class="relative">
                            <span class="absolute -left-6 top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-white border-2 border-primary">
                                <span class="h-2 w-2 rounded-full bg-primary"></span>
                            </span>
                            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <x-status-badge :status="$log->status_progres" />
                                    <span class="font-mono-tech text-[11px] text-slate-400">{{ $log->tanggal_update->format('d M Y, H:i') }}</span>
                                </div>
                                <p class="text-xs text-slate-700 leading-relaxed">{{ $log->catatan_pengerjaan }}</p>
                                <p class="text-[11px] text-slate-400 mt-1.5">{{ $log->operator?->nama_lengkap ?? 'Produksi' }}</p>
                                @if ($log->dokumentasi_progres)
                                    <button type="button" @click="openLightbox(@js($log->dokumentasi_progres), @js($log->catatan_pengerjaan))" class="group relative mt-3 block w-full overflow-hidden rounded-xl border border-slate-200 bg-navy cursor-pointer">
                                        <img src="{{ $log->dokumentasi_progres }}" alt="Dokumentasi" class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-500">
                                    </button>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
