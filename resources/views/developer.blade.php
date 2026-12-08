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
                <div class="bg-gradient-to-b from-sky-50/40 via-white to-slate-50 rounded-2xl sm:rounded-3xl border border-slate-200 p-2.5 sm:p-8">
                    <div class="flex flex-col items-center">

                        <!-- Baris 1: 3 Orang -->
                        <div class="grid grid-cols-3 gap-1.5 sm:gap-4 max-w-4xl w-full mx-auto">
                            <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 hover:border-sky-400 p-2 sm:p-5 shadow-2xs hover:shadow-xl text-center h-full flex flex-col items-center transition duration-300">
                                <div class="w-full max-w-[84px] sm:max-w-none sm:w-40 aspect-[2/3] mx-auto mb-1.5 sm:mb-4 shrink-0 rounded-lg sm:rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden shadow-2xs">
                                    <img src="{{ asset('images/developer/ahmad-raihan.jpg') }}" alt="AHMAD RAIHAN NOOR AZHAR" class="w-full h-full object-cover object-top">
                                </div>
                                <h3 class="text-[9px] sm:text-sm font-black text-slate-900 leading-tight sm:leading-snug break-words w-full">AHMAD RAIHAN NOOR AZHAR</h3>
                            </div>

                            <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 hover:border-sky-400 p-2 sm:p-5 shadow-2xs hover:shadow-xl text-center h-full flex flex-col items-center transition duration-300">
                                <div class="w-full max-w-[84px] sm:max-w-none sm:w-40 aspect-[2/3] mx-auto mb-1.5 sm:mb-4 shrink-0 rounded-lg sm:rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden shadow-2xs">
                                    <img src="{{ asset('images/developer/jurnalia.jpg') }}" alt="JURNALIA ALTIRSA MADETEN" class="w-full h-full object-cover object-top">
                                </div>
                                <h3 class="text-[9px] sm:text-sm font-black text-slate-900 leading-tight sm:leading-snug break-words w-full">JURNALIA ALTIRSA MADETEN</h3>
                            </div>

                            <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 hover:border-sky-400 p-2 sm:p-5 shadow-2xs hover:shadow-xl text-center h-full flex flex-col items-center transition duration-300">
                                <div class="w-full max-w-[84px] sm:max-w-none sm:w-40 aspect-[2/3] mx-auto mb-1.5 sm:mb-4 shrink-0 rounded-lg sm:rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden shadow-2xs">
                                    <img src="{{ asset('images/developer/rahil.jpg') }}" alt="RAHIL RAHMAT HAMID" class="w-full h-full object-cover object-top">
                                </div>
                                <h3 class="text-[9px] sm:text-sm font-black text-slate-900 leading-tight sm:leading-snug break-words w-full">RAHIL RAHMAT HAMID</h3>
                            </div>
                        </div>

                        <!-- Garis Penghubung Baris 1 ke Baris 2 -->
                        <div class="w-0.5 h-3.5 sm:h-7 bg-slate-300"></div>
                        <div class="w-2/3 max-w-2xl h-0.5 bg-slate-300"></div>

                        <!-- Baris 2: 3 Orang -->
                        <div class="grid grid-cols-3 gap-1.5 sm:gap-4 max-w-4xl w-full mx-auto">
                            <div class="flex flex-col items-center h-full">
                                <div class="w-0.5 h-3 sm:h-5 bg-slate-300"></div>
                                <div class="w-full flex-1 bg-white rounded-xl sm:rounded-2xl border border-slate-200 hover:border-sky-400 p-2 sm:p-5 shadow-2xs hover:shadow-xl text-center flex flex-col items-center transition duration-300">
                                    <div class="w-full max-w-[84px] sm:max-w-none sm:w-40 aspect-[2/3] mx-auto mb-1.5 sm:mb-4 shrink-0 rounded-lg sm:rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden shadow-2xs">
                                        <img src="{{ asset('images/developer/jessica.jpg') }}" alt="JESSICA AGNESIA URIA" class="w-full h-full object-cover object-top">
                                    </div>
                                    <h3 class="text-[9px] sm:text-sm font-black text-slate-900 leading-tight sm:leading-snug break-words w-full">JESSICA AGNESIA URIA</h3>
                                </div>
                            </div>

                            <div class="flex flex-col items-center h-full">
                                <div class="w-0.5 h-3 sm:h-5 bg-slate-300"></div>
                                <div class="w-full flex-1 bg-white rounded-xl sm:rounded-2xl border border-slate-200 hover:border-sky-400 p-2 sm:p-5 shadow-2xs hover:shadow-xl text-center flex flex-col items-center transition duration-300">
                                    <div class="w-full max-w-[84px] sm:max-w-none sm:w-40 aspect-[2/3] mx-auto mb-1.5 sm:mb-4 shrink-0 rounded-lg sm:rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden shadow-2xs">
                                        <img src="{{ asset('images/developer/elda.jpg') }}" alt="ELDA SILAMBA" class="w-full h-full object-cover object-top">
                                    </div>
                                    <h3 class="text-[9px] sm:text-sm font-black text-slate-900 leading-tight sm:leading-snug break-words w-full">ELDA SILAMBA</h3>
                                </div>
                            </div>

                            <div class="flex flex-col items-center h-full">
                                <div class="w-0.5 h-3 sm:h-5 bg-slate-300"></div>
                                <div class="w-full flex-1 bg-white rounded-xl sm:rounded-2xl border border-slate-200 hover:border-sky-400 p-2 sm:p-5 shadow-2xs hover:shadow-xl text-center flex flex-col items-center transition duration-300">
                                    <div class="w-full max-w-[84px] sm:max-w-none sm:w-40 aspect-[2/3] mx-auto mb-1.5 sm:mb-4 shrink-0 rounded-lg sm:rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden shadow-2xs">
                                        <img src="{{ asset('images/developer/fransiska.jpg') }}" alt="FRANSISKA TUMANAN" class="w-full h-full object-cover object-top">
                                    </div>
                                    <h3 class="text-[9px] sm:text-sm font-black text-slate-900 leading-tight sm:leading-snug break-words w-full">FRANSISKA TUMANAN</h3>
                                </div>
                            </div>
                        </div>

                        <!-- Garis Penghubung Baris 2 ke Baris 3 -->
                        <div class="w-0.5 h-3.5 sm:h-7 bg-slate-300"></div>
                        <div class="w-[38%] sm:w-full max-w-sm h-0.5 bg-slate-300"></div>

                        <!-- Baris 3: 2 Orang -->
                        <div class="grid grid-cols-2 gap-1.5 sm:gap-4 w-[76%] sm:w-full max-w-2xl mx-auto">
                            <div class="flex flex-col items-center h-full">
                                <div class="w-0.5 h-3 sm:h-5 bg-slate-300"></div>
                                <div class="w-full flex-1 bg-white rounded-xl sm:rounded-2xl border border-slate-200 hover:border-sky-400 p-2 sm:p-5 shadow-2xs hover:shadow-xl text-center flex flex-col items-center transition duration-300">
                                    <div class="w-full max-w-[84px] sm:max-w-none sm:w-40 aspect-[2/3] mx-auto mb-1.5 sm:mb-4 shrink-0 rounded-lg sm:rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden shadow-2xs">
                                        <img src="{{ asset('images/developer/giovano.jpg') }}" alt="GIOVANO HIZKIA LATI" class="w-full h-full object-cover object-top">
                                    </div>
                                    <h3 class="text-[9px] sm:text-sm font-black text-slate-900 leading-tight sm:leading-snug break-words w-full">GIOVANO HIZKIA LATI</h3>
                                </div>
                            </div>

                            <div class="flex flex-col items-center h-full">
                                <div class="w-0.5 h-3 sm:h-5 bg-slate-300"></div>
                                <div class="w-full flex-1 bg-white rounded-xl sm:rounded-2xl border border-slate-200 hover:border-sky-400 p-2 sm:p-5 shadow-2xs hover:shadow-xl text-center flex flex-col items-center transition duration-300">
                                    <div class="w-full max-w-[84px] sm:max-w-none sm:w-40 aspect-[2/3] mx-auto mb-1.5 sm:mb-4 shrink-0 rounded-lg sm:rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden shadow-2xs">
                                        <img src="{{ asset('images/developer/euanggelion.jpg') }}" alt="EUANGGELION KODO TODINGAN" class="w-full h-full object-cover object-top">
                                    </div>
                                    <h3 class="text-[9px] sm:text-sm font-black text-slate-900 leading-tight sm:leading-snug break-words w-full">EUANGGELION KODO TODINGAN</h3>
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
                    @php
                        $galeriSlides = [
                            ['img' => 'images/developer/galeri/galeri-1.jpg', 'judul' => 'Penerimaan Mahasiswa KKNT', 'sub' => 'Kantor Kelurahan Palanro', 'bg' => 'from-sky-700 via-sky-900 to-slate-950', 'icon' => 'text-sky-300', 'badge' => 'text-sky-200', 'caption' => 'text-sky-300'],
                            ['img' => 'images/developer/galeri/galeri-2.jpg', 'portrait' => true, 'judul' => 'Perancangan Sistem Layanan', 'sub' => 'Pengembangan Website Kelurahan', 'bg' => 'from-emerald-700 via-emerald-900 to-slate-950', 'icon' => 'text-emerald-300', 'badge' => 'text-emerald-200', 'caption' => 'text-emerald-300'],
                            ['img' => 'images/developer/galeri/galeri-3.jpg', 'judul' => 'Pelatihan Perangkat Kelurahan', 'sub' => 'Pengelolaan Panel Admin', 'bg' => 'from-indigo-700 via-indigo-900 to-slate-950', 'icon' => 'text-indigo-300', 'badge' => 'text-indigo-200', 'caption' => 'text-indigo-300'],
                            ['img' => 'images/developer/galeri/galeri-4.jpg', 'judul' => 'Sosialisasi Layanan Digital', 'sub' => 'Bersama Warga Kelurahan Palanro', 'bg' => 'from-amber-700 via-amber-900 to-slate-950', 'icon' => 'text-amber-300', 'badge' => 'text-amber-200', 'caption' => 'text-amber-300'],
                            ['img' => 'images/developer/galeri/galeri-5.jpg', 'judul' => 'Dokumentasi Tim KKNT', 'sub' => 'KKNT UNDIPA Makassar 2026', 'bg' => 'from-rose-700 via-rose-900 to-slate-950', 'icon' => 'text-rose-300', 'badge' => 'text-rose-200', 'caption' => 'text-rose-300'],
                            ['img' => 'images/developer/galeri/galeri-6.jpg', 'judul' => 'Observasi Wilayah & Lingkungan', 'sub' => 'Pendataan Kelurahan Palanro', 'bg' => 'from-cyan-700 via-cyan-900 to-slate-950', 'icon' => 'text-cyan-300', 'badge' => 'text-cyan-200', 'caption' => 'text-cyan-300'],
                            ['img' => 'images/developer/galeri/galeri-7.jpg', 'judul' => 'Koordinasi Aparat Kelurahan', 'sub' => 'Sinergi Program Kerja KKNT', 'bg' => 'from-violet-700 via-violet-900 to-slate-950', 'icon' => 'text-violet-300', 'badge' => 'text-violet-200', 'caption' => 'text-violet-300'],
                            ['img' => 'images/developer/galeri/galeri-8.jpg', 'judul' => 'Digitalisasi Arsip & Surat', 'sub' => 'Layanan Administrasi Terpadu', 'bg' => 'from-teal-700 via-teal-900 to-slate-950', 'icon' => 'text-teal-300', 'badge' => 'text-teal-200', 'caption' => 'text-teal-300'],
                            ['img' => 'images/developer/galeri/galeri-9.jpg', 'judul' => 'Pendampingan Warga', 'sub' => 'Penggunaan Layanan Mandiri', 'bg' => 'from-orange-700 via-orange-900 to-slate-950', 'icon' => 'text-orange-300', 'badge' => 'text-orange-200', 'caption' => 'text-orange-300'],
                            ['img' => null, 'judul' => 'Kegiatan Jumat Bersih', 'sub' => 'Kerja Bakti Lingkungan Palanro', 'bg' => 'from-lime-700 via-lime-900 to-slate-950', 'icon' => 'text-lime-300', 'badge' => 'text-lime-200', 'caption' => 'text-lime-300'],
                            ['img' => null, 'judul' => 'Evaluasi & Uji Coba Sistem', 'sub' => 'Kantor Kelurahan Palanro', 'bg' => 'from-fuchsia-700 via-fuchsia-900 to-slate-950', 'icon' => 'text-fuchsia-300', 'badge' => 'text-fuchsia-200', 'caption' => 'text-fuchsia-300'],
                            ['img' => null, 'judul' => 'Penarikan & Penyerahan Sistem', 'sub' => 'KKNT UNDIPA Makassar 2026', 'bg' => 'from-blue-700 via-blue-900 to-slate-950', 'icon' => 'text-blue-300', 'badge' => 'text-blue-200', 'caption' => 'text-blue-300'],
                        ];
                    @endphp
                    <div class="swiper galeri-3d-swiper w-full py-6 sm:py-8">
                        <div class="swiper-wrapper items-center">
                            @foreach ($galeriSlides as $idx => $slide)
                                @php $num = str_pad($idx + 1, 2, '0', STR_PAD_LEFT); @endphp
                                <!-- Slide {{ $idx + 1 }} -->
                                <div class="swiper-slide {{ !empty($slide['portrait']) ? '!w-[160px] sm:!w-[192px] md:!w-[214px]' : '!w-[270px] sm:!w-[430px] md:!w-[500px]' }} !h-60 sm:!h-72 md:!h-80 rounded-2xl overflow-hidden bg-slate-800 border border-white/20 shadow-2xl relative group">
                                    @if (!empty($slide['img']))
                                        <img src="{{ asset($slide['img']) }}" alt="{{ $slide['judul'] }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br {{ $slide['bg'] }} flex flex-col items-center justify-center text-white/80 p-4">
                                            <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center mb-3 group-hover:scale-110 transition">
                                                <i class="fa-regular fa-image text-3xl {{ $slide['icon'] }}"></i>
                                            </div>
                                            <span class="text-xs font-extrabold uppercase tracking-widest {{ $slide['badge'] }}">Foto Galeri {{ $idx + 1 }}</span>
                                        </div>
                                    @endif
                                    <span class="absolute top-3 left-3 z-20 text-[10px] font-bold px-2.5 py-1 rounded-full bg-slate-950/60 backdrop-blur-md {{ $slide['badge'] }} border border-white/15">
                                        {{ $num }} / 12
                                    </span>
                                    <div class="absolute bottom-0 inset-x-0 z-20 bg-gradient-to-t from-slate-950/90 via-slate-950/55 to-transparent pt-8 pb-3.5 px-4 sm:px-5 text-white">
                                        <span class="text-xs sm:text-sm font-black block">{{ $slide['judul'] }}</span>
                                        <span class="text-[11px] {{ $slide['caption'] }} font-medium">{{ $slide['sub'] }}</span>
                                    </div>
                                </div>
                            @endforeach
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
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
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
