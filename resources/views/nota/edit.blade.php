@extends('layouts.app', ['activeNav' => 'nota', 'pageTitle' => 'Edit ' . $nota->id_nota])

@section('title', 'Edit ' . $nota->id_nota)

@section('content')
<div
    x-data="{
        items: @js(old('items', $nota->rincian_biaya ?? [['nama' => '', 'qty' => 1, 'harga_satuan' => 0]])),
        addRow() {
            this.items.push({ nama: '', qty: 1, harga_satuan: 0 });
            this.$nextTick(() => window.refreshIcons?.());
        },
        removeRow(i) {
            if (this.items.length > 1) this.items.splice(i, 1);
        },
        get total() {
            return this.items.reduce((s, it) => s + (Number(it.qty) || 0) * (Number(it.harga_satuan) || 0), 0);
        },
        rp(v) {
            return 'Rp ' + Number(v || 0).toLocaleString('id-ID');
        }
    }"
    class="max-w-3xl mx-auto"
>
    <form action="{{ route('admin.nota.update', $nota->id_nota) }}" method="POST" class="card p-6 space-y-5">
        @csrf
        @method('PUT')
        <div class="flex items-center justify-between pb-4 border-b border-slate-200/80">
            <div>
                <h2 class="font-display text-base font-bold text-navy">Rincian Biaya</h2>
                <p class="font-mono-tech text-xs text-slate-400">{{ $nota->id_work_order }} — {{ $nota->workOrder?->pelanggan?->nama_pelanggan }}</p>
            </div>
            <button type="button" @click="addRow()" class="btn btn-soft btn-sm"><i data-lucide="plus" class="w-3.5 h-3.5"></i><span>Baris</span></button>
        </div>

        <div class="space-y-2.5">
            <template x-for="(it, idx) in items" :key="idx">
                <div class="grid grid-cols-12 gap-2 items-center rounded-xl bg-soft-blue/50 border border-slate-200 p-3">
                    <div class="col-span-12 sm:col-span-4">
                        <input :name="'items[' + idx + '][nama]'" x-model="it.nama" type="text" required class="form-input bg-white py-2 text-xs">
                    </div>
                    <div class="col-span-3 sm:col-span-2">
                        <input :name="'items[' + idx + '][qty]'" x-model.number="it.qty" type="number" min="1" required class="form-input bg-white py-2 text-xs font-mono-tech">
                    </div>
                    <div class="col-span-5 sm:col-span-3">
                        <input :name="'items[' + idx + '][harga_satuan]'" x-model.number="it.harga_satuan" type="number" min="1" step="1000" required class="form-input bg-white py-2 text-xs font-mono-tech">
                    </div>
                    <div class="col-span-4 sm:col-span-3 flex items-center justify-end gap-1.5">
                        <span class="font-mono-tech text-[11px] font-bold text-navy whitespace-nowrap" x-text="rp((it.qty || 0) * (it.harga_satuan || 0))"></span>
                        <button type="button" @click="removeRow(idx)" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50 cursor-pointer"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
                    </div>
                </div>
            </template>
        </div>

        <div class="rounded-xl bg-navy text-white px-4 py-3 flex items-center justify-between">
            <span class="text-xs font-semibold text-blue-200">Total Tagihan</span>
            <span class="font-display text-lg font-bold" x-text="rp(total)"></span>
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('admin.nota.show', $nota->id_nota) }}" class="btn btn-neutral btn-sm">Batal</a>
            <button type="submit" class="btn btn-primary btn-sm px-5">Simpan</button>
        </div>
    </form>
</div>
@endsection
