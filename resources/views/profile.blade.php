@extends('layouts.main')

@section('title', 'Profil Saya - Layanan Digital Kelurahan Palanro')

@section('content')
@php
    $isVerifiedWarga = $user->isVerifiedWarga();
    $statusVerifikasi = $warga?->status_verifikasi ?? 'belum_lengkap';
@endphp
<div class="min-h-screen bg-slate-50/60 py-6 sm:py-10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 sm:space-y-6">

        <!-- HEADER BANNER PROFIL -->
        <div class="bg-slate-900 text-white rounded-2xl sm:rounded-3xl p-5 sm:p-7 lg:p-8 shadow-xl border border-slate-800 relative overflow-hidden">
            <!-- Garis Aksen Gradient Tegas di Bagian Atas -->
            <div class="h-1.5 w-full bg-gradient-to-r from-sky-400 via-blue-500 to-indigo-500 absolute top-0 left-0 right-0"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5 lg:gap-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 min-w-0 flex-1">
                    <div class="relative shrink-0 group">
                        <div id="avatar-preview-container" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-slate-800 border-2 border-slate-700/80 flex items-center justify-center text-3xl sm:text-4xl text-sky-400 shadow-md overflow-hidden relative">
                            @if($user->foto_profil_url)
                                <img id="avatar-preview-img" src="{{ $user->foto_profil_url }}" alt="Foto Profil {{ $user->nama }}" class="w-full h-full object-cover">
                            @else
                                <i id="avatar-fallback-icon" class="fa-solid fa-circle-user"></i>
                                <img id="avatar-preview-img" src="" alt="Preview Foto Profil" class="w-full h-full object-cover hidden">
                            @endif
                            <div id="avatar-uploading-overlay" class="hidden absolute inset-0 bg-slate-900/75 items-center justify-center text-sky-400">
                                <i class="fa-solid fa-spinner fa-spin text-lg"></i>
                            </div>
                        </div>

                        <form id="form-upload-foto-profil" action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="file" name="foto_profil" id="input-foto-profil" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="previewDanUploadFotoProfil(this)">
                            <label for="input-foto-profil"
                                   class="absolute -bottom-1.5 -right-1.5 w-7 h-7 rounded-xl bg-sky-500 hover:bg-sky-400 text-white border-2 border-slate-900 flex items-center justify-center text-[11px] shadow-md cursor-pointer transition active:scale-95"
                                   title="Ubah Foto Profil (Maks. 2MB)">
                                <i class="fa-solid fa-camera"></i>
                            </label>
                        </form>

                        @if($user->foto_profil)
                            <form action="{{ route('profile.photo.delete') }}" method="POST" data-confirm="Hapus foto profil Anda?" data-confirm-title="Hapus Foto Profil" data-confirm-ok="Ya, Hapus">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="absolute -top-1.5 -right-1.5 w-6 h-6 rounded-lg bg-rose-500 hover:bg-rose-400 text-white border-2 border-slate-900 flex items-center justify-center text-[10px] shadow-md transition active:scale-95"
                                        title="Hapus Foto Profil">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1 w-full">
                        <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap mb-2">
                            <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-lg text-[10px] sm:text-[11px] font-black uppercase tracking-wider bg-sky-500/20 text-sky-300 border border-sky-400/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse shrink-0"></span>
                                {{ $user->role === 'warga' ? 'WARGA KELURAHAN' : strtoupper($user->role) }}
                            </span>
                            @if($warga && $warga->nik)
                                <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-lg text-[10px] sm:text-[11px] font-mono font-bold bg-slate-800 text-slate-200 border border-slate-700 max-w-full">
                                    <i class="fa-solid fa-id-card text-slate-400 text-[10px] shrink-0"></i>
                                    <span class="truncate">NIK: {{ $warga->nik }}</span>
                                </span>
                            @endif
                            @if($isVerifiedWarga)
                                <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-lg text-[10px] sm:text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                    <i class="fa-solid fa-circle-check text-[10px] shrink-0"></i> Akun Terverifikasi
                                </span>
                            @elseif($statusVerifikasi === 'menunggu')
                                <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-lg text-[10px] sm:text-[11px] font-bold bg-amber-500/20 text-amber-300 border border-amber-400/30">
                                    <i class="fa-solid fa-clock text-[10px] shrink-0"></i> Menunggu Verifikasi Admin
                                </span>
                            @elseif($statusVerifikasi === 'ditolak')
                                <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-lg text-[10px] sm:text-[11px] font-bold bg-rose-500/20 text-rose-300 border border-rose-400/30">
                                    <i class="fa-solid fa-circle-xmark text-[10px] shrink-0"></i> Verifikasi Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-lg text-[10px] sm:text-[11px] font-bold bg-amber-500/20 text-amber-300 border border-amber-400/30">
                                    <i class="fa-solid fa-user-pen text-[10px] shrink-0"></i> Biodata Belum Lengkap
                                </span>
                            @endif
                        </div>
                        <h1 class="text-lg sm:text-2xl font-black text-white tracking-tight break-words">
                            {{ $user->nama }}
                        </h1>
                        <div class="text-xs text-slate-300 mt-2.5 flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-2.5 flex-wrap">
                            <span class="inline-flex items-center gap-1.5 bg-slate-800/80 px-2.5 py-1.5 sm:py-1 rounded-lg border border-slate-700 text-slate-300 font-medium max-w-full min-w-0">
                                <i class="fa-regular fa-envelope text-sky-400 shrink-0"></i>
                                <span class="truncate">{{ $user->email }}</span>
                            </span>
                            @if($warga && $warga->no_hp)
                                <span class="inline-flex items-center gap-1.5 bg-slate-800/80 px-2.5 py-1.5 sm:py-1 rounded-lg border border-slate-700 text-slate-300 font-medium w-fit max-w-full">
                                    <i class="fa-brands fa-whatsapp text-emerald-400 shrink-0"></i>
                                    <span class="truncate">{{ $warga->no_hp }}</span>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($isVerifiedWarga)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:flex lg:items-center gap-2.5 w-full lg:w-auto lg:shrink-0 pt-4 lg:pt-0 border-t border-slate-800/80 lg:border-t-0">
                        <a href="{{ route('layanan') }}" class="px-4 py-2.5 rounded-xl bg-sky-500 hover:bg-sky-400 text-white font-extrabold text-xs shadow-md hover:shadow-sky-500/20 transition flex items-center justify-center gap-2 whitespace-nowrap active:scale-95">
                            <i class="fa-solid fa-file-circle-plus"></i> Buat Surat Baru
                        </a>
                        <a href="{{ route('pengaduan') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white font-extrabold text-xs border border-slate-700 hover:border-slate-600 transition flex items-center justify-center gap-2 whitespace-nowrap shadow-xs active:scale-95">
                            <i class="fa-solid fa-bullhorn text-amber-400"></i> Lapor Aduan
                        </a>
                    </div>
                @endif
            </div>
        </div>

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
        <div class="bg-white rounded-2xl p-1.5 sm:p-2 border border-slate-200/90 shadow-2xs flex items-center gap-1.5 overflow-x-auto text-xs font-bold [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            @if($isVerifiedWarga)
                <button type="button" onclick="pindahTabProfil('tab-riwayat-surat')" id="btn-tab-riwayat-surat"
                        class="tab-profil-btn shrink-0 px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl transition flex items-center gap-2 whitespace-nowrap bg-sky-600 text-white shadow-xs">
                    <i class="fa-solid fa-folder-open"></i>
                    <span>Riwayat Permohonan Surat</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/20 text-white">
                        {{ $riwayatSurat->total() }}
                    </span>
                </button>

                <button type="button" onclick="pindahTabProfil('tab-riwayat-pengaduan')" id="btn-tab-riwayat-pengaduan"
                        class="tab-profil-btn shrink-0 px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl transition flex items-center gap-2 whitespace-nowrap text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                    <i class="fa-solid fa-bullhorn"></i>
                    <span>Riwayat Aduan Warga</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-200 text-slate-700">
                        {{ $riwayatPengaduan->total() }}
                    </span>
                </button>
            @endif

            <button type="button" onclick="pindahTabProfil('tab-biodata')" id="btn-tab-biodata"
                    class="tab-profil-btn shrink-0 px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl transition flex items-center gap-2 whitespace-nowrap {{ $isVerifiedWarga ? 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' : 'bg-sky-600 text-white shadow-xs' }}">
                <i class="fa-solid fa-id-card"></i>
                <span>Biodata & Dokumen Kependudukan</span>
            </button>

            <button type="button" onclick="pindahTabProfil('tab-keamanan')" id="btn-tab-keamanan"
                    class="tab-profil-btn shrink-0 px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl transition flex items-center gap-2 whitespace-nowrap text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                <i class="fa-solid fa-lock"></i>
                <span>Ganti Password</span>
            </button>
        </div>

        <!-- ============================================================== -->
        <!-- TAB 1: RIWAYAT PERMOHONAN SURAT ANDA (DIPINDAHKAN KE SINI)     -->
        <!-- ============================================================== -->
        @if($isVerifiedWarga)
        <div id="tab-riwayat-surat" class="tab-profil-content space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs text-slate-500 px-1">
                <span class="font-bold text-slate-700 flex items-center gap-1.5 text-sm">
                    <i class="fa-solid fa-folder-open text-sky-600 shrink-0"></i> Riwayat Permohonan Surat Anda ({{ $riwayatSurat->total() }}):
                </span>
                <span class="text-[11px] text-slate-400 truncate">
                    @if($riwayatSurat->total() > 0)
                        Menampilkan {{ $riwayatSurat->firstItem() }}–{{ $riwayatSurat->lastItem() }} dari {{ $riwayatSurat->total() }} data
                    @else
                        Akun: {{ $user->nama }}
                    @endif
                </span>
            </div>

            @forelse($riwayatSurat as $surat)
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-slate-200/90 shadow-xs hover:border-sky-300 transition duration-150">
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
                            <div class="max-w-xl min-w-0">
                                <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider mb-0.5">Catatan Petugas Kelurahan:</span>
                                <span class="text-slate-700 italic leading-relaxed block break-words">
                                    {{ $surat->catatan ?: 'Permohonan surat berhasil dikirim dan menunggu verifikasi petugas pelayanan Kelurahan Palanro.' }}
                                </span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 flex-wrap shrink-0 w-full sm:w-auto">
                                @if($surat->lampiran)
                                    <a href="{{ asset('storage/' . $surat->lampiran) }}" target="_blank"
                                       class="inline-flex items-center justify-center gap-1.5 text-xs text-sky-700 hover:text-sky-800 font-bold bg-sky-50 px-3 py-2 rounded-xl border border-sky-200 transition w-full sm:w-auto text-center">
                                        <i class="fa-solid fa-paperclip"></i> Berkas Lampiran
                                    </a>
                                @endif
                                @if($surat->status === 'selesai')
                                    @if($surat->google_drive_file_id)
                                        <a href="https://drive.google.com/file/d/{{ $surat->google_drive_file_id }}/view" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center justify-center gap-1.5 text-xs text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 font-bold px-3.5 py-2 rounded-xl transition w-full sm:w-auto text-center">
                                            <i class="fa-brands fa-google-drive"></i> Tersimpan di Drive
                                        </a>
                                    @endif
                                    <a href="{{ route('layanan.cetak', $surat->id_pengajuan) }}" target="_blank"
                                       class="inline-flex items-center justify-center gap-1.5 text-xs text-white bg-sky-600 hover:bg-sky-700 font-bold px-4 py-2 rounded-xl shadow-xs transition w-full sm:w-auto text-center">
                                        <i class="fa-solid fa-print"></i> Pratinjau / Cetak Surat Resmi
                                    </a>
                                @elseif($surat->status === 'ditolak')
                                    <span class="inline-flex items-center justify-center gap-1.5 text-xs text-rose-700 bg-rose-50 border border-rose-200 font-bold px-3.5 py-2 rounded-xl cursor-not-allowed select-none w-full sm:w-auto text-center"
                                          title="Permohonan surat ditolak sehingga tidak dapat dicetak">
                                        <i class="fa-solid fa-ban"></i> Tidak Dapat Dicetak (Ditolak)
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center gap-1.5 text-xs text-slate-500 bg-slate-100 border border-slate-200 font-bold px-3.5 py-2 rounded-xl cursor-not-allowed select-none w-full sm:w-auto text-center"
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

            @if($riwayatSurat->hasPages())
                <div class="bg-white rounded-2xl p-3 sm:p-4 border border-slate-200/90 shadow-2xs">
                    {{ $riwayatSurat->links() }}
                </div>
            @endif
        </div>

        <!-- ============================================================== -->
        <!-- TAB 2: RIWAYAT PENGADUAN & ASPIRASI ANDA                       -->
        <!-- ============================================================== -->
        <div id="tab-riwayat-pengaduan" class="tab-profil-content hidden space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs text-slate-500 px-1">
                <span class="font-bold text-slate-700 flex items-center gap-1.5 text-sm">
                    <i class="fa-solid fa-bullhorn text-rose-600 shrink-0"></i> Riwayat Pengaduan & Aspirasi Warga ({{ $riwayatPengaduan->total() }}):
                </span>
                <span class="text-[11px] text-slate-400 truncate">
                    @if($riwayatPengaduan->total() > 0)
                        Menampilkan {{ $riwayatPengaduan->firstItem() }}–{{ $riwayatPengaduan->lastItem() }} dari {{ $riwayatPengaduan->total() }} data
                    @else
                        Akun: {{ $user->nama }}
                    @endif
                </span>
            </div>

            @forelse($riwayatPengaduan as $aduan)
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-slate-200/90 shadow-xs hover:border-sky-300 transition duration-150">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                        <div class="min-w-0">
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
                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 mt-1.5 break-words">
                                {{ $aduan->judul }}
                            </h3>
                        </div>

                        <!-- Status Badge -->
                        <div class="self-start sm:self-center shrink-0">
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
                            @if(count($aduan->all_fotos) > 0)
                                <div>
                                    <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider mb-1.5">
                                        Foto Bukti Terlampir ({{ count($aduan->all_fotos) }}):
                                    </span>
                                    <div class="grid {{ count($aduan->all_fotos) > 1 ? 'grid-cols-2' : 'grid-cols-1' }} gap-2">
                                        @foreach($aduan->all_fotos as $fotoItem)
                                            <a href="{{ asset('storage/' . $fotoItem) }}" target="_blank" class="block group relative overflow-hidden rounded-xl border border-slate-200 aspect-video bg-slate-100 shadow-2xs">
                                                <img src="{{ asset('storage/' . $fotoItem) }}" alt="Foto Aduan" class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white font-bold text-[11px] gap-1">
                                                    <i class="fa-solid fa-magnifying-glass-plus"></i> Lihat
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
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

            @if($riwayatPengaduan->hasPages())
                <div class="bg-white rounded-2xl p-3 sm:p-4 border border-slate-200/90 shadow-2xs">
                    {{ $riwayatPengaduan->links() }}
                </div>
            @endif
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
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 md:p-7 border border-slate-200 shadow-xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-bold shrink-0">
                                <i class="fa-solid fa-user-gear"></i>
                            </span>
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-900">1. Data Akun Pengguna</h3>
                                <p class="text-[11px] text-slate-500">Informasi nama pengguna dan alamat email terdaftar</p>
                            </div>
                        </div>
                        <button type="button" onclick="pindahTabProfil('tab-keamanan')" class="text-xs font-bold text-sky-600 hover:text-sky-800 flex items-center justify-center gap-1.5 px-3 py-2 sm:py-1.5 rounded-xl bg-sky-50 border border-sky-200 hover:bg-sky-100 transition w-full sm:w-fit">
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
                            <input type="email" name="email" id="input-email-profil" value="{{ old('email', $user->email) }}" data-original-email="{{ $user->email }}" oninput="cekPerubahanEmailProfil(this)" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs @error('email') border-rose-400 bg-rose-50/50 @enderror">
                            @error('email') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div id="wrap-email-current-password" class="sm:col-span-2 {{ old('email', $user->email) !== $user->email || $errors->has('current_password') ? '' : 'hidden' }}">
                            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 space-y-2">
                                <label for="email_current_password" class="block font-bold text-amber-900">
                                    Konfirmasi Password Saat Ini <span class="text-rose-600">*</span>
                                    <span class="font-normal text-amber-700 block text-[11px] mt-0.5">Diperlukan untuk keamanan saat mengubah alamat email akun.</span>
                                </label>
                                <input type="password" name="current_password" id="email_current_password" placeholder="Masukkan password akun Anda..."
                                       class="w-full px-3.5 py-2 rounded-xl border border-amber-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white shadow-2xs @error('current_password') border-rose-400 bg-rose-50/50 @enderror">
                                @error('current_password') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: IDENTITAS KEPENDUDUKAN (TABEL WARGA) -->
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 md:p-7 border border-slate-200 shadow-xs space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold shrink-0">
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
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 md:p-7 border border-slate-200 shadow-xs space-y-5 sm:space-y-6">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold shrink-0">
                            <i class="fa-solid fa-people-roof"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">3. Data Orang Tua (Ayah & Ibu Kandung)</h3>
                            <p class="text-[11px] text-slate-500">Dibutuhkan untuk berkas pernikahan (Model N1, N5)</p>
                        </div>
                    </div>

                    <!-- Sub-section: Ayah Kandung -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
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
                    <div class="p-4 sm:p-5 rounded-2xl bg-pink-50/50 border border-pink-200 space-y-3">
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
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 md:p-7 border border-slate-200 shadow-xs space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center text-xs font-bold shrink-0">
                            <i class="fa-solid fa-file-arrow-up"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">4. Berkas Dokumen Kependudukan</h3>
                            <p class="text-[11px] text-slate-500">Format: JPG, PNG, atau PDF (Maksimal 4MB per berkas)</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <!-- Foto KTP -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2 overflow-hidden">
                            <span class="font-bold text-slate-800 block">Foto KTP Elektronik</span>
                            @if($warga && $warga->foto_ktp)
                                <a href="{{ route('private.file', ['path' => $warga->foto_ktp]) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sky-700 text-[11px] font-bold hover:underline mb-1">
                                    <i class="fa-solid fa-file-circle-check text-emerald-600"></i> Lihat Berkas KTP Tersimpan
                                </a>
                            @endif
                            <input type="file" name="foto_ktp" accept=".jpg,.jpeg,.png,.pdf" onchange="previewDokumenProfil(this, 'preview-profil-ktp')" class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                            <div id="preview-profil-ktp" class="hidden pt-1"></div>
                        </div>

                        <!-- Kartu Keluarga -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2 overflow-hidden">
                            <span class="font-bold text-slate-800 block">Foto / Scan Kartu Keluarga (KK)</span>
                            @if($warga && $warga->foto_keluarga)
                                <a href="{{ route('private.file', ['path' => $warga->foto_keluarga]) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sky-700 text-[11px] font-bold hover:underline mb-1">
                                    <i class="fa-solid fa-file-circle-check text-emerald-600"></i> Lihat Berkas KK Tersimpan
                                </a>
                            @endif
                            <input type="file" name="foto_keluarga" accept=".jpg,.jpeg,.png,.pdf" onchange="previewDokumenProfil(this, 'preview-profil-kk')" class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                            <div id="preview-profil-kk" class="hidden pt-1"></div>
                        </div>

                        <!-- Pas Foto 2x3 Latar Biru -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2 overflow-hidden">
                            <span class="font-bold text-slate-800 block">Pas Foto Formal (Latar Biru)</span>
                            @if($warga && $warga->pas_foto)
                                <a href="{{ route('private.file', ['path' => $warga->pas_foto]) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sky-700 text-[11px] font-bold hover:underline mb-1">
                                    <i class="fa-solid fa-image text-emerald-600"></i> Lihat Pas Foto Tersimpan
                                </a>
                            @endif
                            <input type="file" name="pas_foto" accept=".jpg,.jpeg,.png" onchange="previewDokumenProfil(this, 'preview-profil-pasfoto')" class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                            <div id="preview-profil-pasfoto" class="hidden pt-1"></div>
                        </div>

                        <!-- Akta Kelahiran -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2 overflow-hidden">
                            <span class="font-bold text-slate-800 block">Foto / Scan Akta Kelahiran</span>
                            @if($warga && $warga->foto_akte_kelahiran)
                                <a href="{{ route('private.file', ['path' => $warga->foto_akte_kelahiran]) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sky-700 text-[11px] font-bold hover:underline mb-1">
                                    <i class="fa-solid fa-file-circle-check text-emerald-600"></i> Lihat Akta Tersimpan
                                </a>
                            @endif
                            <input type="file" name="foto_akte_kelahiran" accept=".jpg,.jpeg,.png,.pdf" onchange="previewDokumenProfil(this, 'preview-profil-akta')" class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                            <div id="preview-profil-akta" class="hidden pt-1"></div>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL SIMPAN -->
                <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 sm:gap-3 pt-2">
                    <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition text-center">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 text-center">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Profil & Data Warga
                    </button>
                </div>
            </form>

            <!-- SECTION 5: CADANGAN BERKAS KE GOOGLE DRIVE -->
            <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 md:p-7 border border-slate-200 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center text-sm font-bold shrink-0">
                            <i class="fa-brands fa-google-drive"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">5. Hubungkan Google Drive</h3>
                            <p class="text-[11px] text-slate-500">Simpan salinan berkas kependudukan serta surat resmi yang telah disetujui petugas secara otomatis ke Google Drive pribadi Anda.</p>
                        </div>
                    </div>

                    @if($user->isGoogleDriveConnected())
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold self-start sm:self-center">
                            <i class="fa-solid fa-circle-check"></i> Terhubung
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-600 text-[11px] font-bold self-start sm:self-center">
                            <i class="fa-regular fa-circle"></i> Belum Terhubung
                        </span>
                    @endif
                </div>

                @if($user->isGoogleDriveConnected())
                    <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <p class="text-xs font-bold text-slate-800">
                                Akun Google Drive Terhubung
                            </p>
                            <p class="text-xs text-slate-600">
                                Email Google: <span class="font-bold text-slate-900">{{ $user->google_drive_email ?: 'Terhubung' }}</span>
                            </p>
                            <p class="text-[11px] text-slate-500">
                                Salinan berkas kependudukan dan surat yang telah disetujui akan disimpan di folder <span class="font-semibold text-slate-700">Kelurahan Palanro - Berkas Warga</span> pada Google Drive Anda.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <form action="{{ route('profile.google_drive.sync') }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-cloud-arrow-up"></i> Cadangkan Berkas Sekarang
                                </button>
                            </form>

                            <form action="{{ route('profile.google_drive.disconnect') }}" method="POST" data-confirm="Apakah Anda yakin ingin memutuskan hubungan akun Google Drive dari profil ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs transition inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-link-slash"></i> Putuskan
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <p class="text-xs font-bold text-slate-800">Cadangkan Berkas & Surat Resmi Anda</p>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Hubungkan akun Google Drive Anda agar berkas kependudukan dan setiap surat yang telah disetujui petugas otomatis tersimpan ke penyimpanan pribadi Anda.
                            </p>
                        </div>
                        <a href="{{ route('profile.google_drive.connect') }}" class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-800 border border-slate-300 font-bold text-xs shadow-2xs transition inline-flex items-center justify-center gap-2 shrink-0">
                            <i class="fa-brands fa-google-drive text-blue-600"></i> Hubungkan Google Drive
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- TAB 4: GANTI PASSWORD / KEAMANAN AKUN                          -->
        <!-- ============================================================== -->
        <div id="tab-keamanan" class="tab-profil-content hidden space-y-6">
            <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-8 border border-slate-200 shadow-xs max-w-2xl mx-auto">
                <div class="flex items-center gap-3 pb-5 border-b border-slate-100">
                    <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-200 flex items-center justify-center text-base font-bold shadow-2xs shrink-0">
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
                        <p class="text-[11px] text-slate-400 mt-1">Sandi 8 karakter yang kuat harus menggabungkan huruf kapital, huruf kecil, angka, dan simbol.</p>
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
                    <div class="pt-3 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 sm:gap-3 border-t border-slate-100">
                        <button type="reset" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition text-center">
                            Reset Form
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 text-center">
                            <i class="fa-solid fa-lock"></i> Simpan Password Baru
                        </button>
                    </div>
                </form>
            </div>

            <!-- KEAMANAN SESI & PERANGKAT -->
            <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-8 border border-slate-200 shadow-xs max-w-2xl mx-auto">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <span class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center text-base font-bold shadow-2xs shrink-0">
                        <i class="fa-solid fa-laptop-file"></i>
                    </span>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Keamanan Sesi & Perangkat</h3>
                        <p class="text-xs text-slate-500">Keluarkan seluruh akses akun Anda yang sedang masuk pada perangkat lain.</p>
                    </div>
                </div>

                <form action="{{ route('profile.sessions.logout') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="session_password" class="block text-xs font-bold text-slate-800 mb-1.5">
                            Konfirmasi Password Akun <span class="text-rose-600">*</span>
                        </label>
                        <input type="password" name="session_password" id="session_password" required
                               placeholder="Masukkan password untuk mengeluarkan perangkat lain..."
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-xs text-slate-900 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-100 bg-white shadow-2xs transition @error('session_password') border-rose-400 bg-rose-50/50 @enderror">
                        @error('session_password')
                            <p class="text-rose-600 text-[11px] mt-1 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs shadow-md transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-right-from-bracket"></i> Keluar dari Semua Perangkat Lain
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
    function previewDokumenProfil(input, containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;

        if (!input.files || !input.files[0]) {
            container.innerHTML = '';
            container.classList.add('hidden');
            return;
        }

        const file = input.files[0];
        const fileSizeLabel = file.size >= 1024 * 1024
            ? (file.size / (1024 * 1024)).toFixed(2) + ' MB'
            : (file.size / 1024).toFixed(0) + ' KB';

        if (container.dataset.objectUrl) {
            URL.revokeObjectURL(container.dataset.objectUrl);
        }

        const objectUrl = URL.createObjectURL(file);
        container.dataset.objectUrl = objectUrl;
        const isImage = file.type.startsWith('image/');
        const safeName = file.name.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

        container.innerHTML = `
            <div class="flex items-center gap-3 p-2.5 rounded-xl bg-white border border-sky-200 shadow-2xs">
                ${isImage
                    ? `<a href="${objectUrl}" target="_blank" class="w-11 h-11 rounded-lg overflow-hidden border border-slate-200 shrink-0 block" title="Klik untuk perbesar">
                           <img src="${objectUrl}" alt="Preview ${safeName}" class="w-full h-full object-cover">
                       </a>`
                    : `<a href="${objectUrl}" target="_blank" class="w-11 h-11 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 flex items-center justify-center text-base shrink-0" title="Buka Pratinjau PDF">
                           <i class="fa-solid fa-file-pdf"></i>
                       </a>`
                }
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-bold text-slate-800 truncate">${safeName}</p>
                    <p class="text-[10px] text-slate-500">${fileSizeLabel} • <a href="${objectUrl}" target="_blank" class="text-sky-700 font-bold hover:underline">Lihat Pratinjau</a></p>
                </div>
            </div>
        `;
        container.classList.remove('hidden');
    }

    function previewDanUploadFotoProfil(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];

        if (file.size > 2 * 1024 * 1024) {
            if (typeof window.showReusableAlert === 'function') {
                window.showReusableAlert('Ukuran foto profil maksimal 2MB.', 'error', 'Ukuran File Terlalu Besar');
            }
            input.value = '';
            return;
        }

        const previewImg = document.getElementById('avatar-preview-img');
        const fallbackIcon = document.getElementById('avatar-fallback-icon');
        const overlay = document.getElementById('avatar-uploading-overlay');

        if (previewImg) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');
                if (fallbackIcon) fallbackIcon.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }

        if (overlay) {
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
        }

        document.getElementById('form-upload-foto-profil')?.submit();
    }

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

    function cekPerubahanEmailProfil(input) {
        const wrap = document.getElementById('wrap-email-current-password');
        const passInput = document.getElementById('email_current_password');
        if (!wrap || !passInput) return;

        const changed = input.value.trim() !== (input.dataset.originalEmail || '').trim();
        wrap.classList.toggle('hidden', !changed);
        passInput.required = changed;
    }

    // Auto switch tab berdasarkan URL Hash (#riwayat-surat, #riwayat-pengaduan, #biodata, #keamanan) atau jika ada error/notifikasi password
    document.addEventListener('DOMContentLoaded', () => {
        const hash = window.location.hash;
        const params = new URLSearchParams(window.location.search);
        const openKeamanan = {{ ($errors->has('current_password') || $errors->has('password') || $errors->has('session_password') || session('success_password')) ? 'true' : 'false' }};

        if (openKeamanan || hash === '#keamanan' || hash === '#password' || hash === '#ganti-password') {
            pindahTabProfil('tab-keamanan');
        } else if (hash === '#riwayat-surat' || hash === '#surat') {
            pindahTabProfil('tab-riwayat-surat');
        } else if (hash === '#riwayat-pengaduan' || hash === '#pengaduan') {
            pindahTabProfil('tab-riwayat-pengaduan');
        } else if (hash === '#biodata' || hash === '#profil' || hash === '#edit-biodata') {
            pindahTabProfil('tab-biodata');
        } else if (params.has('aduan_page')) {
            pindahTabProfil('tab-riwayat-pengaduan');
        } else if (params.has('surat_page')) {
            pindahTabProfil('tab-riwayat-surat');
        }
    });
</script>
@endsection
