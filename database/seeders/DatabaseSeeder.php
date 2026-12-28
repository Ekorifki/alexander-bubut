<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\NotaPembayaran;
use App\Models\Pelanggan;
use App\Models\ProgresPengerjaan;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. 3 Demo Accounts (SRS Roles: admin, marketing, produksi)
        $admin = User::create([
            'username' => 'admin',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Ridwan Prasetyo',
            'role' => 'admin',
        ]);

        $marketing = User::create([
            'username' => 'marketing',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Giselle Larasati',
            'role' => 'marketing',
        ]);

        $produksi = User::create([
            'username' => 'produksi',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Hendra Kusuma',
            'role' => 'produksi',
        ]);

        // 2. 5 Realistic Workshop Clients
        $p1 = Pelanggan::create([
            'nama_pelanggan' => 'Hafiz Alwin',
            'nomor_telepon' => '081543256789',
            'alamat_pelanggan' => 'Grendeng, Purwokerto Utara, Kab. Banyumas',
        ]);

        $p2 = Pelanggan::create([
            'nama_pelanggan' => 'Aldy Renaldy Supriadi',
            'nomor_telepon' => '085158900265',
            'alamat_pelanggan' => 'Jl. Raja Ampat No. 4, Purwokerto Selatan, Kab. Banyumas',
        ]);

        $p3 = Pelanggan::create([
            'nama_pelanggan' => 'CV Karya Mandiri Teknik',
            'nomor_telepon' => '081229004411',
            'alamat_pelanggan' => 'Jl. Gerilya Timur No. 18, Purwokerto',
        ]);

        $p4 = Pelanggan::create([
            'nama_pelanggan' => 'Budi Santoso',
            'nomor_telepon' => '085741122334',
            'alamat_pelanggan' => 'Sokaraja Tengah, Kab. Banyumas',
        ]);

        $p5 = Pelanggan::create([
            'nama_pelanggan' => 'PT Bintang Logistik Nusantara',
            'nomor_telepon' => '081391882200',
            'alamat_pelanggan' => 'Kawasan Industri Cilacap Utara, Jawa Tengah',
        ]);

        // 3. 5 Realistic Work Orders (including DEMO-WO-001)
        WorkOrder::create([
            'id_work_order' => 'WO-2026-001',
            'id_pelanggan' => $p1->id_pelanggan,
            'id_user' => $marketing->id_user,
            'tanggal_wo' => '2026-12-20',
            'status_wo' => 'Selesai',
            'total_estimasi_biaya' => 1490000,
            'qr_code_path' => null,
            'qr_token' => 'DEMO-WO-001',
        ]);

        WorkOrder::create([
            'id_work_order' => 'WO-2026-002',
            'id_pelanggan' => $p2->id_pelanggan,
            'id_user' => $marketing->id_user,
            'tanggal_wo' => '2026-12-24',
            'status_wo' => 'Proses',
            'total_estimasi_biaya' => 1550000,
            'qr_code_path' => null,
            'qr_token' => 'TRK-2026-002',
        ]);

        WorkOrder::create([
            'id_work_order' => 'WO-2026-003',
            'id_pelanggan' => $p3->id_pelanggan,
            'id_user' => $admin->id_user,
            'tanggal_wo' => '2026-12-22',
            'status_wo' => 'Menunggu End Progress',
            'total_estimasi_biaya' => 2600000,
            'qr_code_path' => null,
            'qr_token' => 'TRK-2026-003',
        ]);

        WorkOrder::create([
            'id_work_order' => 'WO-2026-004',
            'id_pelanggan' => $p4->id_pelanggan,
            'id_user' => $marketing->id_user,
            'tanggal_wo' => '2026-12-27',
            'status_wo' => 'Antrean',
            'total_estimasi_biaya' => 1100000,
            'qr_code_path' => null,
            'qr_token' => 'TRK-2026-004',
        ]);

        WorkOrder::create([
            'id_work_order' => 'WO-2026-005',
            'id_pelanggan' => $p5->id_pelanggan,
            'id_user' => $admin->id_user,
            'tanggal_wo' => '2026-12-18',
            'status_wo' => 'Selesai',
            'total_estimasi_biaya' => 2900000,
            'qr_code_path' => null,
            'qr_token' => 'TRK-2026-005',
        ]);

        // 4. Barang Items
        Barang::insert([
            [
                'id_work_order' => 'WO-2026-001',
                'nama_barang' => 'SLYP Cylinder Head Hino Dutro',
                'spesifikasi_barang' => 'Perataan permukaan 0.15 mm tanpa nok head',
                'jumlah' => 1,
                'satuan' => 'Unit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_work_order' => 'WO-2026-001',
                'nama_barang' => 'Skir Klep & Seal Klep Set',
                'spesifikasi_barang' => 'Ganti seal klep OEM & tes vakum',
                'jumlah' => 16,
                'satuan' => 'Pcs',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_work_order' => 'WO-2026-002',
                'nama_barang' => 'Grinding Crankshaft Diesel 4D34',
                'spesifikasi_barang' => 'Undersize 0.25 + poles journal',
                'jumlah' => 1,
                'satuan' => 'Set',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_work_order' => 'WO-2026-002',
                'nama_barang' => 'Bubut Tromol & Hub Roda Truck',
                'spesifikasi_barang' => 'Perataan permukaan dalam tromol',
                'jumlah' => 2,
                'satuan' => 'Unit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_work_order' => 'WO-2026-003',
                'nama_barang' => 'Fabrikasi & Bubut Poros Konveyor S45C',
                'spesifikasi_barang' => 'Toleransi H7 + pengelasan flange penuh',
                'jumlah' => 4,
                'satuan' => 'Unit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_work_order' => 'WO-2026-004',
                'nama_barang' => 'Colter Blok Silinder & Ganti Liner',
                'spesifikasi_barang' => 'Honing standar piston baru 0.00',
                'jumlah' => 4,
                'satuan' => 'Pcs',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_work_order' => 'WO-2026-005',
                'nama_barang' => 'Boring Rumah Bearing Press 50T',
                'spesifikasi_barang' => 'Custom bushing bronze & uji clearance',
                'jumlah' => 2,
                'satuan' => 'Unit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 5. Progres Pengerjaan (Using real workshop photos from public/assets/images/)
        ProgresPengerjaan::insert([
            [
                'id_work_order' => 'WO-2026-001',
                'id_user_produksi' => $produksi->id_user,
                'tanggal_update' => '2026-12-20 09:15:00',
                'status_progres' => 'Antrean',
                'dokumentasi_progres' => '/assets/images/progres-cylinder-head-masuk.jpg',
                'catatan_pengerjaan' => 'Cylinder head diterima & diberi label WO-2026-001.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_work_order' => 'WO-2026-001',
                'id_user_produksi' => $produksi->id_user,
                'tanggal_update' => '2026-12-21 11:30:00',
                'status_progres' => 'Proses',
                'dokumentasi_progres' => '/assets/images/progres-bubut-silinder.jpg',
                'catatan_pengerjaan' => 'SLYP permukaan cylinder head 0.15 mm di mesin milling presisi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_work_order' => 'WO-2026-001',
                'id_user_produksi' => $produksi->id_user,
                'tanggal_update' => '2026-12-22 15:20:00',
                'status_progres' => 'Selesai — Siap Verifikasi Admin',
                'dokumentasi_progres' => '/assets/images/progres-qc-komponen.jpg',
                'catatan_pengerjaan' => 'QC lulus toleransi ±0.01 mm. Siap diambil pelanggan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_work_order' => 'WO-2026-002',
                'id_user_produksi' => $produksi->id_user,
                'tanggal_update' => '2026-12-25 13:10:00',
                'status_progres' => 'Proses',
                'dokumentasi_progres' => '/assets/images/progres-bubut-crankshaft.jpg',
                'catatan_pengerjaan' => 'Kalibrasi dial indicator dan grinding journal utama ke 0.25.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_work_order' => 'WO-2026-003',
                'id_user_produksi' => $produksi->id_user,
                'tanggal_update' => '2026-12-23 10:05:00',
                'status_progres' => 'Proses',
                'dokumentasi_progres' => '/assets/images/progres-pembubutan-presisi.jpg',
                'catatan_pengerjaan' => 'Pembubutan poros S45C sesuai gambar teknik H7.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_work_order' => 'WO-2026-003',
                'id_user_produksi' => $produksi->id_user,
                'tanggal_update' => '2026-12-25 16:00:00',
                'status_progres' => 'Selesai — Siap Verifikasi Admin',
                'dokumentasi_progres' => '/assets/images/progres-pengelasan.jpg',
                'catatan_pengerjaan' => 'Pengelasan flange & QC kelurusan selesai. Menunggu End Progress Admin.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_work_order' => 'WO-2026-005',
                'id_user_produksi' => $produksi->id_user,
                'tanggal_update' => '2026-12-21 14:45:00',
                'status_progres' => 'Selesai — Siap Verifikasi Admin',
                'dokumentasi_progres' => '/assets/images/progres-qc-komponen.jpg',
                'catatan_pengerjaan' => 'Line boring rumah bearing & fitting bushing bronze selesai.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 6. Nota Pembayaran (Varied statuses: Menunggu Validasi, DP, Lunas)
        NotaPembayaran::create([
            'id_nota' => 'NT-2026-001',
            'id_work_order' => 'WO-2026-001',
            'id_user_admin' => $admin->id_user,
            'tanggal_nota' => '2026-12-23',
            'rincian_biaya' => [
                ['nama' => 'SLYP Cylinder Head Hino Dutro', 'qty' => 1, 'harga_satuan' => 850000],
                ['nama' => 'Skir Klep & Seal Klep Set', 'qty' => 16, 'harga_satuan' => 40000],
            ],
            'total_biaya' => 1490000,
            'status_pembayaran' => 'Menunggu Validasi',
            'bukti_pembayaran' => '/assets/images/about-storefront.jpg',
        ]);

        NotaPembayaran::create([
            'id_nota' => 'NT-2026-002',
            'id_work_order' => 'WO-2026-002',
            'id_user_admin' => $admin->id_user,
            'tanggal_nota' => '2026-12-24',
            'rincian_biaya' => [
                ['nama' => 'Grinding Crankshaft Diesel 4D34', 'qty' => 1, 'harga_satuan' => 1200000],
                ['nama' => 'Bubut Tromol & Hub Roda Truck', 'qty' => 2, 'harga_satuan' => 175000],
            ],
            'total_biaya' => 1550000,
            'status_pembayaran' => 'DP',
            'bukti_pembayaran' => null,
        ]);

        NotaPembayaran::create([
            'id_nota' => 'NT-2026-005',
            'id_work_order' => 'WO-2026-005',
            'id_user_admin' => $admin->id_user,
            'tanggal_nota' => '2026-12-22',
            'rincian_biaya' => [
                ['nama' => 'Boring Rumah Bearing Press 50T', 'qty' => 2, 'harga_satuan' => 1450000],
            ],
            'total_biaya' => 2900000,
            'status_pembayaran' => 'Lunas',
            'bukti_pembayaran' => '/assets/images/progres-qc-komponen.jpg',
        ]);
    }
}
