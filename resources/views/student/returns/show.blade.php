@extends('layouts.student')

@section('title', 'Detail Pengajuan Pengembalian | UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Detail Pengajuan Pengembalian</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">Periksa identitas penemu, foto barang, dan keterangan sebelum mengambil keputusan.</p>
    </div>
@endsection

@section('content')
    <div>
        <a
            href="{{ ($isOwner ?? false) ? route('student.reports.returns', $pengembalian->laporan_id) : route('student.returns.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#5c8127] transition"
        >
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>{{ ($isOwner ?? false) ? 'Kembali ke Daftar Pengajuan Masuk' : 'Kembali ke Pengembalian Saya' }}</span>
        </a>
    </div>

    @if (session('status_message'))
        <div class="rounded-xl border border-[#c7e09b] bg-[#edf8c6] px-4 py-3 text-sm font-medium text-[#3f5c16]" role="status">
            {{ session('status_message') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-stretch">
        {{-- Left: Foto Utama Barang Hilang --}}
        <section class="h-full bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs flex flex-col gap-3">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-bold text-slate-900">Foto Barang Hilang</h2>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $pengembalian->return_status === 'Ditolak' ? 'bg-red-100 text-red-700' : 'bg-[#edf8c6] text-[#4d6f1f]' }}">
                    {{ $pengembalian->return_status }}
                </span>
            </div>

            @php
                $reportPhoto = $pengembalian->laporan->barang->photo ?? $pengembalian->found_photo;
            @endphp
            <a
                href="{{ $reportPhoto }}"
                data-lightbox-src="{{ $reportPhoto }}"
                data-lightbox-alt="{{ $pengembalian->laporan->barang->item_name }}"
                class="relative block flex-1 min-h-64 overflow-hidden rounded-xl border border-slate-200/80 bg-slate-100 cursor-zoom-in"
            >
                <img
                    src="{{ $reportPhoto }}"
                    alt="{{ $pengembalian->laporan->barang->item_name }}"
                    class="w-full h-64 lg:h-full lg:absolute lg:inset-0 object-cover"
                >
            </a>
        </section>

        {{-- Right: Identitas Penemu & Keterangan --}}
        <section class="h-full bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs flex flex-col gap-4">
            <h2 class="text-base font-bold text-slate-900">Informasi Penemu &amp; Keterangan</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-slate-400">ID Pengajuan</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $pengembalian->return_code }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Tanggal Pengajuan</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $pengembalian->return_date->format('d M Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Nama Penemu</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $pengembalian->user->name }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Kontak Penemu</p>
                    <p class="font-semibold text-slate-900 mt-0.5 break-all">{{ $pengembalian->contact_information ?? $pengembalian->user->email }}</p>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 space-y-2">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Foto Bukti Pengembalian</h3>
                <a
                    href="{{ $pengembalian->found_photo }}"
                    data-lightbox-src="{{ $pengembalian->found_photo }}"
                    data-lightbox-alt="Foto bukti pengembalian"
                    class="block cursor-zoom-in"
                >
                    <img
                        src="{{ $pengembalian->found_photo }}"
                        alt="Foto bukti pengembalian"
                        class="w-full max-h-56 object-cover rounded-xl border border-slate-200/80 bg-slate-100 hover:opacity-95 transition"
                    >
                </a>
            </div>

            <div class="pt-3 border-t border-slate-100 space-y-1.5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Keterangan Penemuan</h3>
                <p class="text-sm leading-relaxed text-slate-600">{{ $pengembalian->additional_notes }}</p>
            </div>

            @if (! empty($pengembalian->verification_notes))
                <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 space-y-1">
                    <p class="text-xs font-semibold text-slate-700">Catatan Keputusan</p>
                    <p class="text-xs text-slate-600">{{ $pengembalian->verification_notes }}</p>
                </div>
            @endif
        </section>
    </div>

    {{-- Owner Decision Card --}}
    @if ($canDecide)
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs flex flex-col justify-center gap-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Keputusan Pemilik Barang</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Setujui jika barang sesuai, atau tolak dengan menyertakan alasan.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button
                        type="button"
                        id="btn-open-reject"
                        class="px-4 py-2.5 rounded-xl border border-red-300 text-red-600 hover:bg-red-50 text-sm font-semibold transition cursor-pointer"
                    >
                        Tolak
                    </button>

                    <form
                        method="POST"
                        action="{{ route('student.returns.decide', $pengembalian->id) }}"
                        class="m-0"
                        data-confirm-title="Setujui Pengembalian"
                        data-confirm-message="Apakah Anda yakin barang ini milik Anda dan ingin menyetujui pengembalian? Status laporan akan berubah menjadi Selesai."
                        data-confirm-button="Ya, Setujui"
                    >
                        @csrf
                        <input type="hidden" name="decision" value="approve">
                        <button
                            type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] text-white text-sm font-semibold shadow-xs transition cursor-pointer"
                        >
                            Setujui
                        </button>
                    </form>
                </div>
            </div>

            <form
                id="reject-form"
                method="POST"
                action="{{ route('student.returns.decide', $pengembalian->id) }}"
                class="{{ $errors->has('verification_notes') ? '' : 'hidden' }} pt-4 border-t border-slate-100 space-y-3"
                data-confirm-title="Tolak Pengembalian"
                data-confirm-message="Pengajuan ini akan ditolak dan alasan penolakan akan dikirim ke penemu. Lanjutkan?"
                data-confirm-button="Ya, Tolak"
                data-confirm-variant="danger"
            >
                @csrf
                <input type="hidden" name="decision" value="reject">
                <div>
                    <label for="verification_notes" class="block text-sm font-medium text-slate-700 mb-1.5">
                        <span class="text-red-500">*</span> Alasan Penolakan
                    </label>
                    <textarea
                        id="verification_notes"
                        name="verification_notes"
                        rows="3"
                        required
                        placeholder="Jelaskan mengapa pengajuan pengembalian ini ditolak..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/15 transition"
                    >{{ old('verification_notes') }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-2">
                    <button
                        type="button"
                        id="btn-cancel-reject"
                        class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition cursor-pointer"
                    >
                        Konfirmasi Tolak
                    </button>
                </div>
            </form>
        </section>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const rejectForm = document.getElementById('reject-form');
                const openRejectBtn = document.getElementById('btn-open-reject');
                const cancelRejectBtn = document.getElementById('btn-cancel-reject');
                const notesInput = document.getElementById('verification_notes');

                openRejectBtn?.addEventListener('click', () => {
                    rejectForm.classList.remove('hidden');
                    notesInput?.focus();
                });

                cancelRejectBtn?.addEventListener('click', () => {
                    rejectForm.classList.add('hidden');
                });
            });
        </script>
    @endif
@endsection
