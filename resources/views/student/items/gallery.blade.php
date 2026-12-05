@extends('layouts.student')

@php
    $isLost = $type === 'hilang';
    $pageTitle = $isLost ? 'Barang Hilang' : 'Barang Ditemukan';
    $formAction = $isLost ? route('student.items.lost') : route('student.items.found');
@endphp

@section('title', $pageTitle . ' — UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Galeri Lost &amp; Found</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">Telusuri laporan terbaru dan bantu barang kembali ke pemiliknya.</p>
    </div>
@endsection

@section('content')
    {{-- Search & Filter Bar --}}
    <form method="GET" action="{{ $formAction }}" class="bg-white rounded-2xl border border-slate-200/80 p-3 sm:p-4 shadow-2xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
            {{-- Search --}}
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

            {{-- Filter Kategori --}}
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

            {{-- Filter Lokasi --}}
            <div class="lg:col-span-2">
                <select
                    name="location"
                    onchange="this.form.submit()"
                    aria-label="Filter Lokasi"
                    class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:bg-white focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                >
                    <option value="">Lokasi</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location }}" @selected($filters['location'] === $location)>{{ $location }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Waktu --}}
            <div class="lg:col-span-2">
                <select
                    name="time"
                    onchange="this.form.submit()"
                    aria-label="Filter Waktu"
                    class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:bg-white focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                >
                    <option value="">Waktu</option>
                    <option value="hari_ini" @selected($filters['time'] === 'hari_ini')>Hari Ini</option>
                    <option value="minggu_ini" @selected($filters['time'] === 'minggu_ini')>7 Hari Terakhir</option>
                    <option value="bulan_ini" @selected($filters['time'] === 'bulan_ini')>30 Hari Terakhir</option>
                </select>
            </div>
        </div>
    </form>

    {{-- Gallery Grid --}}
    @if ($items->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200/80 p-10 text-center space-y-2 shadow-2xs">
            <p class="text-base font-semibold text-slate-900">Data tidak ditemukan</p>
            <p class="text-sm text-slate-500">Coba ubah kata kunci pencarian atau filter yang dipilih.</p>
            <div class="pt-2">
                <a href="{{ $formAction }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-[#edf6dc] text-[#4d6f1f] text-xs font-semibold hover:bg-[#e2f0c8] transition">
                    Reset Filter
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($items as $item)
                <a
                    href="{{ route('student.items.show', ['type' => $item['type'], 'id' => $item['id']]) }}"
                    class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs hover:shadow-md hover:border-[#63882b]/40 transition block"
                >
                    <div class="relative h-48 bg-slate-100 overflow-hidden">
                        <img
                            src="{{ $item['image'] }}"
                            alt="{{ $item['name'] }}"
                            class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-200"
                        >
                        <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $item['status_bg'] }}">
                            {{ $item['status'] }}
                        </span>
                    </div>

                    <div class="p-4 space-y-2">
                        <p class="text-xs font-semibold text-[#5c8127]">{{ $item['category'] }}</p>
                        <h2 class="text-base font-bold text-slate-900 group-hover:text-[#5c8127] transition">{{ $item['name'] }}</h2>
                        <div class="pt-1 space-y-1 text-xs text-slate-500">
                            <p class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ $item['location'] }}</span>
                            </p>
                            <p class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>{{ $item['date'] }}</span>
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection
