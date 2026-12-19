@extends('layouts.admin')

@section('title', 'Detail Verifikasi Klaim | Admin UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Verifikasi Klaim</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">Bandingkan informasi pengklaim dengan detail laporan barang.</p>
    </div>
@endsection

@section('content')
    {{-- Back Link --}}
    <div>
        <a href="{{ route('admin.claims.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#5c8127] transition">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Daftar Klaim</span>
        </a>
    </div>

    {{-- Feedback Alert --}}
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

    {{-- Comparison Cards --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Left: Informasi Barang --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Informasi Barang</h2>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $claim['status_bg'] }}">
                    {{ $claim['status'] }}
                </span>
            </div>

            <div class="flex items-start gap-4">
                <img
                    src="{{ $claim['item_image'] }}"
                    alt="{{ $claim['item_name'] }}"
                    class="w-20 h-20 rounded-xl object-cover bg-slate-100 shrink-0"
                >
                <div class="space-y-1 min-w-0">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#edf8c6] text-[#4d6f1f]">
                        {{ $claim['item_type_label'] }}
                    </span>
                    <h3 class="text-lg font-bold text-slate-900 leading-snug">{{ $claim['item_name'] }}</h3>
                    <p class="text-xs text-slate-500">{{ $claim['location'] }} • {{ $claim['date'] }}</p>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100 space-y-1.5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Deskripsi Barang</h4>
                <p class="text-sm leading-relaxed text-slate-600">{{ $claim['item_description'] }}</p>
            </div>
        </section>

        {{-- Right: Informasi Pengklaim --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-4">
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Informasi Pengklaim</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-slate-400">Nama</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $claim['claimant_name'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Kontak</p>
                    <p class="font-semibold text-slate-900 mt-0.5 break-all">{{ $claim['claimant_contact'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Hubungan</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $claim['claimant_relation'] }}</p>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100 space-y-2">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Bukti Kepemilikan</h4>

                @php
                    $files = $claim['evidence_files'] ?? [];
                @endphp

                @if (empty($files))
                    <p class="text-sm text-slate-500 italic">Bukti gambar belum tersedia</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        @foreach ($files as $filePath)
                            @php
                                $isImage = preg_match('/\.(jpg|jpeg|png|webp|gif)(\?.*)?$/i', (string) $filePath);
                            @endphp
                            @if ($isImage)
                                <a
                                    href="{{ $filePath }}"
                                    data-lightbox-src="{{ $filePath }}"
                                    data-lightbox-alt="Bukti kepemilikan"
                                    class="block cursor-zoom-in"
                                >
                                    <img
                                        src="{{ $filePath }}"
                                        alt="Bukti kepemilikan"
                                        class="w-full h-44 object-cover rounded-xl border border-slate-200/80 bg-slate-100 hover:opacity-95 transition"
                                    >
                                </a>
                            @else
                                <a href="{{ $filePath }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl bg-[#edf6dc] text-[#4d6f1f] text-xs font-semibold hover:bg-[#e2f0c8] transition">
                                    <span>Lihat Lampiran Dokumen</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="pt-2 border-t border-slate-100 space-y-1.5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Keterangan Pengklaim</h4>
                <p class="text-sm leading-relaxed text-slate-600">{{ $claim['claim_description'] }}</p>
            </div>
        </section>
    </div>

    {{-- Verification Decision Card --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs flex flex-col justify-center gap-4">
        @if ($claim['is_processed'])
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Keputusan verifikasi</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        {{ $claim['status'] === 'Disetujui'
                            ? 'Klaim ini sudah disetujui oleh admin dan tidak dapat diverifikasi ulang.'
                            : 'Klaim ini telah ditolak oleh admin dan tidak dapat diverifikasi ulang.' }}
                    </p>
                </div>
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $claim['status_bg'] }} self-start sm:self-auto">
                    {{ $claim['status'] }}
                </span>
            </div>

            @if (! empty($claim['verification_notes']))
                <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 space-y-1">
                    <p class="text-xs font-semibold text-slate-700">
                        {{ $claim['status'] === 'Disetujui' ? 'Catatan Verifikasi' : 'Alasan Penolakan' }}
                    </p>
                    <p class="text-xs text-slate-600">{{ $claim['verification_notes'] }}</p>
                </div>
            @endif

            @if ($claim['can_handover'])
                <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-slate-900">Konfirmasi Penyerahan Barang</p>
                        <p class="text-xs text-slate-500">Status laporan saat ini <span class="font-semibold text-[#5c8127]">Menunggu Pengambilan</span>. Konfirmasi setelah barang diterima pemilik.</p>
                    </div>
                    <form
                        method="POST"
                        action="{{ route('admin.claims.handover', $claim['id']) }}"
                        class="m-0 shrink-0"
                        data-confirm-title="Konfirmasi Penyerahan Barang"
                        data-confirm-message="Pastikan barang sudah benar-benar diterima oleh pemiliknya. Status laporan akan berubah menjadi Selesai."
                        data-confirm-button="Ya, Konfirmasi Penyerahan"
                    >
                        @csrf
                        <button
                            type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] text-white text-sm font-semibold shadow-xs transition cursor-pointer"
                        >
                            Konfirmasi Penyerahan Barang
                        </button>
                    </form>
                </div>
            @elseif ($claim['status'] === 'Disetujui' && $claim['report_status'] === 'Selesai')
                <div class="rounded-xl bg-[#edf8c6] border border-[#c7e09b] px-4 py-3 text-xs font-semibold text-[#3f5c16]">
                    Barang telah diserahkan kepada pemilik dan laporan berstatus Selesai.
                </div>
            @endif
        @else
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Keputusan verifikasi</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Keputusan akan dikirimkan kepada mahasiswa.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button
                        type="button"
                        id="btn-open-reject"
                        class="px-4 py-2.5 rounded-xl border border-red-300 text-red-600 hover:bg-red-50 text-sm font-semibold transition cursor-pointer"
                    >
                        Tolak Klaim
                    </button>

                    <form
                        method="POST"
                        action="{{ route('admin.claims.verify', $claim['id']) }}"
                        class="m-0"
                        data-confirm-title="Setujui Klaim"
                        data-confirm-message="Klaim akan disetujui dan status laporan barang berubah menjadi Selesai. Lanjutkan?"
                        data-confirm-button="Ya, Setujui"
                    >
                        @csrf
                        <input type="hidden" name="decision" value="approve">
                        <button
                            type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] text-white text-sm font-semibold shadow-xs transition cursor-pointer"
                        >
                            Setujui Klaim
                        </button>
                    </form>
                </div>
            </div>

            {{-- Rejection Reason Form (toggled when Tolak Klaim is clicked or on validation error) --}}
            <form
                id="reject-form"
                method="POST"
                action="{{ route('admin.claims.verify', $claim['id']) }}"
                class="{{ $errors->has('verification_notes') ? '' : 'hidden' }} pt-4 border-t border-slate-100 space-y-3"
                data-confirm-title="Tolak Klaim"
                data-confirm-message="Klaim akan ditolak dan alasan penolakan akan ditampilkan ke mahasiswa. Lanjutkan?"
                data-confirm-button="Ya, Tolak"
                data-confirm-variant="danger"
            >
                @csrf
                <input type="hidden" name="decision" value="reject">
                <div>
                    <label for="verification_notes" class="block text-sm font-medium text-slate-700 mb-1.5">
                        <span class="text-red-500">*</span> Alasan / Catatan Penolakan
                    </label>
                    <textarea
                        id="verification_notes"
                        name="verification_notes"
                        rows="3"
                        required
                        placeholder="Jelaskan alasan penolakan klaim agar mahasiswa dapat memahami hasil verifikasi..."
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
                        Konfirmasi Tolak Klaim
                    </button>
                </div>
            </form>
        @endif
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
@endsection
