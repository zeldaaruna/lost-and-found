<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Mahasiswa | UPNVJ Lost &amp; Found</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f6f8f3] text-slate-800 antialiased">

@php
    $user = auth()->user();
    $displayName = $user?->name ?? 'Alya Ramadhani';
    $firstName = explode(' ', trim($displayName))[0] ?: 'Mahasiswa';
    $initials = collect(explode(' ', trim($displayName)))
        ->filter()
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');

    $activeReportsCount = $user ? $user->laporans()->where('report_status', '!=', 'Selesai')->count() : 0;
    $claimsCount = $user ? $user->klaims()->count() : 0;
    $pendingClaimsCount = $user ? $user->klaims()->where('claim_status', 'Menunggu verifikasi')->count() : 0;
    $returnedItemsCount = $user
        ? \App\Models\Pengembalian::where('return_status', 'Disetujui')
            ->whereHas('laporan', fn ($q) => $q->where('user_id', $user->id))
            ->count()
        : 0;
    $completedReportsCount = $user ? $user->laporans()->where('report_status', 'Selesai')->count() : 0;

    $recentItems = \App\Models\Barang::where('item_status', '!=', 'Selesai')
        ->latest('item_date')
        ->get()
        ->map(function (\App\Models\Barang $barang): array {
            $isLost = $barang->item_type === 'hilang';

            return [
                'id' => $barang->id,
                'type' => $barang->item_type,
                'status' => $isLost ? 'Hilang' : 'Ditemukan',
                'status_bg' => $isLost ? 'bg-red-100 text-red-700' : 'bg-lime-100 text-[#4d6f1f]',
                'category' => $barang->category,
                'name' => $barang->item_name,
                'location' => $barang->location,
                'date' => $barang->item_date->format('d M Y'),
                'image' => $barang->photo ?? 'https://via.placeholder.com/600x400?text=No+Image',
            ];
        });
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
                <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-white/20 text-white font-semibold shadow-xs">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                    </svg>
                    <span>Beranda</span>
                </a>

                <a href="{{ route('student.items.lost') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-white/85 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                    </svg>
                    <span>Barang Hilang</span>
                </a>

                <a href="{{ route('student.items.found') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-white/85 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                    </svg>
                    <span>Barang Ditemukan</span>
                </a>

                <a href="{{ route('student.reports.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-white/85 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Lapor Barang</span>
                </a>

                <a href="{{ route('student.reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-white/85 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Laporan Saya</span>
                </a>

                <a href="{{ route('student.claims.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-white/85 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Klaim Saya</span>
                </a>

                <a href="{{ route('student.returns.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-white/85 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                    </svg>
                    <span>Pengembalian Saya</span>
                </a>

                <a href="{{ route('student.profile.show') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-white/85 hover:bg-white/10 hover:text-white transition">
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
        <header class="sticky top-0 z-20 h-16 bg-white border-b border-slate-200/80 px-4 sm:px-6 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 flex-1 min-w-0">
                <button
                    type="button"
                    id="open-sidebar"
                    class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 cursor-pointer"
                    aria-label="Buka menu"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                    </svg>
                    <input
                        type="search"
                        placeholder="Cari Barang"
                        class="w-full rounded-xl bg-slate-100 border border-transparent pl-10 pr-4 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                    >
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0 sm:border-l sm:border-slate-200 sm:pl-4">
                <div class="w-9 h-9 rounded-full bg-[#e8f2d6] text-[#4d6f1f] font-bold text-xs flex items-center justify-center">
                    {{ $initials ?: 'MH' }}
                </div>
                <div class="hidden sm:block text-left leading-tight">
                    <p class="text-sm font-semibold text-slate-900">{{ $displayName }}</p>
                    <p class="text-xs text-slate-500">Mahasiswa • FIK</p>
                </div>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="flex-1 px-4 sm:px-6 py-6 space-y-6 w-full">
            {{-- Hero Banner --}}
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#6f9433] to-[#567a21] text-white p-6 sm:p-8 shadow-sm">
                <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full border-[18px] border-white/10 pointer-events-none"></div>
                <div class="absolute right-16 -bottom-14 w-36 h-36 rounded-full border-[16px] border-white/10 pointer-events-none"></div>

                <div class="relative z-10 max-w-2xl space-y-3">
                    <p class="text-xs font-medium text-white/85">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight tracking-tight">
                        Halo, {{ $firstName }}. Ada yang bisa kami bantu temukan?
                    </h1>
                    <p class="text-sm text-white/90">
                        Laporkan atau telusuri barang di seluruh area kampus UPNVJ.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        <a href="{{ route('student.reports.create', ['type' => 'hilang']) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#e7f4c7] hover:bg-[#dcf0af] text-[#3f5c16] text-sm font-semibold transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                            </svg>
                            <span>Lapor Kehilangan</span>
                        </a>
                        <a href="{{ route('student.reports.create', ['type' => 'ditemukan']) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/20 hover:bg-white/30 text-white text-sm font-semibold backdrop-blur-xs transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Saya Menemukan Barang</span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- Stat Cards --}}
            <section class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 flex items-center gap-4 shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-[#edf6dc] text-[#5c8127] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Laporan Aktif</p>
                        <p class="text-2xl font-bold text-slate-900 leading-tight">{{ $activeReportsCount }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">Belum selesai</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 flex items-center gap-4 shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-[#edf6dc] text-[#5c8127] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Klaim Diajukan</p>
                        <p class="text-2xl font-bold text-slate-900 leading-tight">{{ $claimsCount }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $pendingClaimsCount }} Menunggu diverifikasi</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 flex items-center gap-4 shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-[#edf6dc] text-[#5c8127] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Barang Kembali</p>
                        <p class="text-2xl font-bold text-slate-900 leading-tight">{{ $returnedItemsCount }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">Pengembalian disetujui</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 flex items-center gap-4 shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-[#edf6dc] text-[#5c8127] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Laporan Selesai</p>
                        <p class="text-2xl font-bold text-slate-900 leading-tight">{{ $completedReportsCount }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">Telah diselesaikan</p>
                    </div>
                </div>
            </section>

            {{-- Recent Items --}}
            <section class="space-y-4">
                <div>
                    <p class="text-xs font-semibold text-[#5c8127]">Terbaru di kampus</p>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900">Laporan barang terkini</h2>
                </div>

                @if ($recentItems->isEmpty())
                    <div class="bg-white rounded-2xl border border-dashed border-slate-200 p-8 text-center space-y-1.5">
                        <p class="text-sm font-semibold text-slate-800">Belum ada laporan barang aktif</p>
                        <p class="text-xs text-slate-500">Laporan barang hilang atau ditemukan yang masih aktif akan muncul di sini.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($recentItems as $item)
                        <a
                            href="{{ route('student.items.show', ['type' => $item['type'], 'id' => $item['id']]) }}"
                            class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs hover:shadow-md hover:border-[#63882b]/40 transition block"
                        >
                            <div class="relative h-44 bg-slate-100 overflow-hidden">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-200">
                                <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $item['status_bg'] }}">
                                    {{ $item['status'] }}
                                </span>
                            </div>
                            <div class="p-4 space-y-2">
                                <p class="text-xs font-semibold text-[#5c8127]">{{ $item['category'] }}</p>
                                <h3 class="text-base font-bold text-slate-900 group-hover:text-[#5c8127] transition">{{ $item['name'] }}</h3>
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
