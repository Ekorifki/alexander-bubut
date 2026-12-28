<?php

namespace App\Application\Controllers;

use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends BaseController
{
    public function show(Request $request): View
    {
        $token = trim((string) $request->query('token', ''));
        $wo = null;

        if ($token !== '') {
            $wo = WorkOrder::with(['pelanggan', 'barang', 'progres.operator', 'nota'])
                ->where('qr_token', $token)
                ->orWhere('id_work_order', $token)
                ->first();
        }

        return view('tracking.show', compact('token', 'wo'));
    }

    public function uploadProof(Request $request, string $token): RedirectResponse
    {
        $wo = WorkOrder::with('nota')
            ->where('qr_token', $token)
            ->orWhere('id_work_order', $token)
            ->firstOrFail();

        if (! $wo->nota) {
            return back()->with('toast_error', 'Nota belum tersedia untuk Work Order ini.');
        }

        $validated = $request->validate([
            'bukti_pembayaran' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'demo_proof' => ['nullable', 'string'],
        ], [
            'bukti_pembayaran.mimes' => 'Format foto harus JPG atau PNG.',
            'bukti_pembayaran.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $proofPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $stored = $request->file('bukti_pembayaran')->store('bukti', 'public');
            $proofPath = '/storage/'.$stored;
        } elseif (! empty($validated['demo_proof']) && str_starts_with($validated['demo_proof'], '/assets/images/')) {
            $proofPath = $validated['demo_proof'];
        }

        if (! $proofPath) {
            return back()->withErrors(['bukti_pembayaran' => 'Pilih foto bukti pembayaran terlebih dahulu.']);
        }

        $wo->nota->update([
            'bukti_pembayaran' => $proofPath,
            'status_pembayaran' => 'Menunggu Validasi',
        ]);

        return redirect()->route('tracking.show', ['token' => $wo->qr_token, 'tab' => 'nota'])
            ->with('toast_success', 'Bukti pembayaran terkirim — Menunggu Validasi Admin.');
    }
}
