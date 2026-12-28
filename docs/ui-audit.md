# UI Audit & Asset Mapping — PT Alexander Cipta Karya

Audit visual menyeluruh terhadap seluruh **15 layar referensi Figma** (`assets/figma-pages/`) dan pemetaan aset perusahaan (`public/assets/logo/` & `public/assets/images/`) untuk Sistem Informasi Work Order & Tracking Progress **PT Alexander Cipta Karya (Bengkel Mesin & Bubut Alexander)**.

---

## 1. Design System & Palet Warna (Figma Asli)

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| **Primary Deep Indigo** | `#1B0044` | Tombol utama (`Sign In`, `Tambah WO +`, `Simpan WO`, `Buat Nota +`, `Selesai`), active sidebar item, footer Landing Page, testimonial cards |
| **Accent Electric Indigo** | `#4925E9` | Tombol aksi sekunder (`Add Nota +`, `Lihat Nota`, `Lihat Progres`, `Simpan`, `Tambah Progres`), active links, subjudul tabel |
| **Soft Surface (Indigo Tint)** | `#EFF2FF` | Background area konten dashboard, badge/tombol `Copy Link`, tombol `Tambah Barang +`, hover row & icon ring |
| **Soft Surface (Neutral)** | `#F4F4F4` | Background halaman Landing Page, input filter netral, tombol sekunder non-aktif (`Add Nota +` disabled, `Lihat Nota` disabled) |
| **Card Surface** | `#FFFFFF` | Sidebar, stat cards, table container, form container, customer tracking card |
| **Status Success Badge** | `#DBF0C7` (teks `#1F6E2C`) | Badge status `Done` / `Selesai` / tombol `Download` nota |
| **Status Pending Badge** | `#FBE8A6` (teks `#926000`) | Badge status `Pending` / `On Going` |
| **Status Waiting / Cancel** | `#FFD2D2` (teks `#C81E1E`) | Badge status `Waiting` / `Belum Bayar` |
| **Danger / Delete** | `#FF382C` | Tombol `Hapus`, `Hapus WO`, ikon hapus progres, menu `Sign Out` |
| **Brand Red Accent** | `#D92323` | Aksen teks merah khas brand Alexander pada headline Landing Page (`Professional`, `Trusted`, `say`) dan wordmark logo |

> **Penyesuaian Konsistensi Login Page:** Tombol `Sign in` & link `Lupa Password?` pada Figma `Login Page.png` awalnya menggunakan biru `#1877F2`. Di implementasi frontend, keduanya diselaraskan ke **Primary Deep Indigo (`#1B0044`)** dan **Accent Electric Indigo (`#4925E9`)** agar 100% menyatu dengan identitas visual seluruh aplikasi.

---

## 2. Audit Struktur 15 Layar Figma (`assets/figma-pages/`)

### A. Publik & Autentikasi (3 Layar)

1. **`Landing Page.png` (EN) & `Landing Page-1.png` (ID)**
   - **Navbar (Sticky Top):** Link navigasi kanan (`Home`, `About`, `Service`, `Contact`) + tombol pill `#1B0044` `Sign In` (bisa ditambah toggle bahasa ID/EN karena Figma menyediakan kedua versi!).
   - **Hero Section:** Wordmark merah `ALEXANDER` centered, headline besar multi-baris dengan highlight merah (`Professional` / `Profesional`), deskripsi singkat 2 baris, dan 2 tombol pill CTA (`Get Started` / `Mulai` solid `#1B0044` & `Visit Us` / `Kunjungi` outline `#1B0044`).
   - **About Section (`Trusted Machining and Automotive Partner` / `Mitra Tepercaya`):** Layout 2 kolom — kiri foto fasad bengkel rounded (`about-storefront.jpg`), kanan judul + paragraf profil PT Alexander Cipta Karya + 5 tag pill (`Machining Workshop` aktif `#1B0044`, `Automotive Workshop`, `Excellent`, `Trusted`, `Professional`).
   - **Our Services / Layanan Kami:** 2 kartu foto besar rounded dengan pill label `#1B0044` menempel di tepi bawah tengah:
     - Kartu 1: `Lathe Services` (`service-lathe.jpg`)
     - Kartu 2: `Automotive Services` (`service-automotive.jpg`)
   - **Recent Work / Pekerjaan Baru-Baru Ini:** Galeri 3 foto horizontal dengan efek perspektif melengkung (*curved 3D carousel/showcase*) + soft indigo shadow di bawahnya (`recent-work-1.jpg`, `recent-work-2.jpg`, `recent-work-3.jpg`).
   - **Testimonials (`What they say?` / `Apa yang mereka katakan?`):** Layout 2 kolom — kiri heading dengan aksen merah, kanan tumpukan kartu testimoni solid `#1B0044` teks putih (kutipan pelanggan mis. `- Gunawan Golf`).
   - **Footer:** Background solid `#1B0044`, logo tengah `BENGKEL MESIN & BUBUT ALEXANDER`, 3 kolom bawah (deskripsi singkat bengkel, `Jam Operasional` Senin–Jumat 08.00–16.30 / Sabtu 08.00–14.00 / Minggu Closed, `Contact Us` WA `+62 812-2817-8282`, Telp `(0281) 633002`, Email `@aleksanderciptakarya_pwt`), dan copyright bar.

2. **`Login Page.png`**
   - **Split-Screen 50/50:**
     - **Kiri (Form Card Putih):** Heading `Selamat Datang Kembali 👋`, subteks 2 baris, input `Email` (`Example@email.com`), input `Password` (`At least 8 characters`), link `Lupa Password?`, tombol penuh `Sign in` (diselaraskan ke `#1B0044` / `#4925E9`), serta footer `© 2025 COPYRIGHT ALEXANDER` & `Privacy Policy`. (Di tahap frontend dummy, dilengkapi quick-login demo selector untuk Role Admin, Marketing, Produksi).
     - **Kanan (Visual Showcase Rounded):** Background foto bengkel (`login-workshop-bg.jpg`) dengan dark indigo overlay, headline putih `"Kelola Pesanan Kerja dan operasi Anda dengan mudah."`, subteks `"login untuk mulai mengelola"`, dan floating preview mockup dashboard + stat card mengambang.

---

### B. Dashboard Internal Berbasis Role (3 Layar)

Layout shell seragam: **Sidebar kiri putih** (Logo `alexander.svg`, menu `Dashboard` aktif pill `#1B0044`, `Sign Out` merah, profil user di bawah) + **Main Area `#EFF2FF`** (Topbar salam `Halo <Role> 👋,` + search bar kanan, **KPI Summary Card putih** berisi 3 metrik: `Total Work Order`, `Berhasil`, `Tertunda` + tombol kanan `Tambah WO +` & `Filter`, lalu **Tabel Work Order** dalam card putih dengan search lokal, dropdown `Urut Berdasarkan: Status`, dan pagination).

3. **`Dashboard Admin.png`**
   - Salam: `Halo Admin 👋,` | Subjudul tabel: `Admin Alexander Bubut`.
   - Tombol aksi kanan atas: `Tambah WO +` (`#1B0044`) & `Filter`.
   - Kolom tabel: `No`, `Id Wo`, `Work Order` (ikon edit), `Link` (`Copy Link` pill `#EFF2FF`), **`Nota`** (`Add Nota +` disabled abu-abu saat status belum `Done`, aktif `#4925E9` saat `Done`, berubah jadi `Lihat Nota 👁` `#4925E9` bila nota sudah dibuat), `Status` (`Waiting`, `Pending`, `Done`), `Action` (ikon hapus).

4. **`Dashboard Marketing.png`**
   - Salam: `Hello Marketing 👋,` | Subjudul tabel: `Marketing Alexander Bubut`.
   - Struktur identik dengan Admin **tanpa kolom `Nota`** (Marketing fokus pada input/kelola WO & distribusi link tracking ke pelanggan).
   - Kolom tabel: `No`, `Id Wo`, `Work Order` (edit), `Link` (`Copy Link`), `Status`, `Action` (hapus).

5. **`Produksi 1.png` (Dashboard Produksi)**
   - Salam: `Halo Produksi 👋,` | Subjudul tabel: `Divisi Produksi`.
   - Tanpa tombol `Tambah WO +` dan tanpa `Filter` di kanan KPI card (KPI card membentang penuh).
   - Kolom tabel: `No`, `ID Work Order` (format lengkap mis. `202511000066/04-11-2025`), `Nama Customer`, `Progress` (ikon pensil menuju halaman kelola progres), `Status` (`On Going`, `Done`).

---

### C. CRUD Work Order & Kelola Progres (5 Layar)

6. **`Add wo Admin.png` & `Add wo Marketing.png`**
   - Sidebar memuat `Dashboard`, `Progress`, `Sign Out`.
   - Card putih `Input Work Order`: field `Nama Customer`, `No HP`, `Alamat` (textarea), dan tombol kanan bawah `Tambah Barang +` (`#EFF2FF`) untuk menambahkan daftar item pekerjaan ke WO.

7. **`Edit Wo Admin.png` & `Edit Wo Marketing.png`**
   - Card putih `Work Order`:
     - Baris 1 (3 kolom): `ID Work Order` (read-only), `Nama Pelanggan`, `No. HP`.
     - Baris 2: `Alamat` (full width).
     - Baris 3: `Status Barang` dropdown (mis. `Barang Sampai Di Bengkel`, `Dalam Pengerjaan`, `Selesai`, `Diambil`).
     - Header item: `Barang 1 of 2` + tombol `Tambah Barang +`.
     - Sub-card item barang: `Pekerjaan`, `QTY.`, `Satuan`, `Keterangan`, dropdown `Status`, tombol `Lihat Progres 👁` (`#4925E9`), serta tombol item `Hapus` (`#FF382C`) & `Simpan` (`#4925E9`).
     - Pagination antar-barang (`< 1 2 >`) dan tombol aksi global di kanan bawah: `Hapus WO` (`#FF382C`) & `Simpan WO` (`#1B0044`).

8. **`Produksi 2.png` (Progress Order — Kelola Progres)**
   - Card putih `Progress Order`:
     - Header info WO: `ID Work Order`, `Nama Customer`, `Alamat`, `No HP`, dipisah garis putus-putus (`border-dashed`).
     - Detail item barang: `Pekerjaan`, `Jumlah`, `Satuan`, `Keterangan`, `Progres`.
     - Timeline node (bullet gelap di kiri + card form progres di kanan): input `Judul`, `Deskripsi`, dropzone gelap `Tambah Gambar` (upload foto dokumentasi), tombol hapus ikon sampah merah.
     - Tombol `Tambah Progres` (`#4925E9`) centered, indikator halaman barang (`1`), dan tombol `Selesai` (`#1B0044`) di kiri bawah luar card.

---

### D. Nota & Validasi Pembayaran Admin (2 Layar)

9. **`Add Nota Admin.png` & `Edit Nota Admin.png`**
   - Card putih:
     - Header: `No Wo:` (mis. `0317`), `Status Bayar` (`Belum Bayar` merah / `Lunas` hijau), label `Bukti`.
     - Dropzone dashed `Upload Bukti Pembayaran Disini` (`Supported formats: JPG, PNG (max 5mb)`).
     - Tabel rincian biaya: `No`, `Barang`, `Jumlah`, `Harga` (editable inline / `Tambah Harga`), `Total`, dan baris summary `Total Tagihan :`.
     - Link `Tambah Column` / tambah baris biaya di kiri bawah tabel.
     - Tombol kanan bawah: `Buat Nota +` (Add) / `Simpan Nota` (Edit) warna `#1B0044`.

---

### E. Tracking Publik Pelanggan — Mobile-First (2 Layar)

10. **`Customer 1.png` (Progress Order Pelanggan)**
    - Layout mobile-first centered di atas background `#EFF2FF`, logo `alexander.svg` di kiri atas.
    - Card putih `Progress Order`: info WO (`ID Work Order`, `Nama Customer`, `Alamat`, `No HP`), tombol `Lihat Nota` (disabled jika nota belum tersedia, aktif `#1B0044`/`#4925E9` jika sudah terbit), garis putus-putus, detail item (`Pekerjaan`, `Jumlah`, `Satuan`, `Keterangan`), dan **timeline progres vertikal** berisi judul tahapan, tanggal/deskripsi, serta **foto dokumentasi progres** (mis. `progres-cylinder-head-masuk.jpg`), plus pagination item barang (`1`).

11. **`Customer 2.png` (Nota Pembelian & Upload Bukti Bayar)**
    - Card putih mobile-first: judul `Nota Pembelian` + subjudul `PT Aleksander Cipta Karya`, data pelanggan, tabel rincian biaya (`No`, `Barang`, `Jumlah`, `Harga`, `Total`, `Total Tagihan`), tombol `Download` hijau lembut (`#DBF0C7`).
    - Bagian `Upload Bukti Bayar`: tampilan kartu **QRIS** (QR Code Standar Pembayaran Nasional), dropzone dashed `Tap to upload` (`JPG, PNG max 5mb`), dan tombol `Upload`.

---

## 3. Mapping Aset Logo & Foto Perusahaan

### Logo (`public/assets/logo/`)
| File | Sumber Asli | Penggunaan |
| :--- | :--- | :--- |
| `alexander.svg` | `~/Downloads/asset foto alexander/logo/alexander.svg` | Navbar/Footer Landing Page, Sidebar Admin/Marketing/Produksi, Header halaman Tracking Publik Pelanggan |

### Foto Terkurasi (`public/assets/images/`)
> Seluruh file `.HEIC` telah dikonversi ke `.jpg` (sRGB, max 1600px, quality 88) agar 100% kompatibel dengan semua browser modern dan cepat dimuat.

| No | File di `public/assets/images/` | Sumber Asli | Dimensi | Section / Halaman Target |
| :-: | :--- | :--- | :---: | :--- |
| 1 | `about-storefront.jpg` | `IMG_1649.HEIC` | 1600×1200 | Landing Page — About Section (`Trusted Machining & Automotive Partner`) |
| 2 | `service-lathe.jpg` | `IMG_7474.JPG` | 1200×1600 | Landing Page — Our Services Card 1 (`Lathe Services`) |
| 3 | `service-automotive.jpg` | `IMG_1625.HEIC` | 1600×1200 | Landing Page — Our Services Card 2 (`Automotive Services`) |
| 4 | `recent-work-1.jpg` | `IMG_7463.JPG` | 1200×1600 | Landing Page — Recent Work Gallery (Kiri) |
| 5 | `recent-work-2.jpg` | `IMG_7461.JPG` | 1200×1600 | Landing Page — Recent Work Gallery (Tengah) |
| 6 | `recent-work-3.jpg` | `IMG_7504.JPG` | 1200×1600 | Landing Page — Recent Work Gallery (Kanan) |
| 7 | `login-workshop-bg.jpg` | `IMG_1648.HEIC` | 1600×1200 | Login Page — Background Panel Kanan |
| 8 | `progres-cylinder-head-masuk.jpg` | `IMG_1619.HEIC` | 1600×1200 | Dummy Progres 1 — Barang masuk / penerimaan Cylinder Head (match `Customer 1.png`) |
| 9 | `progres-bubut-silinder.jpg` | `IMG_1615.HEIC` | 1600×1200 | Dummy Progres 2 — Proses SLYP / perataan Cylinder Head di mesin milling |
| 10 | `progres-bubut-crankshaft.jpg` | `IMG_1628.HEIC` | 1600×1200 | Dummy Progres 3 — Proses bubut/grinding Crankshaft |
| 11 | `progres-pembubutan-presisi.jpg` | `IMG_7471.JPG` | 1200×1600 | Dummy Progres 4 — Pembubutan presisi pada mesin bubut |
| 12 | `progres-pengelasan.jpg` | `IMG_1638.HEIC` | 1600×1200 | Dummy Progres 5 — Proses pengelasan & fabrikasi komponen |
| 13 | `progres-qc-komponen.jpg` | `IMG_1642.HEIC` | 1600×1200 | Dummy Progres 6 — Boring & Quality Control akhir komponen |

---

## 4. Ringkasan Acuan SRS (`docs/SRS-ADPL (Final, Complete, Synced)(1).docx`)

- **Aktor / Role Sistem:** `Admin`, `Marketing`, `Produksi`, dan `Pelanggan` (akses publik via link/token tracking tanpa login).
- **Cakupan Use Case (UC-01 s.d. UC-07):**
  - Autentikasi berbasis role (Login & Logout).
  - Pengelolaan Work Order (Create, Read, Update, Delete, Pencarian & Filter status, Copy Link Tracking).
  - Pengelolaan Progres Pengerjaan oleh Produksi (tambah tahapan progres + upload foto + tandai selesai).
  - Melihat Progres Pengerjaan oleh Pelanggan secara publik (`/tracking?token=...`).
  - Pembuatan & Pengelolaan Nota serta Validasi Pembayaran (upload bukti bayar QRIS oleh pelanggan & verifikasi Admin).
