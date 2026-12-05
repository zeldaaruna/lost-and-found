<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — UPNVJ Lost &amp; Found</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f6f0] text-slate-800 antialiased flex items-center justify-center p-4 sm:p-6 lg:p-8">

    <main class="w-full max-w-[1040px] bg-white rounded-2xl shadow-[0_20px_50px_rgba(30,41,15,0.10)] overflow-hidden grid grid-cols-1 lg:grid-cols-2">

        {{-- Left Panel: Brand & Hero --}}
        <section class="relative bg-gradient-to-br from-[#7ea140] via-[#63882b] to-[#43641a] text-white p-7 sm:p-10 lg:p-12 flex flex-col justify-between gap-8">
            {{-- Brand Header --}}
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-full bg-white/95 p-1 flex items-center justify-center shadow-sm shrink-0">
                    <img src="{{ asset('images/logo-upnvj.png') }}" alt="Logo UPNVJ" class="w-full h-full object-contain">
                </div>
                <div>
                    <h1 class="text-lg sm:text-xl font-bold leading-tight tracking-tight">UPNVJ Lost &amp; Found</h1>
                    <p class="text-[11px] sm:text-xs font-medium tracking-wider text-white/85 uppercase">Kampus Aman, Barang Kembali</p>
                </div>
            </div>

            {{-- Hero Copy --}}
            <div class="space-y-4 my-auto py-2">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-xs text-xs font-medium text-white/95">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#d9f99d]"></span>
                    Portal resmi UPN Veteran Jakarta
                </span>

                <h2 class="text-3xl sm:text-4xl font-extrabold leading-[1.15] tracking-tight">
                    Temukan Kembali yang berarti
                </h2>

                <p class="text-sm sm:text-[15px] leading-relaxed text-white/90 max-w-md">
                    Satu ruang terpercaya bagi civitas akademika untuk melaporkan, menemukan, dan mengembalikan barang.
                </p>
            </div>

            {{-- Bottom Highlights --}}
            <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-x-4 gap-y-2 text-xs font-medium text-white/85">
                <span>Terintegrasi</span>
                <span aria-hidden="true">•</span>
                <span>Aman</span>
                <span aria-hidden="true">•</span>
                <span>Terverifikasi</span>
            </div>
        </section>

        {{-- Right Panel: Login Form --}}
        <section class="p-7 sm:p-10 lg:p-12 flex flex-col justify-center bg-white">
            <div class="w-full max-w-md mx-auto">
                <p class="text-xs font-bold tracking-wider text-[#63882b] uppercase mb-1.5">Selamat Datang</p>
                <h2 class="text-2xl sm:text-[26px] font-bold text-slate-900 tracking-tight">Masuk ke akun Anda</h2>
                <p class="text-sm text-slate-500 mt-1 mb-6">Gunakan akun UPNVJ untuk melanjutkan.</p>

                {{-- Role Switcher --}}
                @php
                    $selectedRole = old('role', 'mahasiswa');
                @endphp
                <div class="grid grid-cols-2 gap-1.5 p-1 bg-slate-100 rounded-xl mb-6" role="tablist" aria-label="Pilih peran pengguna">
                    <button
                        type="button"
                        data-role="mahasiswa"
                        class="role-tab flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg text-sm font-semibold transition-all cursor-pointer {{ $selectedRole === 'mahasiswa' ? 'bg-white text-slate-900 shadow-xs ring-1 ring-slate-200/80' : 'text-slate-500 hover:text-slate-800' }}"
                        aria-selected="{{ $selectedRole === 'mahasiswa' ? 'true' : 'false' }}"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                        <span>Mahasiswa</span>
                    </button>

                    <button
                        type="button"
                        data-role="admin"
                        class="role-tab flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg text-sm font-semibold transition-all cursor-pointer {{ $selectedRole === 'admin' ? 'bg-white text-slate-900 shadow-xs ring-1 ring-slate-200/80' : 'text-slate-500 hover:text-slate-800' }}"
                        aria-selected="{{ $selectedRole === 'admin' ? 'true' : 'false' }}"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span>Admin</span>
                    </button>
                </div>

                {{-- Validation / Auth Errors --}}
                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="role" id="role-input" value="{{ $selectedRole }}">

                    {{-- Email UPNVJ --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                            <span class="text-red-500">*</span> Email UPNVJ
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            autofocus
                            placeholder="{{ $selectedRole === 'admin' ? 'admin@upnvj.ac.id' : 'mahasiswa@upnvj.ac.id' }}"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/20 transition"
                        >
                    </div>

                    {{-- Kata Sandi --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                            <span class="text-red-500">*</span> Kata Sandi
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 pr-10 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/20 transition"
                            >
                            <button
                                type="button"
                                id="toggle-password"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600 cursor-pointer"
                                aria-label="Tampilkan kata sandi"
                            >
                                <svg id="eye-icon" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-[#63882b] hover:bg-[#527222] active:bg-[#46621c] px-4 py-3 text-sm font-semibold text-white shadow-sm transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#63882b] focus:ring-offset-2"
                        >
                            <span>Login</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const roleInput = document.getElementById('role-input');
            const emailInput = document.getElementById('email');
            const roleTabs = document.querySelectorAll('.role-tab');
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('toggle-password');

            roleTabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const role = tab.dataset.role;
                    roleInput.value = role;

                    emailInput.placeholder = role === 'admin'
                        ? 'admin@upnvj.ac.id'
                        : 'mahasiswa@upnvj.ac.id';

                    roleTabs.forEach((btn) => {
                        const isActive = btn.dataset.role === role;
                        btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                        btn.classList.toggle('bg-white', isActive);
                        btn.classList.toggle('text-slate-900', isActive);
                        btn.classList.toggle('shadow-xs', isActive);
                        btn.classList.toggle('ring-1', isActive);
                        btn.classList.toggle('ring-slate-200/80', isActive);
                        btn.classList.toggle('text-slate-500', !isActive);
                    });
                });
            });

            togglePasswordBtn.addEventListener('click', () => {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
            });
        });
    </script>
</body>
</html>
