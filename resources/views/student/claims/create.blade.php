@extends('layouts.student')

@section('title', 'Ajukan Klaim Barang | UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Ajukan Klaim Barang</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">Unggah bukti kepemilikan dan tambahkan keterangan untuk mendukung klaim Anda.</p>
    </div>
@endsection

@section('content')
    {{-- Back Navigation --}}
    <div>
        <a href="{{ route('student.items.show', ['type' => 'ditemukan', 'id' => $barang->id]) }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#5c8127] transition">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Detail Barang Ditemukan</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            <p class="font-semibold mb-1">Periksa kembali form Anda:</p>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('student.claims.store', $barang->id) }}"
        enctype="multipart/form-data"
        class="space-y-5"
        data-confirm-title="Kirim Pengajuan Klaim"
        data-confirm-message="Bukti kepemilikan dan keterangan akan dikirim untuk diverifikasi oleh admin. Lanjutkan?"
        data-confirm-button="Ya, Kirim Klaim"
    >
        @csrf

        {{-- Informasi Barang Ditemukan Card --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-4">
            <h2 class="text-base font-bold text-slate-900">Informasi Barang Ditemukan</h2>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 rounded-xl bg-slate-50 border border-slate-200/70 p-4">
                @if (! empty($barang->photo))
                    <img
                        src="{{ $barang->photo }}"
                        alt="{{ $barang->item_name }}"
                        class="w-24 h-24 sm:w-28 sm:h-28 rounded-xl object-cover bg-slate-200 shrink-0"
                    >
                @else
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-xl bg-slate-200/80 text-slate-400 flex items-center justify-center shrink-0">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                @endif

                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">ID Laporan</p>
                        <p class="font-bold text-slate-900 mt-0.5">{{ $laporan->report_code }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nama Barang</p>
                        <p class="font-bold text-slate-900 mt-0.5">{{ $barang->item_name }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tanggal Barang Ditemukan</p>
                        <p class="font-bold text-slate-900 mt-0.5">{{ $laporan->report_date->locale('id')->translatedFormat('d F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Status Barang</p>
                        <p class="font-bold text-[#5c8127] mt-0.5">{{ $laporan->report_status }}</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Bukti Kepemilikan Card --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Bukti Kepemilikan <span class="text-red-500">*</span></h2>
                <p class="text-xs text-slate-500 mt-0.5">Unggah foto bukti seperti nota pembelian, foto lama bersama barang, atau dokumen pendukung lainnya.</p>
            </div>

            <label
                for="ownership_proof_files"
                class="flex flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-[#c7dc8d] bg-[#f7fbe9] hover:bg-[#f1f8da] p-7 sm:p-10 text-center cursor-pointer transition"
            >
                <div id="proof-previews" class="hidden w-full flex-wrap items-center justify-center gap-3 mb-2"></div>
                <div id="proof-placeholder" class="flex flex-col items-center gap-1.5">
                    <div class="w-10 h-10 rounded-full bg-white text-[#5c8127] flex items-center justify-center shadow-2xs">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                    </div>
                    <p class="text-xs sm:text-sm font-semibold text-slate-700">Klik untuk unggah foto</p>
                    <p class="text-[11px] text-slate-400">JPG, PNG, PDF • maks 5 MB (bisa lebih dari 1 file)</p>
                </div>
                <p id="proof-filename" class="hidden text-xs font-semibold text-[#5c8127]"></p>
                <input
                    id="ownership_proof_files"
                    name="ownership_proof_files[]"
                    type="file"
                    accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                    multiple
                    required
                    class="sr-only"
                >
            </label>
        </section>

        {{-- Keterangan Card --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-3">
            <div>
                <label for="additional_notes" class="block text-base font-bold text-slate-900">
                    Keterangan <span class="text-red-500">*</span>
                </label>
                <p class="text-xs text-slate-500 mt-0.5">Jelaskan secara singkat mengapa barang ini milik Anda, seperti ciri khas, isi, tanda khusus, atau konteks kehilangan.</p>
            </div>

            <textarea
                id="additional_notes"
                name="additional_notes"
                rows="4"
                required
                placeholder="Contoh: Barang ini milik saya yang tertinggal setelah kelas siang. Terdapat ciri khusus atau stiker di bagian belakang."
                class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
            >{{ old('additional_notes') }}</textarea>
        </section>

        {{-- Ringkasan Klaim Card --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-4">
            <h2 class="text-base font-bold text-slate-900">Ringkasan Klaim</h2>

            <div class="divide-y divide-slate-100 text-sm">
                <div class="py-2 flex items-center justify-between gap-4">
                    <span class="text-slate-400">Barang</span>
                    <span class="font-semibold text-slate-900 text-right">{{ $barang->item_name }}</span>
                </div>
                <div class="py-2 flex items-center justify-between gap-4">
                    <span class="text-slate-400">ID Laporan</span>
                    <span class="font-semibold text-slate-900 text-right">{{ $laporan->report_code }}</span>
                </div>
                <div class="py-2 flex items-center justify-between gap-4">
                    <span class="text-slate-400">Pemohon</span>
                    <span class="font-semibold text-slate-900 text-right">{{ auth()->user()?->name }}</span>
                </div>
                <div class="py-2 flex items-center justify-between gap-4">
                    <span class="text-slate-400">Tanggal Klaim</span>
                    <span class="font-semibold text-slate-900 text-right">{{ $claimDate->locale('id')->translatedFormat('d F Y') }}</span>
                </div>
                <div class="py-2 flex items-center justify-between gap-4">
                    <span class="text-slate-400">Status Pengajuan</span>
                    <span class="font-semibold text-[#5c8127] text-right">Menunggu verifikasi</span>
                </div>
            </div>

            <div class="rounded-xl bg-[#edf8c6] px-4 py-3 text-xs font-medium text-[#3f5c16]">
                Admin akan meninjau bukti dan keterangan Anda, lalu memberikan keputusan beserta catatan verifikasi.
            </div>
        </section>

        {{-- Submit Button --}}
        <div>
            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] active:bg-[#415c1a] px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition cursor-pointer"
            >
                <span>Kirim Klaim</span>
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const proofInput = document.getElementById('ownership_proof_files');
            const proofPreviews = document.getElementById('proof-previews');
            const proofPlaceholder = document.getElementById('proof-placeholder');
            const proofFilename = document.getElementById('proof-filename');

            proofInput?.addEventListener('change', (e) => {
                const files = Array.from(e.target.files || []);
                if (!files.length) return;

                proofFilename.textContent = files.length === 1 ? files[0].name : `${files.length} file dipilih`;
                proofFilename.classList.remove('hidden');

                proofPreviews.innerHTML = '';
                const imageFiles = files.filter((f) => f.type.startsWith('image/'));

                if (imageFiles.length > 0) {
                    proofPreviews.classList.remove('hidden');
                    proofPreviews.classList.add('flex');
                    proofPlaceholder.classList.add('hidden');

                    imageFiles.forEach((file) => {
                        const reader = new FileReader();
                        reader.onload = (ev) => {
                            const img = document.createElement('img');
                            img.src = ev.target.result;
                            img.alt = file.name;
                            img.className = 'mx-auto max-h-56 w-auto max-w-full rounded-lg object-contain border border-slate-200 bg-white';
                            proofPreviews.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    });
                } else {
                    proofPreviews.classList.add('hidden');
                    proofPreviews.classList.remove('flex');
                    proofPlaceholder.classList.remove('hidden');
                }
            });
        });
    </script>
@endsection
