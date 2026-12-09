@extends('layouts.admin')

@section('title', 'Detail Pengaduan Warga - #' . $pengaduan->id_pengaduan)
@section('page_title', 'Detail Pengaduan Warga')
@section('header_title', 'Rincian Laporan & Disposisi Tindak Lanjut Aspirasi')

@section('content')
<div class="space-y-6">

    <!-- TOP HEADER: NAVIGASI KEMBALI, ID TIKET, BADGE STATUS & AKSI CEPAT -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <a href="{{ route('admin.pengaduan') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-rose-600 transition">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Pengaduan
                </a>
                <span class="text-slate-300">•</span>
                <span class="font-mono text-xs font-bold text-rose-700">#{{ $pengaduan->id_pengaduan }}</span>
            </div>
            
            <div class="flex items-center gap-3 flex-wrap">
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-tight">
                    {{ $pengaduan->judul }}
                </h2>

                @if($pengaduan->kategori)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200">
                        <i class="fa-solid fa-tag text-sky-600"></i>
                        {{ $pengaduan->kategori }}
                    </span>
                @endif
                
                @if($pengaduan->status == 'menunggu')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        <i class="fa-regular fa-clock text-amber-600"></i>
                        Menunggu Verifikasi
                    </span>
                @elseif($pengaduan->status == 'proses')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200">
                        <i class="fa-solid fa-arrows-rotate text-sky-600"></i>
                        Sedang Ditindaklanjuti
                    </span>
                @elseif($pengaduan->status == 'selesai')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <i class="fa-solid fa-check"></i>
                        Selesai Ditangani
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                        <i class="fa-solid fa-xmark"></i>
                        Ditolak / Non-Kewenangan
                    </span>
                @endif
            </div>

            <p class="text-xs text-slate-500 mt-1.5 flex items-center gap-2 flex-wrap">
                <span>
                    <i class="fa-regular fa-calendar text-slate-400 mr-1"></i>
                    Diajukan pada {{ \Carbon\Carbon::parse($pengaduan->tanggal_pengaduan)->translatedFormat('l, d F Y') }}
                </span>
                <span class="text-slate-300">•</span>
                <span>
                    <i class="fa-regular fa-clock text-slate-400 mr-1"></i>
                    {{ $pengaduan->created_at ? $pengaduan->created_at->format('H:i') . ' WITA' : '-' }}
                </span>
                <span class="text-slate-300">•</span>
                <span>Kanal Pelayanan Aspirasi Warga Kelurahan Palanro</span>
            </p>
        </div>

        <!-- Tombol Aksi Cepat Hubungi & Cetak Disposisi -->
        <div class="flex items-center gap-2.5 flex-wrap print:hidden">
            <button type="button" onclick="window.print()" class="px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition flex items-center gap-2 shadow-2xs">
                <i class="fa-solid fa-print"></i> Cetak Lembar Disposisi
            </button>
            
            @if($warga && $warga->no_hp)
                @php
                    $cleanPhone = preg_replace('/[^0-9]/', '', $warga->no_hp);
                    if (str_starts_with($cleanPhone, '0')) {
                        $cleanPhone = '62' . substr($cleanPhone, 1);
                    }
                    $waText = urlencode("Halo Bapak/Ibu {$warga->nama}, kami dari Kantor Kelurahan Palanro terkait laporan aduan Anda (#{$pengaduan->id_pengaduan}): '{$pengaduan->judul}'.");
                @endphp
                <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waText }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition flex items-center gap-2 shadow-xs">
                    <i class="fa-brands fa-whatsapp text-sm"></i> WhatsApp Pelapor
                </a>
            @endif
        </div>
    </div>

    <!-- GRID LAYOUT 2 KOLOM -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ========================================== -->
        <!-- KOLOM KIRI (2/3): DETAIL DATA PENGADUAN   -->
        <!-- ========================================== -->
        <div class="lg:col-span-2 space-y-6">

            <!-- 1. RINCIAN LENGKAP LAPORAN / KRONOLOGI PENGADUAN -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center text-xs font-extrabold">
                            <i class="fa-solid fa-bullhorn"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Rincian Laporan Pengaduan Warga</h3>
                            <p class="text-[11px] text-slate-400">Deskripsi kronologi dan lokasi kejadian yang disampaikan pelapor</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-mono px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 font-bold">
                        Tiket: {{ $pengaduan->id_pengaduan }}
                    </span>
                </div>

                <!-- Judul Aduan -->
                <div>
                    <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider mb-1">
                        Pokok Permasalahan / Subjek:
                    </span>
                    <h4 class="text-base font-extrabold text-slate-900 leading-snug">
                        {{ $pengaduan->judul }}
                    </h4>
                </div>

                <!-- Isi Narasi Aduan -->
                <div>
                    <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider mb-1.5">
                        Uraian Lengkap Kronologi & Lokasi Kejadian:
                    </span>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-slate-800 text-xs leading-relaxed whitespace-pre-line font-medium">
                        {{ $pengaduan->isi_pengaduan }}
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Tanggal Kejadian / Lapor</span>
                        <span class="font-bold text-slate-800 mt-0.5 block">
                            {{ \Carbon\Carbon::parse($pengaduan->tanggal_pengaduan)->translatedFormat('d F Y') }}
                        </span>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Wilayah Kelurahan</span>
                        <span class="font-bold text-slate-800 mt-0.5 block">Kelurahan Palanro</span>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Kecamatan & Kab</span>
                        <span class="font-bold text-slate-800 mt-0.5 block">Mallusetasi, Barru</span>
                    </div>
                </div>
            </div>

            <!-- 2. BUKTI FOTO DOKUMENTASI LAPANGAN -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-extrabold">
                            <i class="fa-solid fa-camera"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Bukti Foto / Lampiran Dokumentasi</h3>
                            <p class="text-[11px] text-slate-400">Lampiran foto kondisi lapangan yang diunggah oleh pelapor</p>
                        </div>
                    </div>
                </div>

                @if(count($pengaduan->all_fotos) > 0)
                    <div class="space-y-3">
                        <div class="relative group rounded-2xl overflow-hidden border border-slate-200 bg-slate-900/5 max-h-96 flex items-center justify-center">
                            <img src="{{ asset('storage/' . $pengaduan->all_fotos[0]) }}" 
                                 alt="Dokumentasi Pengaduan" 
                                 id="foto-aduan-preview"
                                 class="max-h-96 w-auto object-contain rounded-2xl group-hover:scale-[1.01] transition duration-200 cursor-pointer"
                                 onclick="bukaModalFoto(this.src)">
                            
                            <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2 pointer-events-none">
                                <span class="px-3 py-1.5 rounded-lg bg-white/90 text-slate-900 font-bold text-xs flex items-center gap-1.5 shadow-lg">
                                    <i class="fa-solid fa-magnifying-glass-plus"></i> Klik untuk Perbesar
                                </span>
                            </div>
                        </div>

                        @if(count($pengaduan->all_fotos) > 1)
                            <div class="grid grid-cols-3 sm:grid-cols-5 gap-2.5">
                                @foreach($pengaduan->all_fotos as $idx => $fotoItem)
                                    <button type="button" onclick="document.getElementById('foto-aduan-preview').src='{{ asset('storage/' . $fotoItem) }}'"
                                            class="rounded-xl overflow-hidden border-2 border-slate-200 hover:border-sky-500 aspect-square bg-slate-100 transition cursor-pointer">
                                        <img src="{{ asset('storage/' . $fotoItem) }}" alt="Foto {{ $idx + 1 }}" class="w-full h-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 pt-1">
                            <span class="flex items-center gap-1.5 font-mono text-[11px]">
                                <i class="fa-regular fa-image text-slate-400"></i>
                                {{ count($pengaduan->all_fotos) }} foto terlampir
                            </span>
                            <div class="flex items-center gap-2">
                                <a href="{{ asset('storage/' . $pengaduan->all_fotos[0]) }}" target="_blank" class="text-sky-600 hover:text-sky-800 font-bold inline-flex items-center gap-1 text-[11px]">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Ukuran Penuh
                                </a>
                                <span class="text-slate-300">•</span>
                                <a href="{{ asset('storage/' . $pengaduan->all_fotos[0]) }}" download class="text-slate-600 hover:text-slate-900 font-bold inline-flex items-center gap-1 text-[11px]">
                                    <i class="fa-solid fa-download"></i> Unduh Foto
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-8 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center space-y-2">
                        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-xl">
                            <i class="fa-regular fa-image"></i>
                        </div>
                        <h4 class="font-bold text-xs text-slate-700">Tidak Ada Foto Terlampir</h4>
                        <p class="text-[11px] text-slate-400 max-w-sm mx-auto">
                            Pelapor tidak menyertakan foto dokumentasi saat menyampaikan pengaduan ini. Verifikasi dapat dilakukan melalui survei lapangan langsung atau konfirmasi via nomor telepon pelapor.
                        </p>
                    </div>
                @endif
            </div>

            <!-- 3. DATA IDENTITAS PELAPOR (WARGA) -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-extrabold">
                            <i class="fa-solid fa-id-card"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Data Identitas Warga Pelapor</h3>
                            <p class="text-[11px] text-slate-400">Informasi profil kependudukan dan narahubung warga</p>
                        </div>
                    </div>
                    @if($warga)
                        <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold border border-emerald-200">
                            Warga Terdaftar
                        </span>
                    @else
                        <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 font-bold">
                            Tamu / Umum
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Nama Lengkap Pelapor</span>
                        <span class="font-extrabold text-slate-900 text-sm block mt-0.5">
                            {{ $warga?->nama ?? 'Warga Kelurahan' }}
                        </span>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Nomor Induk Kependudukan (NIK)</span>
                        <span class="font-mono font-bold text-slate-800 text-sm block mt-0.5">
                            {{ $warga?->nik ?? '-' }}
                        </span>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Nomor Kontak / WhatsApp</span>
                        @if($warga && $warga->no_hp)
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="font-bold text-slate-900">{{ $warga->no_hp }}</span>
                                <a href="https://wa.me/{{ $cleanPhone ?? '' }}" target="_blank" class="text-[10px] px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold hover:bg-emerald-100 transition inline-flex items-center gap-1">
                                    <i class="fa-brands fa-whatsapp"></i> Chat
                                </a>
                            </div>
                        @else
                            <span class="text-slate-500 italic mt-0.5 block">Tidak tercantum</span>
                        @endif
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Jenis Kelamin & Agama</span>
                        <span class="font-medium text-slate-800 mt-0.5 block">
                            {{ $warga?->jenis_kelamin ?? 'Laki-laki' }} • {{ $warga?->agama ?? 'Islam' }}
                        </span>
                    </div>

                    <div class="sm:col-span-2">
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Alamat Lengkap Domisili</span>
                        <span class="font-medium text-slate-800 mt-0.5 block leading-relaxed">
                            {{ $warga?->alamat ?? 'Kelurahan Palanro, Kec. Mallusetasi, Kab. Barru' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- 4. RIWAYAT TANGGAPAN RESMI KELURAHAN -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-extrabold">
                            <i class="fa-solid fa-reply-all"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Tanggapan Resmi Kelurahan Palanro</h3>
                            <p class="text-[11px] text-slate-400">Pernyataan tindak lanjut yang dapat dilihat oleh warga pada portal aduan publik</p>
                        </div>
                    </div>
                </div>

                @if($pengaduan->tanggapan)
                    <div class="p-5 rounded-2xl bg-sky-50/70 border border-sky-200 space-y-2.5">
                        <div class="flex items-center justify-between text-xs text-sky-900">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-md bg-sky-600 text-white flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-building-columns"></i>
                                </span>
                                <span class="font-extrabold text-sky-950">Pemerintah Kelurahan Palanro</span>
                            </div>
                            <span class="text-[11px] text-sky-700 font-medium">
                                Status: <strong class="uppercase font-bold">{{ $pengaduan->status }}</strong>
                            </span>
                        </div>
                        <p class="text-xs text-slate-800 leading-relaxed font-medium pl-8 italic border-l-2 border-sky-400">
                            "{{ $pengaduan->tanggapan }}"
                        </p>
                        <div class="text-[11px] text-slate-400 pl-8 pt-1 flex items-center justify-between">
                            <span>Kecamatan Mallusetasi, Kabupaten Barru</span>
                            <span>Diperbarui pada: {{ $pengaduan->updated_at ? $pengaduan->updated_at->translatedFormat('d F Y, H:i') : '-' }} WITA</span>
                        </div>
                    </div>
                @else
                    <div class="p-6 rounded-2xl bg-amber-50/60 border border-amber-200 text-center space-y-1.5">
                        <i class="fa-solid fa-hourglass-half text-amber-500 text-xl block mb-1"></i>
                        <h4 class="font-bold text-xs text-amber-900">Belum Ada Tanggapan Resmi</h4>
                        <p class="text-[11px] text-amber-700 max-w-md mx-auto">
                            Pengaduan ini belum ditanggapi oleh pihak Kelurahan. Silakan gunakan panel formulir di samping kanan untuk menetapkan status dan menuliskan tanggapan resmi bagi pelapor.
                        </p>
                    </div>
                @endif
            </div>

        </div>

        <!-- ========================================== -->
        <!-- KOLOM KANAN (1/3): PANEL VERIFIKASI AKSI  -->
        <!-- ========================================== -->
        <div class="space-y-6">

            <!-- 1. FORM UPDATE STATUS & CATATAN TANGGAPAN -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                <div class="flex items-center gap-2.5 pb-3.5 border-b border-slate-100">
                    <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-reply"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Panel Tindak Lanjut Petugas</h3>
                        <p class="text-[11px] text-slate-400">Pembaruan status & kirim tanggapan resmi</p>
                    </div>
                </div>

                <form action="{{ route('admin.pengaduan.status', $pengaduan->id_pengaduan) }}" method="POST" class="space-y-4 text-xs">
                    @csrf

                    <!-- Status Pengaduan (Pilihan Ikon FontAwesome Interaktif) -->
                    <div class="relative" id="custom-status-dropdown">
                        <label class="block font-bold text-slate-800 mb-1.5">
                            Status Tindak Lanjut <span class="text-rose-600 font-bold">*</span>
                        </label>
                        
                        <!-- Hidden input to submit status value -->
                        <input type="hidden" name="status" id="input-status" value="{{ $pengaduan->status }}" required>

                        <!-- Dropdown Trigger Button -->
                        <button type="button" 
                                id="status-dropdown-button"
                                onclick="toggleStatusDropdown()"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 hover:border-slate-400 bg-white flex items-center justify-between text-left transition shadow-2xs focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500">
                            <div class="flex items-center gap-2.5" id="status-selected-display">
                                @if($pengaduan->status == 'menunggu')
                                    <span class="w-6 h-6 rounded-md bg-amber-100 text-amber-700 flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-regular fa-clock"></i>
                                    </span>
                                    <span class="font-extrabold text-slate-900 text-xs">Menunggu Verifikasi</span>
                                @elseif($pengaduan->status == 'proses')
                                    <span class="w-6 h-6 rounded-md bg-sky-100 text-sky-700 flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                    </span>
                                    <span class="font-extrabold text-slate-900 text-xs">Sedang Ditindaklanjuti / Disposisi</span>
                                @elseif($pengaduan->status == 'selesai')
                                    <span class="w-6 h-6 rounded-md bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </span>
                                    <span class="font-extrabold text-slate-900 text-xs">Selesai (Permasalahan Teratasi)</span>
                                @else
                                    <span class="w-6 h-6 rounded-md bg-rose-100 text-rose-700 flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                    </span>
                                    <span class="font-extrabold text-slate-900 text-xs">Ditolak / Di Luar Kewenangan</span>
                                @endif
                            </div>
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs transition duration-200" id="status-chevron"></i>
                        </button>

                        <!-- Dropdown Options Menu -->
                        <div id="status-dropdown-menu" 
                             class="absolute left-0 right-0 top-full mt-1.5 bg-white rounded-2xl border border-slate-200 shadow-xl z-30 p-1.5 space-y-1 hidden">
                            
                            <!-- Option 1: Proses -->
                            <button type="button" 
                                    onclick="pilihStatus('proses', 'Sedang Ditindaklanjuti / Disposisi', 'fa-solid fa-arrows-rotate', 'text-sky-700', 'bg-sky-100')"
                                    class="w-full px-3 py-2 rounded-xl flex items-center justify-between text-left hover:bg-slate-50 transition group status-option {{ $pengaduan->status == 'proses' ? 'bg-slate-50' : '' }}"
                                    data-status="proses">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-bold shrink-0">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                    </span>
                                    <div>
                                        <span class="font-extrabold text-slate-900 text-xs block">Sedang Ditindaklanjuti / Disposisi</span>
                                        <span class="text-[10px] text-slate-400 block">Petugas sedang tindak lanjut lapangan</span>
                                    </div>
                                </div>
                                <i class="fa-solid fa-check text-rose-600 text-xs status-check {{ $pengaduan->status == 'proses' ? '' : 'hidden' }}"></i>
                            </button>

                            <!-- Option 3: Selesai -->
                            <button type="button" 
                                    onclick="pilihStatus('selesai', 'Selesai (Permasalahan Teratasi)', 'fa-solid fa-circle-check', 'text-emerald-700', 'bg-emerald-100')"
                                    class="w-full px-3 py-2 rounded-xl flex items-center justify-between text-left hover:bg-slate-50 transition group status-option {{ $pengaduan->status == 'selesai' ? 'bg-slate-50' : '' }}"
                                    data-status="selesai">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold shrink-0">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </span>
                                    <div>
                                        <span class="font-extrabold text-slate-900 text-xs block">Selesai (Permasalahan Teratasi)</span>
                                        <span class="text-[10px] text-slate-400 block">Tindakan tuntas diselesaikan kelurahan</span>
                                    </div>
                                </div>
                                <i class="fa-solid fa-check text-rose-600 text-xs status-check {{ $pengaduan->status == 'selesai' ? '' : 'hidden' }}"></i>
                            </button>

                            <!-- Option 4: Ditolak -->
                            <button type="button" 
                                    onclick="pilihStatus('ditolak', 'Ditolak / Di Luar Kewenangan', 'fa-solid fa-circle-xmark', 'text-rose-700', 'bg-rose-100')"
                                    class="w-full px-3 py-2 rounded-xl flex items-center justify-between text-left hover:bg-slate-50 transition group status-option {{ $pengaduan->status == 'ditolak' ? 'bg-slate-50' : '' }}"
                                    data-status="ditolak">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center text-xs font-bold shrink-0">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                    </span>
                                    <div>
                                        <span class="font-extrabold text-slate-900 text-xs block">Ditolak / Di Luar Kewenangan</span>
                                        <span class="text-[10px] text-slate-400 block">Laporan tidak relevan / non-kewenangan</span>
                                    </div>
                                </div>
                                <i class="fa-solid fa-check text-rose-600 text-xs status-check {{ $pengaduan->status == 'ditolak' ? '' : 'hidden' }}"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Template Tanggapan Cepat (Dengan Ikon FontAwesome) -->
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5 text-[11px]">
                            Template Tanggapan Cepat:
                        </label>
                        <div class="flex flex-wrap gap-1.5">
                            <button type="button" 
                                onclick="setTanggapan('Laporan telah kami terima dan telah diverifikasi oleh tim Kelurahan Palanro. Saat ini petugas seksi terkait sedang melakukan peninjauan langsung ke lokasi untuk penanganan secepatnya. Terima kasih.')"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold transition inline-flex items-center gap-1.5 border border-slate-200 shadow-2xs">
                                <i class="fa-solid fa-magnifying-glass text-sky-600"></i> Verifikasi Lapangan
                            </button>
                            <button type="button" 
                                onclick="setTanggapan('Terima kasih atas laporan Anda. Permasalahan yang dilaporkan telah selesai ditangani dan diperbaiki oleh tim kebersihan/infrastruktur Kelurahan Palanro bersama masyarakat setempat.')"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold transition inline-flex items-center gap-1.5 border border-slate-200 shadow-2xs">
                                <i class="fa-solid fa-circle-check text-emerald-600"></i> Selesai Ditangani
                            </button>
                            <button type="button" 
                                onclick="setTanggapan('Laporan Anda telah kami koordinasikan dan teruskan secara resmi ke dinas teknis terkait Pemerintah Kabupaten Barru untuk penanganan lebih lanjut.')"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold transition inline-flex items-center gap-1.5 border border-slate-200 shadow-2xs">
                                <i class="fa-solid fa-building-columns text-indigo-600"></i> Koordinasi Dinas
                            </button>
                        </div>
                    </div>

                    <!-- Isi Tanggapan Resmi -->
                    <div>
                        <label class="block font-bold text-slate-800 mb-1.5">
                            Tanggapan Resmi Kelurahan Palanro: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <textarea name="tanggapan" id="input-tanggapan" rows="5" required
                            placeholder="Uraikan tindak lanjut yang telah atau sedang diambil pihak Kelurahan, jadwal perbaikan, koordinasi dinas, atau arahan bagi pelapor..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-900 focus:outline-none focus:border-rose-500 leading-relaxed font-medium">{{ old('tanggapan', $pengaduan->tanggapan) }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs transition duration-150 shadow-md shadow-rose-600/30 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Status & Kirim Tanggapan
                    </button>
                </form>
            </div>

            <!-- 2. TIMELINE ALUR PENANGANAN PENGADUAN -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4 text-xs">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <span class="w-6 h-6 rounded-md bg-slate-100 text-slate-700 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-timeline"></i>
                    </span>
                    <h4 class="font-extrabold text-slate-900">Alur Progres Penanganan</h4>
                </div>

                <div class="relative pl-6 space-y-5 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    
                    <!-- Step 1: Pengaduan Masuk -->
                    <div class="relative">
                        <span class="absolute -left-6 top-0 w-4 h-4 rounded-md bg-emerald-600 text-white flex items-center justify-center text-[9px] shadow-xs">
                            <i class="fa-solid fa-check"></i>
                        </span>
                        <div class="text-[11px]">
                            <span class="font-extrabold text-slate-900 block">1. Laporan Warga Diterima</span>
                            <p class="text-slate-500 mt-0.5">
                                {{ \Carbon\Carbon::parse($pengaduan->tanggal_pengaduan)->translatedFormat('d M Y') }} | Sistem Terverifikasi
                            </p>
                        </div>
                    </div>

                    <!-- Step 2: Verifikasi & Disposisi Petugas -->
                    <div class="relative">
                        @if(in_array($pengaduan->status, ['proses', 'selesai', 'ditolak']))
                            <span class="absolute -left-6 top-0 w-4 h-4 rounded-md bg-emerald-600 text-white flex items-center justify-center text-[9px] shadow-xs">
                                <i class="fa-solid fa-check"></i>
                            </span>
                        @else
                            <span class="absolute -left-6 top-0 w-4 h-4 rounded-md bg-amber-500 text-white flex items-center justify-center text-[9px]">
                                <i class="fa-regular fa-clock"></i>
                            </span>
                        @endif
                        <div class="text-[11px]">
                            <span class="font-extrabold text-slate-900 block">2. Verifikasi & Telaah Berkas</span>
                            <p class="text-slate-500 mt-0.5">
                                Pemeriksaan keabsahan laporan & peninjauan lokasi di Kelurahan Palanro.
                            </p>
                        </div>
                    </div>

                    <!-- Step 3: Tindak Lanjut Lapangan -->
                    <div class="relative">
                        @if($pengaduan->status == 'selesai')
                            <span class="absolute -left-6 top-0 w-4 h-4 rounded-md bg-emerald-600 text-white flex items-center justify-center text-[9px] shadow-xs">
                                <i class="fa-solid fa-check"></i>
                            </span>
                        @elseif($pengaduan->status == 'proses')
                            <span class="absolute -left-6 top-0 w-4 h-4 rounded-md bg-sky-600 text-white flex items-center justify-center text-[9px]">
                                <i class="fa-solid fa-arrows-rotate"></i>
                            </span>
                        @elseif($pengaduan->status == 'ditolak')
                            <span class="absolute -left-6 top-0 w-4 h-4 rounded-md bg-rose-600 text-white flex items-center justify-center text-[9px] shadow-xs">
                                <i class="fa-solid fa-xmark"></i>
                            </span>
                        @else
                            <span class="absolute -left-6 top-0 w-4 h-4 rounded-md bg-slate-300 text-slate-600 flex items-center justify-center text-[9px]">
                                <i class="fa-solid fa-minus"></i>
                            </span>
                        @endif
                        <div class="text-[11px]">
                            <span class="font-extrabold text-slate-900 block">3. Tindak Lanjut / Penanganan Lapangan</span>
                            <p class="text-slate-500 mt-0.5">
                                Pelaksanaan aksi fisik oleh tim kelurahan / koordinasi instansi terkait.
                            </p>
                        </div>
                    </div>

                    <!-- Step 4: Selesai & Laporan Ditutup -->
                    <div class="relative">
                        @if($pengaduan->status == 'selesai')
                            <span class="absolute -left-6 top-0 w-4 h-4 rounded-md bg-emerald-600 text-white flex items-center justify-center text-[9px] shadow-xs">
                                <i class="fa-solid fa-check"></i>
                            </span>
                        @elseif($pengaduan->status == 'ditolak')
                            <span class="absolute -left-6 top-0 w-4 h-4 rounded-md bg-rose-600 text-white flex items-center justify-center text-[9px] shadow-xs">
                                <i class="fa-solid fa-xmark"></i>
                            </span>
                        @else
                            <span class="absolute -left-6 top-0 w-4 h-4 rounded-md bg-slate-300 text-slate-600 flex items-center justify-center text-[9px]">
                                <i class="fa-solid fa-minus"></i>
                            </span>
                        @endif
                        <div class="text-[11px]">
                            <span class="font-extrabold text-slate-900 block">4. Pengaduan Selesai & Diarsipkan</span>
                            <p class="text-slate-500 mt-0.5">
                                Pemberitahuan penyelesaian kepada warga dan pengarsipan rekap aduan.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 3. INFORMASI KONTAK KANTOR KELURAHAN PALANRO -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-3.5 text-xs">
                <h4 class="font-extrabold text-slate-900 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-rose-600"></i> Kantor Kelurahan Palanro
                </h4>

                <div class="space-y-2 text-slate-600 text-[11px]">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Alamat Kantor:</span>
                        <span class="font-bold text-slate-800 text-right">Jl. Veteran No. 01 Palanro</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Kecamatan:</span>
                        <span class="font-bold text-slate-800">Mallusetasi</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Kabupaten:</span>
                        <span class="font-bold text-slate-800">Barru, Sulawesi Selatan</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Lurah Palanro:</span>
                        <span class="font-bold text-slate-800">Khaerul Ihwan, S.Kom., M.AP</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">SLA Tanggapan:</span>
                        <span class="font-bold text-emerald-700">Maks. 1 x 24 Jam Kerja</span>
                    </div>
                </div>

                <div class="pt-2 border-t border-slate-100">
                    <a href="{{ route('pengaduan') }}" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold transition flex items-center justify-center gap-2 text-xs">
                        <i class="fa-solid fa-arrow-up-right-from-square text-rose-600"></i> Buka Portal Pengaduan Publik
                    </a>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- MODAL ZOOM FOTO BUKTI -->
<div id="modal-foto" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="relative max-w-4xl w-full bg-slate-900 rounded-3xl overflow-hidden shadow-2xl p-2 border border-slate-700">
        <button type="button" onclick="tutupModalFoto()" class="absolute top-4 right-4 z-10 w-9 h-9 rounded-full bg-slate-800/80 hover:bg-slate-700 text-white flex items-center justify-center transition shadow-lg">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>
        <div class="p-2 flex items-center justify-center">
            <img id="modal-foto-img" src="" alt="Bukti Foto Penuh" class="max-h-[80vh] w-auto object-contain rounded-2xl">
        </div>
    </div>
</div>

<script>
    function toggleStatusDropdown() {
        const menu = document.getElementById('status-dropdown-menu');
        const chevron = document.getElementById('status-chevron');
        if (!menu) return;

        if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
            if (chevron) chevron.classList.add('rotate-180');
        } else {
            tutupStatusDropdown();
        }
    }

    function tutupStatusDropdown() {
        const menu = document.getElementById('status-dropdown-menu');
        const chevron = document.getElementById('status-chevron');
        if (menu) menu.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');
    }

    const PENGADUAN_DEFAULT_NOTES = {
        proses: 'Laporan pengaduan telah kami terima dan didisposisikan. Tim Kelurahan Palanro saat ini sedang melakukan peninjauan dan tindak lanjut di lapangan.',
        selesai: 'Terima kasih atas laporan Anda. Permasalahan yang dilaporkan telah selesai ditangani dan ditindaklanjuti oleh tim Kelurahan Palanro.',
        ditolak: 'Mohon maaf, laporan pengaduan tidak dapat diproses karena berada di luar kewenangan Kelurahan Palanro atau informasi lokasi/uraian belum mencukupi.'
    };

    function pilihStatus(val, label, iconClass, iconColor, bgClass) {
        const inputStatus = document.getElementById('input-status');
        if (inputStatus) {
            inputStatus.value = val;
        }

        const textarea = document.getElementById('input-tanggapan');
        if (textarea && PENGADUAN_DEFAULT_NOTES[val]) {
            textarea.value = PENGADUAN_DEFAULT_NOTES[val];
        }

        const display = document.getElementById('status-selected-display');
        if (display) {
            display.innerHTML = `
                <span class="w-6 h-6 rounded-md ${bgClass} ${iconColor} flex items-center justify-center text-xs shrink-0">
                    <i class="${iconClass}"></i>
                </span>
                <span class="font-extrabold text-slate-900 text-xs">${label}</span>
            `;
        }

        document.querySelectorAll('.status-option').forEach(el => {
            const check = el.querySelector('.status-check');
            if (el.getAttribute('data-status') === val) {
                el.classList.add('bg-slate-50');
                if (check) check.classList.remove('hidden');
            } else {
                el.classList.remove('bg-slate-50');
                if (check) check.classList.add('hidden');
            }
        });

        tutupStatusDropdown();
    }

    // Klik di luar dropdown untuk menutup
    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('custom-status-dropdown');
        if (dropdown && !dropdown.contains(e.target)) {
            tutupStatusDropdown();
        }
    });

    function setTanggapan(text) {
        const textarea = document.getElementById('input-tanggapan');
        if (textarea) {
            textarea.value = text;
            textarea.focus();
        }
    }

    function bukaModalFoto(src) {
        const modal = document.getElementById('modal-foto');
        const img = document.getElementById('modal-foto-img');
        if (modal && img) {
            img.src = src;
            modal.classList.remove('hidden');
        }
    }

    function tutupModalFoto() {
        const modal = document.getElementById('modal-foto');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            tutupModalFoto();
            tutupStatusDropdown();
        }
    });
</script>

<style>
    @media print {
        header, aside, .print\:hidden, nav {
            display: none !important;
        }
        body {
            background: white !important;
            color: black !important;
        }
        .bg-white, .bg-slate-50 {
            box-shadow: none !important;
            border-color: #e2e8f0 !important;
        }
    }
</style>
@endsection

