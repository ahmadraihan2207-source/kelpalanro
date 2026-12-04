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
        </div>
    </section>

    <!-- TENTANG PROGRAM & TEKNOLOGI -->
    <section class="py-12 sm:py-16 bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <div class="lg:col-span-7 p-6 sm:p-8 rounded-3xl bg-slate-50 border border-slate-200/90 flex flex-col justify-between" data-aos="fade-up">
                    <div>
                        <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200 mb-3">
                            <i class="fa-solid fa-laptop-code"></i>
                            <span>Transformasi Layanan Publik</span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                            Digitalisasi Administrasi &amp; Transparansi Wilayah
                        </h2>
                        <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Sistem ini dibangun untuk mempermudah warga Kelurahan Palanro dalam mengajukan surat keterangan secara mandiri, menyampaikan pengaduan masyarakat, memantau berita resmi kelurahan, serta mengakses informasi profil dan statistik kependudukan secara terbuka.
                        </p>
                    </div>
                    <div class="mt-6 pt-5 border-t border-slate-200/80 grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                        <div class="p-3 rounded-2xl bg-white border border-slate-200/80">
                            <i class="fa-solid fa-file-signature text-sky-600 text-lg mb-1"></i>
                            <span class="text-[11px] font-bold text-slate-800 block">Surat Mandiri</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-white border border-slate-200/80">
                            <i class="fa-solid fa-bullhorn text-emerald-600 text-lg mb-1"></i>
                            <span class="text-[11px] font-bold text-slate-800 block">Pengaduan Warga</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-white border border-slate-200/80">
                            <i class="fa-solid fa-chart-pie text-amber-600 text-lg mb-1"></i>
                            <span class="text-[11px] font-bold text-slate-800 block">Statistik Wilayah</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-white border border-slate-200/80">
                            <i class="fa-brands fa-whatsapp text-green-600 text-lg mb-1"></i>
                            <span class="text-[11px] font-bold text-slate-800 block">Notifikasi WA</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 p-6 sm:p-8 rounded-3xl bg-gradient-to-br from-slate-900 to-sky-950 text-white flex flex-col justify-between" data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-sky-300 block mb-2">
                            Identitas Pengembang
                        </span>
                        <h3 class="text-xl font-black text-white leading-snug">
                            KKNT UNDIPA Makassar 2026
                        </h3>
                        <p class="mt-2 text-xs text-slate-300 leading-relaxed">
                            Universitas Dipa Makassar &mdash; Program Pengabdian Masyarakat &amp; Inovasi Teknologi Informasi Kelurahan Palanro.
                        </p>
                    </div>

                    <div class="mt-6 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between py-2 border-b border-white/10">
                            <span class="text-slate-300">Lokasi Pengabdian</span>
                            <span class="font-bold text-white">Kelurahan Palanro, Barru</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-white/10">
                            <span class="text-slate-300">Tahun Pelaksanaan</span>
                            <span class="font-bold text-sky-300">2026</span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-slate-300">Teknologi Utama</span>
                            <span class="font-bold text-emerald-300">Laravel, Tailwind CSS, MySQL</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BAGAN STRUKTUR TIM PENGEMBANG (STATIS - 8 ORANG) -->
            <div class="pt-6 border-t border-slate-200" data-aos="fade-up">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <div class="inline-flex items-center space-x-2 text-xs font-bold text-sky-700 uppercase tracking-wider bg-sky-50 px-3.5 py-1 rounded-full border border-sky-200 mb-2">
                        <i class="fa-solid fa-sitemap text-xs text-sky-600"></i>
                        <span>Struktur Organisasi Tim</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Bagan Struktur KKNT UNDIPA Makassar 2026
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2">
                        Susunan pengurus dan anggota tim Kuliah Kerja Nyata Tematik (8 orang) Kelurahan Palanro.
                    </p>
                </div>

                <!-- Bagan Pohon Statis 8 Orang -->
                <div class="bg-gradient-to-b from-sky-50/40 via-white to-slate-50 rounded-3xl border border-slate-200 p-5 sm:p-8">
                    <div class="flex flex-col items-center">

                        <!-- LEVEL 1: KOORDINATOR (1 ORANG) -->
                        <div class="w-full max-w-xs bg-white rounded-2xl border-2 border-sky-500 p-4 shadow-sm text-center relative">
                            <span class="inline-block text-[10px] font-black uppercase tracking-wider text-white bg-sky-600 px-3 py-0.5 rounded-full mb-2.5">
                                Koordinator Kelurahan
                            </span>
                            <div class="w-16 h-16 mx-auto rounded-2xl bg-sky-50 border border-sky-200 text-sky-700 flex items-center justify-center text-xl font-black mb-2.5">
                                AR
                            </div>
                            <h3 class="text-sm font-black text-slate-900">Ahmad Raihan</h3>
                            <p class="text-[11px] font-semibold text-sky-700 mt-0.5">Koordinator &amp; Lead Developer</p>
                            <p class="text-[10px] text-slate-400 mt-0.5">NIM: 20220001 &bull; Teknik Informatika</p>
                        </div>

                        <!-- Garis Penghubung Vertikal -->
                        <div class="w-0.5 h-7 bg-slate-300"></div>

                        <!-- Garis Horizontal Level 2 (Desktop) -->
                        <div class="hidden sm:block w-full max-w-md h-0.5 bg-slate-300"></div>

                        <!-- LEVEL 2: SEKRETARIS & BENDAHARA (2 ORANG) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-8 w-full max-w-2xl">
                            <!-- 2. Sekretaris -->
                            <div class="flex flex-col items-center">
                                <div class="hidden sm:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="w-full bg-white rounded-2xl border border-emerald-300 p-4 shadow-2xs text-center">
                                    <span class="inline-block text-[10px] font-black uppercase tracking-wider text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full mb-2">
                                        Sekretaris
                                    </span>
                                    <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center text-base font-black mb-2">
                                        A2
                                    </div>
                                    <h3 class="text-sm font-extrabold text-slate-900">Nama Anggota 2</h3>
                                    <p class="text-[11px] font-semibold text-slate-600 mt-0.5">Administrasi &amp; Persuratan</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">NIM: 20220002 &bull; Sistem Informasi</p>
                                </div>
                            </div>

                            <!-- 3. Bendahara -->
                            <div class="flex flex-col items-center">
                                <div class="hidden sm:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="w-full bg-white rounded-2xl border border-amber-300 p-4 shadow-2xs text-center">
                                    <span class="inline-block text-[10px] font-black uppercase tracking-wider text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-0.5 rounded-full mb-2">
                                        Bendahara
                                    </span>
                                    <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center text-base font-black mb-2">
                                        A3
                                    </div>
                                    <h3 class="text-sm font-extrabold text-slate-900">Nama Anggota 3</h3>
                                    <p class="text-[11px] font-semibold text-slate-600 mt-0.5">Keuangan &amp; Logistik</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">NIM: 20220003 &bull; Bisnis Digital</p>
                                </div>
                            </div>
                        </div>

                        <!-- Garis Penghubung ke Level 3 -->
                        <div class="w-0.5 h-7 bg-slate-300"></div>
                        <div class="hidden lg:block w-full max-w-5xl h-0.5 bg-slate-300"></div>

                        <!-- LEVEL 3: ANGGOTA / DIVISI (5 ORANG) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 w-full">
                            <!-- 4 -->
                            <div class="flex flex-col items-center">
                                <div class="hidden lg:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="w-full h-full bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs text-center">
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-indigo-700 bg-indigo-50 border border-indigo-200 px-2.5 py-0.5 rounded-full mb-2">
                                        Divisi Sistem Web
                                    </span>
                                    <div class="w-12 h-12 mx-auto rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-700 flex items-center justify-center text-sm font-black mb-2">
                                        A4
                                    </div>
                                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Nama Anggota 4</h3>
                                    <p class="text-[11px] text-slate-600 mt-0.5">Pengembangan Backend</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">NIM: 20220004</p>
                                </div>
                            </div>

                            <!-- 5 -->
                            <div class="flex flex-col items-center">
                                <div class="hidden lg:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="w-full h-full bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs text-center">
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-sky-700 bg-sky-50 border border-sky-200 px-2.5 py-0.5 rounded-full mb-2">
                                        Divisi UI/UX
                                    </span>
                                    <div class="w-12 h-12 mx-auto rounded-xl bg-sky-50 border border-sky-200 text-sky-700 flex items-center justify-center text-sm font-black mb-2">
                                        A5
                                    </div>
                                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Nama Anggota 5</h3>
                                    <p class="text-[11px] text-slate-600 mt-0.5">Desain Antarmuka</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">NIM: 20220005</p>
                                </div>
                            </div>

                            <!-- 6 -->
                            <div class="flex flex-col items-center">
                                <div class="hidden lg:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="w-full h-full bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs text-center">
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full mb-2">
                                        Divisi Data
                                    </span>
                                    <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center text-sm font-black mb-2">
                                        A6
                                    </div>
                                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Nama Anggota 6</h3>
                                    <p class="text-[11px] text-slate-600 mt-0.5">Data &amp; Statistik</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">NIM: 20220006</p>
                                </div>
                            </div>

                            <!-- 7 -->
                            <div class="flex flex-col items-center">
                                <div class="hidden lg:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="w-full h-full bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs text-center">
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-0.5 rounded-full mb-2">
                                        Divisi Humas
                                    </span>
                                    <div class="w-12 h-12 mx-auto rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center text-sm font-black mb-2">
                                        A7
                                    </div>
                                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Nama Anggota 7</h3>
                                    <p class="text-[11px] text-slate-600 mt-0.5">Sosialisasi Warga</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">NIM: 20220007</p>
                                </div>
                            </div>

                            <!-- 8 -->
                            <div class="flex flex-col items-center">
                                <div class="hidden lg:block w-0.5 h-5 bg-slate-300"></div>
                                <div class="w-full h-full bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs text-center">
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-0.5 rounded-full mb-2">
                                        Divisi Dokumentasi
                                    </span>
                                    <div class="w-12 h-12 mx-auto rounded-xl bg-rose-50 border border-rose-200 text-rose-700 flex items-center justify-center text-sm font-black mb-2">
                                        A8
                                    </div>
                                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Nama Anggota 8</h3>
                                    <p class="text-[11px] text-slate-600 mt-0.5">Publikasi &amp; Media</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">NIM: 20220008</p>
                                </div>
                            </div>
                        </div>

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
