@extends('layouts.admin')

@section('title', 'Kelola Pengembalian | Admin UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Kelola Pengembalian</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">Admin meninjau bukti barang temuan dan memverifikasi pengajuan pengembalian.</p>
    </div>
@endsection

@section('content')
    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-5">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Daftar Pengajuan Pengembalian</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Data pengajuan pengembalian barang hilang dari mahasiswa</p>
        </div>

        {{-- Search & Status Filter --}}
        <form method="GET" action="{{ route('admin.returns.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="relative sm:col-span-9">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                </svg>
                <input
                    type="search"
                    name="q"
                    value="{{ $filters['q'] }}"
                    placeholder="Cari Barang, ID Pengajuan, atau Nama Penemu"
                    class="w-full rounded-xl bg-slate-50 border border-slate-200 pl-10 pr-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                >
            </div>

            <div class="sm:col-span-3">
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
                <p class="text-sm font-semibold text-slate-800">Belum ada pengajuan pengembalian</p>
                <p class="text-xs text-slate-500">Pengajuan pengembalian barang dari mahasiswa akan muncul di sini.</p>
                @if ($filters['q'] !== '' || $filters['status'] !== '')
                    <div class="pt-1">
                        <a href="{{ route('admin.returns.index') }}" class="inline-flex items-center px-3.5 py-2 rounded-lg bg-[#edf6dc] text-[#4d6f1f] text-xs font-semibold hover:bg-[#e2f0c8] transition">
                            Reset Filter
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200/80">
                <table class="w-full text-left border-collapse min-w-[740px]">
                    <thead>
                        <tr class="bg-[#edf8c6] text-[#3f5c16] text-xs font-semibold">
                            <th class="py-3 px-4">ID Pengajuan</th>
                            <th class="py-3 px-4">Barang</th>
                            <th class="py-3 px-4">Penemu</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach ($returns as $row)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 font-medium text-slate-700 whitespace-nowrap">{{ $row['return_code'] }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <img
                                            src="{{ $row['item_image'] }}"
                                            alt="{{ $row['item_name'] }}"
                                            class="w-9 h-9 rounded-lg object-cover bg-slate-100 shrink-0"
                                        >
                                        <div>
                                            <p class="font-medium text-slate-900">{{ $row['item_name'] }}</p>
                                            <p class="text-[11px] text-slate-400">{{ $row['report_code'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $row['finder_name'] }}</td>
                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $row['return_date'] }}</td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $row['status_bg'] }}">
                                        {{ $row['status'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a
                                        href="{{ route('admin.returns.show', $row['id']) }}"
                                        class="text-xs font-semibold text-[#5c8127] hover:text-[#44611b] hover:underline"
                                    >
                                        Verifikasi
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
