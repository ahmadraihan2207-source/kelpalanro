@extends('layouts.main')

@section('title', 'Pemerintah Kelurahan Palanro - Layanan Publik & Informasi Warga')

@section('content')

    <!-- SECTION 1: HERO SECTION FULL-WIDTH DENGAN ANIMASI AOS -->
    <section id="hero" class="w-full min-h-[calc(100vh-4rem)] flex items-center bg-gradient-to-b from-sky-50/60 via-white to-slate-50/80 py-6 sm:py-10 lg:py-14 px-4 sm:px-8 lg:px-12 xl:px-16 relative overflow-hidden">
        
        <!-- Foto Tugu Mallusetasi (Tanpa Pemandangan, Menyatu Bersih dengan Latar) -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none select-none overflow-hidden">
            <img src="{{ asset('images/tugu-mallusetasi.jpg') }}" alt="Tugu Mallusetasi Kelurahan Palanro" class="h-[92%] w-auto max-w-none object-contain mix-blend-multiply opacity-85 contrast-[1.05]">
        </div>
        <!-- Fade Halus Sisi Kiri agar Teks Tetap Kontras & Mudah Dibaca -->
        <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(90deg, rgba(255,255,255,0.88) 0%, rgba(255,255,255,0.60) 38%, rgba(255,255,255,0) 60%);"></div>

        <div class="w-full max-w-[1400px] mx-auto relative z-10">
            
            <!-- Running / Highlight Announcement Ticker -->
            <div data-aos="fade-down" data-aos-duration="600" class="mb-5 sm:mb-6 inline-flex max-w-full items-center gap-2 sm:gap-2.5 bg-white/95 border border-sky-200/80 px-3 sm:px-3.5 py-1.5 rounded-full shadow-xs text-xs font-semibold text-sky-800 overflow-hidden">
                <i class="fa-solid fa-bullhorn text-sky-600 text-xs flex-shrink-0"></i>
                <span class="text-sky-600 font-bold uppercase tracking-wider text-[10px] whitespace-nowrap flex-shrink-0">Website Resmi</span>
                <span class="text-slate-300 flex-shrink-0">|</span>
                <span class="text-slate-700 truncate min-w-0 flex-1 sm:flex-initial sm:max-w-md lg:max-w-xl">{{ $runningAnnouncement }}</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <!-- Kolom Kiri: Teks Utama & Komponen Layanan Cepat (Lebar: 7 Kolom) -->
                <div class="lg:col-span-7 text-center lg:text-left">
                    
                    <h1 data-aos="fade-up" data-aos-delay="100" class="text-3xl sm:text-5xl xl:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.15] sm:leading-[1.15]">
                        Pelayanan Publik Cepat & Terpadu <br class="hidden sm:inline">
                        <span class="text-sky-600 font-black inline-block drop-shadow-xs">
                            {{ $profil->nama_kelurahan ?? 'Kelurahan Palanro' }}
                        </span>
                    </h1>

                    <p data-aos="fade-up" data-aos-delay="200" class="mt-4 text-sm sm:text-base text-slate-700 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-medium">
                        Kini urusan administrasi surat kependudukan, pelaporan keluhan warga, dan pemantauan transparansi program kelurahan dapat dilakukan secara mandiri dari genggaman Anda.
                    </p>

                    <!-- Komponen Tambahan 1: Quick Search / Tracking Resi / NIK -->
                    <div data-aos="fade-up" data-aos-delay="300" class="mt-6 max-w-xl mx-auto lg:mx-0">
                        <form action="{{ route('layanan') }}" method="GET" class="flex items-center p-1.5 bg-white border border-slate-200 rounded-2xl shadow-sm focus-within:border-sky-500 focus-within:ring-2 focus-within:ring-sky-100 transition">
                            <div class="pl-3.5 pr-2 text-sky-500">
                                <i class="fa-solid fa-magnifying-glass text-sm"></i>
                            </div>
                            <input type="text" name="track" placeholder="Lacak status surat / pengaduan Anda (masukkan NIK atau No. Tiket)..." 
                                class="w-full text-xs sm:text-sm bg-transparent border-none text-slate-800 placeholder:text-slate-400 focus:outline-none">
                            <button type="submit" 
                                class="px-4 py-2 bg-sky-500 hover:bg-sky-600 text-white font-semibold text-xs rounded-xl shadow-xs transition duration-150 flex items-center space-x-1.5 flex-shrink-0">
                                <span>Cari</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Tombol Aksi Utama -->
                    <div data-aos="fade-up" data-aos-delay="400" class="mt-6 flex flex-col sm:flex-row items-center justify-center lg:justify-start space-y-2.5 sm:space-y-0 sm:space-x-3">
                        <a href="{{ route('layanan') }}" 
                            class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-6 py-3 bg-sky-500 hover:bg-sky-600 text-white font-semibold text-sm rounded-xl shadow-sm transition duration-150">
                            <i class="fa-solid fa-file-pen text-xs"></i>
                            <span>Ajukan Surat Sekarang</span>
                        </a>
                        <a href="{{ route('pengaduan') }}" 
                            class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-6 py-3 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm rounded-xl border border-slate-200 shadow-sm transition duration-150">
                            <i class="fa-regular fa-comment-dots text-sky-500 text-sm"></i>
                            <span>Sampaikan Pengaduan</span>
                        </a>
                    </div>

                    <!-- Komponen Tambahan 2: Shortcut Layanan Populer -->
                    <div data-aos="fade-up" data-aos-delay="500" class="mt-6 pt-5 border-t border-slate-200/60">
                        <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider block mb-2">
                            Pilihan Layanan Cepat:
                        </span>
                        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-1.5 text-xs">
                            <a href="{{ route('layanan', ['jenis' => 'Surat Keterangan Usaha (SKU)']) }}" class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-lg bg-white border border-slate-200/80 text-slate-600 hover:border-sky-300 hover:text-sky-600 transition shadow-2xs">
                                <i class="fa-solid fa-file-invoice text-sky-500 text-xs"></i>
                                <span>Ket. Usaha (SKU)</span>
                            </a>
                            <a href="{{ route('layanan', ['jenis' => 'Surat Keterangan Domisili']) }}" class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-lg bg-white border border-slate-200/80 text-slate-600 hover:border-sky-300 hover:text-sky-600 transition shadow-2xs">
                                <i class="fa-solid fa-house-chimney text-sky-500 text-xs"></i>
                                <span>Domisili Warga</span>
                            </a>
                            <a href="{{ route('layanan', ['jenis' => 'Surat Pengantar Nikah (Model N1 - N4)']) }}" class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-lg bg-white border border-slate-200/80 text-slate-600 hover:border-sky-300 hover:text-sky-600 transition shadow-2xs">
                                <i class="fa-solid fa-ring text-sky-500 text-xs"></i>
                                <span>Pengantar Nikah (N1-N5)</span>
                            </a>
                            <a href="{{ route('pengaduan') }}" class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-lg bg-white border border-slate-200/80 text-slate-600 hover:border-sky-300 hover:text-sky-600 transition shadow-2xs">
                                <i class="fa-solid fa-bullhorn text-sky-500 text-xs"></i>
                                <span>Lapor Keluhan</span>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Kolom Kanan: Card Foto Pak Lurah Full dengan Floating Badges (Lebar: 5 Kolom) -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative w-full max-w-md" data-aos="zoom-in" data-aos-delay="300">
                        
                        <!-- Glow Halus di Belakang Kartu -->
                        <div class="absolute -inset-2 bg-gradient-to-r from-sky-400 to-blue-500 rounded-3xl blur-xl opacity-20"></div>

                        <!-- Floating Badge 1 (Kiri Atas - Terhubung Statistik Kuantitatif Kelurahan) -->
                        <div data-aos="fade-right" data-aos-delay="500" class="hidden sm:flex absolute -top-3.5 -left-3 z-20 items-center space-x-2.5 bg-white px-3.5 py-2 rounded-2xl shadow-lg border border-slate-200/90 text-xs">
                            <div class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                                <i class="fa-solid fa-users text-sm"></i>
                            </div>
                            <div class="text-left">
                                @if(($sambutan['stat_mode'] ?? 'auto') === 'manual')
                                    <span class="font-bold text-slate-800 block leading-tight">
                                        {{ $sambutan['stat_penduduk'] ?? ($sambutan['stat_badge_1_judul'] ?? '5.420+ Jiwa') }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">
                                        {{ $sambutan['stat_penduduk_sub'] ?? ($sambutan['stat_badge_1_sub'] ?? 'Total Penduduk Terdata') }}
                                    </span>
                                @else
                                    <span class="font-bold text-slate-800 block leading-tight">
                                        {{ $stats['totalWarga'] > 0 ? number_format($stats['totalWarga'], 0, ',', '.') . ' Warga' : ($sambutan['stat_penduduk'] ?? '5.420+ Jiwa') }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">
                                        {{ $sambutan['stat_penduduk_sub'] ?? 'Total Penduduk Terdata' }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Floating Badge 2 (Kanan Bawah - Terhubung Statistik Kuantitatif Wilayah) -->
                        <div data-aos="fade-left" data-aos-delay="600" class="hidden sm:flex absolute -bottom-3.5 -right-3 z-20 items-center space-x-2.5 bg-white px-3.5 py-2.5 rounded-2xl shadow-lg border border-slate-200/90 text-xs">
                            <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-city text-sm"></i>
                            </div>
                            <div class="text-left">
                                <span class="font-bold text-slate-800 block leading-tight">
                                    {{ $sambutan['stat_lingkungan'] ?? ($sambutan['stat_badge_2_judul'] ?? '4 Lingkungan / 16 RT') }}
                                </span>
                                <span class="text-[10px] text-slate-400">
                                    {{ $sambutan['stat_luas'] ?? '8,45 km² Luas Wilayah' }}
                                </span>
                            </div>
                        </div>

                        <!-- Card Frame Foto Pak Lurah (Terhubung Database & Storage) -->
                        @php
                            $lurahPhoto = !empty($sambutan['foto']) 
                                ? (str_starts_with($sambutan['foto'], 'http') ? $sambutan['foto'] : asset($sambutan['foto'])) 
                                : asset('images/lurah.jpg');
                            $lurahNama = $sambutan['nama'] ?? ($lurah['name'] ?? 'Khaerul Ihwan, S.Kom., M.AP.');
                            $lurahJabatan = $lurah['title'] ?? 'Lurah Palanro';
                            $lurahNip = $lurah['nip'] ?? ($sambutan['nip'] ?? 'Kepala Kelurahan Palanro, Kec. Mallusetasi');
                            $lurahTeks = $sambutan['teks'] ?? 'Komitmen kami adalah memberikan pelayanan publik yang ramah, cepat, akuntabel, dan berbasis teknologi demi kemaslahatan warga Palanro.';
                            $lurahNipClean = trim($lurahNip);
                            if (!empty($lurahNipClean) && !str_starts_with(strtoupper($lurahNipClean), 'NIP')) {
                                $lurahNipClean = 'NIP. ' . $lurahNipClean;
                            }
                        @endphp

                        <div class="relative bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden p-6 pb-8 text-center z-10">
                            
                            <!-- Foto Resmi Pak Lurah -->
                            <div class="relative w-52 h-64 mx-auto rounded-2xl bg-slate-100 border-2 border-sky-100 shadow-inner overflow-hidden group">
                                <img src="{{ $lurahPhoto }}" alt="{{ $lurahNama }}" class="w-full h-full object-cover object-top hover:scale-105 transition duration-300">
                                <div class="absolute bottom-2 left-2 right-2 bg-slate-900/80 text-white text-[10px] font-medium py-1 px-2 rounded-lg text-center">
                                    {{ $lurahJabatan }}
                                </div>
                            </div>

                            <!-- Identitas & Jabatan Pak Lurah -->
                            <div class="mt-4">
                                <span class="inline-block text-[11px] font-bold text-sky-600 uppercase tracking-wider bg-sky-50 px-2.5 py-0.5 rounded-full border border-sky-100 mb-1">
                                    {{ $lurahJabatan }}
                                </span>
                                <h2 class="text-base font-bold text-slate-900">
                                    {{ $lurahNama }}
                                </h2>
                                <p class="text-xs text-slate-500 mt-1 font-semibold font-mono tracking-wide">
                                    {{ $lurahNipClean }}
                                </p>
                            </div>

                            <!-- Pesan / Sambutan Singkat -->
                            <div class="mt-4 pt-3.5 border-t border-slate-100 text-xs text-slate-600 italic leading-relaxed px-2 sm:px-3 max-w-[300px] mx-auto">
                                <i class="fa-solid fa-quote-left text-[10px] text-sky-400 mr-1 not-italic"></i>
                                {{ Str::limit($lurahTeks, 160) }}
                                <i class="fa-solid fa-quote-right text-[10px] text-sky-400 ml-1 not-italic"></i>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION STATISTIK PUBLIK REAL-TIME (DARI DATABASE) -->
    <section class="py-6 bg-white border-y border-slate-200/80 relative z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                
                <!-- Stat 1: Warga Terdaftar -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 block font-medium">Data Warga</span>
                        <strong class="text-base sm:text-lg font-black text-slate-900 block leading-tight">
                            {{ number_format($stats['totalWarga'], 0, ',', '.') }}
                        </strong>
                        <span class="text-[10px] text-sky-600 font-semibold">Jiwa Terdata</span>
                    </div>
                </div>

                <!-- Stat 2: Surat Diterbitkan -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-file-circle-check"></i>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 block font-medium">Surat Terbit</span>
                        <strong class="text-base sm:text-lg font-black text-slate-900 block leading-tight">
                            {{ number_format($stats['totalSuratSelesai'], 0, ',', '.') }}
                        </strong>
                        <span class="text-[10px] text-emerald-600 font-semibold">Tervalidasi Resmi</span>
                    </div>
                </div>

                <!-- Stat 3: Pengaduan Tuntas -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 block font-medium">Aduan Warga</span>
                        <strong class="text-base sm:text-lg font-black text-slate-900 block leading-tight">
                            {{ number_format($stats['totalPengaduanSelesai'], 0, ',', '.') }}
                        </strong>
                        <span class="text-[10px] text-amber-700 font-semibold">Tuntas Diselesaikan</span>
                    </div>
                </div>

                <!-- Stat 4: Warta & Berita -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid fa-newspaper"></i>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 block font-medium">Publikasi Berita</span>
                        <strong class="text-base sm:text-lg font-black text-slate-900 block leading-tight">
                            {{ number_format($stats['totalBerita'], 0, ',', '.') }}
                        </strong>
                        <span class="text-[10px] text-indigo-600 font-semibold">Kabar Terbit</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION 2: PROFIL KELURAHAN (RINGKAS & LINK BACA SELENGKAPNYA) -->
    <section id="profil" class="py-16 bg-white border-t border-slate-200/60 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div data-aos="fade-up" data-aos-duration="750" class="bg-gradient-to-br from-slate-50 via-white to-sky-50/40 rounded-3xl border border-slate-200/80 p-8 sm:p-10 shadow-xs">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    
                    <!-- Kolom Kiri: Ringkasan Profil & Tombol Baca Selengkapnya (7 Kolom) -->
                    <div class="lg:col-span-7">
                        <div data-aos="fade-right" data-aos-delay="100" class="inline-flex items-center space-x-2 text-xs font-bold text-sky-600 uppercase tracking-wider bg-sky-50 px-3 py-1 rounded-full border border-sky-100 mb-3">
                            <i class="fa-solid fa-landmark text-[10px]"></i>
                            <span>Tentang {{ $profil->nama_kelurahan ?? 'Kelurahan Palanro' }}</span>
                        </div>

                        <h2 data-aos="fade-up" data-aos-delay="200" class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Mewujudkan Tata Kelola Wilayah Maju, Transparan, dan Berdaya Saing
                        </h2>

                        <p data-aos="fade-up" data-aos-delay="300" class="text-xs sm:text-sm text-slate-600 mt-3 leading-relaxed">
                            @if(!empty($profil->sejarah) && strlen($profil->sejarah) > 60)
                                {{ $profil->sejarah }}
                            @else
                                {{ !empty($profil->sejarah) ? $profil->sejarah . '. ' : '' }}Kelurahan Palanro merupakan pusat pemerintahan Kecamatan Mallusetasi, Kabupaten Barru. Berada strategis di pesisir Selat Makassar, kami terus berkomitmen menghadirkan transformasi pelayanan publik yang inklusif, ramah, dan terintegrasi secara digital.
                            @endif
                        </p>

                        <!-- Poin Singkat Identitas -->
                        <div data-aos="fade-up" data-aos-delay="400" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div class="flex items-center space-x-3 p-3.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0 border border-sky-100">
                                    <i class="fa-solid fa-location-dot text-xs"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] text-slate-400 font-bold block uppercase tracking-wider">Alamat Kantor</span>
                                    <span class="font-semibold text-slate-800 text-[11px] leading-snug block break-words">{{ $profil->alamat ?? 'Jl. Veteran No. 01, Palanro, Kec. Mallusetasi, Kab. Barru' }}</span>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3 p-3.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 border border-emerald-100">
                                    <i class="fa-solid fa-phone text-xs"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] text-slate-400 font-bold block uppercase tracking-wider">Kontak Pelayanan</span>
                                    <span class="font-semibold text-slate-800 text-[11px] leading-snug block break-words">{{ $profil->kontak ?? '(0427) 123456 / kelurahanpalanro@barrukab.go.id' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Baca Selengkapnya -->
                        <div data-aos="fade-up" data-aos-delay="500" class="mt-6 flex items-center space-x-4">
                            <a href="{{ route('profil') }}" 
                                class="inline-flex items-center space-x-2 px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-xs rounded-xl shadow-xs transition duration-150 group">
                                <span>Baca Selengkapnya</span>
                                <i class="fa-solid fa-arrow-right text-[11px] group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                            <span class="text-xs text-slate-400">
                                Lihat visi, misi & struktur wilayah lengkap
                            </span>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Card Ringkas Visi & Kontak Kantor (5 Kolom) -->
                    <div class="lg:col-span-5" data-aos="fade-left" data-aos-delay="300">
                        <div class="bg-white rounded-3xl border border-sky-100 p-6 sm:p-7 shadow-xs relative overflow-hidden">
                            <div class="flex items-center gap-2.5 mb-3">
                                <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm border border-sky-200/80 shrink-0">
                                    <i class="fa-solid fa-eye"></i>
                                </div>
                                <span class="text-[11px] font-extrabold text-sky-700 uppercase tracking-wider">
                                    Visi Kelurahan Palanro
                                </span>
                            </div>

                            <blockquote class="text-xs font-semibold text-slate-800 leading-relaxed italic bg-slate-50/80 p-4 rounded-2xl border border-slate-100">
                                "{{ $visiMisi['visi'] ?? ($profil->visi_misi ?? 'MEWUJUDKAN KELURAHAN PALANRO YANG MAJU, SEJAHTERA, MANDIRI, BERDAYA SAING MENUJU KUALITAS PELAYANAN PRIMA, YANG BERLANDASKAN NILAI-NILAI KEAGAMAAN') }}"
                            </blockquote>

                            <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                                <div class="flex items-center space-x-1.5 font-medium">
                                    <i class="fa-regular fa-clock text-sky-500"></i>
                                    <span>Senin - Jumat (07.30 - 16.00 WITA)</span>
                                </div>
                                <a href="{{ route('profil') }}" class="font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                                    <span>Detail</span>
                                    <i class="fa-solid fa-chevron-right text-[9px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- SECTION 3: LAYANAN MANDIRI (Berdasarkan Tabel pengajuan_surat) -->
    <section id="surat" class="py-16 bg-slate-50 border-t border-slate-200/60 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-12">
                <div data-aos="fade-down" data-aos-duration="600" class="inline-flex items-center space-x-2 text-xs font-bold text-sky-600 uppercase tracking-wider bg-sky-100/70 px-3.5 py-1 rounded-full border border-sky-200 mb-2">
                    <i class="fa-solid fa-file-signature text-xs"></i>
                    <span>Layanan Mandiri Warga</span>
                </div>
                <h2 data-aos="fade-up" data-aos-delay="100" class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                    Pengajuan Surat Administrasi Digital
                </h2>
                <p data-aos="fade-up" data-aos-delay="200" class="text-xs sm:text-sm text-slate-500 mt-2">
                    Urus dokumen surat keterangan kependudukan, legalitas usaha, hingga pengantar nikah secara mandiri tanpa antre.
                </p>
                <div class="mt-3 flex items-center justify-center gap-2 text-xs">
                    <span class="bg-emerald-50 text-emerald-700 font-bold px-2.5 py-1 rounded-lg border border-emerald-200">
                        <i class="fa-solid fa-circle-check text-[10px] mr-1"></i> {{ $stats['totalSuratSelesai'] }} Surat Terbit
                    </span>
                    <span class="bg-sky-50 text-sky-700 font-bold px-2.5 py-1 rounded-lg border border-sky-200">
                        <i class="fa-solid fa-spinner text-[10px] mr-1"></i> {{ $stats['totalSuratProses'] }} Dalam Proses
                    </span>
                </div>
            </div>

            <!-- Daftar Layanan Surat Populer dengan Animasi AOS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                
                <!-- Layanan 1: SKU -->
                <div data-aos="fade-up" data-aos-delay="100" class="p-5 bg-white rounded-2xl border border-slate-200/80 shadow-2xs hover:border-sky-300 hover:shadow-sm transition duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm border border-sky-100">
                                <i class="fa-solid fa-store"></i>
                            </div>
                            <span class="text-[10px] font-semibold text-sky-600 bg-sky-50 px-2 py-0.5 rounded-full border border-sky-100">
                                Usaha Mikro
                            </span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Surat Keterangan Usaha (SKU)</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            Untuk keperluan kelengkapan pengajuan kredit usaha, izin operasional, atau legalitas usaha mandiri di wilayah Palanro.
                        </p>
                    </div>
                    <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-[11px] text-slate-400">Proses 1x24 Jam</span>
                        <a href="{{ route('layanan', ['jenis' => 'Surat Keterangan Usaha (SKU)']) }}" class="font-bold text-sky-600 hover:text-sky-700 inline-flex items-center space-x-1 group">
                            <span>Ajukan Surat</span>
                            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Layanan 2: Domisili -->
                <div data-aos="fade-up" data-aos-delay="200" class="p-5 bg-white rounded-2xl border border-slate-200/80 shadow-2xs hover:border-sky-300 hover:shadow-sm transition duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm border border-sky-100">
                                <i class="fa-solid fa-house-chimney"></i>
                            </div>
                            <span class="text-[10px] font-semibold text-sky-600 bg-sky-50 px-2 py-0.5 rounded-full border border-sky-100">
                                Kependudukan
                            </span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Surat Keterangan Domisili</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            Bukti keterangan tempat tinggal resmi untuk keperluan perbankan, pembukaan rekening, pekerjaan, atau kependudukan.
                        </p>
                    </div>
                    <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-[11px] text-slate-400">Proses Cepat</span>
                        <a href="{{ route('layanan', ['jenis' => 'Surat Keterangan Domisili']) }}" class="font-bold text-sky-600 hover:text-sky-700 inline-flex items-center space-x-1 group">
                            <span>Ajukan Surat</span>
                            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Layanan 3: Pengantar Nikah (N1-N5 & Catin Sehat) -->
                <div data-aos="fade-up" data-aos-delay="300" class="p-5 bg-white rounded-2xl border border-slate-200/80 shadow-2xs hover:border-sky-300 hover:shadow-sm transition duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm border border-sky-100">
                                <i class="fa-solid fa-ring"></i>
                            </div>
                            <span class="text-[10px] font-semibold text-sky-600 bg-sky-50 px-2 py-0.5 rounded-full border border-sky-100">
                                KUA & Pernikahan
                            </span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Surat Pengantar Nikah (N1-N5 & Catin)</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            Pengantar pendaftaran pernikahan ke KUA/Catatan Sipil lengkap dengan surat pengantar pemeriksaan Catin Sehat Puskesmas Palanro.
                        </p>
                    </div>
                    <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-[11px] text-slate-400">Tanda Tangan Digital</span>
                        <a href="{{ route('layanan', ['jenis' => 'Surat Pengantar Nikah (Model N1 - N4)']) }}" class="font-bold text-sky-600 hover:text-sky-700 inline-flex items-center space-x-1 group">
                            <span>Ajukan Surat</span>
                            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Layanan 4: SKTM -->
                <div data-aos="fade-up" data-aos-delay="400" class="p-5 bg-white rounded-2xl border border-slate-200/80 shadow-2xs hover:border-sky-300 hover:shadow-sm transition duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm border border-sky-100">
                                <i class="fa-solid fa-hand-holding-heart"></i>
                            </div>
                            <span class="text-[10px] font-semibold text-sky-600 bg-sky-50 px-2 py-0.5 rounded-full border border-sky-100">
                                Bantuan Sosial
                            </span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Keterangan Tidak Mampu (SKTM)</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            Pengajuan keringanan biaya pendidikan, beasiswa sekolah/kuliah, atau rekomendasi bantuan jaminan kesehatan BPJS.
                        </p>
                    </div>
                    <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-[11px] text-slate-400">Verifikasi Terpadu</span>
                        <a href="{{ route('layanan', ['jenis' => 'Surat Keterangan Tidak Mampu (SKTM)']) }}" class="font-bold text-sky-600 hover:text-sky-700 inline-flex items-center space-x-1 group">
                            <span>Ajukan Surat</span>
                            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Layanan 5: Keterangan Belum Menikah -->
                <div data-aos="fade-up" data-aos-delay="500" class="p-5 bg-white rounded-2xl border border-slate-200/80 shadow-2xs hover:border-sky-300 hover:shadow-sm transition duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm border border-sky-100">
                                <i class="fa-solid fa-user-check"></i>
                            </div>
                            <span class="text-[10px] font-semibold text-sky-600 bg-sky-50 px-2 py-0.5 rounded-full border border-sky-100">
                                Kepegawaian
                            </span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Keterangan Belum Menikah</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            Surat bukti status pernikahan untuk persyaratan pendaftaran CPNS, BUMN, TNI/POLRI, beasiswa, atau kedinasan.
                        </p>
                    </div>
                    <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-[11px] text-slate-400">Proses Cepat</span>
                        <a href="{{ route('layanan', ['jenis' => 'Surat Keterangan Belum Menikah']) }}" class="font-bold text-sky-600 hover:text-sky-700 inline-flex items-center space-x-1 group">
                            <span>Ajukan Surat</span>
                            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Layanan 6: Pengantar SKCK -->
                <div data-aos="fade-up" data-aos-delay="600" class="p-5 bg-white rounded-2xl border border-slate-200/80 shadow-2xs hover:border-sky-300 hover:shadow-sm transition duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm border border-sky-100">
                                <i class="fa-solid fa-file-circle-check"></i>
                            </div>
                            <span class="text-[10px] font-semibold text-sky-600 bg-sky-50 px-2 py-0.5 rounded-full border border-sky-100">
                                Rekomendasi
                            </span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900">Pengantar SKCK & Lainnya</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            Surat pengantar catatan kepolisian ke Polsek Mallusetasi serta beragam permohonan surat keterangan umum lainnya.
                        </p>
                    </div>
                    <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-[11px] text-slate-400">Resmi Kelurahan</span>
                        <a href="{{ route('layanan') }}" class="font-bold text-sky-600 hover:text-sky-700 inline-flex items-center space-x-1 group">
                            <span>Ajukan Surat</span>
                            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                    </div>
                </div>

            </div>

            <!-- CTA Layanan Mandiri dengan Tombol Baca Selengkapnya -->
            <div data-aos="fade-up" data-aos-delay="300" class="mt-10 flex flex-col sm:flex-row items-center justify-center space-y-3 sm:space-y-0 sm:space-x-4">
                <a href="{{ route('layanan') }}" 
                    class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-6 py-3 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl border border-slate-200/90 shadow-2xs hover:border-sky-300 hover:text-sky-600 transition duration-150 group">
                    <i class="fa-solid fa-circle-info text-sky-500 text-xs"></i>
                    <span>Panduan Lengkap Persyaratan Surat</span>
                    <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                </a>
                <a href="{{ route('layanan') }}" 
                    class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-6 py-3 bg-sky-500 hover:bg-sky-600 text-white font-semibold text-xs rounded-xl shadow-xs transition duration-150">
                    <i class="fa-solid fa-file-pen text-xs"></i>
                    <span>Ajukan Permohonan Surat Sekarang</span>
                </a>
            </div>

        </div>
    </section>

    <!-- SECTION 4: PENGADUAN WARGA / ASPIRASI & LAPORAN (Berdasarkan Tabel pengaduan) -->
    <section id="pengaduan" class="py-16 bg-white border-t border-slate-200/60 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <!-- Kolom Kiri: Penjelasan Alur Pengaduan (6 Kolom) -->
                <div class="lg:col-span-6" data-aos="fade-right" data-aos-duration="750">
                    <div class="inline-flex items-center space-x-2 text-xs font-bold text-sky-600 uppercase tracking-wider bg-sky-50 px-3.5 py-1 rounded-full border border-sky-100 mb-3">
                        <i class="fa-solid fa-bullhorn text-xs"></i>
                        <span>Aspirasi & Laporan Warga</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-snug">
                        Saluran Pengaduan & Aspirasi Terpadu Kelurahan
                    </h2>

                    <p class="text-xs sm:text-sm text-slate-500 mt-2.5 leading-relaxed">
                        Kelurahan Palanro menyediakan saluran resmi terbuka untuk melaporkan kendala fasilitas umum, kebersihan, ketertiban lingkungan, serta mutu pelayanan aparatur secara akuntabel.
                    </p>

                    <!-- Alur 3 Langkah -->
                    <div class="mt-6 space-y-3.5">
                        <div class="flex items-start space-x-3 p-3 rounded-xl bg-slate-50/70 border border-slate-200/70 hover:border-sky-200 transition">
                            <div class="w-7 h-7 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">
                                1
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">Tulis Laporan & Lampirkan Bukti Foto</h4>
                                <p class="text-xs text-slate-500 mt-0.5">Jelaskan lokasi, kronologi, serta unggah bukti foto kendala yang jelas.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3 p-3 rounded-xl bg-slate-50/70 border border-slate-200/70 hover:border-sky-200 transition">
                            <div class="w-7 h-7 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">
                                2
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">Proses & Verifikasi Aparatur Lapangan</h4>
                                <p class="text-xs text-slate-500 mt-0.5">Laporan langsung diverifikasi dan diteruskan ke seksi terkait untuk ditinjau.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3 p-3 rounded-xl bg-slate-50/70 border border-slate-200/70 hover:border-sky-200 transition">
                            <div class="w-7 h-7 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">
                                3
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">Tanggapan Transparan & Solusi Tuntas</h4>
                                <p class="text-xs text-slate-500 mt-0.5">Pantau status, respon pejabat, dan dokumentasi penyelesaian dari akun Anda.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Pengaduan & Baca Selengkapnya -->
                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="{{ route('pengaduan') }}" 
                            class="inline-flex items-center space-x-2 px-5 py-2.5 bg-sky-500 hover:bg-sky-600 text-white font-semibold text-xs rounded-xl shadow-xs transition duration-150">
                            <i class="fa-regular fa-paper-plane text-xs"></i>
                            <span>Buat Laporan Pengaduan</span>
                        </a>
                        <a href="{{ route('pengaduan') }}#lacak-pengaduan" 
                            class="inline-flex items-center space-x-2 px-5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs rounded-xl border border-slate-200 shadow-2xs hover:border-sky-300 hover:text-sky-600 transition duration-150 group">
                            <span>Lacak Penanganan Aduan</span>
                            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Card Preview Alur Status (Real-time dari Database) -->
                <div class="lg:col-span-6" data-aos="fade-left" data-aos-duration="750" data-aos-delay="200">
                    <div class="bg-gradient-to-br from-slate-50 to-sky-50/30 rounded-3xl border border-slate-200/90 p-6 sm:p-7 shadow-xs">
                        <div class="flex items-center justify-between pb-3.5 border-b border-slate-200 text-xs">
                            <div class="flex items-center space-x-2">
                                <i class="fa-solid fa-clock-rotate-left text-sky-500"></i>
                                <span class="font-bold text-slate-800">Transparansi Penanganan Aduan</span>
                            </div>
                            <span class="text-emerald-600 font-semibold bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-100 text-[11px]">
                                Pantau Status Langsung
                            </span>
                        </div>

                        <div class="mt-4 space-y-3 text-xs">
                            <!-- Menunggu -->
                            <div class="p-3.5 bg-white rounded-xl border border-slate-200/70 shadow-2xs flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xs flex-shrink-0 border border-amber-200">
                                        <i class="fa-regular fa-clock"></i>
                                    </div>
                                    <div>
                                        <span class="text-slate-800 font-bold block">Status: Menunggu Verifikasi</span>
                                        <span class="text-[11px] text-slate-500">
                                            <strong>{{ $stats['totalPengaduanMenunggu'] }}</strong> laporan dalam antrean pengecekan berkas
                                        </span>
                                    </div>
                                </div>
                                <span class="text-[10px] text-amber-700 font-bold bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200">Tahap 1</span>
                            </div>

                            <!-- Diproses -->
                            <div class="p-3.5 bg-white rounded-xl border border-slate-200/70 shadow-2xs flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-xs flex-shrink-0 border border-sky-200">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                    </div>
                                    <div>
                                        <span class="text-slate-800 font-bold block">Status: Dalam Penanganan</span>
                                        <span class="text-[11px] text-slate-500">
                                            <strong>{{ $stats['totalPengaduanProses'] }}</strong> laporan sedang ditindaklanjuti aparatur
                                        </span>
                                    </div>
                                </div> 
                                <span class="text-[10px] text-sky-700 font-bold bg-sky-50 px-2.5 py-1 rounded-md border border-sky-200">Tahap 2</span>
                            </div>

                            <!-- Selesai -->
                            <div class="p-3.5 bg-white rounded-xl border border-slate-200/70 shadow-2xs flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs flex-shrink-0 border border-emerald-200">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </div>
                                    <div>
                                        <span class="text-slate-800 font-bold block">Status: Tuntas Diselesaikan</span>
                                        <span class="text-[11px] text-slate-500">
                                            <strong>{{ $stats['totalPengaduanSelesai'] }}</strong> laporan berhasil diselesaikan tuntas
                                        </span>
                                    </div>
                                </div>
                                <span class="text-[10px] text-emerald-700 font-bold bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-200">Tahap 3</span>
                            </div>
                        </div>

                        <!-- Helpdesk Callout -->
                        <div class="mt-5 p-3.5 rounded-xl bg-white border border-sky-100 text-xs text-slate-600 flex items-center justify-between">
                            <div class="flex items-center space-x-2.5">
                                <i class="fa-brands fa-whatsapp text-emerald-500 text-base"></i>
                                <span class="text-[11px]">Butuh bantuan mendesak? Hubungi posko siaga kelurahan</span>
                            </div>
                            <a href="https://wa.me/" target="_blank" class="text-[11px] font-bold text-sky-600 hover:text-sky-700">
                                WhatsApp <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- SECTION 5: KABAR & BERITA / INFORMASI TERKINI (TERHUBUNG KE TABEL BERITA DI DATABASE) -->
    <section id="berita" class="py-16 bg-slate-50 border-t border-slate-200/60 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-12">
                <div data-aos="fade-down" data-aos-duration="600" class="inline-flex items-center space-x-2 text-xs font-bold text-sky-600 uppercase tracking-wider bg-sky-100/70 px-3.5 py-1 rounded-full border border-sky-200 mb-2">
                    <i class="fa-regular fa-newspaper text-xs"></i>
                    <span>Informasi & Pengumuman Resmi</span>
                </div>
                <h2 data-aos="fade-up" data-aos-delay="100" class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                    Kabar & Agenda {{ $profil->nama_kelurahan ?? 'Kelurahan Palanro' }}
                </h2>
                <p data-aos="fade-up" data-aos-delay="200" class="text-xs sm:text-sm text-slate-500 mt-2">
                    Ikuti perkembangan kegiatan kemasyarakatan, jadwal pelayanan, dan agenda penting terkini seputar Kelurahan Palanro.
                </p>
            </div>

            <!-- Grid 3 Berita Dinamis dari Database (Tabel berita) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                @forelse($beritaTerbaru as $item)
                    <article data-aos="fade-up" data-aos-delay="{{ 100 * ($loop->iteration) }}" class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs hover:border-sky-300 hover:shadow-sm transition duration-200 flex flex-col justify-between group">
                        <div>
                            <!-- Foto Dokumentasi Berita -->
                            <div class="h-48 bg-slate-100 relative overflow-hidden">
                                @if($item->gambar)
                                    <img src="{{ str_starts_with($item->gambar, 'http') ? $item->gambar : asset('storage/' . $item->gambar) }}" 
                                        alt="{{ $item->judul }}" 
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full h-full bg-gradient-to-tr from-sky-100 to-sky-200 flex items-center justify-center text-sky-400">
                                        <i class="fa-regular fa-newspaper text-4xl"></i>
                                    </div>
                                @endif
                                
                                <div class="absolute top-3 left-3 bg-white text-sky-700 text-[10px] font-bold px-2.5 py-1 rounded-full border border-sky-200/80 shadow-2xs flex items-center gap-1">
                                    <i class="fa-solid fa-check text-sky-600 text-[9px]"></i>
                                    <span>Warta Resmi</span>
                                </div>

                                @if(str_contains(strtolower($item->isi), '<table'))
                                    <div class="absolute top-3 right-3 bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2 py-0.5 rounded-full border border-indigo-200 shadow-2xs">
                                        <i class="fa-solid fa-table text-[9px] mr-0.5"></i> Tabel Data
                                    </div>
                                @endif
                            </div>

                            <!-- Konten Ringkas Berita -->
                            <div class="p-5">
                                <div class="flex items-center space-x-2 text-[11px] text-slate-400 mb-2">
                                    <span>
                                        <i class="fa-regular fa-calendar mr-1"></i> 
                                        {{ \Carbon\Carbon::parse($item->tanggal_post)->translatedFormat('d F Y') }}
                                    </span>
                                    <span>•</span>
                                    <span class="text-sky-600 font-semibold">{{ $item->id_berita }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 leading-snug group-hover:text-sky-600 transition line-clamp-2">
                                    <a href="{{ route('berita.detail_public', $item->id_berita) }}">
                                        {{ $item->judul }}
                                    </a>
                                </h3>
                                <p class="text-xs text-slate-500 mt-2 leading-relaxed line-clamp-3">
                                    {{ Str::limit(strip_tags($item->isi), 125) }}
                                </p>
                            </div>
                        </div>

                        <!-- Tombol Baca Selengkapnya -->
                        <div class="px-5 pb-5 pt-0">
                            <a href="{{ route('berita.detail_public', $item->id_berita) }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 inline-flex items-center space-x-1 group">
                                <span>Baca Selengkapnya</span>
                                <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                        </div>
                    </article>
                @empty
                    <!-- Tampilan Ketika Belum Ada Berita di Database -->
                    <div class="col-span-full py-12 px-6 bg-white rounded-3xl border border-slate-200 text-center space-y-3">
                        <div class="w-14 h-14 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-2xl mx-auto border border-sky-100">
                            <i class="fa-regular fa-newspaper"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-800">Belum Ada Kabar & Berita Dipublikasikan</h3>
                        <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed">
                            Informasi, pengumuman jadwal kegiatan, dan publikasi resmi kelurahan akan ditampilkan secara otomatis di sini begitu operator menerbitkannya.
                        </p>
                        @auth
                            <div class="pt-2">
                                <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition">
                                    <i class="fa-solid fa-plus text-[10px]"></i> Tulis & Terbitkan Berita Pertama
                                </a>
                            </div>
                        @endauth
                    </div>
                @endforelse

            </div>

            <!-- Tombol Baca Selengkapnya Semua Kabar & Agenda -->
            <div data-aos="fade-up" data-aos-delay="400" class="mt-10 text-center">
                <a href="{{ route('berita') }}" 
                    class="inline-flex items-center space-x-2 px-6 py-3 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl border border-slate-200/90 shadow-2xs hover:border-sky-300 hover:text-sky-600 transition duration-150 group">
                    <i class="fa-regular fa-newspaper text-sky-500 text-xs"></i>
                    <span>Buka Semua Arsip Kabar & Berita Kelurahan ({{ $stats['totalBerita'] }})</span>
                    <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                </a>
            </div>

        </div>
    </section>

@endsection
