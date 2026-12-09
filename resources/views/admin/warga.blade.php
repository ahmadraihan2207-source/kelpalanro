@extends('layouts.admin')

@section('title', 'Data Kependudukan Warga')
@section('page_title', 'Data Warga')
@section('header_title', 'Direktori & Master Data Kependudukan')

@section('content')
<div class="space-y-6">

    <!-- 1. STATISTIK RINGKASAN KEPENDUDUKAN -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Warga -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 text-xl shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Warga</span>
                <span class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-tight block">{{ number_format($totalWarga ?? 0, 0, ',', '.') }}</span>
                <span class="text-[10px] text-slate-500 font-medium">Terdaftar di Palanro</span>
            </div>
        </div>

        <!-- Laki-laki -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-sky-50 border border-sky-100 flex items-center justify-center text-sky-600 text-xl shrink-0">
                <i class="fa-solid fa-mars"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Laki-Laki</span>
                <span class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-tight block">{{ number_format($totalLaki ?? 0, 0, ',', '.') }}</span>
                <span class="text-[10px] text-sky-600 font-semibold">{{ $totalWarga > 0 ? round(($totalLaki / $totalWarga) * 100, 1) : 0 }}% Populasi</span>
            </div>
        </div>

        <!-- Perempuan -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600 text-xl shrink-0">
                <i class="fa-solid fa-venus"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Perempuan</span>
                <span class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-tight block">{{ number_format($totalPerempuan ?? 0, 0, ',', '.') }}</span>
                <span class="text-[10px] text-rose-600 font-semibold">{{ $totalWarga > 0 ? round(($totalPerempuan / $totalWarga) * 100, 1) : 0 }}% Populasi</span>
            </div>
        </div>

        <!-- Akun Portal Aktif -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 text-xl shrink-0">
                <i class="fa-solid fa-user-check"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Akun Portal</span>
                <span class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-tight block">{{ number_format($totalAkun ?? 0, 0, ',', '.') }}</span>
                <span class="text-[10px] text-emerald-600 font-semibold">Bisa Login Mandiri</span>
            </div>
        </div>
    </div>

    <!-- 2. FILTER & PENCARIAN DATA WARGA -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-full border border-indigo-200">
                        Database Kependudukan
                    </span>
                    <span class="text-[11px] text-slate-400 font-medium">Sistem Administrasi Kelurahan Palanro</span>
                </div>
                <h2 class="text-lg font-extrabold text-slate-900 mt-1">
                    Daftar Penduduk & Pemohon Layanan
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Kelola data identitas warga, berkas kependudukan, status pernikahan, serta akses akun login mandiri.
                </p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <button type="button" onclick="bukaModalTambahWarga()" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white text-xs font-bold transition flex items-center gap-2 shadow-xs">
                    <i class="fa-solid fa-user-plus text-xs"></i> Tambah Warga Baru
                </button>
            </div>
        </div>

        <!-- FORM FILTER & PENCARIAN -->
        <form action="{{ route('admin.warga') }}" method="GET" class="pt-4 border-t border-slate-100 space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 text-xs">
                
                <!-- Search Input Text -->
                <div class="sm:col-span-2 lg:col-span-4 relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari NIK, nama lengkap, pekerjaan, alamat, no HP..." class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-slate-900 focus:outline-none focus:border-indigo-500 focus:bg-white transition">
                </div>

                <!-- Filter Jenis Kelamin -->
                <div class="lg:col-span-2">
                    <select name="jenis_kelamin" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:bg-white transition">
                        <option value="">Semua Kelamin</option>
                        <option value="Laki-laki" {{ request('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ request('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <!-- Filter Status Pernikahan -->
                <div class="lg:col-span-2">
                    <select name="status_pernikahan" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:bg-white transition capitalize">
                        <option value="">Status Nikah</option>
                        <option value="jejaka" {{ request('status_pernikahan') == 'jejaka' ? 'selected' : '' }}>Jejaka</option>
                        <option value="beristri" {{ request('status_pernikahan') == 'beristri' ? 'selected' : '' }}>Beristri</option>
                        <option value="duda" {{ request('status_pernikahan') == 'duda' ? 'selected' : '' }}>Duda</option>
                        <option value="perawan" {{ request('status_pernikahan') == 'perawan' ? 'selected' : '' }}>Perawan</option>
                        <option value="janda" {{ request('status_pernikahan') == 'janda' ? 'selected' : '' }}>Janda</option>
                    </select>
                </div>

                <!-- Filter Status Verifikasi -->
                <div class="lg:col-span-2">
                    <select name="status_verifikasi" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:bg-white transition">
                        <option value="">Semua Verifikasi</option>
                        <option value="menunggu" {{ request('status_verifikasi') == 'menunggu' ? 'selected' : '' }}>Menunggu ACC ({{ $pendingVerifikasiCount ?? 0 }})</option>
                        <option value="terverifikasi" {{ request('status_verifikasi') == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                        <option value="belum_lengkap" {{ request('status_verifikasi') == 'belum_lengkap' ? 'selected' : '' }}>Belum Lengkap</option>
                        <option value="ditolak" {{ request('status_verifikasi') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <!-- Filter Status Akun Portal -->
                <div class="lg:col-span-1">
                    <select name="status_akun" class="w-full px-2.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:bg-white transition">
                        <option value="">Akun</option>
                        <option value="ada" {{ request('status_akun') == 'ada' ? 'selected' : '' }}>Punya</option>
                        <option value="belum" {{ request('status_akun') == 'belum' ? 'selected' : '' }}>Belum</option>
                    </select>
                </div>

                <!-- Tombol Submit & Reset -->
                <div class="flex items-center gap-1.5 lg:col-span-1">
                    <button type="submit" class="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold transition flex items-center justify-center gap-1 shadow-xs" title="Terapkan Filter">
                        <i class="fa-solid fa-filter text-xs"></i>
                    </button>
                    @if(request()->anyFilled(['q', 'jenis_kelamin', 'status_pernikahan', 'status_akun', 'status_verifikasi']))
                        <a href="{{ route('admin.warga') }}" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold transition flex items-center justify-center shrink-0" title="Reset Filter">
                            <i class="fa-solid fa-rotate-left text-xs"></i>
                        </a>
                    @endif
                </div>

            </div>
        </form>
    </div>

    <!-- 3. TABEL DATA WARGA -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-address-card text-indigo-600 text-base"></i>
                <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">
                    Daftar Penduduk Terdaftar ({{ $daftarWarga->total() }} Warga)
                </h3>
            </div>
            <span class="text-[11px] text-slate-400 font-semibold">
                Menampilkan halaman {{ $daftarWarga->currentPage() }} dari {{ $daftarWarga->lastPage() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead> 
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4 sm:px-6">Identitas / NIK</th>
                        <th class="py-3.5 px-4">Nama Lengkap & TTL</th>
                        <th class="py-3.5 px-4">Pekerjaan & Agama</th>
                        <th class="py-3.5 px-4">Status Nikah</th>
                        <th class="py-3.5 px-4">Alamat Domisili</th>
                        <th class="py-3.5 px-4 text-center">Kontak WhatsApp</th>
                        <th class="py-3.5 px-4 text-center">Akun Portal</th>
                        <th class="py-3.5 px-4 sm:px-6 text-center">Aksi Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($daftarWarga as $warga)
                        <tr class="hover:bg-slate-50/70 transition group">
                            
                            <!-- Identitas / NIK -->
                            <td class="py-4 px-4 sm:px-6">
                                <span class="font-mono font-extrabold text-slate-900 text-xs block tracking-wide">
                                    {{ $warga->nik }}
                                </span>
                                <div class="flex items-center gap-1.5 mt-0.5">
                                    <span class="text-[9.5px] font-bold px-1.5 py-0.2 rounded bg-slate-100 text-slate-500 border border-slate-200">
                                        {{ $warga->kewarganegaraan ?? 'WNI' }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 truncate max-w-[100px]">{{ $warga->id_warga }}</span>
                                </div>
                            </td>

                            <!-- Nama Lengkap & TTL -->
                            <td class="py-4 px-4">
                                <div class="flex items-start gap-2.5">
                                    <div class="w-9 h-9 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 flex-shrink-0 mt-0.5">
                                        @if($warga->pas_foto)
                                            <img src="{{ Storage::url($warga->pas_foto) }}" alt="{{ $warga->nama }}" class="w-full h-full object-cover">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($warga->nama) }}&background={{ $warga->jenis_kelamin === 'Laki-laki' ? '0284c7' : 'db2777' }}&color=fff&size=80" alt="{{ $warga->nama }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <span class="font-extrabold text-slate-900 text-xs truncate max-w-[180px] block">
                                                {{ $warga->nama }}
                                            </span>
                                        </div>
                                        @if($warga->binti)
                                            <span class="text-[10px] text-slate-400 block">
                                                Bin/Binti: {{ $warga->binti }}
                                            </span>
                                        @endif
                                        <div class="flex items-center gap-1 mt-0.5">
                                            <span class="inline-block px-1.5 py-0.2 rounded text-[9.5px] font-bold {{ $warga->jenis_kelamin === 'Laki-laki' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                                {{ $warga->jenis_kelamin }}
                                            </span>
                                            <span class="text-[10.5px] text-slate-500 truncate">
                                                {{ $warga->tempat_lahir }}, {{ $warga->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->format('d/m/Y') : '-' }}
                                                @if($warga->tanggal_lahir)
                                                    <span class="text-[10px] text-slate-400 font-semibold">({{ \Carbon\Carbon::parse($warga->tanggal_lahir)->age }} thn)</span>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Pekerjaan & Agama -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="text-slate-900 font-bold block text-xs truncate max-w-[150px]">{{ $warga->pekerjaan }}</span>
                                <span class="text-[10.5px] text-slate-400 block">{{ $warga->agama }}</span>
                            </td>

                            <!-- Status Pernikahan -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="capitalize text-[10.5px] font-bold px-2 py-0.5 rounded-lg border {{ in_array($warga->status_pernikahan, ['beristri', 'kawin']) ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : (in_array($warga->status_pernikahan, ['duda', 'janda']) ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-slate-100 text-slate-700 border-slate-200') }}">
                                    {{ $warga->status_pernikahan ?? '-' }}
                                </span>
                            </td>

                            <!-- Alamat Domisili -->
                            <td class="py-4 px-4 max-w-xs">
                                <span class="text-[11px] text-slate-600 line-clamp-2 leading-relaxed" title="{{ $warga->alamat }}">
                                    {{ $warga->alamat }}
                                </span>
                            </td>

                            <!-- Kontak WhatsApp -->
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                @if($warga->no_hp)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $warga->no_hp) }}" target="_blank" class="inline-flex items-center gap-1.5 text-[11px] text-emerald-700 font-bold bg-emerald-50 px-2.5 py-1 rounded-xl border border-emerald-200 hover:bg-emerald-100 transition shadow-2xs">
                                        <i class="fa-brands fa-whatsapp text-emerald-600"></i> {{ $warga->no_hp }}
                                    </a>
                                @else
                                    <span class="text-[10px] text-slate-400 italic">Belum Diisi</span>
                                @endif
                            </td>

                            <!-- Akun Portal User & Status Verifikasi -->
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <div class="inline-flex flex-col items-center gap-1">
                                    @if($warga->user)
                                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-check text-emerald-600 text-[9px]"></i> Aktif
                                        </span>
                                        <span class="text-[10px] text-slate-500 max-w-[120px] truncate" title="{{ $warga->user->email }}">
                                            {{ $warga->user->email }}
                                        </span>
                                    @else
                                        <button type="button" onclick="bukaModalAkunWarga('{{ $warga->id_warga }}', '{{ addslashes($warga->nama) }}', '{{ $warga->nik }}', '')" class="px-2 py-1 rounded-lg text-[10px] font-bold bg-slate-100 hover:bg-indigo-50 text-slate-500 hover:text-indigo-600 border border-slate-200 transition" title="Buat Akun Portal">
                                            <i class="fa-solid fa-plus text-[9px] mr-0.5"></i> Buat Akun
                                        </button>
                                    @endif

                                    @if($warga->status_verifikasi === 'terverifikasi')
                                        <span class="px-2 py-0.5 rounded-md text-[9.5px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                            <i class="fa-solid fa-shield-check mr-0.5"></i> Terverifikasi
                                        </span>
                                    @elseif($warga->status_verifikasi === 'menunggu')
                                        <span class="px-2 py-0.5 rounded-md text-[9.5px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <i class="fa-solid fa-clock mr-0.5"></i> Menunggu ACC
                                        </span>
                                    @elseif($warga->status_verifikasi === 'ditolak')
                                        <span class="px-2 py-0.5 rounded-md text-[9.5px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            <i class="fa-solid fa-ban mr-0.5"></i> Ditolak
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-md text-[9.5px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            Belum Lengkap
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Aksi Tindakan (Menu Titik 3) -->
                            <td class="py-4 px-4 sm:px-6 text-center whitespace-nowrap">
                                <div class="relative inline-block text-left">
                                    <button type="button"
                                            onclick="toggleWargaAksiMenu(event, 'warga-aksi-menu-{{ $warga->id_warga }}')"
                                            class="w-9 h-9 rounded-xl bg-slate-50 hover:bg-indigo-50 text-slate-600 hover:text-indigo-700 border border-slate-200 hover:border-indigo-300 transition shadow-2xs inline-flex items-center justify-center text-sm cursor-pointer"
                                            title="Menu Aksi Warga"
                                            aria-haspopup="true"
                                            aria-expanded="false">
                                        <i class="fa-solid fa-ellipsis-vertical"></i>
                                    </button>

                                    <div id="warga-aksi-menu-{{ $warga->id_warga }}"
                                         class="warga-aksi-dropdown hidden fixed z-50 w-56 rounded-2xl bg-white border border-slate-200 shadow-xl py-1.5 text-left text-xs font-semibold text-slate-700">
                                        @if($warga->status_verifikasi !== 'terverifikasi')
                                            <form action="{{ route('admin.warga.verify', $warga->id_warga) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="w-full px-3.5 py-2 text-left hover:bg-emerald-50 text-emerald-700 flex items-center gap-2.5 transition">
                                                    <i class="fa-solid fa-user-check w-4 text-center"></i>
                                                    <span>Verifikasi / ACC Akun</span>
                                                </button>
                                            </form>
                                        @endif

                                        @if($warga->status_verifikasi !== 'ditolak')
                                            <form action="{{ route('admin.warga.verify', $warga->id_warga) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="w-full px-3.5 py-2 text-left hover:bg-amber-50 text-amber-700 flex items-center gap-2.5 transition">
                                                    <i class="fa-solid fa-user-xmark w-4 text-center"></i>
                                                    <span>Tolak Verifikasi</span>
                                                </button>
                                            </form>
                                        @endif

                                        <div class="my-1 border-t border-slate-100"></div>

                                        <button type="button" onclick="tutupSemuaWargaAksiMenu(); bukaModalDetailWarga('{{ $warga->id_warga }}')"
                                                class="w-full px-3.5 py-2 text-left hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 flex items-center gap-2.5 transition">
                                            <i class="fa-solid fa-eye w-4 text-center text-indigo-500"></i>
                                            <span>Lihat Detail Lengkap</span>
                                        </button>

                                        <button type="button" onclick="tutupSemuaWargaAksiMenu(); bukaModalEditWarga({{ json_encode($warga) }})"
                                                class="w-full px-3.5 py-2 text-left hover:bg-sky-50 text-slate-700 hover:text-sky-700 flex items-center gap-2.5 transition">
                                            <i class="fa-solid fa-pen-to-square w-4 text-center text-sky-500"></i>
                                            <span>Perbarui Data Warga</span>
                                        </button>

                                        <button type="button"
                                                data-id="{{ $warga->id_warga }}"
                                                data-nama="{{ $warga->nama }}"
                                                data-nik="{{ $warga->nik }}"
                                                data-email="{{ $warga->user->email ?? '' }}"
                                                onclick="tutupSemuaWargaAksiMenu(); bukaModalAkunWarga(this.dataset.id, this.dataset.nama, this.dataset.nik, this.dataset.email)"
                                                class="w-full px-3.5 py-2 text-left hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 flex items-center gap-2.5 transition">
                                            <i class="fa-solid fa-key w-4 text-center text-emerald-500"></i>
                                            <span>Kelola Akun Warga</span>
                                        </button>

                                        <div class="my-1 border-t border-slate-100"></div>

                                        <button type="button" onclick="tutupSemuaWargaAksiMenu(); bukaModalHapusWarga('{{ $warga->id_warga }}', '{{ addslashes($warga->nama) }}', '{{ $warga->nik }}')"
                                                class="w-full px-3.5 py-2 text-left hover:bg-rose-50 text-rose-600 flex items-center gap-2.5 transition">
                                            <i class="fa-solid fa-trash-can w-4 text-center"></i>
                                            <span>Hapus Data Warga</span>
                                        </button>
                                    </div>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-16 text-center text-slate-400">
                                <div class="w-16 h-16 rounded-3xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-300 mx-auto mb-3">
                                    <i class="fa-regular fa-id-card text-2xl"></i>
                                </div>
                                <h4 class="text-sm font-bold text-slate-700">Data Warga Tidak Ditemukan</h4>
                                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                                    Belum ada data warga terdaftar atau kata kunci pencarian Anda tidak cocok dengan filter aktif.
                                </p>
                                <button type="button" onclick="bukaModalTambahWarga()" class="mt-4 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition inline-flex items-center gap-1.5 shadow-xs">
                                    <i class="fa-solid fa-plus"></i> Tambah Warga Baru
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($daftarWarga->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/70 flex items-center justify-between">
                {{ $daftarWarga->links() }}
            </div>
        @endif
    </div>

</div>

<!-- ============================================================== -->
<!-- MODAL 1: TAMBAH WARGA BARU                                     -->
<!-- ============================================================== -->
<div id="modal-tambah-warga" onclick="if (event.target === this) tutupModalTambahWarga()" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-[70] flex items-center justify-center p-4 sm:p-6 hidden">
    <div class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl border border-slate-200 flex flex-col max-h-[88vh] overflow-hidden animate-in fade-in duration-200">
        
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0 bg-white">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-user-plus"></i>
                </span>
                <div class="min-w-0">
                    <h3 class="text-sm font-extrabold text-slate-900 truncate">Tambah Data Warga Baru</h3>
                    <p class="text-[11px] text-slate-400 truncate">Masukkan data kependudukan lengkap warga Kelurahan Palanro</p>
                </div>
            </div>
            <button type="button" onclick="tutupModalTambahWarga()" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shrink-0" aria-label="Tutup">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form action="{{ route('admin.warga.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 text-xs">
            @csrf

            <div id="modal-tambah-warga-body" class="flex-1 overflow-y-auto px-6 py-5 space-y-5">
            <!-- SECTION A: IDENTITAS UTAMA WARGA -->
            <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/90 space-y-3.5">
                <span class="text-xs font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-id-card text-indigo-600"></i> A. Data Identitas Pribadi
                </span>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                    <!-- NIK 16 DIGIT -->
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            NIK (16 Digit): <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <input type="text" name="nik" required maxlength="16" minlength="16" placeholder="731105..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono font-bold text-slate-900 focus:outline-none focus:border-indigo-500 bg-white">
                    </div>

                    <!-- NAMA LENGKAP -->
                    <div class="sm:col-span-2">
                        <label class="block font-bold text-slate-800 mb-1">
                            Nama Lengkap & Gelar: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <input type="text" name="nama" required placeholder="Contoh: AHMAD RAIHAN, S.T" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-indigo-500 bg-white uppercase">
                    </div>

                    <!-- JENIS KELAMIN -->
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Jenis Kelamin: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <select name="jenis_kelamin" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-indigo-500 bg-white">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <!-- TEMPAT LAHIR -->
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Tempat Lahir: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <input type="text" name="tempat_lahir" required placeholder="Contoh: Barru" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-indigo-500 bg-white">
                    </div>

                    <!-- TANGGAL LAHIR -->
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Tanggal Lahir: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <input type="date" name="tanggal_lahir" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-indigo-500 bg-white">
                    </div>

                    <!-- KEWARGANEGARAAN -->
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Kewarganegaraan:
                        </label>
                        <select name="kewarganegaraan" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-indigo-500 bg-white">
                            <option value="WNI" selected>WNI (Indonesia)</option>
                            <option value="WNA">WNA (Asing)</option>
                        </select>
                    </div>

                    <!-- AGAMA -->
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Agama: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <select name="agama" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-indigo-500 bg-white">
                            <option value="Islam" selected>Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Khonghucu">Khonghucu</option>
                        </select>
                    </div>

                    <!-- PEKERJAAN -->
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Pekerjaan: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <input type="text" name="pekerjaan" required placeholder="Contoh: Nelayan, Wiraswasta, PNS" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-indigo-500 bg-white">
                    </div>

                    <!-- STATUS PERNIKAHAN -->
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Status Pernikahan: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <select name="status_pernikahan" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-indigo-500 bg-white">
                            <option value="jejaka">Jejaka (Belum Kawin)</option>
                            <option value="perawan">Perawan (Belum Kawin)</option>
                            <option value="beristri">Beristri / Kawin</option>
                            <option value="duda">Duda</option>
                            <option value="janda">Janda</option>
                        </select>
                    </div>

                    <!-- BIN / BINTI -->
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Bin / Binti (Nama Ayah):
                        </label>
                        <input type="text" name="binti" placeholder="Contoh: H. MUHAMMAD" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-indigo-500 bg-white">
                    </div>

                    <!-- NO HP / WHATSAPP -->
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            No. WhatsApp / HP:
                        </label>
                        <input type="text" name="no_hp" placeholder="Contoh: 081234567890" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-indigo-500 bg-white">
                    </div>

                    <!-- ALAMAT LENGKAP -->
                    <div class="sm:col-span-2 lg:col-span-3">
                        <label class="block font-bold text-slate-800 mb-1">
                            Alamat Domisili Lengkap: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <textarea name="alamat" required rows="2" placeholder="Contoh: Lingkungan Palanro Utara RT 02 / RW 01, Kelurahan Palanro" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-indigo-500 bg-white"></textarea>
                    </div>
                </div>
            </div>

            <!-- SECTION B: DATA ORANG TUA (AYAH & IBU) -->
            <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/90 space-y-3.5">
                <span class="text-xs font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-people-roof text-emerald-600"></i> B. Data Orang Tua Kandung (Opsional untuk Persuratan N1-N4)
                </span>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- KOLOM AYAH -->
                    <div class="p-3.5 rounded-xl bg-white border border-slate-200 space-y-2.5">
                        <span class="text-[11px] font-extrabold text-sky-700 uppercase tracking-wider block border-b border-slate-100 pb-1">
                            Data Ayah Kandung
                        </span>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nama Ayah:</label>
                            <input type="text" name="nama_ayah" placeholder="Nama lengkap ayah..." class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-semibold text-slate-900 uppercase">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">NIK Ayah:</label>
                            <input type="text" name="nik_ayah" maxlength="16" placeholder="NIK 16 digit ayah..." class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-mono text-slate-900">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tempat Lahir:</label>
                                <input type="text" name="tempat_lahir_ayah" placeholder="Kota lahir..." class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-slate-900">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tgl Lahir:</label>
                                <input type="date" name="tanggal_lahir_ayah" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-slate-900">
                            </div>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Pekerjaan Ayah:</label>
                            <input type="text" name="pekerjaan_ayah" placeholder="Pekerjaan ayah..." class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-slate-900">
                        </div>
                    </div>

                    <!-- KOLOM IBU -->
                    <div class="p-3.5 rounded-xl bg-white border border-slate-200 space-y-2.5">
                        <span class="text-[11px] font-extrabold text-rose-700 uppercase tracking-wider block border-b border-slate-100 pb-1">
                            Data Ibu Kandung
                        </span>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nama Ibu:</label>
                            <input type="text" name="nama_ibu" placeholder="Nama lengkap ibu..." class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-semibold text-slate-900 uppercase">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">NIK Ibu:</label>
                            <input type="text" name="nik_ibu" maxlength="16" placeholder="NIK 16 digit ibu..." class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-mono text-slate-900">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tempat Lahir:</label>
                                <input type="text" name="tempat_lahir_ibu" placeholder="Kota lahir..." class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-slate-900">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tgl Lahir:</label>
                                <input type="date" name="tanggal_lahir_ibu" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-slate-900">
                            </div>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Pekerjaan Ibu:</label>
                            <input type="text" name="pekerjaan_ibu" placeholder="Pekerjaan ibu..." class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-slate-900">
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION C: BERKAS DOKUMEN & AKUN LOGIN PORTAL -->
            <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/90 space-y-3.5">
                <span class="text-xs font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-cloud-arrow-up text-amber-600"></i> C. Berkas & Pengaturan Akun Warga
                </span>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Upload KTP -->
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Foto Berkas KTP (Opsional):
                        </label>
                        <input type="file" name="foto_ktp" accept="image/*" class="w-full text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>

                    <!-- Upload Pas Foto -->
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Pas Foto Warga (Opsional):
                        </label>
                        <input type="file" name="pas_foto" accept="image/*" class="w-full text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                </div>

                <!-- Pembuatan Akun Portal Mandiri -->
                <div class="mt-3 p-3.5 rounded-xl bg-white border border-slate-200 space-y-3">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="buat_akun" id="buat_akun_checkbox" value="1" onchange="toggleAkunFields(this)" class="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500">
                        <label for="buat_akun_checkbox" class="font-extrabold text-slate-800 cursor-pointer">
                            Buat Akun Portal Layanan Mandiri untuk Warga Ini Sekaligus
                        </label>
                    </div>

                    <div id="akun_fields_container" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Alamat Email Akun:</label>
                            <input type="email" name="email" placeholder="contoh: warga@gmail.com" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Kata Sandi Akun (Min 8 Karakter):</label>
                            <div class="relative">
                                <input type="password" name="password" id="modal_tambah_warga_password" placeholder="Default: Palanro123!" class="w-full pl-3 pr-10 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900">
                                <button type="button" onclick="togglePasswordVisibility('modal_tambah_warga_password', 'toggle_tambah_warga_pass_icon')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" title="Tampilkan / Sembunyikan Kata Sandi">
                                    <i class="fa-regular fa-eye text-xs" id="toggle_tambah_warga_pass_icon"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>

            <!-- BUTTONS -->
            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-2 shrink-0 bg-slate-50/70">
                <button type="button" onclick="tutupModalTambahWarga()" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold transition shadow-xs flex items-center gap-1.5">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Data Warga
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 2: EDIT WARGA                                            -->
<!-- ============================================================== -->
<div id="modal-edit-warga" onclick="if (event.target === this) tutupModalEditWarga()" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-[70] flex items-center justify-center p-4 sm:p-6 hidden">
    <div class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl border border-slate-200 flex flex-col max-h-[88vh] overflow-hidden animate-in fade-in duration-200">
        
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0 bg-white">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-9 h-9 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-user-pen"></i>
                </span>
                <div class="min-w-0">
                    <h3 class="text-sm font-extrabold text-slate-900 truncate">Perbarui Data Warga</h3>
                    <p class="text-[11px] text-slate-400 truncate" id="modal-edit-warga-subtitle">Edit data kependudukan warga</p>
                </div>
            </div>
            <button type="button" onclick="tutupModalEditWarga()" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shrink-0" aria-label="Tutup">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="form-edit-warga" action="" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 text-xs">
            @csrf

            <div id="modal-edit-warga-body" class="flex-1 overflow-y-auto px-6 py-5 space-y-5">
            <!-- IDENTITAS UTAMA -->
            <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/90 space-y-3.5">
                <span class="text-xs font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-id-card text-sky-600"></i> A. Data Identitas Pribadi
                </span>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            NIK (16 Digit): <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <input type="text" name="nik" id="edit_nik" required maxlength="16" minlength="16" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block font-bold text-slate-800 mb-1">
                            Nama Lengkap & Gelar: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <input type="text" name="nama" id="edit_nama" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white uppercase">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Jenis Kelamin: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <select name="jenis_kelamin" id="edit_jenis_kelamin" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Tempat Lahir: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <input type="text" name="tempat_lahir" id="edit_tempat_lahir" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Tanggal Lahir: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <input type="date" name="tanggal_lahir" id="edit_tanggal_lahir" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Kewarganegaraan:
                        </label>
                        <select name="kewarganegaraan" id="edit_kewarganegaraan" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                            <option value="WNI">WNI (Indonesia)</option>
                            <option value="WNA">WNA (Asing)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Agama: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <select name="agama" id="edit_agama" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Khonghucu">Khonghucu</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Pekerjaan: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <input type="text" name="pekerjaan" id="edit_pekerjaan" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Status Pernikahan: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <select name="status_pernikahan" id="edit_status_pernikahan" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                            <option value="jejaka">Jejaka</option>
                            <option value="perawan">Perawan</option>
                            <option value="beristri">Beristri / Kawin</option>
                            <option value="duda">Duda</option>
                            <option value="janda">Janda</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Bin / Binti:
                        </label>
                        <input type="text" name="binti" id="edit_binti" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            No. WhatsApp / HP:
                        </label>
                        <input type="text" name="no_hp" id="edit_no_hp" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                    </div>

                    <div class="sm:col-span-2 lg:col-span-3">
                        <label class="block font-bold text-slate-800 mb-1">
                            Alamat Domisili Lengkap: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <textarea name="alamat" id="edit_alamat" required rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white"></textarea>
                    </div>
                </div>
            </div>

            <!-- DATA ORANG TUA -->
            <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/90 space-y-3.5">
                <span class="text-xs font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-people-roof text-emerald-600"></i> B. Data Orang Tua Kandung
                </span>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- KOLOM AYAH -->
                    <div class="p-3.5 rounded-xl bg-white border border-slate-200 space-y-2.5">
                        <span class="text-[11px] font-extrabold text-sky-700 uppercase tracking-wider block border-b border-slate-100 pb-1">
                            Data Ayah Kandung
                        </span>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nama Ayah:</label>
                            <input type="text" name="nama_ayah" id="edit_nama_ayah" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-semibold text-slate-900 uppercase">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">NIK Ayah:</label>
                            <input type="text" name="nik_ayah" id="edit_nik_ayah" maxlength="16" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-mono text-slate-900">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tempat Lahir:</label>
                                <input type="text" name="tempat_lahir_ayah" id="edit_tempat_lahir_ayah" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-slate-900">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tgl Lahir:</label>
                                <input type="date" name="tanggal_lahir_ayah" id="edit_tanggal_lahir_ayah" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-slate-900">
                            </div>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Pekerjaan Ayah:</label>
                            <input type="text" name="pekerjaan_ayah" id="edit_pekerjaan_ayah" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-slate-900">
                        </div>
                    </div>

                    <!-- KOLOM IBU -->
                    <div class="p-3.5 rounded-xl bg-white border border-slate-200 space-y-2.5">
                        <span class="text-[11px] font-extrabold text-rose-700 uppercase tracking-wider block border-b border-slate-100 pb-1">
                            Data Ibu Kandung
                        </span>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nama Ibu:</label>
                            <input type="text" name="nama_ibu" id="edit_nama_ibu" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-semibold text-slate-900 uppercase">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">NIK Ibu:</label>
                            <input type="text" name="nik_ibu" id="edit_nik_ibu" maxlength="16" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 font-mono text-slate-900">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tempat Lahir:</label>
                                <input type="text" name="tempat_lahir_ibu" id="edit_tempat_lahir_ibu" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-slate-900">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tgl Lahir:</label>
                                <input type="date" name="tanggal_lahir_ibu" id="edit_tanggal_lahir_ibu" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-slate-900">
                            </div>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Pekerjaan Ibu:</label>
                            <input type="text" name="pekerjaan_ibu" id="edit_pekerjaan_ibu" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-slate-900">
                        </div>
                    </div>
                </div>
            </div>

            <!-- GANTI FOTO / BERKAS -->
            <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/90 space-y-3">
                <span class="text-xs font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-file-image text-amber-600"></i> C. Ganti Berkas Dokumen (Opsional)
                </span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Ganti Foto KTP:</label>
                        <input type="file" name="foto_ktp" accept="image/*" class="w-full text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Ganti Pas Foto:</label>
                        <input type="file" name="pas_foto" accept="image/*" class="w-full text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700">
                    </div>
                </div>
            </div>
            </div>

            <!-- BUTTONS -->
            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-2 shrink-0 bg-slate-50/70">
                <button type="button" onclick="tutupModalEditWarga()" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold transition shadow-xs flex items-center gap-1.5">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Warga
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 3: DETAIL LENGKAP WARGA                                   -->
<!-- ============================================================== -->
<div id="modal-detail-warga" onclick="if (event.target === this) tutupModalDetailWarga()" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-[70] flex items-center justify-center p-4 sm:p-6 hidden">
    <div class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-slate-200 flex flex-col max-h-[88vh] overflow-hidden animate-in fade-in duration-200">
        
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0 bg-white">
            <div class="flex items-center gap-3 min-w-0 flex-1">
                <div id="detail_avatar_box" class="w-11 h-11 rounded-2xl bg-indigo-50 border border-indigo-200 overflow-hidden flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-user text-indigo-600 text-lg"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 id="detail_nama" class="text-sm sm:text-base font-extrabold text-slate-900 truncate">Memuat Detail...</h3>
                    <div class="flex flex-wrap items-center gap-1.5 mt-0.5">
                        <span id="detail_nik" class="font-mono text-[11px] font-bold text-slate-600">-</span>
                        <span id="detail_akun_badge" class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-slate-100 text-slate-600 border border-slate-200 max-w-full truncate">
                            Status Akun
                        </span>
                    </div>
                </div>
            </div>
            <button type="button" onclick="tutupModalDetailWarga()" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shrink-0" aria-label="Tutup">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <div id="modal-detail-warga-body" class="flex-1 overflow-y-auto px-6 py-5 space-y-4">
        <div id="detail_loading_state" class="p-8 text-center text-slate-400 space-y-2">
            <i class="fa-solid fa-spinner fa-spin text-2xl text-indigo-600"></i>
            <p class="text-xs font-semibold">Mengambil data kependudukan lengkap...</p>
        </div>

        <div id="detail_content_box" class="hidden space-y-4 text-xs">
            
            <!-- INFORMASI PRIBADI -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2.5">
                <span class="text-xs font-extrabold text-slate-900 block border-b border-slate-200 pb-1.5">
                    Data Kependudukan Pribadi
                </span>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <span class="text-[10px] text-slate-400 block font-bold">Jenis Kelamin:</span>
                        <span id="detail_kelamin" class="font-extrabold text-slate-800">-</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-bold">Tempat & Tanggal Lahir:</span>
                        <span id="detail_ttl" class="font-bold text-slate-800">-</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-bold">Usia:</span>
                        <span id="detail_usia" class="font-bold text-slate-800">-</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-bold">Kewarganegaraan:</span>
                        <span id="detail_kewarganegaraan" class="font-bold text-slate-800">-</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-bold">Agama:</span>
                        <span id="detail_agama" class="font-bold text-slate-800">-</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-bold">Pekerjaan:</span>
                        <span id="detail_pekerjaan" class="font-bold text-slate-800">-</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-bold">Status Pernikahan:</span>
                        <span id="detail_status_nikah" class="font-bold text-slate-800 capitalize">-</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-bold">Bin / Binti:</span>
                        <span id="detail_binti" class="font-bold text-slate-800">-</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-bold">Kontak HP / WhatsApp:</span>
                        <span id="detail_nohp" class="font-bold text-slate-800">-</span>
                    </div>
                    <div class="col-span-2 sm:col-span-3">
                        <span class="text-[10px] text-slate-400 block font-bold">Alamat Lengkap Domisili:</span>
                        <span id="detail_alamat" class="font-medium text-slate-800 leading-relaxed block">-</span>
                    </div>
                </div>
            </div>

            <!-- INFORMASI ORANG TUA -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-1.5">
                    <span class="text-[11px] font-extrabold text-sky-700 uppercase tracking-wider block border-b border-slate-200 pb-1">
                        Ayah Kandung
                    </span>
                    <p class="text-xs font-bold text-slate-800" id="detail_ayah_nama">-</p>
                    <p class="text-[10.5px] text-slate-500" id="detail_ayah_nik">NIK: -</p>
                    <p class="text-[10.5px] text-slate-500" id="detail_ayah_ttl">TTL: -</p>
                    <p class="text-[10.5px] text-slate-500" id="detail_ayah_pekerjaan">Pekerjaan: -</p>
                </div>

                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-1.5">
                    <span class="text-[11px] font-extrabold text-rose-700 uppercase tracking-wider block border-b border-slate-200 pb-1">
                        Ibu Kandung
                    </span>
                    <p class="text-xs font-bold text-slate-800" id="detail_ibu_nama">-</p>
                    <p class="text-[10.5px] text-slate-500" id="detail_ibu_nik">NIK: -</p>
                    <p class="text-[10.5px] text-slate-500" id="detail_ibu_ttl">TTL: -</p>
                    <p class="text-[10.5px] text-slate-500" id="detail_ibu_pekerjaan">Pekerjaan: -</p>
                </div>
            </div>

            <!-- BERKAS DOKUMEN PREVIEW -->
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                <span class="text-[11px] font-extrabold text-slate-800 block">
                    Berkas KTP & Pas Foto
                </span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="detail_berkas_container">
                    <div id="detail_ktp_box" class="p-3 bg-white rounded-xl border border-slate-200 text-center">
                        <span class="text-[10px] text-slate-400 font-bold block mb-1">Foto KTP</span>
                        <div id="detail_ktp_img_wrap" class="h-24 flex items-center justify-center">
                            <span class="text-slate-400 italic text-[11px]">Belum diunggah</span>
                        </div>
                    </div>
                    <div id="detail_pasfoto_box" class="p-3 bg-white rounded-xl border border-slate-200 text-center">
                        <span class="text-[10px] text-slate-400 font-bold block mb-1">Pas Foto Resmi</span>
                        <div id="detail_pasfoto_img_wrap" class="h-24 flex items-center justify-center">
                            <span class="text-slate-400 italic text-[11px]">Belum diunggah</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATISTIK LAYANAN WARGA -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="p-3 bg-indigo-50/60 border border-indigo-100 rounded-xl flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-xs font-bold shrink-0">
                        <i class="fa-solid fa-file-lines"></i>
                    </span>
                    <div>
                        <span class="text-[10px] text-indigo-700 font-bold uppercase block">Surat Diajukan</span>
                        <span id="detail_surat_count" class="text-sm font-extrabold text-slate-900 block">0 Berkas</span>
                    </div>
                </div>

                <div class="p-3 bg-rose-50/60 border border-rose-100 rounded-xl flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-rose-600 text-white flex items-center justify-center text-xs font-bold shrink-0">
                        <i class="fa-solid fa-bullhorn"></i>
                    </span>
                    <div>
                        <span class="text-[10px] text-rose-700 font-bold uppercase block">Aduan Dilaporkan</span>
                        <span id="detail_pengaduan_count" class="text-sm font-extrabold text-slate-900 block">0 Aduan</span>
                    </div>
                </div>
            </div>

        </div>
        </div>

        <div class="px-6 py-3.5 border-t border-slate-100 flex items-center justify-end shrink-0 bg-slate-50/70">
            <button type="button" onclick="tutupModalDetailWarga()" class="px-5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition shadow-2xs">
                Tutup Detail
            </button>
        </div>

    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 4: BUAT / RESET AKUN LOGIN WARGA                          -->
<!-- ============================================================== -->
<div id="modal-akun-warga" onclick="if (event.target === this) tutupModalAkunWarga()" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-[70] flex items-center justify-center p-4 sm:p-6 hidden">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4 max-h-[88vh] overflow-y-auto animate-in fade-in duration-200">
        
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-key"></i>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Kelola Akun Portal Warga</h3>
                    <p class="text-[11px] text-slate-400">Atur kredensial email & password mandiri</p>
                </div>
            </div>
            <button type="button" onclick="tutupModalAkunWarga()" class="text-slate-400 hover:text-slate-700 p-1">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form id="form-akun-warga" action="" method="POST" class="space-y-4 text-xs">
            @csrf

            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-1">
                <span class="text-[10px] text-slate-400 font-bold block uppercase">Warga Pemilik Akun:</span>
                <h4 id="akun_warga_nama" class="text-sm font-extrabold text-slate-900">-</h4>
                <p id="akun_warga_nik" class="text-[11px] font-mono text-slate-500 font-bold">-</p>
            </div>

            <div>
                <label class="block font-bold text-slate-800 mb-1">
                    Alamat Email Warga: <span class="text-rose-600 font-bold">*</span>
                </label>
                <input type="email" name="email" id="akun_warga_email" required placeholder="Contoh: warga@gmail.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-emerald-500">
                <span class="text-[10px] text-slate-400 block mt-1">Digunakan warga untuk masuk ke portal layanan mandiri & menerima pemberitahuan.</span>
            </div>

            <div>
                <label class="block font-bold text-slate-800 mb-1">
                    Kata Sandi Baru: <span class="text-rose-600 font-bold">*</span>
                </label>
                <div class="relative">
                    <input type="password" name="password" id="akun_warga_password" placeholder="Minimal 8 karakter..." class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-emerald-500">
                    <button type="button" onclick="togglePasswordVisibility('akun_warga_password', 'toggle_akun_warga_pass_icon')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" title="Tampilkan / Sembunyikan Kata Sandi">
                        <i class="fa-regular fa-eye text-xs" id="toggle_akun_warga_pass_icon"></i>
                    </button>
                </div>
                <span class="text-[10px] text-slate-400 block mt-1" id="akun_password_hint">Jika diubah, kata sandi lama akan diganti dengan yang baru.</span>
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="tutupModalAkunWarga()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold transition shadow-xs flex items-center gap-1.5">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Kredensial
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 5: KONFIRMASI HAPUS WARGA                                -->
<!-- ============================================================== -->
<div id="modal-hapus-warga" onclick="if (event.target === this) tutupModalHapusWarga()" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-[70] flex items-center justify-center p-4 sm:p-6 hidden">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 space-y-4 max-h-[88vh] overflow-y-auto animate-in fade-in duration-200 text-center">
        
        <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-xl mx-auto">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <div>
            <h3 class="text-sm font-extrabold text-slate-900">Konfirmasi Hapus Data Warga</h3>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                Apakah Anda yakin ingin menghapus data warga <strong id="hapus_warga_nama" class="text-slate-900">-</strong> (<span id="hapus_warga_nik" class="font-mono font-bold">-</span>)?
            </p>
            <p class="text-[10px] text-rose-600 font-semibold mt-2 bg-rose-50 p-2 rounded-xl border border-rose-100">
                *Tindakan ini juga akan menghapus akun portal warga dan dokumen berkas yang bersangkutan.
            </p>
        </div>

        <form id="form-hapus-warga" action="" method="POST" class="pt-2 flex items-center justify-center gap-2">
            @csrf
            @method('DELETE')
            <button type="button" onclick="tutupModalHapusWarga()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                Batal
            </button>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs transition shadow-xs flex items-center gap-1.5">
                <i class="fa-solid fa-trash-can"></i> Ya, Hapus Warga
            </button>
        </form>
    </div>
</div>

<script>
    // Toggle Akun Fields di Modal Tambah
    function toggleAkunFields(cb) {
        const container = document.getElementById('akun_fields_container');
        if (cb.checked) {
            container.classList.remove('hidden');
        } else {
            container.classList.add('hidden');
        }
    }

    // Modal Tambah Warga
    function bukaModalTambahWarga() {
        const modal = document.getElementById('modal-tambah-warga');
        const body = document.getElementById('modal-tambah-warga-body');
        if (body) body.scrollTop = 0;
        modal.classList.remove('hidden');
    }
    function tutupModalTambahWarga() {
        document.getElementById('modal-tambah-warga').classList.add('hidden');
    }

    // Modal Edit Warga
    function bukaModalEditWarga(warga) {
        if (!warga) return;

        document.getElementById('form-edit-warga').action = "{{ url('admin/data-warga') }}/" + warga.id_warga + "/update";
        document.getElementById('modal-edit-warga-subtitle').innerText = "Mengedit: " + warga.nama + " (" + warga.nik + ")";

        // Populate form fields
        document.getElementById('edit_nik').value = warga.nik || '';
        document.getElementById('edit_nama').value = warga.nama || '';
        document.getElementById('edit_jenis_kelamin').value = warga.jenis_kelamin || 'Laki-laki';
        document.getElementById('edit_tempat_lahir').value = warga.tempat_lahir || '';
        
        // Format date string YYYY-MM-DD
        if (warga.tanggal_lahir) {
            const d = new Date(warga.tanggal_lahir);
            if (!isNaN(d.getTime())) {
                document.getElementById('edit_tanggal_lahir').value = warga.tanggal_lahir.substring(0, 10);
            }
        }

        document.getElementById('edit_kewarganegaraan').value = warga.kewarganegaraan || 'WNI';
        document.getElementById('edit_agama').value = warga.agama || 'Islam';
        document.getElementById('edit_pekerjaan').value = warga.pekerjaan || '';
        document.getElementById('edit_status_pernikahan').value = warga.status_pernikahan || 'jejaka';
        document.getElementById('edit_binti').value = warga.binti || '';
        document.getElementById('edit_no_hp').value = warga.no_hp || '';
        document.getElementById('edit_alamat').value = warga.alamat || '';

        // Data Ayah
        document.getElementById('edit_nama_ayah').value = warga.nama_ayah || '';
        document.getElementById('edit_nik_ayah').value = warga.nik_ayah || '';
        document.getElementById('edit_tempat_lahir_ayah').value = warga.tempat_lahir_ayah || '';
        if (warga.tanggal_lahir_ayah) {
            document.getElementById('edit_tanggal_lahir_ayah').value = warga.tanggal_lahir_ayah.substring(0, 10);
        } else {
            document.getElementById('edit_tanggal_lahir_ayah').value = '';
        }
        document.getElementById('edit_pekerjaan_ayah').value = warga.pekerjaan_ayah || '';

        // Data Ibu
        document.getElementById('edit_nama_ibu').value = warga.nama_ibu || '';
        document.getElementById('edit_nik_ibu').value = warga.nik_ibu || '';
        document.getElementById('edit_tempat_lahir_ibu').value = warga.tempat_lahir_ibu || '';
        if (warga.tanggal_lahir_ibu) {
            document.getElementById('edit_tanggal_lahir_ibu').value = warga.tanggal_lahir_ibu.substring(0, 10);
        } else {
            document.getElementById('edit_tanggal_lahir_ibu').value = '';
        }
        document.getElementById('edit_pekerjaan_ibu').value = warga.pekerjaan_ibu || '';

        const editBody = document.getElementById('modal-edit-warga-body');
        if (editBody) editBody.scrollTop = 0;
        document.getElementById('modal-edit-warga').classList.remove('hidden');
    }
    function tutupModalEditWarga() {
        document.getElementById('modal-edit-warga').classList.add('hidden');
    }

    // Modal Detail Warga (Fetch AJAX Live)
    async function bukaModalDetailWarga(id) {
        const modal = document.getElementById('modal-detail-warga');
        const body = document.getElementById('modal-detail-warga-body');
        const loading = document.getElementById('detail_loading_state');
        const content = document.getElementById('detail_content_box');

        if (body) body.scrollTop = 0;
        loading.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-2xl text-indigo-600"></i><p class="text-xs font-semibold">Mengambil data kependudukan lengkap...</p>';
        modal.classList.remove('hidden');
        loading.classList.remove('hidden');
        content.classList.add('hidden');

        try {
            const res = await fetch("{{ url('admin/data-warga') }}/" + id + "/detail");
            const json = await res.json();

            if (!json.success || !json.data) {
                throw new Error('Gagal memuat rincian warga');
            }

            const w = json.data;

            // Header info
            document.getElementById('detail_nama').innerText = w.nama;
            document.getElementById('detail_nik').innerText = "NIK: " + w.nik;
            
            const badgeAkun = document.getElementById('detail_akun_badge');
            if (w.user) {
                badgeAkun.className = 'px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200 max-w-full truncate';
                badgeAkun.innerText = 'Akun Aktif: ' + w.user.email;
            } else {
                badgeAkun.className = 'px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-slate-100 text-slate-500 border border-slate-200';
                badgeAkun.innerText = 'Belum Ada Akun Portal';
            }

            // Avatar
            const avatarBox = document.getElementById('detail_avatar_box');
            if (json.pas_foto_url) {
                avatarBox.innerHTML = `<img src="${json.pas_foto_url}" class="w-full h-full object-cover">`;
            } else {
                const bg = w.jenis_kelamin === 'Laki-laki' ? '0284c7' : 'db2777';
                avatarBox.innerHTML = `<img src="https://ui-avatars.com/api/?name=${encodeURIComponent(w.nama)}&background=${bg}&color=fff&size=100" class="w-full h-full object-cover">`;
            }

            // Data Pribadi
            document.getElementById('detail_kelamin').innerText = w.jenis_kelamin;
            document.getElementById('detail_ttl').innerText = (w.tempat_lahir || '-') + ', ' + (json.formatted_tgl_lahir || '-');
            document.getElementById('detail_usia').innerText = json.umur ? (json.umur + ' Tahun') : '-';
            document.getElementById('detail_kewarganegaraan').innerText = w.kewarganegaraan || 'WNI';
            document.getElementById('detail_agama').innerText = w.agama || '-';
            document.getElementById('detail_pekerjaan').innerText = w.pekerjaan || '-';
            document.getElementById('detail_status_nikah').innerText = w.status_pernikahan || '-';
            document.getElementById('detail_binti').innerText = w.binti || '-';
            document.getElementById('detail_nohp').innerText = w.no_hp || '-';
            document.getElementById('detail_alamat').innerText = w.alamat || '-';

            // Orang Tua
            document.getElementById('detail_ayah_nama').innerText = w.nama_ayah || 'Belum diisi';
            document.getElementById('detail_ayah_nik').innerText = 'NIK: ' + (w.nik_ayah || '-');
            document.getElementById('detail_ayah_ttl').innerText = 'TTL: ' + (w.tempat_lahir_ayah || '-') + ', ' + (json.formatted_tgl_lahir_ayah || '-');
            document.getElementById('detail_ayah_pekerjaan').innerText = 'Pekerjaan: ' + (w.pekerjaan_ayah || '-');

            document.getElementById('detail_ibu_nama').innerText = w.nama_ibu || 'Belum diisi';
            document.getElementById('detail_ibu_nik').innerText = 'NIK: ' + (w.nik_ibu || '-');
            document.getElementById('detail_ibu_ttl').innerText = 'TTL: ' + (w.tempat_lahir_ibu || '-') + ', ' + (json.formatted_tgl_lahir_ibu || '-');
            document.getElementById('detail_ibu_pekerjaan').innerText = 'Pekerjaan: ' + (w.pekerjaan_ibu || '-');

            // Berkas Dokumen KTP & Pas Foto
            const ktpWrap = document.getElementById('detail_ktp_img_wrap');
            if (json.foto_ktp_url) {
                ktpWrap.innerHTML = `<a href="${json.foto_ktp_url}" target="_blank"><img src="${json.foto_ktp_url}" class="h-24 max-w-full rounded-lg object-contain shadow-2xs hover:scale-105 transition" title="Klik untuk memperbesar"></a>`;
            } else {
                ktpWrap.innerHTML = `<span class="text-slate-400 italic text-[11px]">Belum diunggah</span>`;
            }

            const pasFotoWrap = document.getElementById('detail_pasfoto_img_wrap');
            if (json.pas_foto_url) {
                pasFotoWrap.innerHTML = `<a href="${json.pas_foto_url}" target="_blank"><img src="${json.pas_foto_url}" class="h-24 max-w-full rounded-lg object-contain shadow-2xs hover:scale-105 transition" title="Klik untuk memperbesar"></a>`;
            } else {
                pasFotoWrap.innerHTML = `<span class="text-slate-400 italic text-[11px]">Belum diunggah</span>`;
            }

            // Stats counts
            document.getElementById('detail_surat_count').innerText = (json.surat_count || 0) + ' Berkas Permohonan';
            document.getElementById('detail_pengaduan_count').innerText = (json.pengaduan_count || 0) + ' Laporan Aduan';

            loading.classList.add('hidden');
            content.classList.remove('hidden');

        } catch (err) {
            loading.innerHTML = `<div class="text-rose-600 font-bold"><i class="fa-solid fa-circle-exclamation text-xl mb-1 block"></i> Gagal memuat data warga: ${err.message}</div>`;
        }
    }
    function tutupModalDetailWarga() {
        document.getElementById('modal-detail-warga').classList.add('hidden');
    }

    // Modal Kelola Akun
    function bukaModalAkunWarga(id, nama, nik, email) {
        document.getElementById('form-akun-warga').action = "{{ url('admin/data-warga') }}/" + id + "/akun";
        document.getElementById('akun_warga_nama').innerText = nama;
        document.getElementById('akun_warga_nik').innerText = "NIK: " + nik;
        document.getElementById('akun_warga_email').value = email || '';
        document.getElementById('akun_warga_password').value = '';

        if (email) {
            document.getElementById('akun_warga_password').required = false;
            document.getElementById('akun_password_hint').innerText = "Kosongkan jika tidak ingin mengubah kata sandi lama.";
        } else {
            document.getElementById('akun_warga_password').required = true;
            document.getElementById('akun_password_hint').innerText = "Wajib diisi minimal 8 karakter untuk akun baru.";
        }

        document.getElementById('modal-akun-warga').classList.remove('hidden');
    }
    function tutupModalAkunWarga() {
        document.getElementById('modal-akun-warga').classList.add('hidden');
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

    // Modal Hapus Warga
    function bukaModalHapusWarga(id, nama, nik) {
        document.getElementById('form-hapus-warga').action = "{{ url('admin/data-warga') }}/" + id;
        document.getElementById('hapus_warga_nama').innerText = nama;
        document.getElementById('hapus_warga_nik').innerText = nik;
        document.getElementById('modal-hapus-warga').classList.remove('hidden');
    }
    function tutupModalHapusWarga() {
        document.getElementById('modal-hapus-warga').classList.add('hidden');
    }

    function tutupSemuaWargaAksiMenu() {
        document.querySelectorAll('.warga-aksi-dropdown').forEach(menu => {
            menu.classList.add('hidden');
        });
    }

    function toggleWargaAksiMenu(event, menuId) {
        event.stopPropagation();
        const targetMenu = document.getElementById(menuId);
        if (!targetMenu) return;

        const wasHidden = targetMenu.classList.contains('hidden');
        tutupSemuaWargaAksiMenu();

        if (!wasHidden) return;

        const btn = event.currentTarget;
        const rect = btn.getBoundingClientRect();
        targetMenu.classList.remove('hidden');

        const menuHeight = targetMenu.offsetHeight || 220;
        const menuWidth = targetMenu.offsetWidth || 224;
        const spaceBelow = window.innerHeight - rect.bottom;

        const topPos = spaceBelow >= menuHeight + 12
            ? rect.bottom + 6
            : Math.max(12, rect.top - menuHeight - 6);
        const leftPos = Math.max(12, Math.min(rect.right - menuWidth, window.innerWidth - menuWidth - 12));

        targetMenu.style.top = `${topPos}px`;
        targetMenu.style.left = `${leftPos}px`;
    }

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.warga-aksi-dropdown')) {
            tutupSemuaWargaAksiMenu();
        }
    });

    window.addEventListener('scroll', tutupSemuaWargaAksiMenu, true);
    window.addEventListener('resize', tutupSemuaWargaAksiMenu);

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            tutupSemuaWargaAksiMenu();
            tutupModalTambahWarga();
            tutupModalEditWarga();
            tutupModalDetailWarga();
            tutupModalAkunWarga();
            tutupModalHapusWarga();
        }
    });
</script>
@endsection
