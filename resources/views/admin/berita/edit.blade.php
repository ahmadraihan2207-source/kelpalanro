@extends('layouts.admin')

@section('title', 'Edit Berita: ' . $berita->judul)
@section('page_title', 'Edit Berita')
@section('header_title', 'Perbarui Konten Warta Kelurahan')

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
        outline: 2px solid #0284c7;
        background-color: #f0f9ff !important;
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
                <a href="{{ route('admin.berita.show', $berita->id_berita) }}" class="hover:text-emerald-600 transition">
                    {{ $berita->id_berita }}
                </a>
                <span>/</span>
                <span class="text-sky-700">Edit Berita</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                Edit & Perbarui Berita
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                ID Berita: <span class="font-mono font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded">{{ $berita->id_berita }}</span> — Anda dapat mengubah foto, menambah rincian paragraf, memperbarui list, atau memodifikasi tabel data secara langsung.
            </p>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.berita.show', $berita->id_berita) }}" class="px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 border border-slate-200">
                <i class="fa-solid fa-eye"></i> Pratinjau Saat Ini
            </a>
            <a href="{{ route('admin.berita') }}" class="px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 border border-slate-200">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
    </div>

    <!-- FORMULIR EDIT BERITA NON-MODAL -->
    <form action="{{ route('admin.berita.update', $berita->id_berita) }}" method="POST" enctype="multipart/form-data" id="form-berita-edit" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf

        <!-- KOLOM UTAMA EDITOR (8 Kolom) -->
        <div class="lg:col-span-8 space-y-6">

            <!-- 1. DATA POKOK: JUDUL & TANGGAL -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Judul & Waktu Publikasi</h3>
                        <p class="text-[11px] text-slate-400">Pastikan judul tetap representatif terhadap isi artikel warta.</p>
                    </div>
                </div>

                <!-- Judul Berita -->
                <div>
                    <label for="judul" class="block font-bold text-slate-700 text-xs mb-1.5">
                        Judul Berita / Pengumuman Resmi <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="judul" id="judul" required
                        value="{{ old('judul', $berita->judul) }}"
                        placeholder="Masukkan judul berita resmi..."
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 text-xs sm:text-sm font-bold text-slate-900 transition @error('judul') border-rose-400 bg-rose-50/50 @enderror">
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
                            value="{{ old('tanggal_post', \Carbon\Carbon::parse($berita->tanggal_post)->format('Y-m-d')) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 text-xs font-semibold text-slate-800 transition @error('tanggal_post') border-rose-400 bg-rose-50/50 @enderror">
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

                <!-- Foto Utama Berita (Featured Banner) & Penggantian -->
                <div>
                    <label class="block font-bold text-slate-700 text-xs mb-1.5">
                        Foto Banner Dokumentasi Kegiatan
                    </label>

                    @if($berita->gambar)
                        <div class="mb-3 p-3 bg-slate-50 rounded-2xl border border-slate-200 flex items-center gap-4">
                            <img src="{{ str_starts_with($berita->gambar, 'http') ? $berita->gambar : asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-24 h-16 object-cover rounded-xl border border-slate-300">
                            <div class="text-xs">
                                <span class="font-bold text-slate-800 block">Foto Saat Ini Aktif</span>
                                <span class="text-[11px] text-slate-500 block">Biarkan form unggahan di bawah kosong jika tidak ingin mengganti foto banner ini.</span>
                            </div>
                        </div>
                    @endif

                    <div class="border-2 border-dashed border-slate-200 rounded-2xl p-4 sm:p-5 hover:border-sky-400 transition bg-slate-50/60 text-center">
                        <div class="space-y-2">
                            <div class="w-12 h-12 rounded-2xl bg-white text-sky-600 flex items-center justify-center text-xl mx-auto border border-slate-200 shadow-2xs">
                                <i class="fa-solid fa-camera-rotate"></i>
                            </div>
                            <div class="text-xs text-slate-600">
                                <label for="gambar" class="cursor-pointer font-bold text-sky-600 hover:text-sky-700 underline">
                                    {{ $berita->gambar ? 'Ganti Foto Banner' : 'Pilih Berkas Foto' }}
                                </label>
                                <span class="text-slate-400"> (Opsional)</span>
                                <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/jpg,image/webp" class="sr-only" onchange="previewUploadImage(this)">
                            </div>
                            <p class="text-[11px] text-slate-400">
                                Format: JPG, JPEG, PNG, WEBP (Maksimal 5MB).
                            </p>
                            <!-- Live Preview Thumbnail Baru -->
                            <div id="image-preview-box" class="hidden pt-3">
                                <div class="relative inline-block">
                                    <img id="image-preview-img" src="" alt="Preview Foto Baru" class="max-h-48 rounded-xl border border-slate-300 shadow-xs object-cover">
                                    <button type="button" onclick="clearUploadImage()" class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-rose-600 text-white flex items-center justify-center text-xs shadow hover:bg-rose-700">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>
                                <p id="image-preview-name" class="text-[11px] font-bold text-sky-700 mt-1.5"></p>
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
                        <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-base font-black border border-sky-200">
                            <i class="fa-solid fa-file-pen"></i>
                        </div>
                        <div>
                            <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Uraian Isi Konten Berita</h3>
                            <p class="text-[11px] text-slate-500">Edit dan format teks artikel secara visual seperti di Microsoft Word (tanpa kode HTML).</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" onclick="loadFullSampleToVisualEditor()" class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 text-indigo-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                            <i class="fa-solid fa-wand-magic-sparkles text-indigo-600"></i> Sisipkan Contoh Format
                        </button>
                    </div>
                </div>

                <!-- TOOLBAR FORMAT DOKUMEN VISUAL -->
                <div class="p-2.5 bg-slate-50 rounded-2xl border border-slate-200 flex flex-wrap items-center gap-1.5 select-none">
                    
                    <!-- Pilihan Gaya Teks -->
                    <div class="relative inline-block mr-1">
                        <select id="formatBlockSelect" onchange="applyTextFormat(this.value)" class="text-xs font-bold py-1.5 pl-2.5 pr-7 bg-white border border-slate-200 rounded-xl text-slate-700 hover:border-slate-300 focus:outline-none focus:ring-1 focus:ring-sky-500 cursor-pointer shadow-2xs">
                            <option value="p">¶ Teks Normal</option>
                            <option value="h2">H2 Judul Bagian</option>
                            <option value="h3">H3 Sub-Judul</option>
                        </select>
                    </div>

                    <div class="h-5 w-px bg-slate-200 mx-0.5"></div>

                    <!-- Gaya Huruf: Bold, Italic, Underline -->
                    <button type="button" onclick="execCmd('bold')" title="Tebal (Ctrl+B)" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-extrabold text-xs flex items-center justify-center transition shadow-2xs active:bg-sky-50 active:border-sky-300">
                        <i class="fa-solid fa-bold"></i>
                    </button>
                    <button type="button" onclick="execCmd('italic')" title="Miring (Ctrl+I)" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-extrabold text-xs flex items-center justify-center transition shadow-2xs active:bg-sky-50 active:border-sky-300">
                        <i class="fa-solid fa-italic"></i>
                    </button>
                    <button type="button" onclick="execCmd('underline')" title="Garis Bawah (Ctrl+U)" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-extrabold text-xs flex items-center justify-center transition shadow-2xs active:bg-sky-50 active:border-sky-300">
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
                        <button type="button" onclick="insertVisualTable()" title="Buat Tabel Data Baru" class="px-2.5 h-8 rounded-lg bg-white hover:bg-sky-50 hover:border-sky-300 border border-slate-200 text-sky-800 text-xs font-bold flex items-center gap-1.5 transition shadow-2xs">
                            <i class="fa-solid fa-table text-sky-600"></i>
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
                        data-placeholder="Tuliskan isi berita di sini secara visual..."
                        class="article-visual-canvas min-h-[460px] p-6 sm:p-8 bg-white border-2 border-slate-300 rounded-2xl focus:outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-50 text-slate-800 text-sm leading-relaxed transition shadow-inner">
                    </div>

                    <!-- Input Tersembunyi (Disinkronkan Otomatis untuk Backend) -->
                    <textarea name="isi" id="isi" class="hidden" required>{{ old('isi', $berita->isi) }}</textarea>
                </div>

                <!-- FOOTER INFORMASI DOKUMEN -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between text-xs text-slate-500 pt-1 gap-2">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 text-sky-700 font-bold bg-sky-50 px-2.5 py-1 rounded-lg border border-sky-200">
                            <i class="fa-solid fa-circle-check text-[10px]"></i> Mode Visual Dokumen Aktif
                        </span>
                        <span class="text-slate-400">|</span>
                        <span class="text-slate-500">Klik tabel langsung untuk mengubah isi teks atau angka pada setiap kolom.</span>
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
                <a href="{{ route('admin.berita.show', $berita->id_berita) }}" class="w-full sm:w-auto px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-extrabold text-center transition">
                    <i class="fa-solid fa-xmark mr-1"></i> Batal & Kembali
                </a>

                <div class="w-full sm:w-auto flex items-center gap-3">
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-extrabold transition flex items-center justify-center gap-2 shadow-sm shadow-sky-600/30">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Berita
                    </button>
                </div>
            </div>

        </div>

        <!-- KOLOM SAMPING / SIDEBAR (4 Kolom) -->
        <div class="lg:col-span-4 space-y-6">

            <!-- KARTU INFORMASI ARTIKEL SAAT INI -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-900">Metadata Publikasi</h4>
                        <p class="text-[10px] text-slate-400">Informasi riwayat artikel</p>
                    </div>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Kode Unik:</span>
                        <span class="font-mono font-bold text-slate-800 bg-slate-100 px-1.5 py-0.5 rounded">{{ $berita->id_berita }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Penulis:</span>
                        <span class="font-bold text-slate-800">{{ $berita->user?->nama ?? 'Aparatur Kelurahan' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Dibuat Pertama:</span>
                        <span class="font-semibold text-slate-700">{{ $berita->created_at ? $berita->created_at->translatedFormat('d M Y, H:i') : '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-400">Terakhir Update:</span>
                        <span class="font-semibold text-slate-700">{{ $berita->updated_at ? $berita->updated_at->translatedFormat('d M Y, H:i') : '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5">
                        <span class="text-slate-400">Portal Warga:</span>
                        <a href="{{ route('berita.detail_public', $berita->id_berita) }}" target="_blank" class="text-sky-600 font-bold hover:underline flex items-center gap-1">
                            Buka di Web <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- KARTU PANDUAN STRUKTUR BERITA RESMI (DESAIN CRISP, TERANG, NON-BLUR) -->
            <div class="bg-white rounded-3xl p-6 border-2 border-sky-500/20 shadow-xs space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-base font-black border border-sky-200">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-black text-slate-900 uppercase tracking-wider">Unsur Konten Lengkap</h4>
                        <p class="text-[11px] font-semibold text-sky-700">Panduan Penyusunan Warta</p>
                    </div>
                </div>

                <div class="space-y-2.5">
                    <div class="flex items-start gap-3 p-3 rounded-2xl bg-emerald-50/70 border border-emerald-200/80">
                        <div class="w-8 h-8 rounded-xl bg-white text-emerald-600 flex items-center justify-center text-sm font-bold shadow-2xs shrink-0 border border-emerald-100">
                            <i class="fa-solid fa-camera"></i>
                        </div>
                        <div>
                            <strong class="text-slate-900 block text-xs font-extrabold">Foto Banner & Sisipan</strong>
                            <span class="text-[11px] text-slate-600 leading-relaxed block mt-0.5">Dokumentasi nyata kegiatan kemasyarakatan.</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3 rounded-2xl bg-sky-50/70 border border-sky-200/80">
                        <div class="w-8 h-8 rounded-xl bg-white text-sky-600 flex items-center justify-center text-sm font-bold shadow-2xs shrink-0 border border-sky-100">
                            <i class="fa-solid fa-paragraph"></i>
                        </div>
                        <div>
                            <strong class="text-slate-900 block text-xs font-extrabold">Paragraf Terstruktur</strong>
                            <span class="text-[11px] text-slate-600 leading-relaxed block mt-0.5">Kombinasi narasi pembuka, isi, dan kesimpulan kegiatan.</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3 rounded-2xl bg-amber-50/70 border border-amber-200/80">
                        <div class="w-8 h-8 rounded-xl bg-white text-amber-600 flex items-center justify-center text-sm font-bold shadow-2xs shrink-0 border border-amber-100">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                        <div>
                            <strong class="text-slate-900 block text-xs font-extrabold">Daftar List Poin & Angka</strong>
                            <span class="text-[11px] text-slate-600 leading-relaxed block mt-0.5">Tampilkan syarat dan tahapan secara berurutan.</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3 rounded-2xl bg-indigo-50/70 border border-indigo-200/80">
                        <div class="w-8 h-8 rounded-xl bg-white text-indigo-600 flex items-center justify-center text-sm font-bold shadow-2xs shrink-0 border border-indigo-100">
                            <i class="fa-solid fa-table"></i>
                        </div>
                        <div>
                            <strong class="text-slate-900 block text-xs font-extrabold">Tabel Data & Agenda</strong>
                            <span class="text-[11px] text-slate-600 leading-relaxed block mt-0.5">Susun jadwal dan pembagian lingkungan.</span>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="button" onclick="loadFullSampleToVisualEditor()" class="w-full py-3 rounded-xl bg-sky-600 hover:bg-sky-700 active:bg-sky-800 text-white font-extrabold text-xs transition text-center shadow-sm flex items-center justify-center gap-2">
                        <i class="fa-solid fa-wand-magic-sparkles"></i> Sisipkan Contoh Format Lengkap
                    </button>
                </div>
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

    // Sisipkan Tabel Visual Baru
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

    // Muat Format Contoh Lengkap ke Lembar Dokumen
    function loadFullSampleToVisualEditor() {
        const sampleHtml = `<p>Berikut adalah pembaruan informasi terkini seputar kegiatan dan pelayanan administrasi masyarakat di wilayah Kelurahan Palanro.</p>

<blockquote>
    "Seluruh aparatur sipil kelurahan senantiasa berkomitmen menghadirkan tata kelola pemerintahan yang responsif, transparan, dan berkeadilan."
</blockquote>

<h2>Jadwal & Agenda Pelaksanaan Terbaru:</h2>
<table>
    <thead>
        <tr>
            <th style="width: 10%;">No</th>
            <th style="width: 35%;">Lingkungan Warga</th>
            <th style="width: 30%;">Waktu Pelayanan</th>
            <th style="width: 25%;">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td><strong>Lingkungan Labange</strong></td>
            <td>08.30 - 12.00 WITA</td>
            <td>Aula Kantor Kelurahan</td>
        </tr>
        <tr>
            <td>2</td>
            <td><strong>Lingkungan Palanro Utara</strong></td>
            <td>13.00 - 15.30 WITA</td>
            <td>Aula Kantor Kelurahan</td>
        </tr>
    </tbody>
</table>

<h2>Petunjuk Bagi Pemohon / Peserta:</h2>
<ul>
    <li>Membawa dokumen persyaratan identitas resmi (KTP dan KK).</li>
    <li>Mematuhi protokol pelayanan dan nomor antrean yang disediakan petugas.</li>
</ul>
<p><br></p>`;

        insertHtmlAtCursor(sampleHtml);
    }

    // Live preview gambar unggahan
    function previewUploadImage(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();

            reader.onload = function(e) {
                document.getElementById('image-preview-img').src = e.target.result;
                document.getElementById('image-preview-name').textContent = "File baru: " + file.name + " (" + Math.round(file.size / 1024) + " KB)";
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
        const form = document.getElementById('form-berita-edit');
        if (form) {
            form.addEventListener('submit', function() {
                syncVisualToInput();
            });
        }
    });
</script>
@endpush
