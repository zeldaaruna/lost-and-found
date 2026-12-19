<div
    id="confirm-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="confirm-modal-title"
>
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-slate-200/80 space-y-4">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-[#edf6dc] text-[#5c8127] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
            </div>
            <div class="space-y-1">
                <h3 id="confirm-modal-title" class="text-base font-bold text-slate-900">Konfirmasi Tindakan</h3>
                <p id="confirm-modal-message" class="text-sm text-slate-600 leading-relaxed">Apakah Anda yakin ingin melanjutkan?</p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-2">
            <button
                type="button"
                id="confirm-modal-cancel"
                class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition cursor-pointer"
            >
                Batal
            </button>
            <button
                type="button"
                id="confirm-modal-submit"
                class="px-4 py-2 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] text-white text-xs sm:text-sm font-semibold shadow-xs transition cursor-pointer"
            >
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('confirm-modal');
        const titleEl = document.getElementById('confirm-modal-title');
        const messageEl = document.getElementById('confirm-modal-message');
        const cancelBtn = document.getElementById('confirm-modal-cancel');
        const submitBtn = document.getElementById('confirm-modal-submit');

        if (!modal || !titleEl || !messageEl || !cancelBtn || !submitBtn) return;

        let pendingForm = null;

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            pendingForm = null;
            submitBtn.disabled = false;
        };

        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            if (!form.hasAttribute('data-confirm-title')) return;
            if (form.dataset.confirmed === 'true') return;

            e.preventDefault();
            pendingForm = form;
            titleEl.textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
            messageEl.textContent = form.getAttribute('data-confirm-message') || 'Apakah Anda yakin ingin melanjutkan?';
            submitBtn.textContent = form.getAttribute('data-confirm-button') || 'Ya, Lanjutkan';

            const isDanger = form.getAttribute('data-confirm-variant') === 'danger';
            submitBtn.classList.toggle('bg-red-600', isDanger);
            submitBtn.classList.toggle('hover:bg-red-700', isDanger);
            submitBtn.classList.toggle('bg-[#5c8127]', !isDanger);
            submitBtn.classList.toggle('hover:bg-[#4c6b1f]', !isDanger);

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });

        submitBtn.addEventListener('click', () => {
            if (!pendingForm) return;
            submitBtn.disabled = true;
            pendingForm.dataset.confirmed = 'true';
            pendingForm.submit();
        });

        cancelBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
        });
    });
</script>
