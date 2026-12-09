@extends('layouts.main')

@section('title', 'Profil & Struktur Organisasi - Pemerintah Kelurahan Palanro')

@section('content')

    <!-- HERO HEADER HALAMAN PROFIL -->
    <section class="w-full bg-slate-50/70 py-12 sm:py-16 border-b border-slate-200 relative z-30 overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Breadcrumb -->
            <nav data-aos="fade-down" class="flex items-center space-x-2 text-xs font-semibold text-slate-500 mb-4">
                <a href="{{ route('home') }}" class="hover:text-sky-600 transition flex items-center">
                    <i class="fa-solid fa-house text-slate-400 mr-1.5"></i>
                    <span>Beranda</span>
                </a>
                <span><i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i></span>
                <span class="text-sky-700 font-bold">Profil Kelurahan</span>
            </nav>

            <div class="w-full">
                <div data-aos="fade-right" class="inline-flex items-center space-x-2 text-xs font-bold text-sky-800 uppercase tracking-wider bg-sky-100/90 px-3.5 py-1.5 rounded-full border border-sky-300 mb-4 shadow-2xs">
                    <i class="fa-solid fa-landmark text-sky-700 text-xs"></i>
                    <span>{{ $profilData['hero']['badge'] ?? 'Profil Resmi Pemerintah Kelurahan' }}</span>
                </div>
                <h1 data-aos="fade-up" data-aos-delay="100" class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                    {{ $profilData['hero']['judul'] ?? 'Mengenal Kelurahan Palanro & Tata Kelola Pelayanan' }}
                </h1>
                <p data-aos="fade-up" data-aos-delay="200" class="mt-4 text-sm sm:text-base text-slate-700 font-normal leading-relaxed">
                    {{ $profilData['hero']['sub_judul'] ?? 'Pusat pemerintahan Kecamatan Mallusetasi, Kabupaten Barru. Berkomitmen menghadirkan birokrasi yang melayani, transparan, terpadu, dan berorientasi pada kemaslahatan masyarakat.' }}
                </p>

                <!-- PENCARIAN CEPAT (KIRI) & TOMBOL OFFCANVAS AKSES CEPAT (KANAN) -->
                <div data-aos="fade-up" data-aos-delay="250" class="mt-6 w-full flex items-center gap-2 sm:gap-3 relative">
                    <div class="relative flex-1 min-w-0">
                        <div class="relative flex items-center p-1.5 bg-white border border-slate-200/90 rounded-2xl shadow-sm focus-within:border-sky-500 focus-within:ring-2 focus-within:ring-sky-100 transition h-11">
                            <div class="pl-3 sm:pl-3.5 pr-2 text-sky-600">
                                <i class="fa-solid fa-magnifying-glass text-sm"></i>
                            </div>
                            <input type="text" 
                                   id="profil-global-search" 
                                   oninput="handleProfilGlobalSearch(this.value)" 
                                   onfocus="handleProfilGlobalSearch(this.value)"
                                   placeholder="Cari pejabat, staf, visi misi, layanan surat, FAQ, wilayah, kontak..." 
                                   class="w-full text-xs sm:text-sm bg-transparent border-none text-slate-800 placeholder:text-slate-400 focus:outline-none font-medium">
                            <button type="button" 
                                    id="btn-clear-profil-search" 
                                    onclick="clearProfilGlobalSearch()" 
                                    class="hidden px-2.5 text-slate-400 hover:text-slate-600 text-xs transition">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>

                        <!-- Live Results Dropdown Popup -->
                        <div id="profil-search-dropdown" class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl border border-slate-200 shadow-xl z-50 overflow-hidden divide-y divide-slate-100 max-h-80 overflow-y-auto">
                            <!-- Konten saran pencarian dibuat dinamis via JavaScript -->
                        </div>
                    </div>

                    <!-- Tombol Buka Offcanvas Akses Cepat di Sebelah Kanan -->
                    <button type="button"
                            onclick="openAksesCepatOffcanvas()"
                            aria-controls="akses-cepat-offcanvas"
                            class="inline-flex items-center justify-center gap-2 px-3 sm:px-4 h-11 rounded-2xl bg-white border border-slate-200/90 hover:border-sky-300 hover:bg-sky-50/70 text-xs font-bold text-slate-700 hover:text-sky-700 shadow-sm transition cursor-pointer shrink-0 whitespace-nowrap">
                        <i class="fa-solid fa-bars-staggered text-sky-600"></i>
                        <span>Akses Cepat</span>
                        <span class="hidden sm:inline text-[10px] font-semibold text-sky-700 bg-sky-100 px-2 py-0.5 rounded-full">6 Bagian</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- OFFCANVAS AKSES CEPAT PROFIL -->
    <div id="akses-cepat-backdrop"
         onclick="closeAksesCepatOffcanvas()"
         class="fixed inset-0 bg-slate-900/45 backdrop-blur-xs z-[75] hidden opacity-0 transition-opacity duration-300"
         aria-hidden="true"></div>

    <aside id="akses-cepat-offcanvas"
           role="dialog"
           aria-modal="true"
           aria-labelledby="akses-cepat-title"
           class="fixed top-0 right-0 h-full w-80 max-w-[85vw] bg-white shadow-2xl border-l border-slate-200 z-[80] transform translate-x-full transition-transform duration-300 ease-out flex flex-col">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center border border-sky-200">
                    <i class="fa-solid fa-compass text-sm"></i>
                </div>
                <div>
                    <h3 id="akses-cepat-title" class="text-sm font-black text-slate-900 leading-tight">Akses Cepat</h3>
                    <p class="text-[11px] text-slate-500">Navigasi bagian profil kelurahan</p>
                </div>
            </div>
            <button type="button"
                    onclick="closeAksesCepatOffcanvas()"
                    aria-label="Tutup Akses Cepat"
                    class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-500 hover:text-rose-600 flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto p-4 space-y-2">
            <a href="#statistik-kelurahan" onclick="closeAksesCepatOffcanvas()" class="flex items-center justify-between p-3 rounded-2xl border border-slate-200/80 hover:border-sky-300 hover:bg-sky-50/70 transition group">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center group-hover:bg-sky-600 group-hover:text-white transition">
                        <i class="fa-solid fa-chart-pie text-xs"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">Data Statistik</span>
                        <span class="text-[10px] text-slate-500">Monografi &amp; kependudukan</span>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-sky-600"></i>
            </a>

            <a href="#sambutan" onclick="closeAksesCepatOffcanvas()" class="flex items-center justify-between p-3 rounded-2xl border border-slate-200/80 hover:border-sky-300 hover:bg-sky-50/70 transition group">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition">
                        <i class="fa-solid fa-crown text-xs"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">Sambutan Lurah</span>
                        <span class="text-[10px] text-slate-500">Profil &amp; amanat pimpinan</span>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-sky-600"></i>
            </a>

            <a href="#visi-misi" onclick="closeAksesCepatOffcanvas()" class="flex items-center justify-between p-3 rounded-2xl border border-slate-200/80 hover:border-sky-300 hover:bg-sky-50/70 transition group">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition">
                        <i class="fa-solid fa-bullseye text-xs"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">Visi &amp; Misi</span>
                        <span class="text-[10px] text-slate-500">Arah pembangunan &amp; sejarah</span>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-sky-600"></i>
            </a>

            <a href="#struktur" onclick="closeAksesCepatOffcanvas()" class="flex items-center justify-between p-3 rounded-2xl border border-slate-200/80 hover:border-sky-300 hover:bg-sky-50/70 transition group">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition">
                        <i class="fa-solid fa-sitemap text-xs"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">Bagan Pejabat &amp; Staf</span>
                        <span class="text-[10px] text-slate-500">Struktur organisasi &amp; RT/RW</span>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-sky-600"></i>
            </a>

            <a href="#faq" onclick="closeAksesCepatOffcanvas()" class="flex items-center justify-between p-3 rounded-2xl border border-slate-200/80 hover:border-sky-300 hover:bg-sky-50/70 transition group">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center group-hover:bg-rose-600 group-hover:text-white transition">
                        <i class="fa-regular fa-circle-question text-xs"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">FAQ Tanya Jawab</span>
                        <span class="text-[10px] text-slate-500">Pertanyaan seputar layanan</span>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-sky-600"></i>
            </a>

            <a href="#geografis" onclick="closeAksesCepatOffcanvas()" class="flex items-center justify-between p-3 rounded-2xl border border-slate-200/80 hover:border-sky-300 hover:bg-sky-50/70 transition group">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center group-hover:bg-cyan-600 group-hover:text-white transition">
                        <i class="fa-solid fa-map-location-dot text-xs"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">Lokasi &amp; Peta</span>
                        <span class="text-[10px] text-slate-500">Alamat kantor &amp; geografis</span>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 group-hover:text-sky-600"></i>
            </a>
        </nav>
    </aside>

    <!-- SECTION 1: PROFIL PAK LURAH & KATA SAMBUTAN RESMI -->
    <section id="sambutan" class="py-16 sm:py-20 bg-slate-50/50 border-b border-slate-200 relative overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <!-- Section Head / Intro Badge -->
            <div class="text-center max-w-3xl mx-auto mb-10" data-aos="fade-down">
                <div class="inline-flex items-center space-x-2 text-xs font-extrabold text-sky-800 uppercase tracking-wider bg-sky-100/90 px-4 py-1.5 rounded-full border border-sky-300 mb-3 shadow-2xs">
                    <i class="fa-solid fa-crown text-sky-700 text-xs"></i>
                    <span>{{ $profilData['sambutan']['badge'] ?? 'Amanat Pimpinan Wilayah' }}</span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    {{ $profilData['sambutan']['judul'] ?? 'Melayani dengan Ketulusan, Memajukan Palanro Bersama Warga' }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2.5 max-w-2xl mx-auto leading-relaxed">
                    {{ $profilData['sambutan']['sub_judul'] ?? 'Komitmen integritas birokrasi, transformasi persuratan mandiri bebas calo, dan kebersamaan membangun 4 Lingkungan Kelurahan Palanro.' }}
                </p>

                <!-- Cultural Philosophy Bar (Falsafah Budaya) -->
                @if(!empty($profilData['sambutan']['falsafah_teks']))
                    <div class="mt-4 inline-flex flex-wrap items-center justify-center gap-2 px-4 py-2 bg-gradient-to-r from-amber-50/90 via-white to-sky-50/90 rounded-2xl border border-amber-200/90 shadow-2xs text-left">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-black text-amber-900 uppercase tracking-wider bg-amber-100/90 px-2.5 py-0.5 rounded-lg border border-amber-300">
                            <i class="fa-solid fa-landmark-dome text-amber-700"></i> {{ $profilData['sambutan']['falsafah_label'] ?? 'Falsafah Bugis Barru' }}
                        </span>
                        <span class="text-xs sm:text-sm font-bold text-slate-800 italic">
                            {{ $profilData['sambutan']['falsafah_teks'] }}
                        </span>
                        @if(!empty($profilData['sambutan']['falsafah_arti']))
                            <span class="text-[11px] text-slate-500 font-medium hidden md:inline">
                                {{ $profilData['sambutan']['falsafah_arti'] }}
                            </span>
                        @endif
                    </div>
                @endif
            </div>

            <!-- ============================================================== -->
            <!-- 5 KARTU INDIKATOR MONOGRAFI & STATISTIK RESMI KELURAHAN PALANRO -->
            <!-- ============================================================== -->
            <div id="statistik-kelurahan" class="mb-10 sm:mb-12" data-aos="fade-up" data-aos-duration="700">
                <div class="bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-7 shadow-xs">
                    
                    <!-- Header Section Statistik -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 mb-5 border-b border-slate-100 gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center text-lg shadow-2xs shrink-0">
                                <i class="fa-solid fa-chart-pie"></i>
                            </div>
                            <div>
                                <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                                    <span>Statistik Kuantitatif & Monografi Wilayah</span>
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Indikator resmi monografi kependudukan, wilayah administratif, serta sarana ibadah dan fasilitas publik Kelurahan Palanro
                                </p>
                            </div>
                        </div>
                        <div class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-800 bg-sky-50 px-3.5 py-1.5 rounded-xl border border-sky-200 shrink-0 self-start sm:self-auto">
                            <i class="fa-solid fa-check text-xs text-sky-600"></i>
                            <span>Data Resmi Terverifikasi</span>
                        </div>
                    </div>

                    <!-- Grid 5 Indikator Statistik (Jelas, Besar, & Lengkap) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 sm:gap-4">
                        
                        <!-- 1. Jumlah Penduduk -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-sky-50/70 border border-sky-200/80 hover:bg-sky-50/90 transition flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <div class="w-11 h-11 rounded-xl bg-sky-600 text-white flex items-center justify-center text-lg shadow-xs group-hover:scale-105 transition">
                                        <i class="fa-solid fa-users"></i>
                                    </div>
                                    <span class="text-[10px] font-black text-sky-700 uppercase tracking-wider bg-sky-100 px-2 py-0.5 rounded-md border border-sky-200">
                                        Demografi
                                    </span>
                                </div>
                                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">
                                    Jumlah Penduduk
                                </span>
                                <div class="text-xl sm:text-2xl font-black text-slate-900 leading-tight mt-1 mb-1 tracking-tight">
                                    {{ $profilData['sambutan']['stat_penduduk'] ?? '5.421+ Jiwa' }}
                                </div>
                            </div>
                            <div class="pt-2 mt-2 border-t border-sky-200/60 text-[11px] font-medium text-slate-600">
                                {{ $profilData['sambutan']['stat_penduduk_sub'] ?? 'Total Penduduk Terdata' }}
                            </div>
                        </div>

                        <!-- 2. Kepala Keluarga (KK) -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-emerald-50/70 border border-emerald-200/80 hover:bg-emerald-50/90 transition flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <div class="w-11 h-11 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-lg shadow-xs group-hover:scale-105 transition">
                                        <i class="fa-solid fa-people-roof"></i>
                                    </div>
                                    <span class="text-[10px] font-black text-emerald-700 uppercase tracking-wider bg-emerald-100 px-2 py-0.5 rounded-md border border-emerald-200">
                                        Keluarga
                                    </span>
                                </div>
                                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">
                                    Kepala Keluarga (KK)
                                </span>
                                <div class="text-xl sm:text-2xl font-black text-slate-900 leading-tight mt-1 mb-1 tracking-tight">
                                    {{ $profilData['sambutan']['stat_kk'] ?? '1.385+ KK' }}
                                </div>
                            </div>
                            <div class="pt-2 mt-2 border-t border-emerald-200/60 text-[11px] font-medium text-slate-600">
                                {{ $profilData['sambutan']['stat_kk_sub'] ?? 'Kepala Keluarga Terdaftar' }}
                            </div>
                        </div>

                        <!-- 3. Luas Wilayah -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-amber-50/70 border border-amber-200/80 hover:bg-amber-50/90 transition flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <div class="w-11 h-11 rounded-xl bg-amber-600 text-white flex items-center justify-center text-lg shadow-xs group-hover:scale-105 transition">
                                        <i class="fa-solid fa-map-location-dot"></i>
                                    </div>
                                    <span class="text-[10px] font-black text-amber-700 uppercase tracking-wider bg-amber-100 px-2 py-0.5 rounded-md border border-amber-200">
                                        Geografis
                                    </span>
                                </div>
                                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">
                                    Luas Wilayah
                                </span>
                                <div class="text-xl sm:text-2xl font-black text-slate-900 leading-tight mt-1 mb-1 tracking-tight">
                                    {{ $profilData['sambutan']['stat_luas'] ?? '8,45 km²' }}
                                </div>
                            </div>
                            <div class="pt-2 mt-2 border-t border-amber-200/60 text-[11px] font-medium text-slate-600">
                                {{ $profilData['sambutan']['stat_luas_sub'] ?? 'Luas Wilayah Administratif' }}
                            </div>
                        </div>

                        <!-- 4. Lingkungan & RT -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-indigo-50/70 border border-indigo-200/80 hover:bg-indigo-50/90 transition flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <div class="w-11 h-11 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-lg shadow-xs group-hover:scale-105 transition">
                                        <i class="fa-solid fa-city"></i>
                                    </div>
                                    <span class="text-[10px] font-black text-indigo-700 uppercase tracking-wider bg-indigo-100 px-2 py-0.5 rounded-md border border-indigo-200">
                                        Administratif
                                    </span>
                                </div>
                                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">
                                    Lingkungan & RT
                                </span>
                                <div class="text-lg sm:text-xl font-black text-slate-900 leading-tight mt-1 mb-1 tracking-tight">
                                    {{ $profilData['sambutan']['stat_lingkungan'] ?? '4 Lingkungan / 14 RT' }}
                                </div>
                            </div>
                            <div class="pt-2 mt-2 border-t border-indigo-200/60 text-[11px] font-medium text-slate-600 truncate" title="{{ $profilData['sambutan']['stat_lingkungan_sub'] ?? 'Palanro Utara, Selatan, Pekkae, Madello' }}">
                                {{ $profilData['sambutan']['stat_lingkungan_sub'] ?? 'Palanro Utara, Selatan, Pekkae, Madello' }}
                            </div>
                        </div>

                        <!-- 5. Sarana Ibadah & Fasilitas Publik -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-rose-50/70 border border-rose-200/80 hover:bg-rose-50/90 transition flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <div class="w-11 h-11 rounded-xl bg-rose-600 text-white flex items-center justify-center text-lg shadow-xs group-hover:scale-105 transition">
                                        <i class="fa-solid fa-mosque"></i>
                                    </div>
                                    <span class="text-[10px] font-black text-rose-700 uppercase tracking-wider bg-rose-100 px-2 py-0.5 rounded-md border border-rose-200">
                                        Fasilitas
                                    </span>
                                </div>
                                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">
                                    Sarana & Fasilitas
                                </span>
                                <div class="text-base sm:text-lg font-black text-slate-900 leading-tight mt-1 mb-1 tracking-tight">
                                    {{ $profilData['sambutan']['stat_fasilitas'] ?? '7 Sarana Ibadah & 5 Posyandu' }}
                                </div>
                            </div>
                            <div class="pt-2 mt-2 border-t border-rose-200/60 text-[11px] font-medium text-slate-600">
                                {{ $profilData['sambutan']['stat_fasilitas_sub'] ?? 'Fasilitas Sosial Kemasyarakatan' }}
                            </div>
                        </div>

                    </div>

                    @php
                        $mStats = $statistikSains['monografi'] ?? [];
                        $wStats = $statistikSains['warga'] ?? [];
                        $uStats = $wStats['usia'] ?? [];
                        $lStats = $statistikSains['layanan'] ?? [];
                    @endphp

                    <!-- Sub-section: Ringkasan Statistik Kependudukan & Layanan -->
                    <div class="mt-6 pt-6 border-t border-slate-100 space-y-5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h4 class="text-sm sm:text-base font-black text-slate-900 flex items-center gap-2">
                                    <i class="fa-solid fa-chart-line text-sky-600"></i>
                                    <span>Ringkasan Statistik Kependudukan &amp; Layanan</span>
                                </h4>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Rekapitulasi indikator wilayah, demografi warga terdaftar, serta capaian pelayanan publik Kelurahan Palanro
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-sky-700 bg-sky-50 px-3 py-1 rounded-xl border border-sky-200 shrink-0 self-start sm:self-auto">
                                <i class="fa-solid fa-users text-[10px]"></i>
                                <span>{{ number_format($wStats['total'] ?? 0, 0, ',', '.') }} Warga Terdata</span>
                            </span>
                        </div>

                        <!-- 4 Kartu Indikator Kepadatan & Rata-rata Wilayah -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            <div class="p-4 rounded-2xl bg-slate-50/90 border border-slate-200/80">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-sky-700">Kepadatan Penduduk</div>
                                <div class="text-lg sm:text-xl font-black text-slate-900 mt-1">
                                    {{ number_format($mStats['kepadatan_penduduk'] ?? 0, 2, ',', '.') }} <span class="text-xs font-bold text-slate-500">jiwa/km&sup2;</span>
                                </div>
                                <div class="mt-2 pt-2 border-t border-slate-200/70 text-[11px] text-slate-500">
                                    Dari luas wilayah {{ number_format($mStats['luas'] ?? 0, 2, ',', '.') }} km&sup2;
                                </div>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50/90 border border-slate-200/80">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Rata-rata Anggota KK</div>
                                <div class="text-lg sm:text-xl font-black text-slate-900 mt-1">
                                    {{ number_format($mStats['rata_jiwa_per_kk'] ?? 0, 2, ',', '.') }} <span class="text-xs font-bold text-slate-500">jiwa/KK</span>
                                </div>
                                <div class="mt-2 pt-2 border-t border-slate-200/70 text-[11px] text-slate-500">
                                    Dari {{ number_format($mStats['kk'] ?? 0, 0, ',', '.') }} kepala keluarga
                                </div>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50/90 border border-slate-200/80">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Rata-rata Penduduk per RT</div>
                                <div class="text-lg sm:text-xl font-black text-slate-900 mt-1">
                                    {{ number_format($mStats['rata_jiwa_per_rt'] ?? 0, 2, ',', '.') }} <span class="text-xs font-bold text-slate-500">jiwa/RT</span>
                                </div>
                                <div class="mt-2 pt-2 border-t border-slate-200/70 text-[11px] text-slate-500">
                                    Tersebar di {{ $mStats['rt'] ?? 14 }} wilayah RT
                                </div>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50/90 border border-slate-200/80">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-indigo-700">Rata-rata RT per Lingkungan</div>
                                <div class="text-lg sm:text-xl font-black text-slate-900 mt-1">
                                    {{ number_format($mStats['rata_rt_per_lingkungan'] ?? 0, 2, ',', '.') }} <span class="text-xs font-bold text-slate-500">RT/Lingk.</span>
                                </div>
                                <div class="mt-2 pt-2 border-t border-slate-200/70 text-[11px] text-slate-500">
                                    Pada {{ $mStats['lingkungan'] ?? 4 }} lingkungan aktif
                                </div>
                            </div>
                        </div>

                        <!-- 2 Kolom: Statistik Usia & Rasio Demografi / Kinerja Layanan -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                            
                            <!-- Panel Kiri: Statistik Usia Warga -->
                            <div class="p-4 sm:p-5 rounded-2xl bg-sky-50/40 border border-sky-200/70">
                                <div class="flex items-center justify-between mb-3">
                                    <h5 class="text-xs sm:text-sm font-extrabold text-slate-900 flex items-center gap-2">
                                        <i class="fa-solid fa-chart-column text-sky-600"></i>
                                        <span>Statistik Usia Warga Terdaftar</span>
                                    </h5>
                                    <span class="text-[10px] font-bold text-sky-700 bg-white px-2.5 py-0.5 rounded-full border border-sky-200">
                                        {{ $uStats['n'] ?? 0 }} data usia
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mb-4">
                                    <div class="bg-white p-2.5 rounded-xl border border-slate-200/80 text-center">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Rata-rata</span>
                                        <span class="text-base font-black text-slate-900">{{ number_format($uStats['mean'] ?? 0, 1, ',', '.') }}</span>
                                        <span class="text-[10px] text-slate-500 block">tahun</span>
                                    </div>
                                    <div class="bg-white p-2.5 rounded-xl border border-slate-200/80 text-center">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Nilai Tengah</span>
                                        <span class="text-base font-black text-slate-900">{{ number_format($uStats['median'] ?? 0, 1, ',', '.') }}</span>
                                        <span class="text-[10px] text-slate-500 block">tahun</span>
                                    </div>
                                    <div class="bg-white p-2.5 rounded-xl border border-slate-200/80 text-center">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Simpangan Baku</span>
                                        <span class="text-base font-black text-slate-900">{{ number_format($uStats['std_dev'] ?? 0, 2, ',', '.') }}</span>
                                        <span class="text-[10px] text-slate-500 block">sebaran</span>
                                    </div>
                                    <div class="bg-white p-2.5 rounded-xl border border-slate-200/80 text-center">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Rentang Usia</span>
                                        <span class="text-base font-black text-slate-900">{{ $uStats['range'] ?? 0 }}</span>
                                        <span class="text-[10px] text-slate-500 block">{{ $uStats['min'] ?? 0 }}&ndash;{{ $uStats['max'] ?? 0 }} th</span>
                                    </div>
                                </div>

                                <!-- Distribusi Kelompok Usia -->
                                <div class="space-y-2.5 text-xs">
                                    <div>
                                        <div class="flex justify-between font-semibold text-slate-700 mb-1">
                                            <span>Anak &amp; Remaja (Di bawah 18 tahun)</span>
                                            <span>{{ $uStats['anak'] ?? 0 }} jiwa ({{ number_format($uStats['persen_anak'] ?? 0, 1, ',', '.') }}%)</span>
                                        </div>
                                        <div class="w-full h-2 bg-white rounded-full overflow-hidden border border-slate-200/70">
                                            <div class="h-full bg-sky-500 rounded-full" style="width: {{ min(100, $uStats['persen_anak'] ?? 0) }}%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between font-semibold text-slate-700 mb-1">
                                            <span>Usia Produktif (18&ndash;59 tahun)</span>
                                            <span>{{ $uStats['produktif'] ?? 0 }} jiwa ({{ number_format($uStats['persen_produktif'] ?? 0, 1, ',', '.') }}%)</span>
                                        </div>
                                        <div class="w-full h-2 bg-white rounded-full overflow-hidden border border-slate-200/70">
                                            <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(100, $uStats['persen_produktif'] ?? 0) }}%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between font-semibold text-slate-700 mb-1">
                                            <span>Lanjut Usia (60 tahun ke atas)</span>
                                            <span>{{ $uStats['lansia'] ?? 0 }} jiwa ({{ number_format($uStats['persen_lansia'] ?? 0, 1, ',', '.') }}%)</span>
                                        </div>
                                        <div class="w-full h-2 bg-white rounded-full overflow-hidden border border-slate-200/70">
                                            <div class="h-full bg-amber-500 rounded-full" style="width: {{ min(100, $uStats['persen_lansia'] ?? 0) }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Panel Kanan: Rasio Gender & Kinerja Layanan Publik -->
                            <div class="p-4 sm:p-5 rounded-2xl bg-emerald-50/40 border border-emerald-200/70 flex flex-col justify-between gap-4">
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <h5 class="text-xs sm:text-sm font-extrabold text-slate-900 flex items-center gap-2">
                                            <i class="fa-solid fa-scale-balanced text-emerald-600"></i>
                                            <span>Rasio Gender &amp; Kinerja Layanan Publik</span>
                                        </h5>
                                        <span class="text-[10px] font-bold text-emerald-700 bg-white px-2.5 py-0.5 rounded-full border border-emerald-200">
                                            Rasio Gender: {{ number_format($wStats['sex_ratio'] ?? 0, 1, ',', '.') }}
                                        </span>
                                    </div>

                                    <!-- Proporsi Gender & Verifikasi -->
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 mb-4">
                                        <div class="bg-white p-2.5 rounded-xl border border-slate-200/80 text-center">
                                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Laki-laki</span>
                                            <span class="text-base font-black text-sky-700">{{ $wStats['laki_laki'] ?? 0 }}</span>
                                            <span class="text-[10px] text-slate-500 block">{{ number_format($wStats['persen_laki'] ?? 0, 1, ',', '.') }}%</span>
                                        </div>
                                        <div class="bg-white p-2.5 rounded-xl border border-slate-200/80 text-center">
                                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Perempuan</span>
                                            <span class="text-base font-black text-rose-600">{{ $wStats['perempuan'] ?? 0 }}</span>
                                            <span class="text-[10px] text-slate-500 block">{{ number_format($wStats['persen_perempuan'] ?? 0, 1, ',', '.') }}%</span>
                                        </div>
                                        <div class="bg-white p-2.5 rounded-xl border border-slate-200/80 text-center">
                                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Terverifikasi</span>
                                            <span class="text-base font-black text-emerald-700">{{ $wStats['terverifikasi'] ?? 0 }}</span>
                                            <span class="text-[10px] text-slate-500 block">{{ number_format($wStats['persen_terverifikasi'] ?? 0, 1, ',', '.') }}%</span>
                                        </div>
                                    </div>

                                    <!-- Tingkat Penyelesaian Layanan -->
                                    <div class="space-y-2.5 text-xs">
                                        <div>
                                            <div class="flex justify-between font-semibold text-slate-700 mb-1">
                                                <span>Penyelesaian Surat ({{ $lStats['surat_selesai'] ?? 0 }} dari {{ $lStats['total_surat'] ?? 0 }})</span>
                                                <span>{{ number_format($lStats['persen_surat_selesai'] ?? 0, 1, ',', '.') }}%</span>
                                            </div>
                                            <div class="w-full h-2 bg-white rounded-full overflow-hidden border border-slate-200/70">
                                                <div class="h-full bg-emerald-600 rounded-full" style="width: {{ min(100, $lStats['persen_surat_selesai'] ?? 0) }}%"></div>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="flex justify-between font-semibold text-slate-700 mb-1">
                                                <span>Penyelesaian Pengaduan ({{ $lStats['pengaduan_selesai'] ?? 0 }} dari {{ $lStats['total_pengaduan'] ?? 0 }})</span>
                                                <span>{{ number_format($lStats['persen_pengaduan_selesai'] ?? 0, 1, ',', '.') }}%</span>
                                            </div>
                                            <div class="w-full h-2 bg-white rounded-full overflow-hidden border border-slate-200/70">
                                                <div class="h-full bg-indigo-600 rounded-full" style="width: {{ min(100, $lStats['persen_pengaduan_selesai'] ?? 0) }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if(!empty($lStats['top_jenis_surat']))
                                    <div class="pt-3 border-t border-emerald-200/60">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block mb-1.5">
                                            Top Permohonan Surat (Proporsi)
                                        </span>
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($lStats['top_jenis_surat'] as $item)
                                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold bg-white text-slate-700 px-2.5 py-1 rounded-lg border border-slate-200/80">
                                                    <span>{{ $item['jenis'] }}</span>
                                                    <span class="text-sky-700 font-bold">({{ $item['jumlah'] }} &bull; {{ number_format($item['persen'], 1, ',', '.') }}%)</span>
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- ============================================================== -->
                <!-- KOLOM KIRI: KARTU PROFIL LURAH & TRUST BADGES (4 Kolom)        -->
                <!-- ============================================================== -->
                <div class="lg:col-span-4 lg:sticky lg:top-24 space-y-5" data-aos="fade-right" data-aos-duration="700">
                    
                    <!-- Kartu Foto & Identitas Resmi -->
                    <div class="bg-white rounded-3xl border border-slate-200/90 p-5 shadow-sm text-center relative overflow-hidden group">
                        <!-- Top Accent Bar -->
                        <div class="h-2 w-full bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-600 absolute top-0 left-0 right-0"></div>

                        <!-- Status Aktif Melayani -->
                        <div class="flex items-center justify-between mt-1 mb-4">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                Pemerintah Kab. Barru
                            </span>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-sky-50 border border-sky-200 text-sky-700 text-[10px] font-bold">
                                <i class="fa-solid fa-check text-[10px] text-sky-600"></i>
                                <span>Aktif Melayani</span>
                            </div>
                        </div>

                        <!-- Foto Lurah Frame (3D Geser Kiri / Depan / Kanan) -->
                        <div id="lurah-3d-stage"
                             class="relative w-56 sm:w-64 aspect-[5/6] mx-auto select-none cursor-grab active:cursor-grabbing touch-pan-y"
                             style="perspective: 900px;"
                             title="Geser ke kiri atau kanan untuk memutar 3D">
                            <div id="lurah-3d-card"
                                 class="relative w-full h-full rounded-2xl bg-white border-2 border-sky-500/80 overflow-hidden shadow-sm will-change-transform"
                                 style="transform-style: preserve-3d; transition: transform 0.25s ease-out;">
                                @php
                                    $lurahAlt = ($profilData['sambutan']['nama'] ?? ($struktur['lurah']['name'] ?? 'Khaerul Ihwan, S.Kom., M.AP.')) . ' - Lurah Palanro';
                                @endphp
                                <img src="{{ asset('images/lurah-kiri.jpg') }}"
                                     alt="{{ $lurahAlt }} (Kiri)"
                                     draggable="false"
                                     data-lurah-pose="kiri"
                                     class="lurah-pose-img absolute inset-0 w-full h-full object-cover object-top pointer-events-none select-none opacity-0 transition-opacity duration-150">
                                <img src="{{ asset('images/lurah-depan.jpg') }}"
                                     alt="{{ $lurahAlt }} (Depan)"
                                     draggable="false"
                                     data-lurah-pose="depan"
                                     class="lurah-pose-img absolute inset-0 w-full h-full object-cover object-top pointer-events-none select-none opacity-100 transition-opacity duration-150">
                                <img src="{{ asset('images/lurah-kanan.jpg') }}"
                                     alt="{{ $lurahAlt }} (Kanan)"
                                     draggable="false"
                                     data-lurah-pose="kanan"
                                     class="lurah-pose-img absolute inset-0 w-full h-full object-cover object-top pointer-events-none select-none opacity-0 transition-opacity duration-150">

                                <!-- Petunjuk Geser 3D -->
                                <div class="absolute bottom-2 right-2 pointer-events-none inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-900/70 backdrop-blur-xs text-white text-[10px] font-bold border border-white/15">
                                    <i class="fa-solid fa-arrows-left-right text-[9px] text-sky-300"></i>
                                    <span>3D Geser</span>
                                </div>
                            </div>
                        </div>

                        <!-- Badge Jabatan Resmi -->
                        <div class="mt-3 bg-slate-900 text-white py-1.5 px-3 rounded-xl text-center border border-slate-800 shadow-2xs">
                            <span class="text-[10px] uppercase tracking-widest text-sky-300 font-bold block">Jabatan Resmi</span>
                            <span class="text-xs font-extrabold text-white">
                                {{ $profilData['sambutan']['jabatan'] ?? 'Kepala Kelurahan Palanro' }}
                            </span>
                        </div>

                        <!-- Identitas Nama & NIP -->
                        <div class="mt-4 pb-1">
                            <span class="inline-block text-[10px] font-black text-sky-800 uppercase tracking-widest bg-sky-50 px-3 py-0.5 rounded-full border border-sky-200 mb-1.5">
                                Pimpinan Wilayah
                            </span>
                            <h3 class="text-base sm:text-lg font-black text-slate-900 leading-snug">
                                {{ $profilData['sambutan']['nama'] ?? ($struktur['lurah']['name'] ?? 'Khaerul Ihwan, S.Kom., M.AP.') }}
                            </h3>
                            <p class="text-xs text-slate-500 font-medium mt-0.5">
                                NIP: {{ $profilData['sambutan']['nip'] ?? '197707242006041015' }}
                            </p>
                            <p class="text-[11px] text-slate-400 font-semibold mt-0.5">
                                {{ $profilData['sambutan']['jabatan'] ?? 'Kepala Kelurahan Palanro, Kec. Mallusetasi' }}
                            </p>
                        </div>

                        <!-- Quick Badge / Shortcut ke Monografi & Bebas Pungli -->
                        <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs gap-2">
                            <a href="#statistik-kelurahan" class="inline-flex items-center gap-1.5 text-[11px] font-bold text-sky-700 hover:text-sky-800 bg-sky-50 hover:bg-sky-100 px-3 py-1.5 rounded-xl border border-sky-200 transition">
                                <i class="fa-solid fa-chart-pie text-[10px] text-sky-600"></i>
                                <span>Lihat Monografi</span>
                            </a>
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1.5 rounded-xl border border-emerald-200">
                                <i class="fa-solid fa-shield-halved text-[10px] text-emerald-600"></i>
                                <span>Bebas Pungli</span>
                            </span>
                        </div>

                        <!-- Mini Direct Office Info -->
                        <div class="mt-3.5 p-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-left text-xs">
                            <div class="flex items-start gap-2 text-slate-600">
                                <i class="fa-solid fa-location-dot text-sky-600 text-xs mt-0.5 shrink-0"></i>
                                <span class="text-[11px] leading-snug">
                                    {{ $profilData['geografis']['alamat'] ?? 'Jl. Veteran No. 01, Palanro, Kec. Mallusetasi, Kab. Barru' }}
                                </span>
                            </div>
                            <div class="mt-2.5 pt-2 border-t border-slate-200/70 flex items-center justify-between text-[11px]">
                                <span class="text-slate-500 font-medium">Jam Pelayanan:</span>
                                <span class="font-bold text-slate-800">Senin - Jumat (07.30 - 16.00 WITA)</span>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ============================================================== -->
                <!-- KOLOM KANAN: TABS INTERAKTIF AMANAT & KOMITMEN (8 Kolom)       -->
                <!-- ============================================================== -->
                <div class="lg:col-span-8 space-y-6" data-aos="fade-left" data-aos-duration="750">
                    
                    <!-- KONTINER UTAMA PROFIL KELURAHAN (SATU KONTEN TERPADU) -->
                    <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-xs space-y-8">

                        <!-- ============================================================== -->
                        <!-- BAGIAN 1: NASKAH AMANAT SAMBUTAN UTAMA                         -->
                        <!-- ============================================================== -->
                        <div id="tab-sambutan-amanat" class="sambutan-tab-panel block">
                            <div class="flex items-center gap-2.5 mb-4">
                                <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-sm font-bold">
                                    <i class="fa-solid fa-scroll"></i>
                                </span>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Amanat Sambutan</h3>
                            </div>
                            
                            <!-- Hero Quote Card -->
                            <div class="relative p-5 sm:p-6 rounded-2xl bg-gradient-to-r from-sky-50 via-blue-50/40 to-indigo-50/30 border border-sky-100 shadow-2xs mb-6">
                                <div class="flex items-start gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-sky-600 text-white flex items-center justify-center shrink-0 shadow-xs text-base">
                                        <i class="fa-solid fa-quote-left"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs sm:text-sm font-semibold text-slate-800 italic leading-relaxed">
                                            "Teknologi digital adalah jembatan kemudahan, namun ketulusan mendengar dan melayani setiap tetes aspirasi warga Palanro adalah ruh sejati dari pengabdian kami."
                                        </p>
                                        <div class="mt-2.5 flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-sky-600"></span>
                                            <span class="text-[11px] font-extrabold text-sky-800 tracking-wider uppercase">
                                                {{ $profilData['sambutan']['nama'] ?? 'Khaerul Ihwan, S.Kom., M.AP.' }} — Lurah Palanro
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Paragraf Sambutan Lengkap & Humanis -->
                            @php
                                $teksRaw = trim($profilData['sambutan']['teks'] ?? '');
                                $isOldAiSlop = empty($teksRaw) || $teksRaw === 'Sambutan resmi lurah Palanro yang telah terhubung.';
                                
                                if (!$isOldAiSlop) {
                                    $paragraphs = array_filter(array_map('trim', explode("\n", $teksRaw)));
                                } else {
                                    $paragraphs = [
                                        "Assalamu’alaikum Warahmatullahi Wabarakatuh, Salam Sejahtera, dan Tabe’ Tapada Salama’ untuk seluruh warga masyarakat Kelurahan Palanro yang kami muliakan.",
                                        "Puji dan syukur senantiasa kita panjatkan ke hadirat Allah SWT, Tuhan Yang Maha Esa. Atas limpahan rahmat dan karunia-Nya, kita terus diberi kekuatan dan kesehatan dalam mengabdi dan membangun Kelurahan Palanro, gerbang kebanggaan di pesisir Kecamatan Mallusetasi, Kabupaten Barru.",
                                        "Kelurahan Palanro memiliki anugerah luar biasa—terbentang dari ketangguhan para nelayan pesisir Selat Makassar, geliat denyut ekonomi pasar sentral dan para pelaku UMKM, hingga persaudaraan erat yang terjalin di empat lingkungan kita: Palanro Utara, Palanro Selatan, Pekkae, dan Madello.",
                                        "Di era keterbukaan saat ini, kami bertekad memberikan pelayanan publik yang semakin ramah, transparan, dan tidak berbelit-belit. Melalui layanan website resmi ini, warga dapat mengurus permohonan surat kapan saja tanpa perantara calo, memantau tindak lanjut laporan aduan, dan memperoleh informasi kelurahan dengan mudah serta terbuka.",
                                        "Kami senantiasa memegang teguh falsafah luhur leluhur tanah Bugis Barru: \"Mali siparappe, rebba sipatokkong, malilu sipakainge\" (jika hanyut saling mengaitkan, jika rebah saling menegakkan, dan jika khilaf saling mengingatkan), serta nilai luhur \"Sipakatau, Sipakalebbi, Sipakainge\". Kemajuan Palanro bukanlah hasil kerja seorang lurah semata, melainkan buah dari sinergi, ketulusan gotong royong, dan kepedulian seluruh elemen masyarakat.",
                                        "Pintu kantor kami, saluran aduan kami, dan hati kami senantiasa terbuka menerima saran yang membangun. Seluruh layanan administrasi di Kelurahan Palanro adalah 100% Bebas Biaya (Gratis) dan bersih dari pungutan liar. Mari bersama kita wujudkan Palanro yang maju, tertib, sejahtera, dan bermartabat.",
                                        "Wassalamu’alaikum Warahmatullahi Wabarakatuh."
                                    ];
                                }
                            @endphp

                            <div class="space-y-4 text-xs sm:text-sm text-slate-700 leading-relaxed font-normal">
                                @foreach($paragraphs as $index => $par)
                                    @if($index === 0)
                                        <p class="font-semibold text-slate-900 border-l-3 border-sky-500 pl-3 italic bg-sky-50/50 py-1 rounded-r-lg">
                                            {{ $par }}
                                        </p>
                                    @elseif($loop->last)
                                        <p class="pt-2 font-semibold text-slate-800 italic">
                                            {{ $par }}
                                        </p>
                                    @else
                                        <p>{{ $par }}</p>
                                    @endif
                                @endforeach
                            </div>

                            <!-- Footer Legalitas & Tanda Tangan Resmi Digital -->
                            <div class="mt-8 pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50/80 p-4 sm:p-5 rounded-2xl border border-slate-200/70">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-12 h-12 rounded-xl bg-white border border-sky-200 text-sky-700 flex items-center justify-center font-bold text-xl shadow-2xs shrink-0">
                                        <i class="fa-solid fa-signature"></i>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Disahkan Oleh:</span>
                                        <h4 class="text-xs sm:text-sm font-extrabold text-slate-900 leading-tight">
                                            {{ $profilData['sambutan']['nama'] ?? 'Khaerul Ihwan, S.Kom., M.AP.' }}
                                        </h4>
                                        <p class="text-[11px] text-slate-500">
                                            {{ $profilData['sambutan']['jabatan'] ?? 'Kepala Kelurahan Palanro' }} • NIP. {{ $profilData['sambutan']['nip'] ?? '197707242006041015' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2.5 bg-white px-3.5 py-2 rounded-xl border border-sky-200/90 shadow-2xs">
                                    <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-sm font-bold border border-sky-100 shrink-0">
                                        <i class="fa-solid fa-stamp"></i>
                                    </div>
                                    <div>
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                            <i class="fa-solid fa-certificate text-[9px]"></i> Dokumen Publik Terverifikasi
                                        </span>
                                        <p class="text-[10px] font-bold text-slate-600 mt-0.5">Pemerintah Kelurahan Palanro</p>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- ============================================================== -->
                        <!-- TAB PANEL 4: 4 LINGKUNGAN & POTENSI MARITIM                    -->
                        <!-- ============================================================== -->
                        <div id="tab-sambutan-wilayah" class="sambutan-tab-panel block pt-8 border-t border-slate-200/80 space-y-4">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-sm font-bold">
                                    <i class="fa-solid fa-water"></i>
                                </span>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900">4 Lingkungan Palanro</h3>
                            </div>
                            
                            <div class="p-4 rounded-2xl bg-sky-50/70 border border-sky-200/80 mb-5 text-left">
                                <h3 class="text-sm font-extrabold text-sky-900 flex items-center gap-2">
                                    <i class="fa-solid fa-water text-sky-600"></i>
                                    {{ $profilData['wilayah']['judul'] ?? 'Karakteristik & Potensi 4 Lingkungan Kelurahan Palanro' }}
                                </h3>
                                <p class="text-xs text-slate-600 mt-1">
                                    {{ $profilData['wilayah']['deskripsi'] ?? 'Setiap lingkungan di Palanro memiliki keunikan sosial, letak geografis, serta kontribusi penting bagi pergerakan kemajuan wilayah.' }}
                                </p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Lingkungan 1: Palanro Utara -->
                                <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-2xs hover:border-sky-300 transition">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-bold">1</span>
                                        <h4 class="text-sm font-extrabold text-slate-900">{{ $profilData['wilayah']['lingkungan_1_nama'] ?? 'Lingkungan Palanro Utara' }}</h4>
                                    </div>
                                    <span class="inline-block text-[10px] font-bold text-sky-700 bg-sky-50 px-2.5 py-0.5 rounded border border-sky-200 mb-2">
                                        {{ $profilData['wilayah']['lingkungan_1_sub'] ?? 'Pesisir & Sentra Nelayan Selat Makassar' }}
                                    </span>
                                    <p class="text-xs text-slate-600 leading-relaxed">
                                        {{ $profilData['wilayah']['lingkungan_1_deskripsi'] ?? 'Kawasan bahari tangguh dengan dermaga perahu nelayan, budidaya tambak, serta aktivitas perikanan laut yang menopang kedaulatan pangan bahari Barru.' }}
                                    </p>
                                </div>

                                <!-- Lingkungan 2: Palanro Selatan -->
                                <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-2xs hover:border-amber-300 transition">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-bold">2</span>
                                        <h4 class="text-sm font-extrabold text-slate-900">{{ $profilData['wilayah']['lingkungan_2_nama'] ?? 'Lingkungan Palanro Selatan' }}</h4>
                                    </div>
                                    <span class="inline-block text-[10px] font-bold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded border border-amber-200 mb-2">
                                        {{ $profilData['wilayah']['lingkungan_2_sub'] ?? 'Jantung Perdagangan & Pasar Sentral' }}
                                    </span>
                                    <p class="text-xs text-slate-600 leading-relaxed">
                                        {{ $profilData['wilayah']['lingkungan_2_deskripsi'] ?? 'Denyut perekonomian utama yang dihuni oleh para pelaku UMKM, pedagang pasar tradisional Palanro, deretan pertokoan, serta perputaran komersial kecamatan.' }}
                                    </p>
                                </div>

                                <!-- Lingkungan 3: Pekkae -->
                                <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-2xs hover:border-indigo-300 transition">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold">3</span>
                                        <h4 class="text-sm font-extrabold text-slate-900">{{ $profilData['wilayah']['lingkungan_3_nama'] ?? 'Lingkungan Pekkae' }}</h4>
                                    </div>
                                    <span class="inline-block text-[10px] font-bold text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded border border-indigo-200 mb-2">
                                        {{ $profilData['wilayah']['lingkungan_3_sub'] ?? 'Koridor Mobilitas & Poros Trans-Sulawesi' }}
                                    </span>
                                    <p class="text-xs text-slate-600 leading-relaxed">
                                        {{ $profilData['wilayah']['lingkungan_3_deskripsi'] ?? 'Simpul transit transportasi antar-kabupaten, sentra layanan pendidikan, fasilitas rumah ibadah, serta keterhubungan cepat menuju pusat ibu kota kabupaten.' }}
                                    </p>
                                </div>

                                <!-- Lingkungan 4: Madello -->
                                <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-2xs hover:border-emerald-300 transition">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold">4</span>
                                        <h4 class="text-sm font-extrabold text-slate-900">{{ $profilData['wilayah']['lingkungan_4_nama'] ?? 'Lingkungan Madello' }}</h4>
                                    </div>
                                    <span class="inline-block text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded border border-emerald-200 mb-2">
                                        {{ $profilData['wilayah']['lingkungan_4_sub'] ?? 'Kawasan Hijau, Pertanian & Tambak' }}
                                    </span>
                                    <p class="text-xs text-slate-600 leading-relaxed">
                                        {{ $profilData['wilayah']['lingkungan_4_deskripsi'] ?? 'Membentang hamparan sawah produktif dan tambak ikan air payau, permukiman warga yang rukun, serta menjadi lumbung ketahanan pangan lokal yang asri.' }}
                                    </p>
                                </div>
                            </div>

                        </div>

                        <!-- ============================================================== -->
                        <!-- TAB PANEL 5: SEJARAH KELURAHAN PALANRO                         -->
                        <!-- ============================================================== -->
                        <div id="tab-sambutan-sejarah" class="sambutan-tab-panel block pt-8 border-t border-slate-200/80 space-y-5">
                            @php
                                $sejarahDefault = "Pada tahun 1993 Kelurahan Palanro mendapat pengakuan secara hukum dari Pemerintah Kabupaten Barru, sebagai Kelurahan yang berdiri sendiri dengan status sebagai KELURAHAN PERSIAPAN PALANRO dan sebagai Lurah pertama adalah MAMMA HUSAIN.\n\nPada tahun 1997 Kelurahan Palanro menjadi Kelurahan yang definitif dan MAMMA HUSAIN masih dipercayakan oleh Pemerintah Kabupaten Barru menjadi Lurah Palanro sampai tahun 1999.\n\nPada tahun 1999 Lurah Palanro MAMMA HUSAIN berakhir masa jabatannya dan digantikan oleh Lurah yang baru yaitu ANDI ACHMAD periode 1999 – 2010; Tahun 2010 Lurah Palanro yang kedua berakhir masa jabatannya dan digantikan oleh S. RIFATULLAH AKIL, S.STP, MM, sampai sekarang.";
                                $sejarahNarasi = $profilData['sejarah']['narasi'] ?? ($profil->sejarah ?? $sejarahDefault);
                            @endphp
                            <div class="p-5 sm:p-6 rounded-2xl bg-gradient-to-r from-emerald-50 via-teal-50/40 to-sky-50/30 border border-emerald-200/80 shadow-2xs">
                                <div class="flex items-start gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-xs text-base">
                                        <i class="fa-solid fa-landmark"></i>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700 block mb-0.5">Arsip Sejarah Pemerintahan</span>
                                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">
                                            {{ $profilData['sejarah']['judul'] ?? 'Sejarah Kelurahan Palanro' }}
                                        </h3>
                                        @if(!empty($profilData['sejarah']['sub_judul'] ?? null))
                                            <p class="text-xs text-slate-600 mt-0.5">{{ $profilData['sejarah']['sub_judul'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="p-5 sm:p-6 rounded-2xl bg-slate-50/70 border border-slate-200/80 text-xs sm:text-sm text-slate-700 leading-relaxed space-y-3 text-justify">
                                {!! nl2br(e($sejarahNarasi)) !!}
                            </div>
                        </div>

                    </div>

                    <!-- ============================================================== -->
                    <!-- DIRECT ACTION CALL-TO-ACTION (AKSI NYATA WARGA)                 -->
                    <!-- ============================================================== -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-2">
                        @if(!Auth::check() || Auth::user()->role !== 'admin')
                            <!-- Aksi 1: Buat Surat Online -->
                            <a href="{{ route('layanan') }}" class="group p-4 rounded-2xl bg-white border border-slate-200/90 hover:border-sky-500 shadow-xs hover:shadow-md transition-all duration-200 flex items-center gap-3.5 hover:bg-sky-50/30">
                                <div class="w-11 h-11 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-lg shrink-0 group-hover:bg-sky-600 group-hover:text-white transition duration-200 shadow-2xs">
                                    <i class="fa-solid fa-file-signature"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <span class="text-[10px] font-extrabold text-sky-700 uppercase tracking-wider block">Layanan Mandiri</span>
                                    <span class="text-xs sm:text-sm font-black text-slate-900 truncate block group-hover:text-sky-700 transition">Ajukan Surat Online</span>
                                </div>
                                <i class="fa-solid fa-arrow-right text-xs text-slate-400 group-hover:text-sky-600 group-hover:translate-x-1 transition"></i>
                            </a>

                            <!-- Aksi 2: Lapor Pengaduan -->
                            <a href="{{ route('pengaduan') }}" class="group p-4 rounded-2xl bg-white border border-slate-200/90 hover:border-amber-500 shadow-xs hover:shadow-md transition-all duration-200 flex items-center gap-3.5 hover:bg-amber-50/30">
                                <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg shrink-0 group-hover:bg-amber-500 group-hover:text-white transition duration-200 shadow-2xs">
                                    <i class="fa-solid fa-bullhorn"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <span class="text-[10px] font-extrabold text-amber-700 uppercase tracking-wider block">Saluran Aspirasi</span>
                                    <span class="text-xs sm:text-sm font-black text-slate-900 truncate block group-hover:text-amber-700 transition">Kirim Aduan ke Lurah</span>
                                </div>
                                <i class="fa-solid fa-arrow-right text-xs text-slate-400 group-hover:text-amber-600 group-hover:translate-x-1 transition"></i>
                            </a>
                        @endif

                        <!-- Aksi 3: Struktur Organisasi -->
                        <a href="#struktur" class="group p-4 rounded-2xl bg-white border border-slate-200/90 hover:border-indigo-500 shadow-xs hover:shadow-md transition-all duration-200 flex items-center gap-3.5 hover:bg-indigo-50/30">
                            <div class="w-11 h-11 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-lg shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition duration-200 shadow-2xs">
                                <i class="fa-solid fa-sitemap"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="text-[10px] font-extrabold text-indigo-700 uppercase tracking-wider block">Perangkat Kelurahan</span>
                                <span class="text-xs sm:text-sm font-black text-slate-900 truncate block group-hover:text-indigo-700 transition">Bagan Organisasi</span>
                            </div>
                            <i class="fa-solid fa-arrow-down text-xs text-slate-400 group-hover:text-indigo-600 group-hover:translate-y-0.5 transition"></i>
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- SECTION 2: VISI & MISI KELURAHAN -->
    <section id="visi-misi" class="py-16 bg-slate-50 border-b border-slate-200/60 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-12">
                <div data-aos="fade-down" class="inline-flex items-center space-x-2 text-xs font-bold text-sky-700 uppercase tracking-wider bg-sky-100/70 px-3.5 py-1 rounded-full border border-sky-200 mb-2">
                    <i class="fa-solid fa-bullseye text-xs text-sky-600"></i>
                    <span>Arah & Tujuan Pembangunan</span>
                </div>
                <h2 data-aos="fade-up" data-aos-delay="100" class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                    Visi & Misi Kelurahan Palanro
                </h2>
                <p data-aos="fade-up" data-aos-delay="200" class="text-xs sm:text-sm text-slate-500 mt-2">
                    Pedoman arah kebijakan dan komitmen nyata aparatur dalam melayani warga serta memajukan potensi wilayah.
                </p>
            </div>

            <!-- Kartu Utama Visi -->
            <div data-aos="fade-up" class="mb-8 sm:mb-10 bg-slate-900 text-white rounded-2xl sm:rounded-3xl p-5 sm:p-8 lg:p-12 shadow-lg border border-slate-800 relative overflow-hidden text-center">
                <!-- Garis Aksen Gradient Tegas di Bagian Atas -->
                <div class="h-1.5 w-full bg-gradient-to-r from-sky-400 via-blue-500 to-indigo-500 absolute top-0 left-0 right-0"></div>

                <div class="relative z-10 max-w-3xl mx-auto">
                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-sky-500/10 text-sky-300 text-xs font-extrabold uppercase tracking-wider mb-4 border border-sky-500/20">
                        <i class="fa-solid fa-compass text-sky-400"></i>
                        <span>Visi Utama Kelurahan Palanro</span>
                    </span>

                    <blockquote class="text-xl sm:text-2xl lg:text-3xl font-black text-white tracking-tight leading-relaxed">
                        "{{ $profilData['visi_misi']['visi'] ?? 'MEWUJUDKAN KELURAHAN PALANRO YANG MAJU, SEJAHTERA, MANDIRI, BERDAYA SAING MENUJU KUALITAS PELAYANAN PRIMA, YANG BERLANDASKAN NILAI-NILAI KEAGAMAAN' }}"
                    </blockquote>

                    @if(!empty($profilData['visi_misi']['sub_visi']))
                        <p class="mt-4 text-xs sm:text-sm text-slate-300 font-normal max-w-2xl mx-auto leading-relaxed">
                            {{ $profilData['visi_misi']['sub_visi'] }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- DAFTAR MISI STRATEGIS -->
            <div class="space-y-4">
                @php
                    $misiList = $profilData['visi_misi']['misi'] ?? [];
                @endphp

                @forelse($misiList as $index => $misi)
                    <div data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 75 }}" class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/90 shadow-2xs hover:border-sky-300 hover:shadow-xs transition flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg font-bold border border-sky-100 shrink-0">
                            <i class="{{ $misi['icon'] ?? 'fa-solid fa-bullseye' }}"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-sky-700 bg-sky-50 px-2.5 py-0.5 rounded-full border border-sky-200">
                                    Misi #{{ $index + 1 }}
                                </span>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900">{{ $misi['judul'] }}</h3>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $misi['deskripsi'] }}</p>
                        </div>
                    </div>
                @empty
                    <!-- Fallback Misi Default jika belum ada data -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-base shrink-0">
                            <i class="fa-solid fa-laptop-code"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">1. Pelayanan Surat Praktis</h3>
                            <p class="text-xs text-slate-500">Layanan pengurusan surat warga yang mudah, cepat, dan bebas dari segala pungutan liar.</p>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <!-- SECTION 3: STRUKTUR ORGANISASI KELURAHAN (FULL WIDTH) -->
    <section id="struktur" class="py-16 bg-gradient-to-b from-sky-50/40 via-white to-slate-50 border-b border-slate-200/60 overflow-hidden w-full">
        <div class="w-full max-w-full px-2 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-10">
                <div data-aos="fade-down" class="inline-flex items-center space-x-2 text-xs font-bold text-sky-700 uppercase tracking-wider bg-sky-50 px-3.5 py-1 rounded-full border border-sky-200 mb-2">
                    <i class="fa-solid fa-sitemap text-xs text-sky-600"></i>
                    <span>Struktur Organisasi Resmi</span>
                </div>
                <h2 data-aos="fade-up" data-aos-delay="100" class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                    Bagan Struktur Organisasi Kelurahan Palanro
                </h2>
                <p data-aos="fade-up" data-aos-delay="200" class="text-xs sm:text-sm text-slate-500 mt-2">
                    Bagan tata kerja aparatur pemerintah kelurahan, sekretariat, kepala seksi, staf, hingga kepala lingkungan dan rukun tetangga (RT). Ditenagai oleh React dengan fitur interaktif dan ekspor dokumen gambar (.PNG / .JPG).
                </p>
            </div>

            <!-- React Root Container untuk Bagan Struktur Organisasi -->
            <script>
                window.__STRUKTUR_DATA__ = {{ \Illuminate\Support\Js::from($struktur ?? (new \App\Http\Controllers\AdminController)->getStrukturData()) }};
            </script>
            <div id="bagan-organisasi-root" class="w-full">
                <!-- Fallback Loading State -->
                <div class="w-full min-h-[280px] sm:min-h-[380px] flex flex-col items-center justify-center p-6 sm:p-12 bg-white rounded-2xl sm:rounded-3xl border border-slate-200 text-slate-500 space-y-3 text-center">
                    <i class="fa-solid fa-spinner fa-spin text-3xl text-sky-600"></i>
                    <p class="text-sm font-semibold">Memuat Bagan Struktur Organisasi Interaktif...</p>
                </div>
            </div>

        </div>
    </section>

    <!-- SECTION 4: FAQ (PERTANYAAN YANG SERING DIAJUKAN / TANYA JAWAB TERKELOLA) -->
    <section id="faq" class="py-16 bg-slate-50 border-b border-slate-200/60 overflow-hidden">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-8">
                <div data-aos="fade-down" class="inline-flex items-center space-x-2 text-xs font-bold text-sky-700 uppercase tracking-wider bg-sky-100/70 px-3.5 py-1 rounded-full border border-sky-200 mb-2">
                    <i class="fa-regular fa-circle-question text-xs text-sky-600"></i>
                    <span>Tanya Jawab Layanan</span>
                </div>
                <h2 data-aos="fade-up" data-aos-delay="100" class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                    Pertanyaan yang Sering Diajukan (FAQ)
                </h2>
                <p data-aos="fade-up" data-aos-delay="200" class="text-xs sm:text-sm text-slate-500 mt-2">
                    Jawaban praktis dan cepat mengenai tata cara permohonan surat, pelaporan aduan warga, serta jam kerja kantor kelurahan.
                </p>
            </div>

            <!-- Input Pencarian Realtime FAQ -->
            <div data-aos="fade-up" data-aos-delay="250" class="max-w-xl mx-auto mb-8">
                <div class="relative flex items-center p-1.5 bg-white border border-slate-200 rounded-2xl shadow-2xs focus-within:border-sky-500 focus-within:ring-2 focus-within:ring-sky-100 transition">
                    <div class="pl-3.5 pr-2 text-sky-500">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </div>
                    <input type="text" 
                           id="faq-search-input" 
                           oninput="filterFaqRealtime(this.value)" 
                           placeholder="Ketik kata kunci pertanyaan (misal: syarat surat, gratis, jam kantor, KTP)..." 
                           class="w-full text-xs sm:text-sm bg-transparent border-none text-slate-800 placeholder:text-slate-400 focus:outline-none font-medium">
                    <button type="button" 
                            id="btn-clear-faq-search" 
                            onclick="clearFaqSearch()" 
                            class="hidden px-2.5 text-slate-400 hover:text-slate-600 text-xs transition">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div id="faq-search-counter" class="mt-2 text-center text-[11px] font-bold text-sky-700 hidden">
                    <!-- Dinamis via JS -->
                </div>
            </div>

            <!-- Accordion List Dinamis Terkelola -->
            <div id="faq-accordion-container" class="space-y-3.5" data-aos="fade-up" data-aos-delay="300">
                @php
                    $faqItems = $profilData['faq'] ?? [];
                @endphp

                @forelse($faqItems as $faq)
                    <details class="faq-accordion-item group bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden transition duration-200 open:border-sky-300 open:shadow-xs" 
                             data-tanya="{{ strtolower($faq['tanya']) }}" 
                             data-jawab="{{ strtolower(strip_tags($faq['jawab'])) }}">
                        <summary class="flex items-center justify-between p-4 sm:p-5 text-xs sm:text-sm font-bold text-slate-800 cursor-pointer select-none group-hover:text-sky-600 transition">
                            <span class="flex items-center space-x-3">
                                <i class="{{ $faq['icon'] ?? 'fa-solid fa-circle-question' }} text-sky-500 text-sm"></i>
                                <span class="faq-tanya-text">{{ $faq['tanya'] }}</span>
                            </span>
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200 group-open:rotate-180 group-open:text-sky-600"></i>
                        </summary>
                        <div class="px-5 pb-5 pt-1 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100">
                            {!! nl2br(e($faq['jawab'])) !!}
                        </div>
                    </details>
                @empty
                    <div class="p-6 bg-white rounded-2xl border border-slate-200 text-center text-xs text-slate-400">
                        Belum ada pertanyaan dan jawaban (FAQ) yang ditambahkan.
                    </div>
                @endforelse

                <!-- Notifikasi Tidak Ada Hasil FAQ -->
                <div id="faq-empty-search" class="hidden p-8 bg-white rounded-2xl border border-slate-200 text-center text-xs text-slate-500 space-y-2">
                    <i class="fa-solid fa-circle-exclamation text-2xl text-slate-400"></i>
                    <p class="font-bold text-slate-700">Pertanyaan Tidak Ditemukan</p>
                    <p class="text-slate-400">Tidak ada pertanyaan yang sesuai dengan kata kunci Anda. Silakan hubungi helpdesk kami langsung.</p>
                </div>
            </div>

            <!-- Callout Kontak Bantuan -->
            <div data-aos="fade-up" data-aos-delay="400" class="mt-8 p-5 bg-sky-50/80 border border-sky-100 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-center sm:text-left">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-xl bg-white text-sky-600 flex items-center justify-center text-sm shadow-2xs border border-sky-100 flex-shrink-0">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div>
                        <span class="font-bold text-slate-900 block">Punya pertanyaan lain yang belum terjawab?</span>
                        <span class="text-slate-500">Tim helpdesk dan aparatur kami siap melayani dan memberikan penjelasan langsung.</span>
                    </div>
                </div>
                <a href="{{ !empty($profilData['geografis']['telepon']) ? 'https://wa.me/' . preg_replace('/[^0-9]/', '', $profilData['geografis']['telepon']) : 'https://wa.me/' }}" target="_blank" class="inline-flex items-center space-x-2 px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold rounded-xl shadow-xs transition flex-shrink-0">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>Hubungi Helpdesk</span>
                </a>
            </div>

        </div>
    </section>

    <!-- SECTION 5: GEOGRAFIS, LOKASI KANTOR & PETA INTERAKTIF GOOGLE MAPS -->
    <section id="geografis" class="py-16 bg-white border-b border-slate-200/60 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-12">
                <div data-aos="fade-down" class="inline-flex items-center space-x-2 text-xs font-bold text-sky-700 uppercase tracking-wider bg-sky-50 px-3.5 py-1 rounded-full border border-sky-200 mb-2">
                    <i class="fa-solid fa-map-location-dot text-xs text-sky-600"></i>
                    <span>Wilayah & Lokasi Pelayanan</span>
                </div>
                <h2 data-aos="fade-up" data-aos-delay="100" class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                    Geografis & Lokasi Kantor Kelurahan
                </h2>
                <p data-aos="fade-up" data-aos-delay="200" class="text-xs sm:text-sm text-slate-500 mt-2">
                    Informasi kedudukan kantor, navigasi Google Maps interaktif, jam kerja loket, serta kanal kontak resmi.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Kolom Informasi Kantor & Jam Layanan (5 Kolom) -->
                <div data-aos="fade-right" class="lg:col-span-5 space-y-4">
                    <div class="bg-slate-900 text-white p-6 sm:p-7 rounded-3xl shadow-sm space-y-5 border border-slate-800">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-sky-200 text-[10px] font-extrabold uppercase tracking-wider mb-2">
                                Kantor Pemerintahan
                            </span>
                            <h3 class="text-xl font-extrabold text-white">
                                {{ $profilData['geografis']['nama_kantor'] ?? 'Kantor Kelurahan Palanro' }}
                            </h3>
                            <p class="text-xs text-sky-100/80 mt-1">
                                Pusat Administrasi Terpadu & Pelayanan Masyarakat
                            </p>
                        </div>

                        <div class="space-y-3.5 text-xs">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-sky-500/20 text-sky-300 flex items-center justify-center text-sm shrink-0 mt-0.5">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[11px] font-semibold">Alamat Kantor:</span>
                                    <span class="text-white font-medium leading-relaxed">{{ $profilData['geografis']['alamat'] ?? 'Jl. Veteran No. 01, Palanro, Kec. Mallusetasi, Kab. Barru' }}</span>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-sky-500/20 text-sky-300 flex items-center justify-center text-sm shrink-0 mt-0.5">
                                    <i class="fa-solid fa-clock"></i>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[11px] font-semibold">Jam Pelayanan Tatap Muka:</span>
                                    <span class="text-white font-medium">{{ $profilData['geografis']['jam_layanan'] ?? 'Senin s.d. Jumat: 08.00 - 16.00 WITA' }}</span>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-sky-500/20 text-sky-300 flex items-center justify-center text-sm shrink-0 mt-0.5">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[11px] font-semibold">Telepon Kantor:</span>
                                    <span class="text-white font-medium">{{ $profilData['geografis']['telepon'] ?? '(0427) 123456' }}</span>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-sky-500/20 text-sky-300 flex items-center justify-center text-sm shrink-0 mt-0.5">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[11px] font-semibold">Email Resmi:</span>
                                    <span class="text-white font-medium">{{ $profilData['geografis']['email'] ?? 'kelurahanpalanro@barrukab.go.id' }}</span>
                                </div>
                            </div>
                        </div>

                        @if(!empty($profilData['geografis']['maps_link']))
                            <div class="pt-2">
                                <a href="{{ $profilData['geografis']['maps_link'] }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-sky-600 hover:bg-sky-500 text-white font-extrabold text-xs shadow-md transition transform active:scale-95">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    <span>Buka di Google Maps</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Kolom Peta Interaktif / Iframe (7 Kolom) -->
                <div data-aos="fade-left" class="lg:col-span-7">
                    <div class="bg-white rounded-3xl p-3 border border-slate-200/90 shadow-sm overflow-hidden">
                        <div class="relative w-full h-[380px] sm:h-[440px] rounded-2xl overflow-hidden bg-slate-100 border border-slate-200">
                            @php
                                $iframeSrc = $profilData['geografis']['maps_iframe'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15909.28424213708!2d119.6105!3d-4.2865!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d95b58327a3c30f%3A0x6b1b4b9b7e73e04!2sPalanro%2C%20Mallusetasi%2C%20Barru%20Regency%2C%20South%20Sulawesi!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid';
                            @endphp
                            <iframe 
                                src="{{ $iframeSrc }}" 
                                class="w-full h-full border-0" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

@endsection

@push('scripts')
<script>
    // ==============================================================
    // 1. TAB SWITCHER SAMBUTAN KEPALA KELURAHAN
    // ==============================================================
    function gantiTabSambutan(tabId) {
        const targetPanel = document.getElementById(tabId);
        if (targetPanel) {
            targetPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // Auto-switch tab berdasarkan parameter URL ?tab= atau hash #
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const tab = urlParams.get('tab') || window.location.hash.replace('#', '');
        if (tab === 'wilayah' || tab === 'lingkungan' || tab === 'tab-sambutan-wilayah') {
            gantiTabSambutan('tab-sambutan-wilayah');
            const target = document.getElementById('sambutan');
            if (target && urlParams.has('tab')) {
                setTimeout(() => target.scrollIntoView({ behavior: 'smooth' }), 150);
            }
        } else if (tab === 'sejarah' || tab === 'tab-sambutan-sejarah') {
            gantiTabSambutan('tab-sambutan-sejarah');
            const target = document.getElementById('sambutan');
            if (target && urlParams.has('tab')) {
                setTimeout(() => target.scrollIntoView({ behavior: 'smooth' }), 150);
            }
        } else if (tab === 'amanat' || tab === 'sambutan' || tab === 'tab-sambutan-amanat') {
            gantiTabSambutan('tab-sambutan-amanat');
        }
    });

    // ==============================================================
    // 2. PENCARIAN REALTIME ACCORDION FAQ
    // ==============================================================
    function filterFaqRealtime(query) {
        const q = (query || '').trim().toLowerCase();
        const items = document.querySelectorAll('.faq-accordion-item');
        const clearBtn = document.getElementById('btn-clear-faq-search');
        const counterEl = document.getElementById('faq-search-counter');
        const emptyEl = document.getElementById('faq-empty-search');

        if (clearBtn) {
            if (q) clearBtn.classList.remove('hidden');
            else clearBtn.classList.add('hidden');
        }

        let visibleCount = 0;

        items.forEach(item => {
            const tanya = item.getAttribute('data-tanya') || '';
            const jawab = item.getAttribute('data-jawab') || '';

            if (!q) {
                item.classList.remove('hidden');
                item.open = false;
                visibleCount++;
            } else if (tanya.includes(q) || jawab.includes(q)) {
                item.classList.remove('hidden');
                item.open = true; // Buka accordion yang cocok secara otomatis
                visibleCount++;
            } else {
                item.classList.add('hidden');
                item.open = false;
            }
        });

        if (counterEl) {
            if (!q) {
                counterEl.classList.add('hidden');
            } else {
                counterEl.classList.remove('hidden');
                counterEl.innerHTML = visibleCount > 0 
                    ? `<i class="fa-solid fa-check-circle text-emerald-600 mr-1"></i> Ditemukan <span class="text-sky-800 underline">${visibleCount}</span> pertanyaan sesuai kata kunci "${query}"`
                    : `<i class="fa-solid fa-triangle-exclamation text-amber-500 mr-1"></i> Tidak ditemukan pertanyaan dengan kata kunci "${query}"`;
            }
        }

        if (emptyEl) {
            if (q && visibleCount === 0) {
                emptyEl.classList.remove('hidden');
            } else {
                emptyEl.classList.add('hidden');
            }
        }
    }

    function clearFaqSearch() {
        const input = document.getElementById('faq-search-input');
        if (input) {
            input.value = '';
            filterFaqRealtime('');
            input.focus();
        }
    }

    // ==============================================================
    // 3. PENCARIAN GLOBAL HALAMAN PROFIL KELURAHAN
    // ==============================================================
    // Indeks data pencarian halaman profil
    const PROFIL_SEARCH_INDEX = [
        // Bagian Sambutan & Pimpinan
        {
            title: 'Khaerul Ihwan, S.Kom., M.AP.',
            category: 'Pimpinan Wilayah',
            badge: 'Lurah Palanro',
            snippet: 'Amanat resmi, profil pimpinan, integritas pelayanan bebas pungli',
            target: '#sambutan',
            icon: 'fa-solid fa-crown text-amber-500',
            action: () => gantiTabSambutan('tab-sambutan-amanat')
        },
        {
            title: '4 Lingkungan Kelurahan Palanro',
            category: 'Wilayah Kerja',
            badge: 'Geografis',
            snippet: 'Palanro Utara (nelayan), Palanro Selatan (pasar sentral), Pekkae, Madello',
            target: '#sambutan',
            icon: 'fa-solid fa-water text-blue-500',
            action: () => gantiTabSambutan('tab-sambutan-wilayah')
        },
        {
            title: 'Sejarah Kelurahan Palanro',
            category: 'Arsip Pemerintahan',
            badge: 'Sejarah',
            snippet: '1993 Kelurahan Persiapan (Mamma Husain), 1997 Definitif, Andi Achmad, S. Rifatullah Akil',
            target: '#tab-sambutan-sejarah',
            icon: 'fa-solid fa-landmark text-emerald-600',
            action: () => gantiTabSambutan('tab-sambutan-sejarah')
        },
        // Visi & Misi
        {
            title: 'Visi & Misi Kelurahan Palanro',
            category: 'Arah Pembangunan',
            badge: 'Visi Misi',
            snippet: 'Arah kebijakan pembangunan digital, ekonomi pesisir, dan tata kelola transparan',
            target: '#visi-misi',
            icon: 'fa-solid fa-bullseye text-sky-600'
        },
        // Statistik & Monografi
        {
            title: 'Statistik Kuantitatif & Monografi Wilayah',
            category: 'Data Wilayah',
            badge: 'Data Resmi',
            snippet: 'Jumlah Penduduk, KK, Luas Wilayah 8,45 km², 4 Lingkungan, Sarana Ibadah & Fasilitas',
            target: '#statistik-kelurahan',
            icon: 'fa-solid fa-chart-pie text-sky-600'
        },
        // Struktur & Staf
        {
            title: 'Bagan Struktur Organisasi Kelurahan',
            category: 'Struktur Kerja',
            badge: 'Bagan Interaktif',
            snippet: 'Susunan pejabat, sekretariat, kepala seksi, staf, kaling, dan ketua RT',
            target: '#struktur',
            icon: 'fa-solid fa-sitemap text-emerald-600'
        },
        // FAQ & Layanan
        {
            title: 'FAQ Tanya Jawab & Syarat Surat',
            category: 'Layanan Publik',
            badge: 'Bantuan Warga',
            snippet: 'Pertanyaan seputar cara pengajuan SKTM, SKU, domisili, waktu verifikasi & jam loket',
            target: '#faq',
            icon: 'fa-regular fa-circle-question text-sky-600'
        },
        // Geografis & Lokasi
        {
            title: 'Lokasi Kantor & Peta Google Maps',
            category: 'Alamat & Kontak',
            badge: 'Peta Interaktif',
            snippet: 'Jl. Veteran No. 01 Palanro, Mallusetasi, Barru. Buka Senin-Jumat 07.30-16.00',
            target: '#geografis',
            icon: 'fa-solid fa-map-location-dot text-rose-500'
        }
    ];

    function handleProfilGlobalSearch(query) {
        const q = (query || '').trim().toLowerCase();
        const dropdown = document.getElementById('profil-search-dropdown');
        const clearBtn = document.getElementById('btn-clear-profil-search');

        if (clearBtn) {
            if (q) clearBtn.classList.remove('hidden');
            else clearBtn.classList.add('hidden');
        }

        if (!dropdown) return;

        if (!q) {
            dropdown.classList.add('hidden');
            dropdown.innerHTML = '';
            return;
        }

        // Cari di indeks halaman profil
        const pageMatches = PROFIL_SEARCH_INDEX.filter(item => 
            item.title.toLowerCase().includes(q) || 
            item.category.toLowerCase().includes(q) || 
            item.snippet.toLowerCase().includes(q) ||
            item.badge.toLowerCase().includes(q)
        );

        // Cari juga personel di bagan struktur organisasi jika data tersedia
        const personnelMatches = [];
        if (window.__STRUKTUR_DATA__) {
            const d = window.__STRUKTUR_DATA__;
            // Lurah
            if (d.lurah && (d.lurah.name.toLowerCase().includes(q) || d.lurah.title.toLowerCase().includes(q))) {
                personnelMatches.push({
                    title: d.lurah.name,
                    role: d.lurah.title,
                    category: 'Pimpinan Wilayah',
                    badge: 'Bagan Staf',
                    target: '#struktur',
                    isBagan: true,
                    query: d.lurah.name
                });
            }
            // Seksi & Kasi
            if (Array.isArray(d.seksi)) {
                d.seksi.forEach(s => {
                    if (s.kasi && (s.kasi.name.toLowerCase().includes(q) || s.title.toLowerCase().includes(q))) {
                        personnelMatches.push({
                            title: s.kasi.name,
                            role: s.title,
                            category: 'Kepala Seksi',
                            badge: 'Bagan Staf',
                            target: '#struktur',
                            isBagan: true,
                            query: s.kasi.name
                        });
                    }
                    const stList = Array.isArray(s.staff) ? s.staff : (Array.isArray(s.staf) ? s.staf : []);
                    stList.forEach(st => {
                        if (st.name && st.name.toLowerCase().includes(q)) {
                            personnelMatches.push({
                                title: st.name,
                                role: `Staf ${s.title}`,
                                category: 'Staf Kelurahan',
                                badge: 'Bagan Staf',
                                target: '#struktur',
                                isBagan: true,
                                query: st.name
                            });
                        }
                    });
                });
            }
            // Sekretariat
            if (d.sekretariat) {
                if (d.sekretariat.seklur && d.sekretariat.seklur.name.toLowerCase().includes(q)) {
                    personnelMatches.push({
                        title: d.sekretariat.seklur.name,
                        role: d.sekretariat.seklur.title || 'Sekretaris Lurah',
                        category: 'Sekretariat',
                        badge: 'Bagan Staf',
                        target: '#struktur',
                        isBagan: true,
                        query: d.sekretariat.seklur.name
                    });
                }
                if (d.sekretariat.operator && d.sekretariat.operator.name.toLowerCase().includes(q)) {
                    personnelMatches.push({
                        title: d.sekretariat.operator.name,
                        role: 'Operator Komputer & IT',
                        category: 'Sekretariat',
                        badge: 'Bagan Staf',
                        target: '#struktur',
                        isBagan: true,
                        query: d.sekretariat.operator.name
                    });
                }
            }
            // Lingkungan & RT
            if (Array.isArray(d.lingkungan)) {
                d.lingkungan.forEach(l => {
                    if (l.kaling && (l.kaling.name.toLowerCase().includes(q) || l.title.toLowerCase().includes(q))) {
                        personnelMatches.push({
                            title: l.kaling.name,
                            role: l.title,
                            category: 'Kepala Lingkungan',
                            badge: 'Bagan Staf',
                            target: '#struktur',
                            isBagan: true,
                            query: l.kaling.name
                        });
                    }
                    const rts = Array.isArray(l.rts) ? l.rts : (Array.isArray(l.rt) ? l.rt : []);
                    rts.forEach(rt => {
                        if (rt.name && (rt.name.toLowerCase().includes(q) || (rt.no && rt.no.toLowerCase().includes(q)))) {
                            personnelMatches.push({
                                title: rt.name,
                                role: `${rt.no} (${l.title})`,
                                category: 'Rukun Tetangga',
                                badge: 'Bagan Staf',
                                target: '#struktur',
                                isBagan: true,
                                query: rt.name
                            });
                        }
                    });
                });
            }
        }

        const allResults = [...pageMatches, ...personnelMatches.slice(0, 5)];

        const escHtml = (val) => String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');

        if (allResults.length === 0) {
            dropdown.innerHTML = `
                <div class="p-4 text-center text-xs text-slate-500">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 mb-1 block text-base"></i>
                    Tidak ada hasil yang sesuai dengan "<strong>${escHtml(query)}</strong>" di halaman profil.
                </div>
            `;
            dropdown.classList.remove('hidden');
            return;
        }

        let html = `
            <div class="p-2.5 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-[11px] font-bold text-slate-500">
                <span>Ditemukan ${allResults.length} Hasil di Profil Kelurahan</span>
                <span class="text-[10px] text-sky-700">Klik untuk melihat</span>
            </div>
        `;

        allResults.forEach(item => {
            if (item.isBagan) {
                html += `
                    <button type="button" 
                            data-bagan-query="${escHtml(item.query)}"
                            onclick="pilihHasilBagan(this.dataset.baganQuery)" 
                            class="w-full p-3 text-left hover:bg-sky-50/80 flex items-center justify-between gap-3 transition group cursor-pointer">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center text-xs shrink-0 font-bold border border-emerald-200">
                                <i class="fa-solid fa-user-check"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-xs font-bold text-slate-800 truncate group-hover:text-sky-700">${escHtml(item.title)}</span>
                                    <span class="text-[9px] font-semibold text-emerald-800 bg-emerald-50 px-1.5 py-0.2 rounded border border-emerald-200 shrink-0">${escHtml(item.category)}</span>
                                </div>
                                <p class="text-[11px] text-slate-500 truncate">${escHtml(item.role)}</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-sky-700 flex items-center gap-1 shrink-0">
                            <span>Lompat ke Bagan</span>
                            <i class="fa-solid fa-arrow-right text-[9px] group-hover:translate-x-0.5 transition"></i>
                        </span>
                    </button>
                `;
            } else {
                html += `
                    <a href="${escHtml(item.target)}" 
                       data-target="${escHtml(item.target)}"
                       onclick="pilihHasilHalaman(this.dataset.target, ${item.action ? 'true' : 'false'})" 
                       class="p-3 text-left hover:bg-sky-50/80 flex items-center justify-between gap-3 transition group block">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center text-xs shrink-0 font-bold border border-sky-100">
                                <i class="${escHtml(item.icon || 'fa-solid fa-compass')}"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-xs font-bold text-slate-800 truncate group-hover:text-sky-700">${escHtml(item.title)}</span>
                                    <span class="text-[9px] font-semibold text-sky-700 bg-sky-50 px-1.5 py-0.2 rounded border border-sky-200 shrink-0">${escHtml(item.badge)}</span>
                                </div>
                                <p class="text-[11px] text-slate-500 truncate">${escHtml(item.snippet)}</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-sky-700 flex items-center gap-1 shrink-0">
                            <span>Buka Bagian</span>
                            <i class="fa-solid fa-arrow-down text-[9px] group-hover:translate-y-0.5 transition"></i>
                        </span>
                    </a>
                `;
            }
        });

        dropdown.innerHTML = html;
        dropdown.classList.remove('hidden');
    }

    function pilihHasilBagan(personName) {
        clearProfilGlobalSearch();
        const targetEl = document.getElementById('struktur');
        if (targetEl) {
            targetEl.scrollIntoView({ behavior: 'smooth' });
        }
        if (typeof window.__cariBaganOrganisasi === 'function') {
            setTimeout(() => {
                window.__cariBaganOrganisasi(personName);
            }, 400);
        }
    }

    function pilihHasilHalaman(targetHash, hasAction) {
        clearProfilGlobalSearch();
        const match = PROFIL_SEARCH_INDEX.find(i => i.target === targetHash && i.action);
        if (match && typeof match.action === 'function') {
            match.action();
        }
    }

    function clearProfilGlobalSearch() {
        const input = document.getElementById('profil-global-search');
        const dropdown = document.getElementById('profil-search-dropdown');
        const clearBtn = document.getElementById('btn-clear-profil-search');
        if (input) input.value = '';
        if (dropdown) {
            dropdown.classList.add('hidden');
            dropdown.innerHTML = '';
        }
        if (clearBtn) clearBtn.classList.add('hidden');
    }

    // Tutup dropdown pencarian ketika klik di luar area
    document.addEventListener('click', function(e) {
        const searchContainer = document.getElementById('profil-global-search');
        const dropdown = document.getElementById('profil-search-dropdown');
        if (dropdown && searchContainer && !searchContainer.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

    function openAksesCepatOffcanvas() {
        const backdrop = document.getElementById('akses-cepat-backdrop');
        const panel = document.getElementById('akses-cepat-offcanvas');
        if (!backdrop || !panel) return;
        backdrop.classList.remove('hidden');
        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            panel.classList.remove('translate-x-full');
        });
        document.body.classList.add('overflow-hidden');
    }

    function closeAksesCepatOffcanvas() {
        const backdrop = document.getElementById('akses-cepat-backdrop');
        const panel = document.getElementById('akses-cepat-offcanvas');
        if (!backdrop || !panel) return;
        backdrop.classList.add('opacity-0');
        panel.classList.add('translate-x-full');
        document.body.classList.remove('overflow-hidden');
        setTimeout(() => {
            backdrop.classList.add('hidden');
        }, 300);
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAksesCepatOffcanvas();
        }
    });

    // Interactive 3D Drag/Swipe Viewer untuk Foto Pak Lurah (Kiri <-> Depan <-> Kanan)
    (function initLurah3DViewer() {
        const stage = document.getElementById('lurah-3d-stage');
        const card = document.getElementById('lurah-3d-card');
        if (!stage || !card) return;

        const imgs = stage.querySelectorAll('.lurah-pose-img');
        let dragging = false;
        let startX = 0;
        let currentAngle = 0;
        let baseAngle = 0;

        function setPoseByAngle(angle) {
            let activePose = 'depan';
            if (angle <= -10) activePose = 'kiri';
            else if (angle >= 10) activePose = 'kanan';

            imgs.forEach((img) => {
                if (img.dataset.lurahPose === activePose) {
                    img.classList.remove('opacity-0');
                    img.classList.add('opacity-100');
                } else {
                    img.classList.remove('opacity-100');
                    img.classList.add('opacity-0');
                }
            });
        }

        function applyAngle(angle, smooth = false) {
            currentAngle = Math.max(-28, Math.min(28, angle));
            card.style.transition = smooth ? 'transform 0.35s cubic-bezier(0.22, 1, 0.36, 1)' : 'none';
            card.style.transform = `rotateY(${currentAngle}deg)`;
            setPoseByAngle(currentAngle);
        }

        function snapAngle() {
            if (currentAngle <= -10) {
                baseAngle = -14;
            } else if (currentAngle >= 10) {
                baseAngle = 14;
            } else {
                baseAngle = 0;
            }
            applyAngle(baseAngle, true);
        }

        stage.addEventListener('pointerdown', (e) => {
            dragging = true;
            startX = e.clientX;
            stage.setPointerCapture?.(e.pointerId);
        });

        window.addEventListener('pointermove', (e) => {
            if (!dragging) return;
            const deltaX = e.clientX - startX;
            applyAngle(baseAngle + deltaX * 0.25, false);
        });

        const endDrag = () => {
            if (!dragging) return;
            dragging = false;
            snapAngle();
        };

        window.addEventListener('pointerup', endDrag);
        window.addEventListener('pointercancel', endDrag);
    })();
</script>
@endpush
