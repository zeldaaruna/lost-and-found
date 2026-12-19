@extends($layout)

@section('title', 'Profil Saya | UPNVJ Lost & Found')

@section('topbar-left')
    <div class="min-w-0">
        <p class="text-xs font-semibold text-[#5c8127]">Akun Pengguna</p>
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 leading-tight truncate">Profil Saya</h1>
    </div>
@endsection

@section('content')
    @php
        $initials = collect(explode(' ', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
        $isEditingPassword = $errors->any();
    @endphp

    {{-- Page Header + Edit Profil Button --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-xs sm:text-sm text-slate-500">
            Kelola informasi akun yang terhubung dengan sistem Lost &amp; Found UPNVJ.
        </p>
        <button
            type="button"
            id="btn-edit-profile"
            class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] text-white text-xs sm:text-sm font-semibold shadow-xs transition cursor-pointer self-start sm:self-auto"
        >
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            <span>Edit Profil</span>
        </button>
    </div>

    {{-- Feedback Alert --}}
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

    {{-- Profile Banner Card --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs">
        <div class="h-24 sm:h-28 bg-gradient-to-r from-[#6f9433] to-[#567a21] relative overflow-hidden">
            <div class="absolute -left-6 -bottom-10 w-36 h-36 rounded-full border-[14px] border-white/10 pointer-events-none"></div>
            <div class="absolute right-10 -top-8 w-32 h-32 rounded-full border-[14px] border-white/10 pointer-events-none"></div>
        </div>

        <div class="px-6 pb-6 text-center -mt-10 relative z-10">
            <div class="w-20 h-20 mx-auto rounded-2xl bg-[#edf8c6] border-4 border-white shadow-sm flex items-center justify-center text-xl font-bold text-[#4d6f1f]">
                {{ $initials ?: 'US' }}
            </div>
            <h2 class="mt-3 text-lg sm:text-xl font-bold text-slate-900">{{ $user->name }}</h2>
            <p class="text-xs sm:text-sm text-slate-500">{{ $user->email }}</p>
            <span class="mt-2 inline-flex items-center px-3 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#edf8c6] text-[#4d6f1f]">
                {{ $isAdmin ? 'Admin' : 'Mahasiswa' }}
            </span>
        </div>
    </section>

    {{-- Informasi Akun (Read-Only) --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-4">
        <div>
            <h3 class="text-base font-bold text-slate-900">Informasi akun</h3>
            <p class="text-xs text-slate-500 mt-0.5">Data identitas pengguna berdasarkan akun UPNVJ</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @if ($isAdmin)
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">ID User</label>
                    <input
                        type="text"
                        value="ADM-{{ str_pad((string) $user->id, 3, '0', STR_PAD_LEFT) }}"
                        readonly
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700 cursor-not-allowed focus:outline-none"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Role</label>
                    <input
                        type="text"
                        value="ADMIN"
                        readonly
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700 cursor-not-allowed focus:outline-none"
                    >
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap</label>
                <input
                    type="text"
                    value="{{ $user->name }}"
                    readonly
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700 cursor-not-allowed focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email UPNVJ</label>
                <input
                    type="email"
                    value="{{ $user->email }}"
                    readonly
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700 cursor-not-allowed focus:outline-none"
                >
            </div>
        </div>
    </section>

    {{-- Keamanan Akun (Password) --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs space-y-4">
        <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-xl bg-[#edf6dc] text-[#5c8127] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-900">Keamanan akun</h3>
                <p class="text-xs text-slate-500 mt-0.5">Kata sandi akun Anda tersimpan dengan aman.</p>
            </div>
        </div>

        {{-- Read-only Password Summary --}}
        <div id="password-summary" class="{{ $isEditingPassword ? 'hidden' : 'flex' }} items-center justify-between gap-4 rounded-xl bg-slate-50 border border-slate-200/70 px-4 py-3">
            <div>
                <p class="text-xs font-semibold text-slate-700">Kata sandi</p>
                <p class="text-[11px] text-slate-400">Terakhir diperbarui: {{ $user->updated_at?->format('d M Y') ?? '-' }}</p>
            </div>
            <span class="text-sm font-bold tracking-widest text-slate-500">••••••••••</span>
        </div>

        {{-- Edit Password Form --}}
        <form
            id="password-form"
            method="POST"
            action="{{ $passwordRoute }}"
            class="{{ $isEditingPassword ? 'block' : 'hidden' }} space-y-4 pt-2"
            data-confirm-title="Simpan Kata Sandi Baru"
            data-confirm-message="Apakah Anda yakin ingin memperbarui kata sandi akun Anda?"
            data-confirm-button="Ya, Simpan"
        >
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Kata Sandi Baru <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        minlength="8"
                        required
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Konfirmasi Kata Sandi Baru <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        minlength="8"
                        required
                        placeholder="Ulangi kata sandi baru"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#63882b] focus:outline-none focus:ring-2 focus:ring-[#63882b]/15 transition"
                    >
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-1">
                <button
                    type="button"
                    id="btn-cancel-password"
                    class="px-4 py-2 rounded-xl border border-red-200 text-red-600 hover:bg-red-50 text-xs sm:text-sm font-semibold transition cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-5 py-2 rounded-xl bg-[#5c8127] hover:bg-[#4c6b1f] text-white text-xs sm:text-sm font-semibold shadow-xs transition cursor-pointer"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const editBtn = document.getElementById('btn-edit-profile');
            const cancelBtn = document.getElementById('btn-cancel-password');
            const summaryBox = document.getElementById('password-summary');
            const passwordForm = document.getElementById('password-form');
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');

            editBtn?.addEventListener('click', () => {
                summaryBox.classList.add('hidden');
                summaryBox.classList.remove('flex');
                passwordForm.classList.remove('hidden');
                passwordInput?.focus();
            });

            cancelBtn?.addEventListener('click', () => {
                passwordForm.classList.add('hidden');
                summaryBox.classList.remove('hidden');
                summaryBox.classList.add('flex');
                if (passwordInput) passwordInput.value = '';
                if (confirmInput) confirmInput.value = '';
            });
        });
    </script>
@endsection
