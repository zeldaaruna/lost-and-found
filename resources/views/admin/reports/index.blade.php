@extends('layouts.admin')

@section('title', 'Daftar Laporan | Admin UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Daftar Laporan</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">Telusuri laporan terbaru dan bantu barang kembali ke pemiliknya.</p>
    </div>
@endsection

@section('content')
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

    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-5">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Daftar laporan barang</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Data laporan masuk dari mahasiswa</p>
        </div>

        {{-- Search & Filters --}}
        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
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
                    <option value="">Jenis Laporan</option>
                    <option value="hilang" @selected($filters['type'] === 'hilang')>Hilang</option>
                    <option value="ditemukan" @selected($filters['type'] === 'ditemukan')>Ditemukan</option>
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
                    <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center px-3.5 py-2 rounded-lg bg-[#edf6dc] text-[#4d6f1f] text-xs font-semibold hover:bg-[#e2f0c8] transition">
                        Reset Filter
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200/80">
                <table class="w-full text-left border-collapse min-w-[720px]">
                    <thead>
                        <tr class="bg-[#edf8c6] text-[#3f5c16] text-xs font-semibold">
                            <th class="py-3 px-4">ID Laporan</th>
                            <th class="py-3 px-4">Barang</th>
                            <th class="py-3 px-4">Jenis</th>
                            <th class="py-3 px-4">Lokasi</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach ($reports as $report)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 font-medium text-slate-700 whitespace-nowrap">{{ $report['report_code'] }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <img
                                            src="{{ $report['image'] }}"
                                            alt="{{ $report['name'] }}"
                                            class="w-9 h-9 rounded-lg object-cover bg-slate-100 shrink-0"
                                        >
                                        <span class="font-medium text-slate-900">{{ $report['name'] }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $report['type_label'] }}</td>
                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $report['location'] }}</td>
                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $report['date'] }}</td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $report['status_bg'] }}">
                                        {{ $report['status'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-3">
                                        <a href="{{ route('admin.reports.show', $report['laporan_id']) }}" class="text-xs font-semibold text-[#5c8127] hover:text-[#44611b] hover:underline">
                                            Lihat detail
                                        </a>

                                        @if ($report['can_delete'])
                                            <form
                                                method="POST"
                                                action="{{ route('admin.reports.destroy', $report['laporan_id']) }}"
                                                class="m-0 inline"
                                                data-confirm-title="Hapus Laporan"
                                                data-confirm-message="Apakah Anda yakin ingin menghapus laporan {{ $report['report_code'] }}? Tindakan ini tidak dapat dibatalkan."
                                                data-confirm-button="Ya, Hapus"
                                                data-confirm-variant="danger"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="text-xs font-semibold text-red-600 hover:text-red-700 hover:underline cursor-pointer"
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <button
                                                type="button"
                                                disabled
                                                title="{{ $report['delete_reason'] }}"
                                                class="text-xs font-semibold text-slate-400 cursor-not-allowed opacity-60"
                                            >
                                                Hapus
                                            </button>
                                        @endif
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
