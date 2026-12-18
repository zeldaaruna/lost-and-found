<div
    id="image-lightbox"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 p-4 sm:p-6 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-label="Preview foto ukuran penuh"
>
    <button
        type="button"
        id="lightbox-close"
        class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition cursor-pointer"
        aria-label="Tutup preview"
    >
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    <img
        id="lightbox-image"
        src=""
        alt="Preview foto"
        class="max-w-full max-h-[90vh] object-contain rounded-xl shadow-2xl select-none"
    >
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('image-lightbox');
        const modalImg = document.getElementById('lightbox-image');
        const closeBtn = document.getElementById('lightbox-close');

        if (!modal || !modalImg) return;

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modalImg.src = '';
            document.body.classList.remove('overflow-hidden');
        };

        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-lightbox-src]');
            if (!trigger) return;

            e.preventDefault();
            modalImg.src = trigger.getAttribute('data-lightbox-src') || '';
            modalImg.alt = trigger.getAttribute('data-lightbox-alt') || 'Preview foto';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        });

        closeBtn?.addEventListener('click', closeModal);

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    });
</script>
