<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UPNVJ Lost & Found')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f6f8f3] text-slate-800 antialiased">

@php
    $user = auth()->user();
    $displayName = $user?->name ?? 'Alya Ramadhani';
    $initials = collect(explode(' ', trim($displayName)))
        ->filter()
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');

    $isLostActive = request()->routeIs('student.items.lost')
        || (request()->routeIs('student.items.show') && request()->route('type') === 'hilang');
    $isFoundActive = request()->routeIs('student.items.found')
        || (request()->routeIs('student.items.show') && request()->route('type') === 'ditemukan');
@endphp

<div class="min-h-screen flex">
    {{-- Mobile Sidebar Backdrop --}}
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/40 z-30 hidden lg:hidden" aria-hidden="true"></div>

    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 h-screen bg-[#5c8127] text-white flex flex-col justify-between overflow-y-auto transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out">
        <div>
            {{-- Brand --}}
            <div class="px-5 py-6 flex items-center gap-3 border-b border-white/15">
                <img src="{{ asset('images/logo-upnvj.png') }}" alt="Logo UPNVJ" class="w-10 h-10 object-contain shrink-0">
                <div class="min-w-0">
                    <p class="text-sm font-bold leading-tight truncate">UPNVJ Lost &amp; Found</p>
                    <p class="text-[10px] tracking-wider text-white/80 uppercase truncate">Kampus Aman, Barang Kembali</p>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="px-3 py-5 space-y-1 text-sm font-medium" aria-label="Menu Mahasiswa">
                <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('student.dashboard') ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                    </svg>
                    <span>Beranda</span>
                </a>

                <a href="{{ route('student.items.lost') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ $isLostActive ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                    </svg>
                    <span>Barang Hilang</span>
                </a>

                <a href="{{ route('student.items.found') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ $isFoundActive ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                    </svg>
                    <span>Barang Ditemukan</span>
                </a>

                <a href="{{ route('student.reports.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('student.reports.create') ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Lapor Barang</span>
                </a>

                <a href="{{ route('student.reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('student.reports.index') ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Laporan Saya</span>
                </a>

                <a href="{{ route('student.claims.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('student.claims.*') ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Klaim Saya</span>
                </a>

                <a href="{{ route('student.returns.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('student.returns.index') ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                    </svg>
                    <span>Pengembalian Saya</span>
                </a>

                <a href="{{ route('student.profile.show') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('student.profile.*') ? 'bg-white/20 text-white font-semibold shadow-xs' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Profil</span>
                </a>
            </nav>
        </div>

        {{-- Logout --}}
        <div class="px-3 py-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-white/85 hover:bg-white/10 hover:text-white hover:shadow-xs transition cursor-pointer">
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
        <header class="sticky top-0 z-20 min-h-16 bg-white border-b border-slate-200/80 py-3">
            <div class="w-full px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 flex-1 min-w-0">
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

                    @yield('topbar-left')
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="w-9 h-9 rounded-full bg-[#e8f2d6] text-[#4d6f1f] font-bold text-xs flex items-center justify-center">
                        {{ $initials ?: 'MH' }}
                    </div>
                    <div class="hidden sm:block text-left leading-tight">
                        <p class="text-sm font-semibold text-slate-900">{{ $displayName }}</p>
                        <p class="text-xs text-slate-500">Mahasiswa • FIK</p>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="flex-1 px-4 sm:px-6 py-6 space-y-6 w-full">
            @yield('content')
        </main>
    </div>
</div>

@include('components.image-lightbox')
@include('components.confirm-modal')
@include('components.toast-notification')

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
