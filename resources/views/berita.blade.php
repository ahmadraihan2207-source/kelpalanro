@extends('layouts.main')

@section('title', 'Kabar & Berita Terkini - Pemerintah Kelurahan Palanro')

@push('styles')
<style>
    /* Styling khusus konten warta artikel agar rapi (Foto, Paragraf, List, dan Tabel) */
    .article-content h1, .article-content h2, .article-content h3, .article-content h4 {
        color: #0f172a;
        font-weight: 800;
        margin-top: 1.5rem;
        margin-bottom: 0.65rem;
        line-height: 1.35;
    }
    .article-content h2 { font-size: 1.4rem; }
    .article-content h3 { font-size: 1.2rem; }
    .article-content h4 { font-size: 1.05rem; }
    .article-content p {
        margin-bottom: 1.15rem;
        line-height: 1.8;
        color: #334155;
    }
    .article-content ul {
        list-style-type: disc;
        margin-left: 1.5rem;
        margin-bottom: 1.25rem;
        color: #334155;
    }
    .article-content ol {
        list-style-type: decimal;
        margin-left: 1.5rem;
        margin-bottom: 1.25rem;
        color: #334155;
    }
    .article-content li {
        margin-bottom: 0.45rem;
        line-height: 1.7;
    }
    .article-content blockquote {
        border-left: 4px solid #0284c7;
        padding-left: 1.25rem;
        font-style: italic;
        color: #475569;
        margin: 1.5rem 0;
        background: #f8fafc;
        padding: 1rem 1.25rem;
        border-radius: 0 0.75rem 0.75rem 0;
    }
    .article-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 1.5rem 0;
        font-size: 0.875rem;
        border-radius: 0.75rem;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
    }
    .article-content th {
        background: #0f172a;
        color: #ffffff;
        font-weight: 700;
        padding: 0.85rem 1rem;
        text-align: left;
        border: 1px solid #334155;
    }
    .article-content td {
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        color: #334155;
    }
    .article-content tr:nth-child(even) {
        background-color: #f8fafc;
    }
    .article-content tr:hover {
        background-color: #f1f5f9;
    }
    .article-content figure {
        margin: 1.5rem 0;
    }
    .article-content figure img {
        border-radius: 0.85rem;
        width: 100%;
        max-height: 480px;
        object-fit: cover;
        border: 1px solid #e2e8f0;
    }
    .article-content figcaption {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.5rem;
        text-align: center;
        font-style: italic;
    }
    /* Scrollbar halus untuk sidebar fixed/sticky saat scroll */
    .sticky-sidebar-scroll {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }
    .sticky-sidebar-scroll::-webkit-scrollbar {
        width: 4px;
    }
    .sticky-sidebar-scroll::-webkit-scrollbar-track {
        background: transparent;
    }
    .sticky-sidebar-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 9999px;
    }
    .sticky-sidebar-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
@endpush

@section('content')
<!-- Hero Section Kabar & Berita -->
<section class="relative bg-slate-50/70 pt-12 pb-14 overflow-hidden border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Breadcrumb & Badge -->
        <div data-aos="fade-down" class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-sky-600 transition flex items-center gap-1.5">
                <i class="fa-solid fa-house text-slate-400"></i> Beranda
            </a>
            <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
            <span class="text-sky-700 font-bold bg-sky-100/80 border border-sky-200 px-2.5 py-0.5 rounded-full">
                Kabar & Publikasi Resmi
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8">
                <span data-aos="fade-up" class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-100 text-sky-800 border border-sky-300 text-xs font-bold tracking-wide uppercase mb-3">
                    <i class="fa-regular fa-newspaper text-sky-600"></i>
                    Pusat Informasi & Agenda Kelurahan Palanro
                </span>
                <h1 data-aos="fade-up" data-aos-delay="100" class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                    Kabar Warga, Pengumuman & <br class="hidden sm:inline">
                    <span class="text-sky-600 font-black inline-block">
                        Kegiatan Kemasyarakatan
                    </span>
                </h1>
                <p data-aos="fade-up" data-aos-delay="200" class="mt-4 text-sm sm:text-base text-slate-700 font-medium leading-relaxed max-w-2xl">
                    Akses informasi terpercaya seputar kegiatan pembangunan, penyaluran bantuan sosial, jadwal pelayanan publik, dan liputan kemasyarakatan di wilayah Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru.
                </p>

                <!-- Form Pencarian Berita -->
                <div data-aos="fade-up" data-aos-delay="300" class="mt-6 max-w-xl">
                    <form action="{{ route('berita') }}" method="GET" class="flex items-center p-1.5 bg-white border border-slate-200 rounded-2xl shadow-sm focus-within:border-sky-500 focus-within:ring-2 focus-within:ring-sky-100 transition">
                        <div class="pl-3.5 pr-2 text-sky-500">
                            <i class="fa-solid fa-magnifying-glass text-sm"></i>
                        </div>
                        <input type="text" name="q" value="{{ $search }}"
                            placeholder="Cari berita, agenda, pengumuman bansos..." 
                            class="w-full text-xs sm:text-sm bg-transparent border-none text-slate-800 placeholder:text-slate-400 focus:outline-none">
                        @if($search)
                            <a href="{{ route('berita') }}" class="text-slate-400 hover:text-slate-600 text-xs px-2">Reset</a>
                        @endif
                        <button type="submit" 
                            class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-xs rounded-xl shadow-xs transition duration-150 flex items-center space-x-1.5 flex-shrink-0">
                            <span>Cari</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Kartu Informasi Faktual untuk Warga / Pengunjung Umum -->
            <div class="lg:col-span-4 lg:text-right" data-aos="fade-left">
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-md inline-block text-left w-full max-w-sm">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-11 h-11 rounded-2xl bg-white border border-slate-200/90 p-1.5 shadow-xs flex items-center justify-center shrink-0">
                            <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Barru" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Pusat Informasi Resmi</h3>
                            <p class="text-[11px] text-slate-400">Pemerintah Kelurahan Palanro</p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Seluruh berita dan pengumuman dipublikasikan secara resmi dan terverifikasi oleh aparatur Pemerintah Kelurahan Palanro.
                    </p>
                    <div class="flex items-center gap-2 text-xs font-bold text-sky-700 bg-sky-50 px-3.5 py-2.5 rounded-xl border border-sky-100">
                        <i class="fa-solid fa-circle-check text-sky-600"></i>
                        <span>Informasi Faktual & Terpercaya</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Notifikasi Berhasil (Flash Message) -->
@if(session('success'))
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
    <div data-aos="zoom-in" class="bg-gradient-to-r from-sky-600 via-sky-700 to-blue-700 text-white rounded-2xl p-6 shadow-xl relative overflow-hidden">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-12 h-12 rounded-xl bg-white text-sky-600 flex items-center justify-center text-xl font-bold flex-shrink-0 shadow-md">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold">Berita Berhasil Dipublikasikan!</h3>
                    <p class="text-sky-100 text-xs sm:text-sm mt-0.5">
                        {{ session('success')['pesan'] }}
                    </p>
                    <div class="mt-2 text-xs text-white/90">
                        Kode Berita: <span class="font-mono font-bold bg-white/20 px-2.5 py-0.5 rounded">{{ session('success')['id_berita'] }}</span> — <strong>"{{ session('success')['judul'] }}"</strong>
                    </div>
                </div>
            </div>
            @if(request('b'))
                <a href="#baca-berita" class="px-4 py-2 bg-white text-sky-800 hover:bg-sky-50 font-bold text-xs rounded-xl shadow transition">
                    Lihat Berita
                </a>
            @endif
        </div>
    </div>
</section>
@endif

<!-- Alert Kesalahan Validasi Form -->
@if(isset($errors) && $errors->any())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
    <div data-aos="shake" class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-5 shadow-sm">
        <div class="flex items-start gap-3">
            <i class="fa-solid fa-triangle-exclamation text-rose-500 text-lg mt-0.5"></i>
            <div>
                <h4 class="font-bold text-sm">Terdapat kesalahan pada isian form berita:</h4>
                <ul class="mt-2 list-disc list-inside text-xs space-y-1 text-rose-700">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
@endif

<!-- DETAIL ARTIKEL / READER VIEW DALAM LAYOUT GRID -->
@if($selectedBerita)
<section id="baca-berita" class="py-10 bg-slate-50/70 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Top Action & Breadcrumb Grid -->
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('berita') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 hover:text-sky-600 transition bg-white hover:bg-sky-50 px-4 py-2.5 rounded-xl border border-slate-200 shadow-2xs">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Semua Berita</span>
            </a>
            
            <div class="flex items-center gap-2 text-xs">
                <span class="font-mono text-[11px] font-bold text-slate-500 bg-white px-2.5 py-1 rounded-lg border border-slate-200">
                    ID: {{ $selectedBerita->id_berita }}
                </span>
                <span class="text-[11px] font-extrabold bg-sky-100 text-sky-800 px-2.5 py-1 rounded-lg border border-sky-200">
                    <i class="fa-regular fa-newspaper mr-1"></i> Warta Resmi
                </span>
            </div>
        </div>

        <!-- GRID UTAMA DETAIL BERITA (12 KOLOM) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- KOLOM KONTEN UTAMA ARTIKEL (8 Kolom) -->
            <article class="lg:col-span-8 bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden p-4 sm:p-6 lg:p-10 space-y-5 sm:space-y-6">
                
                <!-- 1. Metadata Header Grid (4 Kolom) -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-3.5 bg-slate-50 rounded-2xl border border-slate-200/80 text-xs">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Tanggal Terbit</span>
                        <span class="font-extrabold text-slate-800 text-xs mt-0.5 block">
                            {{ \Carbon\Carbon::parse($selectedBerita->tanggal_post)->translatedFormat('d M Y') }}
                        </span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Penerbit</span>
                        <span class="font-extrabold text-slate-800 text-xs mt-0.5 block truncate">
                            {{ $selectedBerita->user?->name ?? 'Kelurahan Palanro' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Kategori</span>
                        <span class="font-extrabold text-sky-700 text-xs mt-0.5 block">
                            Agenda & Warta
                        </span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Waktu Baca</span>
                        <span class="font-extrabold text-emerald-700 text-xs mt-0.5 block">
                            {{ max(1, ceil(str_word_count(strip_tags($selectedBerita->isi)) / 150)) }} Menit Baca
                        </span>
                    </div>
                </div>

                <!-- 2. Judul Berita -->
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight">
                    {{ $selectedBerita->judul }}
                </h1>

                <!-- 3. Foto Utama Banner -->
                @if($selectedBerita->gambar)
                    <div class="rounded-2xl overflow-hidden border border-slate-200 aspect-video max-h-[460px] bg-slate-100 shadow-2xs">
                        <img src="{{ asset('storage/' . $selectedBerita->gambar) }}" alt="{{ $selectedBerita->judul }}" class="w-full h-full object-cover">
                    </div>
                    <p class="text-[11px] text-slate-400 text-center italic -mt-2">
                        Dokumentasi: {{ $selectedBerita->judul }} — Kelurahan Palanro
                    </p>
                @else
                    <div class="rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 text-white p-5 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-inner">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-sky-200 block mb-1">Siaran Pers Resmi</span>
                            <h3 class="text-xl font-bold max-w-lg">{{ $selectedBerita->judul }}</h3>
                            <p class="text-xs text-sky-100 mt-2">Diterbitkan oleh Pemerintah Kelurahan Palanro, Mallusetasi, Barru</p>
                        </div>
                        <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center text-3xl text-white flex-shrink-0">
                            <i class="fa-regular fa-newspaper"></i>
                        </div>
                    </div>
                @endif

                <!-- 4. Isi Paragraf Artikel (Mendukung Foto, List, Paragraf, dan Tabel) -->
                @php
                    $hasHtml = strip_tags($selectedBerita->isi) !== $selectedBerita->isi;
                @endphp

                <div class="article-content text-slate-700 text-sm sm:text-base leading-relaxed overflow-x-auto pt-2">
                    @if($hasHtml)
                        {!! \App\Support\HtmlSanitizer::clean($selectedBerita->isi) !!}
                    @else
                        {!! nl2br(e($selectedBerita->isi)) !!}
                    @endif
                </div>

                <!-- 5. Baris Bagikan & Identitas Publikasi -->
                <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-xs text-slate-500">
                        Dipublikasikan pada: <strong>{{ \Carbon\Carbon::parse($selectedBerita->tanggal_post)->translatedFormat('l, d F Y') }}</strong>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-400 font-semibold mr-1">Bagikan Warta:</span>
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($selectedBerita->judul . ' - ' . request()->fullUrl()) }}" target="_blank" 
                            class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition flex items-center justify-center text-sm shadow-2xs border border-emerald-200" title="Bagikan ke WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                        <button onclick="navigator.clipboard.writeText(window.location.href); showReusableAlert('Tautan berita berhasil disalin ke clipboard!', 'success', 'Tautan Disalin');" 
                            class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 transition flex items-center justify-center text-sm shadow-2xs border border-slate-200" title="Salin Tautan">
                            <i class="fa-solid fa-link"></i>
                        </button>
                    </div>
                </div>

            </article>

            <!-- KOLOM SAMPING / SIDEBAR DETAIL (4 Kolom) - STICKY / FIXED SAAT SCROLLING KONTEN -->
            <aside class="lg:col-span-4">
                <div class="sticky top-20 space-y-6 max-h-[calc(100vh-5.5rem)] overflow-y-auto pr-1 sticky-sidebar-scroll">

                    <!-- Widget Profil Redaksi Kelurahan -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                        <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                            <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Barru" class="w-10 h-10 object-contain bg-slate-50 p-1 rounded-xl border border-slate-200">
                            <div>
                                <h3 class="font-extrabold text-xs sm:text-sm text-slate-900 leading-tight">Redaksi Warta Kelurahan</h3>
                                <p class="text-[11px] text-slate-400">Pemerintah Kelurahan Palanro</p>
                            </div>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Informasi yang dipublikasikan merupakan warta resmi seputar kegiatan pemerintahan, kemasyarakatan, dan pelayanan umum di Kelurahan Palanro.
                        </p>
                        <div class="pt-2 border-t border-slate-100 text-xs text-slate-500 space-y-1.5">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-location-dot text-sky-600 text-xs w-4"></i>
                                <span>Mallusetasi, Kab. Barru, Sulsel</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-shield-halved text-emerald-600 text-xs w-4"></i>
                                <span>Sumber Resmi & Terverifikasi</span>
                            </div>
                        </div>
                    </div>

                    <!-- Widget Kabar Terbaru Pilihan -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
                        <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 mb-4">
                            <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center text-sm font-bold">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-slate-900">Kabar Terkini Lainnya</h3>
                                <p class="text-[10px] text-slate-400">Berita terbit terbaru</p>
                            </div>
                        </div>

                        <div class="space-y-3.5">
                            @foreach($beritaTerbaru as $terbaru)
                                <a href="{{ route('berita', ['b' => $terbaru->id_berita]) }}#baca-berita" class="group block pb-3 border-b border-slate-100 last:border-none last:pb-0">
                                    <span class="text-[10px] text-slate-400 font-medium block">
                                        <i class="fa-regular fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($terbaru->tanggal_post)->translatedFormat('d M Y') }}
                                    </span>
                                    <h4 class="text-xs font-bold text-slate-800 group-hover:text-sky-600 transition leading-snug mt-1 line-clamp-2">
                                        {{ $terbaru->judul }}
                                    </h4>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Widget Jadwal Kantor Pelayanan -->
                    <div class="rounded-3xl p-6 shadow-lg border border-slate-700/60 text-white relative overflow-hidden" style="background: linear-gradient(135deg, #0b132b 0%, #1c2541 60%, #0c4a6e 100%) !important; color: #ffffff !important;">
                        <div class="absolute -right-6 -bottom-6 w-28 h-28 bg-sky-500/10 rounded-full blur-xl pointer-events-none"></div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-sky-300">
                                Informasi Layanan Resmi
                            </span>
                        </div>
                        <h3 class="text-base font-black text-white flex items-center gap-2 mb-4 tracking-tight">
                            <i class="fa-solid fa-clock text-sky-400 text-sm"></i>
                            <span>Jadwal Kantor Kelurahan</span>
                        </h3>
                        <ul class="text-xs space-y-3">
                            <li class="pb-2.5 border-b border-white/10">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-300 font-medium">Senin - Kamis</span>
                                    <span class="font-mono font-bold text-white bg-white/10 px-2.5 py-0.5 rounded-lg border border-white/10">07.30 - 16.00 WITA</span>
                                </div>
                                <div class="text-[11px] text-amber-300/95 mt-1 flex items-center gap-1.5 pl-0.5 font-medium">
                                    <i class="fa-regular fa-clock text-[10px]"></i>
                                    <span>Istirahat: 12.00 - 12.40 WITA</span>
                                </div>
                            </li>
                            <li class="pb-2.5 border-b border-white/10">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-300 font-medium">Jumat</span>
                                    <span class="font-mono font-bold text-white bg-white/10 px-2.5 py-0.5 rounded-lg border border-white/10">07.30 - 16.00 WITA</span>
                                </div>
                                <div class="text-[11px] text-amber-300/95 mt-1 flex items-center gap-1.5 pl-0.5 font-medium">
                                    <i class="fa-regular fa-clock text-[10px]"></i>
                                    <span>Istirahat: 12.00 - 13.00 WITA</span>
                                </div>
                            </li>
                            <li class="flex items-center justify-between pt-0.5">
                                <span class="text-slate-300 font-medium">Sabtu - Minggu</span>
                                <span class="text-rose-300 font-extrabold bg-rose-500/20 px-2.5 py-0.5 rounded-lg border border-rose-500/30">Libur Pelayanan</span>
                            </li>
                        </ul>
                        <div class="mt-4 pt-3 border-t border-white/10 flex items-center gap-2 text-[11px] text-sky-200">
                            <i class="fa-solid fa-circle-info text-sky-400 text-xs shrink-0"></i>
                            <span>Layanan permohonan surat online aktif 24 jam</span>
                        </div>
                    </div>

                    <!-- Banner Link ke Layanan Surat & Pengaduan -->
                    <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-xs space-y-2.5 text-xs">
                        <div class="font-bold text-slate-900 mb-1">Butuh Layanan Administrasi?</div>
                        <a href="{{ route('layanan') }}" class="flex items-center justify-between p-2.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 transition font-semibold">
                            <span class="flex items-center gap-2">
                                <i class="fa-solid fa-file-pen text-sky-600"></i>
                                <span>Pengajuan Surat Mandiri</span>
                            </span>
                            <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </a>
                        <a href="{{ route('pengaduan') }}" class="flex items-center justify-between p-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 transition font-semibold">
                            <span class="flex items-center gap-2">
                                <i class="fa-solid fa-bullhorn text-amber-600"></i>
                                <span>Pengaduan & Aspirasi</span>
                            </span>
                            <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>

                </div>
            </aside>

        </div>

        <!-- GRID BERITA TERKAIT DI BAWAH DETAIL ARTIKEL (3 KOLOM) -->
        @if($beritaList->count() > 0)
        <div class="mt-14 pt-10 border-t border-slate-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg sm:text-xl font-extrabold text-slate-900">
                        Kabar Terkait Lainnya di Palanro
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Jelajahi berita dan pengumuman terbaru lainnya
                    </p>
                </div>
                <a href="{{ route('berita') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                    Lihat Semua <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($beritaList->take(3) as $related)
                    <article class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs hover:shadow-md hover:border-sky-300 transition duration-200 flex flex-col justify-between group">
                        <div>
                            <div class="h-40 relative bg-slate-100 overflow-hidden">
                                @if($related->gambar)
                                    <img src="{{ str_starts_with($related->gambar, 'http') ? $related->gambar : asset('storage/' . $related->gambar) }}" alt="{{ $related->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full h-full bg-gradient-to-tr from-sky-100 via-sky-50 to-blue-100 flex items-center justify-center text-sky-400">
                                        <i class="fa-regular fa-newspaper text-3xl"></i>
                                    </div>
                                @endif
                                <div class="absolute top-2.5 left-2.5 bg-white text-sky-700 text-[9px] font-bold px-2 py-0.5 rounded-full border border-sky-200 shadow-xs">
                                    Palanro
                                </div>
                            </div>
                            <div class="p-4">
                                <span class="text-[10px] text-slate-400 block mb-1">
                                    <i class="fa-regular fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($related->tanggal_post)->translatedFormat('d M Y') }}
                                </span>
                                <h4 class="font-bold text-xs sm:text-sm text-slate-900 group-hover:text-sky-600 transition line-clamp-2 leading-snug">
                                    {{ $related->judul }}
                                </h4>
                                <p class="text-[11px] text-slate-500 mt-1.5 line-clamp-2 leading-relaxed">
                                    {{ Str::limit(strip_tags($related->isi), 85) }}
                                </p>
                            </div>
                        </div>
                        <div class="p-4 pt-0">
                            <a href="{{ route('berita', ['b' => $related->id_berita]) }}#baca-berita" class="text-xs font-bold text-sky-600 hover:text-sky-700 inline-flex items-center gap-1 group/btn">
                                <span>Baca Selengkapnya</span>
                                <i class="fa-solid fa-arrow-right text-[10px] group-hover/btn:translate-x-0.5 transition-transform"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>
@endif

<!-- DAFTAR UTAMA KABAR & BERITA KELURAHAN (HANYA DITAMPILKAN JIKA TIDAK MEMBUKA SATU ARTIKEL) -->
@if(!$selectedBerita)
<section class="py-14 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- KOLOM KIRI: GRID BERITA (8 Kolom) -->
            <div class="lg:col-span-8">
                
                <div class="flex items-center justify-between mb-6 pb-3 border-b border-slate-200">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                            {{ $search ? 'Hasil Pencarian: "' . $search . '"' : 'Kabar & Agenda Terkini' }}
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Menampilkan informasi resmi dari Pemerintah Kelurahan Palanro
                        </p>
                    </div>
                    @if($search)
                        <a href="{{ route('berita') }}" class="text-xs font-bold text-sky-600 hover:underline">
                            Tampilkan Semua
                        </a>
                    @endif
                </div>

                @if($beritaList->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach($beritaList as $item)
                            <article class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs hover:shadow-md hover:border-sky-300 transition duration-200 flex flex-col justify-between group">
                                <div>
                                    <!-- Thumbnail Gambar Berita -->
                                    <div class="h-44 relative bg-slate-100 overflow-hidden">
                                        @if($item->gambar)
                                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" 
                                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-tr from-sky-100 via-sky-50 to-blue-100 flex items-center justify-center text-sky-400">
                                                <i class="fa-regular fa-newspaper text-4xl"></i>
                                            </div>
                                        @endif
                                        <div class="absolute top-3 left-3 bg-white text-sky-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full border border-sky-200 shadow-2xs">
                                            Kelurahan Palanro
                                        </div>
                                    </div>

                                    <!-- Konten Singkat -->
                                    <div class="p-5">
                                        <div class="flex items-center gap-2 text-[11px] text-slate-400 mb-2 flex-wrap">
                                            <span><i class="fa-regular fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($item->tanggal_post)->translatedFormat('d M Y') }}</span>
                                            <span>•</span>
                                            <span class="text-slate-500 font-mono text-[10px]">{{ $item->id_berita }}</span>
                                            @if(str_contains(strtolower($item->isi), '<table'))
                                                <span class="text-[9px] font-bold text-indigo-700 bg-indigo-50 px-1.5 py-0.2 rounded border border-indigo-200" title="Memuat Tabel Data">
                                                    <i class="fa-solid fa-table text-[8px]"></i> Tabel
                                                </span>
                                            @endif
                                            @if(str_contains(strtolower($item->isi), '<ul') || str_contains(strtolower($item->isi), '<ol'))
                                                <span class="text-[9px] font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.2 rounded border border-emerald-200" title="Memuat Daftar Poin / Nomor">
                                                    <i class="fa-solid fa-list-check text-[8px]"></i> List
                                                </span>
                                            @endif
                                        </div>

                                        <h3 class="font-bold text-sm sm:text-base text-slate-900 group-hover:text-sky-600 transition leading-snug line-clamp-2">
                                            {{ $item->judul }}
                                        </h3>

                                        <p class="text-xs text-slate-500 mt-2 line-clamp-3 leading-relaxed">
                                            {{ Str::limit(strip_tags($item->isi), 120) }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Link Baca Selengkapnya -->
                                <div class="px-5 pb-5 pt-0 border-t border-slate-100 mt-2">
                                    <a href="{{ route('berita', ['b' => $item->id_berita]) }}#baca-berita" 
                                        class="mt-3 text-xs font-bold text-sky-600 hover:text-sky-700 inline-flex items-center gap-1 group/btn">
                                        <span>Baca Selengkapnya</span>
                                        <i class="fa-solid fa-arrow-right text-[10px] group-hover/btn:translate-x-1 transition-transform"></i>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- Pagination Links -->
                    <div class="mt-8">
                        {{ $beritaList->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-2xl p-5 sm:p-8 border border-slate-200 text-center max-w-md mx-auto">
                        <i class="fa-solid fa-file-circle-question text-3xl text-slate-400 mb-2"></i>
                        <h4 class="font-bold text-sm text-slate-800">Tidak Ada Berita Ditemukan</h4>
                        <p class="text-xs text-slate-500 mt-1">
                            Tidak ditemukan warta yang cocok dengan kata kunci "{{ $search }}".
                        </p>
                        <a href="{{ route('berita') }}" class="inline-block mt-3 px-4 py-1.5 bg-sky-600 text-white rounded-lg text-xs font-bold">
                            Tampilkan Semua Berita
                        </a>
                    </div>
                @endif

            </div>

            <!-- KOLOM KANAN: SIDEBAR & HIGHLIGHTS (4 Kolom) -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- Widget Berita Terbaru -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <h3 class="font-bold text-sm text-slate-900">Kabar Pilihan Terbaru</h3>
                    </div>

                    <div class="space-y-3.5">
                        @foreach($beritaTerbaru as $terbaru)
                            <a href="{{ route('berita', ['b' => $terbaru->id_berita]) }}#baca-berita" class="group block pb-3 border-b border-slate-100 last:border-none last:pb-0">
                                <span class="text-[10px] text-slate-400 font-medium block">
                                    <i class="fa-regular fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($terbaru->tanggal_post)->translatedFormat('d M Y') }}
                                </span>
                                <h4 class="text-xs font-bold text-slate-800 group-hover:text-sky-600 transition leading-snug mt-1 line-clamp-2">
                                    {{ $terbaru->judul }}
                                </h4>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Widget Agenda Rutin & Jadwal Pelayanan -->
                <div class="rounded-3xl p-6 shadow-lg border border-slate-700/60 text-white relative overflow-hidden" style="background: linear-gradient(135deg, #0b132b 0%, #1c2541 60%, #0c4a6e 100%) !important; color: #ffffff !important;">
                    <div class="absolute -right-6 -bottom-6 w-28 h-28 bg-sky-500/10 rounded-full blur-xl pointer-events-none"></div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-sky-300">
                            Informasi Layanan Resmi
                        </span>
                    </div>
                    <h3 class="text-base font-black text-white flex items-center gap-2 mb-4 tracking-tight">
                        <i class="fa-solid fa-clock text-sky-400 text-sm"></i>
                        <span>Jadwal Kantor Kelurahan</span>
                    </h3>
                    <ul class="text-xs space-y-3">
                        <li class="pb-2.5 border-b border-white/10">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-300 font-medium">Senin - Kamis</span>
                                <span class="font-mono font-bold text-white bg-white/10 px-2.5 py-0.5 rounded-lg border border-white/10">07.30 - 16.00 WITA</span>
                            </div>
                            <div class="text-[11px] text-amber-300/95 mt-1 flex items-center gap-1.5 pl-0.5 font-medium">
                                <i class="fa-regular fa-clock text-[10px]"></i>
                                <span>Istirahat: 12.00 - 12.40 WITA</span>
                            </div>
                        </li>
                        <li class="pb-2.5 border-b border-white/10">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-300 font-medium">Jumat</span>
                                <span class="font-mono font-bold text-white bg-white/10 px-2.5 py-0.5 rounded-lg border border-white/10">07.30 - 16.00 WITA</span>
                            </div>
                            <div class="text-[11px] text-amber-300/95 mt-1 flex items-center gap-1.5 pl-0.5 font-medium">
                                <i class="fa-regular fa-clock text-[10px]"></i>
                                <span>Istirahat: 12.00 - 13.00 WITA</span>
                            </div>
                        </li>
                        <li class="flex items-center justify-between pt-0.5">
                            <span class="text-slate-300 font-medium">Sabtu - Minggu</span>
                            <span class="text-rose-300 font-extrabold bg-rose-500/20 px-2.5 py-0.5 rounded-lg border border-rose-500/30">Libur Pelayanan</span>
                        </li>
                    </ul>
                    <div class="mt-4 pt-3 border-t border-white/10 flex items-center gap-2 text-[11px] text-sky-200">
                        <i class="fa-solid fa-circle-info text-sky-400 text-xs shrink-0"></i>
                        <span>Layanan permohonan surat online aktif 24 jam</span>
                    </div>
                </div>

                <!-- Banner Link ke Layanan Surat & Pengaduan -->
                <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-xs space-y-2.5 text-xs">
                    <div class="font-bold text-slate-900 mb-1">Butuh Layanan Lainnya?</div>
                    <a href="{{ route('layanan') }}" class="flex items-center justify-between p-2.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 transition font-semibold">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-file-pen text-sky-600"></i>
                            <span>Pengajuan Surat Mandiri</span>
                        </span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                    <a href="{{ route('pengaduan') }}" class="flex items-center justify-between p-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 transition font-semibold">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-bullhorn text-amber-600"></i>
                            <span>Pengaduan & Aspirasi</span>
                        </span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </div>

            </div>

        </div>

    </div>
</section>
@endif


@endsection
