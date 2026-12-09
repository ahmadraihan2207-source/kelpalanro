@extends('layouts.main')

@section('title', 'Layanan Pengaduan & Aspirasi Warga - Kelurahan Palanro')

@section('content')
<!-- Hero Section Pengaduan & Aspirasi -->
<section class="relative bg-slate-50/70 pt-12 pb-16 overflow-hidden border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Breadcrumb & Badge -->
        <div data-aos="fade-down" class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-sky-600 transition flex items-center gap-1.5">
                <i class="fa-solid fa-house text-slate-400"></i> Beranda
            </a>
            <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
            <span class="text-sky-700 font-bold bg-sky-100/80 border border-sky-200 px-2.5 py-0.5 rounded-full">
                Kanal Pengaduan Warga
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7">
                <span data-aos="fade-up" class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-100 text-sky-800 border border-sky-300 text-xs font-bold tracking-wide uppercase mb-3">
                    <i class="fa-solid fa-bullhorn text-sky-600"></i>
                    Kanal Suara Masyarakat & Fasilitas Publik Terpadu
                </span>
                <h1 data-aos="fade-up" data-aos-delay="100" class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                    Sampaikan Aspirasi & <br class="hidden sm:inline">
                    <span class="text-sky-600 font-black inline-block">
                        Pengaduan Lingkungan Anda
                    </span>
                </h1>
                <p data-aos="fade-up" data-aos-delay="200" class="mt-4 text-sm sm:text-base text-slate-700 font-medium leading-relaxed max-w-2xl">
                    Pemerintah Kelurahan Palanro berkomitmen mendengarkan setiap keluhan warga mengenai sarana prasarana, lampu jalan, sampah, ketertiban umum, hingga pelayanan kantor secara cepat, responsif, dan transparan.
                </p>

                <!-- Quick Action Buttons -->
                <div data-aos="fade-up" data-aos-delay="300" class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="#form-pengaduan" class="px-5 py-3 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs sm:text-sm shadow-md shadow-sky-500/20 hover:shadow-lg transition flex items-center gap-2">
                        <i class="fa-solid fa-bullhorn text-sm"></i>
                        <span>Tulis Laporan Sekarang</span>
                    </a>
                    <a href="#lacak-pengaduan" class="px-5 py-3 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200/90 font-bold text-xs sm:text-sm shadow-xs transition flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass text-sky-500 text-sm"></i>
                        <span>Cek Progres Tindak Lanjut</span>
                    </a>
                    <a href="#feed-transparansi" class="px-4 py-3 rounded-xl text-slate-600 hover:text-sky-600 font-semibold text-xs sm:text-sm transition flex items-center gap-1.5">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>Laporan Saya</span>
                    </a>
                </div>

                <!-- Prinsip Pelayanan Pengaduan -->
                <div data-aos="fade-up" data-aos-delay="400" class="mt-8 pt-6 border-t border-slate-200/70 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">1x24 Jam</div>
                            <div class="text-[11px] text-slate-400">Respon Verifikasi Awal</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Identitas Terlindungi</div>
                            <div class="text-[11px] text-slate-400">Kerahasiaan Privasi</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-users-gear"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Koordinasi Trantib</div>
                            <div class="text-[11px] text-slate-400">Tindakan Lapangan Cepat</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kartu Layanan Tanggap Darurat di Kolom Kanan -->
            <div class="lg:col-span-5" data-aos="fade-left">
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-lg relative overflow-hidden">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-white border border-slate-200/90 p-1.5 shadow-xs flex items-center justify-center shrink-0">
                                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kelurahan Palanro" class="w-full h-full object-contain">
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Pusat Bantuan & Kontak Terpadu</h3>
                                <p class="text-[11px] text-slate-400">Kelurahan Palanro, Mallusetasi</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider bg-sky-50 text-sky-700 px-2 py-1 rounded-md border border-sky-100">
                            Siaga
                        </span>
                    </div>

                    <div class="space-y-3.5 text-xs">
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-building text-sky-600 text-sm"></i>
                                <div>
                                    <div class="font-bold text-slate-800">Kantor Kelurahan Palanro</div>
                                    <div class="text-[11px] text-slate-500">Senin - Jumat (07.30 - 16.00 WITA) • Istirahat 12.00 - 12.40 (Jumat s/d 13.00)</div>
                                </div>
                            </div>
                            <span class="text-[11px] font-bold text-sky-600">Buka</span>
                        </div>

                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-person-military-pointing text-sky-600 text-sm"></i>
                                <div>
                                    <div class="font-bold text-slate-800">Babinsa / Bhabinkamtibmas</div>
                                    <div class="text-[11px] text-slate-400">Keamanan & Ketertiban Wilayah</div>
                                </div>
                            </div>
                            <span class="text-[11px] font-bold text-sky-600">24 Jam</span>
                        </div>

                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-phone text-sky-600 text-sm"></i>
                                <div>
                                    <div class="font-bold text-slate-800">Pos Pelayanan & Damkar Mallusetasi</div>
                                    <div class="text-[11px] text-slate-400">Darurat Bencana & Ketenteraman</div>
                                </div>
                            </div>
                            <span class="text-[11px] font-bold text-sky-600">Siaga</span>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 text-xs text-center">
                        <span class="text-slate-500 text-[11px] block mb-2">Punya keluhan mendesak yang butuh penanganan langsung?</span>
                        <a href="https://wa.me/6281234567890" target="_blank" 
                            class="inline-flex items-center justify-center gap-2 w-full py-2.5 px-4 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold transition shadow-xs">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                            <span>Hubungi WhatsApp Pengaduan Cepat</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION PELACAKAN STATUS PENGADUAN -->
<section id="lacak-pengaduan" class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="max-w-3xl mx-auto text-center mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-sky-600 bg-sky-50 px-3 py-1 rounded-full border border-sky-100">
                Lacak Penanganan Laporan
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                Cek Perkembangan Pengaduan Anda
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Masukkan Kode Tiket Pengaduan (contoh: <code class="font-mono text-sky-600">PGD-20261102-XXXX</code>) atau Nomor Induk Kependudukan (NIK) pelapor.
            </p>

            <!-- Form Pencarian Lacak Pengaduan -->
            <form action="{{ route('pengaduan') }}#lacak-pengaduan" method="GET" class="mt-6 flex flex-col sm:flex-row items-stretch sm:items-center gap-2 p-1.5 bg-slate-50 border border-slate-200 rounded-2xl shadow-inner focus-within:bg-white focus-within:border-sky-500 focus-within:ring-2 focus-within:ring-sky-100 transition">
                <div class="relative flex-1 flex items-center">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 text-slate-400 text-base"></i>
                    <input type="text" name="track" value="{{ request('track') }}" required
                        placeholder="Masukkan Kode Tiket Pengaduan atau NIK Pelapor..." 
                        class="w-full bg-transparent border-none text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none pl-10 pr-2 py-2.5 sm:py-2">
                </div>
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs sm:text-sm rounded-xl shadow-xs transition flex items-center justify-center gap-2 flex-shrink-0">
                    <i class="fa-solid fa-arrow-right"></i>
                    <span>Cari Aduan</span>
                </button>
            </form>
        </div>

        <!-- Hasil Pencarian Pelacakan -->
        @if($trackingSearched)
            <div class="max-w-4xl mx-auto mt-6">
                @if(auth()->guest())
                    <div class="bg-sky-50 border border-sky-200 rounded-2xl p-6 text-center text-sky-900">
                        <i class="fa-solid fa-user-lock text-3xl text-sky-600 mb-2"></i>
                        <h4 class="font-bold text-sm">Masuk Akun untuk Melihat Laporan</h4>
                        <p class="text-xs text-sky-700 mt-1 max-w-md mx-auto">
                            Demi menjaga privasi pelapor, status dan detail laporan pengaduan hanya dapat dilihat oleh pemilik akun yang sedang masuk.
                        </p>
                        <div class="mt-4 flex items-center justify-center gap-2.5 flex-wrap">
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition shadow-xs">
                                <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Akun
                            </a>
                            <a href="{{ route('pengaduan') }}" class="inline-block px-4 py-2 bg-white border border-sky-200 hover:bg-sky-100 text-sky-700 rounded-xl text-xs font-bold transition">
                                Reset Pencarian
                            </a>
                        </div>
                    </div>
                @elseif($trackingResult && $trackingResult->count() > 0)
                    <div class="space-y-4">
                        <div class="flex items-center justify-between text-xs font-semibold text-slate-600 pb-2 border-b border-slate-200">
                            <span>Ditemukan {{ $trackingResult->count() }} laporan pengaduan untuk kata kunci "<span class="text-sky-600">{{ request('track') }}</span>"</span>
                            <a href="{{ route('pengaduan') }}" class="text-slate-400 hover:text-slate-600">Reset</a>
                        </div>

                        @foreach($trackingResult as $aduan)
                            <div class="bg-slate-50/80 hover:bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm transition">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-200/80">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-mono font-bold text-sm text-slate-900">{{ $aduan->id_pengaduan }}</span>
                                            @if($aduan->kategori)
                                                <span class="text-[11px] font-bold text-sky-700 bg-sky-50 px-2.5 py-0.5 rounded-full border border-sky-200">
                                                    {{ $aduan->kategori }}
                                                </span>
                                            @endif
                                            <span class="text-slate-400 text-xs">•</span>
                                            <span class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($aduan->tanggal_pengaduan)->translatedFormat('d F Y') }}</span>
                                        </div>
                                        <h3 class="text-base font-bold text-slate-900 mt-0.5">{{ $aduan->judul }}</h3>
                                    </div>

                                    <!-- Status Badge -->
                                    <div>
                                        @if($aduan->status == 'menunggu')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                <i class="fa-solid fa-clock-rotate-left"></i> Menunggu Verifikasi
                                            </span>
                                        @elseif($aduan->status == 'proses')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                                <i class="fa-solid fa-person-digging"></i> Sedang Ditindaklanjuti
                                            </span>
                                        @elseif($aduan->status == 'selesai')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <i class="fa-solid fa-circle-check"></i> Selesai Ditangani
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                <i class="fa-solid fa-circle-xmark"></i> Tidak Memenuhi Syarat
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Detail Laporan & Tanggapan Petugas -->
                                <div class="mt-4 grid grid-cols-1 md:grid-cols-12 gap-4 text-xs">
                                    <div class="md:col-span-8 space-y-3">
                                        <div>
                                            <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Uraian Kejadian / Isi Pengaduan:</span>
                                            <p class="text-slate-700 mt-1 leading-relaxed bg-white p-3 rounded-xl border border-slate-200">
                                                {{ $aduan->isi_pengaduan }}
                                            </p>
                                        </div>

                                        <!-- Tanggapan Aparat Kelurahan -->
                                        <div class="p-3.5 rounded-xl bg-sky-50/70 border border-sky-200 text-sky-950">
                                            <div class="flex items-center gap-2 font-bold text-xs text-sky-800 mb-1">
                                                <i class="fa-solid fa-comments"></i>
                                                <span>Tanggapan & Progres Kantor Kelurahan Palanro:</span>
                                            </div>
                                            <p class="text-xs leading-relaxed text-sky-900">
                                                {{ $aduan->tanggapan ?: 'Laporan telah diterima dan akan segera ditindaklanjuti oleh petugas Kelurahan Palanro.' }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Foto Bukti / Lampiran -->
                                    <div class="md:col-span-4 flex flex-col justify-between">
                                        @if(count($aduan->all_fotos) > 0)
                                            <div>
                                                <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider mb-1.5">
                                                    Foto Bukti Terlampir ({{ count($aduan->all_fotos) }}):
                                                </span>
                                                <div class="grid {{ count($aduan->all_fotos) > 1 ? 'grid-cols-2' : 'grid-cols-1' }} gap-2">
                                                    @foreach($aduan->all_fotos as $fotoItem)
                                                        <a href="{{ asset('storage/' . $fotoItem) }}" target="_blank" class="block group relative overflow-hidden rounded-xl border border-slate-200 aspect-video bg-slate-100">
                                                            <img src="{{ asset('storage/' . $fotoItem) }}" alt="Foto Aduan" class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                                                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white font-bold text-[11px] gap-1">
                                                                <i class="fa-solid fa-magnifying-glass-plus"></i> Lihat
                                                            </div>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @else
                                            <div class="p-3 bg-white rounded-xl border border-slate-200 text-center text-slate-400 text-xs">
                                                <i class="fa-regular fa-image text-2xl mb-1 text-slate-300"></i>
                                                <p>Tidak ada lampiran foto bukti</p>
                                            </div>
                                        @endif

                                        <div class="mt-3 text-[11px] text-slate-400">
                                            Pelapor: <strong class="text-slate-700">{{ $aduan->warga?->nama ?? 'Warga Anonim' }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-sky-50 border border-sky-200 rounded-2xl p-6 text-center text-sky-900">
                        <i class="fa-solid fa-circle-question text-3xl text-sky-500 mb-2"></i>
                        <h4 class="font-bold text-sm">Pengaduan Tidak Ditemukan</h4>
                        <p class="text-xs text-sky-700 mt-1 max-w-md mx-auto">
                            Tidak ada pengaduan yang cocok dengan kode tiket atau NIK "<strong>{{ request('track') }}</strong>". Pastikan Anda memasukkan kode dengan tepat.
                        </p>
                        <a href="{{ route('pengaduan') }}" class="inline-block mt-3 px-4 py-1.5 bg-sky-600 text-white rounded-lg text-xs font-bold">
                            Coba Lagi
                        </a>
                    </div>
                @endif
            </div>
        @elseif(auth()->check() && isset($userPengaduan) && $userPengaduan->count() > 0)
            <div class="mt-6 max-w-xl mx-auto text-center">
                <a href="{{ route('profile') }}#riwayat-pengaduan" class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-2xl bg-sky-50 hover:bg-sky-100 border border-sky-200 text-sky-800 text-xs font-bold transition shadow-2xs group">
                    <i class="fa-solid fa-bullhorn text-sky-600 group-hover:scale-110 transition"></i>
                    <span>Lihat {{ $userPengaduan->count() }} Riwayat Pengaduan & Aspirasi Anda di Profil Saya &rarr;</span>
                </a>
            </div>
        @endif

    </div>
</section>

<!-- SECTION KATEGORI ASPIRASI -->
<section class="py-14 bg-slate-50 border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-sky-600 bg-white px-3 py-1 rounded-full border border-slate-200 shadow-2xs">
                Kategori Laporan
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                Jenis Masalah yang Dapat Anda Laporkan
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Laporan Anda akan otomatis diteruskan kepada bidang terkait di Pemerintahan Kelurahan Palanro.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($kategoriAspirasi as $kat)
                <div onclick="pilihKategori('{{ $kat['nama'] }}')" class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs hover:border-sky-300 hover:shadow-md transition duration-200 flex items-start gap-4 group cursor-pointer" title="Klik untuk langsung memilih jenis masalah ini pada formulir pengaduan">
                    <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl flex-shrink-0 group-hover:bg-sky-600 group-hover:text-white transition duration-200 shadow-2xs">
                        <i class="fa-solid {{ $kat['icon'] }}"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-sm text-slate-900 group-hover:text-sky-600 transition">
                                {{ $kat['nama'] }}
                            </h3>
                            <span class="text-[10px] font-bold text-sky-600 opacity-0 group-hover:opacity-100 transition flex items-center gap-1">
                                Pilih <i class="fa-solid fa-arrow-down text-[9px]"></i>
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            {{ $kat['deskripsi'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

<!-- SECTION FORMULIR PENYAMPAIAN PENGADUAN WARGA SESUAI MODEL & MIGRATION -->
<section id="form-pengaduan" class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-sky-600 bg-sky-50 px-3.5 py-1 rounded-full border border-sky-100">
                Formulir Aspirasi Online
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                Tulis Laporan / Pengaduan Warga
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-xl mx-auto">
                Laporkan kondisi lingkungan atau masukan pelayanan dengan melampirkan foto bukti agar petugas cepat menindaklanjuti ke lokasi kejadian.
            </p>
        </div>

        {{-- 1. ALERT PERINGATAN KETENTUAN PENGADUAN WARGA --}}
        <div class="mb-8 p-4 sm:p-5 rounded-2xl bg-amber-50/95 border-2 border-amber-300 text-amber-950 shadow-xs flex flex-col sm:flex-row items-start justify-between gap-3.5 transition duration-200" id="peringatan-aduan-banner">
            <div class="flex items-start gap-3 flex-1">
                <div class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center text-sm font-bold shrink-0 mt-0.5 shadow-2xs">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div class="text-xs flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-900 bg-amber-200/90 px-2 py-0.5 rounded-md border border-amber-300">
                            Peringatan & Etika Laporan
                        </span>
                        <h4 class="font-black text-xs sm:text-sm text-amber-950">
                            Ketentuan Penyampaian Pengaduan Warga:
                        </h4>
                    </div>
                    <ul class="list-disc list-inside space-y-1 text-amber-900 leading-relaxed font-semibold">
                        <li>Pengaduan harus berisikan kejadian nyata, objektif, dan kronologi/lokasi jelas di wilayah Kelurahan Palanro.</li>
                        <li>Dilarang menyampaikan laporan palsu (hoax), fitnah, ujaran kebencian, atau hal yang melanggar hukum perundang-undangan.</li>
                        <li>Identitas pelapor dijamin kerahasiaannya dan hanya digunakan untuk konfirmasi tindak lanjut lapangan oleh aparat.</li>
                        @guest
                            <li class="text-amber-950">
                                <strong>Himbauan Akun:</strong> Anda belum masuk akun. <a href="{{ route('login') }}" class="underline font-black text-sky-700 hover:text-sky-900">Masuk</a> atau <a href="{{ route('register') }}" class="underline font-black text-sky-700 hover:text-sky-900">Daftar Akun Warga</a> agar identitas terisi otomatis dan respon resmi petugas dapat dipantau di akun Anda.
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('peringatan-aduan-banner').remove()" class="text-amber-600 hover:text-amber-900 p-1 transition self-end sm:self-start" title="Tutup peringatan">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        {{-- 2. ALERT GAGAL / ERROR VALIDASI --}}
        @if(isset($errors) && $errors->any())
            <div class="mb-8 p-4 sm:p-5 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-950 shadow-sm flex flex-col sm:flex-row items-start justify-between gap-3.5" id="error-aduan-banner">
                <div class="flex items-start gap-3 flex-1">
                    <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center text-sm font-bold shrink-0 mt-0.5 shadow-2xs">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                    <div class="text-xs flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-rose-900 bg-rose-200/90 px-2 py-0.5 rounded-md border border-rose-300">
                                Pengaduan Gagal Dikirim
                            </span>
                            <h4 class="font-black text-xs sm:text-sm text-rose-950">
                                Mohon lengkapi kolom yang belum sesuai ({{ $errors->count() }} kolom):
                            </h4>
                        </div>
                        <ul class="list-disc list-inside space-y-1 text-rose-800 font-semibold pl-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('error-aduan-banner').remove()" class="text-rose-600 hover:text-rose-900 p-1 transition self-end sm:self-start" title="Tutup pesan error">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        @endif

        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">
            <!-- Header Bar -->
            <div class="bg-gradient-to-r from-sky-600 via-sky-700 to-blue-700 px-6 py-4 text-white flex items-center justify-between" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important; color: #ffffff !important;">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Barru" class="w-8 h-8 object-contain bg-white/20 p-1 rounded-lg">
                    <div>
                        <h3 class="font-bold text-sm leading-tight">Layanan Aspirasi & Pengaduan Warga Palanro</h3>
                        <p class="text-[11px] text-sky-100">Kelurahan Palanro, Kecamatan Mallusetasi, Barru</p>
                    </div>
                </div>
                <span class="text-[11px] font-semibold bg-white/10 px-2.5 py-1 rounded-md border border-white/20 hidden sm:inline-block">
                    e-Pengaduan (SP4N Kelurahan)
                </span>
            </div>

            @php
                $authUser = auth()->user();
                $authWarga = $authUser?->warga ?? ($authUser ? \App\Models\Warga::where('user_id', $authUser->id_user)->first() : null);
            @endphp

            <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data" novalidate data-validate-required-stars class="p-4 sm:p-6 md:p-8 space-y-6 sm:space-y-8">
                @csrf

                <!-- BAGIAN 1: IDENTITAS PELAPOR -->
                <div>
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-5">
                        <div class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 font-bold flex items-center justify-center text-xs">
                            1
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-slate-900">Identitas Pelapor (Warga)</h4>
                            <p class="text-[11px] text-slate-500">Data Anda dirahasiakan dan hanya digunakan untuk verifikasi petugas kelurahan</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <!-- NIK Pelapor -->
                        <div class="sm:col-span-1">
                            <label for="nik" class="block font-bold text-slate-700 mb-1">
                                Nomor Induk Kependudukan (NIK) <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="nik" id="nik" maxlength="16" required
                                value="{{ old('nik', $authWarga?->nik) }}"
                                placeholder="16 digit NIK pelapor..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 font-mono transition @error('nik') border-rose-400 bg-rose-50/50 @enderror">
                            @error('nik')
                                <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nama Lengkap Pelapor -->
                        <div class="sm:col-span-1">
                            <label for="nama" class="block font-bold text-slate-700 mb-1">
                                Nama Lengkap Pelapor <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="nama" id="nama" required
                                value="{{ old('nama', $authWarga?->nama ?? $authUser?->nama) }}"
                                placeholder="Tuliskan nama lengkap Anda..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition @error('nama') border-rose-400 bg-rose-50/50 @enderror">
                            @error('nama')
                                <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nomor HP / WhatsApp -->
                        <div class="sm:col-span-1">
                            <label for="no_hp" class="block font-bold text-slate-700 mb-1">
                                Nomor WhatsApp / HP Aktif <span class="text-rose-500">*</span>
                            </label>
                            <input type="tel" name="no_hp" id="no_hp" required
                                value="{{ old('no_hp', $authWarga?->no_hp ?? $authUser?->no_hp) }}"
                                placeholder="Contoh: 081234567890 (Untuk konfirmasi petugas)"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition @error('no_hp') border-rose-400 bg-rose-50/50 @enderror">
                            @error('no_hp')
                                <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Alamat / Tempat Tinggal Pelapor -->
                        <div class="sm:col-span-1">
                            <label for="alamat" class="block font-bold text-slate-700 mb-1">
                                Alamat Domisili Pelapor <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="alamat" id="alamat" required
                                value="{{ old('alamat', $authWarga?->alamat) }}"
                                placeholder="Contoh: Lingkungan Palanro Utara RT 02..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition @error('alamat') border-rose-400 bg-rose-50/50 @enderror">
                            @error('alamat')
                                <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- BAGIAN 2: DATA PENGADUAN (PENGADUAN MODEL) -->
                <div>
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200 mb-5">
                        <div class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 font-bold flex items-center justify-center text-xs">
                            2
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-slate-900">Uraian Masalah / Pengaduan</h4>
                            <p class="text-[11px] text-slate-500">Tuliskan rincian kejadian, patokan lokasi dan sertakan foto bukti</p>
                        </div>
                    </div>

                    <div class="space-y-4 text-xs">
                        <!-- Jenis / Kategori Masalah yang Dilaporkan -->
                        <div>
                            <label for="kategori" class="block font-bold text-slate-700 mb-1">
                                Jenis Masalah yang Dilaporkan <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <select name="kategori" id="kategori" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 font-medium transition bg-white appearance-none cursor-pointer pr-10 @error('kategori') border-rose-400 bg-rose-50/50 @enderror">
                                    <option value="" disabled {{ old('kategori') ? '' : 'selected' }}>-- Pilih Jenis Masalah yang Ingin Dilaporkan --</option>
                                    @foreach($kategoriAspirasi as $kat)
                                        <option value="{{ $kat['nama'] }}" {{ old('kategori') == $kat['nama'] ? 'selected' : '' }}>
                                            {{ $kat['nama'] }} — {{ $kat['deskripsi'] }}
                                        </option>
                                    @endforeach
                                    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya / Permasalahan Umum</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400">
                                    <i class="fa-solid fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                            @error('kategori')
                                <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Judul Laporan -->
                        <div>
                            <label for="judul" class="block font-bold text-slate-700 mb-1">
                                Judul Pengaduan / Masalah <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="judul" id="judul" required
                                value="{{ old('judul') }}"
                                placeholder="Contoh: Lampu Penerangan Jalan Padam di Depan Lapangan Palanro..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 font-medium transition @error('judul') border-rose-400 bg-rose-50/50 @enderror">
                            @error('judul')
                                <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Isi Uraian Pengaduan -->
                        <div>
                            <label for="isi_pengaduan" class="block font-bold text-slate-700 mb-1">
                                Isi & Kronologi Pengaduan Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="isi_pengaduan" id="isi_pengaduan" rows="4" required
                                placeholder="Jelaskan detail permasalahan, perkiraan sejak kapan terjadi, dampak yang ditimbulkan terhadap warga, serta patokan lokasi jelas..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition @error('isi_pengaduan') border-rose-400 bg-rose-50/50 @enderror">{{ old('isi_pengaduan') }}</textarea>
                            @error('isi_pengaduan')
                                <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Upload Foto Bukti Pengaduan -->
                        <div id="foto-bukti-wrapper">
                            <label for="foto" id="foto-bukti-label" class="block font-bold text-slate-700 mb-1">
                                Foto Bukti Kejadian / Kondisi Lapangan <span class="text-rose-500">*</span> <span class="text-xs font-semibold text-rose-600">(Wajib dilampirkan)</span>
                            </label>
                            <div id="foto-dropzone" class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-2xl hover:border-sky-400 transition bg-slate-50/50">
                                <div class="space-y-1 text-center">
                                    <i class="fa-solid fa-camera text-3xl text-slate-400"></i>
                                    <div class="flex text-xs text-slate-600 justify-center">
                                        <label for="foto" class="relative cursor-pointer bg-white rounded-md font-bold text-sky-600 hover:text-sky-500 focus-within:outline-none px-2.5 py-1 border border-slate-200 shadow-2xs">
                                            <span>Pilih Foto Bukti</span>
                                            <input id="foto" name="foto[]" type="file" accept="image/png,image/jpeg,image/jpg" multiple class="sr-only" onchange="previewPhotoName(this)">
                                        </label>
                                        <p class="pl-1 pt-0.5 text-slate-500">bisa pilih lebih dari 1 foto</p>
                                    </div>
                                    <p class="text-[11px] text-slate-400">
                                        Format gambar: JPG, JPEG, atau PNG (Maksimal 5 foto, masing-masing maks. 5MB).
                                    </p>
                                    <p id="photo-name-preview" class="text-xs font-semibold text-emerald-600 hidden pt-2"></p>
                                    <div id="photo-multi-preview" class="hidden pt-3 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2.5 text-left"></div>
                                </div>
                            </div>
                            <p id="foto-client-error" class="hidden text-rose-600 text-[11px] font-semibold mt-1.5"></p>
                            @if($errors->has('foto') || $errors->has('foto.*'))
                                <p class="text-rose-600 text-[11px] mt-1">{{ $errors->first('foto') ?: $errors->first('foto.*') }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Pernyataan & Tombol Submit -->
                <div class="pt-6 border-t border-slate-200">
                    <label class="flex items-start gap-2.5 text-xs text-slate-600 cursor-pointer mb-6">
                        <input type="checkbox" required class="rounded border-slate-300 text-sky-600 focus:ring-sky-500 mt-0.5">
                        <span>
                            Saya menyatakan bahwa laporan ini dibuat dengan sebenar-benarnya tanpa unsur kebohongan, fitnah, atau mencemarkan nama baik pihak manapun demi perbaikan lingkungan Kelurahan Palanro.
                        </span>
                    </label>

                    @auth
                        <button type="submit" class="w-full py-4 px-6 rounded-xl text-white font-extrabold text-sm sm:text-base bg-sky-600 hover:bg-sky-700 shadow-lg shadow-sky-600/30 hover:shadow-xl hover:brightness-110 transition duration-200 flex items-center justify-center gap-2.5 cursor-pointer" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important; color: #ffffff !important;">
                            <i class="fa-solid fa-paper-plane text-base"></i>
                            <span>Kirim Laporan Pengaduan</span>
                        </button>
                    @else
                        <div class="space-y-3">
                            <button type="button" disabled aria-disabled="true"
                                class="w-full py-4 px-6 rounded-xl bg-slate-200 text-slate-500 border border-slate-300 font-extrabold text-sm sm:text-base flex items-center justify-center gap-2.5 cursor-not-allowed opacity-85 select-none"
                                title="Silakan masuk akun terlebih dahulu untuk mengirim laporan pengaduan">
                                <i class="fa-solid fa-lock text-base"></i>
                                <span>Kirim Laporan Pengaduan Terkunci (Masuk Akun Terlebih Dahulu)</span>
                            </button>
                            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-950 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-circle-info text-amber-600 text-sm shrink-0"></i>
                                    <span class="font-semibold">Silakan masuk ke akun warga terlebih dahulu agar tombol pengiriman laporan pengaduan terbuka.</span>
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
                    <p class="text-center text-[11px] text-slate-400 mt-3">
                        Setelah terkirim, simpan <strong>Kode Tiket Pengaduan</strong> Anda untuk memantau status penyelesaian oleh aparat kelurahan.
                    </p>
                </div>
            </form>
        </div>

    </div>
</section>

<!-- SECTION RIWAYAT LAPORAN ADUAN MILIK PENGGUNA LOGIN -->
<section id="feed-transparansi" class="py-14 bg-slate-50 border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-sky-600 bg-white px-3 py-1 rounded-full border border-slate-200 shadow-2xs">
                    @auth Riwayat Laporan Saya @else Privasi Laporan Warga @endauth
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                    @auth Laporan Aduan Saya @else Riwayat Laporan Aduan Anda @endauth
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl">
                    @auth
                        Berikut adalah daftar laporan pengaduan yang Anda kirimkan melalui akun <strong class="text-slate-700">{{ auth()->user()->nama }}</strong>.
                    @else
                        Demi menjaga privasi, daftar laporan hanya ditampilkan kepada pemilik akun yang sedang masuk.
                    @endauth
                </p>
            </div>
            @auth
                <a href="#form-pengaduan" class="mt-4 md:mt-0 inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-sky-600 hover:text-sky-700">
                    <span>Tulis Laporan Baru</span>
                    <i class="fa-solid fa-plus"></i>
                </a>
            @endauth
        </div>

        @auth
            @if($userPengaduan && $userPengaduan->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($userPengaduan as $item)
                        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs hover:shadow-md hover:border-sky-300 transition duration-200 flex flex-col justify-between">
                            <div>
                                <!-- Header Item -->
                                <div class="flex items-center justify-between gap-2 mb-3 flex-wrap">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="font-mono text-[11px] font-bold text-slate-400">{{ $item->id_pengaduan }}</span>
                                        @if($item->kategori)
                                            <span class="text-[10px] font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-md border border-sky-200">
                                                {{ $item->kategori }}
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        @if($item->status == 'menunggu')
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                                Menunggu
                                            </span>
                                        @elseif($item->status == 'proses')
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200">
                                                Diproses
                                            </span>
                                        @elseif($item->status == 'selesai')
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">
                                                Ditolak
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <h3 class="font-bold text-sm text-slate-900 line-clamp-2">
                                    {{ $item->judul }}
                                </h3>
                                <p class="text-xs text-slate-600 mt-2 line-clamp-3 leading-relaxed">
                                    {{ $item->isi_pengaduan }}
                                </p>
                            </div>

                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                                <span><i class="fa-regular fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($item->tanggal_pengaduan)->translatedFormat('d M Y') }}</span>
                                <a href="{{ route('pengaduan', ['track' => $item->id_pengaduan]) }}#lacak-pengaduan" class="text-sky-600 hover:text-sky-700 font-bold">
                                    Detail <i class="fa-solid fa-chevron-right text-[9px]"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-slate-200 text-center max-w-md mx-auto">
                    <div class="w-12 h-12 rounded-full bg-sky-50 text-sky-500 flex items-center justify-center text-xl mx-auto mb-3">
                        <i class="fa-solid fa-inbox"></i>
                    </div>
                    <h4 class="font-bold text-sm text-slate-800">Anda Belum Memiliki Laporan Pengaduan</h4>
                    <p class="text-xs text-slate-500 mt-1">
                        Laporan yang Anda kirimkan melalui akun ini akan tampil di sini beserta perkembangan tindak lanjutnya.
                    </p>
                    <a href="#form-pengaduan" class="inline-block mt-4 px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition">
                        Buat Laporan Sekarang
                    </a>
                </div>
            @endif
        @else
            <div class="bg-white rounded-2xl p-5 sm:p-8 border border-slate-200 text-center max-w-lg mx-auto shadow-xs">
                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-xl mx-auto mb-3">
                    <i class="fa-solid fa-user-lock"></i>
                </div>
                <h4 class="font-bold text-sm text-slate-900">Masuk untuk Melihat Laporan Anda</h4>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Daftar laporan pengaduan hanya dapat dilihat saat Anda sudah masuk akun. Setiap warga hanya dapat melihat laporan miliknya sendiri.
                </p>
                <div class="mt-5 flex items-center justify-center gap-2.5 flex-wrap">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition shadow-xs">
                        <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Akun
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
                        <i class="fa-solid fa-user-plus"></i> Daftar Akun Warga
                    </a>
                </div>
            </div>
        @endauth

    </div>
</section>

@push('scripts')
<script>
    const KATEGORI_FOTO_OPSIONAL = ['Bantuan Sosial & Warga', 'Pelayanan Kantor Kelurahan'];

    function isFotoWajibKategori() {
        const select = document.getElementById('kategori');
        if (!select || !select.value) return true;
        return !KATEGORI_FOTO_OPSIONAL.includes(select.value);
    }

    function updateFotoRequirement() {
        const label = document.getElementById('foto-bukti-label');
        const clientErr = document.getElementById('foto-client-error');
        const dropzone = document.getElementById('foto-dropzone');
        const wajib = isFotoWajibKategori();

        if (label) {
            if (wajib) {
                label.innerHTML = 'Foto Bukti Kejadian / Kondisi Lapangan <span class="text-rose-500">*</span> <span class="text-xs font-semibold text-rose-600">(Wajib dilampirkan)</span>';
            } else {
                label.innerHTML = 'Foto Bukti Kejadian / Kondisi Lapangan <span class="text-xs font-normal text-slate-500">(Opsional untuk kategori ini)</span>';
            }
        }
        if (!wajib && clientErr) {
            clientErr.classList.add('hidden');
            clientErr.textContent = '';
            if (dropzone) dropzone.classList.remove('border-rose-400', 'bg-rose-50/40');
        }
    }

    let pengaduanSelectedFiles = new DataTransfer();

    function renderPengaduanPhotoPreviews() {
        const preview = document.getElementById('photo-name-preview');
        const grid = document.getElementById('photo-multi-preview');
        const fotoInput = document.getElementById('foto');
        if (!grid || !fotoInput) return;

        const files = Array.from(pengaduanSelectedFiles.files);
        fotoInput.files = pengaduanSelectedFiles.files;

        if (!files.length) {
            if (preview) preview.classList.add('hidden');
            grid.innerHTML = '';
            grid.classList.add('hidden');
            return;
        }

        if (preview) {
            preview.textContent = `${files.length} foto dipilih (maks. 5 foto)`;
            preview.classList.remove('hidden');
        }

        grid.innerHTML = '';
        files.forEach((file, idx) => {
            const url = URL.createObjectURL(file);
            const card = document.createElement('div');
            card.className = 'relative rounded-xl overflow-hidden border border-slate-200 bg-white shadow-2xs aspect-square group';
            card.innerHTML = `
                <img src="${url}" alt="Preview ${idx + 1}" class="w-full h-full object-cover">
                <button type="button" onclick="hapusFotoPengaduan(${idx})"
                        class="absolute top-1.5 right-1.5 w-6 h-6 rounded-lg bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center text-[11px] shadow-md transition"
                        title="Hapus foto ini">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            `;
            grid.appendChild(card);
        });
        grid.classList.remove('hidden');
    }

    function hapusFotoPengaduan(index) {
        const nextTransfer = new DataTransfer();
        Array.from(pengaduanSelectedFiles.files).forEach((f, idx) => {
            if (idx !== index) nextTransfer.items.add(f);
        });
        pengaduanSelectedFiles = nextTransfer;
        renderPengaduanPhotoPreviews();
    }

    function previewPhotoName(input) {
        const clientErr = document.getElementById('foto-client-error');
        const dropzone = document.getElementById('foto-dropzone');

        if (input.files && input.files.length) {
            Array.from(input.files).forEach(file => {
                if (pengaduanSelectedFiles.files.length >= 5) return;
                if (file.size > 5 * 1024 * 1024) {
                    if (typeof window.showReusableAlert === 'function') {
                        window.showReusableAlert(`Foto "${file.name}" melebihi ukuran maksimal 5MB.`, 'warning', 'Ukuran Foto Terlalu Besar');
                    }
                    return;
                }
                pengaduanSelectedFiles.items.add(file);
            });

            if (clientErr) clientErr.classList.add('hidden');
            if (dropzone) dropzone.classList.remove('border-rose-400', 'bg-rose-50/40');
        }

        renderPengaduanPhotoPreviews();
    }

    function pilihKategori(namaKategori) {
        const select = document.getElementById('kategori');
        if (select) {
            select.value = namaKategori;
            updateFotoRequirement();
            const formSection = document.getElementById('form-pengaduan');
            if (formSection) {
                formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
            select.focus();
            select.classList.add('ring-2', 'ring-sky-400');
            setTimeout(() => {
                select.classList.remove('ring-2', 'ring-sky-400');
            }, 1500);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('kategori');
        const fotoInput = document.getElementById('foto');
        const form = select ? select.closest('form') : null;

        if (select) {
            select.addEventListener('change', updateFotoRequirement);
            updateFotoRequirement();
        }

        if (form) {
            form.addEventListener('submit', function (e) {
                if (isFotoWajibKategori() && (!fotoInput || !fotoInput.files || !fotoInput.files.length)) {
                    e.preventDefault();
                    const clientErr = document.getElementById('foto-client-error');
                    const dropzone = document.getElementById('foto-dropzone');
                    if (clientErr) {
                        clientErr.textContent = 'Foto bukti kejadian wajib dilampirkan untuk kategori pengaduan yang dipilih.';
                        clientErr.classList.remove('hidden');
                    }
                    if (dropzone) {
                        dropzone.classList.add('border-rose-400', 'bg-rose-50/40');
                        dropzone.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection
