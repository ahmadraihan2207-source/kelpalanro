<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Administrator') - Kelurahan Palanro Kab. Barru</title>

    <!-- Favicon Logo Barru -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-barru.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.jsx'])

    <style>
        /* Custom subtle scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>

    @stack('styles')
</head>
<body class="h-full bg-slate-100 text-slate-800 antialiased font-sans flex overflow-hidden">

    <!-- Reusable Full Loading Screen -->
    @include('partials.loading-screen', [
        'badge' => 'Panel Pegawai Kelurahan'
    ])

    <!-- MOBILE SIDEBAR BACKDROP OVERLAY -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/60 z-40 lg:hidden hidden transition-opacity duration-300" onclick="toggleAdminSidebar()"></div>

    <!-- SIDEBAR NAVIGASI ADMIN (DESKTOP & MOBILE DRAWER) -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 text-white flex flex-col justify-between transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-auto border-r border-slate-800 shadow-2xl lg:shadow-none flex-shrink-0">
        
        <!-- SIDEBAR TOP: BRAND / LOGO KELURAHAN -->
        <div class="p-5 border-b border-slate-800/80 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-white/10 p-1.5 flex items-center justify-center border border-white/20 group-hover:scale-105 transition-transform flex-shrink-0">
                    <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Barru" class="w-full h-full object-contain">
                </div>
                <div>
                    <h1 class="text-sm font-extrabold text-white tracking-wide leading-tight uppercase flex items-center gap-1.5">
                        Kelurahan Palanro
                    </h1>
                    <span class="inline-block text-[10px] font-bold text-sky-400 bg-sky-950/70 border border-sky-800 px-2 py-0.5 rounded-md mt-0.5">
                        <i class="fa-solid fa-shield-halved mr-1 text-[9px]"></i> Panel Pegawai
                    </span>
                </div>
            </a>
            
            <!-- Mobile Close Button -->
            <button type="button" class="lg:hidden p-2 text-slate-400 hover:text-white rounded-lg hover:bg-slate-800" onclick="toggleAdminSidebar()">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- SIDEBAR MENU: MENYESUAIKAN TAMPILAN UTAMA / PUBLIK -->
        <div class="flex-1 overflow-y-auto px-4 py-5 space-y-6">

            <!-- KELOMPOK 1: MENU UTAMA -->
            <div>
                <span class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-2">
                    Menu Utama
                </span>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" 
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-sky-600 text-white shadow-md shadow-sky-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white' : 'text-slate-400' }}">
                                <i class="fa-solid fa-gauge-high"></i>
                            </span>
                            <span>Dashboard Utama</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- KELOMPOK 2: PELAYANAN PUBLIK (SESUAI DOKUMEN & MENU PUBLIK) -->
            <div>
                <span class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-2">
                    Pelayanan Publik
                </span>
                <ul class="space-y-1">
                    <!-- Layanan Surat (Model N1, N2, N4, N5, Catin Sehat) -->
                    <li>
                        <a href="{{ route('admin.surat') }}" 
                            class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.surat*') ? 'bg-sky-600 text-white shadow-md shadow-sky-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.surat*') ? 'bg-white/20 text-white' : 'text-slate-400' }}">
                                    <i class="fa-solid fa-file-signature"></i>
                                </span>
                                <span>Layanan Surat</span>
                            </div>
                            @if(isset($pendingSuratCount) && $pendingSuratCount > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-400 text-slate-900 shadow-xs">
                                    {{ $pendingSuratCount }}
                                </span>
                            @endif
                        </a>
                    </li>

                    <!-- Pengaduan Warga / Aspirasi -->
                    <li>
                        <a href="{{ route('admin.pengaduan') }}" 
                            class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.pengaduan*') ? 'bg-sky-600 text-white shadow-md shadow-sky-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.pengaduan*') ? 'bg-white/20 text-white' : 'text-slate-400' }}">
                                    <i class="fa-solid fa-bullhorn"></i>
                                </span>
                                <span>Pengaduan Warga</span>
                            </div>
                            @if(isset($pendingPengaduanCount) && $pendingPengaduanCount > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-500 text-white shadow-xs">
                                    {{ $pendingPengaduanCount }}
                                </span>
                            @endif
                        </a>
                    </li>

                    <!-- Kabar & Berita -->
                    <li>
                        <a href="{{ route('admin.berita') }}" 
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.berita*') ? 'bg-sky-600 text-white shadow-md shadow-sky-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.berita*') ? 'bg-white/20 text-white' : 'text-slate-400' }}">
                                <i class="fa-regular fa-newspaper"></i>
                            </span>
                            <span>Kabar & Berita</span>
                        </a>
                    </li>

                    <!-- Profil Kelurahan & Struktur Organisasi -->
                    <li>
                        <a href="{{ route('admin.profil') }}" 
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.profil*') ? 'bg-sky-600 text-white shadow-md shadow-sky-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.profil*') ? 'bg-white/20 text-white' : 'text-slate-400' }}">
                                <i class="fa-solid fa-building-columns"></i>
                            </span>
                            <span>Profil Kelurahan</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- KELOMPOK 3: DATA MASTER & KEPENDUDUKAN -->
            <div>
                <span class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-2">
                    Kependudukan
                </span>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('admin.warga') }}" 
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.warga*') ? 'bg-sky-600 text-white shadow-md shadow-sky-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.warga*') ? 'bg-white/20 text-white' : 'text-slate-400' }}">
                                <i class="fa-solid fa-users"></i>
                            </span>
                            <span>Data Warga Terdaftar</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- KELOMPOK 4: SISTEM & PENGATURAN -->
            <div>
                <span class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-2">
                    Pengaturan Portal
                </span>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('admin.pengaturan') }}" 
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition duration-150 {{ request()->routeIs('admin.pengaturan*') ? 'bg-sky-600 text-white shadow-md shadow-sky-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <span class="w-7 h-7 rounded-lg flex items-center justify-center {{ request()->routeIs('admin.pengaturan*') ? 'bg-white/20 text-white' : 'text-slate-400' }}">
                                <i class="fa-solid fa-sliders"></i>
                            </span>
                            <span>Pengaturan Website</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- KELOMPOK 4: PINTASAN WEBSITE PUBLIK -->
            <div>
                <span class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-2">
                    Portal Publik
                </span>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('home') }}" target="_blank" 
                            class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-300 hover:bg-sky-950/60 hover:text-sky-300 border border-transparent hover:border-sky-800/80 transition duration-150">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-sky-400 bg-sky-950/80 border border-sky-800">
                                    <i class="fa-solid fa-globe"></i>
                                </span>
                                <span>Buka Portal Utama</span>
                            </div>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-slate-400"></i>
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <!-- SIDEBAR BOTTOM: PROFIL PETUGAS / LURAH & LOGOUT -->
        <div class="p-4 border-t border-slate-800/80 bg-slate-950/60">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.profile') }}" title="Buka Profil Akun Saya" class="flex items-center gap-3 min-w-0 hover:opacity-85 transition group">
                    <div class="relative flex-shrink-0">
                        <img src="{{ Auth::user()?->admin?->pas_foto ? asset(ltrim(Auth::user()->admin->pas_foto, '/')) : asset('images/lurah.jpg') }}?v={{ file_exists(public_path('images/lurah.jpg')) ? filemtime(public_path('images/lurah.jpg')) : 1 }}" alt="Foto Lurah" class="w-9 h-9 rounded-xl object-cover border border-sky-500/50 bg-slate-800 group-hover:border-sky-400 transition" onerror="this.src='https://ui-avatars.com/api/?name=Lurah+Palanro&background=0284c7&color=fff'">
                    </div>
                    <div class="truncate text-left">
                        <h4 class="text-xs font-bold text-white truncate leading-tight group-hover:text-sky-300 transition">
                            {{ Auth::user()?->nama ?? 'Khaerul Ihwan, S.Kom., M.AP' }}
                        </h4>
                        <p class="text-[10px] text-slate-400 truncate flex items-center gap-1">
                            <span>{{ Auth::user()?->role === 'admin' ? 'Lurah Palanro' : (Auth::user()?->role ? ucfirst(Auth::user()->role) : 'Lurah Palanro') }}</span>
                            <i class="fa-solid fa-arrow-right text-[8px] opacity-0 group-hover:opacity-100 transition"></i>
                        </p>
                    </div>
                </a>

                <form action="{{ route('logout') }}" method="POST" class="inline" data-confirm="Apakah Anda yakin ingin keluar dari Panel Administrator?" data-confirm-title="Keluar Panel Admin" data-confirm-type="warning" data-confirm-ok="Ya, Keluar">
                    @csrf
                    <button type="submit" title="Keluar / Logout" class="p-2 text-slate-400 hover:text-rose-400 hover:bg-rose-950/40 rounded-lg transition">
                        <i class="fa-solid fa-right-from-bracket text-sm"></i>
                    </button>
                </form>
            </div>
        </div>

    </aside>

    <!-- WRAPPER KONTEN KANAN: TOPBAR + MAIN BODY -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        
        <!-- TOPBAR HEADER ADMIN -->
        <header class="h-16 bg-white border-b border-slate-200/90 px-4 sm:px-6 lg:px-8 flex items-center justify-between flex-shrink-0 z-30 shadow-2xs">
            
            <!-- Left: Hamburger Mobile & Breadcrumb -->
            <div class="flex items-center gap-3.5">
                <button type="button" class="lg:hidden p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition" onclick="toggleAdminSidebar()" aria-label="Buka Navigasi">
                    <i class="fa-solid fa-bars-staggered text-base"></i>
                </button>

                <div>
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-sky-600 transition">Admin</a>
                        <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                        <span class="font-bold text-slate-800">@yield('page_title', 'Dashboard')</span>
                    </div>
                    <h2 class="text-base font-extrabold text-slate-900 tracking-tight leading-tight hidden sm:block">
                        @yield('header_title', 'Layanan Administrasi Kelurahan Palanro')
                    </h2>
                </div>
            </div>

            <!-- Right: Live Clock, Status Portal, dan Profil -->
            <div class="flex items-center gap-2 sm:gap-3.5">
                
                <!-- Live Date & Clock -->
                <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 shadow-2xs">
                    <i class="fa-regular fa-calendar-days text-sky-600"></i>
                    <span id="admin-live-clock">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                </div>

                <!-- Tombol Pintasan Cepat ke Portal Publik -->
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-bold transition shadow-2xs">
                    <i class="fa-solid fa-external-link text-[11px]"></i>
                    <span>Website Publik</span>
                </a>

                <!-- Indikator & Dropdown Notifikasi Cepat -->
                <div class="relative" id="admin-notification-container">
                    @php
                        $totNotifPending = ($pendingSuratCount ?? 0) + ($pendingPengaduanCount ?? 0);
                        $totSurat = isset($notifSuratList) ? $notifSuratList->count() : 0;
                        $totPengaduan = isset($notifPengaduanList) ? $notifPengaduanList->count() : 0;
                        $totAllItems = $totSurat + $totPengaduan;
                    @endphp
                    <button type="button" id="admin-notification-trigger" onclick="toggleAdminNotificationMenu(event)" 
                        class="w-9 h-9 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600 hover:text-sky-600 transition shadow-2xs relative focus:outline-none focus:ring-2 focus:ring-sky-200 cursor-pointer"
                        aria-expanded="false" aria-haspopup="true" title="Notifikasi Permohonan & Aduan Warga">
                        <i class="fa-regular fa-bell text-sm"></i>
                        @if($totNotifPending > 0)
                            <span id="admin-notif-badge" class="absolute -top-1 -right-1 px-1.5 py-0.5 bg-rose-600 text-white text-[9px] font-extrabold rounded-full leading-tight shadow-xs animate-pulse">
                                {{ $totNotifPending > 99 ? '99+' : $totNotifPending }}
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown Notifikasi -->
                    <div id="admin-notification-dropdown" class="hidden absolute right-0 mt-2.5 w-[calc(100vw-2rem)] max-w-sm sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-200/90 py-3 z-50 animate-in fade-in slide-in-from-top-2 duration-150">
                        
                        <!-- Header Notifikasi -->
                        <div class="px-4 pb-3 border-b border-slate-100 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-8 h-8 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center text-xs shadow-2xs shrink-0">
                                    <i class="fa-solid fa-bell"></i>
                                </span>
                                <div class="text-left min-w-0">
                                    <h4 class="text-xs font-extrabold text-slate-900 leading-tight">Pusat Notifikasi</h4>
                                    <p class="text-[10px] text-slate-400 font-medium truncate">Permohonan & aduan warga terbaru</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                @if($totNotifPending > 0)
                                    <span id="admin-notif-status-pill" class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200 shadow-2xs">
                                        {{ $totNotifPending }} Menunggu
                                    </span>
                                @else
                                    <span id="admin-notif-status-pill" class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                                        Semua Tuntas
                                    </span>
                                @endif
                                @if($totAllItems > 0)
                                    <button type="button" id="btn-mark-all-notif-read" onclick="markAllAdminNotifRead(event)"
                                        class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 hover:bg-sky-50 text-slate-600 hover:text-sky-700 border border-slate-200 hover:border-sky-300 transition cursor-pointer"
                                        title="Tandai semua notifikasi sudah dibaca">
                                        <i class="fa-solid fa-check-double text-[9px] mr-0.5"></i> Tandai Dibaca
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Tab Filter Notifikasi -->
                        <div class="px-3 pt-2 pb-1.5">
                            <div class="grid grid-cols-3 gap-1 bg-slate-100/80 p-1 rounded-xl text-center text-xs font-bold">
                                <button type="button" onclick="switchAdminNotifTab('all', event)" id="notif-tab-btn-all"
                                    class="py-1 px-2 rounded-lg bg-white text-sky-700 shadow-2xs font-extrabold transition cursor-pointer text-[11px]">
                                    Semua <span class="text-[9.5px] opacity-80">({{ $totAllItems }})</span>
                                </button>
                                <button type="button" onclick="switchAdminNotifTab('surat', event)" id="notif-tab-btn-surat"
                                    class="py-1 px-2 rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer text-[11px]">
                                    Surat <span class="text-[9.5px] {{ ($pendingSuratCount ?? 0) > 0 ? 'text-amber-600 font-extrabold' : 'opacity-80' }}">({{ $totSurat }})</span>
                                </button>
                                <button type="button" onclick="switchAdminNotifTab('aduan', event)" id="notif-tab-btn-aduan"
                                    class="py-1 px-2 rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer text-[11px]">
                                    Aduan <span class="text-[9.5px] {{ ($pendingPengaduanCount ?? 0) > 0 ? 'text-rose-600 font-extrabold' : 'opacity-80' }}">({{ $totPengaduan }})</span>
                                </button>
                            </div>
                        </div>

                        <!-- List Konten Notifikasi -->
                        <div id="notif-list-container" class="max-h-72 overflow-y-auto px-2 divide-y divide-slate-100 space-y-0.5">
                            @if(isset($notifSuratList) && $notifSuratList->count() > 0)
                                @foreach($notifSuratList as $itemSurat)
                                    <a href="{{ route('admin.surat.detail', $itemSurat->id_pengajuan) }}" 
                                        data-notif-key="surat:{{ $itemSurat->id_pengajuan }}"
                                        data-notif-pending="{{ $itemSurat->status === 'menunggu' ? '1' : '0' }}"
                                        onclick="markAdminNotifRead('surat:{{ $itemSurat->id_pengajuan }}')"
                                        class="flex items-start gap-2.5 p-2 rounded-xl hover:bg-sky-50/70 transition group notif-item notif-item-surat">
                                        <div class="w-8 h-8 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center flex-shrink-0 text-xs mt-0.5 group-hover:scale-105 group-hover:bg-sky-600 group-hover:text-white transition">
                                            <i class="fa-solid fa-file-signature"></i>
                                        </div>
                                        <div class="flex-1 min-w-0 text-left">
                                            <div class="flex items-center justify-between gap-1">
                                                <span class="text-xs font-bold text-slate-800 truncate group-hover:text-sky-700 transition">
                                                    {{ $itemSurat->jenis_surat }}
                                                </span>
                                                <span class="text-[9.5px] px-1.5 py-0.5 rounded font-extrabold flex-shrink-0 {{ $itemSurat->status === 'menunggu' ? 'bg-amber-50 text-amber-700 border border-amber-200' : ($itemSurat->status === 'proses' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-slate-100 text-slate-600 border border-slate-200') }}">
                                                    {{ ucfirst($itemSurat->status) }}
                                                </span>
                                            </div>
                                            <p class="text-[11px] text-slate-600 truncate mt-0.5">
                                                <span class="font-medium text-slate-700">{{ $itemSurat->warga?->nama_lengkap ?? 'Warga (ID: '.$itemSurat->warga_id.')' }}</span>
                                                @if($itemSurat->warga?->nik)
                                                    <span class="text-slate-400 text-[10px]"> &bull; {{ $itemSurat->warga->nik }}</span>
                                                @endif
                                            </p>
                                            <div class="flex items-center justify-between mt-1 text-[10px] text-slate-400">
                                                <span>
                                                    <i class="fa-regular fa-clock text-[9px] mr-1"></i>{{ \Carbon\Carbon::parse($itemSurat->tanggal_pengajuan ?? $itemSurat->created_at)->diffForHumans() }}
                                                </span>
                                                <span class="text-sky-600 font-bold opacity-0 group-hover:opacity-100 transition flex items-center gap-1">
                                                    Tinjau <i class="fa-solid fa-arrow-right text-[8px]"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            @endif

                            @if(isset($notifPengaduanList) && $notifPengaduanList->count() > 0)
                                @foreach($notifPengaduanList as $itemAduan)
                                    <a href="{{ route('admin.pengaduan.detail', $itemAduan->id_pengaduan) }}" 
                                        data-notif-key="aduan:{{ $itemAduan->id_pengaduan }}"
                                        data-notif-pending="{{ $itemAduan->status === 'menunggu' ? '1' : '0' }}"
                                        onclick="markAdminNotifRead('aduan:{{ $itemAduan->id_pengaduan }}')"
                                        class="flex items-start gap-2.5 p-2 rounded-xl hover:bg-rose-50/70 transition group notif-item notif-item-aduan">
                                        <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 text-xs mt-0.5 group-hover:scale-105 group-hover:bg-rose-600 group-hover:text-white transition">
                                            <i class="fa-solid fa-bullhorn"></i>
                                        </div>
                                        <div class="flex-1 min-w-0 text-left">
                                            <div class="flex items-center justify-between gap-1">
                                                <span class="text-xs font-bold text-slate-800 truncate group-hover:text-rose-700 transition">
                                                    {{ $itemAduan->judul ?: ($itemAduan->kategori ?: 'Pengaduan Warga') }}
                                                </span>
                                                <span class="text-[9.5px] px-1.5 py-0.5 rounded font-extrabold flex-shrink-0 {{ $itemAduan->status === 'menunggu' ? 'bg-amber-50 text-amber-700 border border-amber-200' : ($itemAduan->status === 'proses' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-slate-100 text-slate-600 border border-slate-200') }}">
                                                    {{ ucfirst($itemAduan->status) }}
                                                </span>
                                            </div>
                                            <p class="text-[11px] text-slate-600 truncate mt-0.5">
                                                <span class="font-medium text-slate-700">{{ $itemAduan->warga?->nama_lengkap ?? 'Warga Kelurahan' }}</span>
                                                @if($itemAduan->kategori)
                                                    <span class="text-slate-400 text-[10px]"> &bull; {{ $itemAduan->kategori }}</span>
                                                @endif
                                            </p>
                                            <div class="flex items-center justify-between mt-1 text-[10px] text-slate-400">
                                                <span>
                                                    <i class="fa-regular fa-clock text-[9px] mr-1"></i>{{ \Carbon\Carbon::parse($itemAduan->tanggal_pengaduan ?? $itemAduan->created_at)->diffForHumans() }}
                                                </span>
                                                <span class="text-rose-600 font-bold opacity-0 group-hover:opacity-100 transition flex items-center gap-1">
                                                    Tinjau <i class="fa-solid fa-arrow-right text-[8px]"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            @endif

                            <!-- Empty State -->
                            <div id="notif-empty-state" class="py-6 px-4 text-center {{ $totAllItems > 0 ? 'hidden' : '' }}">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-base shadow-2xs">
                                    <i class="fa-regular fa-bell-slash"></i>
                                </div>
                                <h5 class="text-xs font-bold text-slate-700">Tidak Ada Notifikasi</h5>
                                <p class="text-[10.5px] text-slate-400 mt-1 max-w-[200px] mx-auto">Semua permohonan surat dan aduan warga telah diverifikasi.</p>
                            </div>
                        </div>

                        <!-- Footer Dropdown: Pintasan Cepat -->
                        <div class="px-3 pt-2.5 mt-2 border-t border-slate-100 flex items-center justify-between gap-2 bg-slate-50/80 rounded-b-2xl -mb-3 pb-3">
                            <a href="{{ route('admin.surat') }}" 
                                class="flex-1 py-1.5 px-2 rounded-xl bg-white border border-slate-200 hover:border-sky-300 hover:bg-sky-50 text-slate-700 hover:text-sky-700 text-center text-[11px] font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                                <i class="fa-solid fa-file-lines text-sky-600 text-[10px]"></i>
                                <span>Kelola Surat</span>
                            </a>
                            <a href="{{ route('admin.pengaduan') }}" 
                                class="flex-1 py-1.5 px-2 rounded-xl bg-white border border-slate-200 hover:border-rose-300 hover:bg-rose-50 text-slate-700 hover:text-rose-700 text-center text-[11px] font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                                <i class="fa-solid fa-bullhorn text-rose-600 text-[10px]"></i>
                                <span>Kelola Aduan</span>
                            </a>
                        </div>

                    </div>
                </div>

                <!-- Admin Profile Avatar Menu & Dropdown -->
                <div class="relative pl-2 sm:pl-3 border-l border-slate-200">
                    <button type="button" id="admin-profile-trigger" onclick="toggleAdminProfileMenu(event)" 
                        class="flex items-center gap-2.5 p-1 sm:px-2 sm:py-1 rounded-xl hover:bg-slate-100 text-left transition focus:outline-none focus:ring-2 focus:ring-sky-200 cursor-pointer group"
                        aria-expanded="false" aria-haspopup="true" title="Buka Menu Halaman Profil">
                        <div class="relative flex-shrink-0">
                            <img src="{{ Auth::user()?->admin?->pas_foto ? asset(ltrim(Auth::user()->admin->pas_foto, '/')) : asset('images/lurah.jpg') }}?v={{ file_exists(public_path('images/lurah.jpg')) ? filemtime(public_path('images/lurah.jpg')) : 1 }}" alt="Avatar" 
                                class="w-8 h-8 rounded-xl object-cover border border-slate-300 bg-slate-100 group-hover:border-sky-400 transition" 
                                onerror="this.src='https://ui-avatars.com/api/?name=Lurah+Palanro&background=0284c7&color=fff'">
                        </div>
                        <div class="hidden xl:block text-left">
                            <span class="text-xs font-bold text-slate-800 block leading-tight group-hover:text-sky-700 transition">
                                {{ Auth::user()?->nama ?? 'Khaerul Ihwan' }}
                            </span>
                            <span class="text-[10px] text-slate-500 font-semibold block">
                                {{ Auth::user()?->role === 'admin' ? 'Lurah Palanro' : (Auth::user()?->role ? ucfirst(Auth::user()->role) : 'Lurah Palanro') }}
                            </span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 group-hover:text-slate-600 transition ml-0.5"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="admin-profile-dropdown" class="hidden absolute right-0 mt-2.5 w-72 bg-white rounded-2xl shadow-xl border border-slate-200/90 py-2.5 z-50 animate-in fade-in slide-in-from-top-2 duration-150">
                        
                        <!-- Header User Info -->
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center gap-3 bg-slate-50/60 rounded-t-2xl -mt-2.5">
                            <img src="{{ Auth::user()?->admin?->pas_foto ? asset(ltrim(Auth::user()->admin->pas_foto, '/')) : asset('images/lurah.jpg') }}?v={{ file_exists(public_path('images/lurah.jpg')) ? filemtime(public_path('images/lurah.jpg')) : 1 }}" alt="Avatar" 
                                class="w-10 h-10 rounded-xl object-cover border border-sky-200 bg-white flex-shrink-0 shadow-2xs" 
                                onerror="this.src='https://ui-avatars.com/api/?name=Lurah+Palanro&background=0284c7&color=fff'">
                            <div class="min-w-0 flex-1">
                                <h4 class="text-xs font-extrabold text-slate-900 truncate">
                                    {{ Auth::user()?->nama ?? 'Khaerul Ihwan, S.Kom., M.AP' }}
                                </h4>
                                <p class="text-[11px] text-slate-500 truncate">
                                    {{ Auth::user()?->email ?? 'admin@kelpalanro.id' }}
                                </p>
                                <span class="inline-block px-2 py-0.5 mt-1 rounded text-[9.5px] font-extrabold bg-sky-100/80 text-sky-700 border border-sky-200 uppercase tracking-wide">
                                    <i class="fa-solid fa-shield-halved mr-1"></i> {{ Auth::user()?->role ?? 'Lurah / Admin' }}
                                </span>
                            </div>
                        </div>

                        <!-- Tombol Aksi Cepat: Kelola Profil Admin -->
                        <div class="px-3 pt-2 pb-1">
                            <a href="{{ route('admin.profile') }}" 
                                class="w-full py-2 px-3 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-extrabold text-xs transition duration-150 flex items-center justify-center gap-2 shadow-xs cursor-pointer">
                                <i class="fa-solid fa-user-gear text-xs"></i>
                                <span>Kelola Profil & Foto Admin</span>
                            </a>
                        </div>

                        <!-- Menu Navigasi Profil -->
                        <div class="p-2 space-y-1">
                            
                            <!-- 1. Halaman Profil Kelurahan & Struktur (Admin) -->
                            <a href="{{ route('admin.profil') }}" 
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-sky-50 text-slate-700 hover:text-sky-800 transition group {{ request()->routeIs('admin.profil*') ? 'bg-sky-50 text-sky-800 font-bold border border-sky-200/60' : '' }}">
                                <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center text-xs group-hover:scale-105 group-hover:bg-sky-600 group-hover:text-white transition">
                                    <i class="fa-solid fa-landmark"></i>
                                </span>
                                <div class="flex-1 min-w-0 text-left">
                                    <span class="text-xs font-bold block leading-tight">Profil Kelurahan</span>
                                    <span class="text-[10.5px] text-slate-400 block truncate">Sambutan, visi-misi & staf</span>
                                </div>
                                <i class="fa-solid fa-arrow-right text-[10px] text-slate-300 group-hover:text-sky-600 group-hover:translate-x-0.5 transition"></i>
                            </a>

                            <!-- 2. Halaman Profil Akun Pegawai (Profil Saya) -->
                            <a href="{{ route('admin.profile') }}" 
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-indigo-50 text-slate-700 hover:text-indigo-800 transition group {{ request()->routeIs('admin.profile*') ? 'bg-indigo-50 text-indigo-800 font-bold border border-indigo-200/60' : '' }}">
                                <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs group-hover:scale-105 group-hover:bg-indigo-600 group-hover:text-white transition">
                                    <i class="fa-solid fa-user-gear"></i>
                                </span>
                                <div class="flex-1 min-w-0 text-left">
                                    <span class="text-xs font-bold block leading-tight">Profil Akun Saya</span>
                                    <span class="text-[10.5px] text-slate-400 block truncate">Pengaturan akun dan kata sandi</span>
                                </div>
                                <i class="fa-solid fa-arrow-right text-[10px] text-slate-300 group-hover:text-indigo-600 group-hover:translate-x-0.5 transition"></i>
                            </a>

                            <!-- 3. Pintasan Portal Publik -->
                            <a href="{{ route('home') }}" target="_blank" 
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 transition group">
                                <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs group-hover:scale-105 group-hover:bg-emerald-600 group-hover:text-white transition">
                                    <i class="fa-solid fa-globe"></i>
                                </span>
                                <div class="flex-1 min-w-0 text-left">
                                    <span class="text-xs font-bold block leading-tight">Lihat Website Publik</span>
                                    <span class="text-[10.5px] text-slate-400 block truncate">Buka portal utama warga</span>
                                </div>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-slate-300 group-hover:text-emerald-600 transition"></i>
                            </a>

                        </div>

                        <!-- Divider & Logout -->
                        <div class="pt-1.5 mt-1 border-t border-slate-100 px-2">
                            <form action="{{ route('logout') }}" method="POST" data-confirm="Apakah Anda yakin ingin keluar dari Panel Administrator?" data-confirm-title="Keluar Panel Admin" data-confirm-type="warning" data-confirm-ok="Ya, Keluar">
                                @csrf
                                <button type="submit" 
                                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 hover:text-rose-700 transition">
                                    <i class="fa-solid fa-right-from-bracket text-xs"></i>
                                    <span>Keluar dari Panel Admin</span>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>

            </div>

        </header>

        <!-- MAIN SCROLLABLE CONTENT AREA -->
        <main class="flex-1 overflow-y-auto p-3.5 sm:p-6 lg:p-8 bg-slate-100 min-w-0">
            
            <!-- REUSABLE FLASH NOTIFICATION & INTERACTIVE ALERT / CONFIRM -->
            @include('partials.alerts', ['alertWrapperClass' => 'mb-6'])

            <!-- KONTEN DINAMIS HALAMAN -->
            @yield('content')

            <!-- MINIMAL ADMIN FOOTER -->
            <footer class="mt-12 pt-6 border-t border-slate-200/80 text-center text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <p>© {{ date('Y') }} Kantor Pemerintah Kelurahan Palanro. Seluruh hak cipta dilindungi. &bull; <a href="{{ route('developer') }}" class="hover:text-sky-600 transition">Powered by <span class="font-semibold text-slate-600">KKN Universitas Dipa Makassar 2026</span></a></p>
                <p class="text-[11px] text-slate-400">Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan</p>
            </footer>

        </main>

    </div>

    <!-- MODAL EDIT ADMIN PROFILE & NAMA -->
    <div id="modal-edit-admin" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="relative bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-100 transition-all">
            <!-- Header Modal -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-sky-500 to-blue-600 text-white flex items-center justify-center shadow-md shadow-sky-500/20">
                        <i class="fa-solid fa-user-pen text-base"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-800">Edit Profil & Nama Admin</h3>
                        <p class="text-xs text-slate-500">Perbarui identitas Lurah dan pengelola portal</p>
                    </div>
                </div>
                <button type="button" onclick="tutupModalEditAdmin()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 flex items-center justify-center transition">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Form Edit Admin -->
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                
                <!-- Avatar Preview & Upload -->
                <div class="flex items-center gap-4 p-3.5 bg-slate-50 rounded-2xl border border-slate-100">
                    <div class="relative flex-shrink-0">
                        <img id="preview-foto-admin-modal" 
                            src="{{ asset('images/lurah.jpg') }}?v={{ file_exists(public_path('images/lurah.jpg')) ? filemtime(public_path('images/lurah.jpg')) : 1 }}" 
                            alt="Foto Admin / Lurah" 
                            class="w-16 h-16 rounded-2xl object-cover ring-2 ring-sky-500/40 shadow-sm"
                            onerror="this.src='https://ui-avatars.com/api/?name=Lurah+Palanro&background=0284c7&color=fff'">
                    </div>
                    <div class="flex-1 min-w-0">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Foto Profil / Lurah</label>
                        <input type="file" name="foto" id="foto-admin-input" accept="image/*" onchange="previewFotoAdmin(this)"
                            class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-700 hover:file:bg-sky-200 cursor-pointer">
                        <p class="text-[10.5px] text-slate-400 mt-1">Format JPG/PNG/WebP, maksimal 3MB</p>
                    </div>
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Nama Lengkap Lurah / Admin <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-user-tie text-xs"></i>
                        </span>
                        <input type="text" name="nama" required 
                            value="{{ Auth::user()?->nama ?? 'Khaerul Ihwan' }}" 
                            placeholder="Contoh: Khaerul Ihwan, S.Kom., M.AP"
                            class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent transition">
                    </div>
                    <p class="text-[10.5px] text-slate-400 mt-1">Nama ini akan otomatis sinkron pada Sambutan Beranda & Bagan Struktur Organisasi.</p>
                </div>

                <!-- Email Admin -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Email Akun Admin <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-envelope text-xs"></i>
                        </span>
                        <input type="email" name="email" required 
                            value="{{ Auth::user()?->email ?? 'admin@kelpalanro.id' }}" 
                            placeholder="admin@kelpalanro.id"
                            class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent transition">
                    </div>
                </div>

                <!-- Password Baru (Opsional) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Password Baru <span class="text-slate-400 font-normal">(Kosongkan jika tidak ingin mengubah)</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-lock text-xs"></i>
                        </span>
                        <input type="password" name="password" id="input-password-admin-edit"
                            placeholder="Minimal 6 karakter"
                            class="w-full pl-9 pr-10 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-transparent transition">
                        <button type="button" onclick="togglePasswordModalEditAdmin()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                            <i id="icon-eye-modal-admin" class="fa-solid fa-eye-slash text-xs"></i>
                        </button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" onclick="tutupModalEditAdmin()" 
                        class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 text-xs font-bold transition">
                        Batal
                    </button>
                    <button type="submit" 
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-xs font-bold shadow-md shadow-sky-500/20 transition flex items-center gap-2">
                        <i class="fa-solid fa-check"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC SIDEBAR TOGGLE & UTILITIES -->
    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            
            if (sidebar && backdrop) {
                const isOpen = !sidebar.classList.contains('-translate-x-full');
                if (isOpen) {
                    sidebar.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                } else {
                    sidebar.classList.remove('-translate-x-full');
                    backdrop.classList.remove('hidden');
                }
            }
        }

        function toggleAdminNotificationMenu(e) {
            e.stopPropagation();
            const notifDropdown = document.getElementById('admin-notification-dropdown');
            const notifTrigger = document.getElementById('admin-notification-trigger');
            const profileDropdown = document.getElementById('admin-profile-dropdown');
            const profileTrigger = document.getElementById('admin-profile-trigger');

            // Tutup dropdown profil jika sedang terbuka
            if (profileDropdown && !profileDropdown.classList.contains('hidden')) {
                profileDropdown.classList.add('hidden');
                if (profileTrigger) profileTrigger.setAttribute('aria-expanded', 'false');
            }

            if (notifDropdown) {
                const isHidden = notifDropdown.classList.contains('hidden');
                if (isHidden) {
                    notifDropdown.classList.remove('hidden');
                    if (notifTrigger) {
                        notifTrigger.setAttribute('aria-expanded', 'true');
                        notifTrigger.classList.add('bg-sky-50', 'text-sky-600', 'border-sky-300');
                    }
                } else {
                    notifDropdown.classList.add('hidden');
                    if (notifTrigger) {
                        notifTrigger.setAttribute('aria-expanded', 'false');
                        notifTrigger.classList.remove('bg-sky-50', 'text-sky-600', 'border-sky-300');
                    }
                }
            }
        }

        function switchAdminNotifTab(type, e) {
            if (e) e.stopPropagation();
            const btnAll = document.getElementById('notif-tab-btn-all');
            const btnSurat = document.getElementById('notif-tab-btn-surat');
            const btnAduan = document.getElementById('notif-tab-btn-aduan');
            const itemsSurat = document.querySelectorAll('.notif-item-surat');
            const itemsAduan = document.querySelectorAll('.notif-item-aduan');
            const emptyState = document.getElementById('notif-empty-state');

            const inactiveClass = 'py-1 px-2 rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer text-[11px]';
            const activeClass = 'py-1 px-2 rounded-lg bg-white text-sky-700 shadow-2xs font-extrabold transition cursor-pointer text-[11px]';

            if (btnAll) btnAll.className = (type === 'all') ? activeClass : inactiveClass;
            if (btnSurat) btnSurat.className = (type === 'surat') ? activeClass : inactiveClass;
            if (btnAduan) btnAduan.className = (type === 'aduan') ? activeClass : inactiveClass;

            let visibleCount = 0;

            if (type === 'all') {
                itemsSurat.forEach(el => { el.style.display = ''; visibleCount++; });
                itemsAduan.forEach(el => { el.style.display = ''; visibleCount++; });
            } else if (type === 'surat') {
                itemsSurat.forEach(el => { el.style.display = ''; visibleCount++; });
                itemsAduan.forEach(el => { el.style.display = 'none'; });
            } else if (type === 'aduan') {
                itemsSurat.forEach(el => { el.style.display = 'none'; });
                itemsAduan.forEach(el => { el.style.display = ''; visibleCount++; });
            }

            if (emptyState) {
                if (visibleCount === 0) {
                    emptyState.classList.remove('hidden');
                } else {
                    emptyState.classList.add('hidden');
                }
            }
        }

        const ADMIN_NOTIF_READ_KEY = 'kelpalanro_admin_notif_read_v1';

        function getReadAdminNotifs() {
            try {
                const raw = localStorage.getItem(ADMIN_NOTIF_READ_KEY);
                const parsed = raw ? JSON.parse(raw) : [];
                return Array.isArray(parsed) ? parsed : [];
            } catch (err) {
                return [];
            }
        }

        function saveReadAdminNotifs(list) {
            try {
                localStorage.setItem(ADMIN_NOTIF_READ_KEY, JSON.stringify(list.slice(-100)));
            } catch (err) {}
        }

        function markAdminNotifRead(key) {
            if (!key) return;
            const list = getReadAdminNotifs();
            if (!list.includes(key)) {
                list.push(key);
                saveReadAdminNotifs(list);
            }
            applyAdminNotifReadState();
        }

        function markAllAdminNotifRead(e) {
            if (e) e.stopPropagation();
            const list = getReadAdminNotifs();
            document.querySelectorAll('.notif-item[data-notif-key]').forEach(el => {
                const key = el.getAttribute('data-notif-key');
                if (key && !list.includes(key)) {
                    list.push(key);
                }
            });
            saveReadAdminNotifs(list);
            applyAdminNotifReadState();
        }

        function applyAdminNotifReadState() {
            const readList = getReadAdminNotifs();
            let unreadPending = 0;

            document.querySelectorAll('.notif-item[data-notif-key]').forEach(el => {
                const key = el.getAttribute('data-notif-key');
                const isPending = el.getAttribute('data-notif-pending') === '1';
                const isRead = readList.includes(key);

                if (isRead) {
                    el.classList.add('opacity-60');
                } else {
                    el.classList.remove('opacity-60');
                    if (isPending) {
                        unreadPending++;
                    }
                }
            });

            const badge = document.getElementById('admin-notif-badge');
            if (badge) {
                if (unreadPending > 0) {
                    badge.textContent = unreadPending > 99 ? '99+' : String(unreadPending);
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            }

            const statusPill = document.getElementById('admin-notif-status-pill');
            if (statusPill) {
                if (unreadPending > 0) {
                    statusPill.textContent = `${unreadPending} Menunggu`;
                    statusPill.className = 'px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200 shadow-2xs';
                } else {
                    statusPill.textContent = 'Sudah Dibaca';
                    statusPill.className = 'px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs';
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const path = window.location.pathname || '';
            const suratMatch = path.match(/^\/admin\/layanan-surat\/([^/]+)$/);
            const aduanMatch = path.match(/^\/admin\/pengaduan-warga\/([^/]+)$/);
            if (suratMatch) {
                markAdminNotifRead('surat:' + decodeURIComponent(suratMatch[1]));
            } else if (aduanMatch) {
                markAdminNotifRead('aduan:' + decodeURIComponent(aduanMatch[1]));
            } else {
                applyAdminNotifReadState();
            }
        });

        function toggleAdminProfileMenu(e) {
            e.stopPropagation();
            const dropdown = document.getElementById('admin-profile-dropdown');
            const trigger = document.getElementById('admin-profile-trigger');
            const notifDropdown = document.getElementById('admin-notification-dropdown');
            const notifTrigger = document.getElementById('admin-notification-trigger');

            // Tutup dropdown notifikasi jika sedang terbuka
            if (notifDropdown && !notifDropdown.classList.contains('hidden')) {
                notifDropdown.classList.add('hidden');
                if (notifTrigger) {
                    notifTrigger.setAttribute('aria-expanded', 'false');
                    notifTrigger.classList.remove('bg-sky-50', 'text-sky-600', 'border-sky-300');
                }
            }

            if (dropdown) {
                const isHidden = dropdown.classList.contains('hidden');
                if (isHidden) {
                    dropdown.classList.remove('hidden');
                    if (trigger) trigger.setAttribute('aria-expanded', 'true');
                } else {
                    dropdown.classList.add('hidden');
                    if (trigger) trigger.setAttribute('aria-expanded', 'false');
                }
            }
        }

        function bukaModalEditAdmin() {
            const dropdown = document.getElementById('admin-profile-dropdown');
            if (dropdown) dropdown.classList.add('hidden');
            const modal = document.getElementById('modal-edit-admin');
            if (modal) {
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
        }

        function tutupModalEditAdmin() {
            const modal = document.getElementById('modal-edit-admin');
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        }

        function previewFotoAdmin(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('preview-foto-admin-modal');
                    if (preview) {
                        preview.src = e.target.result;
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function togglePasswordModalEditAdmin() {
            const input = document.getElementById('input-password-admin-edit');
            const icon = document.getElementById('icon-eye-modal-admin');
            if (input && icon) {
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            }
        }

        // Close modal on click outside content
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('modal-edit-admin');
            if (modal && !modal.classList.contains('hidden')) {
                if (e.target === modal) {
                    tutupModalEditAdmin();
                }
            }
        });

        // Close modal on Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                tutupModalEditAdmin();
            }
        });

        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('admin-profile-dropdown');
            const trigger = document.getElementById('admin-profile-trigger');
            if (dropdown && !dropdown.classList.contains('hidden')) {
                if (!dropdown.contains(e.target) && !trigger.contains(e.target)) {
                    dropdown.classList.add('hidden');
                    if (trigger) trigger.setAttribute('aria-expanded', 'false');
                }
            }

            const notifDropdown = document.getElementById('admin-notification-dropdown');
            const notifTrigger = document.getElementById('admin-notification-trigger');
            if (notifDropdown && !notifDropdown.classList.contains('hidden')) {
                if (!notifDropdown.contains(e.target) && !notifTrigger.contains(e.target)) {
                    notifDropdown.classList.add('hidden');
                    if (notifTrigger) {
                        notifTrigger.setAttribute('aria-expanded', 'false');
                        notifTrigger.classList.remove('bg-sky-50', 'text-sky-600', 'border-sky-300');
                    }
                }
            }
        });
    </script>

    @stack('scripts')
</body>
</html>

