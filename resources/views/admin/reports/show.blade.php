@extends('layouts.admin')

@section('title', 'Detail Laporan | Admin UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Detail Laporan</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">Informasi lengkap barang dan laporan yang dikirim oleh mahasiswa.</p>
    </div>
@endsection

@section('content')
    @php
        $barang = $laporan->barang;
        $pelapor = $laporan->user;
        $isLost = $laporan->report_type === 'hilang';
        $isEditingStatus = $errors->has('report_status');
    @endphp

    {{-- Back Link --}}
    <div>
        <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#5c8127] transition">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Daftar Laporan</span>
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

    {{-- Main Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        {{-- Left: Informasi Barang --}}
        <section class="lg:col-span-6 h-full bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs flex flex-col gap-5">
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Informasi Barang</h2>

            <div class="flex items-start gap-4">
                <img
                    src="{{ $barang->photo ?? 'https://via.placeholder.com/200?text=No+Image' }}"
                    alt="{{ $barang->item_name }}"
                    class="w-24 h-24 rounded-xl object-cover bg-slate-100 shrink-0"
                >
                <div class="space-y-1.5 min-w-0">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $isLost ? 'bg-red-100 text-red-700' : 'bg-[#edf8c6] text-[#4d6f1f]' }}">
                        {{ $isLost ? 'Barang hilang' : 'Barang ditemukan' }}
                    </span>
                    <h3 class="text-lg font-bold text-slate-900 leading-snug">{{ $barang->item_name }}</h3>
                    <p class="text-xs text-slate-500">
                        {{ $barang->category }} • {{ $barang->location }} • {{ $barang->item_date->format('d M Y') }}
                    </p>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 space-y-1.5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Deskripsi</h4>
                <p class="text-sm leading-relaxed text-slate-600">
                    {{ $barang->description }}
                </p>
            </div>

            <div class="pt-3 border-t border-slate-100 space-y-1.5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Catatan</h4>
                <p class="text-sm leading-relaxed text-slate-600">
                    {{ $laporan->additional_notes ?: 'Tidak ada catatan tambahan.' }}
                </p>
            </div>
        </section>

        {{-- Right: Informasi Laporan & Status Laporan --}}
        <div class="lg:col-span-6 flex flex-col gap-5 h-full">
            {{-- Informasi Laporan --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-4">
                <h2 class="text-base sm:text-lg font-bold text-slate-900">Informasi Laporan</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-slate-400">ID Laporan</p>
                        <p class="font-semibold text-slate-900 mt-0.5">{{ $laporan->report_code }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Pelapor</p>
                        <p class="font-semibold text-slate-900 mt-0.5">{{ $pelapor->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Tempat Kejadian</p>
                        <p class="font-semibold text-slate-900 mt-0.5">{{ $barang->detail_location ?? $barang->location }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Kontak Pelapor</p>
                        <p class="font-semibold text-slate-900 mt-0.5 break-all">{{ $laporan->contact_information ?? $pelapor->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Tanggal Laporan</p>
                        <p class="font-semibold text-slate-900 mt-0.5">{{ $laporan->report_date->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Waktu Kejadian</p>
                        <p class="font-semibold text-slate-900 mt-0.5">{{ $barang->item_date->format('H:i') }} WIB</p>
                    </div>
                </div>
            </section>

            {{-- Status Laporan --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Status laporan</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Perbarui status sesuai progres penanganan laporan.</p>
                    </div>

                    <button
                        type="button"
                        id="btn-edit-status"
                        class="{{ $isEditingStatus ? 'hidden' : 'inline-flex' }} items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] text-white text-xs font-semibold shadow-xs transition cursor-pointer shrink-0"
                    >
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Edit status</span>
                    </button>
                </div>

                {{-- Read-only Current Status --}}
                <div id="status-display" class="{{ $isEditingStatus ? 'hidden' : 'block' }} rounded-xl bg-slate-50 border border-slate-200/70 p-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#edf8c6] text-[#4d6f1f]">
                        {{ $laporan->report_status }}
                    </span>
                </div>

                {{-- Edit Status Form --}}
                <form
                    id="status-form"
                    method="POST"
                    action="{{ route('admin.reports.updateStatus', $laporan->id) }}"
                    class="{{ $isEditingStatus ? 'block' : 'hidden' }} space-y-4"
                    data-confirm-title="Simpan Status Laporan"
                    data-confirm-message="Perubahan status akan langsung terlihat pada halaman mahasiswa dan admin. Lanjutkan?"
                    data-confirm-button="Ya, Simpan Status"
                >
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="report_status" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Status laporan
                        </label>
                        <select
                            id="report_status"
                            name="report_status"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                        >
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(old('report_status', $laporan->report_status) === $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center justify-end gap-2.5">
                        <button
                            type="button"
                            id="btn-cancel-status"
                            class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-semibold transition cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] text-white text-xs font-semibold shadow-xs transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Simpan status</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>

    {{-- Monitoring Pengajuan Pengembalian (Khusus Barang Hilang) --}}
    @if ($isLost)
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Informasi Pengajuan Pengembalian</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar pengajuan pengembalian barang yang masuk dari mahasiswa (khusus monitoring).</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#edf8c6] text-[#4d6f1f] self-start sm:self-auto">
                    {{ $laporan->pengembalians->count() }} Pengajuan
                </span>
            </div>

            @if ($laporan->pengembalians->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-200 p-6 text-center">
                    <p class="text-sm text-slate-500">Belum ada pengajuan pengembalian barang</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($laporan->pengembalians as $pgm)
                        <article class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4 sm:p-5 flex flex-col md:flex-row gap-4 items-start">
                            <a
                                href="{{ $pgm->found_photo }}"
                                data-lightbox-src="{{ $pgm->found_photo }}"
                                data-lightbox-alt="Foto bukti pengembalian"
                                class="shrink-0 cursor-zoom-in"
                            >
                                <img
                                    src="{{ $pgm->found_photo }}"
                                    alt="Foto bukti pengembalian"
                                    class="w-28 h-28 rounded-xl object-cover border border-slate-200 bg-white hover:opacity-95 transition"
                                >
                            </a>

                            <div class="flex-1 min-w-0 space-y-2 w-full">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ $pgm->user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $pgm->return_code }} • {{ $pgm->return_date->format('d M Y H:i') }}</p>
                                    </div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $pgm->return_status === 'Ditolak' ? 'bg-red-100 text-red-700' : 'bg-[#edf8c6] text-[#4d6f1f]' }}">
                                        {{ $pgm->return_status }}
                                    </span>
                                </div>

                                <div class="pt-1">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Keterangan Penemu</p>
                                    <p class="text-sm text-slate-600 mt-0.5 leading-relaxed">{{ $pgm->additional_notes }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const editBtn = document.getElementById('btn-edit-status');
            const cancelBtn = document.getElementById('btn-cancel-status');
            const statusDisplay = document.getElementById('status-display');
            const statusForm = document.getElementById('status-form');

            editBtn?.addEventListener('click', () => {
                editBtn.classList.add('hidden');
                statusDisplay.classList.add('hidden');
                statusForm.classList.remove('hidden');
            });

            cancelBtn?.addEventListener('click', () => {
                statusForm.classList.add('hidden');
                statusDisplay.classList.remove('hidden');
                editBtn.classList.remove('hidden');
            });
        });
    </script>
@endsection
