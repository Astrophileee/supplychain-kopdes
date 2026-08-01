<header class="bg-slate-900/90 backdrop-blur-md border-b border-slate-800/90 px-6 py-4 flex items-center justify-between flex-shrink-0 z-10 sticky top-0">
    <div class="flex items-center gap-4">
        {{-- Mobile Hamburger --}}
        <button onclick="toggleSidebar()" class="p-2 rounded-xl text-slate-400 hover:text-slate-200 hover:bg-slate-800 transition-colors lg:hidden focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            <i class="fas fa-bars text-lg"></i>
        </button>

        {{-- Page Title --}}
        <div>
            <h1 class="text-xl font-bold text-white tracking-tight">@yield('title', 'Dashboard')</h1>
            <p class="text-xs text-slate-400 mt-0.5 hidden sm:block">Sistem Informasi Supply Chain Hasil Panen</p>
        </div>
    </div>

    {{-- User Dropdown --}}
    <div class="relative" id="user-dropdown-wrapper" x-data="{ open: false }">
        <button @click="open = !open" @click.outside="open = false" class="flex items-center gap-3 px-2 py-1.5 rounded-full hover:bg-slate-800/80 transition-colors focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            <div class="hidden sm:block text-right">
                <p class="text-sm font-semibold text-slate-200 leading-none">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-400 mt-1 capitalize">{{ Auth::user()->getRoleNames()->first() }}</p>
            </div>
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center shadow-md shadow-emerald-950/40 ring-2 ring-emerald-500/20">
                <span class="text-white font-bold text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
            </div>
            <i class="fas fa-chevron-down text-xs text-slate-400 ml-1 hidden sm:block transition-transform duration-200" :class="{'rotate-180': open}"></i>
        </button>

        {{-- Dropdown Menu --}}
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
             class="absolute right-0 top-full mt-2 w-64 bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl z-50 overflow-hidden hidden"
             :class="{'hidden': !open}" style="display: none;">
            
            <div class="p-4 border-b border-slate-800 bg-slate-950/50 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-500/20 border border-emerald-500/30 flex items-center justify-center flex-shrink-0 text-emerald-400 font-bold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <div class="p-2 space-y-1">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-emerald-400 transition-colors">
                    <i class="fas fa-user-circle w-4 text-slate-400"></i> Profil Saya
                </a>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-red-400 hover:bg-red-500/10 transition-colors">
                        <i class="fas fa-arrow-right-from-bracket w-4 text-red-400"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
