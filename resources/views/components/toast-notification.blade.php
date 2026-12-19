@php
    $toastSuccess = session('status_message');
    $toastError = session('error_message') ?: ($errors->any() ? $errors->first() : null);
@endphp

@if ($toastSuccess || $toastError)
    <div
        id="toast-notification"
        class="fixed bottom-5 right-5 z-50 max-w-sm w-[calc(100%-2.5rem)] rounded-2xl border px-4 py-3.5 shadow-lg flex items-start gap-3 transition-opacity duration-300 {{ $toastError ? 'border-red-200 bg-red-50 text-red-800' : 'border-[#c7e09b] bg-[#edf8c6] text-[#3f5c16]' }}"
        role="alert"
    >
        <div class="shrink-0 mt-0.5">
            @if ($toastError)
                <svg class="w-5 h-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            @else
                <svg class="w-5 h-5 text-[#5c8127]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            @endif
        </div>

        <p class="text-xs sm:text-sm font-medium flex-1 leading-snug">
            {{ $toastError ?: $toastSuccess }}
        </p>

        <button
            type="button"
            id="toast-close"
            class="shrink-0 p-1 rounded-lg hover:bg-black/5 transition cursor-pointer"
            aria-label="Tutup notifikasi"
        >
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toast = document.getElementById('toast-notification');
            const closeBtn = document.getElementById('toast-close');
            if (!toast) return;

            const dismiss = () => {
                toast.classList.add('opacity-0');
                setTimeout(() => toast.remove(), 300);
            };

            closeBtn?.addEventListener('click', dismiss);
            setTimeout(dismiss, 5000);
        });
    </script>
@endif
