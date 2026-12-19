@extends('layouts.student')

@section('title', 'Detail Pengajuan Klaim | UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Detail Pengajuan Klaim</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">Pantau informasi klaim, bukti kepemilikan, dan hasil verifikasi admin.</p>
    </div>
@endsection

@section('content')
    @php
        $barang = $klaim->laporan->barang;
        $files = is_array($klaim->ownership_proof_files) ? $klaim->ownership_proof_files : [];
        $statusBg = $klaim->claim_status === 'Ditolak'
            ? 'bg-red-100 text-red-700'
            : 'bg-[#edf8c6] text-[#4d6f1f]';
    @endphp

    <div>
        <a
            href="{{ route('student.claims.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#5c8127] transition"
        >
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Klaim Saya</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-stretch">
        {{-- Left: Foto Barang Ditemukan --}}
        <section class="h-full bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs flex flex-col gap-3">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-bold text-slate-900">Foto Barang Ditemukan</h2>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $statusBg }}">
                    {{ $klaim->claim_status }}
                </span>
            </div>

            <a
                href="{{ $barang->photo }}"
                data-lightbox-src="{{ $barang->photo }}"
                data-lightbox-alt="{{ $barang->item_name }}"
                class="relative block flex-1 min-h-64 overflow-hidden rounded-xl border border-slate-200/80 bg-slate-100 cursor-zoom-in"
            >
                <img
                    src="{{ $barang->photo }}"
                    alt="{{ $barang->item_name }}"
                    class="w-full h-64 lg:h-full lg:absolute lg:inset-0 object-cover"
                >
            </a>
        </section>

        {{-- Right: Informasi Klaim & Bukti Kepemilikan --}}
        <section class="h-full bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs flex flex-col gap-4">
            <h2 class="text-base font-bold text-slate-900">Informasi Klaim &amp; Bukti Kepemilikan</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-slate-400">ID Klaim</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $klaim->claim_code }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Tanggal Pengajuan</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $klaim->claim_date->format('d M Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Barang Diklaim</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $barang->item_name }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Kategori &amp; Lokasi</p>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $barang->category }} • {{ $barang->location }}</p>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 space-y-2">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Bukti Kepemilikan yang Diunggah</h3>
                @if (empty($files))
                    <p class="text-sm text-slate-500 italic">Bukti gambar belum tersedia</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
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
                                        class="w-full h-40 object-cover rounded-xl border border-slate-200/80 bg-slate-100 hover:opacity-95 transition"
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

            <div class="pt-3 border-t border-slate-100 space-y-1.5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Keterangan Klaim</h3>
                <p class="text-sm leading-relaxed text-slate-600">{{ $klaim->additional_notes ?? '-' }}</p>
            </div>
        </section>
    </div>

    {{-- Status Verifikasi Card --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs flex flex-col justify-center gap-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Status Verifikasi Klaim</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    @if ($klaim->claim_status === 'Menunggu verifikasi')
                        Klaim Anda sedang menunggu verifikasi oleh admin.
                    @elseif ($klaim->claim_status === 'Disetujui' && $klaim->laporan->report_status === 'Menunggu Pengambilan')
                        Klaim Anda telah disetujui. Status laporan saat ini <span class="font-semibold text-[#5c8127]">Menunggu Pengambilan</span> dan penyerahan barang menunggu konfirmasi admin.
                    @elseif ($klaim->claim_status === 'Disetujui')
                        Barang telah diserahkan dan proses klaim berstatus <span class="font-semibold text-[#5c8127]">Selesai</span>.
                    @else
                        Klaim Anda ditolak oleh admin berdasarkan hasil pemeriksaan bukti.
                    @endif
                </p>
            </div>
            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $statusBg }} self-start sm:self-auto">
                {{ $klaim->claim_status === 'Disetujui' ? $klaim->laporan->report_status : $klaim->claim_status }}
            </span>
        </div>

        @if ($klaim->claim_status !== 'Menunggu verifikasi' && ! empty($klaim->verification_notes))
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 space-y-1">
                <p class="text-xs font-semibold text-slate-700">Catatan Verifikasi Admin</p>
                <p class="text-xs text-slate-600">{{ $klaim->verification_notes }}</p>
            </div>
        @endif
    </section>
@endsection
