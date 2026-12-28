@extends('layouts.public')

@section('title', 'PT Alexander Cipta Karya — Bengkel Mesin & Bubut')

@section('content')
<div
    x-data="{
        lang: 'id',
        mobileMenuOpen: false,
        woInput: '',
        metricsAnimated: false,
        metricValues: [0, 0, 0, 0],
        lightbox: { open: false, src: '', title: '', category: '' },
        copy: {
            id: {
                nav: { home: 'Beranda', about: 'Tentang', service: 'Layanan', gallery: 'Galeri', contact: 'Kontak', signIn: 'Masuk' },
                hero: {
                    eyebrow: 'PT ALEXANDER CIPTA KARYA — PURWOKERTO',
                    titleHtml: 'Presisi Tinggi untuk <span class=\'text-primary\'>Pemesinan</span> &amp; Otomotif.',
                    subtitle: 'Bengkel mesin & bubut Purwokerto dengan tracking Work Order real-time.',
                    trackPlaceholder: 'Kode WO (mis. DEMO-WO-001)',
                    trackButton: 'Cek',
                    trackDemoLabel: 'Demo: DEMO-WO-001',
                    exploreServices: 'Layanan',
                    photoCaptionLeft: 'Workshop Bubut — Purwokerto',
                    photoCaptionRight: '±0.01 mm',
                },
                metrics: [
                    { target: 20, suffix: '+', label: 'Tahun Pengalaman', code: 'EXP // 01' },
                    { target: 4, suffix: '', label: 'Divisi Utama', code: 'DIV // 02' },
                    { target: 100, suffix: '%', label: 'Tracking QR', code: 'SYS // 03' },
                    { target: 5000, suffix: '+', label: 'Part Presisi', code: 'OUT // 04' },
                ],
                about: {
                    eyebrow: '01 / TENTANG',
                    title: 'Mitra Presisi Industri & Otomotif',
                    body: 'Bengkel pemesinan, bubut berat, dan fabrikasi di Purwokerto dengan standar toleransi industri serta pelacakan Work Order digital.',
                    photoBadgeTitle: 'Workshop Purwokerto',
                    photoBadgeSub: 'Sen–Sab · 08.00–16.30',
                    highlights: [
                        { icon: 'crosshair', title: 'Presisi Tinggi', desc: 'Kalibrasi mikrometer tiap tahap.' },
                        { icon: 'clock', title: 'Tepat Waktu', desc: 'Jadwal terpantau real-time.' },
                        { icon: 'shield-check', title: 'Standar Industri', desc: 'Material otomotif & manufaktur.' },
                        { icon: 'award', title: 'Garansi QC', desc: 'Inspeksi akhir berdokumentasi.' },
                    ],
                },
                services: {
                    eyebrow: '02 / LAYANAN',
                    title: 'Layanan Pemesinan',
                    ctaCard: 'Konsultasi',
                    items: [
                        { code: '01', title: 'Pemesinan & Bubut', desc: 'Pembubutan poros, bushing, dan komponen presisi.', image: '/assets/images/service-lathe.jpg', bullets: ['Bubut & Ulir', 'Milling & Boring', 'Surface Grinding'] },
                        { code: '02', title: 'Fabrikasi & Las', desc: 'Konstruksi logam dan perbaikan retak mesin.', image: '/assets/images/progres-pengelasan.jpg', bullets: ['Las Argon & Cor', 'Bracket & Housing', 'Hardfacing Part'] },
                        { code: '03', title: 'Teknik Otomotif', desc: 'Rekondisi komponen mesin diesel dan bensin.', image: '/assets/images/progres-bubut-silinder.jpg', bullets: ['SLYP Cyl Head', 'Colter & Honing', 'Grinding Crankshaft'] },
                        { code: '04', title: 'Custom Spare Part', desc: 'Suku cadang khusus sesuai sampel atau gambar.', image: '/assets/images/service-automotive.jpg', bullets: ['Reverse Engineering', 'Prototipe & Batch', 'Baja S45C / SUS'] },
                    ],
                },
                workflow: {
                    eyebrow: '03 / ALUR DIGITAL',
                    title: 'Tracking Work Order',
                    steps: [
                        { num: '01', icon: 'clipboard-list', title: 'Buat WO', desc: 'Data pesanan & item dicatat digital.' },
                        { num: '02', icon: 'qr-code', title: 'Kirim QR', desc: 'Link & QR tracking dikirim ke klien.' },
                        { num: '03', icon: 'camera', title: 'Foto Progres', desc: 'Teknisi unggah foto tiap tahapan.' },
                        { num: '04', icon: 'receipt-text', title: 'Nota & Bayar', desc: 'Nota PDF & validasi bukti transfer.' },
                    ],
                },
                gallery: {
                    eyebrow: '04 / GALERI',
                    title: 'Dokumentasi Workshop',
                    zoomLabel: 'Zoom',
                    items: [
                        { src: '/assets/images/recent-work-2.jpg', title: 'Lantai Produksi', category: 'WORKSHOP', spanClass: 'lg:col-span-6 lg:row-span-2' },
                        { src: '/assets/images/progres-cylinder-head-masuk.jpg', title: 'Tagging Cylinder Head', category: 'OTOMOTIF', spanClass: 'lg:col-span-6 lg:row-span-1' },
                        { src: '/assets/images/progres-pembubutan-presisi.jpg', title: 'Bubut Poros', category: 'BUBUT', spanClass: 'lg:col-span-3 lg:row-span-1' },
                        { src: '/assets/images/progres-qc-komponen.jpg', title: 'Boring & QC', category: 'QC', spanClass: 'lg:col-span-3 lg:row-span-1' },
                    ],
                },
                testimonials: {
                    eyebrow: '05 / TESTIMONI',
                    title: 'Kata Klien Kami',
                    items: [
                        { quote: 'Hasil suku cadang sangat akurat dan presisi untuk mesin mobil maupun industri.', name: 'Gunawan Golf', role: 'Klien Otomotif', initials: 'GG' },
                        { quote: 'Toleransi rapi dan fitur tracking foto memudahkan kami memantau progres dari kantor.', name: 'Hendra Wijaya', role: 'Maintenance Industri', initials: 'HW' },
                        { quote: 'SLYP cylinder head dan grinding crankshaft cepat, komunikasi jelas, nota transparan.', name: 'Budi Santoso', role: 'Bengkel Rekanan', initials: 'BS' },
                    ],
                },
                cta: { eyebrow: 'MULAI SEKARANG', title: 'Siap Konsultasi atau Lacak Pesanan?', btnTrack: 'Demo Tracking', btnContact: 'WhatsApp', btnPortal: 'Portal Staf' },
                footer: {
                    desc: 'Bengkel pemesinan, bubut presisi & otomotif Purwokerto.',
                    navTitle: 'Menu', hoursTitle: 'Jam Operasional', contactTitle: 'Kontak',
                    hours: [{ days: 'Sen–Jum', time: '08.00–16.30' }, { days: 'Sabtu', time: '08.00–14.00' }, { days: 'Minggu', time: 'Tutup' }],
                    copyright: '© 2026 PT Alexander Cipta Karya.', linkPortal: 'Portal', linkDemo: 'Tracking',
                },
            },
            en: {
                nav: { home: 'Home', about: 'About', service: 'Services', gallery: 'Gallery', contact: 'Contact', signIn: 'Sign In' },
                hero: {
                    eyebrow: 'PT ALEXANDER CIPTA KARYA — PURWOKERTO',
                    titleHtml: 'Precision <span class=\'text-primary\'>Machining</span> &amp; Automotive Engineering.',
                    subtitle: 'Purwokerto industrial lathe workshop with real-time Work Order tracking.',
                    trackPlaceholder: 'WO Code (e.g. DEMO-WO-001)',
                    trackButton: 'Track',
                    trackDemoLabel: 'Demo: DEMO-WO-001',
                    exploreServices: 'Services',
                    photoCaptionLeft: 'Lathe Workshop — Purwokerto',
                    photoCaptionRight: '±0.01 mm',
                },
                metrics: [
                    { target: 20, suffix: '+', label: 'Years Experience', code: 'EXP // 01' },
                    { target: 4, suffix: '', label: 'Core Divisions', code: 'DIV // 02' },
                    { target: 100, suffix: '%', label: 'QR Tracking', code: 'SYS // 03' },
                    { target: 5000, suffix: '+', label: 'Precision Parts', code: 'OUT // 04' },
                ],
                about: {
                    eyebrow: '01 / ABOUT',
                    title: 'Industrial & Automotive Precision Partner',
                    body: 'Purwokerto machining, turning, and fabrication workshop delivering tight industrial tolerances with digital Work Order tracking.',
                    photoBadgeTitle: 'Purwokerto Workshop',
                    photoBadgeSub: 'Mon–Sat · 08:00–16:30',
                    highlights: [
                        { icon: 'crosshair', title: 'High Precision', desc: 'Micrometer calibration at every stage.' },
                        { icon: 'clock', title: 'On-Time', desc: 'Real-time digital scheduling.' },
                        { icon: 'shield-check', title: 'Industrial Grade', desc: 'Automotive & factory materials.' },
                        { icon: 'award', title: 'QC Verified', desc: 'Photo-documented final inspection.' },
                    ],
                },
                services: {
                    eyebrow: '02 / SERVICES',
                    title: 'Machining Services',
                    ctaCard: 'Inquire',
                    items: [
                        { code: '01', title: 'Precision Turning', desc: 'High-accuracy shafts, bushings, and cylinders.', image: '/assets/images/service-lathe.jpg', bullets: ['Lathe & Threading', 'Milling & Boring', 'Surface Grinding'] },
                        { code: '02', title: 'Fabrication & Welding', desc: 'Metal structures and crack repairs.', image: '/assets/images/progres-pengelasan.jpg', bullets: ['TIG & Cast Iron', 'Custom Housings', 'Hardfacing Rebuild'] },
                        { code: '03', title: 'Automotive Repair', desc: 'Diesel and petrol engine reconditioning.', image: '/assets/images/progres-bubut-silinder.jpg', bullets: ['Head Resurfacing', 'Reboring & Honing', 'Crankshaft Grinding'] },
                        { code: '04', title: 'Custom Spare Parts', desc: 'Bespoke parts from samples or drawings.', image: '/assets/images/service-automotive.jpg', bullets: ['Reverse Engineering', 'Prototype & Batch', 'S45C & Stainless'] },
                    ],
                },
                workflow: {
                    eyebrow: '03 / WORKFLOW',
                    title: 'Digital Work Order',
                    steps: [
                        { num: '01', icon: 'clipboard-list', title: 'Create WO', desc: 'Log customer & item specs digitally.' },
                        { num: '02', icon: 'qr-code', title: 'Send QR', desc: 'Share unique tracking link & QR.' },
                        { num: '03', icon: 'camera', title: 'Photo Updates', desc: 'Live workshop photos per stage.' },
                        { num: '04', icon: 'receipt-text', title: 'Invoice & Pay', desc: 'PDF invoice & transfer verification.' },
                    ],
                },
                gallery: {
                    eyebrow: '04 / GALLERY',
                    title: 'Workshop Documentation',
                    zoomLabel: 'Zoom',
                    items: [
                        { src: '/assets/images/recent-work-2.jpg', title: 'Production Floor', category: 'WORKSHOP', spanClass: 'lg:col-span-6 lg:row-span-2' },
                        { src: '/assets/images/progres-cylinder-head-masuk.jpg', title: 'Cylinder Head Intake', category: 'AUTOMOTIVE', spanClass: 'lg:col-span-6 lg:row-span-1' },
                        { src: '/assets/images/progres-pembubutan-presisi.jpg', title: 'Shaft Turning', category: 'TURNING', spanClass: 'lg:col-span-3 lg:row-span-1' },
                        { src: '/assets/images/progres-qc-komponen.jpg', title: 'Boring & QC', category: 'QC', spanClass: 'lg:col-span-3 lg:row-span-1' },
                    ],
                },
                testimonials: {
                    eyebrow: '05 / TESTIMONIALS',
                    title: 'Client Reviews',
                    items: [
                        { quote: 'Accurate, precision spare parts for both automotive engines and industrial machines.', name: 'Gunawan Golf', role: 'Automotive Client', initials: 'GG' },
                        { quote: 'Tight tolerances and live photo tracking let us monitor every job from the office.', name: 'Hendra Wijaya', role: 'Industrial Maintenance', initials: 'HW' },
                        { quote: 'Fast cylinder head resurfacing and crankshaft grinding with transparent invoicing.', name: 'Budi Santoso', role: 'Partner Workshop', initials: 'BS' },
                    ],
                },
                cta: { eyebrow: 'GET STARTED', title: 'Ready to Consult or Track Your Order?', btnTrack: 'Demo Tracking', btnContact: 'WhatsApp', btnPortal: 'Staff Portal' },
                footer: {
                    desc: 'Precision machining, turning & automotive workshop in Purwokerto.',
                    navTitle: 'Menu', hoursTitle: 'Hours', contactTitle: 'Contact',
                    hours: [{ days: 'Mon–Fri', time: '08:00–16:30' }, { days: 'Sat', time: '08:00–14:00' }, { days: 'Sun', time: 'Closed' }],
                    copyright: '© 2026 PT Alexander Cipta Karya.', linkPortal: 'Portal', linkDemo: 'Tracking',
                },
            },
        },
        get t() { return this.copy[this.lang]; },
        init() {
            const revealObs = new IntersectionObserver((entries) => {
                entries.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('is-visible'); revealObs.unobserve(e.target); } });
            }, { threshold: 0.1 });
            const metricObs = new IntersectionObserver((entries) => {
                entries.forEach((e) => { if (e.isIntersecting && !this.metricsAnimated) { this.metricsAnimated = true; this.animateMetrics(); metricObs.unobserve(e.target); } });
            }, { threshold: 0.02 });
            this.$nextTick(() => {
                this.$el.querySelectorAll('.reveal').forEach((el) => revealObs.observe(el));
                const m = this.$el.querySelector('#trust-metrics');
                if (m) metricObs.observe(m);
                window.refreshIcons?.();
            });
        },
        setLang(l) { this.lang = l; this.$nextTick(() => window.refreshIcons?.()); },
        animateMetrics() {
            const targets = [20, 4, 100, 5000];
            const start = performance.now();
            const tick = (now) => {
                const p = Math.min((now - start) / 950, 1);
                const ease = 1 - Math.pow(1 - p, 3);
                this.metricValues = targets.map((t) => Math.round(t * ease));
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        },
        formatMetric(i) { return (this.metricValues[i] ?? this.t.metrics[i].target).toLocaleString('id-ID') + this.t.metrics[i].suffix; },
        submitTracking() {
            const code = (this.woInput || '').trim() || 'DEMO-WO-001';
            window.location.href = '/tracking?token=' + encodeURIComponent(code);
        },
        scrollTo(id) {
            this.mobileMenuOpen = false;
            document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        },
    }"
    class="min-h-screen bg-white text-navy selection:bg-primary selection:text-white overflow-x-clip"
>
    <!-- NAVBAR -->
    <header class="sticky top-0 z-50 bg-white/85 backdrop-blur-md border-b border-slate-200/70">
        <div class="max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-10 h-[72px] flex items-center justify-between gap-4">
            <a href="#home" @click.prevent="scrollTo('home')" class="flex flex-col leading-none shrink-0">
                <span class="font-mono-tech text-[9px] font-semibold uppercase tracking-[0.2em] text-slate-600 mb-0.5">Bengkel Mesin &amp; Bubut</span>
                <img src="{{ asset('assets/logo/alexander.svg') }}" alt="PT Alexander Cipta Karya" class="h-6 sm:h-7 w-auto object-contain">
            </a>

            <nav class="hidden lg:flex items-center gap-8 text-[13.5px] font-medium text-slate-600">
                <a href="#home" @click.prevent="scrollTo('home')" class="nav-link-editorial hover:text-primary transition-colors" x-text="t.nav.home"></a>
                <a href="#about" @click.prevent="scrollTo('about')" class="nav-link-editorial hover:text-primary transition-colors" x-text="t.nav.about"></a>
                <a href="#service" @click.prevent="scrollTo('service')" class="nav-link-editorial hover:text-primary transition-colors" x-text="t.nav.service"></a>
                <a href="#gallery" @click.prevent="scrollTo('gallery')" class="nav-link-editorial hover:text-primary transition-colors" x-text="t.nav.gallery"></a>
                <a href="#contact" @click.prevent="scrollTo('contact')" class="nav-link-editorial hover:text-primary transition-colors" x-text="t.nav.contact"></a>
            </nav>

            <div class="hidden md:flex items-center gap-3.5 shrink-0">
                <div class="inline-flex items-center rounded-lg p-0.5 bg-surface-indigo border border-blue-border font-mono-tech text-[11px] font-semibold">
                    <button type="button" @click="setLang('id')" class="px-2.5 py-1 rounded-md transition-all cursor-pointer" :class="lang === 'id' ? 'bg-primary text-white shadow-xs' : 'text-slate-600 hover:text-primary'">ID</button>
                    <button type="button" @click="setLang('en')" class="px-2.5 py-1 rounded-md transition-all cursor-pointer" :class="lang === 'en' ? 'bg-primary text-white shadow-xs' : 'text-slate-600 hover:text-primary'">EN</button>
                </div>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-primary hover:bg-primary-hover px-5 py-2.5 text-xs font-semibold text-white shadow-[0_8px_20px_-6px_rgba(29,78,216,0.4)] transition-all">
                    <span x-text="t.nav.signIn"></span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="flex items-center gap-2 md:hidden">
                <button type="button" @click="setLang(lang === 'id' ? 'en' : 'id')" class="font-mono-tech px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-surface-indigo border border-blue-border text-primary" x-text="lang.toUpperCase()"></button>
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-lg bg-surface-indigo border border-blue-border text-navy">
                    <i :data-lucide="mobileMenuOpen ? 'x' : 'menu'" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <div x-show="mobileMenuOpen" class="md:hidden bg-white border-b border-slate-200 px-5 pt-3 pb-5 space-y-1 shadow-lg" style="display: none">
            <a href="#home" @click.prevent="scrollTo('home')" class="block py-2 text-sm font-semibold text-navy" x-text="t.nav.home"></a>
            <a href="#about" @click.prevent="scrollTo('about')" class="block py-2 text-sm font-semibold text-navy" x-text="t.nav.about"></a>
            <a href="#service" @click.prevent="scrollTo('service')" class="block py-2 text-sm font-semibold text-navy" x-text="t.nav.service"></a>
            <a href="#gallery" @click.prevent="scrollTo('gallery')" class="block py-2 text-sm font-semibold text-navy" x-text="t.nav.gallery"></a>
            <a href="#contact" @click.prevent="scrollTo('contact')" class="block py-2 text-sm font-semibold text-navy" x-text="t.nav.contact"></a>
            <div class="pt-3 mt-2 border-t border-slate-100">
                <a href="{{ route('login') }}" class="btn btn-primary w-full" x-text="t.nav.signIn"></a>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section id="home" class="bg-gradient-to-b from-white to-soft-blue pt-12 pb-16 sm:pt-16 sm:pb-20 lg:pt-20 lg:pb-24">
        <div class="max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-7">
                    <div class="hero-stagger hero-delay-1 flex items-center gap-3">
                        <span class="w-7 h-[2px] bg-primary shrink-0"></span>
                        <span class="font-mono-tech text-[11px] sm:text-xs font-semibold uppercase tracking-[0.16em] text-primary" x-text="t.hero.eyebrow"></span>
                    </div>
                    <h1 class="hero-stagger hero-delay-2 font-display mt-5 text-3xl sm:text-5xl lg:text-[54px] font-bold leading-[1.08] text-navy" x-html="t.hero.titleHtml"></h1>
                    <p class="hero-stagger hero-delay-3 mt-5 text-sm sm:text-base lg:text-[17px] text-slate-600 leading-relaxed max-w-2xl" x-text="t.hero.subtitle"></p>

                    <div class="hero-stagger hero-delay-4 mt-8 max-w-2xl">
                        <form @submit.prevent="submitTracking()" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 rounded-2xl bg-white border border-slate-300 p-2 shadow-[0_14px_34px_-12px_rgba(11,30,71,0.12)] focus-within:border-primary focus-within:ring-3 focus-within:ring-primary/15 transition-all">
                            <div class="relative flex-1 min-w-0">
                                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                                <input x-model="woInput" type="text" :placeholder="t.hero.trackPlaceholder" class="w-full rounded-xl bg-transparent pl-10 pr-3 py-2.5 text-sm text-navy placeholder:text-slate-400 focus:outline-none">
                            </div>
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary hover:bg-primary-hover px-6 py-3 text-sm font-semibold text-white transition-all cursor-pointer shrink-0">
                                <span x-text="t.hero.trackButton"></span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </form>
                        <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs sm:text-[13px]">
                            <a href="{{ route('tracking.show', ['token' => 'DEMO-WO-001']) }}" class="font-mono-tech inline-flex items-center gap-1.5 font-semibold text-primary hover:text-navy">
                                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                                <span x-text="t.hero.trackDemoLabel"></span>
                            </a>
                            <span class="hidden sm:inline text-slate-300">|</span>
                            <button type="button" @click="scrollTo('service')" class="inline-flex items-center gap-1.5 font-semibold text-slate-600 hover:text-primary cursor-pointer">
                                <span x-text="t.hero.exploreServices"></span>
                                <i data-lucide="arrow-down" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 hero-stagger hero-delay-5">
                    <figure class="group overflow-hidden rounded-2xl border border-blue-border bg-white shadow-[0_22px_50px_-20px_rgba(11,30,71,0.16)]">
                        <div class="relative overflow-hidden bg-surface-indigo">
                            <img src="{{ asset('assets/images/progres-bubut-crankshaft.jpg') }}" alt="Workshop PT Alexander Cipta Karya" class="photo-editorial w-full aspect-[4/3.4] object-cover">
                        </div>
                        <figcaption class="px-5 py-3.5 bg-white border-t border-slate-200 flex items-center justify-between gap-2 text-xs">
                            <span class="font-semibold text-navy" x-text="t.hero.photoCaptionLeft"></span>
                            <span class="font-mono-tech font-semibold text-primary bg-surface-indigo px-2.5 py-0.5 rounded-md" x-text="t.hero.photoCaptionRight"></span>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>

    <!-- METRICS STRIP -->
    <section id="trust-metrics" class="bg-white border-y border-slate-200">
        <div class="max-w-[1320px] mx-auto px-5 sm:px-8 lg:px-10 py-10 sm:py-12">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-0 lg:divide-x lg:divide-slate-200">
                <template x-for="(metric, idx) in t.metrics" :key="metric.code">
                    <div class="lg:px-8 first:lg:pl-0 last:lg:pr-0">
                        <p class="font-mono-tech text-[10.5px] tracking-[0.16em] text-primary font-semibold uppercase" x-text="metric.code"></p>
                        <p class="font-display text-3xl sm:text-4xl font-bold text-navy mt-1.5" x-text="formatMetric(idx)"></p>
                        <p class="text-xs sm:text-[13px] text-slate-500 mt-1" x-text="metric.label"></p>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="py-20 sm:py-24 px-5 sm:px-8 lg:px-10 bg-soft-blue border-b border-slate-200">
        <div class="max-w-[1320px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <div class="lg:col-span-5 reveal">
                <div class="group relative overflow-hidden rounded-2xl border border-blue-border bg-white shadow-lg">
                    <img src="{{ asset('assets/images/about-storefront.jpg') }}" alt="Fasad PT Alexander Cipta Karya" class="photo-editorial w-full aspect-[4/3.6] object-cover" loading="lazy">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-navy/85 via-navy/15 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4 rounded-xl bg-navy/90 backdrop-blur-md border border-white/15 px-4 py-3 text-white flex items-center gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary text-white"><i data-lucide="map-pin" class="w-4 h-4"></i></span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold truncate" x-text="t.about.photoBadgeTitle"></p>
                            <p class="font-mono-tech text-[10.5px] text-blue-200 truncate" x-text="t.about.photoBadgeSub"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-7 reveal reveal-delay-1">
                <p class="font-mono-tech text-xs font-semibold tracking-[0.16em] text-primary uppercase" x-text="t.about.eyebrow"></p>
                <h2 class="font-display mt-3 text-3xl sm:text-4xl font-bold text-navy leading-[1.15]" x-text="t.about.title"></h2>
                <p class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed" x-text="t.about.body"></p>
                <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <template x-for="item in t.about.highlights" :key="item.title">
                        <div class="group rounded-xl bg-white border border-slate-200 p-5 hover:border-primary/40 transition-all">
                            <div class="flex items-start gap-3.5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-surface-indigo text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                                    <i :data-lucide="item.icon" class="w-5 h-5"></i>
                                </span>
                                <div>
                                    <h3 class="text-sm font-bold text-navy" x-text="item.title"></h3>
                                    <p class="mt-1 text-xs text-slate-500" x-text="item.desc"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="service" class="py-20 sm:py-24 px-5 sm:px-8 lg:px-10 bg-white border-b border-slate-200">
        <div class="max-w-[1320px] mx-auto">
            <div class="mb-12 reveal">
                <p class="font-mono-tech text-xs font-semibold tracking-[0.16em] text-primary uppercase" x-text="t.services.eyebrow"></p>
                <h2 class="font-display mt-2 text-3xl sm:text-4xl font-bold text-navy" x-text="t.services.title"></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <template x-for="(svc, idx) in t.services.items" :key="svc.code">
                    <article class="reveal group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white hover:border-primary/40 hover:shadow-lg transition-all" :class="idx % 2 === 1 ? 'reveal-delay-1' : ''">
                        <div class="relative h-56 overflow-hidden bg-navy">
                            <img :src="svc.image" :alt="svc.title" class="photo-editorial h-full w-full object-cover" loading="lazy">
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-navy/88 via-navy/25 to-transparent"></div>
                            <span class="font-mono-tech absolute top-4 left-4 rounded-md bg-navy/85 border border-white/15 px-2.5 py-1 text-xs font-semibold text-white" x-text="svc.code"></span>
                            <h3 class="font-display absolute bottom-4 left-5 right-5 text-xl font-bold text-white" x-text="svc.title"></h3>
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-sm text-slate-600" x-text="svc.desc"></p>
                                <ul class="mt-4 space-y-2">
                                    <template x-for="b in svc.bullets" :key="b">
                                        <li class="flex items-center gap-2 text-xs font-medium text-slate-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                                            <span x-text="b"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                                <a href="#contact" @click.prevent="scrollTo('contact')" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase text-navy group-hover:text-primary">
                                    <span x-text="t.services.ctaCard"></span>
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </a>
                                <span class="font-mono-tech text-[11px] text-slate-400" x-text="'SVC // ' + svc.code"></span>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>

    <!-- DIGITAL WORKFLOW -->
    <section class="py-20 sm:py-24 px-5 sm:px-8 lg:px-10 bg-navy text-white">
        <div class="max-w-[1320px] mx-auto">
            <div class="mb-12 reveal">
                <p class="font-mono-tech text-xs font-semibold tracking-[0.16em] text-[#60A5FA] uppercase" x-text="t.workflow.eyebrow"></p>
                <h2 class="font-display mt-2 text-3xl sm:text-4xl font-bold text-white" x-text="t.workflow.title"></h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <template x-for="(step, idx) in t.workflow.steps" :key="step.num">
                    <div class="reveal rounded-2xl border border-blue-400/20 bg-white/[0.04] p-6 hover:border-[#60A5FA]/60 transition-all" :class="idx === 1 ? 'reveal-delay-1' : idx === 2 ? 'reveal-delay-2' : idx === 3 ? 'reveal-delay-3' : ''">
                        <div class="flex items-center justify-between mb-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/30 text-[#93C5FD] border border-blue-400/25"><i :data-lucide="step.icon" class="w-5 h-5"></i></span>
                            <span class="font-mono-tech text-2xl font-bold text-blue-300/30" x-text="step.num"></span>
                        </div>
                        <h3 class="font-display text-lg font-bold text-white" x-text="step.title"></h3>
                        <p class="mt-2 text-xs text-slate-300" x-text="step.desc"></p>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- BENTO GALLERY -->
    <section id="gallery" class="py-20 sm:py-24 px-5 sm:px-8 lg:px-10 bg-soft-blue border-b border-slate-200">
        <div class="max-w-[1320px] mx-auto">
            <div class="mb-12 reveal">
                <p class="font-mono-tech text-xs font-semibold tracking-[0.16em] text-primary uppercase" x-text="t.gallery.eyebrow"></p>
                <h2 class="font-display mt-2 text-3xl sm:text-4xl font-bold text-navy" x-text="t.gallery.title"></h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 lg:grid-rows-2 gap-4 lg:h-[500px] reveal">
                <template x-for="item in t.gallery.items" :key="item.src">
                    <button type="button" @click="lightbox = { open: true, src: item.src, title: item.title, category: item.category }" class="group relative overflow-hidden rounded-2xl border border-blue-border bg-navy text-left cursor-pointer min-h-[220px] lg:min-h-0" :class="item.spanClass">
                        <img :src="item.src" :alt="item.title" class="photo-editorial absolute inset-0 h-full w-full object-cover" loading="lazy">
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-navy/88 via-navy/25 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-5">
                            <span class="font-mono-tech inline-block rounded bg-primary/95 px-2 py-0.5 text-[10px] font-semibold text-white uppercase" x-text="item.category"></span>
                            <p class="mt-1.5 font-display text-base font-bold text-white" x-text="item.title"></p>
                        </div>
                    </button>
                </template>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="py-20 sm:py-24 px-5 sm:px-8 lg:px-10 bg-white border-b border-slate-200">
        <div class="max-w-[1320px] mx-auto">
            <div class="mb-12 reveal">
                <p class="font-mono-tech text-xs font-semibold tracking-[0.16em] text-primary uppercase" x-text="t.testimonials.eyebrow"></p>
                <h2 class="font-display mt-2 text-3xl sm:text-4xl font-bold text-navy" x-text="t.testimonials.title"></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <template x-for="(item, idx) in t.testimonials.items" :key="item.name">
                    <article class="reveal flex flex-col justify-between rounded-2xl bg-soft-blue/70 border border-blue-border p-6 hover:bg-white hover:border-primary/40 transition-all" :class="idx === 1 ? 'reveal-delay-1' : idx === 2 ? 'reveal-delay-2' : ''">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="font-display text-3xl leading-none font-bold text-primary">&ldquo;</span>
                                <div class="flex gap-0.5 text-amber-400">
                                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                </div>
                            </div>
                            <p class="text-sm text-slate-700 leading-relaxed" x-text="item.quote"></p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-blue-border flex items-center gap-3">
                            <div class="h-9 w-9 rounded-full bg-navy text-white flex items-center justify-center font-mono-tech text-xs font-bold" x-text="item.initials"></div>
                            <div>
                                <p class="text-sm font-bold text-navy" x-text="item.name"></p>
                                <p class="text-xs text-slate-500" x-text="item.role"></p>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>

    <!-- ROYAL-TO-NAVY CTA BANNER -->
    <section class="py-14 px-5 sm:px-8 lg:px-10 bg-soft-blue">
        <div class="max-w-[1320px] mx-auto reveal">
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#1E3A8A] via-[#1D4ED8] to-[#0F2A66] px-6 py-10 sm:px-12 text-white shadow-xl flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <p class="font-mono-tech text-[11px] font-semibold tracking-[0.16em] text-[#BFDBFE] uppercase" x-text="t.cta.eyebrow"></p>
                    <h2 class="font-display mt-2 text-2xl sm:text-3xl font-bold text-white" x-text="t.cta.title"></h2>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('tracking.show', ['token' => 'DEMO-WO-001']) }}" class="inline-flex items-center gap-2 rounded-xl bg-white text-navy hover:bg-surface-indigo px-5 py-3 text-sm font-bold transition-all">
                        <i data-lucide="radar" class="w-4 h-4 text-primary"></i>
                        <span x-text="t.cta.btnTrack"></span>
                    </a>
                    <a href="https://wa.me/6281228178282" target="_blank" class="inline-flex items-center gap-2 rounded-xl bg-white/10 border border-white/25 text-white hover:bg-white/20 px-5 py-3 text-sm font-semibold transition-all">
                        <i data-lucide="message-circle" class="w-4 h-4 text-[#BFDBFE]"></i>
                        <span x-text="t.cta.btnContact"></span>
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/10 border border-white/25 text-white hover:bg-white/20 px-5 py-3 text-sm font-semibold transition-all" x-text="t.cta.btnPortal"></a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER (#081636) -->
    <footer id="contact" class="bg-navy-footer text-white pt-14 pb-9 px-5 sm:px-8 lg:px-10 border-t border-blue-900/60">
        <div class="max-w-[1320px] mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 pb-10 border-b border-blue-900/60">
                <div class="lg:col-span-4">
                    <span class="font-mono-tech text-[9px] font-semibold uppercase tracking-[0.2em] text-blue-200/80 block mb-1">Bengkel Mesin &amp; Bubut</span>
                    <img src="{{ asset('assets/logo/alexander.svg') }}" alt="PT Alexander Cipta Karya" class="h-8 w-auto">
                    <p class="mt-3 text-xs text-slate-300 max-w-xs" x-text="t.footer.desc"></p>
                </div>
                <div class="lg:col-span-2">
                    <h3 class="font-display text-sm font-bold uppercase mb-3" x-text="t.footer.navTitle"></h3>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="#home" @click.prevent="scrollTo('home')" class="hover:text-white" x-text="t.nav.home"></a></li>
                        <li><a href="#about" @click.prevent="scrollTo('about')" class="hover:text-white" x-text="t.nav.about"></a></li>
                        <li><a href="#service" @click.prevent="scrollTo('service')" class="hover:text-white" x-text="t.nav.service"></a></li>
                        <li><a href="#gallery" @click.prevent="scrollTo('gallery')" class="hover:text-white" x-text="t.nav.gallery"></a></li>
                    </ul>
                </div>
                <div class="lg:col-span-3">
                    <h3 class="font-display text-sm font-bold uppercase mb-3" x-text="t.footer.hoursTitle"></h3>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <template x-for="h in t.footer.hours" :key="h.days">
                            <li class="flex justify-between border-b border-blue-900/50 pb-1.5 last:border-0">
                                <span x-text="h.days"></span>
                                <span class="font-mono-tech text-white" x-text="h.time"></span>
                            </li>
                        </template>
                    </ul>
                </div>
                <div class="lg:col-span-3">
                    <h3 class="font-display text-sm font-bold uppercase mb-3" x-text="t.footer.contactTitle"></h3>
                    <ul class="space-y-2.5 text-xs text-slate-300">
                        <li class="flex items-center gap-2.5"><i data-lucide="phone" class="w-4 h-4 text-[#60A5FA]"></i><span class="font-mono-tech">+62 812-2817-8282</span></li>
                        <li class="flex items-center gap-2.5"><i data-lucide="phone-call" class="w-4 h-4 text-[#60A5FA]"></i><span class="font-mono-tech">(0281) 633002</span></li>
                        <li class="flex items-center gap-2.5"><i data-lucide="instagram" class="w-4 h-4 text-[#60A5FA]"></i><span>@alexanderciptakarya_pwt</span></li>
                    </ul>
                </div>
            </div>
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p x-text="t.footer.copyright"></p>
                <div class="flex items-center gap-5">
                    <a href="{{ route('tracking.show', ['token' => 'DEMO-WO-001']) }}" class="hover:text-white" x-text="t.footer.linkDemo"></a>
                    <a href="{{ route('login') }}" class="hover:text-white" x-text="t.footer.linkPortal"></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- LIGHTBOX -->
    <div x-show="lightbox.open" role="dialog" aria-modal="true" @click="lightbox.open = false" @keydown.escape.window="lightbox.open = false" class="fixed inset-0 z-[95] flex items-center justify-center bg-navy-footer/92 backdrop-blur-md p-4" style="display: none">
        <div @click.stop class="relative max-w-4xl w-full rounded-2xl overflow-hidden bg-navy border border-blue-400/25 shadow-2xl">
            <button type="button" @click="lightbox.open = false" class="absolute top-3 right-3 z-10 flex h-9 w-9 items-center justify-center rounded-xl bg-navy/85 text-white hover:bg-primary cursor-pointer"><i data-lucide="x" class="w-4 h-4"></i></button>
            <img :src="lightbox.src" :alt="lightbox.title" class="w-full max-h-[75vh] object-contain bg-navy-footer">
            <div class="px-5 py-3.5 border-t border-blue-900/60">
                <span class="font-mono-tech text-[10px] font-semibold uppercase text-[#60A5FA]" x-text="lightbox.category"></span>
                <p class="font-display text-base font-bold text-white" x-text="lightbox.title"></p>
            </div>
        </div>
    </div>
</div>
@endsection
