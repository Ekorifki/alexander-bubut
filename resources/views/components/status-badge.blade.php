@props(['status' => ''])

@php
    $cls = match ($status) {
        'Selesai', 'Lunas', 'Selesai — Siap Verifikasi Admin' => 'badge-emerald',
        'Proses', 'DP' => 'badge-blue',
        'Antrean', 'Menunggu End Progress', 'Menunggu Validasi' => 'badge-amber',
        'Belum Bayar', 'Ditolak' => 'badge-rose',
        default => 'badge-slate',
    };
    $label = $status === 'Selesai — Siap Verifikasi Admin' ? 'Selesai' : ($status ?: 'Belum Ada Nota');
@endphp

<span {{ $attributes->merge(['class' => "badge {$cls}"]) }}>{{ $label }}</span>
