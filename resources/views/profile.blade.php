@extends('layouts.main')

@section('title', 'Profil Saya - Layanan Digital Kelurahan Palanro')

@section('content')
@php
    $isVerifiedWarga = $user->isVerifiedWarga();
    $statusVerifikasi = $warga?->status_verifikasi ?? 'belum_lengkap';
@endphp
<div class="min-h-screen bg-slate-50/60 py-10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- HEADER BANNER PROFIL -->
        <div class="bg-slate-900 text-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-800 relative overflow-hidden">
            <!-- Garis Aksen Gradient Tegas di Bagian Atas -->
            <div class="h-1.5 w-full bg-gradient-to-r from-sky-400 via-blue-500 to-indigo-500 absolute top-0 left-0 right-0"></div>

            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-slate-800 border-2 border-slate-700/80 flex items-center justify-center text-3xl sm:text-4xl text-sky-400 shadow-md shrink-0">
                        <i class="fa-solid fa-circle-user"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap mb-1.5">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-black uppercase tracking-wider bg-sky-500/20 text-sky-300 border border-sky-400/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse"></span>
                                {{ $user->role === 'warga' ? 'WARGA KELURAHAN' : strtoupper($user->role) }}
                            </span>
                            @if($warga && $warga->nik)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-mono font-bold bg-slate-800 text-slate-200 border border-slate-700">
                                    <i class="fa-solid fa-id-card text-slate-400 text-[10px]"></i>
                                    <span>NIK: {{ $warga->nik }}</span>
                                </span>
                            @endif
                            @if($isVerifiedWarga)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                    <i class="fa-solid fa-circle-check text-[10px]"></i> Akun Terverifikasi
                                </span>
                            @elseif($statusVerifikasi === 'menunggu')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-bold bg-amber-500/20 text-amber-300 border border-amber-400/30">
                                    <i class="fa-solid fa-clock text-[10px]"></i> Menunggu Verifikasi Admin
                                </span>
                            @elseif($statusVerifikasi === 'ditolak')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-bold bg-rose-500/20 text-rose-300 border border-rose-400/30">
                                    <i class="fa-solid fa-circle-xmark text-[10px]"></i> Verifikasi Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-bold bg-amber-500/20 text-amber-300 border border-amber-400/30">
                                    <i class="fa-solid fa-user-pen text-[10px]"></i> Biodata Belum Lengkap
                                </span>
                            @endif
                        </div>
                        <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight">
                            {{ $user->nama }}
                        </h1>
                        <div class="text-xs text-slate-300 mt-2 flex items-center gap-2.5 flex-wrap">
                            <span class="inline-flex items-center gap-1.5 bg-slate-800/80 px-2.5 py-1 rounded-lg border border-slate-700 text-slate-300 font-medium">
                                <i class="fa-regular fa-envelope text-sky-400"></i> {{ $user->email }}
                            </span>
                            @if($warga && $warga->no_hp)
                                <span class="inline-flex items-center gap-1.5 bg-slate-800/80 px-2.5 py-1 rounded-lg border border-slate-700 text-slate-300 font-medium">
                                    <i class="fa-brands fa-whatsapp text-emerald-400"></i> {{ $warga->no_hp }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($isVerifiedWarga)
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <a href="{{ route('layanan') }}" class="px-4 py-2.5 rounded-xl bg-sky-500 hover:bg-sky-400 text-white font-extrabold text-xs shadow-md hover:shadow-sky-500/20 transition flex items-center gap-2 active:scale-95">
                            <i class="fa-solid fa-file-circle-plus"></i> Buat Surat Baru
                        </a>
                        <a href="{{ route('pengaduan') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white font-extrabold text-xs border border-slate-700 hover:border-slate-600 transition flex items-center gap-2 shadow-xs active:scale-95">
                            <i class="fa-solid fa-bullhorn text-amber-400"></i> Lapor Aduan
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- NOTIFIKASI SUKSES / ERROR GLOBAL -->
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between text-xs font-semibold shadow-xs">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-base flex-shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between text-xs font-semibold shadow-xs">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-base flex-shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(! $isVerifiedWarga)
            <div class="p-4 sm:p-5 rounded-2xl {{ $statusVerifikasi === 'ditolak' ? 'bg-rose-50 border-rose-200 text-rose-900' : 'bg-amber-50 border-amber-200 text-amber-900' }} border text-xs shadow-xs flex items-start gap-3">
                <i class="fa-solid {{ $statusVerifikasi === 'ditolak' ? 'fa-circle-exclamation text-rose-600' : 'fa-shield-halved text-amber-600' }} text-lg mt-0.5 shrink-0"></i>
                <div class="space-y-1">
                    <h2 class="font-extrabold text-sm">
                        @if($statusVerifikasi === 'menunggu')
                            Biodata Anda Sedang Menunggu Verifikasi Admin
                        @elseif($statusVerifikasi === 'ditolak')
                            Verifikasi Akun Ditolak — Silakan Perbarui Biodata Anda
                        @else
                            Lengkapi Biodata & Dokumen Kependudukan Terlebih Dahulu
                        @endif
                    </h2>
                    <p class="leading-relaxed opacity-90">
                        Untuk mencegah penyalahgunaan NIK palsu, menu <strong>Layanan Surat</strong> dan <strong>Pengaduan Warga</strong> hanya aktif setelah Anda melengkapi biodata di bawah dan akun Anda disetujui (ACC) oleh Admin Kelurahan Palanro.
                    </p>
                    @if($statusVerifikasi === 'ditolak' && $warga?->catatan_verifikasi)
                        <p class="font-bold text-rose-700 pt-1">
                            Catatan Admin: {{ $warga->catatan_verifikasi }}
                        </p>
                    @endif
                </div>
            </div>
        @endif

        <!-- TAB NAVIGASI PROFIL (RIWAYAT SURAT, RIWAYAT ADUAN, BIODATA, GANTI PASSWORD) -->
        <div class="bg-white rounded-2xl p-2 border border-slate-200/90 shadow-2xs flex items-center gap-1.5 overflow-x-auto text-xs font-bold">
            @if($isVerifiedWarga)
                <button type="button" onclick="pindahTabProfil('tab-riwayat-surat')" id="btn-tab-riwayat-surat"
                        class="tab-profil-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 whitespace-nowrap bg-sky-600 text-white shadow-xs">
                    <i class="fa-solid fa-folder-open"></i>
                    <span>Riwayat Permohonan Surat</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/20 text-white">
                        {{ $riwayatSurat->count() }}
                    </span>
                </button>

                <button type="button" onclick="pindahTabProfil('tab-riwayat-pengaduan')" id="btn-tab-riwayat-pengaduan"
                        class="tab-profil-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 whitespace-nowrap text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                    <i class="fa-solid fa-bullhorn"></i>
                    <span>Riwayat Aduan Warga</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-200 text-slate-700">
                        {{ $riwayatPengaduan->count() }}
                    </span>
                </button>
            @endif

            <button type="button" onclick="pindahTabProfil('tab-biodata')" id="btn-tab-biodata"
                    class="tab-profil-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 whitespace-nowrap {{ $isVerifiedWarga ? 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' : 'bg-sky-600 text-white shadow-xs' }}">
                <i class="fa-solid fa-id-card"></i>
                <span>Biodata & Dokumen Kependudukan</span>
            </button>

            <button type="button" onclick="pindahTabProfil('tab-keamanan')" id="btn-tab-keamanan"
                    class="tab-profil-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 whitespace-nowrap text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                <i class="fa-solid fa-lock"></i>
                <span>Ganti Password</span>
            </button>
        </div>

        <!-- ============================================================== -->
        <!-- TAB 1: RIWAYAT PERMOHONAN SURAT ANDA (DIPINDAHKAN KE SINI)     -->
        <!-- ============================================================== -->
        @if($isVerifiedWarga)
        <div id="tab-riwayat-surat" class="tab-profil-content space-y-4">
            <div class="flex items-center justify-between text-xs text-slate-500 px-1">
                <span class="font-bold text-slate-700 flex items-center gap-1.5 text-sm">
                    <i class="fa-solid fa-folder-open text-sky-600"></i> Riwayat Permohonan Surat Anda ({{ $riwayatSurat->count() }}):
                </span>
                <span class="text-[11px] text-slate-400">Akun: {{ $user->nama }}</span>
            </div>

            @forelse($riwayatSurat as $surat)
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs hover:border-sky-300 transition duration-150">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                        <div>
                            <span class="text-xs font-mono font-bold text-sky-700 bg-sky-50 px-2.5 py-0.5 rounded-md border border-sky-200 inline-block">
                                {{ $surat->id_pengajuan }}
                            </span>
                            <h3 class="font-extrabold text-base sm:text-lg text-slate-900 mt-1.5">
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
                    <div class="bg-slate-50/70 rounded-2xl p-4 border border-slate-200/80 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs mt-4">
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider mb-0.5">Pemohon:</span>
                            <span class="font-extrabold text-slate-900 text-sm block">{{ $surat->warga?->nama ?? $user->nama }}</span>
                            <span class="text-slate-500 block text-xs mt-0.5 font-mono">
                                NIK: {{ $surat->warga?->nik ? (substr($surat->warga->nik, 0, 6) . '******' . substr($surat->warga->nik, -4)) : '731105******0001' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider mb-0.5">Keperluan:</span>
                            <span class="text-slate-700 leading-relaxed block">{{ $surat->clean_keperluan ?: $surat->keperluan }}</span>
                        </div>

                        <div class="sm:col-span-2 pt-3 border-t border-slate-200/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="max-w-xl">
                                <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider mb-0.5">Catatan Petugas Kelurahan:</span>
                                <span class="text-slate-700 italic leading-relaxed block">
                                    {{ $surat->catatan ?: 'Permohonan surat berhasil dikirim dan menunggu verifikasi petugas pelayanan Kelurahan Palanro.' }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2 flex-wrap shrink-0">
                                @if($surat->lampiran)
                                    <a href="{{ asset('storage/' . $surat->lampiran) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 text-xs text-sky-700 hover:text-sky-800 font-bold bg-sky-50 px-3 py-2 rounded-xl border border-sky-200 transition">
                                        <i class="fa-solid fa-paperclip"></i> Berkas Lampiran
                                    </a>
                                @endif
                                @if($surat->status === 'selesai')
                                    <a href="{{ route('layanan.cetak', $surat->id_pengajuan) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 text-xs text-white bg-sky-600 hover:bg-sky-700 font-bold px-4 py-2 rounded-xl shadow-xs transition">
                                        <i class="fa-solid fa-print"></i> Pratinjau / Cetak Surat Resmi
                                    </a>
                                @elseif($surat->status === 'ditolak')
                                    <span class="inline-flex items-center gap-1.5 text-xs text-rose-700 bg-rose-50 border border-rose-200 font-bold px-3.5 py-2 rounded-xl cursor-not-allowed select-none"
                                          title="Permohonan surat ditolak sehingga tidak dapat dicetak">
                                        <i class="fa-solid fa-ban"></i> Tidak Dapat Dicetak (Ditolak)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-xs text-slate-500 bg-slate-100 border border-slate-200 font-bold px-3.5 py-2 rounded-xl cursor-not-allowed select-none"
                                          title="Surat hanya dapat dicetak setelah diterima dan disetujui petugas kelurahan">
                                        <i class="fa-solid fa-lock"></i> Menunggu Persetujuan untuk Cetak
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-3xl p-12 border border-slate-200 text-center space-y-3">
                    <div class="w-14 h-14 rounded-2xl bg-sky-50 text-sky-500 flex items-center justify-center text-2xl mx-auto">
                        <i class="fa-solid fa-file-circle-question"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-800">Belum Ada Permohonan Surat</h3>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                        Anda belum pernah mengajukan permohonan surat di Kelurahan Palanro.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('layanan') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs shadow-xs transition">
                            <i class="fa-solid fa-plus"></i> Ajukan Surat Sekarang
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- ============================================================== -->
        <!-- TAB 2: RIWAYAT PENGADUAN & ASPIRASI ANDA                       -->
        <!-- ============================================================== -->
        <div id="tab-riwayat-pengaduan" class="tab-profil-content hidden space-y-4">
            <div class="flex items-center justify-between text-xs text-slate-500 px-1">
                <span class="font-bold text-slate-700 flex items-center gap-1.5 text-sm">
                    <i class="fa-solid fa-bullhorn text-rose-600"></i> Riwayat Pengaduan & Aspirasi Warga ({{ $riwayatPengaduan->count() }}):
                </span>
                <span class="text-[11px] text-slate-400">Akun: {{ $user->nama }}</span>
            </div>

            @forelse($riwayatPengaduan as $aduan)
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs hover:border-sky-300 transition duration-150">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-mono font-bold text-xs text-rose-700 bg-rose-50 px-2.5 py-0.5 rounded-md border border-rose-200 inline-block">
                                    {{ $aduan->id_pengaduan }}
                                </span>
                                @if($aduan->kategori)
                                    <span class="text-xs font-bold text-sky-700 bg-sky-50 px-2.5 py-0.5 rounded-md border border-sky-200 inline-block">
                                        {{ $aduan->kategori }}
                                    </span>
                                @endif
                                <span class="text-xs text-slate-400">
                                    Diajukan: {{ \Carbon\Carbon::parse($aduan->tanggal_pengaduan)->translatedFormat('d F Y') }}
                                </span>
                            </div>
                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 mt-1.5">
                                {{ $aduan->judul }}
                            </h3>
                        </div>

                        <!-- Status Badge -->
                        <div>
                            @if($aduan->status == 'menunggu')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    <i class="fa-regular fa-clock text-amber-600"></i> Menunggu Verifikasi
                                </span>
                            @elseif($aduan->status == 'proses')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                    <i class="fa-solid fa-arrows-rotate text-sky-600"></i> Sedang Ditindaklanjuti
                                </span>
                            @elseif($aduan->status == 'selesai')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i class="fa-solid fa-circle-check text-emerald-600"></i> Selesai Ditangani
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    <i class="fa-solid fa-circle-xmark text-rose-500"></i> Tidak Memenuhi Syarat
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Detail Laporan & Tanggapan Petugas -->
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-12 gap-4 text-xs">
                        <div class="md:col-span-8 space-y-3">
                            <div>
                                <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider mb-1">Uraian Kejadian / Isi Pengaduan:</span>
                                <p class="text-slate-700 leading-relaxed bg-slate-50 p-3.5 rounded-xl border border-slate-200">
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
                            @if($aduan->foto)
                                <div>
                                    <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider mb-1">Foto Bukti Terlampir:</span>
                                    <a href="{{ asset('storage/' . $aduan->foto) }}" target="_blank" class="block group relative overflow-hidden rounded-xl border border-slate-200 aspect-video bg-slate-100 shadow-2xs">
                                        <img src="{{ asset('storage/' . $aduan->foto) }}" alt="Foto Aduan" class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white font-bold text-xs gap-1.5">
                                            <i class="fa-solid fa-magnifying-glass-plus"></i> Lihat Foto
                                        </div>
                                    </a>
                                </div>
                            @else
                                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-center text-slate-400 text-xs">
                                    <i class="fa-regular fa-image text-2xl mb-1 text-slate-300"></i>
                                    <p>Tidak ada lampiran foto bukti</p>
                                </div>
                            @endif

                            <div class="mt-3 text-[11px] text-slate-400">
                                Pelapor: <strong class="text-slate-700">{{ $aduan->warga?->nama ?? $user->nama }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-3xl p-12 border border-slate-200 text-center space-y-3">
                    <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center text-2xl mx-auto">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-800">Belum Ada Pengaduan Warga</h3>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                        Anda belum pernah mengirimkan laporan aduan sarana prasarana atau pelayanan masyarakat di Kelurahan Palanro.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('pengaduan') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs shadow-xs transition">
                            <i class="fa-solid fa-plus"></i> Buat Laporan Pengaduan Baru
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- ============================================================== -->
        <!-- TAB 3: FORM BIODATA & DOKUMEN KEPENDUDUKAN                     -->
        <!-- ============================================================== -->
        @endif
        <div id="tab-biodata" class="tab-profil-content {{ $isVerifiedWarga ? 'hidden' : '' }} space-y-6">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- SECTION 1: AKUN PENGGUNA -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-bold">
                                <i class="fa-solid fa-user-gear"></i>
                            </span>
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-900">1. Data Akun Pengguna</h3>
                                <p class="text-[11px] text-slate-500">Informasi nama pengguna dan alamat email terdaftar</p>
                            </div>
                        </div>
                        <button type="button" onclick="pindahTabProfil('tab-keamanan')" class="text-xs font-bold text-sky-600 hover:text-sky-800 flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-sky-50 border border-sky-200 hover:bg-sky-100 transition w-fit">
                            <i class="fa-solid fa-lock text-[11px]"></i> Ganti Password Akun
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Nama Lengkap Pengguna <span class="text-rose-600">*</span></label>
                            <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs @error('nama') border-rose-400 bg-rose-50/50 @enderror">
                            @error('nama') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Alamat Email Aktif <span class="text-rose-600">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs @error('email') border-rose-400 bg-rose-50/50 @enderror">
                            @error('email') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: IDENTITAS KEPENDUDUKAN (TABEL WARGA) -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold">
                            <i class="fa-solid fa-id-card"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">2. Data Diri Kependudukan (Warga)</h3>
                            <p class="text-[11px] text-slate-500">Sesuai KTP resmi untuk kemudahan permohonan surat dan laporan warga</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Nomor Induk Kependudukan (NIK 16 Digit) <span class="text-rose-600">*</span></label>
                            <input type="text" name="nik" maxlength="16" value="{{ old('nik', $warga?->nik) }}" required placeholder="16 digit NIK..."
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs @error('nik') border-rose-400 bg-rose-50/50 @enderror">
                            @error('nik') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Nomor WhatsApp / HP Aktif <span class="text-rose-600">*</span></label>
                            <input type="tel" name="no_hp" value="{{ old('no_hp', $warga?->no_hp) }}" required placeholder="Contoh: 081234567890..."
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs @error('no_hp') border-rose-400 bg-rose-50/50 @enderror">
                            @error('no_hp') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Jenis Kelamin <span class="text-rose-600">*</span></label>
                            <select name="jenis_kelamin" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs">
                                <option value="Laki-laki" {{ old('jenis_kelamin', $warga?->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $warga?->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Kewarganegaraan <span class="text-rose-600">*</span></label>
                            <select name="kewarganegaraan" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs">
                                <option value="WNI" {{ old('kewarganegaraan', $warga?->kewarganegaraan ?? 'WNI') == 'WNI' ? 'selected' : '' }}>WNI (Warga Negara Indonesia)</option>
                                <option value="WNA" {{ old('kewarganegaraan', $warga?->kewarganegaraan) == 'WNA' ? 'selected' : '' }}>WNA (Warga Negara Asing)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Tempat Lahir <span class="text-rose-600">*</span></label>
                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $warga?->tempat_lahir ?? 'Barru') }}" required placeholder="Kota / Kabupaten..."
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Tanggal Lahir <span class="text-rose-600">*</span></label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $warga?->tanggal_lahir ? $warga->tanggal_lahir->format('Y-m-d') : '') }}" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Agama <span class="text-rose-600">*</span></label>
                            <select name="agama" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs">
                                <option value="Islam" {{ old('agama', $warga?->agama ?? 'Islam') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen" {{ old('agama', $warga?->agama) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                <option value="Katolik" {{ old('agama', $warga?->agama) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ old('agama', $warga?->agama) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddha" {{ old('agama', $warga?->agama) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                <option value="Khonghucu" {{ old('agama', $warga?->agama) == 'Khonghucu' ? 'selected' : '' }}>Khonghucu</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Pekerjaan <span class="text-rose-600">*</span></label>
                            <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $warga?->pekerjaan ?? 'Wiraswasta') }}" required placeholder="Contoh: Wiraswasta, Mahasiswa, PNS..."
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Status Pernikahan <span class="text-rose-600">*</span></label>
                            <select name="status_pernikahan" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs">
                                <option value="jejaka" {{ old('status_pernikahan', $warga?->status_pernikahan ?? 'jejaka') == 'jejaka' ? 'selected' : '' }}>Jejaka (Belum Menikah Laki-laki)</option>
                                <option value="perawan" {{ old('status_pernikahan', $warga?->status_pernikahan) == 'perawan' ? 'selected' : '' }}>Perawan (Belum Menikah Perempuan)</option>
                                <option value="beristri" {{ old('status_pernikahan', $warga?->status_pernikahan) == 'beristri' ? 'selected' : '' }}>Beristri</option>
                                <option value="duda" {{ old('status_pernikahan', $warga?->status_pernikahan) == 'duda' ? 'selected' : '' }}>Duda</option>
                                <option value="janda" {{ old('status_pernikahan', $warga?->status_pernikahan) == 'janda' ? 'selected' : '' }}>Janda</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Bin / Binti (Nama Ayah Kandung)</label>
                            <input type="text" name="binti" value="{{ old('binti', $warga?->binti) }}" placeholder="Nama ayah kandung..."
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-bold text-slate-800 mb-1">Alamat Lengkap Domisili <span class="text-rose-600">*</span></label>
                            <textarea name="alamat" rows="2" required placeholder="Tuliskan jalan, RT/RW, lingkungan, kelurahan Palanro..."
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs">{{ old('alamat', $warga?->alamat ?? 'Kelurahan Palanro, Kec. Mallusetasi, Kab. Barru') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: DATA ORANG TUA (AYAH & IBU) -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs space-y-6">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold">
                            <i class="fa-solid fa-people-roof"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">3. Data Orang Tua (Ayah & Ibu Kandung)</h3>
                            <p class="text-[11px] text-slate-500">Dibutuhkan untuk berkas pernikahan (Model N1, N5)</p>
                        </div>
                    </div>

                    <!-- Sub-section: Ayah Kandung -->
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        <h4 class="font-extrabold text-xs text-sky-950 flex items-center gap-2">
                            <i class="fa-solid fa-user-tie text-sky-600"></i> Identitas Ayah Kandung
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Nama Lengkap Ayah</label>
                                <input type="text" name="nama_ayah" value="{{ old('nama_ayah', $warga?->nama_ayah) }}" placeholder="Nama lengkap ayah..."
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:border-sky-500 bg-white">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">NIK Ayah (16 Digit)</label>
                                <input type="text" name="nik_ayah" maxlength="16" value="{{ old('nik_ayah', $warga?->nik_ayah) }}" placeholder="16 digit NIK ayah..."
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono font-bold text-slate-900 focus:border-sky-500 bg-white">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Tempat Lahir Ayah</label>
                                <input type="text" name="tempat_lahir_ayah" value="{{ old('tempat_lahir_ayah', $warga?->tempat_lahir_ayah ?? 'Barru') }}" placeholder="Kota/Kabupaten..."
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:border-sky-500 bg-white">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Tanggal Lahir Ayah</label>
                                <input type="date" name="tanggal_lahir_ayah" value="{{ old('tanggal_lahir_ayah', $warga?->tanggal_lahir_ayah ? $warga->tanggal_lahir_ayah->format('Y-m-d') : '') }}"
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:border-sky-500 bg-white">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Kewarganegaraan Ayah</label>
                                <select name="kewarganegaraan_ayah" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:border-sky-500 bg-white">
                                    <option value="WNI" {{ old('kewarganegaraan_ayah', $warga?->kewarganegaraan_ayah ?? 'WNI') == 'WNI' ? 'selected' : '' }}>WNI</option>
                                    <option value="WNA" {{ old('kewarganegaraan_ayah', $warga?->kewarganegaraan_ayah) == 'WNA' ? 'selected' : '' }}>WNA</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Pekerjaan Ayah</label>
                                <input type="text" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah', $warga?->pekerjaan_ayah) }}" placeholder="Contoh: Petani, Wiraswasta..."
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:border-sky-500 bg-white">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-bold text-slate-800 mb-1">Alamat Ayah</label>
                                <input type="text" name="alamat_ayah" value="{{ old('alamat_ayah', $warga?->alamat_ayah ?? $warga?->alamat) }}" placeholder="Alamat tinggal ayah..."
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:border-sky-500 bg-white">
                            </div>
                        </div>
                    </div>

                    <!-- Sub-section: Ibu Kandung -->
                    <div class="p-5 rounded-2xl bg-pink-50/50 border border-pink-200 space-y-3">
                        <h4 class="font-extrabold text-xs text-pink-950 flex items-center gap-2">
                            <i class="fa-solid fa-person-dress text-pink-600"></i> Identitas Ibu Kandung
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Nama Lengkap Ibu</label>
                                <input type="text" name="nama_ibu" value="{{ old('nama_ibu', $warga?->nama_ibu) }}" placeholder="Nama lengkap ibu..."
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:border-sky-500 bg-white">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">NIK Ibu (16 Digit)</label>
                                <input type="text" name="nik_ibu" maxlength="16" value="{{ old('nik_ibu', $warga?->nik_ibu) }}" placeholder="16 digit NIK ibu..."
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono font-bold text-slate-900 focus:border-sky-500 bg-white">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Tempat Lahir Ibu</label>
                                <input type="text" name="tempat_lahir_ibu" value="{{ old('tempat_lahir_ibu', $warga?->tempat_lahir_ibu ?? 'Palanro') }}" placeholder="Kota/Kabupaten..."
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:border-sky-500 bg-white">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Tanggal Lahir Ibu</label>
                                <input type="date" name="tanggal_lahir_ibu" value="{{ old('tanggal_lahir_ibu', $warga?->tanggal_lahir_ibu ? $warga->tanggal_lahir_ibu->format('Y-m-d') : '') }}"
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:border-sky-500 bg-white">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Kewarganegaraan Ibu</label>
                                <select name="kewarganegaraan_ibu" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:border-sky-500 bg-white">
                                    <option value="WNI" {{ old('kewarganegaraan_ibu', $warga?->kewarganegaraan_ibu ?? 'WNI') == 'WNI' ? 'selected' : '' }}>WNI</option>
                                    <option value="WNA" {{ old('kewarganegaraan_ibu', $warga?->kewarganegaraan_ibu) == 'WNA' ? 'selected' : '' }}>WNA</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800 mb-1">Pekerjaan Ibu</label>
                                <input type="text" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu', $warga?->pekerjaan_ibu ?? 'Mengurus Rumah Tangga') }}" placeholder="Contoh: Mengurus Rumah Tangga..."
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:border-sky-500 bg-white">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-bold text-slate-800 mb-1">Alamat Ibu</label>
                                <input type="text" name="alamat_ibu" value="{{ old('alamat_ibu', $warga?->alamat_ibu ?? $warga?->alamat) }}" placeholder="Alamat tinggal ibu..."
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:border-sky-500 bg-white">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECTION 4: UNGGAH DOKUMEN BERKAS IDENTITAS -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center text-xs font-bold">
                            <i class="fa-solid fa-file-arrow-up"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">4. Berkas Dokumen Kependudukan</h3>
                            <p class="text-[11px] text-slate-500">Format: JPG, PNG, atau PDF (Maksimal 4MB per berkas)</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <!-- Foto KTP -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                            <span class="font-bold text-slate-800 block">Foto KTP Elektronik</span>
                            @if($warga && $warga->foto_ktp)
                                <a href="{{ asset('storage/' . $warga->foto_ktp) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sky-700 text-[11px] font-bold hover:underline mb-1">
                                    <i class="fa-solid fa-file-circle-check text-emerald-600"></i> Lihat Berkas KTP Tersimpan
                                </a>
                            @endif
                            <input type="file" name="foto_ktp" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                        </div>

                        <!-- Kartu Keluarga -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                            <span class="font-bold text-slate-800 block">Foto / Scan Kartu Keluarga (KK)</span>
                            @if($warga && $warga->foto_keluarga)
                                <a href="{{ asset('storage/' . $warga->foto_keluarga) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sky-700 text-[11px] font-bold hover:underline mb-1">
                                    <i class="fa-solid fa-file-circle-check text-emerald-600"></i> Lihat Berkas KK Tersimpan
                                </a>
                            @endif
                            <input type="file" name="foto_keluarga" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                        </div>

                        <!-- Pas Foto 2x3 Latar Biru -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                            <span class="font-bold text-slate-800 block">Pas Foto Formal (Latar Biru)</span>
                            @if($warga && $warga->pas_foto)
                                <a href="{{ asset('storage/' . $warga->pas_foto) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sky-700 text-[11px] font-bold hover:underline mb-1">
                                    <i class="fa-solid fa-image text-emerald-600"></i> Lihat Pas Foto Tersimpan
                                </a>
                            @endif
                            <input type="file" name="pas_foto" accept=".jpg,.jpeg,.png" class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                        </div>

                        <!-- Akta Kelahiran -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                            <span class="font-bold text-slate-800 block">Foto / Scan Akta Kelahiran</span>
                            @if($warga && $warga->foto_akte_kelahiran)
                                <a href="{{ asset('storage/' . $warga->foto_akte_kelahiran) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sky-700 text-[11px] font-bold hover:underline mb-1">
                                    <i class="fa-solid fa-file-circle-check text-emerald-600"></i> Lihat Akta Tersimpan
                                </a>
                            @endif
                            <input type="file" name="foto_akte_kelahiran" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                        </div>
                    </div>
                </div>

                <!-- TOMBOL SIMPAN -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs shadow-md hover:shadow-lg transition flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Profil & Data Warga
                    </button>
                </div>
            </form>
        </div>

        <!-- ============================================================== -->
        <!-- TAB 4: GANTI PASSWORD / KEAMANAN AKUN                          -->
        <!-- ============================================================== -->
        <div id="tab-keamanan" class="tab-profil-content hidden space-y-6">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs max-w-2xl mx-auto">
                <div class="flex items-center gap-3 pb-5 border-b border-slate-100">
                    <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-200 flex items-center justify-center text-base font-bold shadow-2xs">
                        <i class="fa-solid fa-shield-halved"></i>
                    </span>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Perbarui Kata Sandi Akun</h2>
                        <p class="text-xs text-slate-500">Amankan akun Anda dengan memperbarui kata sandi secara berkala.</p>
                    </div>
                </div>

                @if(session('success_password'))
                    <div class="mt-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-2.5 text-xs font-semibold">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-base flex-shrink-0"></i>
                        <span>{{ session('success_password') }}</span>
                    </div>
                @endif

                <form action="{{ route('profile.password.update') }}" method="POST" class="mt-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- Password Saat Ini -->
                    <div>
                        <label for="current_password" class="block text-xs font-bold text-slate-800 mb-1.5">
                            Password Saat Ini <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="current_password" id="current_password" required
                                placeholder="Masukkan password saat ini..."
                                class="w-full pl-3.5 pr-11 py-2.5 rounded-xl border border-slate-300 font-semibold text-xs text-slate-900 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 bg-white shadow-2xs transition @error('current_password') border-rose-400 bg-rose-50/50 @enderror">
                            <button type="button" onclick="togglePasswordVisibility('current_password', 'icon-current-pass')"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                                title="Tampilkan / Sembunyikan Password">
                                <i class="fa-regular fa-eye text-xs" id="icon-current-pass"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-rose-600 text-[11px] mt-1 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Password Baru -->
                    <div>
                        <label for="new_password" class="block text-xs font-bold text-slate-800 mb-1.5">
                            Password Baru <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="new_password" required minlength="8"
                                placeholder="Minimal 8 karakter..."
                                class="w-full pl-3.5 pr-11 py-2.5 rounded-xl border border-slate-300 font-semibold text-xs text-slate-900 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 bg-white shadow-2xs transition @error('password') border-rose-400 bg-rose-50/50 @enderror">
                            <button type="button" onclick="togglePasswordVisibility('new_password', 'icon-new-pass')"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                                title="Tampilkan / Sembunyikan Password">
                                <i class="fa-regular fa-eye text-xs" id="icon-new-pass"></i>
                            </button>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Gunakan kombinasi minimal 8 karakter dengan huruf dan angka untuk keamanan optimal.</p>
                        @error('password')
                            <p class="text-rose-600 text-[11px] mt-1 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password Baru -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-800 mb-1.5">
                            Konfirmasi Password Baru <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8"
                                placeholder="Ketik ulang password baru..."
                                class="w-full pl-3.5 pr-11 py-2.5 rounded-xl border border-slate-300 font-semibold text-xs text-slate-900 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 bg-white shadow-2xs transition">
                            <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'icon-confirm-pass')"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                                title="Tampilkan / Sembunyikan Password">
                                <i class="fa-regular fa-eye text-xs" id="icon-confirm-pass"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-100">
                        <button type="reset" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                            Reset Form
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs shadow-md hover:shadow-lg transition flex items-center gap-2">
                            <i class="fa-solid fa-lock"></i> Simpan Password Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
    function pindahTabProfil(tabId) {
        document.querySelectorAll('.tab-profil-content').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.tab-profil-btn').forEach(btn => {
            btn.classList.remove('bg-sky-600', 'text-white', 'shadow-xs');
            btn.classList.add('text-slate-600', 'hover:text-slate-900', 'hover:bg-slate-100');
        });

        const targetTab = document.getElementById(tabId);
        const targetBtn = document.getElementById('btn-' + tabId);
        if (targetTab) targetTab.classList.remove('hidden');
        if (targetBtn) {
            targetBtn.classList.add('bg-sky-600', 'text-white', 'shadow-xs');
            targetBtn.classList.remove('text-slate-600', 'hover:text-slate-900', 'hover:bg-slate-100');
        }
    }

    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!input || !icon) return;
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Auto switch tab berdasarkan URL Hash (#riwayat-surat, #riwayat-pengaduan, #biodata, #keamanan) atau jika ada error/notifikasi password
    document.addEventListener('DOMContentLoaded', () => {
        const hash = window.location.hash;
        const openKeamanan = {{ ($errors->has('current_password') || $errors->has('password') || session('success_password')) ? 'true' : 'false' }};

        if (openKeamanan || hash === '#keamanan' || hash === '#password' || hash === '#ganti-password') {
            pindahTabProfil('tab-keamanan');
        } else if (hash === '#riwayat-surat' || hash === '#surat') {
            pindahTabProfil('tab-riwayat-surat');
        } else if (hash === '#riwayat-pengaduan' || hash === '#pengaduan') {
            pindahTabProfil('tab-riwayat-pengaduan');
        } else if (hash === '#biodata' || hash === '#profil' || hash === '#edit-biodata') {
            pindahTabProfil('tab-biodata');
        }
    });
</script>
@endsection
