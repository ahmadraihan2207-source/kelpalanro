@extends('layouts.admin')

@section('title', 'Tulis Berita Baru')
@section('page_title', 'Tulis Berita')
@section('header_title', 'Publikasi Kabar & Berita Kelurahan')

@push('styles')
<style>
    /* Styling konten artikel & visual editor */
    .article-visual-canvas,
    .article-preview-content {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        color: #1e293b;
        line-height: 1.75;
    }
    .article-visual-canvas:empty:before {
        content: attr(data-placeholder);
        color: #94a3b8;
        font-style: italic;
        cursor: text;
        pointer-events: none;
        display: block;
    }
    .article-visual-canvas h1, .article-preview-content h1,
    .article-visual-canvas h2, .article-preview-content h2,
    .article-visual-canvas h3, .article-preview-content h3,
    .article-visual-canvas h4, .article-preview-content h4 {
        color: #0f172a;
        font-weight: 800;
        margin-top: 1.25rem;
        margin-bottom: 0.5rem;
        line-height: 1.35;
    }
    .article-visual-canvas h2, .article-preview-content h2 { font-size: 1.35rem; }
    .article-visual-canvas h3, .article-preview-content h3 { font-size: 1.15rem; }
    .article-visual-canvas h4, .article-preview-content h4 { font-size: 1rem; }
    .article-visual-canvas p, .article-preview-content p {
        margin-bottom: 0.85rem;
        line-height: 1.75;
        color: #334155;
    }
    .article-visual-canvas ul, .article-preview-content ul {
        list-style-type: disc;
        margin-left: 1.5rem;
        margin-bottom: 1rem;
        color: #334155;
    }
    .article-visual-canvas ol, .article-preview-content ol {
        list-style-type: decimal;
        margin-left: 1.5rem;
        margin-bottom: 1rem;
        color: #334155;
    }
    .article-visual-canvas li, .article-preview-content li {
        margin-bottom: 0.35rem;
        line-height: 1.6;
    }
    .article-visual-canvas blockquote, .article-preview-content blockquote {
        border-left: 4px solid #0284c7;
        padding-left: 1rem;
        font-style: italic;
        color: #334155;
        margin: 1.25rem 0;
        background: #f8fafc;
        padding: 0.85rem 1.25rem;
        border-radius: 0 0.75rem 0.75rem 0;
        border-top: 1px solid #e2e8f0;
        border-right: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }
    .article-visual-canvas table, .article-preview-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 1.25rem 0;
        font-size: 0.875rem;
        border-radius: 0.75rem;
        overflow: hidden;
        border: 1px solid #cbd5e1;
    }
    .article-visual-canvas th, .article-preview-content th {
        background: #0f172a;
        color: #ffffff;
        font-weight: 700;
        padding: 0.75rem 1rem;
        text-align: left;
        border: 1px solid #334155;
    }
    .article-visual-canvas td, .article-preview-content td {
        padding: 0.65rem 1rem;
        border: 1px solid #cbd5e1;
        color: #334155;
        background: #ffffff;
        min-width: 60px;
    }
    .article-visual-canvas tr:nth-child(even) td, .article-preview-content tr:nth-child(even) td {
        background-color: #f8fafc;
    }
    .article-visual-canvas td:focus {
        outline: 2px solid #10b981;
        background-color: #ecfdf5 !important;
    }
    .article-visual-canvas figure, .article-preview-content figure {
        margin: 1.25rem 0;
    }
    .article-visual-canvas figure img, .article-preview-content figure img {
        border-radius: 0.75rem;
        width: 100%;
        max-height: 420px;
        object-fit: cover;
        border: 1px solid #e2e8f0;
    }
    .article-visual-canvas figcaption, .article-preview-content figcaption {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.4rem;
        text-align: center;
        font-style: italic;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">

    <!-- BREADCRUMB & HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-slate-400 mb-1">
                <a href="{{ route('admin.berita') }}" class="hover:text-emerald-600 transition flex items-center gap-1">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Kabar & Berita
                </a>
                <span>/</span>
                <span class="text-emerald-700">Tulis Berita Baru</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                Tulis & Terbitkan Berita Baru
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Gunakan editor visual dokumen ini untuk menyusun artikel resmi kelurahan lengkap dengan <strong>Foto Dokumentasi</strong>, <strong>Paragraf Narasi</strong>, <strong>Daftar List</strong>, dan <strong>Tabel Data</strong> secara langsung (tanpa kode HTML).
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.berita') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 border border-slate-200">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
    </div>

    <!-- FORMULIR INPUT BERITA NON-MODAL -->
    <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" id="form-berita-create" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf

        <!-- KOLOM UTAMA EDITOR (8 Kolom) -->
        <div class="lg:col-span-8 space-y-6">

            <!-- 1. DATA POKOK: JUDUL & TANGGAL -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-heading"></i>
                    </div>
                    <div>
                        <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Judul & Waktu Publikasi</h3>
                        <p class="text-[11px] text-slate-400">Tentukan tajuk utama dan tanggal pelaksanaan atau pengumuman.</p>
                    </div>
                </div>

                <!-- Judul Berita -->
                <div>
                    <label for="judul" class="block font-bold text-slate-700 text-xs mb-1.5">
                        Judul Berita / Pengumuman Resmi <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="judul" id="judul" required
                        value="{{ old('judul') }}"
                        placeholder="Contoh: Penyaluran Bantuan Sosial Pangan & Jadwal Pembagian Beras Per Lingkungan"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 text-xs sm:text-sm font-bold text-slate-900 transition @error('judul') border-rose-400 bg-rose-50/50 @enderror">
                    @error('judul')
                        <p class="text-rose-600 text-[11px] font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Publikasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tanggal_post" class="block font-bold text-slate-700 text-xs mb-1.5">
                            Tanggal Tayang / Kegiatan <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="tanggal_post" id="tanggal_post" required
                            value="{{ old('tanggal_post', date('Y-m-d')) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 text-xs font-semibold text-slate-800 transition @error('tanggal_post') border-rose-400 bg-rose-50/50 @enderror">
                        @error('tanggal_post')
                            <p class="text-rose-600 text-[11px] font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 text-xs mb-1.5">
                            Kategori Artikel
                        </label>
                        <div class="px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-600 flex items-center justify-between">
                            <span><i class="fa-regular fa-newspaper text-emerald-600 mr-1.5"></i> Warta Kelurahan Palanro</span>
                            <span class="text-[10px] bg-emerald-100 text-emerald-800 font-extrabold px-2 py-0.5 rounded">Resmi</span>
                        </div>
                    </div>
                </div>

                <!-- Foto Utama Berita (Featured Banner) -->
                <div>
                    <label class="block font-bold text-slate-700 text-xs mb-1.5">
                        Foto Banner Dokumentasi Kegiatan (Opsional)
                    </label>
                    <div class="border-2 border-dashed border-slate-200 rounded-2xl p-4 sm:p-5 hover:border-emerald-400 transition bg-slate-50/60 text-center">
                        <div class="space-y-2">
                            <div class="w-12 h-12 rounded-2xl bg-white text-emerald-600 flex items-center justify-center text-xl mx-auto border border-slate-200 shadow-2xs">
                                <i class="fa-solid fa-camera"></i>
                            </div>
                            <div class="text-xs text-slate-600">
                                <label for="gambar" class="cursor-pointer font-bold text-emerald-600 hover:text-emerald-700 underline">
                                    Pilih Berkas Foto
                                </label>
                                <span class="text-slate-400"> atau seret ke area ini</span>
                                <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/jpg,image/webp" class="sr-only" onchange="previewUploadImage(this)">
                            </div>
                            <p class="text-[11px] text-slate-400">
                                Format: JPG, JPEG, PNG, WEBP (Maksimal 5MB).
                            </p>
                            <!-- Live Preview Thumbnail -->
                            <div id="image-preview-box" class="hidden pt-3">
                                <div class="relative inline-block">
                                    <img id="image-preview-img" src="" alt="Preview Foto" class="max-h-48 rounded-xl border border-slate-300 shadow-xs object-cover">
                                    <button type="button" onclick="clearUploadImage()" class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-rose-600 text-white flex items-center justify-center text-xs shadow hover:bg-rose-700">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>
                                <p id="image-preview-name" class="text-[11px] font-bold text-emerald-700 mt-1.5"></p>
                            </div>
                        </div>
                    </div>
                    @error('gambar')
                        <p class="text-rose-600 text-[11px] font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- 2. EDITOR VISUAL DOKUMEN WARTA (BEBAS DARI KODE/TAG HTML) -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base font-black border border-emerald-200">
                            <i class="fa-solid fa-file-signature"></i>
                        </div>
                        <div>
                            <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Uraian Isi Konten Berita</h3>
                            <p class="text-[11px] text-slate-500">Ketik dan format tulisan langsung seperti di Word / dokumen (tanpa kode HTML).</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" onclick="loadFullSampleToVisualEditor()" class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 text-indigo-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                            <i class="fa-solid fa-wand-magic-sparkles text-indigo-600"></i> Muat Draf Contoh Lengkap
                        </button>
                    </div>
                </div>

                <!-- TOOLBAR FORMAT DOKUMEN VISUAL -->
                <div class="p-2.5 bg-slate-50 rounded-2xl border border-slate-200 flex flex-wrap items-center gap-1.5 select-none">
                    
                    <!-- Pilihan Gaya Teks -->
                    <div class="relative inline-block mr-1">
                        <select id="formatBlockSelect" onchange="applyTextFormat(this.value)" class="text-xs font-bold py-1.5 pl-2.5 pr-7 bg-white border border-slate-200 rounded-xl text-slate-700 hover:border-slate-300 focus:outline-none focus:ring-1 focus:ring-emerald-500 cursor-pointer shadow-2xs">
                            <option value="p">¶ Teks Normal</option>
                            <option value="h2">H2 Judul Bagian</option>
                            <option value="h3">H3 Sub-Judul</option>
                        </select>
                    </div>

                    <div class="h-5 w-px bg-slate-200 mx-0.5"></div>

                    <!-- Gaya Huruf: Bold, Italic, Underline -->
                    <button type="button" onclick="execCmd('bold')" title="Tebal (Ctrl+B)" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-extrabold text-xs flex items-center justify-center transition shadow-2xs active:bg-emerald-50 active:border-emerald-300">
                        <i class="fa-solid fa-bold"></i>
                    </button>
                    <button type="button" onclick="execCmd('italic')" title="Miring (Ctrl+I)" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-extrabold text-xs flex items-center justify-center transition shadow-2xs active:bg-emerald-50 active:border-emerald-300">
                        <i class="fa-solid fa-italic"></i>
                    </button>
                    <button type="button" onclick="execCmd('underline')" title="Garis Bawah (Ctrl+U)" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-extrabold text-xs flex items-center justify-center transition shadow-2xs active:bg-emerald-50 active:border-emerald-300">
                        <i class="fa-solid fa-underline"></i>
                    </button>

                    <div class="h-5 w-px bg-slate-200 mx-0.5"></div>

                    <!-- Daftar: Poin & Nomor -->
                    <button type="button" onclick="execCmd('insertUnorderedList')" title="Daftar Poin (Bullet List)" class="px-2.5 h-8 rounded-lg bg-white hover:bg-emerald-50 hover:border-emerald-300 border border-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5 transition shadow-2xs">
                        <i class="fa-solid fa-list-ul text-emerald-600"></i>
                        <span>List Poin</span>
                    </button>
                    <button type="button" onclick="execCmd('insertOrderedList')" title="Daftar Angka (Numbered List)" class="px-2.5 h-8 rounded-lg bg-white hover:bg-emerald-50 hover:border-emerald-300 border border-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5 transition shadow-2xs">
                        <i class="fa-solid fa-list-ol text-emerald-600"></i>
                        <span>List Angka</span>
                    </button>

                    <div class="h-5 w-px bg-slate-200 mx-0.5"></div>

                    <!-- Kutipan -->
                    <button type="button" onclick="insertVisualQuote()" title="Sisipkan Kotak Kutipan / Catatan" class="px-2.5 h-8 rounded-lg bg-white hover:bg-sky-50 hover:border-sky-300 border border-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5 transition shadow-2xs">
                        <i class="fa-solid fa-quote-left text-sky-600"></i>
                        <span>Kutipan</span>
                    </button>

                    <div class="h-5 w-px bg-slate-200 mx-0.5"></div>

                    <!-- Alat Tabel Visual -->
                    <div class="flex items-center gap-1">
                        <button type="button" onclick="insertVisualTable()" title="Buat Tabel Data Baru" class="px-2.5 h-8 rounded-lg bg-white hover:bg-emerald-50 hover:border-emerald-300 border border-slate-200 text-emerald-800 text-xs font-bold flex items-center gap-1.5 transition shadow-2xs">
                            <i class="fa-solid fa-table text-emerald-600"></i>
                            <span>+ Tabel Baru</span>
                        </button>
                        <button type="button" onclick="addTableRow()" title="Tambah 1 Baris di Bawah Kursor Tabel" class="px-2 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 text-xs font-bold flex items-center gap-1 transition shadow-2xs">
                            <i class="fa-solid fa-plus text-slate-400 text-[10px]"></i> Baris
                        </button>
                        <button type="button" onclick="addTableColumn()" title="Tambah 1 Kolom di Kanan Kursor Tabel" class="px-2 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 text-xs font-bold flex items-center gap-1 transition shadow-2xs">
                            <i class="fa-solid fa-plus text-slate-400 text-[10px]"></i> Kolom
                        </button>
                        <button type="button" onclick="deleteTableRow()" title="Hapus Baris yang Sedang Dipilih" class="px-2 h-8 rounded-lg bg-white hover:bg-rose-50 hover:border-rose-300 border border-slate-200 text-rose-600 text-xs font-bold flex items-center gap-1 transition shadow-2xs">
                            <i class="fa-solid fa-trash-can text-[10px]"></i> Hapus Baris
                        </button>
                    </div>

                    <div class="h-5 w-px bg-slate-200 mx-0.5"></div>

                    <!-- Sisipkan Foto Tambahan -->
                    <button type="button" onclick="openSisipanUploadModal()" title="Unggah & Sisipkan Foto dalam Tulisan" class="px-2.5 h-8 rounded-lg bg-white hover:bg-amber-50 hover:border-amber-300 border border-slate-200 text-slate-700 text-xs font-bold flex items-center gap-1.5 transition shadow-2xs">
                        <i class="fa-regular fa-image text-amber-600"></i>
                        <span>+ Foto Sisipan</span>
                    </button>

                    <!-- Bersihkan Konten -->
                    <button type="button" onclick="clearVisualEditor()" title="Kosongkan Lembar Tulisan" class="ml-auto px-2.5 h-8 rounded-lg bg-white hover:bg-rose-50 hover:border-rose-300 border border-slate-200 text-slate-500 hover:text-rose-600 text-xs font-bold flex items-center gap-1 transition shadow-2xs">
                        <i class="fa-solid fa-eraser text-[10px]"></i>
                        <span>Bersihkan</span>
                    </button>
                </div>

                <!-- LEMBAR KERJA DOKUMEN VISUAL (WYSIWYG CANVAS) -->
                <div class="relative">
                    <div id="visual-editor"
                        contenteditable="true"
                        data-placeholder="Tuliskan berita resmi di sini. Anda dapat langsung mengetik paragraf, menyusun daftar poin, dan mengisi tabel layaknya di dokumen Microsoft Word..."
                        class="article-visual-canvas min-h-[460px] p-6 sm:p-8 bg-white border-2 border-slate-300 rounded-2xl focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-50 text-slate-800 text-sm leading-relaxed transition shadow-inner">
                    </div>

                    <!-- Input Tersembunyi (Disinkronkan Otomatis untuk Backend) -->
                    <textarea name="isi" id="isi" class="hidden" required>{{ old('isi') }}</textarea>
                </div>

                <!-- FOOTER INFORMASI DOKUMEN -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between text-xs text-slate-500 pt-1 gap-2">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 text-emerald-700 font-bold bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">
                            <i class="fa-solid fa-circle-check text-[10px]"></i> Mode Visual Dokumen Aktif
                        </span>
                        <span class="text-slate-400">|</span>
                        <span class="text-slate-500">Klik tabel langsung untuk mengisi data pada setiap kolom.</span>
                    </div>
                    <div class="flex items-center gap-3 font-semibold text-slate-500">
                        <span id="word-counter"><i class="fa-solid fa-font text-slate-400 mr-1"></i>0 kata</span>
                        <span>·</span>
                        <span id="char-counter">0 karakter</span>
                    </div>
                </div>
                @error('isi')
                    <p class="text-rose-600 text-xs font-bold mt-1">{{ $message }}</p>
                @enderror

            </div>

            <!-- 3. TOMBOL AKSI SIMPAN -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
                <a href="{{ route('admin.berita') }}" class="w-full sm:w-auto px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-extrabold text-center transition">
                    <i class="fa-solid fa-xmark mr-1"></i> Batal & Kembali
                </a>

                <div class="w-full sm:w-auto flex items-center gap-3">
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold transition flex items-center justify-center gap-2 shadow-sm shadow-emerald-600/30">
                        <i class="fa-solid fa-paper-plane"></i> Simpan & Terbitkan Berita
                    </button>
                </div>
            </div>

        </div>

        <!-- KOLOM SAMPING / SIDEBAR (4 Kolom) -->
        <div class="lg:col-span-4 space-y-6">

            <!-- KARTU PENULIS & KREDENSIAL -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-900">Penerbit & Administrator</h4>
                        <p class="text-[10px] text-slate-400">Akun terverifikasi</p>
                    </div>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Nama Penerbit:</span>
                        <span class="font-bold text-slate-800">{{ auth()->user()?->nama ?? 'Aparatur Kelurahan' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Peran Akun:</span>
                        <span class="font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded text-[10px]">Administrator</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Wilayah:</span>
                        <span class="font-bold text-slate-800">Kelurahan Palanro</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5">
                        <span class="text-slate-400">Status Publikasi:</span>
                        <span class="font-bold text-emerald-700">Langsung Tayang</span>
                    </div>
                </div>
            </div>

            <!-- KARTU CHECKLIST PUBLIKASI -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-3">
                <h4 class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                    <i class="fa-solid fa-clipboard-check text-emerald-600"></i> Checklist Sebelum Terbit
                </h4>
                <ul class="text-xs space-y-2 text-slate-600">
                    <li class="flex items-start gap-2">
                        <i class="fa-regular fa-circle-check text-emerald-600 mt-0.5"></i>
                        <span>Judul berita lugas dan mudah dipahami warga.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-regular fa-circle-check text-emerald-600 mt-0.5"></i>
                        <span>Tanggal dan waktu kegiatan sudah benar.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-regular fa-circle-check text-emerald-600 mt-0.5"></i>
                        <span>Tabel jadwal / alokasi terisi lengkap.</span>
                    </li>
                </ul>
            </div>

        </div>

    </form>

</div>

@include('admin.berita._sisipan-modal')
@endsection

@push('scripts')
<script>
    const visualEditor = document.getElementById('visual-editor');
    const isiInput = document.getElementById('isi');

    // Sinkronisasi dari Canvas Visual ke Hidden Input Backend
    function syncVisualToInput() {
        if (!visualEditor || !isiInput) return;
        const html = visualEditor.innerHTML.trim();
        // Cek jika hanya ada tag kosong seperti <p><br></p>
        const cleanText = visualEditor.innerText.trim();
        if (cleanText === '' && !visualEditor.querySelector('table') && !visualEditor.querySelector('img')) {
            isiInput.value = '';
        } else {
            isiInput.value = html;
        }
        updateWordAndCharCounter();
    }

    // Hitung jumlah kata dan karakter
    function updateWordAndCharCounter() {
        const text = visualEditor ? visualEditor.innerText.trim() : '';
        const charCount = text.length;
        const words = text ? text.split(/\s+/).filter(Boolean) : [];
        const wordCount = words.length;

        const charEl = document.getElementById('char-counter');
        const wordEl = document.getElementById('word-counter');
        if (charEl) charEl.textContent = charCount.toLocaleString('id-ID') + ' karakter';
        if (wordEl) wordEl.innerHTML = '<i class="fa-solid fa-font text-slate-400 mr-1"></i>' + wordCount.toLocaleString('id-ID') + ' kata';
    }

    // Jalankan perintah format bawaan browser (Bold, Italic, Underline, Lists)
    function execCmd(command, value = null) {
        visualEditor.focus();
        document.execCommand(command, false, value);
        syncVisualToInput();
    }

    // Format Gaya Teks (Heading vs Paragraf)
    function applyTextFormat(tag) {
        visualEditor.focus();
        if (tag === 'p') {
            document.execCommand('formatBlock', false, '<p>');
        } else if (tag === 'h2') {
            document.execCommand('formatBlock', false, '<h2>');
        } else if (tag === 'h3') {
            document.execCommand('formatBlock', false, '<h3>');
        }
        syncVisualToInput();
    }

    // Sisipkan Konten HTML pada Posisi Kursor
    function insertHtmlAtCursor(html) {
        visualEditor.focus();
        const sel = window.getSelection();
        if (sel.getRangeAt && sel.rangeCount) {
            let range = sel.getRangeAt(0);
            if (!visualEditor.contains(range.commonAncestorContainer)) {
                range = document.createRange();
                range.selectNodeContents(visualEditor);
                range.collapse(false);
                sel.removeAllRanges();
                sel.addRange(range);
            }
            range.deleteContents();
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;
            const frag = document.createDocumentFragment();
            let node, lastNode;
            while ((node = tempDiv.firstChild)) {
                lastNode = frag.appendChild(node);
            }
            range.insertNode(frag);
            if (lastNode) {
                range = range.cloneRange();
                range.setStartAfter(lastNode);
                range.collapse(true);
                sel.removeAllRanges();
                sel.addRange(range);
            }
        } else {
            visualEditor.innerHTML += html;
        }
        syncVisualToInput();
    }

    // Sisipkan Kotak Kutipan / Poin Penting
    function insertVisualQuote() {
        const quoteHtml = `<blockquote>"Tuliskan kutipan resmi atau pernyataan penting dari aparat kelurahan di sini..."</blockquote><p><br></p>`;
        insertHtmlAtCursor(quoteHtml);
    }

    // Sisipkan Tabel Visual Baru (3 Kolom x 3 Baris)
    function insertVisualTable() {
        const tableHtml = `
<table>
    <thead>
        <tr>
            <th style="width: 10%;">No</th>
            <th style="width: 35%;">Lingkungan / Wilayah</th>
            <th style="width: 30%;">Jadwal Pelayanan</th>
            <th style="width: 25%;">Lokasi / Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>Lingkungan Labange</td>
            <td>Senin, 08.30 - 12.00 WITA</td>
            <td>Aula Kantor Kelurahan</td>
        </tr>
        <tr>
            <td>2</td>
            <td>Lingkungan Palanro Utara</td>
            <td>Senin, 13.00 - 15.30 WITA</td>
            <td>Aula Kantor Kelurahan</td>
        </tr>
        <tr>
            <td>3</td>
            <td>Lingkungan Palanro Selatan</td>
            <td>Selasa, 08.30 - 12.00 WITA</td>
            <td>Posko Pelayanan Terpadu</td>
        </tr>
    </tbody>
</table>
<p><br></p>
`;
        insertHtmlAtCursor(tableHtml);
    }

    // Tambah 1 Baris Baru ke Tabel
    function addTableRow() {
        visualEditor.focus();
        const sel = window.getSelection();
        let node = sel.anchorNode;
        let tr = null;
        let table = null;

        while (node && node !== visualEditor) {
            if (node.nodeName === 'TR') tr = node;
            if (node.nodeName === 'TABLE') { table = node; break; }
            node = node.parentNode;
        }

        if (!table) {
            const tables = visualEditor.querySelectorAll('table');
            if (tables.length > 0) table = tables[tables.length - 1];
        }

        if (!table) {
            insertVisualTable();
            return;
        }

        const tbody = table.querySelector('tbody') || table;
        const sampleRow = table.querySelector('tr');
        const numCols = sampleRow ? sampleRow.children.length : 4;

        const newTr = document.createElement('tr');
        const currentCount = tbody.querySelectorAll('tr').length + 1;

        for (let i = 0; i < numCols; i++) {
            const td = document.createElement('td');
            td.innerHTML = (i === 0) ? currentCount : '-';
            newTr.appendChild(td);
        }

        if (tr && tr.parentNode === tbody) {
            tr.after(newTr);
        } else {
            tbody.appendChild(newTr);
        }

        syncVisualToInput();
        if (newTr.children[1]) {
            newTr.children[1].focus();
        }
    }

    // Tambah 1 Kolom Baru ke Tabel
    function addTableColumn() {
        visualEditor.focus();
        const sel = window.getSelection();
        let node = sel.anchorNode;
        let table = null;

        while (node && node !== visualEditor) {
            if (node.nodeName === 'TABLE') { table = node; break; }
            node = node.parentNode;
        }

        if (!table) {
            const tables = visualEditor.querySelectorAll('table');
            if (tables.length > 0) table = tables[tables.length - 1];
        }

        if (!table) return;

        const headerRow = table.querySelector('thead tr');
        if (headerRow) {
            const th = document.createElement('th');
            th.textContent = 'Kolom Baru';
            headerRow.appendChild(th);
        }

        const bodyRows = table.querySelectorAll('tbody tr');
        bodyRows.forEach(r => {
            const td = document.createElement('td');
            td.textContent = '-';
            r.appendChild(td);
        });

        syncVisualToInput();
    }

    // Hapus Baris Tabel yang Aktif
    function deleteTableRow() {
        visualEditor.focus();
        const sel = window.getSelection();
        let node = sel.anchorNode;
        let tr = null;

        while (node && node !== visualEditor) {
            if (node.nodeName === 'TR') { tr = node; break; }
            node = node.parentNode;
        }

        if (tr && tr.parentNode.nodeName !== 'THEAD') {
            const tbody = tr.parentNode;
            tr.remove();
            // Re-numbering kolom pertama
            if (tbody) {
                tbody.querySelectorAll('tr').forEach((row, idx) => {
                    const firstTd = row.children[0];
                    if (firstTd && !isNaN(parseInt(firstTd.textContent))) {
                        firstTd.textContent = idx + 1;
                    }
                });
            }
            syncVisualToInput();
        }
    }

    // Kosongkan Editor Visual
    function clearVisualEditor() {
        showReusableConfirm({
            title: 'Kosongkan Lembar Tulisan',
            message: 'Apakah Anda yakin ingin mengosongkan seluruh lembar tulisan berita?',
            confirmText: 'Ya, Kosongkan',
            type: 'warning',
            onConfirm: function() {
                visualEditor.innerHTML = '';
                syncVisualToInput();
            },
        });
    }

    // Muat Contoh Warta Lengkap (Format Visual: Paragraf, List, Tabel)
    function loadFullSampleToVisualEditor() {
        const titleInput = document.getElementById('judul');
        if (!titleInput.value) {
            titleInput.value = "Penyaluran Bantuan Pangan & Jadwal Pelayanan Administrasi Terpadu Kelurahan Palanro";
        }

        const fullVisualSample = `<p>Pemerintah Kelurahan Palanro, Kecamatan Mallusetasi resmi menggelar agenda <strong>Penyaluran Bantuan Cadangan Pangan Pemerintah</strong> sekaligus membuka posko pelayanan administrasi persuratan mandiri bagi seluruh masyarakat penerima manfaat.</p>

<p>Kegiatan ini diselenggarakan dalam rangka mempercepat pendistribusian logistik dan memastikan setiap keluarga penerima terlayani secara transparan, tepat sasaran, dan bebas pungutan biaya.</p>

<blockquote>
    "Seluruh rangkaian penyaluran bantuan dan pengurusan persuratan di Kelurahan Palanro dipastikan bebas pungli (Rp 0,- / Gratis) dan diverifikasi langsung oleh jajaran perangkat kelurahan bersama pendamping sosial."
</blockquote>

<h2>Ketentuan & Syarat Pengambilan Bantuan:</h2>
<p>Bagi warga yang terdaftar sebagai penerima manfaat, diharapkan memperhatikan beberapa persyaratan wajib berikut sebelum menuju lokasi pelayanan:</p>

<ul>
    <li>Membawa Kartu Tanda Penduduk Elektronik (KTP-el) asli pemohon.</li>
    <li>Membawa Kartu Keluarga (KK) yang mencantumkan nama yang bersangkutan.</li>
    <li>Apabila berhalangan hadir karena faktor kesehatan/usia lanjut, dapat diwakilkan oleh anggota keluarga dalam 1 (satu) Kartu Keluarga dengan membawa surat kuasa.</li>
    <li>Mematuhi antrean tertib demi kenyamanan bersama di aula kantor kelurahan.</li>
</ul>

<h2>Jadwal & Rincian Distribusi Per Lingkungan:</h2>
<p>Untuk menghindari penumpukan antrean, jadwal pengambilan dibagi berdasarkan masing-masing lingkungan di wilayah Kelurahan Palanro sebagai berikut:</p>

<table>
    <thead>
        <tr>
            <th style="width: 8%;">No</th>
            <th style="width: 32%;">Lingkungan / Wilayah</th>
            <th style="width: 25%;">Hari & Tanggal</th>
            <th style="width: 20%;">Waktu (WITA)</th>
            <th style="width: 15%;">Kuota (KPM)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td><strong>Lingkungan Labange</strong></td>
            <td>Senin, 09 November 2026</td>
            <td>08.30 - 11.30</td>
            <td><strong>65 KPM</strong></td>
        </tr>
        <tr>
            <td>2</td>
            <td><strong>Lingkungan Palanro Utara</strong></td>
            <td>Senin, 09 November 2026</td>
            <td>13.00 - 15.30</td>
            <td><strong>58 KPM</strong></td>
        </tr>
        <tr>
            <td>3</td>
            <td><strong>Lingkungan Palanro Selatan</strong></td>
            <td>Selasa, 10 November 2026</td>
            <td>08.30 - 11.30</td>
            <td><strong>72 KPM</strong></td>
        </tr>
        <tr>
            <td>4</td>
            <td><strong>Lingkungan Mallawa</strong></td>
            <td>Selasa, 10 November 2026</td>
            <td>13.00 - 15.30</td>
            <td><strong>55 KPM</strong></td>
        </tr>
    </tbody>
</table>

<h2>Tahapan Alur Pengambilan di Lokasi:</h2>
<ol>
    <li>Pemohon datang ke Meja 1 (Registrasi) untuk verifikasi data NIK dan berkas KK.</li>
    <li>Petugas mencocokkan data penerima dengan daftar nominatif resmi kementerian.</li>
    <li>Pemohon menuju Meja 2 untuk penandatanganan berita acara serah terima bantuan.</li>
    <li>Pemohon menerima paket bantuan pangan dan dipersilakan kembali dengan tertib.</li>
</ol>

<p>Masyarakat yang memiliki pertanyaan atau permohonan informasi dapat memanfaatkan layanan persuratan digital di portal kelurahan atau menghubungi petugas di Kantor Kelurahan Palanro pada jam kerja.</p>`;

        visualEditor.innerHTML = fullVisualSample;
        syncVisualToInput();
    }

    // Live preview gambar unggahan
    function previewUploadImage(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();

            reader.onload = function(e) {
                document.getElementById('image-preview-img').src = e.target.result;
                document.getElementById('image-preview-name').textContent = "File terpilih: " + file.name + " (" + Math.round(file.size / 1024) + " KB)";
                document.getElementById('image-preview-box').classList.remove('hidden');
            }

            reader.readAsDataURL(file);
        }
    }

    function clearUploadImage() {
        const input = document.getElementById('gambar');
        input.value = '';
        document.getElementById('image-preview-box').classList.add('hidden');
        document.getElementById('image-preview-img').src = '';
    }

    // Inisialisasi awal saat halaman dibuka
    document.addEventListener('DOMContentLoaded', function() {
        if (isiInput.value && isiInput.value.trim() !== '') {
            visualEditor.innerHTML = isiInput.value;
        }
        updateWordAndCharCounter();

        // Event listener sinkronisasi
        visualEditor.addEventListener('input', syncVisualToInput);
        visualEditor.addEventListener('keyup', syncVisualToInput);
        visualEditor.addEventListener('blur', syncVisualToInput);
        visualEditor.addEventListener('paste', function() {
            setTimeout(syncVisualToInput, 50);
        });

        // Sinkronisasi saat form disubmit
        const form = document.getElementById('form-berita-create');
        if (form) {
            form.addEventListener('submit', function() {
                syncVisualToInput();
            });
        }
    });
</script>
@endpush
