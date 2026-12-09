@extends('layouts.admin')

@section('title', 'Dashboard Administrator')
@section('page_title', 'Dashboard')
@section('header_title', 'Ringkasan & Pelayanan Kelurahan Palanro')

@section('content')
<div class="space-y-6">

    <!-- HERO GREETING BANNER -->
    <div class="rounded-2xl sm:rounded-3xl p-5 sm:p-8 text-white relative overflow-hidden shadow-xl" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 50%, #0c4a6e 100%);">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white/20 text-white border border-white/30 backdrop-blur-sm shadow-xs mb-3">
                    <i class="fa-solid fa-circle-check text-emerald-300 text-xs"></i>
                    Layanan Digital Kelurahan Aktif
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Selamat Datang di Panel Kelurahan Palanro
                </h1>
                <p class="text-xs sm:text-sm text-sky-100 mt-2 leading-relaxed">
                    Kelola seluruh administrasi persuratan nikah resmi, aduan dan aspirasi warga, publikasi kabar terkini, serta data profil wilayah terintegrasi langsung dengan portal publik.
                </p>
                <div class="flex flex-wrap items-center gap-3 mt-5">
                    <a href="{{ route('admin.surat') }}" class="px-4 py-2 rounded-xl bg-white text-sky-900 font-extrabold text-xs hover:bg-sky-50 shadow-md transition flex items-center gap-2">
                        <i class="fa-solid fa-file-signature text-sky-600"></i> Verifikasi Surat Masuk
                        @if($pendingSuratCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-400 text-slate-900">
                                {{ $pendingSuratCount }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('admin.pengaduan') }}" class="px-4 py-2 rounded-xl bg-sky-950/40 text-white font-bold text-xs hover:bg-sky-950/60 border border-white/20 transition flex items-center gap-2">
                        <i class="fa-solid fa-bullhorn text-amber-300"></i> Respon Pengaduan Warga
                        @if($pendingPengaduanCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white">
                                {{ $pendingPengaduanCount }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('home') }}" target="_blank" class="px-4 py-2 rounded-xl bg-transparent text-sky-200 font-semibold text-xs hover:text-white transition flex items-center gap-1.5">
                        <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i> Lihat Tampilan Publik
                    </a>
                </div>
            </div>

            <!-- Pejabat Kelurahan Badge -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 flex items-center gap-3.5 w-full md:w-auto flex-shrink-0">
                <img src="{{ asset('images/lurah.jpg') }}" alt="Foto Lurah" class="w-14 h-14 rounded-xl object-cover border-2 border-white/40 bg-slate-800 shadow-md" onerror="this.src='https://ui-avatars.com/api/?name=Lurah+Palanro&background=0284c7&color=fff'">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-sky-200 block">Kepala Kelurahan</span>
                    <h3 class="text-sm font-bold text-white">Khaerul Ihwan, S.Kom., M.AP</h3>
                    <p class="text-[11px] text-sky-100">Pemerintah Kelurahan Palanro</p>
                </div>
            </div>
        </div>

        <!-- Decorative Watermark Logo Barru -->
        <div class="absolute -right-6 -bottom-10 opacity-10 pointer-events-none w-64 h-64">
            <img src="{{ asset('images/logo-barru.png') }}" alt="" class="w-full h-full object-contain">
        </div>
    </div>

    <!-- 4 KARTU STATISTIK UTAMA (MENYESUAIKAN MENU PUBLIK) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- 1. Layanan Surat -->
        <a href="{{ route('admin.surat') }}" class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-xs hover:shadow-md hover:border-sky-300 transition duration-150 block group">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg border border-sky-100 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-file-signature"></i>
                </span>
                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full {{ $pendingSuratCount > 0 ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                    {{ $pendingSuratCount }} Menunggu
                </span>
            </div>
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Permohonan Surat</p>
            <h3 class="text-2xl font-black text-slate-900 mt-0.5">{{ $totalSurat }}</h3>
            <p class="text-[11px] text-slate-400 mt-2 flex items-center gap-1">
                <span class="text-emerald-600 font-bold">{{ $selesaiSuratCount }}</span> Selesai diproses & siap cetak
            </p>
        </a>

        <!-- 2. Pengaduan Warga -->
        <a href="{{ route('admin.pengaduan') }}" class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-xs hover:shadow-md hover:border-rose-300 transition duration-150 block group">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg border border-rose-100 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-bullhorn"></i>
                </span>
                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full {{ $pendingPengaduanCount > 0 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                    {{ $pendingPengaduanCount }} Baru
                </span>
            </div>
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pengaduan Warga</p>
            <h3 class="text-2xl font-black text-slate-900 mt-0.5">{{ $totalPengaduan }}</h3>
            <p class="text-[11px] text-slate-400 mt-2 flex items-center gap-1">
                <span class="text-emerald-600 font-bold">{{ $selesaiPengaduanCount }}</span> Telah ditindaklanjuti
            </p>
        </a>

        <!-- 3. Kabar & Berita -->
        <a href="{{ route('admin.berita') }}" class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-xs hover:shadow-md hover:border-emerald-300 transition duration-150 block group">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg border border-emerald-100 group-hover:scale-110 transition-transform">
                    <i class="fa-regular fa-newspaper"></i>
                </span>
                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Publikasi
                </span>
            </div>
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kabar & Berita</p>
            <h3 class="text-2xl font-black text-slate-900 mt-0.5">{{ $totalBerita }}</h3>
            <p class="text-[11px] text-slate-400 mt-2">Artikel tayang di portal resmi</p>
        </a>

        <!-- 4. Data Warga -->
        <a href="{{ route('admin.warga') }}" class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-xs hover:shadow-md hover:border-indigo-300 transition duration-150 block group">
            <div class="flex items-center justify-between mb-3">
                <span class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg border border-indigo-100 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-users"></i>
                </span>
                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                    Kependudukan
                </span>
            </div>
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Warga Terdata</p>
            <h3 class="text-2xl font-black text-slate-900 mt-0.5">{{ $totalWarga }}</h3>
            <p class="text-[11px] text-slate-400 mt-2">Data kependudukan & pemohon</p>
        </a>

    </div>

    @php
        $rasioSelesaiSurat = $totalSurat > 0 ? round(($selesaiSuratCount / $totalSurat) * 100, 1) : 0;
        $rasioSelesaiAduan = $totalPengaduan > 0 ? round(($selesaiPengaduanCount / $totalPengaduan) * 100, 1) : 0;
        $rasioVerifikasiWarga = $totalWarga > 0 ? round((($wargaStats['terverifikasi'] ?? 0) / $totalWarga) * 100, 1) : 0;
        $persenLaki = $totalWarga > 0 ? round((($wargaStats['laki_laki'] ?? 0) / $totalWarga) * 100, 1) : 0;
        $persenPerempuan = $totalWarga > 0 ? round((($wargaStats['perempuan'] ?? 0) / $totalWarga) * 100, 1) : 0;
    @endphp

    <!-- SECTION VISUALISASI DATA KUANTITATIF & DIAGRAM -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- DIAGRAM 1: TREN LAYANAN SURAT & PENGADUAN 6 BULAN TERAKHIR -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-sm font-bold shrink-0">
                        <i class="fa-solid fa-chart-column"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Tren Pelayanan 6 Bulan Terakhir</h3>
                        <p class="text-[11px] text-slate-400">Perbandingan volume permohonan surat & pengaduan warga per bulan</p>
                    </div>
                </div>
                <span class="text-[11px] font-bold text-sky-700 bg-sky-50 px-3 py-1 rounded-full border border-sky-200 w-fit">
                    Total Aktivitas: {{ $totalSurat + $totalPengaduan }}
                </span>
            </div>

            <div class="relative h-64 sm:h-72 mt-4">
                <canvas id="chartTrenBulanan"></canvas>
            </div>
        </div>

        <!-- DIAGRAM 2: DISTRIBUSI STATUS PERMOHONAN SURAT -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-sm font-bold shrink-0">
                        <i class="fa-solid fa-chart-pie"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Status Permohonan Surat</h3>
                        <p class="text-[11px] text-slate-400">Tingkat penyelesaian: <strong class="text-emerald-600">{{ $rasioSelesaiSurat }}%</strong></p>
                    </div>
                </div>
            </div>

            <div class="relative h-52 sm:h-56 mt-4">
                <canvas id="chartStatusSurat"></canvas>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mt-4 pt-3 border-t border-slate-100 text-center text-[11px]">
                <div class="p-2 rounded-xl bg-amber-50/70 border border-amber-200/70">
                    <span class="block text-amber-700 font-bold">Menunggu</span>
                    <span class="text-sm font-black text-slate-900">{{ $pendingSuratCount }}</span>
                </div>
                <div class="p-2 rounded-xl bg-sky-50/70 border border-sky-200/70">
                    <span class="block text-sky-700 font-bold">Diproses</span>
                    <span class="text-sm font-black text-slate-900">{{ $prosesSuratCount }}</span>
                </div>
                <div class="p-2 rounded-xl bg-emerald-50/70 border border-emerald-200/70">
                    <span class="block text-emerald-700 font-bold">Selesai</span>
                    <span class="text-sm font-black text-slate-900">{{ $selesaiSuratCount }}</span>
                </div>
                <div class="p-2 rounded-xl bg-rose-50/70 border border-rose-200/70">
                    <span class="block text-rose-700 font-bold">Ditolak</span>
                    <span class="text-sm font-black text-slate-900">{{ $ditolakSuratCount }}</span>
                </div>
            </div>
        </div>

    </div>

    <!-- BARIS 2 DIAGRAM KUANTITATIF: KEPENDUDUKAN, KATEGORI ADUAN, & JENIS SURAT POPULER -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- DIAGRAM 3: VERIFIKASI & DEMOGRAFI GENDER WARGA -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center text-sm font-bold shrink-0">
                        <i class="fa-solid fa-user-check"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Verifikasi & Gender Warga</h3>
                        <p class="text-[11px] text-slate-400">Terverifikasi: <strong class="text-indigo-600">{{ $rasioVerifikasiWarga }}%</strong> dari {{ $totalWarga }} warga</p>
                    </div>
                </div>
            </div>

            <div class="relative h-48 mt-4">
                <canvas id="chartVerifikasiWarga"></canvas>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 space-y-2 text-xs">
                <div class="flex items-center justify-between text-[11px] font-bold">
                    <span class="text-sky-700"><i class="fa-solid fa-mars mr-1"></i> Laki-laki: {{ $wargaStats['laki_laki'] ?? 0 }} ({{ $persenLaki }}%)</span>
                    <span class="text-rose-600"><i class="fa-solid fa-venus mr-1"></i> Perempuan: {{ $wargaStats['perempuan'] ?? 0 }} ({{ $persenPerempuan }}%)</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden flex">
                    <div class="bg-sky-500 h-full" style="width: {{ $persenLaki }}%"></div>
                    <div class="bg-rose-500 h-full" style="width: {{ $persenPerempuan }}%"></div>
                </div>
            </div>
        </div>

        <!-- DIAGRAM 4: SEBARAN KATEGORI PENGADUAN WARGA -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center text-sm font-bold shrink-0">
                        <i class="fa-solid fa-chart-bar"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Kategori Pengaduan Warga</h3>
                        <p class="text-[11px] text-slate-400">Rasio tindak lanjut selesai: <strong class="text-emerald-600">{{ $rasioSelesaiAduan }}%</strong></p>
                    </div>
                </div>
            </div>

            <div class="relative h-56 mt-4">
                @if($topKategoriPengaduan->isNotEmpty())
                    <canvas id="chartKategoriPengaduan"></canvas>
                @else
                    <div class="h-full flex flex-col items-center justify-center text-slate-400 text-xs">
                        <i class="fa-regular fa-chart-bar text-3xl mb-2 text-slate-300"></i>
                        <span>Belum ada data kategori pengaduan.</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- DATA KUANTITATIF 5: TOP 5 JENIS SURAT TERPOPULER -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center text-sm font-bold shrink-0">
                        <i class="fa-solid fa-ranking-star"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Top 5 Jenis Surat Diajukan</h3>
                        <p class="text-[11px] text-slate-400">Distribusi kuantitatif layanan persuratan</p>
                    </div>
                </div>
            </div>

            <div class="mt-4 space-y-3.5 flex-1">
                @forelse($topJenisSurat as $item)
                    @php
                        $pct = $totalSurat > 0 ? round(($item->total / $totalSurat) * 100, 1) : 0;
                    @endphp
                    <div class="space-y-1">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="font-bold text-slate-700 truncate">{{ $item->jenis_surat }}</span>
                            <span class="font-extrabold text-sky-700 shrink-0">{{ $item->total }} <span class="text-[10px] font-semibold text-slate-400">({{ $pct }}%)</span></span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-sky-500 to-blue-600" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="h-44 flex flex-col items-center justify-center text-slate-400 text-xs">
                        <i class="fa-regular fa-file-lines text-3xl mb-2 text-slate-300"></i>
                        <span>Belum ada data pengajuan surat.</span>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- 2 KOLOM AKTIVITAS TERBARU -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- KOLOM KIRI: PERMOHONAN SURAT TERBARU -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-file-signature"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Permohonan Surat Terbaru</h3>
                            <p class="text-[11px] text-slate-400">Pengajuan mandiri dari warga Kelurahan Palanro</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.surat') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1">
                        Lihat Semua <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($recentSurat as $surat)
                        <div class="p-4 hover:bg-slate-50/80 transition flex items-center justify-between gap-3 text-xs">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span class="font-mono font-bold text-slate-700">{{ $surat->id_pengajuan }}</span>
                                    <span class="text-[10px] text-slate-400">• {{ \Carbon\Carbon::parse($surat->tanggal_pengajuan)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h4 class="font-bold text-slate-900 truncate">
                                    {{ $surat->warga?->nama ?? 'Pemohon Warga' }}
                                </h4>
                                <p class="text-[11px] text-sky-700 font-medium truncate">
                                    {{ $surat->jenis_surat }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 flex-shrink-0">
                                @if($surat->status == 'menunggu')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Menunggu</span>
                                @elseif($surat->status == 'proses')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">Diproses</span>
                                @elseif($surat->status == 'selesai')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Selesai</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                                @endif

                                <a href="{{ route('admin.surat', ['q' => $surat->id_pengajuan]) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-sky-600 hover:bg-sky-50 transition" title="Verifikasi">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-slate-400 text-xs">
                            <i class="fa-regular fa-folder-open text-3xl mb-2 text-slate-300 block"></i>
                            Belum ada riwayat permohonan surat masuk.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="p-4 bg-slate-50/60 border-t border-slate-100 text-center">
                <a href="{{ route('admin.surat') }}" class="text-xs font-bold text-slate-700 hover:text-sky-600 transition">
                    Buka Kelola Seluruh Layanan Surat & Format Cetak <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
                </a>
            </div>
        </div>

        <!-- KOLOM KANAN: PENGADUAN WARGA TERBARU -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-bullhorn"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Pengaduan Warga Terbaru</h3>
                            <p class="text-[11px] text-slate-400">Laporan aspirasi dan keluhan lingkungan</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.pengaduan') }}" class="text-xs font-bold text-rose-600 hover:text-rose-700 flex items-center gap-1">
                        Lihat Semua <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($recentPengaduan as $aduan)
                        <div class="p-4 hover:bg-slate-50/80 transition flex items-center justify-between gap-3 text-xs">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span class="font-mono font-bold text-slate-700">{{ $aduan->id_pengaduan }}</span>
                                    <span class="text-[10px] text-slate-400">• {{ \Carbon\Carbon::parse($aduan->tanggal_pengaduan)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h4 class="font-bold text-slate-900 truncate">
                                    {{ $aduan->judul }}
                                </h4>
                                <p class="text-[11px] text-slate-500 truncate">
                                    Dari: {{ $aduan->warga?->nama ?? 'Warga Anonim' }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 flex-shrink-0">
                                @if($aduan->status == 'menunggu')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Menunggu</span>
                                @elseif($aduan->status == 'proses')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">Ditindaklanjuti</span>
                                @elseif($aduan->status == 'selesai')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Selesai</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                                @endif

                                <a href="{{ route('admin.pengaduan', ['q' => $aduan->id_pengaduan]) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Beri Tanggapan">
                                    <i class="fa-solid fa-reply"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-slate-400 text-xs">
                            <i class="fa-regular fa-comment-dots text-3xl mb-2 text-slate-300 block"></i>
                            Belum ada laporan pengaduan dari warga.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="p-4 bg-slate-50/60 border-t border-slate-100 text-center">
                <a href="{{ route('admin.pengaduan') }}" class="text-xs font-bold text-slate-700 hover:text-rose-600 transition">
                    Buka Kelola & Tindaklanjuti Pengaduan <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
                </a>
            </div>
        </div>

    </div>

    <!-- PINTASAN FITUR UTAMA KELURAHAN (SESUAI DOKUMEN & PORTAL PUBLIK) -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
        <div class="mb-4">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-cubes text-sky-600"></i> Menu Pengelolaan Layanan Kelurahan Palanro
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">Navigasi langsung ke modul pengelolaan yang bersinkronisasi dengan portal warga publik</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <a href="{{ route('admin.surat') }}" class="p-4 rounded-2xl bg-sky-50/70 border border-sky-200 hover:border-sky-400 transition group block">
                <div class="w-9 h-9 rounded-xl bg-sky-600 text-white flex items-center justify-center text-sm shadow-xs mb-3 group-hover:scale-105 transition">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">Layanan 5 Surat Nikah</h4>
                <p class="text-[11px] text-slate-600 mt-1">Verifikasi berkas Model N1, N2, N4, N5, & Catin Sehat Puskesmas.</p>
            </a>

            <a href="{{ route('admin.pengaduan') }}" class="p-4 rounded-2xl bg-rose-50/70 border border-rose-200 hover:border-rose-400 transition group block">
                <div class="w-9 h-9 rounded-xl bg-rose-600 text-white flex items-center justify-center text-sm shadow-xs mb-3 group-hover:scale-105 transition">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">Aspirasi & Pengaduan</h4>
                <p class="text-[11px] text-slate-600 mt-1">Berikan respon dan tanggapan resmi dari pihak Kelurahan Palanro.</p>
            </a>

            <a href="{{ route('admin.berita') }}" class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200 hover:border-emerald-400 transition group block">
                <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-sm shadow-xs mb-3 group-hover:scale-105 transition">
                    <i class="fa-regular fa-newspaper"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">Kabar & Publikasi Berita</h4>
                <p class="text-[11px] text-slate-600 mt-1">Terbitkan informasi kegiatan, pengumuman, dan berita terkini kelurahan.</p>
            </a>

            <a href="{{ route('admin.profil') }}" class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200 hover:border-amber-400 transition group block">
                <div class="w-9 h-9 rounded-xl bg-amber-600 text-white flex items-center justify-center text-sm shadow-xs mb-3 group-hover:scale-105 transition">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-900">Profil & Struktur Wilayah</h4>
                <p class="text-[11px] text-slate-600 mt-1">Kelola visi, misi, sejarah, dan struktur kepegawaian Kelurahan Palanro.</p>
            </a>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
    Chart.defaults.color = '#64748b';

    // 1. Tren Bulanan (Bar Chart)
    const trenCtx = document.getElementById('chartTrenBulanan');
    if (trenCtx) {
        new Chart(trenCtx, {
            type: 'bar',
            data: {
                labels: @json($monthlyChart['labels'] ?? []),
                datasets: [
                    {
                        label: 'Permohonan Surat',
                        data: @json($monthlyChart['surat'] ?? []),
                        backgroundColor: 'rgba(2, 132, 199, 0.85)',
                        borderRadius: 6,
                        maxBarThickness: 28,
                    },
                    {
                        label: 'Pengaduan Warga',
                        data: @json($monthlyChart['pengaduan'] ?? []),
                        backgroundColor: 'rgba(244, 63, 94, 0.82)',
                        borderRadius: 6,
                        maxBarThickness: 28,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', align: 'end', labels: { boxWidth: 12, usePointStyle: true } }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // 2. Status Permohonan Surat (Doughnut)
    const suratCtx = document.getElementById('chartStatusSurat');
    if (suratCtx) {
        new Chart(suratCtx, {
            type: 'doughnut',
            data: {
                labels: ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'],
                datasets: [{
                    data: [{{ $pendingSuratCount }}, {{ $prosesSuratCount }}, {{ $selesaiSuratCount }}, {{ $ditolakSuratCount }}],
                    backgroundColor: ['#f59e0b', '#0ea5e9', '#10b981', '#f43f5e'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, font: { size: 11 } } }
                }
            }
        });
    }

    // 3. Status Verifikasi Warga (Doughnut)
    const wargaCtx = document.getElementById('chartVerifikasiWarga');
    if (wargaCtx) {
        new Chart(wargaCtx, {
            type: 'doughnut',
            data: {
                labels: ['Terverifikasi', 'Menunggu ACC', 'Belum Lengkap', 'Ditolak'],
                datasets: [{
                    data: [
                        {{ $wargaStats['terverifikasi'] ?? 0 }},
                        {{ $wargaStats['menunggu'] ?? 0 }},
                        {{ $wargaStats['belum_lengkap'] ?? 0 }},
                        {{ $wargaStats['ditolak'] ?? 0 }}
                    ],
                    backgroundColor: ['#10b981', '#f59e0b', '#94a3b8', '#f43f5e'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, font: { size: 11 } } }
                }
            }
        });
    }

    // 4. Kategori Pengaduan (Horizontal Bar)
    const aduanCtx = document.getElementById('chartKategoriPengaduan');
    if (aduanCtx) {
        new Chart(aduanCtx, {
            type: 'bar',
            data: {
                labels: @json($topKategoriPengaduan->pluck('kategori_label')->values()),
                datasets: [{
                    label: 'Jumlah Aduan',
                    data: @json($topKategoriPengaduan->pluck('total')->values()),
                    backgroundColor: 'rgba(225, 29, 72, 0.8)',
                    borderRadius: 6,
                    maxBarThickness: 22
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } },
                    y: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endpush
