@extends('layouts.admin')

@section('title', 'Detail Permohonan Surat - ' . $surat->id_pengajuan)
@section('page_title', 'Detail Layanan Surat')
@section('header_title', 'Rincian Formulir & Verifikasi Berkas')

@section('content')
<div class="space-y-6">

    <!-- TOP HEADER: NAVIGASI KEMBALI & STATUS TIKET -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <a href="{{ route('admin.surat') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-sky-600 transition">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Surat
                </a>
                <span class="text-slate-300">•</span>
                <span class="font-mono text-xs font-bold text-sky-700">{{ $surat->id_pengajuan }}</span>
            </div>
            
            <div class="flex items-center gap-3 flex-wrap">
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                    {{ $surat->jenis_surat }}
                </h2>
                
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
                        <i class="fa-solid fa-check"></i>
                        Selesai / Siap Cetak
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                        <i class="fa-solid fa-xmark"></i>
                        Ditolak
                    </span>
                @endif
            </div>

            <p class="text-xs text-slate-500 mt-1">
                Diajukan pada {{ \Carbon\Carbon::parse($surat->tanggal_pengajuan)->translatedFormat('l, d F Y') }} • Terdaftar di Sistem Informasi Kelurahan Palanro
            </p>
        </div>

        <!-- Tombol Aksi Cepat Cetak -->
        <div class="flex items-center gap-2.5 flex-wrap">
            @if($surat->status === 'selesai')
                <a href="{{ route('layanan.cetak', $surat->id_pengajuan) }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs transition flex items-center gap-2 shadow-xs">
                    <i class="fa-solid fa-print"></i> Pratinjau & Cetak Dokumen Resmi
                </a>
            @elseif($surat->status === 'ditolak')
                <span class="px-4 py-2.5 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 font-bold text-xs flex items-center gap-2 cursor-not-allowed select-none">
                    <i class="fa-solid fa-ban"></i> Surat Ditolak (Tidak Dapat Dicetak)
                </span>
            @else
                <span class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-500 border border-slate-200 font-bold text-xs flex items-center gap-2 cursor-not-allowed select-none" title="Ubah status ke Selesai terlebih dahulu sebelum mencetak surat">
                    <i class="fa-solid fa-lock"></i> Setujui (Selesai) untuk Mencetak
                </span>
            @endif
            @if($warga && $warga->no_hp)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $warga->no_hp) }}" target="_blank" class="px-3.5 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 font-bold text-xs transition flex items-center gap-1.5 shadow-2xs">
                    <i class="fa-brands fa-whatsapp text-sm"></i> WhatsApp Pemohon
                </a>
            @endif
        </div>
    </div>

    <!-- GRID LAYOUT 2 KOLOM -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- KOLOM KIRI (2/3): DETAIL DATA SESUAI FORMULIR DOKUMEN -->
        <div class="lg:col-span-2 space-y-6">

            <!-- 1. IDENTITAS CALON PENGANTIN / PEMOHON -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
                <div class="flex items-center gap-2.5 pb-3.5 border-b border-slate-100 mb-4">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-extrabold">
                        1
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Data Identitas Calon Pengantin (Pemohon)</h3>
                        <p class="text-[11px] text-slate-400">Data kependudukan warga terdaftar di Kelurahan Palanro</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Nama Lengkap & Alias</span>
                        <span class="font-extrabold text-slate-900 text-sm block mt-0.5">{{ $warga?->nama ?? '-' }}</span>
                        @if($warga?->binti)
                            <span class="text-[11px] text-slate-500 font-medium">Bin/Binti: {{ $warga->binti }}</span>
                        @endif
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Nomor Induk Kependudukan (NIK)</span>
                        <span class="font-mono font-bold text-slate-800 text-sm block mt-0.5">{{ $warga?->nik ?? '-' }}</span>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Jenis Kelamin</span>
                        <span class="inline-block mt-0.5 px-2.5 py-0.5 rounded-md font-bold text-[11px] {{ $warga?->jenis_kelamin == 'Laki-laki' ? 'bg-sky-50 text-sky-700' : 'bg-pink-50 text-pink-700' }}">
                            {{ $warga?->jenis_kelamin ?? '-' }}
                        </span>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Tempat & Tanggal Lahir</span>
                        <span class="font-bold text-slate-800 block mt-0.5">
                            {{ $warga?->tempat_lahir ?? '-' }}, {{ $warga?->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                        </span>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Kewarganegaraan & Agama</span>
                        <span class="font-bold text-slate-800 block mt-0.5">
                            {{ $warga?->kewarganegaraan ?? 'WNI' }} • {{ $warga?->agama ?? '-' }}
                        </span>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Pekerjaan</span>
                        <span class="font-bold text-slate-800 block mt-0.5">{{ $warga?->pekerjaan ?? '-' }}</span>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Status Pernikahan</span>
                        <span class="font-bold text-slate-800 capitalize block mt-0.5">
                            {{ $warga?->status_pernikahan ?? '-' }}
                            @if($warga?->nama_istri_suami_terdahulu)
                                <span class="text-slate-500 font-normal text-[11px] block">(Mantan Pasangan: {{ $warga->nama_istri_suami_terdahulu }})</span>
                            @endif
                        </span>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Nomor WhatsApp / HP</span>
                        @if($warga?->no_hp)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $warga->no_hp) }}" target="_blank" class="font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1.5 mt-0.5">
                                <i class="fa-brands fa-whatsapp text-sm"></i> {{ $warga->no_hp }}
                            </a>
                        @else
                            <span class="text-slate-400 italic block mt-0.5">-</span>
                        @endif
                    </div>

                    <div class="sm:col-span-2 pt-2 border-t border-slate-100">
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Alamat Domisili Lengkap</span>
                        <p class="font-semibold text-slate-800 mt-0.5 leading-relaxed">{{ $warga?->alamat ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- 2. DATA SPESIFIK SESUAI DOKUMEN & FORMULIR SURAT -->

            {{-- JIKA MODEL N1: DATA KEDUA ORANG TUA KANDUNG --}}
            @if($template === 'n1')
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
                    <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 inline-block mb-1">
                                Lampiran V Dirjen Bimas Islam No 473/2020
                            </span>
                            <h3 class="text-sm font-extrabold text-slate-900">Rincian Data Orang Tua Kandung (Model N1)</h3>
                        </div>
                    </div>

                    <!-- Data Ayah Kandung -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <h4 class="font-extrabold text-xs text-slate-900 mb-3 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs"><i class="fa-solid fa-user-tie"></i></span> Data Ayah Kandung
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Nama Lengkap & Alias Ayah:</span>
                                <span class="font-bold text-slate-800">{{ $warga?->nama_ayah ?? '-' }}</span>
                                @if(!empty($pasangan['bin_ayah']))
                                    <span class="text-[11px] text-slate-500 block">Bin: {{ $pasangan['bin_ayah'] }}</span>
                                @endif
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">NIK Ayah:</span>
                                <span class="font-mono font-bold text-slate-800">{{ $warga?->nik_ayah ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Tempat & Tanggal Lahir:</span>
                                <span class="font-medium text-slate-800">{{ $warga?->tempat_lahir_ayah ?? '-' }}, {{ $warga?->tanggal_lahir_ayah ? \Carbon\Carbon::parse($warga->tanggal_lahir_ayah)->translatedFormat('d-m-Y') : '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Kewarganegaraan & Agama:</span>
                                <span class="font-medium text-slate-800">{{ $warga?->kewarganegaraan_ayah ?? 'WNI' }} • {{ $warga?->agama_ayah ?? 'Islam' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Pekerjaan Ayah:</span>
                                <span class="font-medium text-slate-800">{{ $warga?->pekerjaan_ayah ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Alamat Ayah:</span>
                                <span class="font-medium text-slate-800">{{ $warga?->alamat_ayah ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Data Ibu Kandung -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <h4 class="font-extrabold text-xs text-slate-900 mb-3 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-pink-100 text-pink-700 flex items-center justify-center text-xs"><i class="fa-solid fa-person-dress"></i></span> Data Ibu Kandung
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Nama Lengkap & Alias Ibu:</span>
                                <span class="font-bold text-slate-800">{{ $warga?->nama_ibu ?? '-' }}</span>
                                @if(!empty($pasangan['binti_ibu']))
                                    <span class="text-[11px] text-slate-500 block">Binti: {{ $pasangan['binti_ibu'] }}</span>
                                @endif
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">NIK Ibu:</span>
                                <span class="font-mono font-bold text-slate-800">{{ $warga?->nik_ibu ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Tempat & Tanggal Lahir:</span>
                                <span class="font-medium text-slate-800">{{ $warga?->tempat_lahir_ibu ?? '-' }}, {{ $warga?->tanggal_lahir_ibu ? \Carbon\Carbon::parse($warga->tanggal_lahir_ibu)->translatedFormat('d-m-Y') : '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Kewarganegaraan & Agama:</span>
                                <span class="font-medium text-slate-800">{{ $warga?->kewarganegaraan_ibu ?? 'WNI' }} • {{ $warga?->agama_ibu ?? 'Islam' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Pekerjaan Ibu:</span>
                                <span class="font-medium text-slate-800">{{ $warga?->pekerjaan_ibu ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Alamat Ibu:</span>
                                <span class="font-medium text-slate-800">{{ $warga?->alamat_ibu ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            {{-- JIKA MODEL N2: PERMOHONAN KEHENDAK NIKAH & JADWAL AKAD --}}
            @elseif($template === 'n2')
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
                    <div class="pb-3 border-b border-slate-100">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-200 inline-block mb-1">
                            Lampiran VI Dirjen Bimas Islam No 473/2020
                        </span>
                        <h3 class="text-sm font-extrabold text-slate-900">Rincian Permohonan Kehendak Nikah (Model N2)</h3>
                    </div>

                    <!-- Calon Pasangan & Jadwal Akad -->
                    <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-200 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Calon Suami</span>
                            <span class="font-extrabold text-slate-900 text-sm block">{{ $detail['n2']['suami']['nama'] ?? ($warga?->nama ?? '-') }}</span>
                            <span class="text-[11px] text-slate-600">NIK: {{ $detail['n2']['suami']['nik'] ?? ($warga?->nik ?? '-') }}</span>
                            <div class="mt-1.5 space-y-0.5 text-slate-600 text-[11px]">
                                <p>TTL: {{ $detail['n2']['suami']['tempat_lahir'] ?? ($warga?->tempat_lahir ?? '-') }}, {{ $detail['n2']['suami']['tanggal_lahir'] ?? ($warga?->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->translatedFormat('d-m-Y') : '-') }}</p>
                                <p>Pekerjaan: {{ $detail['n2']['suami']['pekerjaan'] ?? ($warga?->pekerjaan ?? '-') }}</p>
                                <p>Alamat: {{ $detail['n2']['suami']['alamat'] ?? ($warga?->alamat ?? '-') }}</p>
                            </div>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Calon Istri</span>
                            <span class="font-extrabold text-slate-900 text-sm block">{{ $detail['n2']['istri']['nama'] ?? ($pasangan['nama'] ?: '-') }}</span>
                            <span class="text-[11px] text-slate-600">NIK: {{ $detail['n2']['istri']['nik'] ?? ($pasangan['nik'] ?: '-') }}</span>
                            <div class="mt-1.5 space-y-0.5 text-slate-600 text-[11px]">
                                <p>TTL: {{ $detail['n2']['istri']['tempat_lahir'] ?? ($pasangan['tempat_lahir'] ?: '-') }}, {{ $detail['n2']['istri']['tanggal_lahir'] ?? ($pasangan['tanggal_lahir'] ?: '-') }}</p>
                                <p>Pekerjaan: {{ $detail['n2']['istri']['pekerjaan'] ?? ($pasangan['pekerjaan'] ?: '-') }}</p>
                                <p>Alamat: {{ $detail['n2']['istri']['alamat'] ?? ($pasangan['alamat'] ?: '-') }}</p>
                            </div>
                        </div>

                        <div class="sm:col-span-2 pt-3 border-t border-indigo-200/80 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="bg-white p-3 rounded-xl border border-indigo-100">
                                <span class="text-indigo-800 font-bold block text-[10px] uppercase"><i class="fa-regular fa-calendar-check mr-1"></i> Rencana Hari/Tanggal & Jam Akad</span>
                                <span class="font-extrabold text-slate-900 text-xs block mt-0.5">{{ $detail['n2']['hari_tgl_akad'] ?? ($pasangan['hari_tgl_akad'] ?: '-') }}</span>
                            </div>
                            <div class="bg-white p-3 rounded-xl border border-indigo-100">
                                <span class="text-indigo-800 font-bold block text-[10px] uppercase"><i class="fa-solid fa-location-dot mr-1"></i> Tempat Pelaksanaan Akad Nikah</span>
                                <span class="font-extrabold text-slate-900 text-xs block mt-0.5">{{ $detail['n2']['tempat_akad'] ?? ($pasangan['tempat_akad'] ?: '-') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Berkas Persyaratan Terlampir (Checklist N2) -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <h4 class="font-bold text-xs text-slate-900 mb-2.5">Berkas Persyaratan Pemeriksaan (Lampiran N2):</h4>
                        <ul class="space-y-1.5 text-xs text-slate-700">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-600 text-xs"></i> 1. Surat pengantar nikah dari Desa / Kelurahan Palanro (Model N1)</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-600 text-xs"></i> 2. Persetujuan calon mempelai (Model N4)</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-600 text-xs"></i> 3. Fotokopi KTP & KK kedua calon pengantin</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-600 text-xs"></i> 4. Fotokopi akte kelahiran</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-600 text-xs"></i> 5. Pas foto 2x3 = 3 lembar berlatar belakang biru</li>
                        </ul>
                    </div>
                </div>

            {{-- JIKA MODEL N4: PERSETUJUAN KEDUA CALON PENGANTIN --}}
            @elseif($template === 'n4')
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
                    <div class="pb-3 border-b border-slate-100">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-teal-600 bg-teal-50 px-2 py-0.5 rounded border border-teal-200 inline-block mb-1">
                            Lampiran VIII Dirjen Bimas Islam No 473/2020
                        </span>
                        <h3 class="text-sm font-extrabold text-slate-900">Persetujuan Bersama Calon Pengantin (Model N4)</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Calon Suami -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs">
                            <h4 class="font-extrabold text-xs text-slate-900 mb-2 text-teal-800 flex items-center gap-1.5">
                                <i class="fa-solid fa-user"></i> A. Calon Suami
                            </h4>
                            <p class="font-bold text-slate-900 text-sm">{{ $detail['n4']['suami']['nama'] ?? ($warga?->nama ?? '-') }}</p>
                            @php
                                $binSuami = $detail['n4']['suami']['bin'] ?? ($pasangan['bin_ayah'] ?: ($warga?->binti ?: null));
                            @endphp
                            @if($binSuami)
                                <p class="text-[11px] text-slate-500">Bin: {{ $binSuami }}</p>
                            @endif
                            <div class="mt-2 space-y-1 text-slate-600 text-[11px]">
                                <p>NIK: {{ $detail['n4']['suami']['nik'] ?? ($warga?->nik ?? '-') }}</p>
                                <p>TTL: {{ $detail['n4']['suami']['tempat_lahir'] ?? ($warga?->tempat_lahir ?? '-') }}, {{ $detail['n4']['suami']['tanggal_lahir'] ?? ($warga?->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->translatedFormat('d-m-Y') : '-') }}</p>
                                <p>Agama: {{ $detail['n4']['suami']['agama'] ?? ($warga?->agama ?? '-') }}</p>
                                <p>Pekerjaan: {{ $detail['n4']['suami']['pekerjaan'] ?? ($warga?->pekerjaan ?? '-') }}</p>
                                <p>Alamat: {{ $detail['n4']['suami']['alamat'] ?? ($warga?->alamat ?? '-') }}</p>
                            </div>
                        </div>

                        <!-- Calon Istri -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs">
                            <h4 class="font-extrabold text-xs text-slate-900 mb-2 text-pink-800 flex items-center gap-1.5">
                                <i class="fa-solid fa-user"></i> B. Calon Istri
                            </h4>
                            <p class="font-bold text-slate-900 text-sm">{{ $detail['n4']['istri']['nama'] ?? ($pasangan['nama'] ?: '-') }}</p>
                            @php
                                $bintiIstri = $detail['n4']['istri']['binti'] ?? ($pasangan['binti'] ?: null);
                            @endphp
                            @if($bintiIstri)
                                <p class="text-[11px] text-slate-500">Binti: {{ $bintiIstri }}</p>
                            @endif
                            <div class="mt-2 space-y-1 text-slate-600 text-[11px]">
                                <p>NIK: {{ $detail['n4']['istri']['nik'] ?? ($pasangan['nik'] ?: '-') }}</p>
                                <p>TTL: {{ $detail['n4']['istri']['tempat_lahir'] ?? ($pasangan['tempat_lahir'] ?: '-') }}, {{ $detail['n4']['istri']['tanggal_lahir'] ?? ($pasangan['tanggal_lahir'] ?: '-') }}</p>
                                <p>Kewarganegaraan: {{ $detail['n4']['istri']['kewarganegaraan'] ?? ($pasangan['kewarganegaraan'] ?: 'WNI') }}</p>
                                <p>Agama: {{ $detail['n4']['istri']['agama'] ?? ($pasangan['agama'] ?: 'Islam') }}</p>
                                <p>Pekerjaan: {{ $detail['n4']['istri']['pekerjaan'] ?? ($pasangan['pekerjaan'] ?: '-') }}</p>
                                <p>Alamat: {{ $detail['n4']['istri']['alamat'] ?? ($pasangan['alamat'] ?: '-') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Teks Komitmen Pernyataan -->
                    <div class="p-4 rounded-2xl bg-teal-50/70 border border-teal-200 text-xs text-teal-950">
                        <span class="font-extrabold block text-teal-900 mb-1">Pernyataan Kesadaran Suka Rela:</span>
                        <p class="italic leading-relaxed">
                            "Menyatakan dengan sesungguhnya bahwa atas dasar suka rela, dengan kesadaran sendiri, tanpa ada paksaan dari siapapun juga, setuju untuk melangsungkan pernikahan."
                        </p>
                    </div>
                </div>

            {{-- JIKA MODEL N5: SURAT IZIN ORANG TUA LENGKAP 4 BAGIAN --}}
            @elseif($template === 'n5')
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
                    <div class="pb-3 border-b border-slate-100">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-purple-600 bg-purple-50 px-2 py-0.5 rounded border border-purple-200 inline-block mb-1">
                            Lampiran IX Dirjen Bimas Islam No 473/2020
                        </span>
                        <h3 class="text-sm font-extrabold text-slate-900">Rincian Surat Izin Orang Tua Lengkap (Model N5)</h3>
                    </div>

                    <!-- 1. Ayah Kandung & A. Ibu Kandung -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <!-- Ayah -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                            <h4 class="font-extrabold text-xs text-slate-900 mb-2 flex items-center gap-1.5 text-purple-900">
                                <span class="w-5 h-5 rounded bg-purple-100 text-purple-700 flex items-center justify-center text-xs font-bold">1</span> 1. Data Ayah Kandung
                            </h4>
                            <p class="font-bold text-slate-900">{{ $detail['n5']['ayah']['nama'] ?? ($warga?->nama_ayah ?: '-') }}</p>
                            @php
                                $binAyahN5 = $detail['n5']['ayah']['bin'] ?? ($pasangan['bin_ayah'] ?: null);
                            @endphp
                            @if($binAyahN5)
                                <p class="text-[11px] text-slate-500">Bin: {{ $binAyahN5 }}</p>
                            @endif
                            <div class="mt-2 space-y-1 text-slate-600 text-[11px]">
                                <p>NIK: {{ $detail['n5']['ayah']['nik'] ?? ($warga?->nik_ayah ?: '-') }}</p>
                                <p>TTL: {{ $detail['n5']['ayah']['tempat_lahir'] ?? ($warga?->tempat_lahir_ayah ?: '-') }}, {{ $detail['n5']['ayah']['tanggal_lahir'] ?? ($warga?->tanggal_lahir_ayah ? \Carbon\Carbon::parse($warga->tanggal_lahir_ayah)->translatedFormat('d-m-Y') : '-') }}</p>
                                <p>Kewarganegaraan: {{ $detail['n5']['ayah']['kewarganegaraan'] ?? ($warga?->kewarganegaraan_ayah ?: 'WNI') }} • Agama: {{ $detail['n5']['ayah']['agama'] ?? ($warga?->agama_ayah ?: 'Islam') }}</p>
                                <p>Pekerjaan: {{ $detail['n5']['ayah']['pekerjaan'] ?? ($warga?->pekerjaan_ayah ?: '-') }}</p>
                                <p>Alamat: {{ $detail['n5']['ayah']['alamat'] ?? ($warga?->alamat_ayah ?: ($warga?->alamat ?: '-')) }}</p>
                            </div>
                        </div>

                        <!-- Ibu -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                            <h4 class="font-extrabold text-xs text-slate-900 mb-2 flex items-center gap-1.5 text-purple-900">
                                <span class="w-5 h-5 rounded bg-purple-100 text-purple-700 flex items-center justify-center text-xs font-bold">A</span> A. Data Ibu Kandung
                            </h4>
                            <p class="font-bold text-slate-900">{{ $detail['n5']['ibu']['nama'] ?? ($warga?->nama_ibu ?: '-') }}</p>
                            @php
                                $bintiIbuN5 = $detail['n5']['ibu']['binti'] ?? ($pasangan['binti_ibu'] ?: null);
                            @endphp
                            @if($bintiIbuN5)
                                <p class="text-[11px] text-slate-500">Binti: {{ $bintiIbuN5 }}</p>
                            @endif
                            <div class="mt-2 space-y-1 text-slate-600 text-[11px]">
                                <p>NIK: {{ $detail['n5']['ibu']['nik'] ?? ($warga?->nik_ibu ?: '-') }}</p>
                                <p>TTL: {{ $detail['n5']['ibu']['tempat_lahir'] ?? ($warga?->tempat_lahir_ibu ?: '-') }}, {{ $detail['n5']['ibu']['tanggal_lahir'] ?? ($warga?->tanggal_lahir_ibu ? \Carbon\Carbon::parse($warga->tanggal_lahir_ibu)->translatedFormat('d-m-Y') : '-') }}</p>
                                <p>Kewarganegaraan: {{ $detail['n5']['ibu']['kewarganegaraan'] ?? ($warga?->kewarganegaraan_ibu ?: 'WNI') }} • Agama: {{ $detail['n5']['ibu']['agama'] ?? ($warga?->agama_ibu ?: 'Islam') }}</p>
                                <p>Pekerjaan: {{ $detail['n5']['ibu']['pekerjaan'] ?? ($warga?->pekerjaan_ibu ?: '-') }}</p>
                                <p>Alamat: {{ $detail['n5']['ibu']['alamat'] ?? ($warga?->alamat_ibu ?: ($warga?->alamat ?: '-')) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian Tengah: Anak Kandung yang Diberi Izin -->
                    <div class="p-4 rounded-2xl bg-purple-50/70 border border-purple-200 text-xs">
                        <h4 class="font-extrabold text-purple-950 mb-1 flex items-center gap-1.5">
                            <i class="fa-solid fa-child-reaching text-purple-600"></i> Adalah Ayah dan Ibu Kandung / Wali / Pengampu Dari :
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-2 text-slate-700 text-[11px]">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Nama Lengkap & Alias Anak:</span>
                                <span class="font-bold text-slate-900 text-xs">{{ $detail['n5']['anak']['nama'] ?? ($warga?->nama ?? '-') }}</span>
                                @php
                                    $binAnak = $detail['n5']['anak']['bin_binti'] ?? ($pasangan['bin_binti_anak'] ?: ($warga?->binti ?: ($warga?->nama_ayah ?: null)));
                                @endphp
                                @if($binAnak)
                                    <span class="text-slate-500 block">Bin/Binti: {{ $binAnak }}</span>
                                @endif
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">NIK Anak:</span>
                                <span class="font-mono font-bold text-slate-900">{{ $detail['n5']['anak']['nik'] ?? ($warga?->nik ?? '-') }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Tempat & Tanggal Lahir:</span>
                                <span>{{ $detail['n5']['anak']['tempat_lahir'] ?? ($warga?->tempat_lahir ?? '-') }}, {{ $detail['n5']['anak']['tanggal_lahir'] ?? ($warga?->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->translatedFormat('d-m-Y') : '-') }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Kewarganegaraan & Agama:</span>
                                <span>{{ $detail['n5']['anak']['kewarganegaraan'] ?? ($warga?->kewarganegaraan ?? 'WNI') }} • {{ $detail['n5']['anak']['agama'] ?? ($warga?->agama ?? 'Islam') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian Bawah: Calon Pasangan yang Disetujui -->
                    <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200 text-xs">
                        <h4 class="font-extrabold text-emerald-950 mb-1 flex items-center gap-1.5">
                            <i class="fa-solid fa-heart text-emerald-600"></i> Memberikan Izin Kepada Anak Kami Untuk Melakukan Pernikahan Dengan :
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-2 text-slate-700 text-[11px]">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Nama Calon Pasangan:</span>
                                <span class="font-bold text-slate-900 text-xs">{{ $detail['n5']['pasangan']['nama'] ?? ($pasangan['nama'] ?: '-') }}</span>
                                @php
                                    $bintiPasangan = $detail['n5']['pasangan']['binti'] ?? ($pasangan['binti'] ?: null);
                                @endphp
                                @if($bintiPasangan)
                                    <span class="text-slate-500 block">Bin/Binti: {{ $bintiPasangan }}</span>
                                @endif
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">NIK Calon Pasangan:</span>
                                <span class="font-mono font-bold text-slate-900">{{ $detail['n5']['pasangan']['nik'] ?? ($pasangan['nik'] ?: '-') }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Tempat & Tanggal Lahir:</span>
                                <span>{{ $detail['n5']['pasangan']['tempat_lahir'] ?? ($pasangan['tempat_lahir'] ?: '-') }}, {{ $detail['n5']['pasangan']['tanggal_lahir'] ?? ($pasangan['tanggal_lahir'] ?: '-') }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Kewarganegaraan & Agama:</span>
                                <span class="font-bold text-slate-800">{{ $detail['n5']['pasangan']['kewarganegaraan'] ?? ($pasangan['kewarganegaraan'] ?: 'WNI') }} • {{ $detail['n5']['pasangan']['agama'] ?? ($pasangan['agama'] ?: 'Islam') }}</span>
                            </div>
                            <div class="sm:col-span-2">
                                <span class="text-slate-400 block text-[10px]">Alamat Calon Pasangan:</span>
                                <span>{{ $detail['n5']['pasangan']['alamat'] ?? ($pasangan['alamat'] ?: '-') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tanda Tangan Dual Signature Resmi -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs">
                        <span class="font-bold text-slate-900 block mb-2 text-[11px]">Format Pengesahan Tanda Tangan:</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-center text-[11px] pt-2">
                            <div>
                                <p class="font-bold text-slate-800">Ayah / Wali / Pengampu</p>
                                <p class="mt-8 text-slate-400 font-mono">..........................................</p>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800">Palanro, {{ \Carbon\Carbon::parse($surat->tanggal_pengajuan)->translatedFormat('d F Y') }}<br>Ibu / Wali / Pengampu</p>
                                <p class="mt-5 text-slate-400 font-mono">..........................................</p>
                            </div>
                        </div>
                    </div>
                </div>

            {{-- JIKA CATIN SEHAT: PUSKESMAS PALANRO --}}
            @elseif($template === 'catin')
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
                    <div class="pb-3 border-b border-slate-100">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200 inline-block mb-1">
                            Pemeriksaan Kesehatan Calon Pengantin (PCS)
                        </span>
                        <h3 class="text-sm font-extrabold text-slate-900">Rincian Pengantar Catin Sehat Puskesmas Palanro</h3>
                    </div>

                    <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200 text-xs space-y-3">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-emerald-900">Instansi Tujuan:</span>
                            <span class="font-extrabold text-slate-900">Yth. Kepala UPT Puskesmas Palanro di Palanro</span>
                        </div>
                        <p class="text-slate-700 leading-relaxed text-[11px]">
                            "Dengan hormat dimohon bantuan saudara (i), agar calon pengantin berikut dapat diberikan pelayanan catin sehat (PCS), sebagai salah satu persyaratan untuk dinikahkan:"
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <!-- A. Calon Istri -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                            <h4 class="font-extrabold text-xs text-slate-900 mb-2 text-pink-700 flex items-center gap-1.5">
                                <i class="fa-solid fa-person-dress"></i> A. Calon Istri
                            </h4>
                            <p class="font-bold text-slate-900 text-sm">{{ $detail['catin']['istri']['nama'] ?? ($pasangan['nama'] ?: ($warga?->jenis_kelamin === 'Perempuan' ? $warga?->nama : '-')) }}</p>
                            <div class="mt-2 space-y-1 text-slate-600 text-[11px]">
                                <p>NIK: {{ $detail['catin']['istri']['nik'] ?? ($pasangan['nik'] ?: ($warga?->jenis_kelamin === 'Perempuan' ? $warga?->nik : '-')) }}</p>
                                <p>TTL: {{ $detail['catin']['istri']['tempat_lahir'] ?? ($pasangan['tempat_lahir'] ?: ($warga?->jenis_kelamin === 'Perempuan' ? $warga?->tempat_lahir : '-')) }}, {{ $detail['catin']['istri']['tanggal_lahir'] ?? ($pasangan['tanggal_lahir'] ?: ($warga?->jenis_kelamin === 'Perempuan' ? ($warga?->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->translatedFormat('d-m-Y') : '-') : '-')) }}</p>
                                <p>Pekerjaan: {{ $detail['catin']['istri']['pekerjaan'] ?? ($pasangan['pekerjaan'] ?: ($warga?->jenis_kelamin === 'Perempuan' ? $warga?->pekerjaan : '-')) }}</p>
                                <p>Alamat: {{ $detail['catin']['istri']['alamat'] ?? ($pasangan['alamat'] ?: ($warga?->jenis_kelamin === 'Perempuan' ? $warga?->alamat : '-')) }}</p>
                            </div>
                        </div>

                        <!-- B. Calon Suami -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                            <h4 class="font-extrabold text-xs text-slate-900 mb-2 text-sky-700 flex items-center gap-1.5">
                                <i class="fa-solid fa-person"></i> B. Calon Suami
                            </h4>
                            <p class="font-bold text-slate-900 text-sm">{{ $detail['catin']['suami']['nama'] ?? ($warga?->jenis_kelamin === 'Laki-laki' ? $warga?->nama : ($pasangan['nama'] ?: '-')) }}</p>
                            <div class="mt-2 space-y-1 text-slate-600 text-[11px]">
                                <p>NIK: {{ $detail['catin']['suami']['nik'] ?? ($warga?->jenis_kelamin === 'Laki-laki' ? $warga?->nik : ($pasangan['nik'] ?: '-')) }}</p>
                                <p>TTL: {{ $detail['catin']['suami']['tempat_lahir'] ?? ($warga?->jenis_kelamin === 'Laki-laki' ? $warga?->tempat_lahir : ($pasangan['tempat_lahir'] ?: '-')) }}, {{ $detail['catin']['suami']['tanggal_lahir'] ?? ($warga?->jenis_kelamin === 'Laki-laki' ? ($warga?->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->translatedFormat('d-m-Y') : '-') : ($pasangan['tanggal_lahir'] ?: '-')) }}</p>
                                <p>Pekerjaan: {{ $detail['catin']['suami']['pekerjaan'] ?? ($warga?->jenis_kelamin === 'Laki-laki' ? $warga?->pekerjaan : ($pasangan['pekerjaan'] ?: '-')) }}</p>
                                <p>Alamat: {{ $detail['catin']['suami']['alamat'] ?? ($warga?->jenis_kelamin === 'Laki-laki' ? $warga?->alamat : ($pasangan['alamat'] ?: '-')) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            {{-- JIKA SURAT KETERANGAN USAHA (SKU) --}}
            @elseif($template === 'sku')
                @php
                    $skuSubf = $detail['sku']['subformat'] ?? 'offline';
                    $isSkuOnline = ($skuSubf === 'online' || $skuSubf === 'oss');
                @endphp
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
                    <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200 inline-block mb-1">
                                Pelayanan Usaha Mikro / Kecil (UMK)
                            </span>
                            <h3 class="text-sm font-extrabold text-slate-900">Rincian Surat Keterangan Usaha (SKU)</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold border {{ $isSkuOnline ? 'bg-sky-100 text-sky-800 border-sky-300' : 'bg-emerald-100 text-emerald-800 border-emerald-300' }}">
                            {{ $isSkuOnline ? '2. Online (OSS / NIB)' : '1. Offline (Resmi Kelurahan)' }}
                        </span>
                    </div>

                    @if($isSkuOnline)
                        {{-- RINCIAN SKU ONLINE (SISTEM OSS / NIB) --}}
                        <div class="space-y-4 text-xs">
                            <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200 flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="text-emerald-900 text-[10px] font-extrabold uppercase block">Permohonan Untuk</span>
                                    <span class="font-extrabold text-emerald-950">
                                        @if(isset($detail['sku']['permohonan_untuk']) && is_array($detail['sku']['permohonan_untuk']))
                                            {{ implode(', ', $detail['sku']['permohonan_untuk']) }}
                                        @else
                                            {{ $detail['sku']['permohonan_untuk'] ?? 'Penerbitan NIB' }}
                                        @endif
                                    </span>
                                </div>
                                <div>
                                    <span class="text-emerald-900 text-[10px] font-extrabold uppercase block">Bentuk Perusahaan</span>
                                    <span class="font-extrabold text-emerald-950">{{ $detail['sku']['bentuk_perusahaan'] ?? 'Perseorangan' }}</span>
                                </div>
                                <div>
                                    <span class="text-emerald-900 text-[10px] font-extrabold uppercase block">Petugas Pendamping</span>
                                    <span class="font-bold text-emerald-900">{{ $detail['sku']['petugas_nama'] ?? 'YUHANISU, S.Sos.' }}</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-1.5">
                                    <span class="text-slate-400 block text-[10px] font-bold uppercase">I. Data Pemohon OSS</span>
                                    <p class="font-extrabold text-slate-900 text-sm">{{ $detail['sku']['nama'] ?? ($warga?->nama ?? '-') }}</p>
                                    <p class="text-slate-600 font-mono text-[11px]">NIK: {{ $detail['sku']['nik'] ?? ($warga?->nik ?? '-') }}</p>
                                    <p class="text-slate-600">Alamat: {{ $detail['sku']['alamat'] ?? ($warga?->alamat ?? '-') }}</p>
                                    <p class="text-slate-600">Desa/Kec/Kab: {{ $detail['sku']['desa_kelurahan'] ?? 'TAKKALASI' }}, {{ $detail['sku']['kecamatan'] ?? 'BALUSU' }}, {{ $detail['sku']['kabupaten_kota'] ?? 'BARRU' }}</p>
                                    <p class="text-slate-700 font-semibold pt-1 border-t border-slate-200">Email: <span class="font-mono text-sky-700">{{ $detail['sku']['email'] ?? '-' }}</span></p>
                                    @if(!empty($detail['sku']['password_email']))
                                        <p class="text-slate-500 font-mono text-[11px]">Pass Email: {{ $detail['sku']['password_email'] }}</p>
                                    @endif
                                    @if(!empty($detail['sku']['akun_oss']))
                                        <p class="text-slate-700 font-semibold">Akun OSS: <span class="font-mono">{{ $detail['sku']['akun_oss'] }}</span></p>
                                    @endif
                                    <p class="text-slate-700 font-semibold">No. HP/WA: <span class="font-mono">{{ $detail['sku']['no_hp'] ?? ($warga?->no_hp ?? '-') }}</span></p>
                                </div>

                                <div class="p-4 rounded-2xl bg-emerald-50/50 border border-emerald-200 space-y-1.5">
                                    <span class="text-emerald-800 block text-[10px] font-bold uppercase">II. Data Usaha & Lokasi</span>
                                    <p class="font-extrabold text-emerald-950 text-sm">{{ $detail['sku']['nama_usaha'] ?? ($detail['sku']['jenis_usaha'] ?? '-') }}</p>
                                    <p class="text-emerald-900">Alamat Usaha: {{ $detail['sku']['alamat_usaha'] ?? '-' }}</p>
                                    <p class="text-emerald-900 font-mono font-bold">KBLI: {{ $detail['sku']['kbli'] ?? '-' }}</p>
                                    @if(!empty($detail['sku']['deskripsi_kbli']))
                                        <p class="text-[11px] text-emerald-800 italic leading-snug">"{{ $detail['sku']['deskripsi_kbli'] }}"</p>
                                    @endif
                                    @if(!empty($detail['sku']['npwp']))
                                        <p class="text-emerald-900 font-mono text-[11px]">NPWP: {{ $detail['sku']['npwp'] }}</p>
                                    @endif
                                    <div class="pt-1 border-t border-emerald-200 grid grid-cols-1 sm:grid-cols-2 gap-1 text-[11px] text-emerald-900">
                                        <span>Luas: <strong>{{ $detail['sku']['luas_tempat'] ?? '-' }}</strong></span>
                                        <span>Status: <strong>{{ $detail['sku']['status_tempat'] ?? '-' }}</strong></span>
                                        <span class="col-span-2">Tenaga Kerja: <strong>L: {{ $detail['sku']['tenaga_kerja_l'] ?? 0 }} org | P: {{ $detail['sku']['tenaga_kerja_p'] ?? 0 }} org</strong></span>
                                    </div>
                                </div>

                                <div class="sm:col-span-2 p-4 rounded-2xl bg-amber-50/60 border border-amber-200 flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <span class="text-amber-800 block text-[10px] font-bold uppercase">III. Rencana Investasi</span>
                                        <p class="text-slate-800 font-semibold mt-0.5">
                                            Modal Usaha: <strong class="text-amber-900 font-mono font-bold">{{ $detail['sku']['modal_usaha'] ?? '-' }}</strong> | 
                                            Kapasitas: <strong class="text-amber-900 font-mono font-bold">{{ $detail['sku']['kapasitas'] ?? '-' }}</strong> (Satuan: {{ $detail['sku']['satuan_kapasitas'] ?? 'Rp.' }})
                                        </p>
                                    </div>
                                    @if($surat->status === 'selesai')
                                        <a href="{{ route('layanan.cetak', $surat->id_pengajuan) }}?sub=online" target="_blank" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center gap-1.5 shadow-2xs">
                                            <i class="fa-solid fa-print"></i> Cetak Format OSS (NIB)
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- RINCIAN SKU OFFLINE (KONVENSIONAL) --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">Nama Pemilik Usaha</span>
                                <span class="font-extrabold text-slate-900 text-sm block">{{ $detail['sku']['nama'] ?? ($warga?->nama ?? '-') }}</span>
                                <span class="text-[11px] text-slate-600 font-mono">NIK: {{ $detail['sku']['nik'] ?? ($warga?->nik ?? '-') }}</span>
                                <p class="text-[11px] text-slate-600 mt-1">Pekerjaan: {{ $detail['sku']['pekerjaan'] ?? ($warga?->pekerjaan ?? '-') }}</p>
                            </div>

                            <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
                                <span class="text-emerald-800 block text-[10px] font-bold uppercase">Jenis / Bidang Usaha</span>
                                <span class="font-extrabold text-slate-900 text-sm block">{{ $detail['sku']['jenis_usaha'] ?? 'Jual Minuman' }}</span>
                                <span class="text-[11px] text-slate-600 block mt-1">Keperluan: {{ $detail['sku']['keperluan'] ?? 'Kelengkapan Legalitas Usaha' }}</span>
                            </div>

                            <div class="sm:col-span-2 p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-slate-400 block text-[10px] font-bold uppercase">Alamat Lokasi Tempat Usaha</span>
                                    <span class="font-bold text-slate-800 block mt-0.5">{{ $detail['sku']['alamat_usaha'] ?? ($warga?->alamat ?? '-') }}</span>
                                </div>
                                @if($surat->status === 'selesai')
                                    <a href="{{ route('layanan.cetak', $surat->id_pengajuan) }}?sub=offline" target="_blank" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center gap-1.5 shadow-2xs">
                                        <i class="fa-solid fa-print"></i> Cetak Format Offline
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

            {{-- JIKA SURAT KETERANGAN TIDAK MAMPU (SKTM) --}}
            @elseif($template === 'sktm')
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
                    <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-600 bg-amber-50 px-2 py-0.5 rounded border border-amber-200 inline-block mb-1">
                                Pelayanan Bantuan Kesejahteraan Warga
                            </span>
                            <h3 class="text-sm font-extrabold text-slate-900">Rincian Surat Keterangan Tidak Mampu (SKTM)</h3>
                        </div>
                        @php
                            $subf = $detail['sktm']['subformat'] ?? 'bpjs';
                            $subfLabel = match($subf) {
                                'bpjs', 'keluarga' => '1. BPJS (Tabel Keluarga)',
                                'pelajar', 'dengan_ortu' => '2. Pelajar (Data Ortu/Wali)',
                                default => '3. Umum (Perorangan)',
                            };
                            $badgeColor = match($subf) {
                                'bpjs', 'keluarga' => 'bg-teal-100 text-teal-800 border-teal-200',
                                'pelajar', 'dengan_ortu' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                                default => 'bg-sky-100 text-sky-800 border-sky-200',
                            };
                        @endphp
                        <span class="text-xs font-bold px-2.5 py-1 rounded-lg border {{ $badgeColor }}">
                            Format: {{ $subfLabel }}
                        </span>
                    </div>

                    <!-- Identitas Pemohon SKTM (Jika Format Pelajar atau Umum) -->
                    @if(!empty($detail['sktm']['nama']) && (!empty($detail['sktm']['nik']) || in_array($subf, ['pelajar', 'umum', 'perorangan', 'dengan_ortu'])))
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">Nama Pemohon</span>
                                <span class="font-bold text-slate-900">{{ $detail['sktm']['nama'] }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">TTL / Agama</span>
                                <span class="font-bold text-slate-800">{{ $detail['sktm']['tempat_lahir'] ?? '-' }}, {{ $detail['sktm']['tanggal_lahir'] ?? '-' }}</span>
                                <span class="text-slate-500 block text-[11px]">{{ $detail['sktm']['agama'] ?? 'Islam' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold uppercase">Pekerjaan / NIK</span>
                                <span class="font-bold text-slate-800">{{ $detail['sktm']['pekerjaan'] ?? '-' }}</span>
                                <span class="text-slate-500 block text-[11px] font-mono">{{ $detail['sktm']['nik'] ?? '-' }}</span>
                            </div>
                        </div>
                    @endif

                    @if(!empty($detail['sktm']['orang_tua']['nama_ayah']) && $detail['sktm']['orang_tua']['nama_ayah'] !== '-')
                        <!-- Data Orang Tua SKTM -->
                        <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-200 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div>
                                <span class="text-indigo-800 block text-[10px] font-bold uppercase">Nama Ayah / Pekerjaan</span>
                                <span class="font-bold text-slate-900">{{ $detail['sktm']['orang_tua']['nama_ayah'] }}</span>
                                <span class="text-[11px] text-slate-500 block">Pekerjaan: {{ $detail['sktm']['orang_tua']['pekerjaan_ayah'] ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-indigo-800 block text-[10px] font-bold uppercase">Nama Ibu / Pekerjaan</span>
                                <span class="font-bold text-slate-900">{{ $detail['sktm']['orang_tua']['nama_ibu'] ?? '-' }}</span>
                                <span class="text-[11px] text-slate-500 block">Pekerjaan: {{ $detail['sktm']['orang_tua']['pekerjaan_ibu'] ?? 'MRT' }}</span>
                            </div>
                        </div>
                    @endif

                    @if(!empty($detail['sktm']['anggota_keluarga']) && count($detail['sktm']['anggota_keluarga']) > 0)
                        <!-- Tabel Anggota Keluarga SKTM -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs border border-slate-200 rounded-xl overflow-hidden">
                                <thead class="bg-slate-100 text-slate-800 font-bold">
                                    <tr>
                                        <th class="p-2 text-center w-10">No</th>
                                        <th class="p-2 text-left">Nama Anggota</th>
                                        <th class="p-2 text-left">Alamat Lingkungan</th>
                                        <th class="p-2 text-left">Tempat / Tgl Lahir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($detail['sktm']['anggota_keluarga'] as $idx => $anggota)
                                        <tr class="border-t border-slate-100">
                                            <td class="p-2 text-center font-bold">{{ $idx + 1 }}</td>
                                            <td class="p-2 font-bold text-slate-900">{{ $anggota['nama'] ?? '-' }}</td>
                                            <td class="p-2 text-slate-600">{{ $anggota['alamat'] ?? '-' }}</td>
                                            <td class="p-2 text-slate-600">{{ $anggota['ttl'] ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            {{-- JIKA SURAT KETERANGAN KEMATIAN --}}
            @elseif($template === 'kematian')
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
                    <div class="pb-3 border-b border-slate-100">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-rose-600 bg-rose-50 px-2 py-0.5 rounded border border-rose-200 inline-block mb-1">
                            Pencatatan Peristiwa Kependudukan
                        </span>
                        <h3 class="text-sm font-extrabold text-slate-900">Rincian Surat Keterangan Kematian</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <!-- Data Almarhum -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Nama Almarhum</span>
                            <span class="font-extrabold text-slate-900 text-sm block">{{ $detail['kematian']['nama_almarhum'] ?? 'ILYAS SAID' }}</span>
                            <span class="text-[11px] text-slate-600 block mt-1">Umur: {{ $detail['kematian']['umur'] ?? '-' }}</span>
                            <span class="text-[11px] text-slate-600 block mt-0.5">Alamat: {{ $detail['kematian']['alamat_almarhum'] ?? '-' }}</span>
                        </div>

                        <!-- Peristiwa Kematian -->
                        <div class="p-4 rounded-2xl bg-rose-50/70 border border-rose-200">
                            <span class="text-rose-800 block text-[10px] font-bold uppercase">Peristiwa Kematian</span>
                            <span class="font-extrabold text-slate-900 text-sm block">{{ $detail['kematian']['hari_meninggal'] ?? 'Minggu' }}, {{ $detail['kematian']['tanggal_meninggal'] ?? '-' }}</span>
                            <span class="text-[11px] text-slate-700 block mt-1">Tempat: {{ $detail['kematian']['tempat_meninggal'] ?? 'Rumah' }}</span>
                            <span class="text-[11px] text-rose-700 font-bold block mt-0.5">Penyebab: {{ $detail['kematian']['sebab_meninggal'] ?? 'Sakit' }}</span>
                        </div>

                        <!-- Data Pelapor -->
                        <div class="sm:col-span-2 p-4 rounded-2xl bg-sky-50/70 border border-sky-200 grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <div>
                                <span class="text-sky-800 block text-[10px] font-bold uppercase">Nama Pelapor</span>
                                <span class="font-extrabold text-slate-900">{{ $detail['kematian']['nama_pelapor'] ?? ($warga?->nama ?? '-') }}</span>
                            </div>
                            <div>
                                <span class="text-sky-800 block text-[10px] font-bold uppercase">NIK Pelapor</span>
                                <span class="font-mono font-bold text-slate-900">{{ $detail['kematian']['nik_pelapor'] ?? ($warga?->nik ?? '-') }}</span>
                            </div>
                            <div>
                                <span class="text-sky-800 block text-[10px] font-bold uppercase">Hubungan Pelapor</span>
                                <span class="font-bold text-sky-900">{{ $detail['kematian']['hubungan_pelapor'] ?? 'Istri' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($template === 'hilang')
                <!-- DETAIL PERSYARATAN: SURAT KETERANGAN PENGANTAR HILANG -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
                    <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-extrabold">
                                2
                            </span>
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-900">Rincian Laporan Dokumen / Barang Hilang</h3>
                                <p class="text-[11px] text-slate-400">Data keterangan kehilangan untuk pengantar ke kepolisian</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-blue-50 text-blue-700 border border-blue-200">
                            Pengantar Hilang
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Nama & NIK Pelapor</span>
                            <span class="font-extrabold text-slate-900 text-sm block">{{ $detail['hilang']['nama'] ?? ($warga?->nama ?? '-') }}</span>
                            <span class="text-[11px] text-slate-600 font-mono">NIK: {{ $detail['hilang']['nik'] ?? ($warga?->nik ?? '-') }}</span>
                            <p class="text-[11px] text-slate-600 mt-1">TTL: {{ $detail['hilang']['tempat_lahir'] ?? '-' }}, {{ $detail['hilang']['tanggal_lahir'] ?? '-' }}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-blue-50/70 border border-blue-200">
                            <span class="text-blue-800 block text-[10px] font-bold uppercase">Barang / Dokumen Hilang</span>
                            <span class="font-extrabold text-slate-900 text-sm block">{{ $detail['hilang']['barang_hilang'] ?? '-' }}</span>
                            <span class="text-[11px] text-slate-600 block mt-1">Nomor Dokumen: <strong class="font-mono text-slate-800">{{ $detail['hilang']['nomor_dokumen_hilang'] ?? '-' }}</strong></span>
                            <span class="text-[11px] text-slate-600 block">Lokasi: {{ $detail['hilang']['lokasi_kehilangan'] ?? '-' }}</span>
                        </div>
                        <div class="sm:col-span-2 p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Alamat & Lingkungan</span>
                            <span class="font-bold text-slate-800 block">{{ $detail['hilang']['alamat'] ?? ($warga?->alamat ?? '-') }} (Lingkungan {{ $detail['hilang']['lingkungan'] ?? '-' }})</span>
                        </div>
                    </div>
                </div>
            @elseif($template === 'tidak_berada')
                <!-- DETAIL PERSYARATAN: SURAT KETERANGAN TIDAK BERADA DI TEMPAT -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
                    <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-cyan-100 text-cyan-700 flex items-center justify-center text-xs font-extrabold">
                                2
                            </span>
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-900">Rincian Keterangan Tidak Berada Di Tempat</h3>
                                <p class="text-[11px] text-slate-400">Keterangan warga yang sedang bekerja di luar negeri / luar kota</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-cyan-50 text-cyan-700 border border-cyan-200">
                            Tidak Berada di Tempat
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Nama & NIK Penduduk</span>
                            <span class="font-extrabold text-slate-900 text-sm block">{{ $detail['tidak_berada']['nama'] ?? ($warga?->nama ?? '-') }}</span>
                            <span class="text-[11px] text-slate-600 font-mono">NIK: {{ $detail['tidak_berada']['nik'] ?? ($warga?->nik ?? '-') }}</span>
                            <p class="text-[11px] text-slate-600 mt-1">Pekerjaan: {{ $detail['tidak_berada']['pekerjaan'] ?? '-' }}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-cyan-50/70 border border-cyan-200">
                            <span class="text-cyan-800 block text-[10px] font-bold uppercase">Keberadaan Saat Ini</span>
                            <span class="font-extrabold text-slate-900 text-sm block">{{ $detail['tidak_berada']['lokasi_sekarang'] ?? 'MALAYSIA' }}</span>
                            <span class="text-[11px] text-slate-600 block mt-1">Status: {{ $detail['tidak_berada']['keterangan_keberadaan'] ?? '-' }}</span>
                        </div>
                        <div class="sm:col-span-2 p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Alamat Asal di Palanro</span>
                            <span class="font-bold text-slate-800 block">{{ $detail['tidak_berada']['alamat'] ?? ($warga?->alamat ?? '-') }} (Lingkungan {{ $detail['tidak_berada']['lingkungan'] ?? '-' }})</span>
                        </div>
                    </div>
                </div>
            @elseif($template === 'rekomendasi')
                <!-- DETAIL PERSYARATAN: SURAT REKOMENDASI KEGIATAN -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
                    <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-violet-100 text-violet-700 flex items-center justify-center text-xs font-extrabold">
                                2
                            </span>
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-900">Rincian Rekomendasi Kegiatan / Event</h3>
                                <p class="text-[11px] text-slate-400">Data acara atau izin keramaian yang direkomendasikan Lurah</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-violet-50 text-violet-700 border border-violet-200">
                            Rekomendasi Kegiatan
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-3.5 rounded-2xl bg-violet-50/70 border border-violet-200 sm:col-span-2">
                            <span class="text-violet-800 block text-[10px] font-bold uppercase">Nama Kegiatan / Event</span>
                            <span class="font-extrabold text-slate-900 text-base block">{{ $detail['rekomendasi']['kegiatan'] ?? '-' }}</span>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Nama Ketua / Penanggung Jawab</span>
                            <span class="font-extrabold text-slate-900 text-sm block">{{ $detail['rekomendasi']['nama_ketua'] ?? ($warga?->nama ?? '-') }}</span>
                            <span class="text-[11px] text-slate-600 block mt-1">Tembusan: {{ $detail['rekomendasi']['tembusan'] ?? 'Camat Mallusetasi' }}</span>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Waktu & Tempat Pelaksanaan</span>
                            <span class="font-bold text-slate-800 block">{{ $detail['rekomendasi']['hari_tgl_kegiatan'] ?? '-' }}</span>
                            <span class="text-[11px] text-slate-600 block mt-1">Lokasi: {{ $detail['rekomendasi']['tempat_pelaksanaan'] ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            @elseif($template === 'pekerjaan')
                <!-- DETAIL PERSYARATAN: SURAT KETERANGAN PEKERJAAN -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
                    <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-extrabold">
                                2
                            </span>
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-900">Rincian Perubahan / Keterangan Status Pekerjaan</h3>
                                <p class="text-[11px] text-slate-400">Data pekerjaan lama dan konfirmasi status pekerjaan baru warga</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200">
                            Keterangan Pekerjaan
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Nama & NIK Penduduk</span>
                            <span class="font-extrabold text-slate-900 text-sm block">{{ $detail['pekerjaan']['nama'] ?? ($warga?->nama ?? '-') }}</span>
                            <span class="text-[11px] text-slate-600 font-mono">NIK: {{ $detail['pekerjaan']['nik'] ?? ($warga?->nik ?? '-') }}</span>
                            <p class="text-[11px] text-slate-600 mt-1">TTL: {{ $detail['pekerjaan']['tempat_lahir'] ?? '-' }}, {{ $detail['pekerjaan']['tanggal_lahir'] ?? '-' }}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-amber-50/70 border border-amber-200">
                            <span class="text-amber-800 block text-[10px] font-bold uppercase">Status Pekerjaan</span>
                            <div class="mt-1 space-y-1">
                                <p><span class="text-slate-500">Pekerjaan Lama:</span> <strong class="text-slate-900">{{ $detail['pekerjaan']['pekerjaan_lama'] ?? '-' }}</strong></p>
                                <p><span class="text-slate-500">Pekerjaan Sekarang:</span> <strong class="text-amber-700">{{ $detail['pekerjaan']['pekerjaan_sekarang'] ?? '-' }}</strong></p>
                            </div>
                        </div>
                        <div class="sm:col-span-2 p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                            <span class="text-slate-400 block text-[10px] font-bold uppercase">Alamat & Lingkungan</span>
                            <span class="font-bold text-slate-800 block">{{ $detail['pekerjaan']['alamat'] ?? ($warga?->alamat ?? '-') }} (Lingkungan {{ $detail['pekerjaan']['lingkungan'] ?? '-' }})</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- 3. KETERANGAN KEPERLUAN & BERKAS PERSYARATAN -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-3">
                <h4 class="font-extrabold text-xs text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-paperclip text-sky-600"></i> Uraian Keperluan & Berkas Lampiran
                </h4>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs">
                    <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider mb-1">Keperluan Pemohon:</span>
                    <p class="text-slate-800 leading-relaxed whitespace-pre-line">{{ $surat->clean_keperluan ?: $surat->keperluan }}</p>
                </div>

                @if($surat->lampiran)
                    <div class="p-4 rounded-2xl bg-sky-50 border border-sky-200 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-sky-600 text-white flex items-center justify-center text-lg">
                                <i class="fa-solid fa-file-pdf"></i>
                            </div>
                            <div>
                                <span class="font-bold text-slate-900 text-xs block">Berkas Lampiran Terunggah</span>
                                <span class="text-[11px] text-slate-500 font-mono">{{ basename($surat->lampiran) }}</span>
                            </div>
                        </div>
                        <a href="{{ asset('storage/' . $surat->lampiran) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs">
                            <i class="fa-solid fa-download"></i> Unduh / Buka Berkas
                        </a>
                    </div>
                @endif
            </div>

        </div>

        <!-- KOLOM KANAN (1/3): PANEL VERIFIKASI & UPDATE STATUS PETUGAS -->
        <div class="space-y-6">
            
            <!-- FORM UPDATE STATUS & CATATAN PETUGAS -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 mb-4">
                    <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-stamp"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Panel Verifikasi Petugas</h3>
                        <p class="text-[11px] text-slate-400">Pembaruan status & catatan verifikasi</p>
                    </div>
                </div>

                <form action="{{ route('admin.surat.status', $surat->id_pengajuan) }}" method="POST" class="space-y-4 text-xs">
                    @csrf

                    <!-- Status Permohonan (Pilihan Ikon FontAwesome Interaktif) -->
                    <div class="relative" id="custom-status-dropdown">
                        <label class="block font-bold text-slate-800 mb-1.5">
                            Status Permohonan <span class="text-rose-600 font-bold">*</span>
                        </label>
                        
                        <input type="hidden" name="status" id="input-status" value="{{ $surat->status }}" required>

                        <!-- Dropdown Trigger Button -->
                        <button type="button" 
                                id="status-dropdown-button"
                                onclick="toggleStatusDropdown()"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 hover:border-slate-400 bg-white flex items-center justify-between text-left transition shadow-2xs focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500">
                            <div class="flex items-center gap-2.5" id="status-selected-display">
                                @if($surat->status == 'menunggu')
                                    <span class="w-6 h-6 rounded-md bg-amber-100 text-amber-700 flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-regular fa-clock"></i>
                                    </span>
                                    <span class="font-extrabold text-slate-900 text-xs">Menunggu Verifikasi Berkas</span>
                                @elseif($surat->status == 'proses')
                                    <span class="w-6 h-6 rounded-md bg-sky-100 text-sky-700 flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                    </span>
                                    <span class="font-extrabold text-slate-900 text-xs">Sedang Diproses Petugas</span>
                                @elseif($surat->status == 'selesai')
                                    <span class="w-6 h-6 rounded-md bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </span>
                                    <span class="font-extrabold text-slate-900 text-xs">Selesai / Siap Diterbitkan & Dicetak</span>
                                @else
                                    <span class="w-6 h-6 rounded-md bg-rose-100 text-rose-700 flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                    </span>
                                    <span class="font-extrabold text-slate-900 text-xs">Ditolak / Berkas Tidak Lengkap</span>
                                @endif
                            </div>
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs transition duration-200" id="status-chevron"></i>
                        </button>

                        <!-- Dropdown Options Menu -->
                        <div id="status-dropdown-menu" 
                             class="absolute left-0 right-0 top-full mt-1.5 bg-white rounded-2xl border border-slate-200 shadow-xl z-30 p-1.5 space-y-1 hidden">
                            
                            <!-- Option 1: Proses -->
                            <button type="button" 
                                    onclick="pilihStatus('proses', 'Sedang Diproses Petugas', 'fa-solid fa-arrows-rotate', 'text-sky-700', 'bg-sky-100')"
                                    class="w-full px-3 py-2 rounded-xl flex items-center justify-between text-left hover:bg-slate-50 transition group status-option {{ $surat->status == 'proses' ? 'bg-slate-50' : '' }}"
                                    data-status="proses">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-bold shrink-0">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                    </span>
                                    <div>
                                        <span class="font-extrabold text-slate-900 text-xs block">Sedang Diproses Petugas</span>
                                        <span class="text-[10px] text-slate-400 block">Berkas disetujui, draf sedang disiapkan</span>
                                    </div>
                                </div>
                                <i class="fa-solid fa-check text-sky-600 text-xs status-check {{ $surat->status == 'proses' ? '' : 'hidden' }}"></i>
                            </button>

                            <!-- Option 3: Selesai -->
                            <button type="button" 
                                    onclick="pilihStatus('selesai', 'Selesai / Siap Diterbitkan & Dicetak', 'fa-solid fa-circle-check', 'text-emerald-700', 'bg-emerald-100')"
                                    class="w-full px-3 py-2 rounded-xl flex items-center justify-between text-left hover:bg-slate-50 transition group status-option {{ $surat->status == 'selesai' ? 'bg-slate-50' : '' }}"
                                    data-status="selesai">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold shrink-0">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </span>
                                    <div>
                                        <span class="font-extrabold text-slate-900 text-xs block">Selesai / Siap Diterbitkan & Dicetak</span>
                                        <span class="text-[10px] text-slate-400 block">Tandatangan & stempel siap dicetak</span>
                                    </div>
                                </div>
                                <i class="fa-solid fa-check text-sky-600 text-xs status-check {{ $surat->status == 'selesai' ? '' : 'hidden' }}"></i>
                            </button>

                            <!-- Option 4: Ditolak -->
                            <button type="button" 
                                    onclick="pilihStatus('ditolak', 'Ditolak / Berkas Tidak Lengkap', 'fa-solid fa-circle-xmark', 'text-rose-700', 'bg-rose-100')"
                                    class="w-full px-3 py-2 rounded-xl flex items-center justify-between text-left hover:bg-slate-50 transition group status-option {{ $surat->status == 'ditolak' ? 'bg-slate-50' : '' }}"
                                    data-status="ditolak">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center text-xs font-bold shrink-0">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                    </span>
                                    <div>
                                        <span class="font-extrabold text-slate-900 text-xs block">Ditolak / Berkas Tidak Lengkap</span>
                                        <span class="text-[10px] text-slate-400 block">Persyaratan tidak memenuhi kriteria</span>
                                    </div>
                                </div>
                                <i class="fa-solid fa-check text-sky-600 text-xs status-check {{ $surat->status == 'ditolak' ? '' : 'hidden' }}"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1.5">
                            Catatan Resmi Peturah / Petugas Loket:
                        </label>
                        <textarea name="catatan" id="input-catatan-surat" rows="4" placeholder="Tuliskan catatan hasil verifikasi berkas, kelengkapan persyaratan, atau petunjuk bagi pemohon..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-900 focus:outline-none focus:border-sky-500 leading-relaxed">{{ old('catatan', $surat->catatan) }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs transition duration-150 shadow-md shadow-sky-600/30 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Status Permohonan
                    </button>
                </form>
            </div>

            <!-- KARTU INFORMASI ADMINISTRASI KANTOR -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4 text-xs">
                <h4 class="font-extrabold text-slate-900 pb-2.5 border-b border-slate-100 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-sky-600"></i> Informasi Pelayanan
                </h4>

                <div class="space-y-2.5 text-slate-600 text-[11px]">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Instansi Penerbit:</span>
                        <span class="font-bold text-slate-800">Kelurahan Palanro</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Kecamatan:</span>
                        <span class="font-bold text-slate-800">Mallusetasi</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Kabupaten:</span>
                        <span class="font-bold text-slate-800">Barru, Sul-Sel</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Pejabat Pengesah:</span>
                        <span class="font-bold text-slate-800">Khaerul Ihwan, S.Kom., M.AP</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Waktu Pelayanan:</span>
                        <span class="font-bold text-emerald-700">1 - 2 Hari Kerja</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400">Biaya Administrasi:</span>
                        <span class="font-extrabold text-emerald-600">Gratis (Rp 0,-)</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    @if($surat->status === 'selesai')
                        <a href="{{ route('layanan.cetak', $surat->id_pengajuan) }}" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold transition flex items-center justify-center gap-2 text-xs">
                            <i class="fa-solid fa-file-pdf text-rose-600"></i> Buka Halaman Cetak Surat
                        </a>
                    @elseif($surat->status === 'ditolak')
                        <div class="w-full py-2.5 px-3 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 font-bold flex items-center justify-center gap-2 text-xs cursor-not-allowed select-none">
                            <i class="fa-solid fa-ban"></i> Ditolak — Tidak Dapat Dicetak
                        </div>
                    @else
                        <div class="w-full py-2.5 px-3 rounded-xl bg-slate-100 text-slate-500 border border-slate-200 font-bold flex items-center justify-center gap-2 text-xs cursor-not-allowed select-none">
                            <i class="fa-solid fa-lock"></i> Belum Disetujui untuk Cetak
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </div>

</div>

<script>
    function toggleStatusDropdown() {
        const menu = document.getElementById('status-dropdown-menu');
        const chevron = document.getElementById('status-chevron');
        if (menu) {
            menu.classList.toggle('hidden');
            if (chevron) {
                chevron.classList.toggle('rotate-180');
            }
        }
    }

    function tutupStatusDropdown() {
        const menu = document.getElementById('status-dropdown-menu');
        const chevron = document.getElementById('status-chevron');
        if (menu && !menu.classList.contains('hidden')) {
            menu.classList.add('hidden');
            if (chevron) chevron.classList.remove('rotate-180');
        }
    }

    const SURAT_DEFAULT_NOTES = {
        proses: 'Berkas persyaratan telah diverifikasi dan disetujui. Permohonan surat sedang dalam proses penyusunan draf dan penomoran oleh petugas Kelurahan Palanro.',
        selesai: 'Surat resmi Kelurahan Palanro telah selesai diproses, ditandatangani, dan siap diterbitkan/dicetak oleh pemohon.',
        ditolak: 'Mohon maaf, permohonan surat ditolak karena berkas atau data persyaratan belum lengkap/sesuai. Silakan perbaiki dan ajukan kembali.'
    };

    function pilihStatus(val, label, iconClass, iconColor, bgClass) {
        const input = document.getElementById('input-status');
        if (input) input.value = val;

        const catatanInput = document.getElementById('input-catatan-surat');
        if (catatanInput && SURAT_DEFAULT_NOTES[val]) {
            catatanInput.value = SURAT_DEFAULT_NOTES[val];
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

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            tutupStatusDropdown();
        }
    });
</script>
@endsection

