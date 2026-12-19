@extends('layouts.student')

@section('title', 'Laporan Saya | UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Laporan Saya</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">Pantau progres semua laporan barang hilang dan ditemukan yang pernah Anda buat.</p>
    </div>
@endsection

@section('content')
    @if (session('status_message'))
        <div class="rounded-xl border border-[#c7e09b] bg-[#edf8c6] px-4 py-3 text-sm font-medium text-[#3f5c16]" role="status">
            {{ session('status_message') }}
        </div>
    @endif

    {{-- 3 Stat Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 flex items-center gap-4 shadow-2xs">
            <div class="w-11 h-11 rounded-xl bg-[#edf6dc] text-[#5c8127] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900 leading-tight">{{ $stats['total'] }}</p>
                <p class="text-xs font-medium text-slate-500 mt-0.5">Semua Laporan</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 flex items-center gap-4 shadow-2xs">
            <div class="w-11 h-11 rounded-xl bg-[#edf6dc] text-[#5c8127] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900 leading-tight">{{ $stats['in_progress'] }}</p>
                <p class="text-xs font-medium text-slate-500 mt-0.5">Masih Diproses</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 flex items-center gap-4 shadow-2xs">
            <div class="w-11 h-11 rounded-xl bg-[#edf6dc] text-[#5c8127] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900 leading-tight">{{ $stats['completed'] }}</p>
                <p class="text-xs font-medium text-slate-500 mt-0.5">Selesai</p>
            </div>
        </div>
    </section>

    {{-- Report List Card --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-5">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Daftar laporan saya</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Semua laporan yang pernah Anda buat</p>
        </div>

        {{-- Search & Filters --}}
        <form method="GET" action="{{ route('student.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
            <div class="relative sm:col-span-2 lg:col-span-6">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                </svg>
                <input
                    type="search"
                    name="q"
                    value="{{ $filters['q'] }}"
                    placeholder="Cari Barang"
                    class="w-full rounded-xl bg-slate-50 border border-slate-200 pl-10 pr-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                >
            </div>

            <div class="lg:col-span-2">
                <select
                    name="type"
                    onchange="this.form.submit()"
                    aria-label="Filter Jenis Laporan"
                    class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:bg-white focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                >
                    <option value="">Semua Jenis</option>
                    <option value="hilang" @selected($filters['type'] === 'hilang')>Barang Hilang</option>
                    <option value="ditemukan" @selected($filters['type'] === 'ditemukan')>Barang Ditemukan</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <select
                    name="category"
                    onchange="this.form.submit()"
                    aria-label="Filter Kategori"
                    class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:bg-white focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                >
                    <option value="">Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected($filters['category'] === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <select
                    name="status"
                    onchange="this.form.submit()"
                    aria-label="Filter Status"
                    class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:bg-white focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                >
                    <option value="">Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        {{-- Table --}}
        @if ($reports->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-200 p-8 text-center space-y-2">
                <p class="text-sm font-semibold text-slate-800">Tidak ada laporan yang cocok</p>
                <p class="text-xs text-slate-500">Coba ubah kata kunci pencarian atau reset filter yang dipilih.</p>
                <div class="pt-1">
                    <a href="{{ route('student.reports.index') }}" class="inline-flex items-center px-3.5 py-2 rounded-lg bg-[#edf6dc] text-[#4d6f1f] text-xs font-semibold hover:bg-[#e2f0c8] transition">
                        Reset Filter
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200/80">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#edf8c6] text-[#3f5c16] text-xs font-semibold">
                            <th class="py-3 px-3">ID Laporan</th>
                            <th class="py-3 px-3">Barang</th>
                            <th class="py-3 px-3">Jenis</th>
                            <th class="py-3 px-3">Lokasi</th>
                            <th class="py-3 px-3">Tanggal</th>
                            <th class="py-3 px-3 text-center">Status</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                        @foreach ($reports as $report)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-3 font-medium text-slate-700 whitespace-nowrap">{{ $report['report_code'] }}</td>
                                <td class="py-3 px-3 min-w-[160px]">
                                    <div class="flex items-center gap-2.5">
                                        <img
                                            src="{{ $report['image'] }}"
                                            alt="{{ $report['name'] }}"
                                            class="w-9 h-9 rounded-lg object-cover bg-slate-100 shrink-0"
                                        >
                                        <span class="font-medium text-slate-900 leading-snug">{{ $report['name'] }}</span>
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-slate-600 whitespace-nowrap">{{ $report['type_label'] }}</td>
                                <td class="py-3 px-3 text-slate-600">{{ $report['location'] }}</td>
                                <td class="py-3 px-3 text-slate-600 whitespace-nowrap">{{ $report['date'] }}</td>
                                <td class="py-3 px-3 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[11px] font-semibold leading-tight {{ $report['status_bg'] }}">
                                        {{ $report['status'] }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if ($report['type'] === 'hilang')
                                            <a
                                                href="{{ route('student.reports.returns', $report['laporan_id']) }}"
                                                class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#edf6dc] text-[#4d6f1f] hover:bg-[#e2f0c8] text-xs font-semibold transition"
                                            >
                                                Pengajuan Masuk ({{ $report['pengembalians_count'] }})
                                            </a>
                                        @endif
                                        <a
                                            href="{{ route('student.items.show', ['type' => $report['type'], 'id' => $report['id']]) }}"
                                            class="text-xs font-semibold text-[#5c8127] hover:text-[#44611b] hover:underline"
                                        >
                                            Lihat detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
