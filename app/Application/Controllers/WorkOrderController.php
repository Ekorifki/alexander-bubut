<?php

namespace App\Application\Controllers;

use App\Infrastructure\External\SendGatewayService;
use App\Models\Barang;
use App\Models\NotaPembayaran;
use App\Models\Pelanggan;
use App\Models\WorkOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WorkOrderController extends BaseController
{
    public function __construct(private readonly SendGatewayService $gateway) {}

    public function dashboardAdmin(Request $request): View
    {
        $orders = $this->filteredQuery($request)->get();
        $all = WorkOrder::with('nota')->get();

        $stats = [
            'aktif' => $all->whereNotIn('status_wo', ['Selesai'])->count(),
            'proses' => $all->where('status_wo', 'Proses')->count(),
            'validasi' => $all->where('status_wo', 'Menunggu End Progress')->count()
                + NotaPembayaran::where('status_pembayaran', 'Menunggu Validasi')->count(),
            'selesai' => $all->where('status_wo', 'Selesai')->count(),
        ];

        return view('dashboard.admin', compact('orders', 'stats'));
    }

    public function dashboardMarketing(Request $request): View
    {
        $orders = $this->filteredQuery($request)->get();
        $all = WorkOrder::all();

        $stats = [
            'aktif' => $all->whereNotIn('status_wo', ['Selesai'])->count(),
            'antrean' => $all->where('status_wo', 'Antrean')->count(),
            'proses' => $all->where('status_wo', 'Proses')->count(),
            'selesai' => $all->where('status_wo', 'Selesai')->count(),
        ];

        return view('dashboard.marketing', compact('orders', 'stats'));
    }

    public function dashboardProduksi(Request $request): View
    {
        $orders = $this->filteredQuery($request)->get();
        $all = WorkOrder::all();

        $stats = [
            'aktif' => $all->whereNotIn('status_wo', ['Selesai'])->count(),
            'antrean' => $all->where('status_wo', 'Antrean')->count(),
            'proses' => $all->where('status_wo', 'Proses')->count(),
            'selesai' => $all->whereIn('status_wo', ['Menunggu End Progress', 'Selesai'])->count(),
        ];

        return view('dashboard.produksi', compact('orders', 'stats'));
    }

    public function create(): View
    {
        return view('work-orders.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'min:3', 'max:150'],
            'nomor_telepon' => ['required', 'regex:/^(\+62|62|08)[0-9]{8,13}$/'],
            'alamat_pelanggan' => ['required', 'string', 'max:500'],
            'tanggal_wo' => ['required', 'date'],
            'total_estimasi_biaya' => ['nullable', 'numeric', 'min:0'],
            'status_wo' => ['required', 'in:Antrean,Proses,Selesai'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.nama_barang' => ['required', 'string', 'max:150'],
            'items.*.spesifikasi_barang' => ['nullable', 'string', 'max:500'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'items.*.satuan' => ['required', 'in:Pcs,Unit,Set'],
        ], [
            'nomor_telepon.regex' => 'Format telepon tidak valid (contoh: 081234567890).',
            'items.*.nama_barang.required' => 'Nama barang wajib diisi.',
        ]);

        $wo = DB::transaction(function () use ($validated) {
            $pelanggan = Pelanggan::create([
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'nomor_telepon' => $validated['nomor_telepon'],
                'alamat_pelanggan' => $validated['alamat_pelanggan'],
            ]);

            $year = date('Y');
            $count = WorkOrder::count() + 1;
            do {
                $idWo = sprintf('WO-%s-%03d', $year, $count++);
            } while (WorkOrder::where('id_work_order', $idWo)->exists());

            $token = 'TRK-'.$year.'-'.strtoupper(Str::random(6));

            $wo = WorkOrder::create([
                'id_work_order' => $idWo,
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'id_user' => Auth::id(),
                'tanggal_wo' => $validated['tanggal_wo'],
                'status_wo' => $validated['status_wo'],
                'total_estimasi_biaya' => $validated['total_estimasi_biaya'] ?? 0,
                'qr_code_path' => null,
                'qr_token' => $token,
            ]);

            foreach ($validated['items'] as $item) {
                Barang::create([
                    'id_work_order' => $wo->id_work_order,
                    'nama_barang' => $item['nama_barang'],
                    'spesifikasi_barang' => $item['spesifikasi_barang'] ?? null,
                    'jumlah' => $item['jumlah'],
                    'satuan' => $item['satuan'],
                ]);
            }

            return $wo->load('pelanggan');
        });

        $trackingUrl = url('/tracking?token='.$wo->qr_token);
        $gatewayResult = $this->gateway->sendTrackingNotification(
            $wo->pelanggan->nomor_telepon,
            $wo->id_work_order,
            $trackingUrl,
            $request->boolean('simulate_gateway_failure')
        );

        return redirect()->route('work-orders.show', $wo->id_work_order)
            ->with('wo_created', [
                'id' => $wo->id_work_order,
                'customer' => $wo->pelanggan->nama_pelanggan,
                'phone' => $wo->pelanggan->nomor_telepon,
                'token' => $wo->qr_token,
                'tracking_url' => $trackingUrl,
                'gateway_sent' => $gatewayResult['sent'],
                'gateway_message' => $gatewayResult['message'],
            ])
            ->with($gatewayResult['sent'] ? 'toast_success' : 'toast_warning', $gatewayResult['message']);
    }

    public function show(string $id): View
    {
        $wo = WorkOrder::with(['pelanggan', 'barang', 'progres.operator', 'nota'])
            ->findOrFail($id);

        return view('work-orders.show', compact('wo'));
    }

    public function edit(string $id): View
    {
        $wo = WorkOrder::with(['pelanggan', 'barang'])->findOrFail($id);

        return view('work-orders.edit', compact('wo'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $wo = WorkOrder::with('pelanggan')->findOrFail($id);

        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'min:3', 'max:150'],
            'nomor_telepon' => ['required', 'regex:/^(\+62|62|08)[0-9]{8,13}$/'],
            'alamat_pelanggan' => ['required', 'string', 'max:500'],
            'tanggal_wo' => ['required', 'date'],
            'total_estimasi_biaya' => ['nullable', 'numeric', 'min:0'],
            'status_wo' => ['required', 'in:Antrean,Proses,Menunggu End Progress,Selesai'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.nama_barang' => ['required', 'string', 'max:150'],
            'items.*.spesifikasi_barang' => ['nullable', 'string', 'max:500'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'items.*.satuan' => ['required', 'in:Pcs,Unit,Set'],
        ]);

        DB::transaction(function () use ($wo, $validated) {
            $wo->pelanggan->update([
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'nomor_telepon' => $validated['nomor_telepon'],
                'alamat_pelanggan' => $validated['alamat_pelanggan'],
            ]);

            $wo->update([
                'tanggal_wo' => $validated['tanggal_wo'],
                'status_wo' => $validated['status_wo'],
                'total_estimasi_biaya' => $validated['total_estimasi_biaya'] ?? 0,
            ]);

            $wo->barang()->delete();
            foreach ($validated['items'] as $item) {
                Barang::create([
                    'id_work_order' => $wo->id_work_order,
                    'nama_barang' => $item['nama_barang'],
                    'spesifikasi_barang' => $item['spesifikasi_barang'] ?? null,
                    'jumlah' => $item['jumlah'],
                    'satuan' => $item['satuan'],
                ]);
            }
        });

        return redirect()->route('work-orders.show', $wo->id_work_order)
            ->with('toast_success', "{$wo->id_work_order} berhasil diperbarui.");
    }

    public function destroy(string $id): RedirectResponse
    {
        $wo = WorkOrder::findOrFail($id);
        $woId = $wo->id_work_order;
        $wo->delete();

        $targetRoute = Auth::user()->role === 'admin' ? 'admin.dashboard' : 'marketing.dashboard';

        return redirect()->route($targetRoute)
            ->with('toast_success', "{$woId} berhasil dihapus.");
    }

    private function filteredQuery(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'Semua');

        return WorkOrder::with(['pelanggan', 'barang', 'progres', 'nota'])
            ->when($status !== '' && $status !== 'Semua', function ($query) use ($status) {
                if ($status === 'Selesai') {
                    $query->whereIn('status_wo', ['Selesai', 'Menunggu End Progress']);
                } else {
                    $query->where('status_wo', $status);
                }
            })
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('id_work_order', 'like', "%{$q}%")
                        ->orWhere('qr_token', 'like', "%{$q}%")
                        ->orWhereHas('pelanggan', fn ($p) => $p->where('nama_pelanggan', 'like', "%{$q}%"));
                });
            })
            ->orderByDesc('created_at');
    }
}
