@php
    $toastType = null;
    $toastMessage = null;
    if (session('toast_success')) { $toastType = 'success'; $toastMessage = session('toast_success'); }
    elseif (session('toast_warning')) { $toastType = 'warning'; $toastMessage = session('toast_warning'); }
    elseif (session('toast_error')) { $toastType = 'error'; $toastMessage = session('toast_error'); }
    elseif (session('toast_info')) { $toastType = 'info'; $toastMessage = session('toast_info'); }
@endphp

@if ($toastMessage)
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 4000)"
        x-show="show"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed top-5 right-5 z-[100] max-w-sm w-full px-4 sm:px-0 print:hidden"
    >
        <div class="flex items-start gap-3 rounded-2xl bg-white p-4 shadow-xl border {{ $toastType === 'success' ? 'border-emerald-200' : ($toastType === 'warning' ? 'border-amber-200' : ($toastType === 'error' ? 'border-rose-200' : 'border-blue-border')) }}">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl {{ $toastType === 'success' ? 'bg-emerald-50 text-emerald-600' : ($toastType === 'warning' ? 'bg-amber-50 text-amber-600' : ($toastType === 'error' ? 'bg-rose-50 text-rose-600' : 'bg-surface-indigo text-primary')) }}">
                <i data-lucide="{{ $toastType === 'success' ? 'check-circle-2' : ($toastType === 'warning' ? 'alert-triangle' : ($toastType === 'error' ? 'alert-circle' : 'info')) }}" class="w-4 h-4"></i>
            </span>
            <p class="flex-1 text-xs font-semibold text-navy leading-relaxed pt-1">{{ $toastMessage }}</p>
            <button type="button" @click="show = false" class="p-1 text-slate-400 hover:text-navy cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    </div>
@endif
