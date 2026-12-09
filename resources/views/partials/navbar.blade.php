<!-- Navbar Reusable Komponen -->
<header class="w-full bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2">
        
        <!-- Brand & Identitas Kelurahan -->
        <a href="{{ route('home') }}#hero" class="flex items-center space-x-2 sm:space-x-3 group min-w-0">
            <div class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition-transform duration-200">
                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kabupaten Barru" class="w-full h-full object-contain">
            </div>
            <div class="text-left min-w-0">
                <span class="text-xs sm:text-sm font-bold text-slate-900 tracking-tight block leading-tight truncate">
                    Kelurahan Palanro
                </span>
                <span class="text-[9px] sm:text-[10px] text-slate-400 font-medium tracking-wide uppercase block truncate">
                    Kec. Mallusetasi, Kab. Barru
                </span>
            </div>
        </a>

        <!-- Menu Navigasi Berdasarkan Fitur Migration -->
        <nav class="hidden md:flex items-center space-x-1 text-xs font-semibold text-slate-600">
            <a href="{{ route('home') }}#hero" 
                class="px-3 py-1.5 rounded-lg hover:text-sky-600 hover:bg-sky-50 transition {{ request()->routeIs('home') && !request()->has('page') ? 'text-slate-700' : '' }}">
                Beranda
            </a>
            <a href="{{ route('profil') }}" 
                class="px-3 py-1.5 rounded-lg hover:text-sky-600 hover:bg-sky-50 transition {{ request()->routeIs('profil') ? 'text-sky-600 bg-sky-50 font-bold' : '' }}">
                Profil Kelurahan
            </a>
            @if(!Auth::check() || Auth::user()->canAccessCitizenServices())
                <a href="{{ route('layanan') }}" 
                    class="px-3 py-1.5 rounded-lg hover:text-sky-600 hover:bg-sky-50 transition {{ request()->routeIs('layanan*') ? 'text-sky-600 bg-sky-50 font-bold' : '' }}">
                    Layanan Surat
                </a>
                <a href="{{ route('pengaduan') }}" 
                    class="px-3 py-1.5 rounded-lg hover:text-sky-600 hover:bg-sky-50 transition {{ request()->routeIs('pengaduan*') ? 'text-sky-600 bg-sky-50 font-bold' : '' }}">
                    Pengaduan Warga
                </a>
            @endif
            <a href="{{ route('berita') }}" 
                class="px-3 py-1.5 rounded-lg hover:text-sky-600 hover:bg-sky-50 transition {{ request()->routeIs('berita*') ? 'text-sky-600 bg-sky-50 font-bold' : '' }}">
                Kabar & Berita
            </a>
        </nav>

        <!-- Aksi Masuk & Daftar & Mobile Hamburger -->
        <div class="flex items-center space-x-1.5 sm:space-x-2 flex-shrink-0">
            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" 
                        class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-3 py-1.5 rounded-xl transition shadow-2xs">
                        <i class="fa-solid fa-gauge-high text-sky-600"></i> Panel Admin
                    </a>
                @endif

                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.profile') }}" 
                        class="hidden sm:inline-flex items-center gap-2 text-xs font-bold text-slate-800 bg-slate-100 hover:bg-sky-50 hover:text-sky-700 hover:border-sky-300 px-3 py-1.5 rounded-xl border border-slate-200 transition group"
                        title="Buka & Kelola Profil Admin">
                        <i class="fa-solid fa-user-shield text-sky-600 group-hover:scale-110 transition"></i>
                        <span class="max-w-[120px] truncate">{{ Auth::user()->nama }}</span>
                    </a>
                @else
                    <a href="{{ route('profile') }}" 
                        class="hidden sm:inline-flex items-center gap-2 text-xs font-bold text-slate-800 bg-slate-100 hover:bg-sky-50 hover:text-sky-700 hover:border-sky-300 px-3 py-1.5 rounded-xl border border-slate-200 transition group"
                        title="Buka & Kelola Profil Saya">
                        @if(Auth::user()->foto_profil_url)
                            <img src="{{ Auth::user()->foto_profil_url }}" alt="{{ Auth::user()->nama }}" class="w-5 h-5 rounded-full object-cover border border-slate-300 shrink-0">
                        @else
                            <i class="fa-solid fa-circle-user text-sky-600 group-hover:scale-110 transition"></i>
                        @endif
                        <span class="max-w-[120px] truncate">{{ Auth::user()->nama }}</span>
                    </a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                        class="text-xs font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-xl transition">
                        <i class="fa-solid fa-right-from-bracket mr-1"></i> Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" 
                    class="text-xs font-semibold text-slate-700 hover:text-sky-600 px-2 sm:px-3 py-1.5 sm:py-2 rounded-xl transition whitespace-nowrap">
                    Masuk
                </a>
                <a href="{{ route('register') }}" 
                    class="text-xs font-semibold text-white bg-sky-600 hover:bg-sky-700 px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl shadow-xs transition duration-150 whitespace-nowrap">
                    Daftar<span class="hidden sm:inline"> Warga</span>
                </a>
            @endauth

            <!-- Mobile Hamburger Button -->
            <button id="mobile-menu-btn" type="button" 
                class="md:hidden p-2 rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition focus:outline-none"
                aria-label="Buka Menu">
                <i class="fa-solid fa-bars text-base"></i>
            </button>
        </div>

    </div>

    <!-- Mobile Navigation Dropdown Menu -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200/80 bg-white px-4 pt-2 pb-4 space-y-1 text-xs font-semibold text-slate-600 shadow-md">
        @auth
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.profile') }}" class="px-3 py-2 rounded-lg bg-sky-50 text-sky-800 font-bold mb-2 flex items-center justify-between hover:bg-sky-100 transition group">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-user-shield text-sky-600 group-hover:scale-110 transition"></i> {{ Auth::user()->nama }}</span>
                    <span class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded bg-sky-200 text-sky-800 flex items-center gap-1">
                        <i class="fa-solid fa-user-gear"></i> Profil Admin
                    </span>
                </a>
            @else
                <a href="{{ route('profile') }}" class="px-3 py-2 rounded-lg bg-sky-50 text-sky-800 font-bold mb-2 flex items-center justify-between hover:bg-sky-100 transition group">
                    <span class="flex items-center gap-2 min-w-0">
                        @if(Auth::user()->foto_profil_url)
                            <img src="{{ Auth::user()->foto_profil_url }}" alt="{{ Auth::user()->nama }}" class="w-6 h-6 rounded-full object-cover border border-sky-200 shrink-0">
                        @else
                            <i class="fa-solid fa-circle-user text-sky-600 group-hover:scale-110 transition"></i>
                        @endif
                        <span class="truncate">{{ Auth::user()->nama }}</span>
                    </span>
                    <span class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded bg-sky-200 text-sky-800 flex items-center gap-1 shrink-0">
                        <i class="fa-solid fa-user-gear"></i> Profil
                    </span>
                </a>
            @endif
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sky-700 bg-sky-100/60 font-bold hover:bg-sky-100 transition">
                    <i class="fa-solid fa-gauge-high text-sky-600 mr-2"></i> Panel Administrator
                </a>
            @endif
        @endauth
        <a href="{{ route('home') }}#hero" class="block px-3 py-2 rounded-lg hover:text-sky-600 hover:bg-sky-50 transition">
            <i class="fa-solid fa-house text-slate-400 mr-2"></i> Beranda
        </a>
        <a href="{{ route('profil') }}" class="block px-3 py-2 rounded-lg hover:text-sky-600 hover:bg-sky-50 transition {{ request()->routeIs('profil') ? 'text-sky-600 bg-sky-50 font-bold' : '' }}">
            <i class="fa-solid fa-building-columns text-slate-400 mr-2"></i> Profil Kelurahan
        </a>
        @if(!Auth::check() || Auth::user()->canAccessCitizenServices())
            <a href="{{ route('layanan') }}" class="block px-3 py-2 rounded-lg hover:text-sky-600 hover:bg-sky-50 transition {{ request()->routeIs('layanan*') ? 'text-sky-600 bg-sky-50 font-bold' : '' }}">
                <i class="fa-solid fa-file-signature text-slate-400 mr-2"></i> Layanan Surat
            </a>
            <a href="{{ route('pengaduan') }}" class="block px-3 py-2 rounded-lg hover:text-sky-600 hover:bg-sky-50 transition {{ request()->routeIs('pengaduan*') ? 'text-sky-600 bg-sky-50 font-bold' : '' }}">
                <i class="fa-solid fa-bullhorn text-slate-400 mr-2"></i> Pengaduan Warga
            </a>
        @endif
        <a href="{{ route('berita') }}" class="block px-3 py-2 rounded-lg hover:text-sky-600 hover:bg-sky-50 transition {{ request()->routeIs('berita*') ? 'text-sky-600 bg-sky-50 font-bold' : '' }}">
            <i class="fa-regular fa-newspaper text-slate-400 mr-2"></i> Kabar & Berita
        </a>
        <div class="pt-2 border-t border-slate-100">
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-rose-600 hover:bg-rose-50 font-semibold transition">
                        <i class="fa-solid fa-right-from-bracket mr-2"></i> Keluar
                    </button>
                </form>
            @else
                <div class="grid grid-cols-2 gap-2 pt-1">
                    <a href="{{ route('login') }}" class="text-center px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Masuk</a>
                    <a href="{{ route('register') }}" class="text-center px-3 py-2 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold transition">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        if (btn && menu) {
            btn.addEventListener('click', function () {
                menu.classList.toggle('hidden');
            });
        }
    });
</script>

