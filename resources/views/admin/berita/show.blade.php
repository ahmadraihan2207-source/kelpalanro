@extends('layouts.admin')

@section('title', 'Detail Berita: ' . $berita->judul)
@section('page_title', 'Detail Berita')
@section('header_title', 'Pratinjau Artikel Warta Kelurahan')

@push('styles')
<style>
    /* Styling khusus konten artikel agar rapi dan konsisten */
    .article-body-content h1, .article-body-content h2, .article-body-content h3, .article-body-content h4 {
        color: #0f172a;
        font-weight: 800;
        margin-top: 1.5rem;
        margin-bottom: 0.65rem;
        line-height: 1.35;
    }
    .article-body-content h2 { font-size: 1.4rem; }
    .article-body-content h3 { font-size: 1.2rem; }
    .article-body-content h4 { font-size: 1.05rem; }
    .article-body-content p {
        margin-bottom: 1.15rem;
        line-height: 1.8;
        color: #334155;
        font-size: 0.95rem;
    }
    .article-body-content ul {
        list-style-type: disc;
        margin-left: 1.5rem;
        margin-bottom: 1.25rem;
        color: #334155;
        font-size: 0.95rem;
    }
    .article-body-content ol {
        list-style-type: decimal;
        margin-left: 1.5rem;
        margin-bottom: 1.25rem;
        color: #334155;
        font-size: 0.95rem;
    }
    .article-body-content li {
        margin-bottom: 0.45rem;
        line-height: 1.7;
    }
    .article-body-content blockquote {
        border-left: 4px solid #0284c7;
        padding-left: 1.25rem;
        font-style: italic;
        color: #475569;
        margin: 1.5rem 0;
        background: #f8fafc;
        padding: 1rem 1.25rem;
        border-radius: 0 0.75rem 0.75rem 0;
        font-size: 0.95rem;
    }
    .article-body-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 1.5rem 0;
        font-size: 0.85rem;
        border-radius: 0.75rem;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }
    .article-body-content th {
        background: #0f172a;
        color: #ffffff;
        font-weight: 700;
        padding: 0.85rem 1rem;
        text-align: left;
        border: 1px solid #334155;
    }
    .article-body-content td {
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        color: #334155;
    }
    .article-body-content tr:nth-child(even) {
        background-color: #f8fafc;
    }
    .article-body-content tr:hover {
        background-color: #f1f5f9;
    }
    .article-body-content figure {
        margin: 1.5rem 0;
    }
    .article-body-content figure img {
        border-radius: 0.85rem;
        width: 100%;
        max-height: 460px;
        object-fit: cover;
        border: 1px solid #e2e8f0;
    }
    .article-body-content figcaption {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.5rem;
        text-align: center;
        font-style: italic;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">

    <!-- BREADCRUMB & HEADER TINDAKAN -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-slate-400 mb-1">
                <a href="{{ route('admin.berita') }}" class="hover:text-emerald-600 transition flex items-center gap-1">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Kabar & Berita
                </a>
                <span>/</span>
                <span class="text-emerald-700">Detail & Pratinjau Artikel</span>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <span class="font-mono text-xs font-extrabold bg-slate-100 text-slate-700 px-2.5 py-0.5 rounded-lg border border-slate-200">
                    {{ $berita->id_berita }}
                </span>
                <span class="text-[10px] font-extrabold bg-emerald-100 text-emerald-800 px-2.5 py-0.5 rounded-full border border-emerald-200 flex items-center gap-1">
                    <i class="fa-solid fa-circle-check text-[8px]"></i> Terbit Aktif
                </span>
                <span class="text-xs text-slate-400">
                    <i class="fa-regular fa-calendar text-slate-400 mr-1"></i> {{ \Carbon\Carbon::parse($berita->tanggal_post)->translatedFormat('l, d F Y') }}
                </span>
            </div>
        </div>

        <!-- TOMBOL AKSI MANAJEMEN -->
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.berita') }}" class="px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 border border-slate-200">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
            </a>

            <a href="{{ route('berita.detail_public', $berita->id_berita) }}" target="_blank" class="px-3.5 py-2.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition flex items-center gap-1.5 border border-indigo-200">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka di Web Publik
            </a>

            <a href="{{ route('admin.berita.edit', $berita->id_berita) }}" class="px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                <i class="fa-solid fa-pen-to-square"></i> Edit Berita Ini
            </a>

            <form action="{{ route('admin.berita.delete', $berita->id_berita) }}" method="POST" data-confirm="Hapus warta berita ini secara permanen?" data-confirm-title="Hapus Berita" data-confirm-type="danger" data-confirm-ok="Ya, Hapus">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition flex items-center gap-1.5 border border-rose-200">
                    <i class="fa-solid fa-trash-can"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- KONTEN UTAMA ARTIKEL BERITA & SIDEBAR -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- KOLOM UTAMA: LEMBAR BACA ARTIKEL (8 Kolom) -->
        <article class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/90 shadow-xs space-y-6">
            
            <!-- Metadata Quick Stats Grid (4 Kolom) -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-3.5 bg-slate-50 rounded-2xl border border-slate-200/80 text-xs">
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Tanggal Terbit</span>
                    <span class="font-extrabold text-slate-800 text-xs mt-0.5 block">
                        {{ \Carbon\Carbon::parse($berita->tanggal_post)->translatedFormat('d M Y') }}
                    </span>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Penulis</span>
                    <span class="font-extrabold text-slate-800 text-xs mt-0.5 block truncate">
                        {{ $berita->user?->nama ?? 'Aparatur Kelurahan' }}
                    </span>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Kategori</span>
                    <span class="font-extrabold text-emerald-700 text-xs mt-0.5 block">
                        Warta Kelurahan
                    </span>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Volume Konten</span>
                    <span class="font-extrabold text-sky-700 text-xs mt-0.5 block">
                        {{ str_word_count(strip_tags($berita->isi)) }} Kata
                    </span>
                </div>
            </div>

            <!-- Judul Berita -->
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight">
                {{ $berita->judul }}
            </h1>

            <!-- 1. FOTO DOKUMENTASI UTAMA -->
            @if($berita->gambar)
                <div class="rounded-2xl overflow-hidden border border-slate-200 aspect-video max-h-[460px] bg-slate-100 shadow-2xs">
                    <img src="{{ str_starts_with($berita->gambar, 'http') ? $berita->gambar : asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
                </div>
                <p class="text-[11px] text-slate-400 text-center italic -mt-2">
                    Dokumentasi resmi: {{ $berita->judul }} — Pemerintah Kelurahan Palanro
                </p>
            @else
                <div class="rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-700 text-white p-6 sm:p-8 flex items-center justify-between shadow-xs">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-200 block mb-1">Siaran Pers Resmi</span>
                        <h3 class="text-lg sm:text-xl font-bold max-w-lg">{{ $berita->judul }}</h3>
                        <p class="text-xs text-emerald-100 mt-1">Diterbitkan oleh Pemerintah Kelurahan Palanro, Mallusetasi</p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-white/10 flex items-center justify-center text-2xl text-white shrink-0">
                        <i class="fa-regular fa-newspaper"></i>
                    </div>
                </div>
            @endif

            <!-- 2, 3, 4. ISI LENGKAP: PARAGRAF, LIST, DAN TABEL -->
            @php
                $hasHtml = strip_tags($berita->isi) !== $berita->isi;
            @endphp

            <div class="article-body-content pt-2">
                @if($hasHtml)
                    {!! \App\Support\HtmlSanitizer::clean($berita->isi) !!}
                @else
                    {!! nl2br(e($berita->isi)) !!}
                @endif
            </div>

            <!-- Footer Artikel -->
            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <div>
                    Terakhir diperbarui: <strong>{{ $berita->updated_at ? $berita->updated_at->translatedFormat('d F Y, H:i') : '-' }} WITA</strong>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.berita.edit', $berita->id_berita) }}" class="text-sky-600 hover:text-sky-800 font-bold flex items-center gap-1">
                        <i class="fa-solid fa-pen-to-square"></i> Perbaiki Artikel Ini
                    </a>
                </div>
            </div>

        </article>

        <!-- KOLOM SAMPING / SIDEBAR (4 Kolom) - STICKY / FIXED SAAT SCROLLING KONTEN -->
        <aside class="lg:col-span-4">
            <div class="sticky top-6 space-y-6">

                <!-- KARTU ANALISIS UNSUR KONTEN (FOTO, LIST, PARAGRAF, TABEL) -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-900">Struktur Komponen Artikel</h4>
                        <p class="text-[10px] text-slate-400">Pemeriksaan unsur warta</p>
                    </div>
                </div>

                <div class="space-y-2.5 text-xs">
                    <!-- Foto -->
                    <div class="flex items-center justify-between p-2.5 rounded-xl {{ $berita->gambar ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-50 text-slate-500 border border-slate-200' }}">
                        <span class="flex items-center gap-2 font-bold">
                            <i class="fa-solid fa-camera {{ $berita->gambar ? 'text-emerald-600' : 'text-slate-400' }}"></i>
                            <span>Foto Banner Utama</span>
                        </span>
                        <span class="text-[10px] font-extrabold px-2 py-0.5 rounded {{ $berita->gambar ? 'bg-emerald-200 text-emerald-900' : 'bg-slate-200 text-slate-700' }}">
                            {{ $berita->gambar ? 'Ada Foto' : 'Tanpa Foto' }}
                        </span>
                    </div>

                    <!-- Paragraf -->
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-sky-50 text-sky-800 border border-sky-200">
                        <span class="flex items-center gap-2 font-bold">
                            <i class="fa-solid fa-paragraph text-sky-600"></i>
                            <span>Uraian Paragraf Narasi</span>
                        </span>
                        <span class="text-[10px] font-extrabold bg-sky-200 text-sky-900 px-2 py-0.5 rounded">
                            Tersedia ({{ str_word_count(strip_tags($berita->isi)) }} kata)
                        </span>
                    </div>

                    <!-- List -->
                    @php
                        $hasList = str_contains(strtolower($berita->isi), '<ul') || str_contains(strtolower($berita->isi), '<ol');
                    @endphp
                    <div class="flex items-center justify-between p-2.5 rounded-xl {{ $hasList ? 'bg-indigo-50 text-indigo-800 border border-indigo-200' : 'bg-slate-50 text-slate-500 border border-slate-200' }}">
                        <span class="flex items-center gap-2 font-bold">
                            <i class="fa-solid fa-list-check {{ $hasList ? 'text-indigo-600' : 'text-slate-400' }}"></i>
                            <span>Daftar Poin / Nomor (List)</span>
                        </span>
                        <span class="text-[10px] font-extrabold px-2 py-0.5 rounded {{ $hasList ? 'bg-indigo-200 text-indigo-900' : 'bg-slate-200 text-slate-700' }}">
                            {{ $hasList ? 'Ada List' : 'Belum Ada' }}
                        </span>
                    </div>

                    <!-- Tabel -->
                    @php
                        $hasTable = str_contains(strtolower($berita->isi), '<table');
                    @endphp
                    <div class="flex items-center justify-between p-2.5 rounded-xl {{ $hasTable ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-slate-50 text-slate-500 border border-slate-200' }}">
                        <span class="flex items-center gap-2 font-bold">
                            <i class="fa-solid fa-table {{ $hasTable ? 'text-amber-600' : 'text-slate-400' }}"></i>
                            <span>Tabel Data Informasi</span>
                        </span>
                        <span class="text-[10px] font-extrabold px-2 py-0.5 rounded {{ $hasTable ? 'bg-amber-200 text-amber-900' : 'bg-slate-200 text-slate-700' }}">
                            {{ $hasTable ? 'Ada Tabel' : 'Belum Ada' }}
                        </span>
                    </div>
                </div>

                @if(!$hasTable || !$hasList)
                    <div class="pt-2">
                        <a href="{{ route('admin.berita.edit', $berita->id_berita) }}" class="w-full py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center justify-center gap-1.5 border border-slate-200">
                            <i class="fa-solid fa-plus text-[10px]"></i> Tambah List / Tabel ke Berita
                        </a>
                    </div>
                @endif
            </div>

            <!-- KARTU INFORMASI PUBLIKASI -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-info"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-900">Informasi Arsip</h4>
                        <p class="text-[10px] text-slate-400">Data teknis penyimpanan</p>
                    </div>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Nomor Registrasi:</span>
                        <span class="font-mono font-bold text-slate-800">{{ $berita->id_berita }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Penulis:</span>
                        <span class="font-bold text-slate-800">{{ $berita->user?->nama ?? 'Aparatur Kelurahan' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Tanggal Tayang:</span>
                        <span class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($berita->tanggal_post)->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Dibuat Sistem:</span>
                        <span class="font-semibold text-slate-700">{{ $berita->created_at ? $berita->created_at->diffForHumans() : '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5">
                        <span class="text-slate-400">Akses Warga:</span>
                        <span class="font-bold text-emerald-700">Dapat Diakses Publik</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                    <a href="{{ route('berita.detail_public', $berita->id_berita) }}" target="_blank" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs transition text-center shadow-xs flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i> Tinjau Halaman Pembaca Warga
                    </a>
                    <a href="{{ route('admin.berita.edit', $berita->id_berita) }}" class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition text-center border border-slate-200 flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-pen-to-square text-[10px]"></i> Ubah / Edit Artikel Ini
                    </a>
                </div>
            </div>

            </div>
        </aside>

    </div>

</div>
@endsection

