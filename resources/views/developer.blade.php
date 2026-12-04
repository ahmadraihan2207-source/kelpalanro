@extends('layouts.main')

@section('title', 'Developer - KKNT UNDIPA Makassar 2026 | Kelurahan Palanro')

@section('content')
    <!-- HERO SECTION DEVELOPER -->
    <section class="w-full bg-gradient-to-b from-sky-50/80 via-white to-slate-50 border-b border-slate-200 py-12 sm:py-16 relative overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <nav class="flex items-center space-x-2 text-xs text-slate-500 mb-6 font-medium">
                <a href="{{ route('home') }}" class="hover:text-sky-600 transition flex items-center space-x-1">
                    <i class="fa-solid fa-house text-[10px]"></i>
                    <span>Beranda</span>
                </a>
                <span><i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i></span>
                <span class="text-sky-700 font-bold">Developer</span>
            </nav>

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="max-w-3xl">
                    <div data-aos="fade-right" class="inline-flex items-center gap-2 text-xs font-bold text-sky-800 uppercase tracking-wider bg-sky-100/90 px-3.5 py-1.5 rounded-full border border-sky-300 mb-4 shadow-2xs">
                        <i class="fa-solid fa-graduation-cap text-sky-700"></i>
                        <span>KKNT UNDIPA Makassar 2026</span>
                    </div>
                    <h1 data-aos="fade-up" data-aos-delay="100" class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                        Tim Pengembang Sistem Digital <span class="text-sky-600">Kelurahan Palanro</span>
                    </h1>
                    <p data-aos="fade-up" data-aos-delay="200" class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed">
                        Website dan Sistem Informasi Pelayanan Publik Kelurahan Palanro ini dirancang dan dikembangkan sebagai wujud pengabdian masyarakat mahasiswa <strong>Kuliah Kerja Nyata Tematik (KKNT) Universitas Dipa (UNDIPA) Makassar Tahun 2026</strong> di Kecamatan Mallusetasi, Kabupaten Barru.
                    </p>
                </div>

                <!-- Logo Kampus Universitas Dipa Makassar -->
                <div data-aos="zoom-in" data-aos-delay="150" class="shrink-0 self-center md:self-auto">
                    <div class="w-32 h-32 sm:w-40 sm:h-40 rounded-3xl bg-white border border-slate-200/90 shadow-sm p-3 flex items-center justify-center">
                        <img src="{{ asset('images/logo-undipa.jpg') }}" alt="Logo Universitas Dipa Makassar" class="w-full h-full object-contain">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STRUKTUR TIM & GALERI 3D -->
    <section class="py-12 sm:py-16 bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">

            <!-- BAGAN STRUKTUR TIM PENGEMBANG (STATIS - 8 ORANG, FORMASI 3-3-2) -->
            <div data-aos="fade-up">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <div class="inline-flex items-center space-x-2 text-xs font-bold text-sky-700 uppercase tracking-wider bg-sky-50 px-3.5 py-1 rounded-full border border-sky-200 mb-2">
                        <i class="fa-solid fa-sitemap text-xs text-sky-600"></i>
                        <span>Struktur Organisasi Tim</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Bagan Struktur KKNT UNDIPA Makassar 2026
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2">
                        Susunan anggota tim Kuliah Kerja Nyata Tematik Kelurahan Palanro.
                    </p>
                </div>

                <!-- Bagan Formasi 3 - 3 - 2 (Statis 8 Orang, Placeholder Foto + Nama + Garis Struktur) -->
                <div class="bg-gradient-to-b from-sky-50/40 via-white to-slate-50 rounded-3xl border border-slate-200 p-5 sm:p-8">
                    <div class="flex flex-col items-center">

                        <!-- Baris 1: 3 Orang -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-4xl w-full mx-auto">
                            <div class="tim-3d-card bg-white rounded-2xl border border-slate-200 hover:border-sky-400 p-5 shadow-2xs hover:shadow-xl text-center h-full flex flex-col items-center transition duration-300 cursor-pointer" onclick="this.classList.toggle('is-flipped')">
                                <div class="tim-flip-wrap w-24 h-28 mx-auto mb-3 shrink-0">
                                    <div class="tim-flip-inner">
                                        <div class="tim-flip-front rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-user text-2xl mb-1"></i>
                                            <span class="text-[10px] font-bold uppercase tracking-wider">Foto 1 Depan</span>
                                        </div>
                                        <div class="tim-flip-back rounded-2xl bg-sky-50 border-2 border-dashed border-sky-300 text-sky-600 flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-camera-rotate text-2xl mb-1"></i>
                                            <span class="text-[10px] font-bold uppercase tracking-wider">Foto 1 Belakang</span>
                                        </div>
                                    </div>
                                </div>
                                <h3 class="text-xs sm:text-sm font-black text-slate-900 leading-snug break-words w-full">Ahmad Raihan Noor Azhar</h3>
                            </div>

                            <div class="tim-3d-card bg-white rounded-2xl border border-slate-200 hover:border-sky-400 p-5 shadow-2xs hover:shadow-xl text-center h-full flex flex-col items-center transition duration-300 cursor-pointer" onclick="this.classList.toggle('is-flipped')">
                                <div class="tim-flip-wrap w-24 h-28 mx-auto mb-3 shrink-0">
                                    <div class="tim-flip-inner">
                                        <div class="tim-flip-front rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-user text-2xl mb-1"></i>
                                            <span class="text-[10px] font-bold uppercase tracking-wider">Foto 2 Depan</span>
                                        </div>
                                        <div class="tim-flip-back rounded-2xl bg-sky-50 border-2 border-dashed border-sky-300 text-sky-600 flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-camera-rotate text-2xl mb-1"></i>
                                            <span class="text-[10px] font-bold uppercase tracking-wider">Foto 2 Belakang</span>
                                        </div>
                                    </div>
                                </div>
                                <h3 class="text-xs sm:text-sm font-black text-slate-900 leading-snug break-words w-full">Jurnalia Altirsa Madeten</h3>
                            </div>

                            <div class="tim-3d-card bg-white rounded-2xl border border-slate-200 hover:border-sky-400 p-5 shadow-2xs hover:shadow-xl text-center h-full flex flex-col items-center transition duration-300 cursor-pointer" onclick="this.classList.toggle('is-flipped')">
                                <div class="tim-flip-wrap w-24 h-28 mx-auto mb-3 shrink-0">
                                    <div class="tim-flip-inner">
                                        <div class="tim-flip-front rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-user text-2xl mb-1"></i>
                                            <span class="text-[10px] font-bold uppercase tracking-wider">Foto 3 Depan</span>
                                        </div>
                                        <div class="tim-flip-back rounded-2xl bg-sky-50 border-2 border-dashed border-sky-300 text-sky-600 flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-camera-rotate text-2xl mb-1"></i>
                                            <span class="text-[10px] font-bold uppercase tracking-wider">Foto 3 Belakang</span>
                                        </div>
                                    </div>
                                </div>
                                <h3 class="text-xs sm:text-sm font-black text-slate-900 leading-snug break-words w-full">Nama Anggota 3</h3>
                            </div>
                        </div>

                        <!-- Garis Penghubung Baris 1 ke Baris 2 -->
                        <div class="w-0.5 h-6 sm:h-7 bg-slate-300"></div>
                        <div class="hidden sm:block w-full max-w-2xl h-0.5 bg-slate-300"></div>

                        <!-- Baris 2: 3 Orang -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-4xl w-full mx-auto">
                            <div class="flex flex-col items-center h-full">
                                <div class="hidden sm:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="tim-3d-card w-full flex-1 bg-white rounded-2xl border border-slate-200 hover:border-sky-400 p-5 shadow-2xs hover:shadow-xl text-center flex flex-col items-center transition duration-300 cursor-pointer" onclick="this.classList.toggle('is-flipped')">
                                    <div class="tim-flip-wrap w-24 h-28 mx-auto mb-3 shrink-0">
                                        <div class="tim-flip-inner">
                                            <div class="tim-flip-front rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center">
                                                <i class="fa-solid fa-user text-2xl mb-1"></i>
                                                <span class="text-[10px] font-bold uppercase tracking-wider">Foto 4 Depan</span>
                                            </div>
                                            <div class="tim-flip-back rounded-2xl bg-sky-50 border-2 border-dashed border-sky-300 text-sky-600 flex flex-col items-center justify-center">
                                                <i class="fa-solid fa-camera-rotate text-2xl mb-1"></i>
                                                <span class="text-[10px] font-bold uppercase tracking-wider">Foto 4 Belakang</span>
                                            </div>
                                        </div>
                                    </div>
                                    <h3 class="text-xs sm:text-sm font-black text-slate-900 leading-snug break-words w-full">Nama Anggota 4</h3>
                                </div>
                            </div>

                            <div class="flex flex-col items-center h-full">
                                <div class="hidden sm:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="tim-3d-card w-full flex-1 bg-white rounded-2xl border border-slate-200 hover:border-sky-400 p-5 shadow-2xs hover:shadow-xl text-center flex flex-col items-center transition duration-300 cursor-pointer" onclick="this.classList.toggle('is-flipped')">
                                    <div class="tim-flip-wrap w-24 h-28 mx-auto mb-3 shrink-0">
                                        <div class="tim-flip-inner">
                                            <div class="tim-flip-front rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center">
                                                <i class="fa-solid fa-user text-2xl mb-1"></i>
                                                <span class="text-[10px] font-bold uppercase tracking-wider">Foto 5 Depan</span>
                                            </div>
                                            <div class="tim-flip-back rounded-2xl bg-sky-50 border-2 border-dashed border-sky-300 text-sky-600 flex flex-col items-center justify-center">
                                                <i class="fa-solid fa-camera-rotate text-2xl mb-1"></i>
                                                <span class="text-[10px] font-bold uppercase tracking-wider">Foto 5 Belakang</span>
                                            </div>
                                        </div>
                                    </div>
                                    <h3 class="text-xs sm:text-sm font-black text-slate-900 leading-snug break-words w-full">Nama Anggota 5</h3>
                                </div>
                            </div>

                            <div class="flex flex-col items-center h-full">
                                <div class="hidden sm:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="tim-3d-card w-full flex-1 bg-white rounded-2xl border border-slate-200 hover:border-sky-400 p-5 shadow-2xs hover:shadow-xl text-center flex flex-col items-center transition duration-300 cursor-pointer" onclick="this.classList.toggle('is-flipped')">
                                    <div class="tim-flip-wrap w-24 h-28 mx-auto mb-3 shrink-0">
                                        <div class="tim-flip-inner">
                                            <div class="tim-flip-front rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center">
                                                <i class="fa-solid fa-user text-2xl mb-1"></i>
                                                <span class="text-[10px] font-bold uppercase tracking-wider">Foto 6 Depan</span>
                                            </div>
                                            <div class="tim-flip-back rounded-2xl bg-sky-50 border-2 border-dashed border-sky-300 text-sky-600 flex flex-col items-center justify-center">
                                                <i class="fa-solid fa-camera-rotate text-2xl mb-1"></i>
                                                <span class="text-[10px] font-bold uppercase tracking-wider">Foto 6 Belakang</span>
                                            </div>
                                        </div>
                                    </div>
                                    <h3 class="text-xs sm:text-sm font-black text-slate-900 leading-snug break-words w-full">Nama Anggota 6</h3>
                                </div>
                            </div>
                        </div>

                        <!-- Garis Penghubung Baris 2 ke Baris 3 -->
                        <div class="w-0.5 h-6 sm:h-7 bg-slate-300"></div>
                        <div class="hidden sm:block w-full max-w-sm h-0.5 bg-slate-300"></div>

                        <!-- Baris 3: 2 Orang -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-2xl w-full mx-auto">
                            <div class="flex flex-col items-center h-full">
                                <div class="hidden sm:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="tim-3d-card w-full flex-1 bg-white rounded-2xl border border-slate-200 hover:border-sky-400 p-5 shadow-2xs hover:shadow-xl text-center flex flex-col items-center transition duration-300 cursor-pointer" onclick="this.classList.toggle('is-flipped')">
                                    <div class="tim-flip-wrap w-24 h-28 mx-auto mb-3 shrink-0">
                                        <div class="tim-flip-inner">
                                            <div class="tim-flip-front rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center">
                                                <i class="fa-solid fa-user text-2xl mb-1"></i>
                                                <span class="text-[10px] font-bold uppercase tracking-wider">Foto 7 Depan</span>
                                            </div>
                                            <div class="tim-flip-back rounded-2xl bg-sky-50 border-2 border-dashed border-sky-300 text-sky-600 flex flex-col items-center justify-center">
                                                <i class="fa-solid fa-camera-rotate text-2xl mb-1"></i>
                                                <span class="text-[10px] font-bold uppercase tracking-wider">Foto 7 Belakang</span>
                                            </div>
                                        </div>
                                    </div>
                                    <h3 class="text-xs sm:text-sm font-black text-slate-900 leading-snug break-words w-full">Nama Anggota 7</h3>
                                </div>
                            </div>

                            <div class="flex flex-col items-center h-full">
                                <div class="hidden sm:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="tim-3d-card w-full flex-1 bg-white rounded-2xl border border-slate-200 hover:border-sky-400 p-5 shadow-2xs hover:shadow-xl text-center flex flex-col items-center transition duration-300 cursor-pointer" onclick="this.classList.toggle('is-flipped')">
                                    <div class="tim-flip-wrap w-24 h-28 mx-auto mb-3 shrink-0">
                                        <div class="tim-flip-inner">
                                            <div class="tim-flip-front rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center">
                                                <i class="fa-solid fa-user text-2xl mb-1"></i>
                                                <span class="text-[10px] font-bold uppercase tracking-wider">Foto 8 Depan</span>
                                            </div>
                                            <div class="tim-flip-back rounded-2xl bg-sky-50 border-2 border-dashed border-sky-300 text-sky-600 flex flex-col items-center justify-center">
                                                <i class="fa-solid fa-camera-rotate text-2xl mb-1"></i>
                                                <span class="text-[10px] font-bold uppercase tracking-wider">Foto 8 Belakang</span>
                                            </div>
                                        </div>
                                    </div>
                                    <h3 class="text-xs sm:text-sm font-black text-slate-900 leading-snug break-words w-full">Nama Anggota 8</h3>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- SLIDE 3D GALERI KEGIATAN -->
            <div id="galeri-3d-section" class="pt-6 border-t border-slate-200" data-aos="fade-up">
                <div class="text-center max-w-2xl mx-auto mb-8">
                    <div class="inline-flex items-center space-x-2 text-xs font-bold text-sky-700 uppercase tracking-wider bg-sky-50 px-3.5 py-1 rounded-full border border-sky-200 mb-2">
                        <i class="fa-solid fa-images text-xs text-sky-600"></i>
                        <span>Dokumentasi Kegiatan</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Galeri KKNT UNDIPA Makassar 2026
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2">
                        Geser ke kiri/kanan atau gunakan tombol navigasi untuk melihat galeri dokumentasi kegiatan.
                    </p>
                </div>

                <div class="relative bg-gradient-to-br from-slate-950 via-slate-900 to-sky-950 rounded-3xl p-5 sm:p-8 lg:p-10 overflow-hidden select-none border border-slate-800 shadow-2xl">
                    <!-- Ambient Glow -->
                    <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-96 h-48 bg-sky-500/20 blur-3xl rounded-full"></div>

                    <!-- Swiper 3D Coverflow -->
                    <div class="swiper galeri-3d-swiper w-full py-6 sm:py-8">
                        <div class="swiper-wrapper items-center">

                            <!-- Slide 1 -->
                            <div class="swiper-slide !w-[270px] sm:!w-[430px] md:!w-[500px] !h-60 sm:!h-72 md:!h-80 rounded-2xl overflow-hidden bg-slate-800 border border-white/20 shadow-2xl relative group">
                                <div class="w-full h-full bg-gradient-to-br from-sky-700 via-sky-900 to-slate-950 flex flex-col items-center justify-center text-white/80 p-4">
                                    <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center mb-3 group-hover:scale-110 transition">
                                        <i class="fa-regular fa-image text-3xl text-sky-300"></i>
                                    </div>
                                    <span class="text-xs font-extrabold uppercase tracking-widest text-sky-200">Foto Galeri 1</span>
                                </div>
                                <span class="absolute top-3 left-3 text-[10px] font-bold px-2.5 py-1 rounded-full bg-slate-950/60 backdrop-blur-md text-sky-200 border border-white/15">
                                    01 / 05
                                </span>
                                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950/95 via-slate-950/70 to-transparent p-4 sm:p-5 text-white">
                                    <span class="text-xs sm:text-sm font-black block">Penerimaan Mahasiswa KKNT</span>
                                    <span class="text-[11px] text-sky-300 font-medium">Kantor Kelurahan Palanro</span>
                                </div>
                            </div>

                            <!-- Slide 2 -->
                            <div class="swiper-slide !w-[270px] sm:!w-[430px] md:!w-[500px] !h-60 sm:!h-72 md:!h-80 rounded-2xl overflow-hidden bg-slate-800 border border-white/20 shadow-2xl relative group">
                                <div class="w-full h-full bg-gradient-to-br from-emerald-700 via-emerald-900 to-slate-950 flex flex-col items-center justify-center text-white/80 p-4">
                                    <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center mb-3 group-hover:scale-110 transition">
                                        <i class="fa-regular fa-image text-3xl text-emerald-300"></i>
                                    </div>
                                    <span class="text-xs font-extrabold uppercase tracking-widest text-emerald-200">Foto Galeri 2</span>
                                </div>
                                <span class="absolute top-3 left-3 text-[10px] font-bold px-2.5 py-1 rounded-full bg-slate-950/60 backdrop-blur-md text-emerald-200 border border-white/15">
                                    02 / 05
                                </span>
                                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950/95 via-slate-950/70 to-transparent p-4 sm:p-5 text-white">
                                    <span class="text-xs sm:text-sm font-black block">Perancangan Sistem Layanan</span>
                                    <span class="text-[11px] text-emerald-300 font-medium">Pengembangan Website Kelurahan</span>
                                </div>
                            </div>

                            <!-- Slide 3 -->
                            <div class="swiper-slide !w-[270px] sm:!w-[430px] md:!w-[500px] !h-60 sm:!h-72 md:!h-80 rounded-2xl overflow-hidden bg-slate-800 border border-white/20 shadow-2xl relative group">
                                <div class="w-full h-full bg-gradient-to-br from-indigo-700 via-indigo-900 to-slate-950 flex flex-col items-center justify-center text-white/80 p-4">
                                    <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center mb-3 group-hover:scale-110 transition">
                                        <i class="fa-regular fa-image text-3xl text-indigo-300"></i>
                                    </div>
                                    <span class="text-xs font-extrabold uppercase tracking-widest text-indigo-200">Foto Galeri 3</span>
                                </div>
                                <span class="absolute top-3 left-3 text-[10px] font-bold px-2.5 py-1 rounded-full bg-slate-950/60 backdrop-blur-md text-indigo-200 border border-white/15">
                                    03 / 05
                                </span>
                                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950/95 via-slate-950/70 to-transparent p-4 sm:p-5 text-white">
                                    <span class="text-xs sm:text-sm font-black block">Pelatihan Perangkat Kelurahan</span>
                                    <span class="text-[11px] text-indigo-300 font-medium">Pengelolaan Panel Admin</span>
                                </div>
                            </div>

                            <!-- Slide 4 -->
                            <div class="swiper-slide !w-[270px] sm:!w-[430px] md:!w-[500px] !h-60 sm:!h-72 md:!h-80 rounded-2xl overflow-hidden bg-slate-800 border border-white/20 shadow-2xl relative group">
                                <div class="w-full h-full bg-gradient-to-br from-amber-700 via-amber-900 to-slate-950 flex flex-col items-center justify-center text-white/80 p-4">
                                    <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center mb-3 group-hover:scale-110 transition">
                                        <i class="fa-regular fa-image text-3xl text-amber-300"></i>
                                    </div>
                                    <span class="text-xs font-extrabold uppercase tracking-widest text-amber-200">Foto Galeri 4</span>
                                </div>
                                <span class="absolute top-3 left-3 text-[10px] font-bold px-2.5 py-1 rounded-full bg-slate-950/60 backdrop-blur-md text-amber-200 border border-white/15">
                                    04 / 05
                                </span>
                                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950/95 via-slate-950/70 to-transparent p-4 sm:p-5 text-white">
                                    <span class="text-xs sm:text-sm font-black block">Sosialisasi Layanan Digital</span>
                                    <span class="text-[11px] text-amber-300 font-medium">Bersama Warga Kelurahan Palanro</span>
                                </div>
                            </div>

                            <!-- Slide 5 -->
                            <div class="swiper-slide !w-[270px] sm:!w-[430px] md:!w-[500px] !h-60 sm:!h-72 md:!h-80 rounded-2xl overflow-hidden bg-slate-800 border border-white/20 shadow-2xl relative group">
                                <div class="w-full h-full bg-gradient-to-br from-rose-700 via-rose-900 to-slate-950 flex flex-col items-center justify-center text-white/80 p-4">
                                    <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center mb-3 group-hover:scale-110 transition">
                                        <i class="fa-regular fa-image text-3xl text-rose-300"></i>
                                    </div>
                                    <span class="text-xs font-extrabold uppercase tracking-widest text-rose-200">Foto Galeri 5</span>
                                </div>
                                <span class="absolute top-3 left-3 text-[10px] font-bold px-2.5 py-1 rounded-full bg-slate-950/60 backdrop-blur-md text-rose-200 border border-white/15">
                                    05 / 05
                                </span>
                                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950/95 via-slate-950/70 to-transparent p-4 sm:p-5 text-white">
                                    <span class="text-xs sm:text-sm font-black block">Dokumentasi Tim KKNT</span>
                                    <span class="text-[11px] text-rose-300 font-medium">KKNT UNDIPA Makassar 2026</span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Kontrol Navigasi Slide 3D -->
                    <div class="mt-2 flex items-center justify-center gap-4 relative z-20">
                        <button type="button" id="galeri-prev-btn" aria-label="Slide Sebelumnya" class="w-10 h-10 rounded-full bg-white/10 hover:bg-sky-500 text-white border border-white/20 flex items-center justify-center transition cursor-pointer shadow-lg">
                            <i class="fa-solid fa-chevron-left text-xs"></i>
                        </button>
                        <div class="galeri-3d-pagination !w-auto flex items-center gap-1.5"></div>
                        <button type="button" id="galeri-next-btn" aria-label="Slide Berikutnya" class="w-10 h-10 rounded-full bg-white/10 hover:bg-sky-500 text-white border border-white/20 flex items-center justify-center transition cursor-pointer shadow-lg">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- TIM PENGEMBANG -->
            <div data-aos="fade-up">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                    <div>
                        <h2 class="text-lg sm:text-xl font-black text-slate-900">Bidang Kontribusi Tim Pengembang</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Kolaborasi mahasiswa KKNT UNDIPA Makassar 2026 bersama aparat Kelurahan Palanro</p>
                    </div>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-700 hover:text-sky-800 bg-sky-50 hover:bg-sky-100 px-3.5 py-2 rounded-xl border border-sky-200 transition self-start sm:self-auto">
                        <i class="fa-solid fa-arrow-left text-[10px]"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-code"></i>
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900">Pengembangan Web</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Perancangan sistem backend, database kependudukan, autentikasi warga &amp; staf, serta integrasi cetak surat.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-palette"></i>
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900">Desain Antarmuka</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Tampilan responsif untuk desktop dan perangkat mobile agar mudah digunakan seluruh lapisan masyarakat.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-database"></i>
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900">Pendataan &amp; Statistik</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Penyusunan struktur organisasi kelurahan, data monografi wilayah, serta rekapitulasi statistik kependudukan.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-handshake"></i>
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900">Pendampingan &amp; Uji Coba</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Pelatihan penggunaan panel admin bagi perangkat kelurahan serta sosialisasi layanan digital kepada warga.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<meta name="robots" content="noindex, nofollow">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
    .tim-flip-wrap {
        perspective: 900px;
    }
    .tim-flip-inner {
        position: relative;
        width: 100%;
        height: 100%;
        transform-style: preserve-3d;
        transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .tim-3d-card:hover .tim-flip-inner,
    .tim-3d-card.is-flipped .tim-flip-inner {
        transform: rotateY(180deg);
    }
    .tim-flip-front,
    .tim-flip-back {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        overflow: hidden;
    }
    .tim-flip-back {
        transform: rotateY(180deg);
    }
    .galeri-3d-swiper .swiper-slide {
        transition: opacity 0.35s ease, box-shadow 0.35s ease;
        opacity: 0.55;
    }
    .galeri-3d-swiper .swiper-slide-active {
        opacity: 1;
        border-color: rgba(56, 189, 248, 0.75);
        box-shadow: 0 25px 50px -12px rgba(14, 165, 233, 0.25);
    }
    .galeri-3d-swiper .swiper-slide-active:hover {
        border-color: rgba(125, 211, 252, 0.95);
        box-shadow: 0 30px 60px -12px rgba(14, 165, 233, 0.45);
    }
    .galeri-3d-pagination .swiper-pagination-bullet {
        width: 8px;
        height: 8px;
        background: rgba(255, 255, 255, 0.35);
        opacity: 1;
        transition: all 0.25s ease;
        margin: 0 !important;
    }
    .galeri-3d-pagination .swiper-pagination-bullet-active {
        width: 24px;
        border-radius: 9999px;
        background: #38bdf8;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swiper === 'undefined') return;
        new Swiper('.galeri-3d-swiper', {
            effect: 'coverflow',
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: 'auto',
            loop: true,
            speed: 650,
            slideToClickedSlide: true,
            autoplay: {
                delay: 3200,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            coverflowEffect: {
                rotate: 26,
                stretch: -16,
                depth: 180,
                modifier: 1.2,
                slideShadows: true,
            },
            pagination: {
                el: '.galeri-3d-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '#galeri-next-btn',
                prevEl: '#galeri-prev-btn',
            },
            keyboard: {
                enabled: true,
            },
        });
    });
</script>
@endpush
