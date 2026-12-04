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
                            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs text-center h-full flex flex-col items-center">
                                <div class="w-24 h-28 mx-auto rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center mb-3 shrink-0">
                                    <i class="fa-solid fa-user text-2xl mb-1"></i>
                                    <span class="text-[10px] font-bold uppercase tracking-wider">Foto 1</span>
                                </div>
                                <h3 class="text-xs sm:text-sm font-black text-slate-900 leading-snug break-words w-full">Ahmad Raihan Noor Azhar</h3>
                            </div>

                            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs text-center h-full flex flex-col items-center">
                                <div class="w-24 h-28 mx-auto rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center mb-3 shrink-0">
                                    <i class="fa-solid fa-user text-2xl mb-1"></i>
                                    <span class="text-[10px] font-bold uppercase tracking-wider">Foto 2</span>
                                </div>
                                <h3 class="text-xs sm:text-sm font-black text-slate-900 leading-snug break-words w-full">Jurnalia Altirsa Madeten</h3>
                            </div>

                            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs text-center h-full flex flex-col items-center">
                                <div class="w-24 h-28 mx-auto rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center mb-3 shrink-0">
                                    <i class="fa-solid fa-user text-2xl mb-1"></i>
                                    <span class="text-[10px] font-bold uppercase tracking-wider">Foto 3</span>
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
                                <div class="w-full flex-1 bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs text-center flex flex-col items-center">
                                    <div class="w-24 h-28 mx-auto rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center mb-3 shrink-0">
                                        <i class="fa-solid fa-user text-2xl mb-1"></i>
                                        <span class="text-[10px] font-bold uppercase tracking-wider">Foto 4</span>
                                    </div>
                                    <h3 class="text-xs sm:text-sm font-black text-slate-900 leading-snug break-words w-full">Nama Anggota 4</h3>
                                </div>
                            </div>

                            <div class="flex flex-col items-center h-full">
                                <div class="hidden sm:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="w-full flex-1 bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs text-center flex flex-col items-center">
                                    <div class="w-24 h-28 mx-auto rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center mb-3 shrink-0">
                                        <i class="fa-solid fa-user text-2xl mb-1"></i>
                                        <span class="text-[10px] font-bold uppercase tracking-wider">Foto 5</span>
                                    </div>
                                    <h3 class="text-xs sm:text-sm font-black text-slate-900 leading-snug break-words w-full">Nama Anggota 5</h3>
                                </div>
                            </div>

                            <div class="flex flex-col items-center h-full">
                                <div class="hidden sm:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="w-full flex-1 bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs text-center flex flex-col items-center">
                                    <div class="w-24 h-28 mx-auto rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center mb-3 shrink-0">
                                        <i class="fa-solid fa-user text-2xl mb-1"></i>
                                        <span class="text-[10px] font-bold uppercase tracking-wider">Foto 6</span>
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
                                <div class="w-full flex-1 bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs text-center flex flex-col items-center">
                                    <div class="w-24 h-28 mx-auto rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center mb-3 shrink-0">
                                        <i class="fa-solid fa-user text-2xl mb-1"></i>
                                        <span class="text-[10px] font-bold uppercase tracking-wider">Foto 7</span>
                                    </div>
                                    <h3 class="text-xs sm:text-sm font-black text-slate-900 leading-snug break-words w-full">Nama Anggota 7</h3>
                                </div>
                            </div>

                            <div class="flex flex-col items-center h-full">
                                <div class="hidden sm:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="w-full flex-1 bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs text-center flex flex-col items-center">
                                    <div class="w-24 h-28 mx-auto rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center mb-3 shrink-0">
                                        <i class="fa-solid fa-user text-2xl mb-1"></i>
                                        <span class="text-[10px] font-bold uppercase tracking-wider">Foto 8</span>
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

                <div class="relative bg-gradient-to-b from-slate-900 to-sky-950 rounded-3xl p-5 sm:p-8 overflow-hidden select-none">
                    <!-- Stage 3D Coverflow -->
                    <div id="galeri-3d-stage"
                         class="relative h-72 sm:h-80 md:h-96 w-full flex items-center justify-center cursor-grab active:cursor-grabbing touch-pan-y"
                         style="perspective: 1200px;">

                        <!-- Slide 1 -->
                        <div class="galeri-3d-slide absolute w-[280px] sm:w-[440px] md:w-[520px] h-60 sm:h-72 md:h-80 rounded-2xl overflow-hidden bg-slate-800 border border-white/15 shadow-2xl transition-all duration-500 ease-out"
                             data-index="0">
                            <div class="w-full h-full bg-gradient-to-br from-sky-800 to-slate-900 flex flex-col items-center justify-center text-white/70 p-4">
                                <i class="fa-regular fa-image text-4xl mb-2 text-sky-300"></i>
                                <span class="text-xs font-bold uppercase tracking-wider">Foto Galeri 1</span>
                            </div>
                            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950/90 via-slate-950/60 to-transparent p-3.5 text-white">
                                <span class="text-xs font-extrabold block">Penerimaan Mahasiswa KKNT</span>
                                <span class="text-[10px] text-sky-300">Kantor Kelurahan Palanro</span>
                            </div>
                        </div>

                        <!-- Slide 2 -->
                        <div class="galeri-3d-slide absolute w-[280px] sm:w-[440px] md:w-[520px] h-60 sm:h-72 md:h-80 rounded-2xl overflow-hidden bg-slate-800 border border-white/15 shadow-2xl transition-all duration-500 ease-out"
                             data-index="1">
                            <div class="w-full h-full bg-gradient-to-br from-emerald-800 to-slate-900 flex flex-col items-center justify-center text-white/70 p-4">
                                <i class="fa-regular fa-image text-4xl mb-2 text-emerald-300"></i>
                                <span class="text-xs font-bold uppercase tracking-wider">Foto Galeri 2</span>
                            </div>
                            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950/90 via-slate-950/60 to-transparent p-3.5 text-white">
                                <span class="text-xs font-extrabold block">Perancangan Sistem Layanan</span>
                                <span class="text-[10px] text-emerald-300">Pengembangan Website Kelurahan</span>
                            </div>
                        </div>

                        <!-- Slide 3 -->
                        <div class="galeri-3d-slide absolute w-[280px] sm:w-[440px] md:w-[520px] h-60 sm:h-72 md:h-80 rounded-2xl overflow-hidden bg-slate-800 border border-white/15 shadow-2xl transition-all duration-500 ease-out"
                             data-index="2">
                            <div class="w-full h-full bg-gradient-to-br from-indigo-800 to-slate-900 flex flex-col items-center justify-center text-white/70 p-4">
                                <i class="fa-regular fa-image text-4xl mb-2 text-indigo-300"></i>
                                <span class="text-xs font-bold uppercase tracking-wider">Foto Galeri 3</span>
                            </div>
                            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950/90 via-slate-950/60 to-transparent p-3.5 text-white">
                                <span class="text-xs font-extrabold block">Pelatihan Perangkat Kelurahan</span>
                                <span class="text-[10px] text-indigo-300">Pengelolaan Panel Admin</span>
                            </div>
                        </div>

                        <!-- Slide 4 -->
                        <div class="galeri-3d-slide absolute w-[280px] sm:w-[440px] md:w-[520px] h-60 sm:h-72 md:h-80 rounded-2xl overflow-hidden bg-slate-800 border border-white/15 shadow-2xl transition-all duration-500 ease-out"
                             data-index="3">
                            <div class="w-full h-full bg-gradient-to-br from-amber-800 to-slate-900 flex flex-col items-center justify-center text-white/70 p-4">
                                <i class="fa-regular fa-image text-4xl mb-2 text-amber-300"></i>
                                <span class="text-xs font-bold uppercase tracking-wider">Foto Galeri 4</span>
                            </div>
                            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950/90 via-slate-950/60 to-transparent p-3.5 text-white">
                                <span class="text-xs font-extrabold block">Sosialisasi Layanan Digital</span>
                                <span class="text-[10px] text-amber-300">Bersama Warga Kelurahan Palanro</span>
                            </div>
                        </div>

                        <!-- Slide 5 -->
                        <div class="galeri-3d-slide absolute w-[280px] sm:w-[440px] md:w-[520px] h-60 sm:h-72 md:h-80 rounded-2xl overflow-hidden bg-slate-800 border border-white/15 shadow-2xl transition-all duration-500 ease-out"
                             data-index="4">
                            <div class="w-full h-full bg-gradient-to-br from-rose-800 to-slate-900 flex flex-col items-center justify-center text-white/70 p-4">
                                <i class="fa-regular fa-image text-4xl mb-2 text-rose-300"></i>
                                <span class="text-xs font-bold uppercase tracking-wider">Foto Galeri 5</span>
                            </div>
                            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950/90 via-slate-950/60 to-transparent p-3.5 text-white">
                                <span class="text-xs font-extrabold block">Dokumentasi Tim KKNT</span>
                                <span class="text-[10px] text-rose-300">KKNT UNDIPA Makassar 2026</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kontrol Navigasi Slide 3D -->
                    <div class="mt-4 flex items-center justify-center gap-3">
                        <button type="button" onclick="geserGaleri3D(-1)" aria-label="Slide Sebelumnya" class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/15 flex items-center justify-center transition cursor-pointer">
                            <i class="fa-solid fa-chevron-left text-xs"></i>
                        </button>
                        <div class="flex items-center gap-1.5" id="galeri-3d-dots">
                            <button type="button" onclick="setGaleri3D(0)" class="galeri-dot w-6 h-2 rounded-full bg-sky-400 transition-all cursor-pointer"></button>
                            <button type="button" onclick="setGaleri3D(1)" class="galeri-dot w-2 h-2 rounded-full bg-white/30 transition-all cursor-pointer"></button>
                            <button type="button" onclick="setGaleri3D(2)" class="galeri-dot w-2 h-2 rounded-full bg-white/30 transition-all cursor-pointer"></button>
                            <button type="button" onclick="setGaleri3D(3)" class="galeri-dot w-2 h-2 rounded-full bg-white/30 transition-all cursor-pointer"></button>
                            <button type="button" onclick="setGaleri3D(4)" class="galeri-dot w-2 h-2 rounded-full bg-white/30 transition-all cursor-pointer"></button>
                        </div>
                        <button type="button" onclick="geserGaleri3D(1)" aria-label="Slide Berikutnya" class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/15 flex items-center justify-center transition cursor-pointer">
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

@push('scripts')
<script>
    (function initGaleri3DCoverflow() {
        const stage = document.getElementById('galeri-3d-stage');
        const slides = Array.from(document.querySelectorAll('.galeri-3d-slide'));
        const dots = Array.from(document.querySelectorAll('.galeri-dot'));
        if (!stage || !slides.length) return;

        let active = 0;
        let autoTimer = null;
        let startX = 0;
        let isDragging = false;
        const total = slides.length;

        function render() {
            const sideShift = window.innerWidth < 640 ? 185 : (window.innerWidth < 768 ? 270 : 320);
            const farShift = sideShift + 140;

            slides.forEach((slide, i) => {
                let offset = i - active;
                if (offset > total / 2) offset -= total;
                if (offset < -total / 2) offset += total;

                const abs = Math.abs(offset);
                if (abs === 0) {
                    slide.style.transform = 'translateX(0px) translateZ(60px) rotateY(0deg) scale(1)';
                    slide.style.opacity = '1';
                    slide.style.zIndex = '30';
                } else if (abs === 1) {
                    const dir = offset > 0 ? 1 : -1;
                    slide.style.transform = `translateX(${dir * sideShift}px) translateZ(-60px) rotateY(${-dir * 26}deg) scale(0.84)`;
                    slide.style.opacity = '0.78';
                    slide.style.zIndex = '20';
                } else {
                    const dir = offset > 0 ? 1 : -1;
                    slide.style.transform = `translateX(${dir * farShift}px) translateZ(-160px) rotateY(${-dir * 38}deg) scale(0.68)`;
                    slide.style.opacity = '0';
                    slide.style.zIndex = '10';
                }
            });

            dots.forEach((dot, i) => {
                if (i === active) {
                    dot.classList.remove('w-2', 'bg-white/30');
                    dot.classList.add('w-6', 'bg-sky-400');
                } else {
                    dot.classList.remove('w-6', 'bg-sky-400');
                    dot.classList.add('w-2', 'bg-white/30');
                }
            });
        }

        window.addEventListener('resize', render);

        function startAuto() {
            if (autoTimer) clearInterval(autoTimer);
            autoTimer = setInterval(() => {
                active = (active + 1) % total;
                render();
            }, 3500);
        }

        window.geserGaleri3D = function(step) {
            active = (active + step + total) % total;
            render();
            startAuto();
        };

        window.setGaleri3D = function(idx) {
            active = idx;
            render();
            startAuto();
        };

        slides.forEach((slide, idx) => {
            slide.addEventListener('click', () => {
                if (idx !== active) {
                    window.setGaleri3D(idx);
                }
            });
        });

        stage.addEventListener('pointerdown', (e) => {
            isDragging = true;
            startX = e.clientX;
        });

        window.addEventListener('pointerup', (e) => {
            if (!isDragging) return;
            isDragging = false;
            const diff = e.clientX - startX;
            if (Math.abs(diff) > 35) {
                window.geserGaleri3D(diff < 0 ? 1 : -1);
            }
        });

        render();
        startAuto();
    })();
</script>
@endpush
