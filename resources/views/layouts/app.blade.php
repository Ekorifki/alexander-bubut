<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Internal') — PT Alexander Cipta Karya</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo/alexander.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-screen bg-canvas text-navy antialiased"
    x-data="{
        sidebarOpen: false,
        sidebarCollapsed: localStorage.getItem('alexander_sidebar_collapsed_v1') === 'true',
        toggleSidebar() {
            this.sidebarCollapsed = !this.sidebarCollapsed;
            localStorage.setItem('alexander_sidebar_collapsed_v1', String(this.sidebarCollapsed));
            window.refreshIcons?.();
        },
        qrModal: { open: false, woId: '', customer: '', token: '', url: '', dataUrl: '', copied: false },
        async openQr(woId, customer, token, url) {
            this.qrModal = { open: true, woId, customer, token, url, dataUrl: '', copied: false };
            this.qrModal.dataUrl = await window.QRCode.toDataURL(url, { width: 320, margin: 2, color: { dark: '#0B1E47', light: '#FFFFFF' } });
            window.refreshIcons?.();
        },
        downloadQr() {
            if (!this.qrModal.dataUrl) return;
            const a = document.createElement('a');
            a.href = this.qrModal.dataUrl;
            a.download = 'QR-' + this.qrModal.woId + '.png';
            a.click();
        },
        copyQrLink() {
            navigator.clipboard?.writeText(this.qrModal.url);
            this.qrModal.copied = true;
            setTimeout(() => this.qrModal.copied = false, 2000);
        },
        confirmModal: { open: false, title: '', message: '', action: '', method: 'DELETE', confirmText: 'Ya, Hapus', variant: 'danger' },
        askConfirm({ title, message, action, method = 'DELETE', confirmText = 'Ya, Hapus', variant = 'danger' }) {
            this.confirmModal = { open: true, title, message, action, method, confirmText, variant };
            window.refreshIcons?.();
        },
        lightbox: { open: false, src: '', title: '' },
        openLightbox(src, title = '') {
            this.lightbox = { open: true, src, title };
            window.refreshIcons?.();
        }
    }"
>
    <x-sidebar :active="$activeNav ?? 'dashboard'" />

    <div
        class="min-h-screen flex flex-col min-w-0 transition-all duration-300 ease-in-out print:pl-0"
        :class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-64'"
    >
        <x-topbar :title="$pageTitle ?? 'Dashboard'" />

        <main class="flex-1 px-4 sm:px-8 py-6 sm:py-8 max-w-[1440px] w-full mx-auto animate-fade-up">
            @yield('content')
        </main>
    </div>

    <!-- Global Toast -->
    <x-toast />

    <!-- Global Confirmation Modal (POST/DELETE form submit) -->
    <div
        x-show="confirmModal.open"
        x-transition.opacity.duration.200ms
        @keydown.escape.window="confirmModal.open = false"
        class="fixed inset-0 z-[90] flex items-center justify-center bg-navy/50 backdrop-blur-xs p-4 print:hidden"
        style="display: none"
    >
        <div @click.outside="confirmModal.open = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-200">
            <div class="flex items-start gap-4">
                <span
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl"
                    :class="confirmModal.variant === 'danger' ? 'bg-rose-50 text-rose-600' : 'bg-surface-indigo text-primary'"
                >
                    <i :data-lucide="confirmModal.variant === 'danger' ? 'alert-triangle' : 'check-circle-2'" class="w-5 h-5"></i>
                </span>
                <div>
                    <h3 class="font-display text-lg font-bold text-navy" x-text="confirmModal.title"></h3>
                    <p class="mt-1 text-sm text-slate-600" x-text="confirmModal.message"></p>
                </div>
            </div>
            <form :action="confirmModal.action" method="POST" class="mt-6 flex items-center justify-end gap-2.5">
                @csrf
                <template x-if="confirmModal.method !== 'POST'">
                    <input type="hidden" name="_method" :value="confirmModal.method">
                </template>
                <button type="button" @click="confirmModal.open = false" class="btn btn-neutral btn-sm">Batal</button>
                <button
                    type="submit"
                    class="btn btn-sm"
                    :class="confirmModal.variant === 'danger' ? 'btn-danger' : 'btn-primary'"
                    x-text="confirmModal.confirmText"
                ></button>
            </form>
        </div>
    </div>

    <!-- Global QR Modal -->
    <div
        x-show="qrModal.open"
        x-transition.opacity.duration.200ms
        @keydown.escape.window="qrModal.open = false"
        class="fixed inset-0 z-[92] flex items-center justify-center bg-navy/55 backdrop-blur-xs p-4 print:hidden"
        style="display: none"
    >
        <div @click.outside="qrModal.open = false" class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl border border-slate-200 text-center">
            <div class="flex items-center justify-between mb-3">
                <span class="font-mono-tech text-xs font-bold text-primary bg-surface-indigo px-2.5 py-1 rounded-md" x-text="qrModal.woId"></span>
                <button type="button" @click="qrModal.open = false" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <p class="text-xs font-semibold text-slate-500" x-text="qrModal.customer"></p>
            <div class="my-4 flex justify-center">
                <img x-show="qrModal.dataUrl" :src="qrModal.dataUrl" alt="QR Code" class="w-44 h-44 rounded-xl border border-slate-200 bg-white p-2">
            </div>
            <p class="font-mono-tech text-xs font-bold text-navy mb-4" x-text="qrModal.token"></p>
            <div class="space-y-2">
                <button type="button" @click="downloadQr()" class="btn btn-primary btn-sm w-full">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Unduh QR</span>
                </button>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="copyQrLink()" class="btn btn-soft btn-sm w-full">
                        <span x-text="qrModal.copied ? 'Tersalin!' : 'Salin Link'"></span>
                    </button>
                    <a :href="qrModal.url" target="_blank" class="btn btn-neutral btn-sm w-full">Buka</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Lightbox Modal -->
    <div
        x-show="lightbox.open"
        role="dialog"
        aria-modal="true"
        @click="lightbox.open = false"
        @keydown.escape.window="lightbox.open = false"
        class="fixed inset-0 z-[95] flex items-center justify-center bg-navy-footer/92 backdrop-blur-md p-4 print:hidden"
        style="display: none"
    >
        <div @click.stop class="relative max-w-4xl w-full rounded-2xl overflow-hidden bg-navy border border-blue-400/25 shadow-2xl">
            <button type="button" @click="lightbox.open = false" class="absolute top-3 right-3 z-10 flex h-9 w-9 items-center justify-center rounded-xl bg-navy/85 text-white hover:bg-primary cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
            <img :src="lightbox.src" :alt="lightbox.title" class="w-full max-h-[78vh] object-contain bg-navy-footer">
            <div x-show="lightbox.title" class="px-5 py-3 border-t border-blue-900/60 text-sm font-bold text-white" x-text="lightbox.title"></div>
        </div>
    </div>
</body>
</html>
