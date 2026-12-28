@extends('layouts.app', ['activeNav' => 'wo', 'pageTitle' => 'Edit ' . $wo->id_work_order])

@section('title', 'Edit ' . $wo->id_work_order)

@section('content')
@php
    $initialItems = old('items', $wo->barang->map(fn ($b) => [
        'nama_barang' => $b->nama_barang,
        'jumlah' => $b->jumlah,
        'satuan' => in_array($b->satuan, ['Pcs', 'Unit', 'Set']) ? $b->satuan : 'Unit',
        'spesifikasi_barang' => $b->spesifikasi_barang ?? '',
    ])->all());
@endphp
<div
    x-data="{
        estimasiRaw: {{ (int) old('total_estimasi_biaya', $wo->total_estimasi_biaya) }},
        estimasiDisplay: '{{ number_format((int) old('total_estimasi_biaya', $wo->total_estimasi_biaya), 0, ',', '.') }}',
        items: @js($initialItems),
        onEstimasi(e) {
            const digits = (e.target.value || '').replace(/\D/g, '');
            this.estimasiRaw = digits ? parseInt(digits, 10) : 0;
            this.estimasiDisplay = this.estimasiRaw ? this.estimasiRaw.toLocaleString('id-ID') : '';
        },
        addItem() {
            this.items.push({ nama_barang: '', jumlah: 1, satuan: 'Pcs', spesifikasi_barang: '' });
            this.$nextTick(() => window.refreshIcons?.());
        },
        removeItem(i) {
            if (this.items.length > 1) this.items.splice(i, 1);
        }
    }"
    class="max-w-4xl mx-auto space-y-6"
>
    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-700 space-y-1">
            @foreach ($errors->all() as $err)
                <p class="font-medium">&bull; {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('work-orders.update', $wo->id_work_order) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <section class="card p-6">
            <h2 class="font-display text-base font-bold text-navy pb-4 mb-5 border-b border-slate-200/80">Data Pelanggan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="nama_pelanggan" class="form-label">Nama <span class="text-rose-600">*</span></label>
                    <input id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan', $wo->pelanggan->nama_pelanggan) }}" type="text" required class="form-input">
                </div>
                <div>
                    <label for="nomor_telepon" class="form-label">Telepon / WA <span class="text-rose-600">*</span></label>
                    <input id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon', $wo->pelanggan->nomor_telepon) }}" type="tel" required class="form-input font-mono-tech">
                </div>
                <div class="md:col-span-2">
                    <label for="alamat_pelanggan" class="form-label">Alamat <span class="text-rose-600">*</span></label>
                    <textarea id="alamat_pelanggan" name="alamat_pelanggan" rows="2" required class="form-input resize-none">{{ old('alamat_pelanggan', $wo->pelanggan->alamat_pelanggan) }}</textarea>
                </div>
                <div>
                    <label for="tanggal_wo" class="form-label">Tanggal WO <span class="text-rose-600">*</span></label>
                    <input id="tanggal_wo" name="tanggal_wo" value="{{ old('tanggal_wo', $wo->tanggal_wo->format('Y-m-d')) }}" type="date" required class="form-input font-mono-tech">
                </div>
                <div>
                    <label for="estimasi_display" class="form-label">Estimasi Biaya</label>
                    <div class="relative">
                        <span class="font-mono-tech text-xs font-bold text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2">Rp</span>
                        <input id="estimasi_display" :value="estimasiDisplay" @input="onEstimasi($event)" type="text" inputmode="numeric" class="form-input pl-10 font-mono-tech">
                        <input type="hidden" name="total_estimasi_biaya" :value="estimasiRaw">
                    </div>
                </div>
                <div>
                    <label for="status_wo" class="form-label">Status</label>
                    <select id="status_wo" name="status_wo" class="form-select">
                        @foreach (['Antrean', 'Proses', 'Menunggu End Progress', 'Selesai'] as $st)
                            <option value="{{ $st }}" @selected(old('status_wo', $wo->status_wo) === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        <section class="card p-6">
            <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-200/80">
                <h2 class="font-display text-base font-bold text-navy">Item Barang</h2>
                <button type="button" @click="addItem()" class="btn btn-soft btn-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Barang</span>
                </button>
            </div>
            <div class="space-y-3">
                <template x-for="(item, idx) in items" :key="idx">
                    <div class="rounded-xl border border-slate-200 bg-soft-blue/45 p-4">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start">
                            <div class="md:col-span-5">
                                <label class="form-label text-xs">Nama Barang <span class="text-rose-600">*</span></label>
                                <input :name="'items[' + idx + '][nama_barang]'" x-model="item.nama_barang" type="text" required class="form-input bg-white">
                            </div>
                            <div class="md:col-span-2">
                                <label class="form-label text-xs">Qty <span class="text-rose-600">*</span></label>
                                <input :name="'items[' + idx + '][jumlah]'" x-model.number="item.jumlah" type="number" min="1" required class="form-input bg-white font-mono-tech">
                            </div>
                            <div class="md:col-span-2">
                                <label class="form-label text-xs">Satuan</label>
                                <select :name="'items[' + idx + '][satuan]'" x-model="item.satuan" class="form-select bg-white">
                                    <option value="Pcs">Pcs</option>
                                    <option value="Unit">Unit</option>
                                    <option value="Set">Set</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="form-label text-xs">Catatan</label>
                                <input :name="'items[' + idx + '][spesifikasi_barang]'" x-model="item.spesifikasi_barang" type="text" class="form-input bg-white">
                            </div>
                            <div class="md:col-span-1 flex md:justify-end md:pt-7">
                                <button type="button" @click="removeItem(idx)" class="p-2 rounded-lg text-rose-500 hover:bg-rose-50 cursor-pointer" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </section>

        <div class="flex items-center justify-between">
            <a href="{{ route('work-orders.show', $wo->id_work_order) }}" class="btn btn-neutral">Batal</a>
            <button type="submit" class="btn btn-primary px-6">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Simpan</span>
            </button>
        </div>
    </form>
</div>
@endsection
