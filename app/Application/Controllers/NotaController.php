<?php

namespace App\Application\Controllers;

use App\Models\NotaPembayaran;
use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotaController extends BaseController
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'Semua');
        $q = trim((string) $request->query('q', ''));

        $notas = NotaPembayaran::with(['workOrder.pelanggan'])
            ->when($status !== '' && $status !== 'Semua', fn ($query) => $query->where('status_pembayaran', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('id_nota', 'like', "%{$q}%")
                        ->orWhere('id_work_order', 'like', "%{$q}%")
                        ->orWhereHas('workOrder.pelanggan', fn ($p) => $p->where('nama_pelanggan', 'like', "%{$q}%"));
                });
            })
            ->orderByDesc('created_at')
            ->get();

        $pendingValidationCount = NotaPembayaran::where('status_pembayaran', 'Menunggu Validasi')->count();

        return view('nota.index', compact('notas', 'status', 'q', 'pendingValidationCount'));
    }

    public function create(Request $request): View
    {
        $eligibleOrders = WorkOrder::with(['pelanggan', 'barang'])
            ->where('status_wo', 'Selesai')
            ->doesntHave('nota')
            ->orderByDesc('updated_at')
            ->get();

        $preselectedWo = $request->query('wo', $eligibleOrders->first()?->id_work_order);

        return view('nota.create', compact('eligibleOrders', 'preselectedWo'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_work_order' => ['required', 'exists:work_orders,id_work_order', 'unique:nota_pembayaran,id_work_order'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.nama' => ['required', 'string', 'max:150'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.harga_satuan' => ['required', 'numeric', 'min:1'],
        ], [
            'items.*.harga_satuan.min' => 'Harga satuan harus lebih dari Rp 0.',
        ]);

        $rincian = collect($validated['items'])->map(fn ($it) => [
            'nama' => $it['nama'],
            'qty' => (int) $it['qty'],
            'harga_satuan' => (float) $it['harga_satuan'],
        ])->values()->all();

        $total = collect($rincian)->sum(fn ($it) => $it['qty'] * $it['harga_satuan']);

        $year = date('Y');
        $count = NotaPembayaran::count() + 1;
        do {
            $idNota = sprintf('NT-%s-%03d', $year, $count++);
        } while (NotaPembayaran::where('id_nota', $idNota)->exists());

        $nota = NotaPembayaran::create([
            'id_nota' => $idNota,
            'id_work_order' => $validated['id_work_order'],
            'id_user_admin' => Auth::id(),
            'tanggal_nota' => now()->toDateString(),
            'rincian_biaya' => $rincian,
            'total_biaya' => $total,
            'status_pembayaran' => 'Belum Bayar',
            'bukti_pembayaran' => null,
        ]);

        return redirect()->route('admin.nota.show', $nota->id_nota)
            ->with('toast_success', "Nota {$nota->id_nota} berhasil diterbitkan.");
    }

    public function show(string $id): View
    {
        $nota = NotaPembayaran::with(['workOrder.pelanggan', 'admin'])->findOrFail($id);

        return view('nota.show', compact('nota'));
    }

    public function edit(string $id): View
    {
        $nota = NotaPembayaran::with(['workOrder.pelanggan'])->findOrFail($id);

        return view('nota.edit', compact('nota'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $nota = NotaPembayaran::findOrFail($id);

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.nama' => ['required', 'string', 'max:150'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.harga_satuan' => ['required', 'numeric', 'min:1'],
        ]);

        $rincian = collect($validated['items'])->map(fn ($it) => [
            'nama' => $it['nama'],
            'qty' => (int) $it['qty'],
            'harga_satuan' => (float) $it['harga_satuan'],
        ])->values()->all();

        $total = collect($rincian)->sum(fn ($it) => $it['qty'] * $it['harga_satuan']);

        $nota->update([
            'rincian_biaya' => $rincian,
            'total_biaya' => $total,
        ]);

        return redirect()->route('admin.nota.show', $nota->id_nota)
            ->with('toast_success', "Nota {$nota->id_nota} berhasil diperbarui.");
    }

    public function validatePayment(Request $request, string $id): RedirectResponse
    {
        $nota = NotaPembayaran::findOrFail($id);

        $validated = $request->validate([
            'decision' => ['required', 'in:DP,Lunas,Ditolak'],
        ]);

        $nota->update([
            'status_pembayaran' => $validated['decision'],
        ]);

        $type = $validated['decision'] === 'Ditolak' ? 'toast_warning' : 'toast_success';

        return redirect()->route('admin.nota.show', $nota->id_nota)
            ->with($type, "Status {$nota->id_nota} diubah menjadi {$validated['decision']}.");
    }
}
