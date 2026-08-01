<x-guest-layout>
    <div class="relative min-h-screen flex items-center justify-center p-4 sm:p-6 overflow-hidden">
        {{-- Background Ambient Lights --}}
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-teal-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-emerald-900/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative w-full max-w-lg">
            {{-- Main Login Card --}}
            <div class="bg-slate-900/80 backdrop-blur-xl border border-slate-800/90 rounded-3xl p-8 sm:p-10 shadow-2xl shadow-emerald-950/40 relative z-10 overflow-hidden">
                {{-- Decorative top bar --}}
                <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-emerald-500 via-teal-400 to-emerald-600"></div>

                {{-- Header Branding --}}
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-400 text-white text-2xl shadow-lg shadow-emerald-500/30 mb-4 ring-4 ring-emerald-500/10">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        Supply<span class="text-emerald-400">Chain</span>
                    </h1>
                    <p class="text-slate-400 text-xs sm:text-sm mt-1">Koperasi Desa Cisarendi - Sistem Hasil Panen</p>
                </div>

                {{-- Session Status --}}
                <x-auth-session-status class="mb-6" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email Input --}}
                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                            Email
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <i class="fas fa-envelope text-sm"></i>
                            </div>
                            <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                                class="w-full pl-10 pr-4 py-3 bg-slate-950/70 border border-slate-800 rounded-xl text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all"
                                placeholder="Masukkan email anda..." />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-400" />
                    </div>

                    {{-- Password Input --}}
                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <i class="fas fa-lock text-sm"></i>
                            </div>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                class="w-full pl-10 pr-4 py-3 bg-slate-950/70 border border-slate-800 rounded-xl text-slate-100 placeholder-slate-500 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all"
                                placeholder="••••••••" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-red-400" />
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-700 bg-slate-950 text-emerald-500 focus:ring-emerald-500/40 w-4 h-4 cursor-pointer">
                            <span class="ms-2 text-xs text-slate-400 hover:text-slate-300 transition-colors">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-500 hover:from-emerald-500 hover:to-teal-500 text-white font-bold rounded-xl shadow-lg shadow-emerald-900/40 hover:shadow-emerald-500/25 active:scale-[0.99] transition-all duration-200 text-sm flex items-center justify-center gap-2 group">
                        <span>Masuk ke Akun</span>
                        <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </form>

                {{-- Demo Accounts Quick Helper --}}
                <div class="mt-8 pt-6 border-t border-slate-800/80">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider text-center mb-3">Akun Demo (Klik untuk Isi Otomatis)</p>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" onclick="fillDemo('admin@koperasi.com')" class="p-2.5 rounded-xl bg-slate-950/80 hover:bg-slate-800 border border-slate-800 text-left transition-colors group">
                            <span class="block text-xs font-bold text-emerald-400 group-hover:text-emerald-300">Admin</span>
                            <span class="block text-[11px] text-slate-400 truncate">admin@koperasi.com</span>
                        </button>
                        <button type="button" onclick="fillDemo('ketua@koperasi.com')" class="p-2.5 rounded-xl bg-slate-950/80 hover:bg-slate-800 border border-slate-800 text-left transition-colors group">
                            <span class="block text-xs font-bold text-teal-400 group-hover:text-teal-300">Ketua Koperasi</span>
                            <span class="block text-[11px] text-slate-400 truncate">ketua@koperasi.com</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Footer Text --}}
            <p class="text-center text-xs text-slate-500 mt-6">
                &copy; {{ date('Y') }} Koperasi Desa Cisarendi. All rights reserved.
            </p>
        </div>
    </div>

    <script>
        function fillDemo(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password123';
        }
    </script>
</x-guest-layout>
