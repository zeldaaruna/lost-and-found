<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — UPNVJ Lost &amp; Found</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f6f8f3] text-slate-800 antialiased">

@php
    $user = auth()->user();
    $displayName = $user?->name ?? 'Admin';
    $initials = collect(explode(' ', trim($displayName)))
        ->filter()
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<div class="min-h-screen flex">
    {{-- Mobile Sidebar Backdrop --}}
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/40 z-30 hidden lg:hidden" aria-hidden="true"></div>

    {{-- Sidebar Admin --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 h-screen bg-[#5c8127] text-white flex flex-col justify-between overflow-y-auto transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out">
        <div>
            {{-- Brand --}}
            <div class="px-5 py-6 flex items-center gap-3 border-b border-white/15">
                <div class="w-10 h-10 rounded-full bg-white p-1 flex items-center justify-center shrink-0 shadow-xs">
                    <img src="{{ asset('images/logo-upnvj.png') }}" alt="Logo UPNVJ" class="w-full h-full object-contain">
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-bold leading-tight truncate">UPNVJ Lost &amp; Found</p>
                    <p class="text-[10px] tracking-wider text-white/80 uppercase truncate">Kampus Aman, Barang Kembali</p>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="px-3 py-5 space-y-1 text-sm font-medium" aria-label="Menu Admin">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-white/20 text-white font-semibold shadow-xs">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                    </svg>
                    <span>Beranda</span>
                </a>

                <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-white/85 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Kelola Laporan</span>
                </a>

                <a href="{{ route('admin.claims.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-white/85 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Kelola Klaim</span>
                </a>

                <a href="{{ route('admin.profile.show') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-white/85 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Profil</span>
                </a>
            </nav>
        </div>

        {{-- Logout --}}
        <div class="px-3 py-5 border-t border-white/15">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-white/85 hover:bg-white/10 hover:text-white transition cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 min-w-0 flex flex-col lg:pl-64">
        {{-- Topbar --}}
        <header class="sticky top-0 z-20 h-16 bg-white border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 flex-1 max-w-xl">
                <button
                    type="button"
                    id="open-sidebar"
                    class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 cursor-pointer shrink-0"
                    aria-label="Buka menu"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <form method="GET" action="{{ route('admin.dashboard') }}" class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                    </svg>
                    <input
                        type="search"
                        name="q"
                        value="{{ $filters['q'] }}"
                        placeholder="Cari Barang"
                        class="w-full rounded-xl bg-slate-100 border border-transparent pl-10 pr-4 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                    >
                </form>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <div class="w-9 h-9 rounded-full bg-[#e8f2d6] text-[#4d6f1f] font-bold text-xs flex items-center justify-center">
                    {{ $initials ?: 'AD' }}
                </div>
                <div class="hidden sm:block text-left leading-tight">
                    <p class="text-sm font-semibold text-slate-900">{{ $displayName }}</p>
                    <p class="text-xs text-slate-500">Admin</p>
                </div>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 max-w-6xl w-full mx-auto">
            {{-- Header --}}
            <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold text-[#5c8127]">Ringkasan Sistem</p>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Dashboard Admin</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Pantau laporan dan klaim Lost &amp; Found UPNVJ.</p>
                </div>

                <a
                    href="{{ route('admin.reports.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] text-white text-sm font-semibold shadow-xs transition self-start sm:self-auto"
                >
                    <span>Kelola Laporan</span>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </section>

            {{-- 4 Stat Cards --}}
            <section class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 flex items-center gap-4 shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-[#edf6dc] text-[#5c8127] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Total Laporan</p>
                        <p class="text-2xl font-bold text-slate-900 leading-tight">{{ $stats['total'] }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">1 diperbarui hari ini</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 flex items-center gap-4 shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-[#edf6dc] text-[#5c8127] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Barang Hilang</p>
                        <p class="text-2xl font-bold text-slate-900 leading-tight">{{ $stats['lost'] }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">Belum kembali</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 flex items-center gap-4 shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-[#edf6dc] text-[#5c8127] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Barang Ditemukan</p>
                        <p class="text-2xl font-bold text-slate-900 leading-tight">{{ $stats['found'] }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">Telah ditemukan</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 flex items-center gap-4 shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-[#edf6dc] text-[#5c8127] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Perlu Verifikasi</p>
                        <p class="text-2xl font-bold text-slate-900 leading-tight">{{ $stats['pending_verification'] }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">Klaim perlu verifikasi</p>
                    </div>
                </div>
            </section>

            {{-- Report List --}}
            <section id="daftar-laporan" class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-5">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Daftar laporan terbaru</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Semua laporan barang hilang dan ditemukan dari mahasiswa</p>
                </div>

                {{-- Search & Filters --}}
                <form method="GET" action="{{ route('admin.dashboard') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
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
                @if ($reports->isEmpty())
                    <div class="rounded-xl border border-dashed border-slate-200 p-8 text-center space-y-2">
                        <p class="text-sm font-semibold text-slate-800">Tidak ada laporan yang cocok</p>
                        <p class="text-xs text-slate-500">Coba ubah kata kunci pencarian atau reset filter.</p>
                        <div class="pt-1">
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-3.5 py-2 rounded-lg bg-[#edf6dc] text-[#4d6f1f] text-xs font-semibold hover:bg-[#e2f0c8] transition">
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
                                            <a href="#" class="text-xs font-semibold text-[#5c8127] hover:text-[#44611b] hover:underline">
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
        </main>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const openBtn = document.getElementById('open-sidebar');

        const toggleSidebar = (open) => {
            sidebar.classList.toggle('-translate-x-full', !open);
            backdrop.classList.toggle('hidden', !open);
        };

        openBtn?.addEventListener('click', () => toggleSidebar(true));
        backdrop?.addEventListener('click', () => toggleSidebar(false));
    });
</script>
</body>
</html>
