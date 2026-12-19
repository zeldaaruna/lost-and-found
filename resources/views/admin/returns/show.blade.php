@extends('layouts.admin')

@section('title', 'Detail Verifikasi Pengembalian | Admin UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Verifikasi Pengembalian</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">Bandingkan informasi laporan barang hilang dengan bukti dari mahasiswa penemu.</p>
    </div>
@endsection

@section('content')
    {{-- Back Link --}}
    <div>
        <a href="{{ route('admin.returns.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#5c8127] transition">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Daftar Pengembalian</span>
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
        {{-- Left: Informasi Laporan Barang Hilang --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Informasi Barang Hilang</h2>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $item['status_bg'] }}">
                    {{ $item['status'] }}
                </span>
            </div>

            <div class="flex items-start gap-4">
                <img
                    src="{{ $item['item_image'] }}"
                    alt="{{ $item['item_name'] }}"
                    class="w-20 h-20 rounded-xl object-cover bg-slate-100 shrink-0"
                >
                <div class="space-y-1 min-w-0">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-700">
                        {{ $item['report_code'] }}
                    </span>
                    <h3 class="text-lg font-bold text-slate-900 leading-snug">{{ $item['item_name'] }}</h3>
                    <p class="text-xs text-slate-500">{{ $item['location'] }} • {{ $item['report_date'] }}</p>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100 space-y-1.5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Deskripsi Barang Hilang</h4>
                <p class="text-sm leading-relaxed text-slate-600">{{ $item['item_description'] }}</p>
            </div>
        </section>

        {{-- Right: Informasi Penemu & Bukti Barang --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-4">
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Informasi Pengajuan Pengembalian</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-slate-400">Nama Pengaju</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $item['finder_name'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Kontak</p>
                    <p class="font-semibold text-slate-900 mt-0.5 break-all">{{ $item['finder_contact'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">ID Pengajuan</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $item['return_code'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Tanggal Pengajuan</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $item['return_date'] }}</p>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100 space-y-2">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Foto Barang yang Ditemukan</h4>
                <a href="{{ $item['found_photo'] }}" target="_blank" rel="noopener noreferrer" class="block">
                    <img
                        src="{{ $item['found_photo'] }}"
                        alt="Foto bukti barang ditemukan"
                        class="w-full max-h-56 object-cover rounded-xl border border-slate-200/80 bg-slate-100"
                    >
                </a>
            </div>

            <div class="pt-2 border-t border-slate-100 space-y-1.5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Keterangan Penemuan</h4>
                <p class="text-sm leading-relaxed text-slate-600">{{ $item['additional_notes'] }}</p>
            </div>

            @if (! empty($item['verification_notes']))
                <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 space-y-1">
                    <p class="text-xs font-semibold text-slate-700">
                        Catatan Verifikasi
                        @if ($item['verified_by_name'])
                            ({{ $item['verified_by_name'] }} • {{ $item['verification_date'] }})
                        @endif
                    </p>
                    <p class="text-xs text-slate-600">{{ $item['verification_notes'] }}</p>
                </div>
            @endif
        </section>
    </div>

    {{-- Verification Decision Card --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-4">
        @if ($item['is_processed'])
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Keputusan verifikasi</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Pengajuan pengembalian ini sudah diproses dan tidak dapat diubah kembali.</p>
                </div>
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $item['status_bg'] }} self-start sm:self-auto">
                    {{ $item['status'] }}
                </span>
            </div>
        @else
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Keputusan verifikasi</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Tinjau bukti foto dan keterangan sebelum menyetujui atau menolak pengajuan.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button
                        type="button"
                        id="btn-open-reject"
                        class="px-4 py-2.5 rounded-xl border border-red-300 text-red-600 hover:bg-red-50 text-sm font-semibold transition cursor-pointer"
                    >
                        Tolak Pengajuan
                    </button>

                    <form method="POST" action="{{ route('admin.returns.verify', $item['id']) }}">
                        @csrf
                        <input type="hidden" name="decision" value="approve">
                        <button
                            type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] text-white text-sm font-semibold shadow-xs transition cursor-pointer"
                        >
                            Setujui Pengajuan
                        </button>
                    </form>
                </div>
            </div>

            {{-- Rejection Reason Form --}}
            <form
                id="reject-form"
                method="POST"
                action="{{ route('admin.returns.verify', $item['id']) }}"
                class="{{ $errors->has('verification_notes') ? '' : 'hidden' }} pt-4 border-t border-slate-100 space-y-3"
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
                        placeholder="Jelaskan alasan penolakan pengajuan pengembalian..."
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
                        Konfirmasi Tolak Pengajuan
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
