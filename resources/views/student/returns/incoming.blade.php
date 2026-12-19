@extends('layouts.student')

@section('title', 'Pengajuan Masuk | UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Pengajuan Masuk</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">Daftar mahasiswa yang mengajukan pengembalian untuk {{ $laporan->barang->item_name }} ({{ $laporan->report_code }}).</p>
    </div>
@endsection

@section('content')
    <div>
        <a href="{{ route('student.reports.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#5c8127] transition">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Laporan Saya</span>
        </a>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">{{ $laporan->barang->item_name }}</h2>
                <p class="text-xs text-slate-500">{{ $laporan->report_code }} • Status Laporan: <span class="font-semibold text-[#5c8127]">{{ $laporan->report_status }}</span></p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#edf8c6] text-[#4d6f1f] self-start sm:self-auto">
                {{ $pengembalians->count() }} Pengajuan
            </span>
        </div>

        @if ($pengembalians->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-200 p-8 text-center space-y-1.5">
                <p class="text-sm font-semibold text-slate-800">Belum ada pengajuan pengembalian</p>
                <p class="text-xs text-slate-500">Pengajuan dari mahasiswa yang menemukan barang Anda akan muncul di sini.</p>
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200/80">
                <table class="w-full text-left border-collapse min-w-[680px]">
                    <thead>
                        <tr class="bg-[#edf8c6] text-[#3f5c16] text-xs font-semibold">
                            <th class="py-3 px-4">ID Pengajuan</th>
                            <th class="py-3 px-4">Penemu</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach ($pengembalians as $row)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 font-medium text-slate-700 whitespace-nowrap">{{ $row->return_code }}</td>
                                <td class="py-3.5 px-4">
                                    <p class="font-medium text-slate-900">{{ $row->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $row->contact_information ?? $row->user->email }}</p>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $row->return_date->format('d M Y') }}</td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $row->return_status === 'Ditolak' ? 'bg-red-100 text-red-700' : 'bg-[#edf8c6] text-[#4d6f1f]' }}">
                                        {{ $row->return_status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a
                                        href="{{ route('student.returns.show', $row->id) }}"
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
