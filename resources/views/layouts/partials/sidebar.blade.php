{{-- Mobile overlay --}}
<div id="overlay" onclick="closeSidebar()" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-30 hidden lg:hidden transition-opacity"></div>

<aside id="sidebar" class="fixed z-40 top-0 left-0 h-full w-72 bg-slate-900 border-r border-slate-800/90 flex flex-col transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:z-auto lg:flex-shrink-0 shadow-2xl">
    {{-- Branding --}}
    <div class="flex items-center gap-3 px-6 py-6 border-b border-slate-800/80">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center flex-shrink-0 shadow-lg shadow-emerald-500/20 ring-2 ring-emerald-500/20">
            <i class="fas fa-leaf text-white text-lg"></i>
        </div>
        <div>
            <span class="font-extrabold text-white text-lg tracking-tight">Supply<span class="text-emerald-400">Chain</span></span>
            <p class="text-slate-400 text-xs font-medium mt-0.5">Kopdes Cisarendi</p>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1.5">
        @php
            $isAdmin = Auth::user()->hasRole('admin');
            $isKetua = Auth::user()->hasRole('ketua_koperasi');
            $navItems = [
                ['route' => 'dashboard', 'pattern' => 'dashboard', 'icon' => 'fa-table-cells-large', 'label' => 'Dashboard', 'show' => true],
                ['route' => 'users.index', 'pattern' => 'users.*', 'icon' => 'fa-users-gear', 'label' => 'Kelola User', 'show' => $isAdmin],
                ['route' => 'mitra.index', 'pattern' => 'mitra.*', 'icon' => 'fa-handshake', 'label' => 'Data Mitra', 'show' => $isAdmin],
                ['route' => 'petani.index', 'pattern' => 'petani.*', 'icon' => 'fa-tractor', 'label' => 'Data Petani', 'show' => $isAdmin],
                ['route' => 'hasil-panen.index', 'pattern' => 'hasil-panen.*', 'icon' => 'fa-seedling', 'label' => 'Penerimaan Panen', 'show' => $isAdmin],
                ['route' => 'distribusi.index', 'pattern' => 'distribusi.*', 'icon' => 'fa-truck-fast', 'label' => 'Distribusi Panen', 'show' => $isAdmin],
                ['route' => 'klasifikasi.index', 'pattern' => 'klasifikasi.*', 'icon' => 'fa-chart-pie', 'label' => 'Sistem Cerdas KNN', 'show' => $isKetua],
                ['route' => 'laporan.distribusi', 'pattern' => 'laporan.*', 'icon' => 'fa-file-invoice', 'label' => 'Laporan Distribusi', 'show' => $isKetua],
            ];
        @endphp

        <p class="px-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">Menu Utama</p>

        @foreach($navItems as $item)
            @if($item['show'])
                @php $active = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                          {{ $active
                                ? 'bg-gradient-to-r from-emerald-500/15 to-teal-500/10 text-emerald-400 border border-emerald-500/20 shadow-sm'
                                : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200' }}">
                    <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 transition-colors duration-200
                                 {{ $active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-800/80 text-slate-400 group-hover:bg-slate-800 group-hover:text-slate-200' }}">
                        <i class="fas {{ $item['icon'] }}"></i>
                    </span>
                    <span class="truncate">{{ $item['label'] }}</span>
                    @if($active)
                        <span class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-400 flex-shrink-0 shadow-sm shadow-emerald-400"></span>
                    @endif
                </a>
            @endif
        @endforeach
    </nav>

    {{-- User Profile snippet at bottom --}}
    <div class="p-4 border-t border-slate-800/80 bg-slate-950/40">
        <div class="flex items-center gap-3 bg-slate-950/80 p-3 rounded-xl border border-slate-800/80">
            <div class="w-10 h-10 rounded-full bg-emerald-500/20 flex items-center justify-center flex-shrink-0 border border-emerald-500/30">
                <span class="text-emerald-400 font-bold text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-slate-200 truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-400 truncate">{{ Auth::user()->getRoleNames()->first() }}</p>
            </div>
        </div>
    </div>
</aside>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.add('-translate-x-full');
        document.getElementById('overlay').classList.add('hidden');
    }
</script>
