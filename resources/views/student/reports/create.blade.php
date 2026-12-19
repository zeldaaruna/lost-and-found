@extends('layouts.student')

@section('title', 'Lapor Barang | UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Lapor Barang</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">Berikan informasi selengkap mungkin agar barang lebih mudah ditemukan.</p>
    </div>
@endsection

@section('content')
    @php
        $activeType = old('report_type', $defaultType ?? 'hilang');
        $isLost = $activeType === 'hilang';
    @endphp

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
        action="{{ route('student.reports.store') }}"
        enctype="multipart/form-data"
        class="space-y-6"
        data-confirm-title="Kirim Laporan Barang"
        data-confirm-message="Pastikan data dan foto barang yang Anda masukkan sudah benar. Lanjutkan mengirim laporan?"
        data-confirm-button="Ya, Kirim Laporan"
    >
        @csrf
        <input type="hidden" name="report_type" id="report-type-input" value="{{ $activeType }}">

        {{-- Informasi Barang Card --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-5">
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Informasi barang</h2>

            {{-- Kategori Laporan Switcher --}}
            <div class="space-y-2">
                <label class="block text-xs font-semibold text-slate-700">
                    Kategori laporan <span class="text-red-500">*</span>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button
                        type="button"
                        data-report-type="hilang"
                        class="report-type-card flex items-center gap-3.5 p-4 rounded-xl border text-left transition cursor-pointer {{ $isLost ? 'bg-[#edf8c6] border-[#63882b] ring-1 ring-[#63882b]/30' : 'bg-white border-slate-200 hover:border-slate-300' }}"
                    >
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $isLost ? 'bg-[#5c8127] text-white' : 'bg-[#edf6dc] text-[#5c8127]' }}">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Barang Hilang</p>
                            <p class="text-xs text-slate-500">Saya kehilangan barang</p>
                        </div>
                    </button>

                    <button
                        type="button"
                        data-report-type="ditemukan"
                        class="report-type-card flex items-center gap-3.5 p-4 rounded-xl border text-left transition cursor-pointer {{ ! $isLost ? 'bg-[#edf8c6] border-[#63882b] ring-1 ring-[#63882b]/30' : 'bg-white border-slate-200 hover:border-slate-300' }}"
                    >
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ ! $isLost ? 'bg-[#5c8127] text-white' : 'bg-[#edf6dc] text-[#5c8127]' }}">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Barang Ditemukan</p>
                            <p class="text-xs text-slate-500">Saya menemukan barang</p>
                        </div>
                    </button>
                </div>
            </div>

            {{-- Form Fields --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="item_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nama Barang <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="item_name"
                        name="item_name"
                        type="text"
                        value="{{ old('item_name') }}"
                        required
                        placeholder="Contoh: Jam Tangan Analog"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                    >
                </div>

                <div>
                    <label for="category" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Jenis Barang <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="category"
                        name="category"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                    >
                        <option value="">Pilih Jenis Barang</option>
                        @foreach (['Elektronik', 'Aksesori', 'Dokumen', 'Tas & Dompet', 'Pakaian', 'Lainnya'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="color" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Warna Barang <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="color"
                        name="color"
                        type="text"
                        value="{{ old('color') }}"
                        required
                        placeholder="Contoh: Hitam / Silver"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                    >
                </div>

                <div>
                    <label for="location" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        <span id="label-location">{{ $isLost ? 'Lokasi Kehilangan' : 'Lokasi Ditemukan' }}</span> <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="location"
                        name="location"
                        type="text"
                        value="{{ old('location') }}"
                        required
                        placeholder="Contoh: Masjid Kampus Area Wudhu"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                    >
                </div>

                <div>
                    <label for="item_date" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        <span id="label-date">{{ $isLost ? 'Tanggal Kehilangan' : 'Tanggal Ditemukan' }}</span> <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="item_date"
                        name="item_date"
                        type="date"
                        value="{{ old('item_date', now()->format('Y-m-d')) }}"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                    >
                </div>

                <div>
                    <label for="item_time" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        <span id="label-time">{{ $isLost ? 'Waktu Kehilangan' : 'Waktu Ditemukan' }}</span> <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="item_time"
                        name="item_time"
                        type="time"
                        value="{{ old('item_time', now()->format('H:i')) }}"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                    >
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Deskripsi Detail Barang <span class="text-red-500">*</span>
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    required
                    placeholder="Jelaskan ciri-ciri khusus barang, kondisi terakhir, atau detail lokasi..."
                    class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                >{{ old('description') }}</textarea>
            </div>
        </section>

        {{-- Foto Barang Card --}}
        <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Foto barang <span class="text-red-500">*</span></h2>
                <p class="text-xs text-slate-500 mt-0.5">Unggah foto yang jelas, maks. 5 MB.</p>
            </div>

            <label
                for="photo"
                class="flex flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-slate-200 bg-slate-50/70 hover:bg-slate-50 hover:border-[#63882b]/50 p-6 sm:p-8 text-center cursor-pointer transition"
            >
                <img id="photo-preview" src="#" alt="Preview foto barang" class="hidden mx-auto max-h-56 w-auto max-w-full rounded-lg object-contain mb-2">
                <div id="photo-placeholder" class="flex flex-col items-center gap-1.5">
                    <div class="w-10 h-10 rounded-full bg-[#edf6dc] text-[#5c8127] flex items-center justify-center">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                    </div>
                    <p class="text-xs sm:text-sm font-semibold text-slate-700">Klik untuk unggah foto</p>
                    <p class="text-[11px] text-slate-400">JPG, PNG, Maks. 5 MB</p>
                </div>
                <p id="photo-filename" class="hidden text-xs font-medium text-[#5c8127]"></p>
                <input
                    id="photo"
                    name="photo"
                    type="file"
                    accept="image/jpeg,image/png"
                    required
                    class="sr-only"
                >
            </label>
        </section>

        {{-- Submit Button --}}
        <div>
            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] active:bg-[#415c1a] px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition cursor-pointer"
            >
                <span>Kirim Laporan</span>
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const typeInput = document.getElementById('report-type-input');
            const typeCards = document.querySelectorAll('.report-type-card');
            const labelLocation = document.getElementById('label-location');
            const labelDate = document.getElementById('label-date');
            const labelTime = document.getElementById('label-time');

            const photoInput = document.getElementById('photo');
            const photoPreview = document.getElementById('photo-preview');
            const photoPlaceholder = document.getElementById('photo-placeholder');
            const photoFilename = document.getElementById('photo-filename');

            typeCards.forEach((card) => {
                card.addEventListener('click', () => {
                    const selected = card.dataset.reportType;
                    typeInput.value = selected;
                    const isLost = selected === 'hilang';

                    labelLocation.textContent = isLost ? 'Lokasi Kehilangan' : 'Lokasi Ditemukan';
                    labelDate.textContent = isLost ? 'Tanggal Kehilangan' : 'Tanggal Ditemukan';
                    labelTime.textContent = isLost ? 'Waktu Kehilangan' : 'Waktu Ditemukan';

                    typeCards.forEach((btn) => {
                        const active = btn.dataset.reportType === selected;
                        btn.classList.toggle('bg-[#edf8c6]', active);
                        btn.classList.toggle('border-[#63882b]', active);
                        btn.classList.toggle('ring-1', active);
                        btn.classList.toggle('ring-[#63882b]/30', active);
                        btn.classList.toggle('bg-white', !active);
                        btn.classList.toggle('border-slate-200', !active);

                        const iconBox = btn.querySelector('div');
                        if (iconBox) {
                            iconBox.classList.toggle('bg-[#5c8127]', active);
                            iconBox.classList.toggle('text-white', active);
                            iconBox.classList.toggle('bg-[#edf6dc]', !active);
                            iconBox.classList.toggle('text-[#5c8127]', !active);
                        }
                    });
                });
            });

            photoInput?.addEventListener('change', (e) => {
                const file = e.target.files?.[0];
                if (!file) return;

                photoFilename.textContent = file.name;
                photoFilename.classList.remove('hidden');

                const reader = new FileReader();
                reader.onload = (ev) => {
                    photoPreview.src = ev.target.result;
                    photoPreview.classList.remove('hidden');
                    photoPlaceholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            });
        });
    </script>
@endsection
