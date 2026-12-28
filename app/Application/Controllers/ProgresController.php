<?php

namespace App\Application\Controllers;

use App\Models\ProgresPengerjaan;
use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProgresController extends BaseController
{
    public function produksiShow(string $id): View
    {
        $wo = WorkOrder::with(['pelanggan', 'barang', 'progres.operator'])->findOrFail($id);

        return view('progres.produksi', compact('wo'));
    }

    public function produksiStore(Request $request, string $id): RedirectResponse
    {
        $wo = WorkOrder::findOrFail($id);

        $validated = $request->validate([
            'status_progres' => ['required', 'in:Antrean,Proses,Selesai — Siap Verifikasi Admin'],
            'catatan_pengerjaan' => ['required', 'string', 'max:1000'],
            'dokumentasi_progres' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'demo_photo' => ['nullable', 'string'],
        ], [
            'catatan_pengerjaan.required' => 'Catatan pengerjaan wajib diisi.',
            'dokumentasi_progres.mimes' => 'Format foto harus JPG atau PNG.',
            'dokumentasi_progres.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $photoPath = null;
        if ($request->hasFile('dokumentasi_progres')) {
            $stored = $request->file('dokumentasi_progres')->store('progres', 'public');
            $photoPath = '/storage/'.$stored;
        } elseif (! empty($validated['demo_photo']) && str_starts_with($validated['demo_photo'], '/assets/images/')) {
            $photoPath = $validated['demo_photo'];
        }

        ProgresPengerjaan::create([
            'id_work_order' => $wo->id_work_order,
            'id_user_produksi' => Auth::id(),
            'tanggal_update' => now(),
            'status_progres' => $validated['status_progres'],
            'dokumentasi_progres' => $photoPath,
            'catatan_pengerjaan' => $validated['catatan_pengerjaan'],
        ]);

        $newWoStatus = match ($validated['status_progres']) {
            'Selesai — Siap Verifikasi Admin' => 'Menunggu End Progress',
            'Proses' => 'Proses',
            default => 'Antrean',
        };
        $wo->update(['status_wo' => $newWoStatus]);

        return redirect()->route('produksi.work-order.show', $wo->id_work_order)
            ->with('toast_success', 'Progres berhasil disimpan.');
    }

    public function adminIndex(Request $request): View
    {
        $tab = $request->query('tab', 'pending');
        $allOrders = WorkOrder::with(['pelanggan', 'barang', 'progres.operator', 'nota'])
            ->orderByDesc('updated_at')
            ->get();

        $pendingOrders = $allOrders->where('status_wo', 'Menunggu End Progress')->values();
        $visibleOrders = $tab === 'all' ? $allOrders : $pendingOrders;

        $selectedId = $request->query('wo');
        $selectedWo = $selectedId
            ? $allOrders->firstWhere('id_work_order', $selectedId)
            : $visibleOrders->first();

        if (! $selectedWo && $allOrders->isNotEmpty()) {
            $tab = 'all';
            $visibleOrders = $allOrders;
            $selectedWo = $allOrders->first();
        }

        return view('progres.admin', compact('tab', 'allOrders', 'pendingOrders', 'visibleOrders', 'selectedWo'));
    }

    public function endProgress(string $id): RedirectResponse
    {
        $wo = WorkOrder::findOrFail($id);
        $wo->update(['status_wo' => 'Selesai']);

        return redirect()->route('admin.progres.index', ['tab' => 'all', 'wo' => $wo->id_work_order])
            ->with('toast_success', "End Progress {$wo->id_work_order} disahkan (Final). Siap dibuatkan Nota.");
    }
}
