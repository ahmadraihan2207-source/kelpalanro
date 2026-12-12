@extends('layouts.main')

@section('title', 'Layanan Mandiri Surat Resmi - Pemerintah Kelurahan Palanro')

@section('content')
<!-- Hero Section Layanan Mandiri -->
<section class="relative bg-slate-50/70 pt-12 pb-16 overflow-hidden border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Breadcrumb & Badge -->
        <div data-aos="fade-down" class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-sky-600 transition flex items-center gap-1.5">
                <i class="fa-solid fa-house text-slate-400"></i> Beranda
            </a>
            <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
            <span class="text-sky-700 font-bold bg-sky-100/80 border border-sky-200 px-2.5 py-0.5 rounded-full">
                Layanan Persuratan Mandiri
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7">
                <span data-aos="fade-up" class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-100 text-sky-800 border border-sky-300 text-xs font-bold tracking-wide uppercase mb-3">
                    <i class="fa-solid fa-file-signature text-sky-600"></i>
                    Pelayanan Surat Resmi Cepat & Praktis
                </span>
                <h1 data-aos="fade-up" data-aos-delay="100" class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                    Pengajuan Surat Pernikahan & Administrasi Resmi <br class="hidden sm:inline">
                    <span class="text-sky-600 font-black inline-block">
                        Kelurahan Palanro
                    </span>
                </h1>
                <p data-aos="fade-up" data-aos-delay="200" class="mt-4 text-sm sm:text-base text-slate-700 font-medium leading-relaxed max-w-2xl">
                    Warga Kelurahan Palanro dapat mengurus dokumen administrasi resmi (Surat Keterangan Usaha/SKU, Surat Keterangan Tidak Mampu/SKTM, Surat Kematian, serta Dokumen Nikah Model N1 - N5 & Catin Sehat) secara online langsung dari rumah tanpa antre.
                </p>

                <!-- Quick Action Buttons -->
                <div data-aos="fade-up" data-aos-delay="300" class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="#katalog-surat" class="px-5 py-3 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs sm:text-sm shadow-md shadow-sky-500/20 hover:shadow-lg transition flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-sm"></i>
                        <span>Pilih Dari 8 Surat Resmi</span>
                    </a>
                    <a href="#lacak-surat" class="px-5 py-3 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200/90 font-bold text-xs sm:text-sm shadow-xs transition flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass text-sky-500 text-sm"></i>
                        <span>Lacak Tiket & Cetak</span>
                    </a>
                </div>

                <!-- Keunggulan Layanan -->
                <div data-aos="fade-up" data-aos-delay="400" class="mt-8 pt-6 border-t border-slate-200/70 grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">1-2 Hari</div>
                            <div class="text-[11px] text-slate-400">Proses Cepat</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-rupiah-sign"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Rp 0,- (Gratis)</div>
                            <div class="text-[11px] text-slate-400">Tanpa Pungutan</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-file-pdf"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Format Resmi</div>
                            <div class="text-[11px] text-slate-400">Siap Cetak / PDF</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-bell"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Notifikasi WA</div>
                            <div class="text-[11px] text-slate-400">Update Berkala</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kartu Info Alur Cepat di Kolom Kanan -->
            <div class="lg:col-span-5" data-aos="fade-left">
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-lg relative overflow-hidden">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-white border border-slate-200/90 p-1.5 shadow-xs flex items-center justify-center shrink-0">
                                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kelurahan Palanro" class="w-full h-full object-contain">
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm">Alur Pengurusan Surat</h3>
                                <p class="text-[11px] text-slate-400">Mudah dalam 3 langkah</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200">
                            Buka 24 Jam
                        </span>
                    </div>

                    <div class="mt-5 space-y-4">
                        <div class="flex gap-3">
                            <div class="w-7 h-7 rounded-full bg-sky-50 text-sky-600 border border-sky-200 flex items-center justify-center text-xs font-bold shrink-0">1</div>
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs">Pilih Kartu Surat Sesuai Kebutuhan</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">Pilih salah satu dari 5 kartu surat (Model N1, N2, N4, N5, atau Catin Sehat).</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <div class="w-7 h-7 rounded-full bg-sky-50 text-sky-600 border border-sky-200 flex items-center justify-center text-xs font-bold shrink-0">2</div>
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs">Formulir Muncul Otomatis Sesuai Surat</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">Isi data yang hanya dibutuhkan pada format surat tersebut lalu kirim.</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <div class="w-7 h-7 rounded-full bg-sky-50 text-sky-600 border border-sky-200 flex items-center justify-center text-xs font-bold shrink-0">3</div>
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs">Lacak & Pratinjau Cetak Surat</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">Dapatkan tiket pelacakan dan cetak dokumen resmi yang telah diverifikasi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- SECTION LACAK STATUS PERMOHONAN SURAT -->
<section id="lacak-surat" class="py-12 bg-white border-b border-slate-200/80">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-6">
            <span class="text-xs font-bold uppercase tracking-wider text-sky-600 bg-sky-50 px-3 py-1 rounded-full border border-sky-100">
                Layanan Mandiri Warga
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                Lacak Status Permohonan Surat
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-lg mx-auto">
                Masukkan <strong>Nomor Tiket Pengajuan (Contoh: SRT-20261102-XXXX)</strong> atau <strong>16 Digit NIK KTP Anda</strong>.
            </p>
        </div>

        <!-- Search Form -->
        <form action="{{ route('layanan') }}#lacak-surat" method="GET" class="relative max-w-2xl mx-auto">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-0 sm:relative">
                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
                    <input type="text" name="track" value="{{ request('track') }}" 
                        placeholder="Masukkan Nomor Tiket atau NIK Anda..." 
                        class="w-full pl-11 sm:pl-12 pr-4 sm:pr-28 py-3 sm:py-3.5 rounded-2xl border border-slate-300 focus:border-sky-500 focus:ring-4 focus:ring-sky-100 text-xs sm:text-sm shadow-sm transition">
                </div>
                <button type="submit" class="sm:absolute sm:right-2 sm:top-1/2 sm:-translate-y-1/2 px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs shadow-sm transition flex items-center justify-center gap-1.5">
                    <span>Lacak</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </button>
            </div>
        </form>

        <!-- Hasil Pencarian Tracking -->
        @if($trackingSearched)
            <div class="mt-8">
                @if($trackingResult && $trackingResult->count() > 0)
                    <div class="space-y-4">
                        <div class="flex items-center justify-between text-xs text-slate-500 px-1">
                            <span>Ditemukan <strong>{{ $trackingResult->count() }}</strong> permohonan surat:</span>
                            <a href="{{ route('layanan') }}" class="text-sky-600 hover:underline">Reset Pencarian</a>
                        </div>

                        @foreach($trackingResult as $surat)
                            <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200/90 shadow-xs hover:border-sky-300 transition duration-150">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-200/70">
                                    <div>
                                        <span class="text-xs font-mono font-bold text-sky-600 bg-sky-50 px-2 py-0.5 rounded border border-sky-100">
                                            {{ $surat->id_pengajuan }}
                                        </span>
                                        <h3 class="font-bold text-base text-slate-900 mt-1">
                                            {{ $surat->jenis_surat }}
                                        </h3>
                                        <p class="text-xs text-slate-400 mt-0.5">
                                            Diajukan pada: {{ \Carbon\Carbon::parse($surat->tanggal_pengajuan)->translatedFormat('d F Y') }}
                                        </p>
                                    </div>

                                    <!-- Status Badge -->
                                    <div class="self-start sm:self-center">
                                        @if($surat->status == 'menunggu')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                <i class="fa-regular fa-clock text-amber-600"></i>
                                                Menunggu Verifikasi
                                            </span>
                                        @elseif($surat->status == 'proses')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                                <i class="fa-solid fa-arrows-rotate text-sky-600"></i>
                                                Sedang Diproses
                                            </span>
                                        @elseif($surat->status == 'selesai')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                                Selesai / Siap Cetak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                <i class="fa-solid fa-circle-xmark text-rose-500"></i>
                                                Ditolak
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Detail Info Grid -->
                                <div class="bg-white rounded-xl p-4 border border-slate-200/80 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs mt-3">
                                    <div>
                                        <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Pemohon:</span>
                                        <span class="font-bold text-slate-800">{{ $surat->warga?->nama ?? 'Warga Kelurahan Palanro' }}</span>
                                        <span class="text-slate-500 block text-[11px]">NIK: {{ substr($surat->warga?->nik ?? '7311050000000000', 0, 6) . '******' . substr($surat->warga?->nik ?? '0000', -4) }}</span>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Keperluan:</span>
                                        <span class="text-slate-700">{{ $surat->clean_keperluan ?: $surat->keperluan }}</span>
                                    </div>
                                    <div class="sm:col-span-2 pt-2 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div>
                                            <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Catatan Petugas Kelurahan:</span>
                                            <span class="text-slate-700 italic">{{ $surat->catatan ?: 'Menunggu tanggapan dari petugas loket pelayanan.' }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            @if($surat->lampiran)
                                                <a href="{{ asset('storage/' . $surat->lampiran) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-sky-600 hover:text-sky-700 font-semibold bg-sky-50 px-2.5 py-1.5 rounded-lg border border-sky-100">
                                                    <i class="fa-solid fa-paperclip"></i> Berkas Lampiran
                                                </a>
                                            @endif
                                            @if($surat->status === 'selesai')
                                                @if($surat->google_drive_file_id)
                                                    <a href="https://drive.google.com/file/d/{{ $surat->google_drive_file_id }}/view" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 font-bold px-3 py-1.5 rounded-lg transition">
                                                        <i class="fa-brands fa-google-drive"></i> Tersimpan di Drive
                                                    </a>
                                                @endif
                                                <a href="{{ route('layanan.cetak', $surat->id_pengajuan) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-white bg-sky-600 hover:bg-sky-700 font-bold px-3.5 py-1.5 rounded-lg shadow-xs transition">
                                                    <i class="fa-solid fa-print"></i> Pratinjau /
                                                     Cetak Surat Resmi
                                                </a>
                                            @elseif($surat->status === 'ditolak')
                                                <span class="inline-flex items-center gap-1.5 text-xs text-rose-700 bg-rose-50 border border-rose-200 font-bold px-3 py-1.5 rounded-lg cursor-not-allowed select-none"
                                                      title="Permohonan surat ditolak sehingga tidak dapat dicetak">
                                                    <i class="fa-solid fa-ban"></i> Tidak Dapat Dicetak (Ditolak)
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 text-xs text-slate-500 bg-slate-100 border border-slate-200 font-bold px-3 py-1.5 rounded-lg cursor-not-allowed select-none"
                                                      title="Surat hanya dapat dicetak setelah diterima dan disetujui petugas kelurahan">
                                                    <i class="fa-solid fa-lock"></i> Menunggu Persetujuan untuk Cetak
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 text-center text-amber-900">
                        <i class="fa-solid fa-circle-question text-3xl text-amber-500 mb-2"></i>
                        <h4 class="font-bold text-sm">Data Permohonan Tidak Ditemukan</h4>
                        <p class="text-xs text-amber-700 mt-1 max-w-md mx-auto">
                            Tidak ada pengajuan surat yang cocok dengan kata kunci "<strong>{{ request('track') }}</strong>". Pastikan Anda memasukkan kode tiket atau 16 digit NIK dengan benar.
                        </p>
                        <a href="{{ route('layanan') }}" class="inline-block mt-3 px-4 py-1.5 bg-amber-600 text-white rounded-lg text-xs font-bold">
                            Coba Lagi
                        </a>
                    </div>
                @endif
            </div>
        @elseif(auth()->check() && isset($userSurat) && $userSurat->count() > 0)
            <div class="mt-6 max-w-xl mx-auto text-center">
                <a href="{{ route('profile') }}#riwayat-surat" class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-2xl bg-sky-50 hover:bg-sky-100 border border-sky-200 text-sky-800 text-xs font-bold transition shadow-2xs group">
                    <i class="fa-solid fa-folder-open text-sky-600 group-hover:scale-110 transition"></i>
                    <span>Lihat {{ $userSurat->count() }} Riwayat Permohonan Surat Anda di Profil Saya &rarr;</span>
                </a>
            </div>
        @endif

    </div>
</section>

<!-- SECTION KATALOG: LAYANAN PERSURATAN RESMI KELURAHAN PALANRO -->
<section id="katalog-surat" class="py-14 bg-slate-50 border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-sky-600 bg-white px-3 py-1 rounded-full border border-slate-200 shadow-2xs">
                    Katalog Resmi Kelurahan Palanro
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                    Layanan Persuratan & Administrasi Resmi
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl">
                    Pilih salah satu layanan surat di bawah (SKU Usaha, SKTM Tidak Mampu, Kematian, Dokumen Nikah Model N1â€“N5, atau Catin Sehat) untuk memunculkan formulir isian resmi.
                </p>
            </div>
        </div>

        <!-- Grid 8 Kartu Surat -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($katalogSurat as $idx => $item)
                <div id="card-{{ $item['template_slug'] }}" 
                    class="letter-card bg-white rounded-2xl p-4 sm:p-5 border-2 border-slate-200 shadow-xs hover:shadow-md hover:border-sky-400 transition duration-200 flex flex-col justify-between group cursor-pointer relative"
                    onclick="pilihSurat('{{ $item['template_slug'] }}', '{{ $item['nama'] }}')">
                    
                    <!-- Selected Checkmark Badge (Hidden by default) -->
                    <div id="check-{{ $item['template_slug'] }}" class="check-badge absolute -top-2.5 -right-2.5 w-7 h-7 bg-sky-600 text-white rounded-full flex items-center justify-center text-xs shadow-md hidden">
                        <i class="fa-solid fa-check"></i>
                    </div>

                    <div>
                        <!-- Header Card -->
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[11px] font-extrabold px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-200 group-hover:bg-sky-600 group-hover:text-white transition">
                                {{ $item['label_singkat'] }}
                            </span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">
                                <i class="fa-regular fa-clock mr-1"></i> {{ $item['waktu'] }}
                            </span>
                        </div>

                        <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg mb-2 group-hover:bg-sky-600 group-hover:text-white transition duration-200 shadow-2xs">
                            <i class="fa-solid {{ $item['icon'] }}"></i>
                        </div>

                        <h3 class="font-bold text-sm text-slate-900 group-hover:text-sky-600 transition leading-snug">
                            {{ $item['nama'] }}
                        </h3>
                        <p class="text-[11px] text-sky-600 font-medium mt-0.5">
                            {{ $item['subjudul'] }}
                        </p>
                        <p class="text-slate-500 text-xs mt-2 leading-relaxed line-clamp-3">
                            {{ $item['deskripsi'] }}
                        </p>

                        <!-- Syarat Berkas -->
                        <div class="mt-3.5 pt-3 border-t border-slate-100">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                                Berkas Syarat:
                            </span>
                            <ul class="text-[11px] text-slate-600 space-y-1">
                                @foreach(array_slice($item['syarat'], 0, 2) as $syarat)
                                    <li class="flex items-start gap-1">
                                        <i class="fa-solid fa-check text-emerald-500 text-[10px] mt-0.5 shrink-0"></i>
                                        <span class="line-clamp-2">{{ $syarat }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Tombol Aksi Surat -->
                    <div class="mt-4 pt-3 border-t border-slate-100 flex flex-col gap-1.5" onclick="event.stopPropagation()">
                        <button type="button" onclick="pilihSurat('{{ $item['template_slug'] }}', '{{ $item['nama'] }}')" 
                            class="w-full py-2 px-3 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-2xs">
                            <i class="fa-solid fa-file-pen"></i>
                            <span>Pilih & Isi Formulir</span>
                        </button>
                        <a href="{{ route('layanan.preview_template', $item['template_slug']) }}" target="_blank"
                            class="w-full py-1.5 px-3 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 hover:text-sky-700 text-[11px] font-semibold transition flex items-center justify-center gap-1 border border-slate-200/80">
                            <i class="fa-solid fa-eye text-sky-500"></i>
                            <span>Format Cetak</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

<!-- SECTION FORMULIR DINAMIS: MUNCUL SETELAH MEMILIH KARTU SURAT -->
<section id="form-pengajuan" class="py-16 bg-white scroll-mt-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- 1. ALERT PERINGATAN KETENTUAN LAYANAN PERSURATAN --}}
        <div class="mb-8 p-4 sm:p-5 rounded-2xl bg-amber-50/95 border-2 border-amber-300 text-amber-950 shadow-xs flex flex-col sm:flex-row items-start justify-between gap-3.5 transition duration-200" id="peringatan-surat-banner">
            <div class="flex items-start gap-3 flex-1">
                <div class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center text-sm font-bold shrink-0 mt-0.5 shadow-2xs">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div class="text-xs flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-900 bg-amber-200/90 px-2 py-0.5 rounded-md border border-amber-300">
                            Peringatan & Ketentuan
                        </span>
                        <h4 class="font-black text-xs sm:text-sm text-amber-950">
                            Hal Penting Sebelum Mengisi Formulir Persuratan:
                        </h4>
                    </div>
                    <ul class="list-disc list-inside space-y-1 text-amber-900 leading-relaxed font-semibold">
                        <li>Pastikan seluruh data identitas (NIK 16 digit, Nama, Tempat/Tanggal Lahir, Nama Orang Tua) sesuai KTP dan KK sah.</li>
                        <li>Berkas fisik asli wajib dibawa dan diperlihatkan ke petugas loket saat verifikasi / pengambilan dokumen resmi di Kantor Kelurahan Palanro.</li>
                        @guest
                            <li class="text-amber-950">
                                <strong>Himbauan Akun:</strong> Anda sedang dalam mode tamu. <a href="{{ route('login') }}" class="underline font-black text-sky-700 hover:text-sky-900">Masuk</a> atau <a href="{{ route('register') }}" class="underline font-black text-sky-700 hover:text-sky-900">Daftar Akun Warga</a> agar formulir terisi otomatis dan riwayat surat tersimpan permanen.
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('peringatan-surat-banner').remove()" class="text-amber-600 hover:text-amber-900 p-1 transition self-end sm:self-start" title="Tutup peringatan">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        {{-- 2. ALERT GAGAL / ERROR VALIDASI (JIKA ADA INPUT FORMULIR YANG TIDAK LENGKAP) --}}
        @if(isset($errors) && $errors->any())
            <div class="mb-8 p-4 sm:p-5 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-950 shadow-sm flex flex-col sm:flex-row items-start justify-between gap-3.5" id="error-surat-banner">
                <div class="flex items-start gap-3 flex-1">
                    <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center text-sm font-bold shrink-0 mt-0.5 shadow-2xs">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                    <div class="text-xs flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-rose-900 bg-rose-200/90 px-2 py-0.5 rounded-md border border-rose-300">
                                Gagal Mengirim
                            </span>
                            <h4 class="font-black text-xs sm:text-sm text-rose-950">
                                Ada {{ $errors->count() }} kolom yang belum sesuai atau belum diisi:
                            </h4>
                        </div>
                        <ul class="list-disc list-inside space-y-1 text-rose-800 font-semibold pl-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('error-surat-banner').remove()" class="text-rose-600 hover:text-rose-900 p-1 transition self-end sm:self-start" title="Tutup pesan error">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        @endif
        
        <!-- STATE 1: SEBELUM MEMILIH KARTU (PLACEHOLDER) -->
        <div id="form-empty-state" class="text-center py-16 px-6 bg-slate-50 border-2 border-dashed border-slate-300 rounded-3xl transition duration-300">
            <div class="w-16 h-16 rounded-2xl bg-sky-100 text-sky-600 mx-auto flex items-center justify-center text-2xl mb-4 shadow-xs">
                <i class="fa-solid fa-hand-pointer animate-bounce"></i>
            </div>
            <h3 class="text-xl font-extrabold text-slate-900" style="color: #0f172a !important;">Silakan Pilih Salah Satu Kartu Surat di Atas</h3>
            <p class="text-xs sm:text-sm font-semibold text-slate-600 mt-2 max-w-md mx-auto leading-relaxed" style="color: #334155 !important;">
                Klik salah satu dari 5 kartu surat di atas untuk memunculkan formulir isian resmi yang disesuaikan khusus dengan kebutuhan dokumen yang Anda pilih.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-2.5">
                <button type="button" onclick="pilihSurat('sku', 'Surat Keterangan Usaha (SKU)')" class="px-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 shadow-2xs text-xs font-extrabold text-slate-900 hover:border-emerald-600 hover:text-emerald-600 transition flex items-center gap-2" style="color: #0f172a !important;">
                    <i class="fa-solid fa-shop text-emerald-600"></i> SKU (Usaha)
                </button>
                <button type="button" onclick="pilihSurat('sktm', 'Surat Keterangan Tidak Mampu (SKTM)')" class="px-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 shadow-2xs text-xs font-extrabold text-slate-900 hover:border-amber-600 hover:text-amber-600 transition flex items-center gap-2" style="color: #0f172a !important;">
                    <i class="fa-solid fa-hand-holding-dollar text-amber-600"></i> SKTM (Tidak Mampu)
                </button>
                <button type="button" onclick="pilihSurat('kematian', 'Surat Keterangan Kematian')" class="px-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 shadow-2xs text-xs font-extrabold text-slate-900 hover:border-rose-600 hover:text-rose-600 transition flex items-center gap-2" style="color: #0f172a !important;">
                    <i class="fa-solid fa-bed text-rose-600"></i> Keterangan Kematian
                </button>
                <button type="button" onclick="pilihSurat('hilang', 'Surat Keterangan Pengantar Hilang')" class="px-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 shadow-2xs text-xs font-extrabold text-slate-900 hover:border-blue-600 hover:text-blue-600 transition flex items-center gap-2" style="color: #0f172a !important;">
                    <i class="fa-solid fa-id-card-clip text-blue-600"></i> Pengantar Hilang
                </button>
                <button type="button" onclick="pilihSurat('tidak_berada', 'Surat Keterangan Tidak Berada Di Tempat')" class="px-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 shadow-2xs text-xs font-extrabold text-slate-900 hover:border-cyan-600 hover:text-cyan-600 transition flex items-center gap-2" style="color: #0f172a !important;">
                    <i class="fa-solid fa-plane-departure text-cyan-600"></i> Tidak Berada
                </button>
                <button type="button" onclick="pilihSurat('rekomendasi', 'Surat Rekomendasi Kegiatan')" class="px-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 shadow-2xs text-xs font-extrabold text-slate-900 hover:border-violet-600 hover:text-violet-600 transition flex items-center gap-2" style="color: #0f172a !important;">
                    <i class="fa-solid fa-award text-violet-600"></i> Rekomendasi
                </button>
                <button type="button" onclick="pilihSurat('pekerjaan', 'Surat Keterangan Pekerjaan')" class="px-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 shadow-2xs text-xs font-extrabold text-slate-900 hover:border-amber-600 hover:text-amber-600 transition flex items-center gap-2" style="color: #0f172a !important;">
                    <i class="fa-solid fa-briefcase text-amber-600"></i> Ket. Pekerjaan
                </button>
                <button type="button" onclick="pilihSurat('n1', 'Surat Pengantar Nikah (Model N1)')" class="px-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 shadow-2xs text-xs font-extrabold text-slate-900 hover:border-sky-600 hover:text-sky-600 transition flex items-center gap-2" style="color: #0f172a !important;">
                    <i class="fa-solid fa-file-signature text-sky-600"></i> Model N1
                </button>
                <button type="button" onclick="pilihSurat('n2', 'Formulir Permohonan Kehendak Nikah (Model N2)')" class="px-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 shadow-2xs text-xs font-extrabold text-slate-900 hover:border-sky-600 hover:text-sky-600 transition flex items-center gap-2" style="color: #0f172a !important;">
                    <i class="fa-solid fa-envelope-open-text text-sky-600"></i> Model N2
                </button>
                <button type="button" onclick="pilihSurat('n4', 'Formulir Persetujuan Calon Pengantin (Model N4)')" class="px-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 shadow-2xs text-xs font-extrabold text-slate-900 hover:border-sky-600 hover:text-sky-600 transition flex items-center gap-2" style="color: #0f172a !important;">
                    <i class="fa-solid fa-handshake text-sky-600"></i> Model N4
                </button>
                <button type="button" onclick="pilihSurat('n5', 'Formulir Surat Izin Orang Tua (Model N5)')" class="px-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 shadow-2xs text-xs font-extrabold text-slate-900 hover:border-sky-600 hover:text-sky-600 transition flex items-center gap-2" style="color: #0f172a !important;">
                    <i class="fa-solid fa-people-roof text-sky-600"></i> Model N5
                </button>
                <button type="button" onclick="pilihSurat('catin', 'Surat Pengantar Pelayanan Catin Sehat (Puskesmas Palanro)')" class="px-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 shadow-2xs text-xs font-extrabold text-slate-900 hover:border-sky-600 hover:text-sky-600 transition flex items-center gap-2" style="color: #0f172a !important;">
                    <i class="fa-solid fa-heart-pulse text-sky-600"></i> Catin Sehat
                </button>
            </div>
        </div>

        <!-- STATE 2: FORMULIR AKTIF (MUNCUL SETELAH MEMILIH KARTU) -->
        <div id="form-active-wrapper" class="hidden">
            
            <!-- Judul Form Aktif -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-slate-300">
                <div>
                    <span id="badge-surat-aktif" class="text-xs font-extrabold uppercase tracking-wider px-3.5 py-1.5 rounded-full border border-sky-300 shadow-2xs inline-block" style="background-color: #f0f9ff !important; color: #0284c7 !important;">
                        Model N1
                    </span>
                    <h2 id="judul-surat-aktif" class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2" style="color: #0f172a !important;">
                        Surat Pengantar Nikah (Model N1)
                    </h2>
                    <p class="text-xs sm:text-sm font-semibold text-slate-600 mt-1" style="color: #334155 !important;">
                        Isikan formulir di bawah ini dengan data yang benar sesuai dokumen resmi Anda.
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="#katalog-surat" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition flex items-center gap-1.5 border border-slate-300 shadow-2xs">
                        <i class="fa-solid fa-repeat text-slate-600"></i> Ganti Surat
                    </a>
                    <a id="btn-preview-aktif" href="{{ route('layanan.preview_template', 'n1') }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-800 border border-sky-300 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                        <i class="fa-solid fa-print text-sky-600"></i> Format Cetak
                    </a>
                </div>
            </div>

            <!-- Card Formulir -->
            <div class="bg-white rounded-3xl border border-slate-300 shadow-xl overflow-hidden">
                <!-- Header Kop Mini (Kontras Tinggi & Selalu Jelas Terbaca) -->
                <div class="px-6 py-4.5 flex items-center justify-between border-b border-sky-800/40 shadow-sm" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important; color: #ffffff !important;">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Barru" class="w-10 h-10 object-contain p-1 rounded-xl shadow-xs" style="background: rgba(255,255,255,0.2) !important;">
                        <div>
                            <h3 class="font-extrabold text-sm sm:text-base leading-tight tracking-wide" style="color: #ffffff !important;">Kantor Pemerintah Kelurahan Palanro</h3>
                            <p class="text-xs font-semibold mt-0.5" style="color: #f0f9ff !important;">Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan</p>
                        </div>
                    </div>
                    <span class="text-xs font-extrabold px-3 py-1 rounded-lg shadow-2xs hidden sm:inline-block" style="background: rgba(255, 255, 255, 0.25) !important; color: #ffffff !important; border: 1px solid rgba(255, 255, 255, 0.45) !important;">
                        Formulir Resmi
                    </span>
                </div>

                @php
                    $authUser = auth()->user();
                    $authWarga = $authUser?->warga ?? ($authUser ? \App\Models\Warga::where('user_id', $authUser->id_user)->first() : null);
                    $userGender = $authWarga?->jenis_kelamin ?? 'Laki-laki';
                    $isMale = ($userGender === 'Laki-laki');
                    $isFemale = ($userGender === 'Perempuan');
                    $lockedPersonalData = $authUser ? array_filter([
                        'nama' => $authWarga?->nama ?? $authUser?->nama,
                        'nik' => $authWarga?->nik,
                        'jenis_kelamin' => $authWarga?->jenis_kelamin,
                        'tempat_lahir' => $authWarga?->tempat_lahir,
                        'tanggal_lahir' => $authWarga?->tanggal_lahir ? \Carbon\Carbon::parse($authWarga->tanggal_lahir)->format('Y-m-d') : null,
                        'agama' => $authWarga?->agama,
                        'pekerjaan' => $authWarga?->pekerjaan,
                        'status_pernikahan' => $authWarga?->status_pernikahan,
                        'alamat' => $authWarga?->alamat,
                        'no_hp' => $authWarga?->no_hp,
                    ], fn ($val) => is_string($val) && trim($val) !== '') : [];
                @endphp

                <form id="form-layanan-surat" action="{{ route('layanan.store') }}" method="POST" enctype="multipart/form-data" novalidate data-validate-required-stars class="p-4 sm:p-6 md:p-8 space-y-6 sm:space-y-8">
                    @csrf

                    <!-- Hidden Fields -->
                    <input type="hidden" name="template_slug" id="input_template_slug" value="{{ old('template_slug', 'n1') }}">
                    <input type="hidden" name="jenis_surat" id="input_jenis_surat" value="{{ old('jenis_surat', 'Surat Pengantar Nikah (Model N1)') }}">

                    {{-- ========================================================================= --}}
                    {{-- 1. SUBFORMULIR KHUSUS MODEL N1 (SURAT PENGANTAR NIKAH - SESUAI FOTO 5)     --}}
                    {{-- ========================================================================= --}}
                    <div id="subform-n1" class="subform-block space-y-6">
                        
                        <!-- A. Identitas Calon Pengantin (Pemohon) -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-sky-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs">1</span>
                                <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">Data Calon Pengantin (Pemohon)</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lengkap Pemohon <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama" value="{{ old('nama', auth()->user()?->warga?->nama ?? auth()->user()?->nama) }}" placeholder="Nama lengkap sesuai KTP..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 focus:ring-2 focus:ring-sky-100 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK Pemohon (16 Digit) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nik" maxlength="16" value="{{ old('nik', auth()->user()?->warga?->nik) }}" placeholder="16 digit NIK..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 focus:ring-2 focus:ring-sky-100 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Jenis Kelamin <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="jenis_kelamin" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 focus:ring-2 focus:ring-sky-100 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="Laki-laki" {{ old('jenis_kelamin', auth()->user()?->warga?->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ old('jenis_kelamin', auth()->user()?->warga?->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', auth()->user()?->warga?->tempat_lahir ?? '') }}" placeholder="Tempat lahir..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 focus:ring-2 focus:ring-sky-100 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', auth()->user()?->warga?->tanggal_lahir ? \Carbon\Carbon::parse(auth()->user()->warga->tanggal_lahir)->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 focus:ring-2 focus:ring-sky-100 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Agama <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="agama" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 focus:ring-2 focus:ring-sky-100 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="Islam" {{ old('agama', auth()->user()?->warga?->agama) == 'Islam' ? 'selected' : '' }}>Islam</option>
                                        <option value="Kristen" {{ old('agama', auth()->user()?->warga?->agama) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                        <option value="Katolik" {{ old('agama', auth()->user()?->warga?->agama) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                        <option value="Hindu" {{ old('agama', auth()->user()?->warga?->agama) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                        <option value="Buddha" {{ old('agama', auth()->user()?->warga?->agama) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan" value="{{ old('pekerjaan', auth()->user()?->warga?->pekerjaan) }}" placeholder="Pekerjaan..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 focus:ring-2 focus:ring-sky-100 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Status Pernikahan <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="status_pernikahan" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 focus:ring-2 focus:ring-sky-100 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="jejaka" {{ old('status_pernikahan', auth()->user()?->warga?->status_pernikahan) == 'jejaka' ? 'selected' : '' }}>Jejaka / Belum Kawin (Laki-laki)</option>
                                        <option value="perawan" {{ old('status_pernikahan', auth()->user()?->warga?->status_pernikahan) == 'perawan' ? 'selected' : '' }}>Perawan / Belum Kawin (Perempuan)</option>
                                        <option value="beristri" {{ old('status_pernikahan', auth()->user()?->warga?->status_pernikahan) == 'beristri' ? 'selected' : '' }}>Beristri</option>
                                        <option value="duda" {{ old('status_pernikahan', auth()->user()?->warga?->status_pernikahan) == 'duda' ? 'selected' : '' }}>Duda (Cerai Mati / Hidup)</option>
                                        <option value="janda" {{ old('status_pernikahan', auth()->user()?->warga?->status_pernikahan) == 'janda' ? 'selected' : '' }}>Janda (Cerai Mati / Hidup)</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Istri / Suami Terdahulu (Jika Duda/Janda)</label>
                                    <input type="text" name="nama_istri_suami_terdahulu" value="{{ old('nama_istri_suami_terdahulu', auth()->user()?->warga?->nama_istri_suami_terdahulu) }}" placeholder="Tulis nama mantan suami/istri jika berstatus duda/janda..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 focus:ring-2 focus:ring-sky-100 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Domisili <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat" value="{{ old('alamat', auth()->user()?->warga?->alamat) }}" placeholder="Alamat lengkap sesuai KTP..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 focus:ring-2 focus:ring-sky-100 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- B. Data Ayah Kandung -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <h5 class="font-extrabold text-sm text-slate-900 mb-3.5 flex items-center gap-2 pb-2.5 border-b border-slate-200" style="color: #0f172a !important;">
                                <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs"><i class="fa-solid fa-user-tie"></i></span> Data Ayah Kandung
                            </h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lengkap & Alias Ayah <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_ayah" value="{{ old('nama_ayah', auth()->user()?->warga?->nama_ayah) }}" placeholder="Nama lengkap ayah kandung..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK Ayah (16 Digit)</label>
                                    <input type="text" name="nik_ayah" maxlength="16" value="{{ old('nik_ayah', auth()->user()?->warga?->nik_ayah) }}" placeholder="NIK ayah..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir Ayah</label>
                                    <input type="text" name="tempat_lahir_ayah" value="{{ old('tempat_lahir_ayah', $authWarga?->tempat_lahir_ayah ?? '') }}" placeholder="Kota lahir..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir Ayah</label>
                                    <input type="date" name="tanggal_lahir_ayah" value="{{ old('tanggal_lahir_ayah', $authWarga?->tanggal_lahir_ayah ? \Carbon\Carbon::parse($authWarga->tanggal_lahir_ayah)->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Kewarganegaraan Ayah <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="kewarganegaraan_ayah" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="WNI" {{ old('kewarganegaraan_ayah', $authWarga?->kewarganegaraan_ayah ?? 'WNI') == 'WNI' ? 'selected' : '' }}>WNI (Warga Negara Indonesia)</option>
                                        <option value="WNA" {{ old('kewarganegaraan_ayah', $authWarga?->kewarganegaraan_ayah) == 'WNA' ? 'selected' : '' }}>WNA (Warga Negara Asing)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Agama Ayah <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="agama_ayah" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="Islam" {{ old('agama_ayah', $authWarga?->agama_ayah ?? 'Islam') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                        <option value="Kristen" {{ old('agama_ayah', $authWarga?->agama_ayah) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                        <option value="Katolik" {{ old('agama_ayah', $authWarga?->agama_ayah) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                        <option value="Hindu" {{ old('agama_ayah', $authWarga?->agama_ayah) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                        <option value="Buddha" {{ old('agama_ayah', $authWarga?->agama_ayah) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                        <option value="Khonghucu" {{ old('agama_ayah', $authWarga?->agama_ayah) == 'Khonghucu' ? 'selected' : '' }}>Khonghucu</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan Ayah</label>
                                    <input type="text" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah', $authWarga?->pekerjaan_ayah) }}" placeholder="Pekerjaan ayah..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Ayah</label>
                                    <input type="text" name="alamat_ayah" value="{{ old('alamat_ayah', $authWarga?->alamat_ayah ?? $authWarga?->alamat) }}" placeholder="Alamat tinggal ayah..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- C. Data Ibu Kandung -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <h5 class="font-extrabold text-sm text-slate-900 mb-3.5 flex items-center gap-2 pb-2.5 border-b border-slate-200" style="color: #0f172a !important;">
                                <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs"><i class="fa-solid fa-person-dress"></i></span> Data Ibu Kandung
                            </h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lengkap & Alias Ibu <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_ibu" value="{{ old('nama_ibu', auth()->user()?->warga?->nama_ibu) }}" placeholder="Nama lengkap ibu kandung..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK Ibu (16 Digit)</label>
                                    <input type="text" name="nik_ibu" maxlength="16" value="{{ old('nik_ibu', auth()->user()?->warga?->nik_ibu) }}" placeholder="NIK ibu..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir Ibu</label>
                                    <input type="text" name="tempat_lahir_ibu" value="{{ old('tempat_lahir_ibu', $authWarga?->tempat_lahir_ibu ?? '') }}" placeholder="Kota lahir..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir Ibu</label>
                                    <input type="date" name="tanggal_lahir_ibu" value="{{ old('tanggal_lahir_ibu', $authWarga?->tanggal_lahir_ibu ? \Carbon\Carbon::parse($authWarga->tanggal_lahir_ibu)->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Kewarganegaraan Ibu <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="kewarganegaraan_ibu" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="WNI" {{ old('kewarganegaraan_ibu', $authWarga?->kewarganegaraan_ibu ?? 'WNI') == 'WNI' ? 'selected' : '' }}>WNI (Warga Negara Indonesia)</option>
                                        <option value="WNA" {{ old('kewarganegaraan_ibu', $authWarga?->kewarganegaraan_ibu) == 'WNA' ? 'selected' : '' }}>WNA (Warga Negara Asing)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Agama Ibu <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="agama_ibu" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="Islam" {{ old('agama_ibu', $authWarga?->agama_ibu ?? 'Islam') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                        <option value="Kristen" {{ old('agama_ibu', $authWarga?->agama_ibu) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                        <option value="Katolik" {{ old('agama_ibu', $authWarga?->agama_ibu) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                        <option value="Hindu" {{ old('agama_ibu', $authWarga?->agama_ibu) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                        <option value="Buddha" {{ old('agama_ibu', $authWarga?->agama_ibu) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                        <option value="Khonghucu" {{ old('agama_ibu', $authWarga?->agama_ibu) == 'Khonghucu' ? 'selected' : '' }}>Khonghucu</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan Ibu</label>
                                    <input type="text" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu', $authWarga?->pekerjaan_ibu) }}" placeholder="Pekerjaan ibu..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Ibu</label>
                                    <input type="text" name="alamat_ibu" value="{{ old('alamat_ibu', $authWarga?->alamat_ibu ?? $authWarga?->alamat) }}" placeholder="Alamat tinggal ibu..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- ========================================================================= --}}
                    {{-- 2. SUBFORMULIR KHUSUS MODEL N2 (KEHENDAK NIKAH KUA - SESUAI FOTO 3)        --}}
                    {{-- ========================================================================= --}}
                    <div id="subform-n2" class="subform-block space-y-6 hidden">
                        
                        <!-- Calon Suami -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <h5 class="font-extrabold text-sm text-slate-900 mb-3.5 flex items-center gap-2 pb-2.5 border-b border-slate-200" style="color: #0f172a !important;">
                                <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs"><i class="fa-solid fa-person"></i></span> Data Calon Suami
                            </h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Calon Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_suami" value="{{ old('nama_suami', $isMale ? ($authWarga?->nama ?? $authUser?->nama) : '') }}" placeholder="Nama calon suami..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK Calon Suami (16 Digit) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nik_suami" maxlength="16" value="{{ old('nik_suami', $isMale ? $authWarga?->nik : '') }}" placeholder="16 digit NIK..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir_suami" value="{{ old('tempat_lahir_suami', $isMale ? ($authWarga?->tempat_lahir ?? '') : '') }}" placeholder="Tempat lahir..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir_suami" value="{{ old('tanggal_lahir_suami', $isMale ? ($authWarga?->tanggal_lahir ? \Carbon\Carbon::parse($authWarga->tanggal_lahir)->format('Y-m-d') : '') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan_suami" value="{{ old('pekerjaan_suami', $isMale ? $authWarga?->pekerjaan : '') }}" placeholder="Pekerjaan..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Tinggal Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat_suami" value="{{ old('alamat_suami', $isMale ? $authWarga?->alamat : '') }}" placeholder="Alamat domisili suami..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Calon Istri -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <h5 class="font-extrabold text-sm text-slate-900 mb-3.5 flex items-center gap-2 pb-2.5 border-b border-slate-200" style="color: #0f172a !important;">
                                <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs"><i class="fa-solid fa-person-dress"></i></span> Data Calon Istri
                            </h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Calon Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_istri" value="{{ old('nama_istri', $isFemale ? ($authWarga?->nama ?? $authUser?->nama) : '') }}" placeholder="Nama calon istri..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK Calon Istri (16 Digit) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nik_istri" maxlength="16" value="{{ old('nik_istri', $isFemale ? $authWarga?->nik : '') }}" placeholder="16 digit NIK..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir_istri" value="{{ old('tempat_lahir_istri', $isFemale ? ($authWarga?->tempat_lahir ?? '') : '') }}" placeholder="Tempat lahir..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir_istri" value="{{ old('tanggal_lahir_istri', $isFemale ? ($authWarga?->tanggal_lahir ? \Carbon\Carbon::parse($authWarga->tanggal_lahir)->format('Y-m-d') : '') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan_istri" value="{{ old('pekerjaan_istri', $isFemale ? $authWarga?->pekerjaan : '') }}" placeholder="Pekerjaan..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Tinggal Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat_istri" value="{{ old('alamat_istri', $isFemale ? $authWarga?->alamat : '') }}" placeholder="Alamat domisili istri..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Jadwal & Lokasi Akad Nikah -->
                        <div class="p-5 rounded-2xl bg-sky-50/80 border border-sky-300 shadow-2xs">
                            <h5 class="font-extrabold text-sm text-sky-950 mb-3.5 flex items-center gap-2 pb-2.5 border-b border-sky-200" style="color: #082f49 !important;">
                                <span class="w-6 h-6 rounded-lg bg-sky-200 text-sky-800 flex items-center justify-center text-xs"><i class="fa-solid fa-calendar-days"></i></span> Rencana Jadwal & Lokasi Akad Nikah (KUA Mallusetasi)
                            </h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Hari / Tanggal / Jam Akad <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="hari_tgl_akad" value="{{ old('hari_tgl_akad') }}" placeholder="Contoh: Minggu, 15 November 2026 pukul 09.00 WITA" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat / Lokasi Akad Nikah <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_akad" value="{{ old('tempat_akad') }}" placeholder="Contoh: Masjid Taqwa Palanro / Balai Nikah KUA Mallusetasi" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Unggah Berkas Persyaratan Permohonan Kehendak Nikah (Model N2) -->
                        <div class="p-5 rounded-2xl bg-emerald-50/80 border border-emerald-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 mb-3.5 pb-2.5 border-b border-emerald-200">
                                <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-sm font-bold shadow-2xs">
                                    <i class="fa-solid fa-folder-open"></i>
                                </div>
                                <div>
                                    <h5 class="font-extrabold text-sm text-emerald-950" style="color: #064e3b !important;">Unggah Berkas Lampiran Persyaratan Model N2</h5>
                                    <p class="text-[11px] text-emerald-800 font-medium">Lampirkan berkas fisik resmi sesuai checklist permohonan ke KUA Mallusetasi (Format: PDF, JPG, PNG maks. 5MB)</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <!-- 1. Akta Kelahiran -->
                                <div class="p-3.5 bg-white rounded-xl border-2 border-slate-300 shadow-2xs">
                                    <label class="block font-extrabold text-slate-900 mb-0.5" style="color: #0f172a !important;">
                                        <i class="fa-solid fa-id-card text-sky-600 mr-1"></i> 1. Akta Kelahiran <span class="text-rose-600 font-bold">*</span>
                                    </label>
                                    <p class="text-[11px] text-slate-600 font-medium mb-2">Scan/foto Akta Kelahiran calon mempelai</p>
                                    <input type="file" name="berkas_akta_kelahiran" accept=".pdf,.jpg,.jpeg,.png" required
                                        onchange="previewDokumenUpload(this, 'preview-berkas-akta')"
                                        class="block w-full text-xs text-slate-700 font-medium file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 cursor-pointer">
                                    <div id="preview-berkas-akta" class="hidden mt-2.5"></div>
                                </div>

                                <!-- 2. Pas Foto 2x3 Tiga Lembar Berlatar Biru -->
                                <div class="p-3.5 bg-white rounded-xl border-2 border-slate-300 shadow-2xs">
                                    <label class="block font-extrabold text-slate-900 mb-0.5" style="color: #0f172a !important;">
                                        <i class="fa-solid fa-image text-sky-600 mr-1"></i> 2. Pas Foto 2x3 Latar Biru (3 Lembar) <span class="text-rose-600 font-bold">*</span>
                                    </label>
                                    <p class="text-[11px] text-slate-600 font-medium mb-2">Pas foto formal calon pengantin ukuran 2x3 berlatar biru</p>
                                    <input type="file" name="berkas_pas_foto" accept=".pdf,.jpg,.jpeg,.png" required
                                        onchange="previewDokumenUpload(this, 'preview-berkas-pas-foto')"
                                        class="block w-full text-xs text-slate-700 font-medium file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 cursor-pointer">
                                    <div id="preview-berkas-pas-foto" class="hidden mt-2.5"></div>
                                </div>

                                <!-- 3. Persetujuan Calon Mempelai (Model N4) -->
                                <div class="p-3.5 bg-white rounded-xl border-2 border-slate-300 shadow-2xs">
                                    <label class="block font-extrabold text-slate-900 mb-0.5" style="color: #0f172a !important;">
                                        <i class="fa-solid fa-handshake text-sky-600 mr-1"></i> 3. Persetujuan Calon Mempelai (Model N4) <span class="text-rose-600 font-bold">*</span>
                                    </label>
                                    <p class="text-[11px] text-slate-600 font-medium mb-2">Surat persetujuan suka rela bermaterai/ttd kedua mempelai</p>
                                    <input type="file" name="berkas_persetujuan_catin" accept=".pdf,.jpg,.jpeg,.png" required
                                        onchange="previewDokumenUpload(this, 'preview-berkas-persetujuan')"
                                        class="block w-full text-xs text-slate-700 font-medium file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 cursor-pointer">
                                    <div id="preview-berkas-persetujuan" class="hidden mt-2.5"></div>
                                </div>

                                <!-- 4. Surat Pengantar Nikah dari Kelurahan (Model N1) -->
                                <div class="p-3.5 bg-white rounded-xl border-2 border-slate-300 shadow-2xs">
                                    <label class="block font-extrabold text-slate-900 mb-0.5" style="color: #0f172a !important;">
                                        <i class="fa-solid fa-file-signature text-sky-600 mr-1"></i> 4. Surat Pengantar Nikah Kelurahan (Model N1) <span class="text-rose-600 font-bold">*</span>
                                    </label>
                                    <p class="text-[11px] text-slate-600 font-medium mb-2">Surat pengantar nikah resmi bertandatangan dari Kantor Kelurahan Palanro</p>
                                    <input type="file" name="berkas_pengantar_kelurahan" accept=".pdf,.jpg,.jpeg,.png" required
                                        onchange="previewDokumenUpload(this, 'preview-berkas-pengantar')"
                                        class="block w-full text-xs text-slate-700 font-medium file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 cursor-pointer">
                                    <div id="preview-berkas-pengantar" class="hidden mt-2.5"></div>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- ========================================================================= --}}
                    {{-- 3. SUBFORMULIR KHUSUS MODEL N4 (PERSETUJUAN CATIN - SESUAI FOTO 1)         --}}
                    {{-- ========================================================================= --}}
                    <div id="subform-n4" class="subform-block space-y-6 hidden">
                        
                        <!-- A. Calon Suami -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <h5 class="font-extrabold text-sm text-slate-900 mb-3.5 flex items-center gap-2 pb-2.5 border-b border-slate-200" style="color: #0f172a !important;">
                                <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs"><i class="fa-solid fa-person"></i></span> A. Calon Suami
                            </h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lengkap & Alias <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_suami" value="{{ old('nama_suami', $isMale ? ($authWarga?->nama ?? $authUser?->nama) : '') }}" placeholder="Nama calon suami..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Bin (Nama Ayah) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="bin_suami" value="{{ old('bin_suami', $isMale ? ($authWarga?->binti ?? $authWarga?->nama_ayah) : '') }}" placeholder="Nama ayah calon suami..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nomor Induk Kependudukan (NIK) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nik_suami" maxlength="16" value="{{ old('nik_suami', $isMale ? $authWarga?->nik : '') }}" placeholder="16 digit NIK..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir_suami" value="{{ old('tempat_lahir_suami', $isMale ? ($authWarga?->tempat_lahir ?? '') : '') }}" placeholder="Tempat lahir..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir_suami" value="{{ old('tanggal_lahir_suami', $isMale ? ($authWarga?->tanggal_lahir ? \Carbon\Carbon::parse($authWarga->tanggal_lahir)->format('Y-m-d') : '') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan_suami" value="{{ old('pekerjaan_suami', $isMale ? $authWarga?->pekerjaan : '') }}" placeholder="Pekerjaan..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Tinggal Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat_suami" value="{{ old('alamat_suami', $isMale ? $authWarga?->alamat : '') }}" placeholder="Alamat lengkap..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- B. Calon Istri -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <h5 class="font-extrabold text-sm text-slate-900 mb-3.5 flex items-center gap-2 pb-2.5 border-b border-slate-200" style="color: #0f172a !important;">
                                <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs"><i class="fa-solid fa-person-dress"></i></span> B. Calon Istri
                            </h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lengkap & Alias <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_istri" value="{{ old('nama_istri', $isFemale ? ($authWarga?->nama ?? $authUser?->nama) : '') }}" placeholder="Nama calon istri..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Binti (Nama Ayah) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="binti_istri" value="{{ old('binti_istri', $isFemale ? ($authWarga?->binti ?? $authWarga?->nama_ayah) : '') }}" placeholder="Nama ayah calon istri..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nomor Induk Kependudukan (NIK) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nik_istri" maxlength="16" value="{{ old('nik_istri', $isFemale ? $authWarga?->nik : '') }}" placeholder="16 digit NIK..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir_istri" value="{{ old('tempat_lahir_istri', $isFemale ? ($authWarga?->tempat_lahir ?? '') : '') }}" placeholder="Tempat lahir..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir_istri" value="{{ old('tanggal_lahir_istri', $isFemale ? ($authWarga?->tanggal_lahir ? \Carbon\Carbon::parse($authWarga->tanggal_lahir)->format('Y-m-d') : '') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan_istri" value="{{ old('pekerjaan_istri', $isFemale ? $authWarga?->pekerjaan : '') }}" placeholder="Pekerjaan..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Tinggal Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat_istri" value="{{ old('alamat_istri', $isFemale ? $authWarga?->alamat : '') }}" placeholder="Alamat lengkap..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- ========================================================================= --}}
                    {{-- 4. SUBFORMULIR KHUSUS MODEL N5 (IZIN ORANG TUA - SESUAI FOTO RESMI DIRJEN) --}}
                    {{-- ========================================================================= --}}
                    <div id="subform-n5" class="subform-block space-y-6 hidden">
                        
                        <!-- 1. Ayah Kandung -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <h5 class="font-extrabold text-sm text-slate-900 mb-3.5 flex items-center gap-2 pb-2.5 border-b border-slate-200" style="color: #0f172a !important;">
                                <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-bold">1</span> 1. Data Ayah Kandung / Wali / Pengampu
                            </h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">1. Nama Lengkap & Alias Ayah <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_ayah" value="{{ old('nama_ayah', $authWarga?->nama_ayah) }}" placeholder="Nama lengkap ayah kandung..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Bin (Nama Ayah dari Ayah)</label>
                                    <input type="text" name="bin_ayah" value="{{ old('bin_ayah', $authWarga?->bin_ayah) }}" placeholder="Nama kakek / bin ayah..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">2. Nomor Induk Kependudukan (NIK 16 Digit) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nik_ayah" maxlength="16" value="{{ old('nik_ayah', $authWarga?->nik_ayah) }}" placeholder="16 digit NIK ayah..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">3. Tempat Lahir Ayah <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir_ayah" value="{{ old('tempat_lahir_ayah', $authWarga?->tempat_lahir_ayah ?? '') }}" placeholder="Kota/kabupaten lahir..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir Ayah <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir_ayah" value="{{ old('tanggal_lahir_ayah', $authWarga?->tanggal_lahir_ayah ? \Carbon\Carbon::parse($authWarga->tanggal_lahir_ayah)->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">4. Kewarganegaraan Ayah <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="kewarganegaraan_ayah" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="WNI" {{ old('kewarganegaraan_ayah', $authWarga?->kewarganegaraan_ayah ?? 'WNI') == 'WNI' ? 'selected' : '' }}>WNI (Warga Negara Indonesia)</option>
                                        <option value="WNA" {{ old('kewarganegaraan_ayah', $authWarga?->kewarganegaraan_ayah ?? 'WNI') == 'WNA' ? 'selected' : '' }}>WNA (Warga Negara Asing)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">5. Agama Ayah <span class="text-rose-600 font-bold">*</span></label>
                                    @php $selectedAgamaAyah = strtoupper(old('agama_ayah', $authWarga?->agama_ayah ?? 'ISLAM')); @endphp
                                    <select name="agama_ayah" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="ISLAM" {{ $selectedAgamaAyah == 'ISLAM' ? 'selected' : '' }}>ISLAM</option>
                                        <option value="KRISTEN" {{ $selectedAgamaAyah == 'KRISTEN' ? 'selected' : '' }}>KRISTEN</option>
                                        <option value="KATOLIK" {{ $selectedAgamaAyah == 'KATOLIK' ? 'selected' : '' }}>KATOLIK</option>
                                        <option value="HINDU" {{ $selectedAgamaAyah == 'HINDU' ? 'selected' : '' }}>HINDU</option>
                                        <option value="BUDDHA" {{ $selectedAgamaAyah == 'BUDDHA' ? 'selected' : '' }}>BUDDHA</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">6. Pekerjaan Ayah <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah', $authWarga?->pekerjaan_ayah) }}" placeholder="Contoh: Petani / Pekebun, Wiraswasta..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">7. Alamat Tempat Tinggal Ayah <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat_ayah" value="{{ old('alamat_ayah', $authWarga?->alamat_ayah) }}" placeholder="Alamat lengkap sesuai KTP..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- A. Ibu Kandung -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <h5 class="font-extrabold text-sm text-slate-900 mb-3.5 flex items-center gap-2 pb-2.5 border-b border-slate-200" style="color: #0f172a !important;">
                                <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-bold">A</span> A. Data Ibu Kandung / Wali / Pengampu
                            </h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">1. Nama Lengkap & Alias Ibu <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_ibu" value="{{ old('nama_ibu', $authWarga?->nama_ibu) }}" placeholder="Nama lengkap ibu kandung..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">2. Binti (Nama Ayah dari Ibu)</label>
                                    <input type="text" name="binti_ibu" value="{{ old('binti_ibu', $authWarga?->binti_ibu) }}" placeholder="Nama ayah dari ibu kandung..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">3. Nomor Induk Kependudukan (NIK 16 Digit) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nik_ibu" maxlength="16" value="{{ old('nik_ibu', $authWarga?->nik_ibu) }}" placeholder="16 digit NIK ibu..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">4. Tempat Lahir Ibu <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir_ibu" value="{{ old('tempat_lahir_ibu', $authWarga?->tempat_lahir_ibu ?? '') }}" placeholder="Kota/kabupaten lahir..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir Ibu <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir_ibu" value="{{ old('tanggal_lahir_ibu', $authWarga?->tanggal_lahir_ibu ? \Carbon\Carbon::parse($authWarga->tanggal_lahir_ibu)->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Kewarganegaraan Ibu <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="kewarganegaraan_ibu" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="WNI" {{ old('kewarganegaraan_ibu', 'WNI') == 'WNI' ? 'selected' : '' }}>WNI (Warga Negara Indonesia)</option>
                                        <option value="WNA" {{ old('kewarganegaraan_ibu') == 'WNA' ? 'selected' : '' }}>WNA (Warga Negara Asing)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">5. Agama Ibu <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="agama_ibu" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="ISLAM" {{ old('agama_ibu', 'ISLAM') == 'ISLAM' ? 'selected' : '' }}>ISLAM</option>
                                        <option value="KRISTEN" {{ old('agama_ibu') == 'KRISTEN' ? 'selected' : '' }}>KRISTEN</option>
                                        <option value="KATOLIK" {{ old('agama_ibu') == 'KATOLIK' ? 'selected' : '' }}>KATOLIK</option>
                                        <option value="HINDU" {{ old('agama_ibu') == 'HINDU' ? 'selected' : '' }}>HINDU</option>
                                        <option value="BUDDHA" {{ old('agama_ibu') == 'BUDDHA' ? 'selected' : '' }}>BUDDHA</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">6. Pekerjaan Ibu <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu', $authWarga?->pekerjaan_ibu) }}" placeholder="Contoh: Mengurus Rumah Tangga, PNS..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">7. Alamat Tempat Tinggal Ibu <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat_ibu" value="{{ old('alamat_ibu', $authWarga?->alamat_ibu) }}" placeholder="Alamat lengkap sesuai KTP..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Middle: Anak Kandung yang Diberikan Izin -->
                        <div class="p-5 rounded-2xl bg-sky-50/80 border border-sky-300 shadow-2xs">
                            <div class="mb-3.5 pb-2.5 border-b border-sky-200">
                                <h5 class="font-extrabold text-sm text-sky-950 flex items-center gap-2" style="color: #082f49 !important;">
                                    <span class="w-6 h-6 rounded-lg bg-sky-200 text-sky-800 flex items-center justify-center text-xs font-bold"><i class="fa-solid fa-children"></i></span> Adalah Ayah dan Ibu Kandung / Wali / Pengampu Dari :
                                </h5>
                                <p class="text-[11px] text-sky-800 font-semibold mt-0.5">Isikan identitas anak kandung yang diberikan izin untuk menikah</p>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">1. Nama Lengkap & Alias Anak <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_anak" value="{{ old('nama_anak', $authWarga?->nama ?? $authUser?->nama) }}" placeholder="Nama lengkap anak..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">2. Binti / Bin Anak <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="bin_binti_anak" value="{{ old('bin_binti_anak', $authWarga?->binti ?? $authWarga?->nama_ayah) }}" placeholder="Nama ayah kandung anak..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">3. Nomor Induk Kependudukan (NIK 16 Digit) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nik_anak" maxlength="16" value="{{ old('nik_anak', $authWarga?->nik) }}" placeholder="16 digit NIK anak..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">4. Tempat Lahir Anak <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir_anak" value="{{ old('tempat_lahir_anak', $authWarga?->tempat_lahir ?? '') }}" placeholder="Kota/kabupaten lahir anak..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir Anak <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir_anak" value="{{ old('tanggal_lahir_anak', $authWarga?->tanggal_lahir ? \Carbon\Carbon::parse($authWarga->tanggal_lahir)->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">5. Kewarganegaraan Anak <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="kewarganegaraan_anak" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="WNI" {{ old('kewarganegaraan_anak', 'WNI') == 'WNI' ? 'selected' : '' }}>WNI (Warga Negara Indonesia)</option>
                                        <option value="WNA" {{ old('kewarganegaraan_anak') == 'WNA' ? 'selected' : '' }}>WNA (Warga Negara Asing)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">6. Agama Anak <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="agama_anak" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="ISLAM" {{ old('agama_anak', 'ISLAM') == 'ISLAM' ? 'selected' : '' }}>ISLAM</option>
                                        <option value="KRISTEN" {{ old('agama_anak') == 'KRISTEN' ? 'selected' : '' }}>KRISTEN</option>
                                        <option value="KATOLIK" {{ old('agama_anak') == 'KATOLIK' ? 'selected' : '' }}>KATOLIK</option>
                                        <option value="HINDU" {{ old('agama_anak') == 'HINDU' ? 'selected' : '' }}>HINDU</option>
                                        <option value="BUDDHA" {{ old('agama_anak') == 'BUDDHA' ? 'selected' : '' }}>BUDDHA</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">7. Pekerjaan Anak <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan_anak" value="{{ old('pekerjaan_anak', $authWarga?->pekerjaan) }}" placeholder="Contoh: Wiraswasta, Karyawan Swasta, Mahasiswa..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">8. Alamat Tempat Tinggal Anak <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat_anak" value="{{ old('alamat_anak', $authWarga?->alamat) }}" placeholder="Alamat lengkap tempat tinggal anak..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Next: Calon Pasangan yang Diberi Izin Nikah -->
                        <div class="p-5 rounded-2xl bg-emerald-50/80 border border-emerald-300 shadow-2xs">
                            <div class="mb-3.5 pb-2.5 border-b border-emerald-200">
                                <h5 class="font-extrabold text-sm text-emerald-950 flex items-center gap-2" style="color: #064e3b !important;">
                                    <span class="w-6 h-6 rounded-lg bg-emerald-200 text-emerald-800 flex items-center justify-center text-xs font-bold"><i class="fa-solid fa-heart"></i></span> Memberikan Izin Kepada Anak Kami Untuk Melakukan Pernikahan Dengan :
                                </h5>
                                <p class="text-[11px] text-emerald-800 font-semibold mt-0.5">Isikan identitas calon pasangan (suami/istri) yang disetujui</p>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">1. Nama Lengkap & Alias Calon Pasangan <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_pasangan" value="{{ old('nama_pasangan') }}" placeholder="Nama calon pasangan..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Bin / Binti Pasangan</label>
                                    <input type="text" name="binti_pasangan" value="{{ old('binti_pasangan') }}" placeholder="Nama ayah calon pasangan..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">2. Nomor Induk Kependudukan (NIK 16 Digit) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nik_pasangan" maxlength="16" value="{{ old('nik_pasangan') }}" placeholder="16 digit NIK calon pasangan..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">3. Tempat Lahir Calon Pasangan <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir_pasangan" value="{{ old('tempat_lahir_pasangan') }}" placeholder="Kota/kabupaten lahir..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir Calon Pasangan <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir_pasangan" value="{{ old('tanggal_lahir_pasangan') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">4. Kewarganegaraan Pasangan <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="kewarganegaraan_pasangan" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="WNI" {{ old('kewarganegaraan_pasangan', 'WNI') == 'WNI' ? 'selected' : '' }}>WNI (Warga Negara Indonesia)</option>
                                        <option value="WNA" {{ old('kewarganegaraan_pasangan') == 'WNA' ? 'selected' : '' }}>WNA (Warga Negara Asing)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">5. Agama Calon Pasangan <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="agama_pasangan" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="ISLAM" {{ old('agama_pasangan', 'ISLAM') == 'ISLAM' ? 'selected' : '' }}>ISLAM</option>
                                        <option value="KRISTEN" {{ old('agama_pasangan') == 'KRISTEN' ? 'selected' : '' }}>KRISTEN</option>
                                        <option value="KATOLIK" {{ old('agama_pasangan') == 'KATOLIK' ? 'selected' : '' }}>KATOLIK</option>
                                        <option value="HINDU" {{ old('agama_pasangan') == 'HINDU' ? 'selected' : '' }}>HINDU</option>
                                        <option value="BUDDHA" {{ old('agama_pasangan') == 'BUDDHA' ? 'selected' : '' }}>BUDDHA</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">6. Pekerjaan Calon Pasangan <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan_pasangan" value="{{ old('pekerjaan_pasangan') }}" placeholder="Contoh: Wiraswasta, Mahasiswa, PNS..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">7. Alamat Tempat Tinggal Calon Pasangan <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat_pasangan" value="{{ old('alamat_pasangan') }}" placeholder="Alamat domisili lengkap calon pasangan..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- ========================================================================= --}}
                    {{-- 5. SUBFORMULIR KHUSUS CATIN SEHAT (PUSKESMAS PALANRO - SESUAI FOTO 2)      --}}
                    {{-- ========================================================================= --}}
                    <div id="subform-catin" class="subform-block space-y-6 hidden">
                        
                        <!-- A. Calon Istri -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <h5 class="font-extrabold text-sm text-slate-900 mb-3.5 flex items-center gap-2 pb-2.5 border-b border-slate-200" style="color: #0f172a !important;">
                                <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-bold"><i class="fa-solid fa-person-dress"></i></span> A. Calon Istri
                            </h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Calon Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_istri" value="{{ old('nama_istri', $isFemale ? ($authWarga?->nama ?? $authUser?->nama) : '') }}" placeholder="Contoh: DWI SEPTIANINGSI A.WIJANAKI" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK Calon Istri (Opsional)</label>
                                    <input type="text" name="nik_istri" maxlength="16" value="{{ old('nik_istri', $isFemale ? $authWarga?->nik : '') }}" placeholder="16 digit NIK..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir_istri" value="{{ old('tempat_lahir_istri', $isFemale ? ($authWarga?->tempat_lahir ?? '') : '') }}" placeholder="Contoh: PALANRO" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir_istri" value="{{ old('tanggal_lahir_istri', $isFemale ? ($authWarga?->tanggal_lahir ? \Carbon\Carbon::parse($authWarga->tanggal_lahir)->format('Y-m-d') : '') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan_istri" value="{{ old('pekerjaan_istri', $isFemale ? $authWarga?->pekerjaan : '') }}" placeholder="Contoh: MAHASISWA, WIRASWASTA..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Lengkap Istri <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat_istri" value="{{ old('alamat_istri', $isFemale ? $authWarga?->alamat : '') }}" placeholder="Contoh: PEKKAE, KEL. PALANRO KEC. MALLUSETASI" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- B. Calon Suami -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <h5 class="font-extrabold text-sm text-slate-900 mb-3.5 flex items-center gap-2 pb-2.5 border-b border-slate-200" style="color: #0f172a !important;">
                                <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-bold"><i class="fa-solid fa-person"></i></span> B. Calon Suami
                            </h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Calon Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_suami" value="{{ old('nama_suami', $isMale ? ($authWarga?->nama ?? $authUser?->nama) : '') }}" placeholder="Contoh: FERRY" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK Calon Suami (Opsional)</label>
                                    <input type="text" name="nik_suami" maxlength="16" value="{{ old('nik_suami', $isMale ? $authWarga?->nik : '') }}" placeholder="16 digit NIK..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir_suami" value="{{ old('tempat_lahir_suami', $isMale ? ($authWarga?->tempat_lahir ?? '') : '') }}" placeholder="Contoh: MALALA" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir_suami" value="{{ old('tanggal_lahir_suami', $isMale ? ($authWarga?->tanggal_lahir ? \Carbon\Carbon::parse($authWarga->tanggal_lahir)->format('Y-m-d') : '') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan_suami" value="{{ old('pekerjaan_suami', $isMale ? $authWarga?->pekerjaan : '') }}" placeholder="Contoh: MAHASISWA, WIRASWASTA..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Lengkap Suami <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat_suami" value="{{ old('alamat_suami', $isMale ? $authWarga?->alamat : '') }}" placeholder="Contoh: DESA MALALA, KABUPATEN TOLITOLI" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- ========================================================================= --}}
                    {{-- 6. SUBFORMULIR KHUSUS SURAT KETERANGAN USAHA (SKU - SESUAI FOTO RESMI 5)   --}}
                    {{-- ========================================================================= --}}
                    <div id="subform-sku" class="subform-block space-y-6 hidden">
                        <!-- Pilihan Format Varian SKU -->
                        <div class="p-5 rounded-2xl bg-emerald-50/80 border border-emerald-300 shadow-2xs">
                            <h4 class="font-extrabold text-sm text-emerald-950 mb-2 flex items-center gap-2" style="color: #064e3b !important;">
                                <i class="fa-solid fa-sliders text-emerald-600"></i> Pilih Format Surat Keterangan Usaha (SKU)
                            </h4>
                            <p class="text-[11px] text-emerald-800 mb-3 font-semibold">
                                Tersedia 2 pilihan layanan: <strong>1. Surat Keterangan Usaha (SKU)</strong> (Untuk Bank, KUR, atau Bantuan Modal) dan <strong>2. Bantuan Izin Usaha (NIB)</strong> (Pendampingan pendaftaran izin usaha resmi).
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                <label id="label-subformat-sku-offline" class="flex flex-col justify-between p-3.5 rounded-xl border-2 border-emerald-500 bg-white cursor-pointer hover:border-emerald-600 transition shadow-2xs">
                                    <div class="flex items-start gap-2.5">
                                        <input type="radio" name="sku_subformat" value="offline" onchange="toggleSkuSubformat(this.value)" {{ old('sku_subformat', 'offline') === 'offline' ? 'checked' : '' }} class="mt-0.5 text-emerald-600 focus:ring-emerald-500">
                                        <div>
                                            <span class="font-extrabold text-slate-900 block flex items-center gap-1.5">
                                                <i class="fa-solid fa-file-lines text-emerald-600"></i> 1. SKU (Surat Keterangan Usaha)
                                            </span>
                                            <span class="text-[11px] text-slate-600 block mt-0.5 leading-relaxed">Surat resmi kelurahan untuk keperluan pengajuan pinjaman bank (KUR), bantuan usaha, dll.</span>
                                        </div>
                                    </div>
                                    <div class="mt-3 pt-2 border-t border-emerald-100 flex items-center justify-between">
                                        <a href="{{ route('layanan.preview_template', 'sku') }}?sub=offline" target="_blank" onclick="event.stopPropagation();" class="text-[11px] font-bold text-emerald-700 hover:text-emerald-900 hover:underline flex items-center gap-1">
                                            <i class="fa-solid fa-print text-emerald-600"></i> Contoh Format Cetak ↗
                                        </a>
                                        <span class="text-[10px] bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded-full">Bank / KUR</span>
                                    </div>
                                </label>
                                <label id="label-subformat-sku-online" class="flex flex-col justify-between p-3.5 rounded-xl border-2 border-slate-200 bg-white cursor-pointer hover:border-sky-500 transition">
                                    <div class="flex items-start gap-2.5">
                                        <input type="radio" name="sku_subformat" value="online" onchange="toggleSkuSubformat(this.value)" {{ old('sku_subformat') === 'online' ? 'checked' : '' }} class="mt-0.5 text-sky-600 focus:ring-sky-500">
                                        <div>
                                            <span class="font-bold text-slate-800 block flex items-center gap-1.5">
                                                <i class="fa-solid fa-laptop-code text-sky-600"></i> 2. Bantuan Izin Usaha (NIB)
                                            </span>
                                            <span class="text-[11px] text-slate-500 block mt-0.5 leading-relaxed">Formulir bantuan bagi usaha mikro/kecil untuk mendapatkan Nomor Induk Berusaha resmi.</span>
                                        </div>
                                    </div>
                                    <div class="mt-3 pt-2 border-t border-sky-100 flex items-center justify-between">
                                        <a href="{{ route('layanan.preview_template', 'sku') }}?sub=online" target="_blank" onclick="event.stopPropagation();" class="text-[11px] font-bold text-sky-700 hover:text-sky-900 hover:underline flex items-center gap-1">
                                            <i class="fa-solid fa-print text-sky-600"></i> Contoh Formulir Izin Usaha ↗
                                        </a>
                                        <span class="text-[10px] bg-sky-100 text-sky-800 font-bold px-2 py-0.5 rounded-full">Izin Usaha NIB</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- BLOK SKU OFFLINE (KONVENSIONAL) -->
                        <div id="blok-sku-offline" class="space-y-6">
                            <!-- Data Identitas Pemilik Usaha -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-emerald-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-user"></i></span>
                                <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">1. Identitas Pemilik Usaha</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lengkap Pemilik <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama" value="{{ old('nama', $authWarga?->nama ?? $authUser?->nama) }}" placeholder="Contoh: SUMARNI" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nomor Induk Kependudukan (NIK 16 Digit) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nik" maxlength="16" value="{{ old('nik', $authWarga?->nik) }}" placeholder="Contoh: 7311054107740023" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $authWarga?->tempat_lahir ?? '') }}" placeholder="Contoh: MOJONG" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $authWarga?->tanggal_lahir ? \Carbon\Carbon::parse($authWarga->tanggal_lahir)->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan Pemilik <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $authWarga?->pekerjaan ?? '') }}" placeholder="Contoh: MRT / Wiraswasta" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIP (Nomor Induk Pegawai) <span class="text-slate-500 font-normal text-[11px]">(opsional / jika ada)</span></label>
                                    <input type="text" name="nip" value="{{ old('nip') }}" placeholder="Contoh: 19800416 200901 2 004" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Jabatan Pemilik <span class="text-slate-500 font-normal text-[11px]">(opsional / jika ada)</span></label>
                                    <input type="text" name="jabatan" value="{{ old('jabatan') }}" placeholder="Contoh: Pemilik Usaha / Pengelola..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat KTP Pemilik <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat" value="{{ old('alamat', $authWarga?->alamat ?? '') }}" placeholder="Alamat sesuai KTP..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Data Rincian Usaha -->
                        <div class="p-5 rounded-2xl bg-emerald-50/80 border border-emerald-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-emerald-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-emerald-700 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-shop"></i></span>
                                <div>
                                    <h4 class="font-extrabold text-sm text-emerald-950" style="color: #064e3b !important;">2. Rincian Usaha Warga di Palanro</h4>
                                    <p class="text-[11px] text-emerald-800 font-medium">Data usaha yang akan tercantum dalam naskah surat resmi</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama / Bidang Jenis Usaha <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="jenis_usaha" value="{{ old('jenis_usaha') }}" placeholder="Contoh: JUAL MINUMAN, WARUNG KELONTONG..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-emerald-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Keperluan Pengajuan Surat</label>
                                    <input type="text" name="keperluan_usaha" value="{{ old('keperluan_usaha') }}" placeholder="Contoh: Administrasi KUR Bank BRI, Pengajuan Bantuan..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-emerald-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Lokasi / Alamat Lengkap Usaha <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat_usaha" value="{{ old('alamat_usaha') }}" placeholder="Contoh: PALANRO SELATAN, RT. 01, RW.02, KEL.PALANRO KEC.MALLUSETASI" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-emerald-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Data Identitas Pejabat Penandatangan -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-signature"></i></span>
                                <div>
                                    <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">3. Pejabat Penandatangan</h4>
                                    <p class="text-[11px] text-slate-600 font-medium">Data pejabat yang bertanda tangan di bawah ini pada naskah surat (Default: Lurah Palanro)</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Pejabat</label>
                                    <input type="text" name="pejabat_nama" value="{{ old('pejabat_nama', 'KHAERUL IHWAN,S.Kom.M.A.P') }}" placeholder="KHAERUL IHWAN,S.Kom.M.A.P" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">N I P Pejabat</label>
                                    <input type="text" name="pejabat_nip" value="{{ old('pejabat_nip', '19770724 200604 1 015') }}" placeholder="19770724 200604 1 015" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Jabatan Pejabat</label>
                                    <input type="text" name="pejabat_jabatan" value="{{ old('pejabat_jabatan', 'LURAH PALANRO') }}" placeholder="LURAH PALANRO" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>
                        </div>

                        <!-- BLOK SKU ONLINE (OSS & NIB) SESUAI FOTO RESMI BLANKO -->
                        <div id="blok-sku-online" class="space-y-6 hidden">
                            <!-- Pilihan Jenis Permohonan & Bentuk Perusahaan -->
                            <div class="p-5 rounded-2xl bg-emerald-50/60 border border-emerald-300 shadow-2xs">
                                <div class="flex items-center gap-2.5 pb-3 border-b border-emerald-200 mb-4">
                                    <span class="w-7 h-7 rounded-lg bg-emerald-700 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-list-check"></i></span>
                                    <div>
                                        <h4 class="font-extrabold text-sm text-emerald-950" style="color: #064e3b !important;">Jenis Permohonan & Bentuk Perusahaan</h4>
                                        <p class="text-[11px] text-emerald-800 font-medium">Berdasarkan formulir bantuan pendaftaran izin usaha perorangan</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-2" style="color: #0f172a !important;">Permohonan Untuk :</label>
                                        <div class="space-y-2">
                                            <label class="flex items-center gap-2 text-slate-800 font-semibold cursor-pointer">
                                                <input type="checkbox" name="permohonan_untuk[]" value="Penerbitan NIB" checked class="rounded text-emerald-600 focus:ring-emerald-500">
                                                <span>Penerbitan NIB (Nomor Induk Berusaha)</span>
                                            </label>
                                            <label class="flex items-center gap-2 text-slate-800 font-semibold cursor-pointer">
                                                <input type="checkbox" name="permohonan_untuk[]" value="Penerbitan Sertifikat Standar" class="rounded text-emerald-600 focus:ring-emerald-500">
                                                <span>Penerbitan Sertifikat Standar</span>
                                            </label>
                                            <label class="flex items-center gap-2 text-slate-800 font-semibold cursor-pointer">
                                                <input type="checkbox" name="permohonan_untuk[]" value="Penerbitan Izin" class="rounded text-emerald-600 focus:ring-emerald-500">
                                                <span>Penerbitan Izin</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-2" style="color: #0f172a !important;">Bentuk Perusahaan :</label>
                                        <div class="space-y-2">
                                            <label class="flex items-center gap-2 text-slate-800 font-bold cursor-pointer bg-white p-2.5 rounded-xl border border-emerald-200">
                                                <input type="radio" name="bentuk_perusahaan" value="Perseorangan" checked class="text-emerald-600 focus:ring-emerald-500">
                                                <span>Perseorangan (Usaha Mikro / Kecil Perorangan)</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- I. Data Pemohon OSS -->
                            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                    <span class="w-7 h-7 rounded-lg bg-sky-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs">I</span>
                                    <div>
                                        <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">I. Data Pemohon</h4>
                                        <p class="text-[11px] text-slate-600 font-medium">Identitas pemohon dan data akun pendaftaran izin usaha</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Pemohon <span class="text-rose-600 font-bold">*</span></label>
                                        <input type="text" name="nama" value="{{ old('nama', $authWarga?->nama ?? $authUser?->nama) }}" placeholder="Contoh: MUSLIMIN" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK Pemohon (16 Digit) <span class="text-rose-600 font-bold">*</span></label>
                                        <input type="text" name="nik" maxlength="16" value="{{ old('nik', $authWarga?->nik) }}" placeholder="Contoh: 7311041703960001" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat KTP / Domisili <span class="text-rose-600 font-bold">*</span></label>
                                        <input type="text" name="alamat" value="{{ old('alamat', $authWarga?->alamat ?? '') }}" placeholder="Contoh: JL. H. M. TAHIR DANI" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Desa / Kelurahan</label>
                                        <input type="text" name="desa_kelurahan" value="{{ old('desa_kelurahan', 'TAKKALASI') }}" placeholder="Contoh: TAKKALASI / PALANRO" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Kecamatan</label>
                                        <input type="text" name="kecamatan" value="{{ old('kecamatan', 'BALUSU') }}" placeholder="Contoh: BALUSU / MALLUSETASI" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Kabupaten / Kota</label>
                                        <input type="text" name="kabupaten_kota" value="{{ old('kabupaten_kota', 'BARRU') }}" placeholder="Contoh: BARRU" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Jabatan Pemohon</label>
                                        <input type="text" name="jabatan" value="{{ old('jabatan', 'Pemilik Usaha') }}" placeholder="Contoh: Pemilik Usaha / Penanggung Jawab" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Email Pemohon <span class="text-rose-600 font-bold">*</span></label>
                                        <input type="email" name="email_pemohon" value="{{ old('email_pemohon', $authUser?->email) }}" placeholder="Contoh: namausaha@gmail.com" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Password Email <span class="text-slate-500 font-normal text-[11px]">(untuk verifikasi link OTP OSS)</span></label>
                                        <input type="text" name="password_email" value="{{ old('password_email') }}" placeholder="Contoh: Muslimin@1234" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Akun OSS <span class="text-slate-500 font-normal text-[11px]">(opsional / jika sudah punya akun)</span></label>
                                        <input type="text" name="akun_oss" value="{{ old('akun_oss') }}" placeholder="Username / Email akun OSS jika ada" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Password Akun OSS <span class="text-slate-500 font-normal text-[11px]">(opsional)</span></label>
                                        <input type="text" name="password_oss" value="{{ old('password_oss') }}" placeholder="Password akun OSS jika ada" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">No. Telp. / Handphone (WhatsApp) <span class="text-rose-600 font-bold">*</span></label>
                                        <input type="text" name="no_hp_pemohon" value="{{ old('no_hp_pemohon', $authWarga?->no_hp) }}" placeholder="Contoh: 08985419536" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                </div>
                            </div>

                            <!-- II. Data Usaha OSS -->
                            <div class="p-5 rounded-2xl bg-emerald-50/80 border border-emerald-300 shadow-2xs">
                                <div class="flex items-center gap-2.5 pb-3 border-b border-emerald-200 mb-4">
                                    <span class="w-7 h-7 rounded-lg bg-emerald-700 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs">II</span>
                                    <div>
                                        <h4 class="font-extrabold text-sm text-emerald-950" style="color: #064e3b !important;">II. Data Usaha</h4>
                                        <p class="text-[11px] text-emerald-800 font-medium">Informasi nama usaha, jenis kegiatan usaha, lokasi, dan pekerja</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Usaha <span class="text-rose-600 font-bold">*</span></label>
                                        <input type="text" name="nama_usaha" value="{{ old('nama_usaha') }}" placeholder="Contoh: Toko Pink Hasnah" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-emerald-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Lokasi Usaha <span class="text-rose-600 font-bold">*</span></label>
                                        <input type="text" name="alamat_usaha" value="{{ old('alamat_usaha') }}" placeholder="Contoh: Palanro Selatan, Kec. Mallusetasi" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-emerald-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Kode Jenis Usaha (5 Angka) <span class="text-slate-500 font-normal text-[11px]">(Kode klasifikasi usaha, contoh: 47112)</span></label>
                                        <input type="text" name="kbli" value="{{ old('kbli', '47112') }}" placeholder="Contoh: 47112" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-emerald-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NPWP Pribadi / Usaha <span class="text-slate-500 font-normal text-[11px]">(opsional)</span></label>
                                        <input type="text" name="npwp_usaha" value="{{ old('npwp_usaha') }}" placeholder="Contoh: 16 digit NPWP" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-semibold focus:border-emerald-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Uraian Kegiatan Usaha yang Dijalankan</label>
                                        <textarea name="deskripsi_kbli" rows="2" placeholder="Contoh: Perdagangan Eceran Berbagai Macam Barang Yg Utamanya Makanan, Minuman Atau Tembakau Selain Di Supermarket/Minimarket/Supermarket/Hypermarket" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-emerald-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">{{ old('deskripsi_kbli') }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Luas Tempat Usaha</label>
                                        <input type="text" name="luas_tempat" value="{{ old('luas_tempat', '15 m²') }}" placeholder="Contoh: 15 m²" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-emerald-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Status Tempat Usaha</label>
                                        <div class="flex items-center gap-4 pt-2">
                                            <label class="flex items-center gap-1.5 cursor-pointer font-bold text-slate-800">
                                                <input type="radio" name="status_tempat" value="Bukan Sewa" {{ old('status_tempat', 'Bukan Sewa') === 'Bukan Sewa' ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-500">
                                                <span>Bukan Sewa (Milik Sendiri)</span>
                                            </label>
                                            <label class="flex items-center gap-1.5 cursor-pointer font-bold text-slate-800">
                                                <input type="radio" name="status_tempat" value="Sewa" {{ old('status_tempat') === 'Sewa' ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-500">
                                                <span>Sewa</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tenaga Kerja (Laki-Laki)</label>
                                        <div class="flex items-center gap-2">
                                            <input type="number" name="tenaga_kerja_l" min="0" value="{{ old('tenaga_kerja_l', '0') }}" class="w-24 px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-emerald-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                            <span class="text-xs text-slate-600 font-semibold">Orang</span>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tenaga Kerja (Perempuan)</label>
                                        <div class="flex items-center gap-2">
                                            <input type="number" name="tenaga_kerja_p" min="0" value="{{ old('tenaga_kerja_p', '1') }}" class="w-24 px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-emerald-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                            <span class="text-xs text-slate-600 font-semibold">Orang</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- III. Data Rencana Investasi OSS -->
                            <div class="p-5 rounded-2xl bg-amber-50/70 border border-amber-300 shadow-2xs">
                                <div class="flex items-center gap-2.5 pb-3 border-b border-amber-200 mb-4">
                                    <span class="w-7 h-7 rounded-lg bg-amber-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs">III</span>
                                    <div>
                                        <h4 class="font-extrabold text-sm text-amber-950" style="color: #78350f !important;">III. Data Rencana Investasi</h4>
                                        <p class="text-[11px] text-amber-800 font-medium">Estimasi modal usaha dan kapasitas produksi tahunan</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 text-xs">
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Modal Usaha (Rp)</label>
                                        <input type="text" name="modal_usaha" value="{{ old('modal_usaha', 'Rp. 25.000.000,-') }}" placeholder="Contoh: Rp. 25.000.000,-" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Kapasitas Produksi / Omzet Tahunan</label>
                                        <input type="text" name="kapasitas" value="{{ old('kapasitas', '24.000.000,- / Tahun') }}" placeholder="Contoh: 24.000.000,- / Tahun" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Satuan Kapasitas</label>
                                        <input type="text" name="satuan_kapasitas" value="{{ old('satuan_kapasitas', 'Rp.') }}" placeholder="Contoh: Rp. / Unit / Pcs" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    </div>
                                </div>
                            </div>

                            <!-- IV. Kelengkapan Berkas & Petugas Pendamping OSS -->
                            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                    <div>
                                        <div class="flex items-center gap-2 pb-2 border-b border-slate-200 mb-3">
                                            <i class="fa-solid fa-folder-open text-sky-600"></i>
                                            <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">Kelengkapan Berkas Persyaratan</h4>
                                        </div>
                                        <div class="space-y-2">
                                            <label class="flex items-center gap-2 text-slate-800 font-semibold cursor-pointer">
                                                <input type="checkbox" name="kelengkapan[]" value="Fotocopy KTP" checked class="rounded text-sky-600 focus:ring-sky-500">
                                                <span>Fotocopy KTP Pemohon</span>
                                            </label>
                                            <label class="flex items-center gap-2 text-slate-800 font-semibold cursor-pointer">
                                                <input type="checkbox" name="kelengkapan[]" value="Fotocopy NPWP Pribadi" checked class="rounded text-sky-600 focus:ring-sky-500">
                                                <span>Fotocopy NPWP Pribadi</span>
                                            </label>
                                            <label class="flex items-center gap-2 text-slate-800 font-semibold cursor-pointer">
                                                <input type="checkbox" name="kelengkapan[]" value="Email Aktif" checked class="rounded text-sky-600 focus:ring-sky-500">
                                                <span>Email Aktif & Nomor WhatsApp Aktif</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2 pb-2 border-b border-slate-200 mb-3">
                                            <i class="fa-solid fa-user-tie text-emerald-600"></i>
                                            <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">Petugas Pendamping Kelurahan</h4>
                                        </div>
                                        <div>
                                            <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Petugas Pendamping</label>
                                            <input type="text" name="petugas_nama" value="{{ old('petugas_nama', 'YUHANISU, S.Sos.') }}" placeholder="Contoh: YUHANISU, S.Sos." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-emerald-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                            <p class="text-[11px] text-slate-500 mt-1">Petugas kelurahan yang bertugas mendampingi pendaftaran izin usaha warga</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ========================================================================= --}}
                    {{-- 7. SUBFORMULIR KHUSUS SURAT KETERANGAN TIDAK MAMPU (SKTM - SESUAI FOTO RESMI) --}}
                    {{-- ========================================================================= --}}
                    <div id="subform-sktm" class="subform-block space-y-6 hidden">
                        <!-- Pilihan Format Varian SKTM -->
                        <div class="p-5 rounded-2xl bg-amber-50/80 border border-amber-300 shadow-2xs">
                            <h4 class="font-extrabold text-sm text-amber-950 mb-2 flex items-center gap-2" style="color: #78350f !important;">
                                <i class="fa-solid fa-sliders text-amber-600"></i> Pilih Format Surat Keterangan Tidak Mampu (SKTM)
                            </h4>
                            <p class="text-[11px] text-amber-800 mb-3 font-semibold">
                                Tersedia 3 format resmi sesuai blanko pelayanan Kelurahan Palanro: <strong>1. BPJS</strong> (Tabel Anggota Keluarga), <strong>2. Pelajar</strong> (Siswa/Mahasiswa dengan Data Orang Tua/Wali), dan <strong>3. Umum</strong> (Perorangan Warga).
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs">
                                <label id="label-subformat-bpjs" class="flex flex-col justify-between p-3 rounded-xl border-2 border-teal-500 bg-white cursor-pointer hover:border-teal-600 transition shadow-2xs">
                                    <div class="flex items-start gap-2.5">
                                        <input type="radio" name="sktm_subformat" value="bpjs" onchange="toggleSktmSubformat(this.value)" checked class="mt-0.5 text-teal-600 focus:ring-teal-500">
                                        <div>
                                            <span class="font-extrabold text-slate-900 block flex items-center gap-1.5">
                                                <i class="fa-solid fa-hospital-user text-teal-600"></i> 1. BPJS
                                            </span>
                                            <span class="text-[11px] text-slate-600 block mt-0.5">Tabel Rincian Anggota Keluarga (Blanko BPJS)</span>
                                        </div>
                                    </div>
                                    <div class="mt-2.5 pt-2 border-t border-teal-100 flex items-center justify-between">
                                        <a href="{{ route('layanan.preview_template', 'sktm') }}?sub=bpjs" target="_blank" onclick="event.stopPropagation();" class="text-[11px] font-bold text-teal-700 hover:text-teal-900 hover:underline flex items-center gap-1">
                                            <i class="fa-solid fa-file-lines text-teal-600"></i> Format Cetak BPJS ↗
                                        </a>
                                    </div>
                                </label>
                                <label id="label-subformat-pelajar" class="flex flex-col justify-between p-3 rounded-xl border-2 border-slate-200 bg-white cursor-pointer hover:border-indigo-400 transition">
                                    <div class="flex items-start gap-2.5">
                                        <input type="radio" name="sktm_subformat" value="pelajar" onchange="toggleSktmSubformat(this.value)" class="mt-0.5 text-indigo-600 focus:ring-indigo-500">
                                        <div>
                                            <span class="font-bold text-slate-800 block flex items-center gap-1.5">
                                                <i class="fa-solid fa-user-graduate text-indigo-600"></i> 2. Pelajar
                                            </span>
                                            <span class="text-[11px] text-slate-500 block mt-0.5">Siswa/Mahasiswa & Data Orang Tua/Wali</span>
                                        </div>
                                    </div>
                                    <div class="mt-2.5 pt-2 border-t border-indigo-100 flex items-center justify-between">
                                        <a href="{{ route('layanan.preview_template', 'sktm') }}?sub=pelajar" target="_blank" onclick="event.stopPropagation();" class="text-[11px] font-bold text-indigo-700 hover:text-indigo-900 hover:underline flex items-center gap-1">
                                            <i class="fa-solid fa-file-lines text-indigo-600"></i> Format Cetak Pelajar ↗
                                        </a>
                                    </div>
                                </label>
                                <label id="label-subformat-umum" class="flex flex-col justify-between p-3 rounded-xl border-2 border-slate-200 bg-white cursor-pointer hover:border-sky-400 transition">
                                    <div class="flex items-start gap-2.5">
                                        <input type="radio" name="sktm_subformat" value="umum" onchange="toggleSktmSubformat(this.value)" class="mt-0.5 text-sky-600 focus:ring-sky-500">
                                        <div>
                                            <span class="font-bold text-slate-800 block flex items-center gap-1.5">
                                                <i class="fa-solid fa-user text-sky-600"></i> 3. Umum
                                            </span>
                                            <span class="text-[11px] text-slate-500 block mt-0.5">Format Perorangan / Kebutuhan Umum</span>
                                        </div>
                                    </div>
                                    <div class="mt-2.5 pt-2 border-t border-sky-100 flex items-center justify-between">
                                        <a href="{{ route('layanan.preview_template', 'sktm') }}?sub=umum" target="_blank" onclick="event.stopPropagation();" class="text-[11px] font-bold text-sky-700 hover:text-sky-900 hover:underline flex items-center gap-1">
                                            <i class="fa-solid fa-file-lines text-sky-600"></i> Format Cetak Umum ↗
                                        </a>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- 1. Blok Domisili & Lingkungan Tempat Tinggal -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-amber-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-location-dot"></i></span>
                                <div>
                                    <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">1. Lingkungan Domisili Tempat Tinggal</h4>
                                    <p class="text-[11px] text-slate-600 font-medium">Nama lingkungan yang dicantumkan dalam kalimat pengesahan surat resmi</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lingkungan / Dusun <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="lingkungan" id="sktm_lingkungan" value="{{ old('lingkungan', $authWarga?->lingkungan ?? '') }}" placeholder="Contoh: Palanro Utara / Palanro Selatan / Pekkae" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                    <p class="text-[10.5px] text-slate-500 mt-1">Dicantumkan pada: <em>"benar-benar penduduk lingkungan [Nama Lingkungan]..."</em></p>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Lengkap Domisili <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat" id="sktm_alamat" value="{{ old('alamat', $authWarga?->alamat ?? '') }}" placeholder="Contoh: Palanro Utara, Kelurahan Palanro" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- 2. Blok Format BPJS: Tabel Anggota Keluarga -->
                        <div id="blok-sktm-keluarga" class="p-5 rounded-2xl bg-teal-50/80 border border-teal-300 shadow-2xs">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-teal-200 mb-3">
                                <div>
                                    <h4 class="font-extrabold text-sm text-teal-950 flex items-center gap-2" style="color: #042f2e !important;">
                                        <i class="fa-solid fa-hospital-user text-teal-600"></i> 2. Tabel Rincian Anggota Keluarga (Format BPJS)
                                    </h4>
                                    <p class="text-[11px] text-teal-800 font-medium">Daftar anggota keluarga yang tercantum dalam tabel Surat Keterangan Tidak Mampu untuk BPJS</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" onclick="tambahBarisKeluarga()" class="px-3 py-1.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs flex items-center gap-1.5 shadow-2xs transition">
                                        <i class="fa-solid fa-plus"></i> Tambah Anggota
                                    </button>
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-xs border border-teal-200 rounded-xl overflow-hidden bg-white shadow-2xs" id="tabel-anggota-sktm">
                                    <thead class="bg-teal-100/80 text-teal-950 font-extrabold">
                                        <tr>
                                            <th class="p-2.5 text-center w-12 border-b border-teal-200">NO</th>
                                            <th class="p-2.5 text-left border-b border-teal-200 min-w-[170px]">NAMA LENGKAP</th>
                                            <th class="p-2.5 text-left border-b border-teal-200 min-w-[150px]">ALAMAT LINGKUNGAN</th>
                                            <th class="p-2.5 text-left border-b border-teal-200 min-w-[180px]">TEMPAT / TANGGAL LAHIR</th>
                                            <th class="p-2.5 text-center w-14 border-b border-teal-200">AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody-keluarga-sktm">
                                        @php
                                            $oldAnggota = old('anggota_keluarga', [['nama' => '', 'alamat' => '', 'ttl' => '']]);
                                        @endphp
                                        @foreach($oldAnggota as $idx => $item)
                                            <tr class="border-b border-slate-100 hover:bg-teal-50/40">
                                                <td class="p-2.5 text-center font-bold text-slate-700">{{ $idx + 1 }}</td>
                                                <td class="p-2"><input type="text" name="anggota_keluarga[{{ $idx }}][nama]" value="{{ $item['nama'] ?? '' }}" placeholder="Nama lengkap..." class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-bold text-slate-900 text-xs uppercase" required></td>
                                                <td class="p-2"><input type="text" name="anggota_keluarga[{{ $idx }}][alamat]" value="{{ $item['alamat'] ?? '' }}" placeholder="Alamat domisili..." class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-slate-800 text-xs"></td>
                                                <td class="p-2"><input type="text" name="anggota_keluarga[{{ $idx }}][ttl]" value="{{ $item['ttl'] ?? '' }}" placeholder="Contoh: PALANRO, 23-05-1978" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-slate-800 text-xs"></td>
                                                <td class="p-2 text-center">
                                                    @if($idx === 0)
                                                        <span class="text-slate-300 font-semibold">-</span>
                                                    @else
                                                        <button type="button" onclick="hapusBarisKeluarga(this)" class="p-1 text-rose-600 hover:text-rose-800 rounded hover:bg-rose-50" title="Hapus"><i class="fa-solid fa-trash-can"></i></button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 3. Blok Khusus Format Pelajar & Umum (Muncul Jika Subformat == pelajar atau umum) -->
                        <div id="blok-sktm-individu" class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs hidden">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-sky-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-user"></i></span>
                                <div>
                                    <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">Data Identitas Pemohon (Format Pelajar & Umum)</h4>
                                    <p class="text-[11px] text-slate-600 font-medium">Diisi lengkap untuk Surat Keterangan Tidak Mampu format Pelajar atau format Umum</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lengkap Pemohon</label>
                                    <input type="text" name="nama" value="{{ old('nama', $authWarga?->nama ?? $authUser?->nama) }}" placeholder="Contoh: RESTY RAHAYU" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK Pemohon (16 Digit)</label>
                                    <input type="text" name="nik" maxlength="16" value="{{ old('nik', $authWarga?->nik) }}" placeholder="Contoh: 7311054405030001" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $authWarga?->tempat_lahir ?? '') }}" placeholder="Contoh: PALANRO" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $authWarga?->tanggal_lahir ? \Carbon\Carbon::parse($authWarga->tanggal_lahir)->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Agama</label>
                                    <input type="text" name="agama" value="{{ old('agama', $authWarga?->agama ?? '') }}" placeholder="ISLAM" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan Pemohon</label>
                                    <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $authWarga?->pekerjaan ?? '') }}" placeholder="Contoh: MAHASISWA / PELAJAR" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Keperluan / Tujuan SKTM</label>
                                    <input type="text" name="keperluan_sktm" value="{{ old('keperluan_sktm') }}" placeholder="Contoh: Persyaratan Beasiswa KIP Kuliah / Keringanan Biaya RS..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- 4. Blok Khusus Format Pelajar: Orang Tua / Wali -->
                        <div id="blok-sktm-ortu" class="p-5 rounded-2xl bg-indigo-50/80 border border-indigo-300 shadow-2xs hidden">
                            <h4 class="font-extrabold text-sm text-indigo-950 mb-3 flex items-center gap-2 pb-2.5 border-b border-indigo-200" style="color: #1e1b4b !important;">
                                <i class="fa-solid fa-people-arrows text-indigo-600"></i> Data Orang Tua / Wali (Khusus Format Pelajar)
                            </h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1">Nama Ayah (atau Almarhum)</label>
                                    <input type="text" name="nama_ayah_sktm" value="{{ old('nama_ayah_sktm') }}" placeholder="Contoh: YUNUS AKIB (Almarhum)" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1">Pekerjaan Ayah</label>
                                    <input type="text" name="pekerjaan_ayah_sktm" value="{{ old('pekerjaan_ayah_sktm') }}" placeholder="Contoh: - atau Petani" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1">Nama Ibu</label>
                                    <input type="text" name="nama_ibu_sktm" value="{{ old('nama_ibu_sktm') }}" placeholder="Contoh: HASNAWIAH" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1">Pekerjaan Ibu</label>
                                    <input type="text" name="pekerjaan_ibu_sktm" value="{{ old('pekerjaan_ibu_sktm') }}" placeholder="Contoh: MRT" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs">
                                </div>
                            </div>
                        </div>

                        <!-- 5. Data Identitas Pejabat Penandatangan  -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-signature"></i></span>
                                <div>
                                    <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">3. Pejabat Penandatangan</h4>
                                    <p class="text-[11px] text-slate-600 font-medium">Data pejabat yang bertanda tangan di bawah ini pada naskah surat (Default sesuai foto: Kasi Tata Pemerintahan)</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Pejabat</label>
                                    <input type="text" name="pejabat_nama" oninput="this.dataset.userEdited = 'true'" value="{{ old('pejabat_nama', 'SARRAPA,S.Sos') }}" placeholder="SARRAPA,S.Sos" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">N I P Pejabat</label>
                                    <input type="text" name="pejabat_nip" oninput="this.dataset.userEdited = 'true'" value="{{ old('pejabat_nip', '198004162009012004') }}" placeholder="198004162009012004" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Jabatan Pejabat</label>
                                    <input type="text" name="pejabat_jabatan" oninput="this.dataset.userEdited = 'true'" value="{{ old('pejabat_jabatan', 'KASI TATA PEMERINTAHAN') }}" placeholder="KASI TATA PEMERINTAHAN" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ========================================================================= --}}
                    {{-- 8. SUBFORMULIR KHUSUS SURAT KETERANGAN KEMATIAN (SESUAI FOTO RESMI 4)      --}}
                    {{-- ========================================================================= --}}
                    <div id="subform-kematian" class="subform-block space-y-6 hidden">
                        <!-- Data Almarhum / Jenazah -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-slate-700 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-bed"></i></span>
                                <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">1. Data Almarhum / Yang Meninggal Dunia</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lengkap Almarhum / Almarhumah <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_almarhum" value="{{ old('nama_almarhum') }}" placeholder="Contoh: ILYAS SAID" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-slate-700 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Umur Saat Meninggal Dunia <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="umur_almarhum" value="{{ old('umur_almarhum') }}" maxlength="3" inputmode="numeric" pattern="\d{1,3}" oninput="this.value = this.value.replace(/\D/g, '').slice(0, 3);" placeholder="Contoh: 69" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-slate-700 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Tempat Tinggal Almarhum <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat_almarhum" value="{{ old('alamat_almarhum') }}" placeholder="Contoh: PALANRO SELATAN, RT. 01 RW. 02, KEL. PALANRO..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-slate-700 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Peristiwa Kematian -->
                        <div class="p-5 rounded-2xl bg-rose-50/80 border border-rose-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-rose-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-rose-700 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-calendar-xmark"></i></span>
                                <h4 class="font-extrabold text-sm text-rose-950" style="color: #881337 !important;">2. Waktu & Tempat Peristiwa Kematian</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Hari Meninggal <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="hari_meninggal" value="{{ old('hari_meninggal') }}" placeholder="Contoh: MINGGU, SENIN..." class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-rose-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Meninggal Dunia <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_meninggal" value="{{ old('tanggal_meninggal') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-rose-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Meninggal <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_meninggal" value="{{ old('tempat_meninggal') }}" placeholder="Contoh: RUMAH / RSUD BARRU" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-rose-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Disebabkan Karena <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="sebab_meninggal" value="{{ old('sebab_meninggal') }}" placeholder="Contoh: SAKIT / USIA LANJUT" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-rose-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Data Pelapor -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-sky-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-user-check"></i></span>
                                <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">3. Data Pelapor (Keluarga / Ahli Waris)</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lengkap Pelapor <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_pelapor" value="{{ old('nama_pelapor', $authWarga?->nama ? ucwords(strtolower($authWarga->nama)) : '') }}" placeholder="Contoh: Norma Hasan" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important; text-transform: capitalize;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK Pelapor (16 Digit) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nik_pelapor" maxlength="16" value="{{ old('nik_pelapor', $authWarga?->nik ?? '') }}" placeholder="Contoh: 7311054708620001" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Hubungan dengan Almarhum <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="hubungan_pelapor" value="{{ old('hubungan_pelapor') }}" placeholder="Contoh: Istri / Suami / Anak" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-sky-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important; text-transform: capitalize;">
                                </div>
                            </div>
                        </div>

                        <!-- Data Identitas Pejabat Penandatangan -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-signature"></i></span>
                                <div>
                                    <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">4. Pejabat Penandatangan</h4>
                                    <p class="text-[11px] text-slate-600 font-medium">Data pejabat yang bertanda tangan di bawah ini pada naskah surat (Default: Kasi Tata Pemerintahan)</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Pejabat</label>
                                    <input type="text" name="pejabat_nama" value="{{ old('pejabat_nama', 'SARRAPA,S.Sos') }}" placeholder="SARRAPA,S.Sos" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">N I P Pejabat</label>
                                    <input type="text" name="pejabat_nip" value="{{ old('pejabat_nip', '198004162009012004') }}" placeholder="198004162009012004" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Jabatan Pejabat</label>
                                    <input type="text" name="pejabat_jabatan" value="{{ old('pejabat_jabatan', 'KASI TATA PEMERINTAHAN') }}" placeholder="KASI TATA PEMERINTAHAN" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ========================================================================= --}}
                    {{-- 9. SUBFORMULIR SURAT KETERANGAN PENGANTAR HILANG (SESUAI FOTO RESMI 1)    --}}
                    {{-- ========================================================================= --}}
                    <div id="subform-hilang" class="subform-block space-y-6 hidden">
                        <!-- Data Identitas Pemohon -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-blue-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-user"></i></span>
                                <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">1. Data Identitas Pemohon (Yang Melaporkan Kehilangan)</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lengkap Pemohon <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama" value="{{ old('nama', $authWarga?->nama ?? '') }}" placeholder="Contoh: MUH. SAING" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-blue-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK Pemohon (16 Digit)</label>
                                    <input type="text" name="nik" maxlength="16" value="{{ old('nik', $authWarga?->nik ?? '') }}" placeholder="Contoh: 7311053112620001" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-blue-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $authWarga?->tempat_lahir ?? '') }}" placeholder="Contoh: PARENGKI" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-blue-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $authWarga?->tanggal_lahir ? $authWarga->tanggal_lahir->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-blue-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Jenis Kelamin <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="jenis_kelamin" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-blue-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="Laki-laki" {{ old('jenis_kelamin', $userGender) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ old('jenis_kelamin', $userGender) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Agama</label>
                                    <input type="text" name="agama" value="{{ old('agama', $authWarga?->agama ?? '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-blue-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan Pemohon <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $authWarga?->pekerjaan ?? '') }}" placeholder="Contoh: PETANI / PEKEBUN / WIRASWASTA" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-blue-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Domisili <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat" value="{{ old('alamat', $authWarga?->alamat ?? '') }}" placeholder="Contoh: KAMPUNG BARU, KEL. PALANRO" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-blue-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lingkungan / Dusun</label>
                                    <input type="text" name="lingkungan" value="{{ old('lingkungan', $authWarga?->lingkungan ?? '') }}" placeholder="Contoh: Kampung Baru / Pekkae / Palanro Selatan" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-blue-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Data Barang / Dokumen Hilang -->
                        <div class="p-5 rounded-2xl bg-blue-50/70 border border-blue-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-blue-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-blue-700 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-id-card-clip"></i></span>
                                <h4 class="font-extrabold text-sm text-blue-950" style="color: #172554 !important;">2. Rincian Dokumen / Barang Yang Hilang</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Dokumen / Barang Hilang <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="barang_hilang" value="{{ old('barang_hilang') }}" placeholder="Contoh: 1 (satu) buah KK / KTP Asli / SIM C" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-blue-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nomor Dokumen (Jika Ada)</label>
                                    <input type="text" name="nomor_dokumen_hilang" value="{{ old('nomor_dokumen_hilang') }}" placeholder="Contoh: 7311050911200001" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-blue-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Lokasi / Tempat Perkiraan Kehilangan <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="lokasi_kehilangan" value="{{ old('lokasi_kehilangan') }}" placeholder="Contoh: di sekitar kelurahan Palanro / Pasar Palanro" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-blue-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Data Identitas Pejabat Penandatangan -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-signature"></i></span>
                                <div>
                                    <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">3. Pejabat Penandatangan</h4>
                                    <p class="text-[11px] text-slate-600 font-medium">Data pejabat yang bertanda tangan di bawah ini pada naskah surat (Default: Kasi Tata Pemerintahan)</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Pejabat</label>
                                    <input type="text" name="pejabat_nama" value="{{ old('pejabat_nama', 'SARRAPA,S.Sos') }}" placeholder="SARRAPA,S.Sos" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">N I P Pejabat</label>
                                    <input type="text" name="pejabat_nip" value="{{ old('pejabat_nip', '198004162009012004') }}" placeholder="198004162009012004" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Jabatan Pejabat</label>
                                    <input type="text" name="pejabat_jabatan" value="{{ old('pejabat_jabatan', 'KASI TATA PEMERINTAHAN') }}" placeholder="KASI TATA PEMERINTAHAN" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ========================================================================= --}}
                    {{-- 10. SUBFORMULIR SURAT TIDAK BERADA DI TEMPAT (SESUAI FOTO RESMI 2)        --}}
                    {{-- ========================================================================= --}}
                    <div id="subform-tidak_berada" class="subform-block space-y-6 hidden">
                        <!-- Data Penduduk -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-cyan-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-user"></i></span>
                                <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">1. Data Identitas Penduduk Bersangkutan</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lengkap <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama" value="{{ old('nama', $authWarga?->nama ?? '') }}" placeholder="Contoh: HENDRA" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-cyan-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK (16 Digit)</label>
                                    <input type="text" name="nik" maxlength="16" value="{{ old('nik', $authWarga?->nik ?? '') }}" placeholder="Contoh: 7311050703830002" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-cyan-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $authWarga?->tempat_lahir ?? '') }}" placeholder="Contoh: SIMAE" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-cyan-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $authWarga?->tanggal_lahir ? $authWarga->tanggal_lahir->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-cyan-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $authWarga?->pekerjaan ?? '') }}" placeholder="Contoh: WIRASWASTA" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-cyan-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Lingkungan Asal</label>
                                    <input type="text" name="lingkungan" value="{{ old('lingkungan', $authWarga?->lingkungan ?? '') }}" placeholder="Contoh: Pekkae" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-cyan-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Domisili Asal di Palanro <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat" value="{{ old('alamat', $authWarga?->alamat ?? '') }}" placeholder="Contoh: PEKKAE, KEL. PALANRO" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-cyan-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Keterangan Keberadaan Saat Ini -->
                        <div class="p-5 rounded-2xl bg-cyan-50/70 border border-cyan-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-cyan-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-cyan-700 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-plane-departure"></i></span>
                                <h4 class="font-extrabold text-sm text-cyan-950" style="color: #083344 !important;">2. Keterangan Keberadaan Saat Ini</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Negara / Kota Tempat Berada Sekarang <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="lokasi_sekarang" value="{{ old('lokasi_sekarang') }}" placeholder="Contoh: MALAYSIA / JAKARTA / TIMIKA" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-cyan-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Narasi Keterangan Keberadaan</label>
                                    <input type="text" name="keterangan_keberadaan" value="{{ old('keterangan_keberadaan') }}" placeholder="Contoh: Sedang berada di MALAYSIA" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-cyan-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Data Identitas Pejabat Penandatangan -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-signature"></i></span>
                                <div>
                                    <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">3. Pejabat Penandatangan</h4>
                                    <p class="text-[11px] text-slate-600 font-medium">Data pejabat yang bertanda tangan di bawah ini pada naskah surat (Default: Lurah Palanro)</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Pejabat</label>
                                    <input type="text" name="pejabat_nama" value="{{ old('pejabat_nama', 'KHAERUL IHWAN, S.Kom., M.AP') }}" placeholder="KHAERUL IHWAN, S.Kom., M.AP" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">N I P Pejabat</label>
                                    <input type="text" name="pejabat_nip" value="{{ old('pejabat_nip', '19770724 200604 1 015') }}" placeholder="19770724 200604 1 015" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Jabatan Pejabat</label>
                                    <input type="text" name="pejabat_jabatan" value="{{ old('pejabat_jabatan', 'LURAH PALANRO') }}" placeholder="LURAH PALANRO" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ========================================================================= --}}
                    {{-- 11. SUBFORMULIR SURAT REKOMENDASI (SESUAI FOTO RESMI 3)                   --}}
                    {{-- ========================================================================= --}}
                    <div id="subform-rekomendasi" class="subform-block space-y-6 hidden">
                        <!-- Data Penanggung Jawab / Ketua -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-violet-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-user-tie"></i></span>
                                <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">1. Identitas Ketua Panitia / Pemohon</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lengkap Ketua / Pemohon <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama_ketua" value="{{ old('nama_ketua', $authWarga?->nama ?? '') }}" placeholder="Contoh: BAHRUL ULUM" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-violet-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK Ketua Panitia</label>
                                    <input type="text" name="nik" maxlength="16" value="{{ old('nik', $authWarga?->nik ?? '') }}" placeholder="Contoh: 7311051204900003" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-violet-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Data Rincian Acara / Kegiatan -->
                        <div class="p-5 rounded-2xl bg-violet-50/70 border border-violet-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-violet-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-violet-700 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-award"></i></span>
                                <h4 class="font-extrabold text-sm text-violet-950" style="color: #2e1065 !important;">2. Rincian Kegiatan Yang Direkomendasikan</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Kegiatan / Acara <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="kegiatan" value="{{ old('kegiatan') }}" placeholder="Contoh: Event Palanro Katinting Race 2026 / Turnamen Sepak Bola Palanro Cup" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-violet-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Hari / Tanggal Pelaksanaan <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="hari_tgl_kegiatan" value="{{ old('hari_tgl_kegiatan') }}" placeholder="Contoh: Jumat, 23 Oktober 2026 s/d 25 Oktober 2026" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-violet-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Pelaksanaan <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_pelaksanaan" value="{{ old('tempat_pelaksanaan') }}" placeholder="Contoh: Pantai Patalellange â€“ Palanro Selatan" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-violet-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tembusan Surat</label>
                                    <input type="text" name="tembusan" value="{{ old('tembusan') }}" placeholder="Contoh: 1. Camat Mallusetasi" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-violet-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Data Identitas Pejabat Penandatangan -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-signature"></i></span>
                                <div>
                                    <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">3. Pejabat Penandatangan</h4>
                                    <p class="text-[11px] text-slate-600 font-medium">Data pejabat yang bertanda tangan di bawah ini pada naskah surat (Default: Lurah Palanro)</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Pejabat</label>
                                    <input type="text" name="pejabat_nama" value="{{ old('pejabat_nama', 'KHAERUL IHWAN, S.Kom., M.AP') }}" placeholder="KHAERUL IHWAN, S.Kom., M.AP" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">N I P Pejabat</label>
                                    <input type="text" name="pejabat_nip" value="{{ old('pejabat_nip', '19770724 200604 1 015') }}" placeholder="19770724 200604 1 015" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Jabatan Pejabat</label>
                                    <input type="text" name="pejabat_jabatan" value="{{ old('pejabat_jabatan', 'LURAH PALANRO') }}" placeholder="LURAH PALANRO" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ========================================================================= --}}
                    {{-- 12. SUBFORMULIR SURAT KETERANGAN PEKERJAAN (SESUAI FOTO RESMI 4)          --}}
                    {{-- ========================================================================= --}}
                    <div id="subform-pekerjaan" class="subform-block space-y-6 hidden">
                        <!-- Data Identitas Warga -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-amber-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-user"></i></span>
                                <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">1. Data Identitas Warga</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Lengkap <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="nama" value="{{ old('nama', $authWarga?->nama ?? '') }}" placeholder="Contoh: BUNNAING" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">NIK (16 Digit)</label>
                                    <input type="text" name="nik" maxlength="16" value="{{ old('nik', $authWarga?->nik ?? '') }}" placeholder="Contoh: 7311050107360001" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tempat Lahir <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $authWarga?->tempat_lahir ?? '') }}" placeholder="Contoh: NEPO" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Tanggal Lahir <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $authWarga?->tanggal_lahir ? $authWarga->tanggal_lahir->format('Y-m-d') : '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Jenis Kelamin <span class="text-rose-600 font-bold">*</span></label>
                                    <select name="jenis_kelamin" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                        <option value="Laki-laki" {{ old('jenis_kelamin', $userGender) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ old('jenis_kelamin', $userGender) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Agama</label>
                                    <input type="text" name="agama" value="{{ old('agama', $authWarga?->agama ?? '') }}" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Alamat Domisili <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="alamat" value="{{ old('alamat', $authWarga?->alamat ?? '') }}" placeholder="Contoh: PALANRO SELATAN, KEL. PALANRO" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Lingkungan</label>
                                    <input type="text" name="lingkungan" value="{{ old('lingkungan', $authWarga?->lingkungan ?? '') }}" placeholder="Contoh: Palanro Selatan" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Data Perubahan Status Pekerjaan -->
                        <div class="p-5 rounded-2xl bg-amber-50/70 border border-amber-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-amber-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-amber-700 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-briefcase"></i></span>
                                <h4 class="font-extrabold text-sm text-amber-950" style="color: #451a03 !important;">2. Status Perubahan Pekerjaan</h4>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan Sebelumnya (Lama) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan_lama" value="{{ old('pekerjaan_lama') }}" placeholder="Contoh: PETANI / PEDAGANG" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Pekerjaan Sekarang (Status Baru) <span class="text-rose-600 font-bold">*</span></label>
                                    <input type="text" name="pekerjaan_sekarang" value="{{ old('pekerjaan_sekarang') }}" placeholder="Contoh: TIDAK BEKERJA / WIRASWASTA" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-bold focus:border-amber-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>

                        <!-- Data Identitas Pejabat Penandatangan -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-4">
                                <span class="w-7 h-7 rounded-lg bg-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shadow-2xs"><i class="fa-solid fa-signature"></i></span>
                                <div>
                                    <h4 class="font-extrabold text-sm text-slate-900" style="color: #0f172a !important;">3. Pejabat Penandatangan</h4>
                                    <p class="text-[11px] text-slate-600 font-medium">Data pejabat yang bertanda tangan di bawah ini pada naskah surat (Default: Kasi Tata Pemerintahan)</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Nama Pejabat</label>
                                    <input type="text" name="pejabat_nama" value="{{ old('pejabat_nama', 'SARRAPA,S.Sos') }}" placeholder="SARRAPA,S.Sos" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">N I P Pejabat</label>
                                    <input type="text" name="pejabat_nip" value="{{ old('pejabat_nip', '198004162009012004') }}" placeholder="198004162009012004" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-mono font-bold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-900 mb-1" style="color: #0f172a !important;">Jabatan Pejabat</label>
                                    <input type="text" name="pejabat_jabatan" value="{{ old('pejabat_jabatan', 'KASI TATA PEMERINTAHAN') }}" placeholder="KASI TATA PEMERINTAHAN" class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-indigo-600 text-xs shadow-2xs" style="color: #0f172a !important; background-color: #ffffff !important;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t-2 border-slate-200 space-y-5 text-xs">
                        
                        <!-- Nomor WhatsApp Pemohon -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <label for="no_hp" class="block font-extrabold text-slate-900 text-xs mb-1.5" style="color: #0f172a !important;">
                                <i class="fa-brands fa-whatsapp text-emerald-600 mr-1 text-sm"></i> Nomor WhatsApp / HP Pemohon Aktif <span class="text-rose-600 font-bold">*</span>
                            </label>
                            <input type="tel" name="no_hp" id="no_hp" required
                                value="{{ old('no_hp', $authWarga?->no_hp ?? $authUser?->no_hp ?? '') }}"
                                placeholder="Contoh: 081234567890 (Untuk notifikasi status surat & tiket)"
                                class="w-full px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white text-slate-900 font-semibold focus:border-sky-600 focus:ring-2 focus:ring-sky-100 transition shadow-2xs @error('no_hp') border-rose-400 bg-rose-50/50 @enderror"
                                style="color: #0f172a !important; background-color: #ffffff !important;">
                            @error('no_hp')
                                <p class="text-rose-600 text-[11px] font-bold mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Upload Lampiran Berkas Pendukung -->
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-300 shadow-2xs">
                            <label for="lampiran" class="block font-extrabold text-slate-900 text-xs mb-1.5" style="color: #0f172a !important;">
                                <i class="fa-solid fa-paperclip text-sky-600 mr-1 text-sm"></i> Unggah Berkas Lampiran Pendukung (KTP / KK / Surat Pengantar RT)
                            </label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-300 border-dashed rounded-2xl hover:border-sky-500 transition bg-white shadow-2xs">
                                <div class="space-y-1.5 text-center">
                                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-sky-600"></i>
                                    <div class="flex text-xs text-slate-700 font-semibold justify-center">
                                        <label for="lampiran" class="relative cursor-pointer bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-lg font-bold px-3 py-1 border border-sky-300 shadow-2xs transition">
                                            <span>Pilih Berkas Dokumen</span>
                                            <input id="lampiran" name="lampiran" type="file" accept=".pdf,.jpg,.jpeg,.png" class="sr-only" onchange="previewFileName(this)">
                                        </label>
                                        <p class="pl-2 pt-1 text-slate-600 font-medium">atau tarik ke sini</p>
                                    </div>
                                    <p class="text-[11px] text-slate-600 font-medium">
                                        Format berkas: PDF, JPG, JPEG, atau PNG (Maksimal 5MB).
                                    </p>
                                    <div id="file-name-preview" class="hidden mt-3 text-left max-w-md mx-auto"></div>
                                </div>
                            </div>
                            @error('lampiran')
                                <p class="text-rose-600 text-[11px] font-bold mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Pernyataan & Tombol Submit -->
                    <div class="pt-6 border-t-2 border-slate-200">
                        <label class="flex items-start gap-3 text-xs text-slate-900 cursor-pointer mb-6 p-4 rounded-xl bg-slate-50 border border-slate-300">
                            <input type="checkbox" required class="rounded border-slate-400 text-sky-600 focus:ring-sky-500 mt-0.5 w-4 h-4 cursor-pointer">
                            <span class="font-bold text-slate-900 leading-relaxed" style="color: #0f172a !important;">
                                Saya menyatakan dengan sadar bahwa seluruh data yang diisikan di atas adalah benar dan sesuai dengan dokumen kependudukan yang sah.
                            </span>
                        </label>

                        @auth
                            <button type="submit" class="w-full py-4 px-6 rounded-xl text-white font-extrabold text-sm sm:text-base shadow-lg shadow-sky-600/30 hover:shadow-xl hover:brightness-110 transition duration-200 flex items-center justify-center gap-2.5 cursor-pointer" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important; color: #ffffff !important;">
                                <i class="fa-solid fa-paper-plane text-base"></i>
                                <span>Kirim Permohonan Surat Resmi Kelurahan</span>
                            </button>
                        @else
                            <div class="space-y-3">
                                <button type="button" disabled aria-disabled="true"
                                    class="w-full py-4 px-6 rounded-xl bg-slate-200 text-slate-500 border border-slate-300 font-extrabold text-sm sm:text-base flex items-center justify-center gap-2.5 cursor-not-allowed opacity-85 select-none"
                                    title="Silakan masuk akun terlebih dahulu untuk mengirim permohonan surat">
                                    <i class="fa-solid fa-lock text-base"></i>
                                    <span>Kirim Permohonan Surat Terkunci (Masuk Akun Terlebih Dahulu)</span>
                                </button>
                                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-950 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-center gap-2.5">
                                        <i class="fa-solid fa-circle-info text-amber-600 text-sm shrink-0"></i>
                                        <span class="font-semibold">Silakan masuk ke akun warga terlebih dahulu agar tombol pengiriman permohonan surat terbuka.</span>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold transition shadow-2xs">
                                            Masuk Akun
                                        </a>
                                        <a href="{{ route('register') }}" class="px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-bold transition">
                                            Daftar Warga
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endauth
                    </div>

                </form>
            </div>
        </div>

    </div>
</section>

<!-- SECTION TANYA JAWAB (FAQ) -->
<section class="py-14 bg-slate-50 border-t border-slate-200/80">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-sky-600 bg-white px-3 py-1 rounded-full border border-slate-200 shadow-2xs">
                Informasi Penting
            </span>
            <h2 class="text-2xl font-extrabold text-slate-900 mt-2">
                Pertanyaan Seputar Administrasi Pernikahan
            </h2>
        </div>

        <div class="space-y-3 text-xs sm:text-sm">
            <details class="group bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs cursor-pointer">
                <summary class="font-bold text-slate-900 flex items-center justify-between list-none">
                    <span>Apakah pengurusan surat nikah di Kelurahan Palanro dikenakan biaya?</span>
                    <i class="fa-solid fa-chevron-down text-slate-400 group-open:rotate-180 transition-transform"></i>
                </summary>
                <p class="mt-3 text-slate-600 leading-relaxed pl-1 text-xs">
                    Sama sekali tidak dipungut biaya (Rp 0,- / Gratis). Pelayanan administrasi persuratan bagi seluruh warga Kelurahan Palanro bebas dari segala bentuk pungutan.
                </p>
            </details>

            <details class="group bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs cursor-pointer">
                <summary class="font-bold text-slate-900 flex items-center justify-between list-none">
                    <span>Apakah saya bisa langsung mencetak surat setelah selesai diproses?</span>
                    <i class="fa-solid fa-chevron-down text-slate-400 group-open:rotate-180 transition-transform"></i>
                </summary>
                <p class="mt-3 text-slate-600 leading-relaxed pl-1 text-xs">
                    Ya. Anda dapat melacak nomor tiket di menu pelacakan di atas, kemudian klik tombol <strong>"Pratinjau / Cetak Surat Resmi"</strong> untuk langsung mencetak dokumen atau menyimpannya sebagai file PDF resmi.
                </p>
            </details>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Fungsi pilih surat: Munculkan form sesuai surat yang dipilih
    function pilihSurat(templateSlug, namaSurat) {
        // 1. Set input hidden
        const inputSlug = document.getElementById('input_template_slug');
        const inputNama = document.getElementById('input_jenis_surat');
        if (inputSlug) inputSlug.value = templateSlug;
        if (inputNama) inputNama.value = namaSurat;

        // 2. Update judul & badge aktif
        const badge = document.getElementById('badge-surat-aktif');
        const judul = document.getElementById('judul-surat-aktif');
        const btnPreview = document.getElementById('btn-preview-aktif');
        
        let labelSingkat = 'MODEL N1';
        if (templateSlug === 'sku') labelSingkat = 'SKU (USAHA)';
        else if (templateSlug === 'sktm') labelSingkat = 'SKTM (TIDAK MAMPU)';
        else if (templateSlug === 'kematian') labelSingkat = 'SURAT KEMATIAN';
        else if (templateSlug === 'hilang') labelSingkat = 'PENGANTAR HILANG';
        else if (templateSlug === 'tidak_berada') labelSingkat = 'TIDAK BERADA';
        else if (templateSlug === 'rekomendasi') labelSingkat = 'REKOMENDASI';
        else if (templateSlug === 'pekerjaan') labelSingkat = 'KET. PEKERJAAN';
        else if (templateSlug === 'n1') labelSingkat = 'MODEL N1';
        else if (templateSlug === 'n2') labelSingkat = 'MODEL N2';
        else if (templateSlug === 'n4') labelSingkat = 'MODEL N4';
        else if (templateSlug === 'n5') labelSingkat = 'MODEL N5';
        else if (templateSlug === 'catin') labelSingkat = 'CATIN SEHAT';

        if (badge) badge.textContent = labelSingkat;
        if (judul) judul.textContent = namaSurat;
        if (btnPreview) {
            btnPreview.href = '/layanan-mandiri/preview-template/' + templateSlug;
            btnPreview.innerHTML = '<i class="fa-solid fa-print text-sky-600"></i> Format Cetak';
        }

        // 3. Highlight kartu yang dipilih & tampilkan centang
        document.querySelectorAll('.letter-card').forEach(card => {
            card.classList.remove('border-sky-500', 'ring-2', 'ring-sky-200', 'bg-sky-50/20');
            card.classList.add('border-slate-200');
        });
        document.querySelectorAll('.check-badge').forEach(badge => badge.classList.add('hidden'));

        const selectedCard = document.getElementById('card-' + templateSlug);
        const selectedCheck = document.getElementById('check-' + templateSlug);
        if (selectedCard) {
            selectedCard.classList.remove('border-slate-200');
            selectedCard.classList.add('border-sky-500', 'ring-2', 'ring-sky-200', 'bg-sky-50/20');
        }
        if (selectedCheck) {
            selectedCheck.classList.remove('hidden');
        }

        // 4. Sembunyikan placeholder, tampilkan wrapper formulir
        const emptyState = document.getElementById('form-empty-state');
        const activeWrapper = document.getElementById('form-active-wrapper');
        if (emptyState) emptyState.classList.add('hidden');
        if (activeWrapper) activeWrapper.classList.remove('hidden');

        // 5. Tampilkan subform yang cocok, sembunyikan yang lain, dan disable/enable input agar form tidak saling menimpa data
        document.querySelectorAll('.subform-block').forEach(subform => {
            const isActive = (subform.id === 'subform-' + templateSlug);
            if (isActive) {
                subform.classList.remove('hidden');
                subform.querySelectorAll('input, select, textarea').forEach(el => {
                    if (el.dataset && el.dataset.lockedPersonal === '1') {
                        el.disabled = true;
                        if (el.__dateProxy) el.__dateProxy.disabled = true;
                        return;
                    }
                    el.disabled = false;
                });
            } else {
                subform.classList.add('hidden');
                subform.querySelectorAll('input, select, textarea').forEach(el => {
                    el.disabled = true;
                });
            }
        });

        // Jika memilih SKTM, sinkronkan subformat yang sedang aktif
        if (templateSlug === 'sktm') {
            const checkedSub = document.querySelector('input[name="sktm_subformat"]:checked');
            toggleSktmSubformat(checkedSub ? checkedSub.value : 'bpjs');
        }

        // Jika memilih SKU, sinkronkan subformat yang sedang aktif
        if (templateSlug === 'sku') {
            const checkedSkuSub = document.querySelector('input[name="sku_subformat"]:checked');
            toggleSkuSubformat(checkedSkuSub ? checkedSkuSub.value : 'offline');
        }

        enforceLockedPersonalFields();

        // 6. Gulir halus ke formulir
        const formSection = document.getElementById('form-pengajuan');
        if (formSection) {
            formSection.scrollIntoView({ behavior: 'smooth' });
        }
    }

    function toggleSktmSubformat(subformat) {
        const isBpjs = (subformat === 'bpjs' || subformat === 'keluarga');
        const isPelajar = (subformat === 'pelajar' || subformat === 'dengan_ortu');
        const isUmum = (subformat === 'umum' || subformat === 'perorangan');

        const activeSub = isPelajar ? 'pelajar' : (isUmum ? 'umum' : 'bpjs');
        const subLabel = isPelajar ? 'Pelajar' : (isUmum ? 'Umum' : 'BPJS');

        // Update tombol "Format Cetak" di pojok kanan atas formulir agar langsung membuka varian yang aktif
        const btnPreview = document.getElementById('btn-preview-aktif');
        if (btnPreview) {
            btnPreview.href = '/layanan-mandiri/preview-template/sktm?sub=' + activeSub;
            btnPreview.innerHTML = '<i class="fa-solid fa-print text-sky-600"></i> Format Cetak (' + subLabel + ')';
        }

        // Update styling radio selector
        const lblBpjs = document.getElementById('label-subformat-bpjs');
        const lblPelajar = document.getElementById('label-subformat-pelajar');
        const lblUmum = document.getElementById('label-subformat-umum');
        if (lblBpjs) lblBpjs.className = isBpjs ? 'flex flex-col justify-between p-3 rounded-xl border-2 border-teal-500 bg-white cursor-pointer hover:border-teal-600 transition shadow-2xs' : 'flex flex-col justify-between p-3 rounded-xl border-2 border-slate-200 bg-white cursor-pointer hover:border-teal-400 transition';
        if (lblPelajar) lblPelajar.className = isPelajar ? 'flex flex-col justify-between p-3 rounded-xl border-2 border-indigo-500 bg-white cursor-pointer hover:border-indigo-600 transition shadow-2xs' : 'flex flex-col justify-between p-3 rounded-xl border-2 border-slate-200 bg-white cursor-pointer hover:border-indigo-400 transition';
        if (lblUmum) lblUmum.className = isUmum ? 'flex flex-col justify-between p-3 rounded-xl border-2 border-sky-500 bg-white cursor-pointer hover:border-sky-600 transition shadow-2xs' : 'flex flex-col justify-between p-3 rounded-xl border-2 border-slate-200 bg-white cursor-pointer hover:border-sky-400 transition';

        const blokIndividu = document.getElementById('blok-sktm-individu');
        const blokOrtu = document.getElementById('blok-sktm-ortu');
        const blokKeluarga = document.getElementById('blok-sktm-keluarga');

        if (blokIndividu) {
            if (isPelajar || isUmum) {
                blokIndividu.classList.remove('hidden');
                blokIndividu.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
            } else {
                blokIndividu.classList.add('hidden');
                blokIndividu.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
            }
        }

        if (blokOrtu) {
            if (isPelajar) {
                blokOrtu.classList.remove('hidden');
                blokOrtu.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
            } else {
                blokOrtu.classList.add('hidden');
                blokOrtu.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
            }
        }

        if (blokKeluarga) {
            if (isBpjs) {
                blokKeluarga.classList.remove('hidden');
                blokKeluarga.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
            } else {
                blokKeluarga.classList.add('hidden');
                blokKeluarga.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
            }
        }

        // Otomatis sesuaikan default pejabat SKTM sesuai dokumen arsip resmi
        const sktmSubform = document.getElementById('subform-sktm');
        if (sktmSubform) {
            const inputPejabat = sktmSubform.querySelector('input[name="pejabat_nama"]');
            const inputNip = sktmSubform.querySelector('input[name="pejabat_nip"]');
            const inputJabatan = sktmSubform.querySelector('input[name="pejabat_jabatan"]');
            const inputPekerjaan = sktmSubform.querySelector('input[name="pekerjaan"]');

            if (inputPekerjaan && (!inputPekerjaan.value || inputPekerjaan.value === 'PELAJAR/MAHASISWA' || inputPekerjaan.value === 'MAHASISWA')) {
                inputPekerjaan.value = isPelajar ? 'PELAJAR/MAHASISWA' : (isUmum ? 'MAHASISWA' : '');
            }

            if (inputPejabat && !inputPejabat.dataset.userEdited) {
                if (isPelajar) {
                    inputPejabat.value = 'KHAERUL IHWAN S, Kom, M.A.P';
                    if (inputNip) inputNip.value = '19770724 200604 1 015';
                    if (inputJabatan) inputJabatan.value = 'LURAH PALANRO';
                } else {
                    inputPejabat.value = 'SARRAPA,S.Sos';
                    if (inputNip) inputNip.value = '198004162009012004';
                    if (inputJabatan) inputJabatan.value = 'KASI TATA PEMERINTAHAN';
                }
            }
        }
    }

    function toggleSkuSubformat(subformat) {
        const isOnline = (subformat === 'online' || subformat === 'oss');
        const activeSub = isOnline ? 'online' : 'offline';
        const subLabel = isOnline ? 'Online OSS' : 'Offline';

        // Update tombol "Format Cetak" di pojok kanan atas formulir agar langsung membuka varian yang aktif
        const btnPreview = document.getElementById('btn-preview-aktif');
        if (btnPreview) {
            btnPreview.href = '/layanan-mandiri/preview-template/sku?sub=' + activeSub;
            btnPreview.innerHTML = '<i class="fa-solid fa-print text-sky-600"></i> Format Cetak (' + subLabel + ')';
        }

        // Update styling radio selector
        const lblOffline = document.getElementById('label-subformat-sku-offline');
        const lblOnline = document.getElementById('label-subformat-sku-online');
        if (lblOffline) {
            lblOffline.className = !isOnline 
                ? 'flex flex-col justify-between p-3.5 rounded-xl border-2 border-emerald-500 bg-white cursor-pointer hover:border-emerald-600 transition shadow-2xs' 
                : 'flex flex-col justify-between p-3.5 rounded-xl border-2 border-slate-200 bg-white cursor-pointer hover:border-emerald-400 transition';
        }
        if (lblOnline) {
            lblOnline.className = isOnline 
                ? 'flex flex-col justify-between p-3.5 rounded-xl border-2 border-sky-500 bg-white cursor-pointer hover:border-sky-600 transition shadow-2xs' 
                : 'flex flex-col justify-between p-3.5 rounded-xl border-2 border-slate-200 bg-white cursor-pointer hover:border-sky-400 transition';
        }

        const blokOffline = document.getElementById('blok-sku-offline');
        const blokOnline = document.getElementById('blok-sku-online');

        if (blokOffline) {
            if (!isOnline) {
                blokOffline.classList.remove('hidden');
                blokOffline.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
            } else {
                blokOffline.classList.add('hidden');
                blokOffline.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
            }
        }

        if (blokOnline) {
            if (isOnline) {
                blokOnline.classList.remove('hidden');
                blokOnline.querySelectorAll('input, select, textarea').forEach(el => el.disabled = false);
            } else {
                blokOnline.classList.add('hidden');
                blokOnline.querySelectorAll('input, select, textarea').forEach(el => el.disabled = true);
            }
        }
    }

    
    function tambahBarisKeluarga() {
        const tbody = document.getElementById('tbody-keluarga-sktm');
        if (!tbody) return;

        const count = tbody.querySelectorAll('tr').length;
        const newIndex = count;
        const inputLingkungan = document.getElementById('sktm_lingkungan');
        const defaultAlamat = inputLingkungan ? inputLingkungan.value : '';

        const row = document.createElement('tr');
        row.className = 'border-b border-slate-100 hover:bg-teal-50/40';
        row.innerHTML = `
            <td class="p-2.5 text-center font-bold text-slate-700">${newIndex + 1}</td>
            <td class="p-2"><input type="text" name="anggota_keluarga[${newIndex}][nama]" placeholder="Nama Lengkap..." class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-bold text-slate-900 text-xs uppercase" required></td>
            <td class="p-2"><input type="text" name="anggota_keluarga[${newIndex}][alamat]" value="${defaultAlamat}" placeholder="Alamat..." class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-slate-800 text-xs"></td>
            <td class="p-2"><input type="text" name="anggota_keluarga[${newIndex}][ttl]" placeholder="Contoh: PALANRO, 12-04-2005" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-slate-800 text-xs"></td>
            <td class="p-2 text-center"><button type="button" onclick="hapusBarisKeluarga(this)" class="p-1 text-rose-600 hover:text-rose-800 rounded hover:bg-rose-50" title="Hapus baris"><i class="fa-solid fa-trash-can"></i></button></td>
        `;
        tbody.appendChild(row);
    }

    function hapusBarisKeluarga(btn) {
        const row = btn.closest('tr');
        if (!row) return;
        const tbody = row.parentElement;
        row.remove();
        // Renumber
        if (tbody) {
            tbody.querySelectorAll('tr').forEach((r, idx) => {
                const tdNum = r.querySelector('td:first-child');
                if (tdNum) tdNum.textContent = idx + 1;
            });
        }
    }

    function previewDokumenUpload(input, containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;

        if (!input.files || !input.files[0]) {
            container.innerHTML = '';
            container.classList.add('hidden');
            return;
        }

        const file = input.files[0];
        const fileSizeKb = (file.size / 1024).toFixed(0);
        const fileSizeLabel = file.size >= 1024 * 1024
            ? (file.size / (1024 * 1024)).toFixed(2) + ' MB'
            : fileSizeKb + ' KB';

        if (container.dataset.objectUrl) {
            URL.revokeObjectURL(container.dataset.objectUrl);
        }

        const objectUrl = URL.createObjectURL(file);
        container.dataset.objectUrl = objectUrl;

        const isImage = file.type.startsWith('image/');
        const safeName = file.name.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

        container.innerHTML = `
            <div class="flex items-center gap-3 p-2.5 rounded-xl bg-emerald-50/70 border border-emerald-200">
                ${isImage
                    ? `<a href="${objectUrl}" target="_blank" class="w-12 h-12 rounded-lg overflow-hidden border border-emerald-300 bg-white shrink-0 block" title="Klik untuk perbesar">
                           <img src="${objectUrl}" alt="Preview ${safeName}" class="w-full h-full object-cover">
                       </a>`
                    : `<a href="${objectUrl}" target="_blank" class="w-12 h-12 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 flex items-center justify-center text-lg shrink-0" title="Buka Pratinjau PDF">
                           <i class="fa-solid fa-file-pdf"></i>
                       </a>`
                }
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-bold text-slate-800 truncate">${safeName}</p>
                    <p class="text-[10px] text-slate-500">${fileSizeLabel} • <a href="${objectUrl}" target="_blank" class="text-sky-700 font-bold hover:underline">Lihat Pratinjau</a></p>
                </div>
                <button type="button" onclick="resetDokumenUpload(this, '${containerId}')" class="w-7 h-7 rounded-lg bg-white hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 flex items-center justify-center text-xs shrink-0 transition" title="Hapus berkas dipilih">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        `;
        container.classList.remove('hidden');
    }

    function resetDokumenUpload(btn, containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;
        const wrapper = container.closest('div.p-3\\.5, div.p-5, div.p-4');
        const input = wrapper ? wrapper.querySelector('input[type="file"]') : null;
        if (input) input.value = '';
        if (container.dataset.objectUrl) {
            URL.revokeObjectURL(container.dataset.objectUrl);
            delete container.dataset.objectUrl;
        }
        container.innerHTML = '';
        container.classList.add('hidden');
    }

    function previewFileName(input) {
        previewDokumenUpload(input, 'file-name-preview');
    }

    window.__LOCKED_PERSONAL_DATA__ = @json($lockedPersonalData ?? []);

    function enforceLockedPersonalFields() {
        const lockedMap = window.__LOCKED_PERSONAL_DATA__ || {};
        const form = document.getElementById('form-layanan-surat');
        if (!form || !Object.keys(lockedMap).length) return;

        form.querySelectorAll('input:not([type="hidden"]), select, textarea').forEach(el => {
            const fieldName = el.getAttribute('name');
            if (!fieldName || !Object.prototype.hasOwnProperty.call(lockedMap, fieldName)) return;

            const lockedVal = lockedMap[fieldName];
            if (el.tagName === 'SELECT') {
                const matchedOption = Array.from(el.options).find(opt => opt.value === lockedVal);
                if (!matchedOption) return;
            }

            el.value = lockedVal;
            el.dataset.lockedPersonal = '1';
            el.removeAttribute('readonly');
            el.disabled = true;
            el.classList.add('bg-slate-100', 'text-slate-600', 'cursor-not-allowed');
            el.style.backgroundColor = '#f1f5f9';
            el.style.color = '#475569';
            el.title = 'Data pribadi akun tidak dapat diubah pada formulir surat';

            if (el.__dateProxy) {
                el.dispatchEvent(new Event('change'));
                el.__dateProxy.disabled = true;
                el.__dateProxy.classList.add('bg-slate-100', 'text-slate-600', 'cursor-not-allowed');
                el.__dateProxy.style.backgroundColor = '#f1f5f9';
                el.__dateProxy.style.color = '#475569';
                el.__dateProxy.title = el.title;
            }

            const parentSubform = el.closest('.subform-block');
            const isSubformVisible = !parentSubform || !parentSubform.classList.contains('hidden');
            let hidden = el.parentElement.querySelector(`input[type="hidden"][data-locked-hidden="${fieldName}"]`);
            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = fieldName;
                hidden.dataset.lockedHidden = fieldName;
                el.parentElement.appendChild(hidden);
            }
            hidden.value = lockedVal;
            hidden.disabled = !isSubformVisible;
        });
    }

    // Auto-select jika ada old input atau query param jenis/template
    document.addEventListener('DOMContentLoaded', function() {
        // Nonaktifkan seluruh input subform terlebih dahulu sebelum kartu dipilih
        document.querySelectorAll('.subform-block input, .subform-block select, .subform-block textarea').forEach(el => {
            el.disabled = true;
        });
        enforceLockedPersonalFields();

        const urlParams = new URLSearchParams(window.location.search);
        const paramJenis = urlParams.get('jenis');
        const oldSlug = "{{ old('template_slug') }}";

        const namaMap = {
            'sku': 'Surat Keterangan Usaha (SKU)',
            'sktm': 'Surat Keterangan Tidak Mampu (SKTM)',
            'kematian': 'Surat Keterangan Kematian',
            'hilang': 'Surat Keterangan Pengantar Hilang',
            'tidak_berada': 'Surat Keterangan Tidak Berada Di Tempat',
            'rekomendasi': 'Surat Rekomendasi Kegiatan',
            'pekerjaan': 'Surat Keterangan Pekerjaan',
            'n1': 'Surat Pengantar Nikah (Model N1)',
            'n2': 'Formulir Permohonan Kehendak Nikah (Model N2)',
            'n4': 'Formulir Persetujuan Calon Pengantin (Model N4)',
            'n5': 'Formulir Surat Izin Orang Tua (Model N5)',
            'catin': 'Surat Pengantar Pelayanan Catin Sehat (Puskesmas Palanro)'
        };

        if (oldSlug && namaMap[oldSlug]) {
            pilihSurat(oldSlug, namaMap[oldSlug]);
            const oldSub = "{{ old('sktm_subformat') }}";
            if (oldSlug === 'sktm') toggleSktmSubformat(oldSub || 'bpjs');
            const oldSkuSub = "{{ old('sku_subformat') }}";
            if (oldSlug === 'sku') toggleSkuSubformat(oldSkuSub || 'offline');
        } else if (paramJenis) {
            let slug = 'n1';
            let pj = paramJenis.toLowerCase();
            if (pj.includes('usaha') || pj.includes('sku')) slug = 'sku';
            else if (pj.includes('mampu') || pj.includes('sktm')) slug = 'sktm';
            else if (pj.includes('kematian') || pj.includes('meninggal')) slug = 'kematian';
            else if (pj.includes('hilang') || pj.includes('kehilangan')) slug = 'hilang';
            else if (pj.includes('tidak_berada') || pj.includes('berada') || pj.includes('luar negeri')) slug = 'tidak_berada';
            else if (pj.includes('rekomendasi')) slug = 'rekomendasi';
            else if (pj.includes('pekerjaan') || pj.includes('kerja')) slug = 'pekerjaan';
            else if (pj.includes('n2') || pj.includes('kehendak')) slug = 'n2';
            else if (pj.includes('n4') || pj.includes('persetujuan')) slug = 'n4';
            else if (pj.includes('n5') || pj.includes('izin')) slug = 'n5';
            else if (pj.includes('catin') || pj.includes('puskesmas')) slug = 'catin';
            else slug = 'n1';

            pilihSurat(slug, namaMap[slug]);
            if (slug === 'sktm') toggleSktmSubformat('bpjs');
            if (slug === 'sku') toggleSkuSubformat('offline');
        }
    });
</script>
@endpush
@endsection
