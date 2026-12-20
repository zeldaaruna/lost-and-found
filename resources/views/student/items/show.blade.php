@extends('layouts.student')

@php
    $isLost = $type === 'hilang';
    $pageTitle = $isLost ? 'Detail Barang Hilang' : 'Detail Barang Ditemukan';
    $pageSubtitle = $isLost
        ? 'Lihat informasi lengkap barang hilang'
        : 'Lihat informasi lengkap barang yang ditemukan';
    $backRoute = $isLost ? route('student.items.lost') : route('student.items.found');
    $backLabel = $isLost ? 'Kembali ke Galeri Barang Hilang' : 'Kembali ke Galeri Barang Ditemukan';
    $locationLabel = $isLost ? 'Lokasi hilang' : 'Lokasi ditemukan';
    $dateLabel = $isLost ? 'Tanggal & waktu hilang' : 'Tanggal & waktu ditemukan';
    $ctaLabel = $isLost ? 'Ajukan Pengembalian Barang' : 'Ajukan Klaim Barang';
@endphp

@section('title', $item['name'] . ' | ' . $pageTitle)

@section('topbar-left')
    <div class="min-w-0">
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">{{ $pageTitle }}</h1>
        <p class="text-xs sm:text-sm text-slate-500 truncate">{{ $pageSubtitle }}</p>
    </div>
@endsection

@section('content')
    {{-- Back Navigation --}}
    <div>
        <a href="{{ $backRoute }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-[#5c8127] transition">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>{{ $backLabel }}</span>
        </a>
    </div>

    {{-- Detail Card Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        {{-- Left: Item Photo --}}
        <div class="lg:col-span-6 h-full bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-2xs flex flex-col">
            <a
                href="{{ $item['image'] }}"
                data-lightbox-src="{{ $item['image'] }}"
                data-lightbox-alt="{{ $item['name'] }}"
                class="relative block flex-1 min-h-64 w-full rounded-xl overflow-hidden bg-slate-100 cursor-zoom-in"
            >
                <img
                    src="{{ $item['image'] }}"
                    alt="{{ $item['name'] }}"
                    class="w-full h-64 lg:h-full lg:absolute lg:inset-0 object-cover"
                >
            </a>
        </div>

        {{-- Right: Item Details --}}
        <div class="lg:col-span-6 h-full bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs flex flex-col justify-between space-y-5">
            <div class="space-y-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $item['status_bg'] }}">
                    {{ $item['status'] }}
                </span>

                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">{{ $item['name'] }}</h2>

                <p class="text-xs sm:text-sm text-slate-500 flex flex-wrap items-center gap-x-2 gap-y-1">
                    <span>• {{ $item['category'] }}</span>
                    <span>• {{ $item['color'] }}</span>
                </p>
            </div>

            {{-- Location & Date Box --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 rounded-xl bg-slate-50 border border-slate-200/70 p-4">
                <div class="space-y-1">
                    <p class="text-xs font-medium text-slate-500">{{ $locationLabel }}</p>
                    <p class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-[#5c8127] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ $item['detail_location'] ?? $item['location'] }}</span>
                    </p>
                </div>

                <div class="space-y-1">
                    <p class="text-xs font-medium text-slate-500">{{ $dateLabel }}</p>
                    <p class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-[#5c8127] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>{{ $item['datetime'] ?? $item['date'] }}</span>
                    </p>
                </div>
            </div>

            {{-- Description --}}
            <div class="space-y-2">
                <h3 class="text-sm font-bold text-slate-900">Deskripsi</h3>
                <p class="text-sm leading-relaxed text-slate-600">
                    {{ $item['description'] }}
                </p>
            </div>

            {{-- Action Button --}}
            <div class="pt-2">
                @if ($item['item_status'] === 'Selesai')
                    <div class="space-y-2">
                        <button
                            type="button"
                            disabled
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-slate-200 px-5 py-3 text-sm font-semibold text-slate-500 cursor-not-allowed"
                        >
                            <span>{{ $ctaLabel }}</span>
                        </button>
                        <p class="text-xs text-slate-500 text-center">
                            {{ $isLost
                                ? 'Barang sudah selesai diproses. Pengajuan pengembalian tidak tersedia.'
                                : 'Barang sudah selesai diproses. Pengajuan klaim tidak tersedia.' }}
                        </p>
                    </div>
                @elseif (! $isLost && $item['item_status'] === 'Menunggu Pengambilan')
                    <div class="space-y-2">
                        <button
                            type="button"
                            disabled
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-slate-200 px-5 py-3 text-sm font-semibold text-slate-500 cursor-not-allowed"
                        >
                            <span>Menunggu Pengambilan</span>
                        </button>
                        <p class="text-xs text-slate-500 text-center">
                            Barang sedang menunggu pengambilan oleh pemilik. Pengajuan klaim tidak tersedia.
                        </p>
                    </div>
                @elseif (! $isLost && ($claimState ?? 'available') === 'approved')
                    <button
                        type="button"
                        disabled
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-slate-200 px-5 py-3 text-sm font-semibold text-slate-500 cursor-not-allowed"
                    >
                        <span>Barang Sudah Diklaim</span>
                    </button>
                @elseif (! $isLost && ($claimState ?? 'available') === 'pending')
                    <button
                        type="button"
                        disabled
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-slate-200 px-5 py-3 text-sm font-semibold text-slate-500 cursor-not-allowed"
                    >
                        <span>Sedang Dalam Proses Klaim</span>
                    </button>
                @elseif ($isReporter ?? false)
                    <div class="space-y-2">
                        <button
                            type="button"
                            disabled
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-slate-200 px-5 py-3 text-sm font-semibold text-slate-500 cursor-not-allowed"
                        >
                            <span>{{ $ctaLabel }}</span>
                        </button>
                        <p class="text-xs text-slate-500 text-center">
                            {{ $isLost
                                ? 'Kamu merupakan pemilik laporan ini, sehingga tidak dapat mengajukan pengembalian barang sendiri.'
                                : 'Kamu merupakan pemilik laporan ini, sehingga tidak dapat mengajukan klaim atas laporan sendiri.' }}
                        </p>
                    </div>
                @elseif ($isLost)
                    <a
                        href="{{ route('student.returns.create', $item['id']) }}"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] active:bg-[#415c1a] px-5 py-3 text-sm font-semibold text-white shadow-sm transition"
                    >
                        <span>{{ $ctaLabel }}</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                @else
                    <a
                        href="{{ route('student.claims.create', $item['id']) }}"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] active:bg-[#415c1a] px-5 py-3 text-sm font-semibold text-white shadow-sm transition"
                    >
                        <span>{{ $ctaLabel }}</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection
