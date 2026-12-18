@extends('layouts.student')

@section('title', 'Pengembalian Saya — UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Pengembalian Saya</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">Pantau pengajuan pengembalian barang hilang yang pernah Anda kirim.</p>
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
                <p class="text-xs font-medium text-slate-500 mt-0.5">Semua Pengajuan</p>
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

    {{-- Return List Card --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-5">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Daftar pengembalian saya</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Semua pengajuan pengembalian yang pernah Anda kirim</p>
        </div>

        {{-- Search & Filters --}}
        <form method="GET" action="{{ route('student.returns.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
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

            <div class="lg:col-span-3">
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

            <div class="lg:col-span-3">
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
        @if ($returns->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-200 p-8 text-center space-y-2">
                <p class="text-sm font-semibold text-slate-800">Tidak ada pengajuan pengembalian</p>
                <p class="text-xs text-slate-500">Pengajuan pengembalian barang hilang yang Anda kirim akan muncul di sini.</p>
                @if ($filters['q'] !== '' || $filters['category'] !== '' || $filters['status'] !== '')
                    <div class="pt-1">
                        <a href="{{ route('student.returns.index') }}" class="inline-flex items-center px-3.5 py-2 rounded-lg bg-[#edf6dc] text-[#4d6f1f] text-xs font-semibold hover:bg-[#e2f0c8] transition">
                            Reset Filter
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200/80">
                <table class="w-full text-left border-collapse min-w-[760px]">
                    <thead>
                        <tr class="bg-[#edf8c6] text-[#3f5c16] text-xs font-semibold">
                            <th class="py-3 px-4">ID Pengajuan</th>
                            <th class="py-3 px-4">Barang</th>
                            <th class="py-3 px-4">Tanggal Pengajuan</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4">Catatan Pemilik</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach ($returns as $row)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 font-semibold text-slate-700 whitespace-nowrap">{{ $row['return_code'] }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <img
                                            src="{{ $row['image'] }}"
                                            alt="{{ $row['name'] }}"
                                            class="w-9 h-9 rounded-lg object-cover bg-slate-100 shrink-0"
                                        >
                                        <span class="font-medium text-slate-900">{{ $row['name'] }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $row['return_date'] }}</td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $row['status_bg'] }}">
                                        {{ $row['status'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-slate-500 max-w-xs truncate" title="{{ $row['verification_notes'] }}">
                                    {{ $row['verification_notes'] }}
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a
                                        href="{{ route('student.returns.show', $row['id']) }}"
                                        class="text-xs font-semibold text-[#5c8127] hover:text-[#44611b] hover:underline"
                                    >
                                        Lihat detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
