@extends('layouts.admin')

@section('title', 'Kelola Profil Kelurahan & Struktur Organisasi')
@section('page_title', 'Profil & Struktur Kelurahan')
@section('header_title', 'Pengelolaan Informasi Resmi & Staf Aparatur Kelurahan Palanro')

@section('content')
<div class="space-y-6">

    <!-- SCRIPT DATA STRUKTUR ORGANISASI UNTUK REACT COMPONENT -->
    <script>
        window.__STRUKTUR_DATA__ = {!! json_encode($struktur) !!};
    </script>

    <!-- TOP HEADER & AKSI CEPAT -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-sky-700 bg-sky-50 px-2.5 py-1 rounded-md border border-sky-200 inline-block">
                    <i class="fa-solid fa-landmark mr-1"></i> Profil Resmi & Kelembagaan
                </span>
                <span class="text-slate-300">|</span>
                <span class="text-xs text-slate-500 font-medium">Pemerintah Kelurahan Palanro</span>
            </div>
            
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                Tata Kelola Profil & Struktur Kelurahan Palanro
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Kelola sambutan pimpinan, visi & misi, bagan organisasi interaktif, daftar staf perangkat, hingga informasi pelayanan masyarakat.
            </p>
        </div>

        <!-- Tombol Aksi Cepat Tambah Staf & Lihat Halaman Publik -->
        <div class="flex items-center gap-2.5 flex-wrap">
            <button type="button" onclick="bukaModalTambahStaf()" class="px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs transition duration-150 flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-user-plus"></i> Tambah Staf Baru
            </button>
            <a href="{{ route('profil') }}" target="_blank" class="px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 border border-slate-200 shadow-2xs">
                <i class="fa-solid fa-arrow-up-right-from-square text-[11px] text-sky-600"></i> Laman Publik Profil
            </a>
        </div>
    </div>

    <!-- FLASH MESSAGE NOTIFIKASI -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-circle-check text-base text-emerald-600"></i>
                <span class="font-bold">{{ is_array(session('success')) ? (session('success')['pesan'] ?? 'Operasi berhasil disimpan.') : session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1 shadow-2xs">
            <div class="flex items-center gap-2 font-bold">
                <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                <span>Terdapat kesalahan pengisian data:</span>
            </div>
            <ul class="list-disc list-inside pl-5 text-[11px] space-y-0.5 text-rose-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- TAB NAVIGASI PENGELOLAAN (SESUAI REQUEST: 4 TABS PROFIL KELURAHAN UTAMA DI DEPAN, BARU STRUKTUR, VISI, FAQ, KONTAK) -->
    <div class="bg-white rounded-2xl p-2 border border-slate-200/90 shadow-2xs flex items-center gap-1.5 overflow-x-auto text-xs font-bold scrollbar-none">
        <button type="button" onclick="pindahTab('tab-sambutan')" id="btn-tab-sambutan" class="tab-btn px-3.5 py-2.5 rounded-xl transition flex items-center gap-2 bg-sky-600 text-white shadow-xs whitespace-nowrap">
            <i class="fa-solid fa-user-tie"></i> Sambutan & Profil Lurah
        </button>
        <button type="button" onclick="pindahTab('tab-wilayah')" id="btn-tab-wilayah" class="tab-btn px-3.5 py-2.5 rounded-xl transition flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 whitespace-nowrap">
            <i class="fa-solid fa-water text-blue-600"></i> 4 Lingkungan Palanro
        </button>
        <button type="button" onclick="pindahTab('tab-sejarah')" id="btn-tab-sejarah" class="tab-btn px-3.5 py-2.5 rounded-xl transition flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 whitespace-nowrap">
            <i class="fa-solid fa-landmark text-emerald-600"></i> Sejarah Kelurahan
        </button>
        <button type="button" onclick="pindahTab('tab-struktur')" id="btn-tab-struktur" class="tab-btn px-3.5 py-2.5 rounded-xl transition flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 whitespace-nowrap">
            <i class="fa-solid fa-sitemap"></i> Struktur & Kelola Staf
        </button>
        <button type="button" onclick="pindahTab('tab-visimisi')" id="btn-tab-visimisi" class="tab-btn px-3.5 py-2.5 rounded-xl transition flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 whitespace-nowrap">
            <i class="fa-solid fa-bullseye"></i> Visi & Misi
        </button>
        <button type="button" onclick="pindahTab('tab-faq')" id="btn-tab-faq" class="tab-btn px-3.5 py-2.5 rounded-xl transition flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 whitespace-nowrap">
            <i class="fa-regular fa-circle-question"></i> Tanya Jawab (FAQ)
        </button>
        <button type="button" onclick="pindahTab('tab-kontak')" id="btn-tab-kontak" class="tab-btn px-3.5 py-2.5 rounded-xl transition flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 whitespace-nowrap">
            <i class="fa-solid fa-address-book"></i> Kontak & Jam Operasi
        </button>
    </div>

    <!-- ============================================================== -->
    <!-- TAB 1: SAMBUTAN KEPALA KELURAHAN (LURAH) & PROFIL LURAH        -->
    <!-- ============================================================== -->
    <div id="tab-sambutan" class="tab-content space-y-6">

        <!-- KARTU PENGATURAN HEADER & JUDUL UTAMA LAMAN PROFIL (HERO BANNER) -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3.5 border-b border-slate-100 mb-5 gap-2">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-sm font-bold shrink-0">
                        <i class="fa-solid fa-heading"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Header & Judul Utama Halaman Profil (Hero Banner)</h3>
                        <p class="text-[11px] text-slate-400">Atur badge, judul besar, dan deskripsi pengantar yang tampil di bagian paling atas laman profil kelurahan</p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200 self-start sm:self-center shrink-0">
                    <i class="fa-solid fa-eye text-sky-600"></i> Tampil di Beranda Profil
                </span>
            </div>

            <form action="{{ route('admin.profil.hero.update') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <!-- Pratinjau Langsung (Live Preview Box) -->
                <div class="p-4 rounded-2xl bg-gradient-to-br from-slate-50 to-sky-50/40 border border-sky-100">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400 block mb-2">Pratinjau Tampilan Publik:</span>
                    <div class="inline-flex items-center space-x-1.5 text-[10px] font-bold text-sky-800 uppercase tracking-wider bg-sky-100 px-2.5 py-1 rounded-full border border-sky-300 mb-2">
                        <i class="fa-solid fa-landmark text-sky-700 text-[10px]"></i>
                        <span id="preview-hero-badge">{{ $profilData['hero']['badge'] ?? 'Profil Resmi Pemerintah Kelurahan' }}</span>
                    </div>
                    <h2 id="preview-hero-judul" class="text-lg font-black text-slate-900 leading-snug">
                        {{ $profilData['hero']['judul'] ?? 'Mengenal Kelurahan Palanro & Tata Kelola Pelayanan' }}
                    </h2>
                    <p id="preview-hero-subjudul" class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                        {{ $profilData['hero']['sub_judul'] ?? 'Pusat pemerintahan Kecamatan Mallusetasi, Kabupaten Barru. Berkomitmen menghadirkan birokrasi yang melayani, transparan, terpadu, dan berorientasi pada kemaslahatan masyarakat.' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 pt-1">
                    <!-- Badge Teks -->
                    <div class="md:col-span-4 space-y-1.5">
                        <label for="hero_badge" class="block font-bold text-slate-700">
                            Label Badge Atas <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="hero_badge" id="hero_badge" required
                               value="{{ old('hero_badge', $profilData['hero']['badge'] ?? 'Profil Resmi Pemerintah Kelurahan') }}"
                               oninput="document.getElementById('preview-hero-badge').innerText = this.value || 'Profil Resmi Pemerintah Kelurahan'"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none text-xs transition font-semibold"
                               placeholder="Contoh: Profil Resmi Pemerintah Kelurahan">
                        <p class="text-[10px] text-slate-400">Badge kecil berlatar biru di atas judul utama</p>
                    </div>

                    <!-- Judul Utama -->
                    <div class="md:col-span-8 space-y-1.5">
                        <label for="hero_judul" class="block font-bold text-slate-700">
                            Judul Utama Halaman <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="hero_judul" id="hero_judul" required
                               value="{{ old('hero_judul', $profilData['hero']['judul'] ?? 'Mengenal Kelurahan Palanro & Tata Kelola Pelayanan') }}"
                               oninput="document.getElementById('preview-hero-judul').innerText = this.value || 'Mengenal Kelurahan Palanro & Tata Kelola Pelayanan'"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none text-xs transition font-bold"
                               placeholder="Contoh: Mengenal Kelurahan Palanro & Tata Kelola Pelayanan">
                        <p class="text-[10px] text-slate-400">Teks heading besar utama laman profil</p>
                    </div>

                    <!-- Deskripsi / Sub-Judul -->
                    <div class="md:col-span-12 space-y-1.5">
                        <label for="hero_sub_judul" class="block font-bold text-slate-700">
                            Deskripsi / Sub-Judul Pengantar <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="hero_sub_judul" id="hero_sub_judul" rows="3" required
                                  oninput="document.getElementById('preview-hero-subjudul').innerText = this.value || 'Deskripsi pengantar...'"
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 outline-none text-xs leading-relaxed transition font-normal"
                                  placeholder="Tuliskan deskripsi ringkas pengantar profil kelurahan...">{{ old('hero_sub_judul', $profilData['hero']['sub_judul'] ?? 'Pusat pemerintahan Kecamatan Mallusetasi, Kabupaten Barru. Berkomitmen menghadirkan birokrasi yang melayani, transparan, terpadu, dan berorientasi pada kemaslahatan masyarakat.') }}</textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end pt-2 border-t border-slate-100">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs shadow-xs transition flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Teks Header Profil
                    </button>
                </div>
            </form>
        </div>

        <!-- SUB-TAB NAVIGASI 4 PILAR / KARTU SAMBUTAN LURAH -->
        <div class="bg-white rounded-2xl p-2 border border-slate-200/90 shadow-2xs flex items-center gap-2 overflow-x-auto text-xs font-bold scrollbar-none">
            <button type="button" onclick="pindahTab('tab-sambutan')" id="btn-subtab-sambutan-amanat" class="subtab-sambutan-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 bg-sky-600 text-white shadow-xs whitespace-nowrap">
                <i class="fa-solid fa-scroll"></i>
                <span>Amanat Sambutan & Profil Lurah</span>
            </button>
            <button type="button" onclick="pindahTab('tab-wilayah')" id="btn-subtab-sambutan-wilayah" class="subtab-sambutan-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 whitespace-nowrap">
                <i class="fa-solid fa-water text-blue-600"></i>
                <span>4 Lingkungan Palanro</span>
            </button>
        </div>

        <!-- ========================================== -->
        <!-- SUBTAB 1: AMANAT SAMBUTAN & PROFIL LURAH   -->
        <!-- ========================================== -->
        <div id="subtab-sambutan-amanat" class="subtab-sambutan-content space-y-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
            <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-5">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-user-tie"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Profil Kepala Kelurahan & Naskah Sambutan</h3>
                        <p class="text-[11px] text-slate-400">Kelola foto pimpinan, identitas/NIP, judul, dan isi amanat sambutan resmi lurah</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.profil.sambutan.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-xs">
                @csrf

                <!-- Grid Data Profil Lurah: Foto, Nama, NIP -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 p-5 rounded-2xl bg-slate-50 border border-slate-200 items-start">
                    <!-- Foto Preview Lurah (4 Kolom) -->
                    <div class="md:col-span-4 flex flex-col items-center space-y-3">
                        <div class="w-40 h-48 rounded-2xl overflow-hidden bg-slate-200 border-2 border-sky-600 shadow-sm relative group">
                            <img src="{{ !empty($profilData['sambutan']['foto']) ? $profilData['sambutan']['foto'] : (!empty($struktur['lurah']['photo']) ? $struktur['lurah']['photo'] : asset('images/lurah.jpg')) }}" 
                                 alt="Foto Lurah" class="w-full h-full object-cover object-top" id="preview-foto-lurah">
                        </div>
                        <div class="w-full">
                            <label class="block font-bold text-slate-800 mb-1 text-center">
                                Ganti Foto Lurah:
                            </label>
                            <input type="file" name="photo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                            <span class="text-[10px] text-slate-400 block text-center mt-1">Format: JPG, JPEG, PNG (Maks 3MB)</span>
                        </div>
                    </div>

                    <!-- Input Nama Lengkap, Gelar, NIP & Jabatan (8 Kolom) -->
                    <div class="md:col-span-8 space-y-4">
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">
                                Nama Lengkap & Gelar Lurah: <span class="text-rose-600 font-bold">*</span>
                            </label>
                            <input type="text" name="nama_lurah" required value="{{ old('nama_lurah', $profilData['sambutan']['nama'] ?? $struktur['lurah']['name'] ?? 'Khaerul Ihwan, S.Kom., M.AP.') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                        </div>

                        <!-- Pisahkan NIP dan Jabatan Resmi Lurah -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-bold text-slate-800 mb-1.5">
                                    NIP Lurah:
                                </label>
                                <input type="text" name="nip_lurah" value="{{ old('nip_lurah', $profilData['sambutan']['nip'] ?? '19770724 200604 1 015') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white font-mono" placeholder="Contoh: 19770724 200604 1 015">
                                <span class="text-[10px] text-slate-400 mt-1 block">Nomor Induk Pegawai</span>
                            </div>

                            <div>
                                <label class="block font-bold text-slate-800 mb-1.5">
                                    Jabatan Resmi Lurah:
                                </label>
                                <input type="text" name="jabatan_lurah" value="{{ old('jabatan_lurah', $profilData['sambutan']['jabatan'] ?? 'Kepala Kelurahan Palanro, Kec. Mallusetasi') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white" placeholder="Contoh: Kepala Kelurahan Palanro, Kec. Mallusetasi">
                                <span class="text-[10px] text-slate-400 mt-1 block">Keterangan instansi / jabatan resmi pimpinan</span>
                            </div>
                        </div>

                        <!-- Badge / Label Kategori Header -->
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">
                                Badge / Label Kategori Header:
                            </label>
                            <input type="text" name="badge" value="{{ old('badge', $profilData['sambutan']['badge'] ?? 'Amanat Pimpinan Wilayah') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white" placeholder="Contoh: Amanat Pimpinan Wilayah">
                            <span class="text-[10px] text-slate-400 mt-1 block">Teks lencana kecil di bagian paling atas judul sambutan</span>
                        </div>

                        <!-- Judul Besar Amanat Sambutan -->
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">
                                Judul Utama Amanat Sambutan: <span class="text-rose-600 font-bold">*</span>
                            </label>
                            <input type="text" name="judul" required value="{{ old('judul', $profilData['sambutan']['judul'] ?? 'Melayani dengan Ketulusan, Memajukan Palanro Bersama Warga') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white" placeholder="Contoh: Melayani dengan Ketulusan, Memajukan Palanro Bersama Warga">
                            <span class="text-[10px] text-slate-400 mt-1 block">Judul besar yang tampil di bagian atas sambutan</span>
                        </div>

                        <!-- Sub-judul / Deskripsi Pengantar -->
                        <div>
                            <label class="block font-bold text-slate-800 mb-1.5">
                                Sub-judul / Deskripsi Pengantar Header:
                            </label>
                            <textarea name="sub_judul" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-900 font-medium focus:outline-none focus:border-sky-500 bg-white" placeholder="Contoh: Komitmen integritas birokrasi, transformasi persuratan mandiri bebas calo, dan kebersamaan membangun 4 Lingkungan Kelurahan Palanro.">{{ old('sub_judul', $profilData['sambutan']['sub_judul'] ?? 'Komitmen integritas birokrasi, transformasi persuratan mandiri bebas calo, dan kebersamaan membangun 4 Lingkungan Kelurahan Palanro.') }}</textarea>
                            <span class="text-[10px] text-slate-400 mt-0.5 block">Teks deskripsi pengantar di bawah judul besar sambutan</span>
                        </div>
                    </div>
                </div>

                <!-- SECTION: BILAH FALSAFAH BUDAYA & KEARIFAN LOKAL -->
                <div class="p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-amber-50/80 via-white to-sky-50/70 border border-amber-200/90 space-y-3.5 shadow-2xs">
                    <div class="flex items-center justify-between pb-2.5 border-b border-amber-200/70">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs border border-amber-200">
                                <i class="fa-solid fa-landmark-dome"></i>
                            </span>
                            <span class="font-extrabold text-slate-900 text-xs">Bilah Falsafah Budaya (Kearifan Lokal)</span>
                        </div>
                        <span class="text-[10px] text-amber-800 font-semibold bg-amber-100/80 px-2.5 py-0.5 rounded-md border border-amber-200">
                            Tampil di Bawah Header Sambutan
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                        <div class="sm:col-span-4">
                            <label class="block font-bold text-slate-700 text-[11px] mb-1">
                                Label / Nama Falsafah:
                            </label>
                            <input type="text" name="falsafah_label" value="{{ old('falsafah_label', $profilData['sambutan']['falsafah_label'] ?? 'Falsafah Bugis Barru') }}" placeholder="Contoh: Falsafah Bugis Barru" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-amber-500 bg-white text-xs">
                            <span class="text-[10px] text-slate-400 mt-0.5 block">Contoh: Falsafah Bugis Barru</span>
                        </div>

                        <div class="sm:col-span-8">
                            <label class="block font-bold text-slate-700 text-[11px] mb-1">
                                Kutipan / Teks Falsafah:
                            </label>
                            <input type="text" name="falsafah_teks" value="{{ old('falsafah_teks', $profilData['sambutan']['falsafah_teks'] ?? '"Mali siparappe, rebba sipatokkong, malilu sipakainge"') }}" placeholder="Contoh: \"Mali siparappe, rebba sipatokkong, malilu sipakainge\"" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-amber-500 bg-white text-xs italic">
                            <span class="text-[10px] text-slate-400 mt-0.5 block">Kutipan semboyan / pepatah adat leluhur</span>
                        </div>

                        <div class="sm:col-span-12">
                            <label class="block font-bold text-slate-700 text-[11px] mb-1">
                                Makna / Terjemahan Arti:
                            </label>
                            <input type="text" name="falsafah_arti" value="{{ old('falsafah_arti', $profilData['sambutan']['falsafah_arti'] ?? '(Hanyut saling mengait, rebah saling menegakkan, khilaf saling mengingatkan)') }}" placeholder="Contoh: (Hanyut saling mengait, rebah saling menegakkan, khilaf saling mengingatkan)" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-slate-700 focus:outline-none focus:border-amber-500 bg-white text-xs">
                            <span class="text-[10px] text-slate-400 mt-0.5 block">Terjemahan arti atau penjelasan makna falsafah</span>
                        </div>
                    </div>
                </div>

                <!-- Textarea Naskah Sambutan -->
                <div>
                    <label class="block font-bold text-slate-800 mb-1.5">
                        Naskah Kata Sambutan Lurah (Pisahkan antar paragraf dengan tombol Enter): <span class="text-rose-600 font-bold">*</span>
                    </label>
                    <textarea name="teks" rows="9" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-900 focus:outline-none focus:border-sky-500 leading-relaxed font-sans">{{ old('teks', $profilData['sambutan']['teks'] ?? '') }}</textarea>
                </div>

                <!-- SECTION: PENGELOLAAN STATISTIK KUANTITATIF KELURAHAN PALANRO -->
                <div class="p-5 rounded-2xl bg-gradient-to-br from-sky-50/70 via-white to-indigo-50/60 border-2 border-sky-200/90 space-y-4">
                    <div class="flex items-center justify-between flex-wrap gap-2 pb-3 border-b border-sky-200/60">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-sm font-bold border border-sky-200 shadow-2xs">
                                <i class="fa-solid fa-chart-column"></i>
                            </span>
                            <div>
                                <h4 class="text-xs font-black text-slate-900">Statistik Kuantitatif Kelurahan Palanro</h4>
                                <p class="text-[11px] text-slate-500">Kelola indikator monografi dan angka statistik kuantitatif resmi Kelurahan Palanro yang tampil pada kartu pimpinan dan portal publik.</p>
                            </div>
                        </div>

                        <span class="text-[10px] font-bold bg-white text-sky-800 px-3 py-1 rounded-xl border border-sky-200 shadow-2xs flex items-center gap-1.5">
                            <i class="fa-solid fa-check text-sky-600 text-[10px]"></i>
                            <span>Terhubung Dinamis ke Portal & Beranda</span>
                        </span>
                    </div>

                    <!-- Mode Sumber Statistik Kuantitatif (Otomatis Real-Time Database) -->
                    <input type="hidden" name="stat_mode" value="auto">
                    <div class="p-3.5 bg-white rounded-xl border border-sky-200 flex items-center justify-between gap-3 text-xs shadow-2xs">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center text-sm shrink-0">
                                <i class="fa-solid fa-database"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-extrabold text-slate-900 text-xs">Mode Sumber: Otomatis Real-Time Database</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1">
                                        <i class="fa-solid fa-check text-[9px]"></i> Aktif
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-0.5">Statistik kuantitatif kependudukan dan layanan otomatis diambil langsung dari basis data sistem secara real-time.</p>
                            </div>
                        </div>
                    </div>

                    <!-- 4 Kartu Indikator Kuantitatif Monografi Kelurahan -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 pt-1">
                        
                        <!-- 1. Jumlah Penduduk (Jiwa) -->
                        <div class="p-3.5 bg-white rounded-2xl border border-sky-200 space-y-2.5 shadow-2xs">
                            <span class="text-xs font-bold text-sky-800 flex items-center gap-1.5 pb-2 border-b border-sky-100">
                                <i class="fa-solid fa-users text-sky-600"></i> Jumlah Penduduk
                            </span>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Angka / Jumlah Jiwa:</label>
                                <input type="text" name="stat_penduduk" value="{{ old('stat_penduduk', $profilData['sambutan']['stat_penduduk'] ?? '5.420+ Jiwa') }}" placeholder="Contoh: 5.420+ Jiwa" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-slate-50/50">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Keterangan / Sub-judul:</label>
                                <input type="text" name="stat_penduduk_sub" value="{{ old('stat_penduduk_sub', $profilData['sambutan']['stat_penduduk_sub'] ?? 'Total Penduduk Terdata') }}" placeholder="Contoh: Total Penduduk Terdata" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-sky-500 bg-slate-50/50">
                            </div>
                        </div>

                        <!-- 2. Kepala Keluarga (KK) -->
                        <div class="p-3.5 bg-white rounded-2xl border border-emerald-200 space-y-2.5 shadow-2xs">
                            <span class="text-xs font-bold text-emerald-800 flex items-center gap-1.5 pb-2 border-b border-emerald-100">
                                <i class="fa-solid fa-people-roof text-emerald-600"></i> Kepala Keluarga (KK)
                            </span>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Jumlah Kepala Keluarga:</label>
                                <input type="text" name="stat_kk" value="{{ old('stat_kk', $profilData['sambutan']['stat_kk'] ?? '1.385+ KK') }}" placeholder="Contoh: 1.385+ KK" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-900 focus:outline-none focus:border-emerald-500 bg-slate-50/50">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Keterangan / Sub-judul:</label>
                                <input type="text" name="stat_kk_sub" value="{{ old('stat_kk_sub', $profilData['sambutan']['stat_kk_sub'] ?? 'Kepala Keluarga Terdaftar') }}" placeholder="Contoh: Kepala Keluarga Terdaftar" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-emerald-500 bg-slate-50/50">
                            </div>
                        </div>

                        <!-- 3. Luas Wilayah Administratif -->
                        <div class="p-3.5 bg-white rounded-2xl border border-amber-200 space-y-2.5 shadow-2xs">
                            <span class="text-xs font-bold text-amber-800 flex items-center gap-1.5 pb-2 border-b border-amber-100">
                                <i class="fa-solid fa-map-location-dot text-amber-600"></i> Luas Wilayah
                            </span>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Luas Wilayah (km²):</label>
                                <input type="text" name="stat_luas" value="{{ old('stat_luas', $profilData['sambutan']['stat_luas'] ?? '8,45 km²') }}" placeholder="Contoh: 8,45 km²" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-900 focus:outline-none focus:border-amber-500 bg-slate-50/50">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Keterangan / Sub-judul:</label>
                                <input type="text" name="stat_luas_sub" value="{{ old('stat_luas_sub', $profilData['sambutan']['stat_luas_sub'] ?? 'Wilayah Pesisir & Daratan') }}" placeholder="Contoh: Wilayah Pesisir & Daratan" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-amber-500 bg-slate-50/50">
                            </div>
                        </div>

                        <!-- 4. Jumlah Lingkungan & RT -->
                        <div class="p-3.5 bg-white rounded-2xl border border-indigo-200 space-y-2.5 shadow-2xs">
                            <span class="text-xs font-bold text-indigo-800 flex items-center gap-1.5 pb-2 border-b border-indigo-100">
                                <i class="fa-solid fa-city text-indigo-600"></i> Lingkungan & RT
                            </span>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Jumlah Lingkungan / RT:</label>
                                <input type="text" name="stat_lingkungan" value="{{ old('stat_lingkungan', $profilData['sambutan']['stat_lingkungan'] ?? '4 Lingkungan / 16 RT') }}" placeholder="Contoh: 4 Lingkungan / 16 RT" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-900 focus:outline-none focus:border-indigo-500 bg-slate-50/50">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Keterangan / Sub-judul:</label>
                                <input type="text" name="stat_lingkungan_sub" value="{{ old('stat_lingkungan_sub', $profilData['sambutan']['stat_lingkungan_sub'] ?? 'Palanro Utara, Selatan, Pekkae, Madello') }}" placeholder="Contoh: Palanro Utara, Selatan, Pekkae, Madello" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-indigo-500 bg-slate-50/50">
                            </div>
                        </div>

                    </div>

                    <!-- Indikator Tambahan Monografi: Fasilitas Sosial & Keagamaan -->
                    <div class="p-4 bg-white rounded-2xl border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-3.5 shadow-2xs">
                        <div>
                            <label class="block font-bold text-slate-700 text-xs mb-1">
                                <i class="fa-solid fa-mosque text-rose-500 mr-1"></i> Sarana Ibadah & Fasilitas Publik:
                            </label>
                            <input type="text" name="stat_fasilitas" value="{{ old('stat_fasilitas', $profilData['sambutan']['stat_fasilitas'] ?? '12 Sarana Ibadah & 8 Posyandu') }}" placeholder="Contoh: 12 Sarana Ibadah & 8 Posyandu" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-900 focus:outline-none focus:border-rose-500 bg-slate-50/50">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 text-xs mb-1">Keterangan Fasilitas Publik:</label>
                            <input type="text" name="stat_fasilitas_sub" value="{{ old('stat_fasilitas_sub', $profilData['sambutan']['stat_fasilitas_sub'] ?? 'Fasilitas Sosial Kemasyarakatan') }}" placeholder="Contoh: Fasilitas Sosial Kemasyarakatan" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-rose-500 bg-slate-50/50">
                        </div>
                    </div>

                    <!-- Live Data Database Kuantitatif Saat Ini -->
                    <div class="p-3.5 rounded-xl bg-white border border-slate-200/90 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-database text-sky-600"></i>
                            <span class="font-extrabold text-slate-800">Metrik Database Sistem Saat Ini:</span>
                        </div>
                        <div class="flex items-center gap-3 text-xs flex-wrap font-semibold">
                            <span class="text-slate-700">Total Warga: <strong class="text-slate-900">{{ number_format($wargaCount ?? 0, 0, ',', '.') }}</strong> <span class="text-[10px] text-slate-400 font-normal">(L: {{ $wargaLakiCount ?? 0 }}, P: {{ $wargaPerempuanCount ?? 0 }})</span></span>
                            <span class="text-slate-300">•</span>
                            <span class="text-emerald-700">Surat Selesai: <strong>{{ number_format($suratSelesaiCount ?? 0, 0, ',', '.') }}</strong></span>
                            <span class="text-slate-300">•</span>
                            <span class="text-sky-700">Aduan Tuntas: <strong>{{ number_format($pengaduanSelesaiCount ?? 0, 0, ',', '.') }}</strong></span>
                            <span class="text-slate-300">•</span>
                            <span class="text-indigo-700">Berita: <strong>{{ number_format($beritaCount ?? 0, 0, ',', '.') }}</strong></span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold transition shadow-xs flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Sambutan & Profil Lurah
                    </button>
                </div>
            </form>
        </div>
        </div>
        <!-- END SUBTAB 1 -->
    </div>
    <!-- END TAB 1 (tab-sambutan) -->

    <!-- ============================================================== -->
    <!-- TAB 4: 4 LINGKUNGAN & POTENSI WILAYAH PALANRO                  -->
    <!-- ============================================================== -->
    <div id="tab-wilayah" class="tab-content hidden space-y-6">

        <!-- SUB-TAB NAVIGASI PINTASAN KE 4 TABS PROFIL KELURAHAN -->
        <div class="bg-white rounded-2xl p-2 border border-slate-200/90 shadow-2xs flex items-center gap-2 overflow-x-auto text-xs font-bold scrollbar-none">
            <button type="button" onclick="pindahTab('tab-sambutan')" class="px-4 py-2.5 rounded-xl transition flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 whitespace-nowrap">
                <i class="fa-solid fa-scroll"></i>
                <span>Amanat Sambutan & Profil Lurah</span>
            </button>
            <button type="button" onclick="pindahTab('tab-wilayah')" class="px-4 py-2.5 rounded-xl transition flex items-center gap-2 bg-blue-600 text-white shadow-xs whitespace-nowrap">
                <i class="fa-solid fa-water text-white"></i>
                <span>4 Lingkungan Palanro</span>
            </button>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3.5 border-b border-slate-100 mb-5 gap-2">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-water"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Kelola Karakteristik & Potensi 4 Lingkungan Palanro</h3>
                        <p class="text-[11px] text-slate-400">Atur profil, keunggulan wilayah, dan potensi maritim/pertanian pada 4 lingkungan administratif</p>
                    </div>
                </div>
                <a href="{{ route('profil', ['tab' => 'wilayah']) }}" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-blue-50 text-blue-800 hover:bg-blue-100 border border-blue-200 text-xs font-bold inline-flex items-center gap-1.5 transition self-start sm:self-center shrink-0">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    <span>Tampil di Tab Publik</span>
                </a>
            </div>

                <form action="{{ route('admin.profil.wilayah.update') }}" method="POST" class="space-y-5 text-xs">
                    @csrf

                    <!-- Header Info -->
                    <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200/80 space-y-3">
                        <div>
                            <label class="block font-bold text-blue-950 mb-1">Judul Bagian / Header Wilayah: <span class="text-rose-600">*</span></label>
                            <input type="text" name="judul" required value="{{ old('judul', $profilData['wilayah']['judul'] ?? 'Karakteristik & Potensi 4 Lingkungan Kelurahan Palanro') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-blue-200 font-bold text-slate-900 focus:outline-none focus:border-blue-500 bg-white">
                        </div>
                        <div>
                            <label class="block font-bold text-blue-950 mb-1">Deskripsi / Penjelasan Singkat Wilayah: <span class="text-rose-600">*</span></label>
                            <textarea name="deskripsi" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-blue-200 text-slate-800 focus:outline-none focus:border-blue-500 bg-white leading-relaxed">{{ old('deskripsi', $profilData['wilayah']['deskripsi'] ?? 'Setiap lingkungan di Palanro memiliki keunikan sosial, letak geografis, serta kontribusi penting bagi pergerakan kemajuan wilayah.') }}</textarea>
                        </div>
                    </div>

                    <!-- 4 Lingkungan Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Lingkungan 1: Palanro Utara -->
                        <div class="p-4 rounded-2xl bg-white border border-slate-200 space-y-2.5">
                            <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                                <span class="w-6 h-6 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-bold">1</span>
                                <span class="font-extrabold text-slate-900">Lingkungan 1</span>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Nama Lingkungan: <span class="text-rose-600">*</span></label>
                                <input type="text" name="lingkungan_1_nama" required value="{{ old('lingkungan_1_nama', $profilData['wilayah']['lingkungan_1_nama'] ?? 'Lingkungan Palanro Utara') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-slate-50/50">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Tagline / Sub-judul Potensi: <span class="text-rose-600">*</span></label>
                                <input type="text" name="lingkungan_1_sub" required value="{{ old('lingkungan_1_sub', $profilData['wilayah']['lingkungan_1_sub'] ?? 'Pesisir & Sentra Nelayan Selat Makassar') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-sky-700 focus:outline-none focus:border-sky-500 bg-slate-50/50">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Uraian Karakteristik / Potensi: <span class="text-rose-600">*</span></label>
                                <textarea name="lingkungan_1_deskripsi" rows="3" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:border-sky-500 bg-slate-50/50 leading-relaxed">{{ old('lingkungan_1_deskripsi', $profilData['wilayah']['lingkungan_1_deskripsi'] ?? 'Kawasan bahari tangguh dengan dermaga perahu nelayan, budidaya tambak, serta aktivitas perikanan laut yang menopang kedaulatan pangan bahari Barru.') }}</textarea>
                            </div>
                        </div>

                        <!-- Lingkungan 2: Palanro Selatan -->
                        <div class="p-4 rounded-2xl bg-white border border-slate-200 space-y-2.5">
                            <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                                <span class="w-6 h-6 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-bold">2</span>
                                <span class="font-extrabold text-slate-900">Lingkungan 2</span>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Nama Lingkungan: <span class="text-rose-600">*</span></label>
                                <input type="text" name="lingkungan_2_nama" required value="{{ old('lingkungan_2_nama', $profilData['wilayah']['lingkungan_2_nama'] ?? 'Lingkungan Palanro Selatan') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-amber-500 bg-slate-50/50">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Tagline / Sub-judul Potensi: <span class="text-rose-600">*</span></label>
                                <input type="text" name="lingkungan_2_sub" required value="{{ old('lingkungan_2_sub', $profilData['wilayah']['lingkungan_2_sub'] ?? 'Jantung Perdagangan & Pasar Sentral') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-amber-700 focus:outline-none focus:border-amber-500 bg-slate-50/50">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Uraian Karakteristik / Potensi: <span class="text-rose-600">*</span></label>
                                <textarea name="lingkungan_2_deskripsi" rows="3" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:border-amber-500 bg-slate-50/50 leading-relaxed">{{ old('lingkungan_2_deskripsi', $profilData['wilayah']['lingkungan_2_deskripsi'] ?? 'Denyut perekonomian utama yang dihuni oleh para pelaku UMKM, pedagang pasar tradisional Palanro, deretan pertokoan, serta perputaran komersial kecamatan.') }}</textarea>
                            </div>
                        </div>

                        <!-- Lingkungan 3: Pekkae -->
                        <div class="p-4 rounded-2xl bg-white border border-slate-200 space-y-2.5">
                            <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                                <span class="w-6 h-6 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold">3</span>
                                <span class="font-extrabold text-slate-900">Lingkungan 3</span>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Nama Lingkungan: <span class="text-rose-600">*</span></label>
                                <input type="text" name="lingkungan_3_nama" required value="{{ old('lingkungan_3_nama', $profilData['wilayah']['lingkungan_3_nama'] ?? 'Lingkungan Pekkae') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-indigo-500 bg-slate-50/50">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Tagline / Sub-judul Potensi: <span class="text-rose-600">*</span></label>
                                <input type="text" name="lingkungan_3_sub" required value="{{ old('lingkungan_3_sub', $profilData['wilayah']['lingkungan_3_sub'] ?? 'Koridor Mobilitas & Poros Trans-Sulawesi') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-indigo-700 focus:outline-none focus:border-indigo-500 bg-slate-50/50">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Uraian Karakteristik / Potensi: <span class="text-rose-600">*</span></label>
                                <textarea name="lingkungan_3_deskripsi" rows="3" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:border-indigo-500 bg-slate-50/50 leading-relaxed">{{ old('lingkungan_3_deskripsi', $profilData['wilayah']['lingkungan_3_deskripsi'] ?? 'Simpul transit transportasi antar-kabupaten, sentra layanan pendidikan, fasilitas rumah ibadah, serta keterhubungan cepat menuju pusat ibu kota kabupaten.') }}</textarea>
                            </div>
                        </div>

                        <!-- Lingkungan 4: Madello -->
                        <div class="p-4 rounded-2xl bg-white border border-slate-200 space-y-2.5">
                            <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                                <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold">4</span>
                                <span class="font-extrabold text-slate-900">Lingkungan 4</span>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Nama Lingkungan: <span class="text-rose-600">*</span></label>
                                <input type="text" name="lingkungan_4_nama" required value="{{ old('lingkungan_4_nama', $profilData['wilayah']['lingkungan_4_nama'] ?? 'Lingkungan Madello') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-emerald-500 bg-slate-50/50">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Tagline / Sub-judul Potensi: <span class="text-rose-600">*</span></label>
                                <input type="text" name="lingkungan_4_sub" required value="{{ old('lingkungan_4_sub', $profilData['wilayah']['lingkungan_4_sub'] ?? 'Kawasan Hijau, Pertanian & Tambak') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-emerald-700 focus:outline-none focus:border-emerald-500 bg-slate-50/50">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 text-[11px] mb-1">Uraian Karakteristik / Potensi: <span class="text-rose-600">*</span></label>
                                <textarea name="lingkungan_4_deskripsi" rows="3" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:border-emerald-500 bg-slate-50/50 leading-relaxed">{{ old('lingkungan_4_deskripsi', $profilData['wilayah']['lingkungan_4_deskripsi'] ?? 'Membentang hamparan sawah produktif dan tambak ikan air payau, permukiman warga yang rukun, serta menjadi lumbung ketahanan pangan lokal yang asri.') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold transition shadow-xs flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan 4 Lingkungan Palanro
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!-- END TAB 4 (tab-wilayah) -->

    <!-- ============================================================== -->
    <!-- TAB SEJARAH KELURAHAN                                          -->
    <!-- ============================================================== -->
    <div id="tab-sejarah" class="tab-content hidden space-y-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
            <div class="flex items-center gap-2.5 pb-3.5 border-b border-slate-100 mb-5">
                <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-landmark"></i>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Pengaturan Sejarah Kelurahan</h3>
                    <p class="text-[11px] text-slate-400">Kelola narasi sejarah Kelurahan Palanro yang tampil pada laman Profil Kelurahan</p>
                </div>
            </div>

            <form action="{{ route('admin.profil.sejarah.update') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-800 mb-1.5">Judul Sejarah: <span class="text-rose-600">*</span></label>
                    <input type="text" name="sejarah_judul" required value="{{ old('sejarah_judul', $profilData['sejarah']['judul'] ?? 'Sejarah Kelurahan Palanro') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-emerald-500 bg-white">
                </div>

                <div>
                    <label class="block font-bold text-slate-800 mb-1.5">Sub-Judul / Ringkasan Singkat:</label>
                    <input type="text" name="sejarah_sub_judul" value="{{ old('sejarah_sub_judul', $profilData['sejarah']['sub_judul'] ?? 'Dari Kelurahan Persiapan (1993) hingga Kelurahan Definitif di Kecamatan Mallusetasi, Kabupaten Barru.') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-900 focus:outline-none focus:border-emerald-500 bg-white">
                </div>

                <div>
                    <label class="block font-bold text-slate-800 mb-1.5">Isi Narasi Sejarah Kelurahan: <span class="text-rose-600">*</span></label>
                    @php
                        $sejarahDefaultAdmin = "Pada tahun 1993 Kelurahan Palanro mendapat pengakuan secara hukum dari Pemerintah Kabupaten Barru, sebagai Kelurahan yang berdiri sendiri dengan status sebagai KELURAHAN PERSIAPAN PALANRO dan sebagai Lurah pertama adalah MAMMA HUSAIN.\n\nPada tahun 1997 Kelurahan Palanro menjadi Kelurahan yang definitif dan MAMMA HUSAIN masih dipercayakan oleh Pemerintah Kabupaten Barru menjadi Lurah Palanro sampai tahun 1999.\n\nPada tahun 1999 Lurah Palanro MAMMA HUSAIN berakhir masa jabatannya dan digantikan oleh Lurah yang baru yaitu ANDI ACHMAD periode 1999 – 2010; Tahun 2010 Lurah Palanro yang kedua berakhir masa jabatannya dan digantikan oleh S. RIFATULLAH AKIL, S.STP, MM, sampai sekarang.";
                    @endphp
                    <textarea name="sejarah_narasi" rows="9" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:border-emerald-500 bg-white leading-relaxed">{{ old('sejarah_narasi', $profilData['sejarah']['narasi'] ?? ($profil->sejarah ?? $sejarahDefaultAdmin)) }}</textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition shadow-xs flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Sejarah Kelurahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TAB 2: STRUKTUR ORGANISASI KELURAHAN & PENGELOLAAN STAF         -->
    <!-- ============================================================== -->
    <div id="tab-struktur" class="tab-content hidden space-y-6">

        <!-- KARTU STATISTIK APARATUR & AKSI UTAMA -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-sky-700 bg-sky-50 px-2.5 py-1 rounded-md border border-sky-200 inline-block">
                        <i class="fa-solid fa-sitemap mr-1"></i> Struktur Aparatur
                    </span>
                    <span class="text-slate-300">|</span>
                    <span class="text-xs text-slate-500 font-medium">Pemerintah Kelurahan Palanro</span>
                </div>
                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Kelola Struktur Organisasi & Staf Kelurahan</h3>
                <p class="text-xs text-slate-500 max-w-2xl mt-1 leading-relaxed">
                    Seluruh aparatur mulai dari Lurah, Seklur, Kepala Seksi, Staf Pelaksana, hingga Kepala Lingkungan dan Ketua RT dapat diedit namanya, jabatannya, dan fotonya di sini secara langsung.
                </p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <button type="button" onclick="bukaModalTambahStaf()" class="px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs transition flex items-center gap-1.5 shadow-xs">
                    <i class="fa-solid fa-user-plus"></i> Tambah Staf Baru
                </button>
                <form action="{{ route('admin.profil.struktur.reset') }}" method="POST" data-confirm="Kembalikan struktur organisasi ke susunan awal?" data-confirm-title="Reset Struktur Organisasi" data-confirm-type="warning" data-confirm-ok="Ya, Reset">
                    @csrf
                    <button type="submit" class="px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition border border-slate-200 shadow-2xs">
                        <i class="fa-solid fa-rotate-left mr-1"></i> Reset Default
                    </button>
                </form>
            </div>
        </div>

        <!-- PRATINJAU INTERAKTIF REACT BAGAN ORGANISASI -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4 w-full">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-sitemap text-sky-600 text-base"></i>
                    <h3 class="text-sm font-extrabold text-slate-900">Pratinjau Live Bagan Struktur Organisasi</h3>
                </div>
                <span class="text-[11px] text-slate-500 font-medium">Bagan Interaktif & Ekspor Gambar</span>
            </div>

            <div id="bagan-organisasi-root" class="w-full">
                <div class="w-full min-h-[360px] flex flex-col items-center justify-center p-10 bg-slate-50 rounded-2xl border border-slate-200 text-slate-500 space-y-2">
                    <i class="fa-solid fa-spinner fa-spin text-2xl text-sky-600"></i>
                    <p class="text-xs font-semibold">Memuat Bagan Struktur Interaktif...</p>
                </div>
            </div>
        </div>

        <!-- DAFTAR PENGELOLAAN STAF & PERANGKAT LENGKAP (FULL WIDTH & SEMUA BISA DIEDIT) -->
        <div class="space-y-6 w-full">

            <!-- 1. KEPALA KELURAHAN (LURAH) -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4 w-full">
                <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-user-tie"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Kepala Kelurahan (Lurah)</h3>
                            <p class="text-[11px] text-slate-400">Pimpinan tertinggi Pemerintah Kelurahan Palanro</p>
                        </div>
                    </div>
                    <button type="button" onclick="bukaModalEditStaf('lurah', '{{ addslashes($struktur['lurah']['name']) }}', '{{ addslashes($struktur['lurah']['title'] ?? 'LURAH') }}', '{{ $struktur['lurah']['photo'] ?? '' }}', '{{ addslashes($struktur['lurah']['nip'] ?? '') }}')" class="px-3.5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                        <i class="fa-solid fa-pen-to-square"></i> Edit Lurah
                    </button>
                </div>

                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200 w-full">
                    @if(!empty($struktur['lurah']['photo']))
                        <img src="{{ $struktur['lurah']['photo'] }}" alt="Foto Lurah" class="w-20 h-24 rounded-xl object-cover object-top border-2 border-sky-600 shadow-xs bg-white shrink-0">
                    @else
                        <div class="w-20 h-24 rounded-xl border-2 border-slate-300 bg-slate-100 text-slate-400 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user text-2xl"></i>
                        </div>
                    @endif
                    <div class="space-y-1 text-center sm:text-left flex-1">
                        <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider text-sky-700 bg-sky-100 px-2 py-0.5 rounded">
                            {{ $struktur['lurah']['title'] ?? 'LURAH' }}
                        </span>
                        <h4 class="text-base font-extrabold text-slate-900">{{ $struktur['lurah']['name'] }}</h4>
                        <p class="text-xs text-slate-500 font-medium">{{ !empty($struktur['lurah']['nip']) ? (str_starts_with($struktur['lurah']['nip'], '1') || str_starts_with($struktur['lurah']['nip'], '19') ? 'NIP. ' . $struktur['lurah']['nip'] : $struktur['lurah']['nip']) : 'Pimpinan Wilayah' }}</p>
                    </div>
                </div>

                <!-- KANVAS TANDA TANGAN DIGITAL LEMONADEJS UNTUK LURAH (KEPALA KELURAHAN) -->
                <div class="p-5 rounded-2xl bg-gradient-to-br from-sky-50/70 via-white to-indigo-50/40 border-2 border-sky-200/80 shadow-xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-sky-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-sky-600 text-white flex items-center justify-center text-xs font-bold shadow-xs">
                                <i class="fa-solid fa-signature text-sm"></i>
                            </span>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="text-xs sm:text-sm font-extrabold text-slate-900">
                                        Tanda Tangan Digital Kepala Kelurahan (Lurah)
                                    </h4>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-sky-800 bg-sky-100 px-2 py-0.5 rounded-full border border-sky-300">
                                        LemonadeJS Canvas
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    Tanda tangan ini otomatis tersemat pada cetakan surat resmi kelurahan yang disahkan oleh <strong>{{ $struktur['lurah']['name'] }}</strong>.
                                </p>
                            </div>
                        </div>

                        <div id="status-badge-signature-lurah" class="flex items-center gap-2">
                            @if(!empty($struktur['lurah']['signature']))
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-[11px] font-bold border border-emerald-300 flex items-center gap-1.5 shadow-2xs">
                                    <i class="fa-solid fa-circle-check text-emerald-600"></i> Tanda Tangan Aktif
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 text-[11px] font-bold border border-amber-300 flex items-center gap-1.5">
                                    <i class="fa-solid fa-triangle-exclamation text-amber-600"></i> Belum Dibuat
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                        <!-- Area Kanvas Interaktif LemonadeJS -->
                        <div class="lg:col-span-8 space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <label class="font-extrabold text-slate-700 flex items-center gap-1.5">
                                    <i class="fa-solid fa-pen-nib text-sky-600"></i>
                                    Goreskan Tanda Tangan di Bawah:
                                </label>
                                <span class="text-[11px] text-slate-400 font-medium">Mendukung Mouse, Touchscreen & Stylus</span>
                            </div>

                            <!-- Canvas Wrapper -->
                            <div class="bg-white rounded-2xl border-2 border-dashed border-sky-300 p-3 shadow-inner flex flex-col items-center justify-center relative overflow-hidden group">
                                <div id="lemonade-signature-pad-lurah" class="w-full flex justify-center py-1"></div>
                                <div class="text-[10px] text-slate-400 mt-1 italic text-center">
                                    *Tarik mouse atau sentuh layar di dalam kotak canvas untuk menandatangani.
                                </div>
                            </div>

                            <!-- Tombol Aksi Kanvas -->
                            <div class="flex items-center justify-between gap-2 flex-wrap pt-1">
                                <button type="button" onclick="clearSignatureLurah()" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition flex items-center gap-1.5 border border-slate-200 shadow-2xs">
                                    <i class="fa-solid fa-eraser text-slate-500"></i> Bersihkan Kanvas
                                </button>

                                <button type="button" onclick="simpanSignatureLurah()" id="btn-simpan-signature-lurah" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 active:scale-95 text-white font-extrabold text-xs transition flex items-center gap-2 shadow-xs">
                                    <i class="fa-solid fa-floppy-disk"></i> Simpan Tanda Tangan Lurah
                                </button>
                            </div>

                            <!-- Alert Notifikasi Feedback -->
                            <div id="signature-feedback-lurah" class="hidden p-3 rounded-xl text-xs font-bold transition duration-200"></div>
                        </div>

                        <!-- Pratinjau Tanda Tangan Tersimpan -->
                        <div class="lg:col-span-4 bg-white/95 p-4 rounded-2xl border border-slate-200 shadow-2xs space-y-3">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                                <span class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                                    <i class="fa-solid fa-eye text-sky-600"></i> Tanda Tangan Saat Ini
                                </span>
                                <span class="text-[10px] text-slate-400 font-medium">Pratinjau Resmi</span>
                            </div>

                            <div class="h-32 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center p-3 relative overflow-hidden">
                                <img id="img-preview-signature-lurah" src="{{ !empty($struktur['lurah']['signature']) ? $struktur['lurah']['signature'] : '' }}" alt="Pratinjau Tanda Tangan Lurah" class="{{ !empty($struktur['lurah']['signature']) ? '' : 'hidden' }} max-h-28 max-w-full object-contain filter drop-shadow-sm transition">
                                <div id="empty-signature-lurah" class="{{ !empty($struktur['lurah']['signature']) ? 'hidden' : '' }} text-center text-slate-400 space-y-1">
                                    <i class="fa-solid fa-file-signature text-2xl text-slate-300"></i>
                                    <p class="text-[11px] font-medium">Belum ada tanda tangan tersimpan.</p>
                                </div>
                            </div>

                            <div class="text-[10.5px] text-slate-500 bg-slate-50 p-2.5 rounded-xl border border-slate-200/70 leading-relaxed">
                                <strong>Pejabat:</strong> {{ $struktur['lurah']['name'] }}<br>
                                <strong>Jabatan:</strong> {{ $struktur['lurah']['title'] ?? 'LURAH' }} Palanro
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. SEKRETARIAT KELURAHAN (SEKLUR, OPERATOR & STAF FULL WIDTH) -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5 w-full">
                <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-briefcase"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Sekretariat Kelurahan Palanro</h3>
                            <p class="text-[11px] text-slate-400">Sekretaris lurah, operator sistem data, dan staf administrasi umum</p>
                        </div>
                    </div>
                    <button type="button" onclick="bukaModalTambahStafKhusus('seklur')" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                        <i class="fa-solid fa-plus"></i> Tambah Staf Sekretariat
                    </button>
                </div>

                <!-- Pimpinan Sekretariat: Seklur & Operator -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
                    <!-- Seklur -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3 w-full">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $struktur['sekretariat']['seklur']['photo'] }}" alt="Seklur" class="w-12 h-14 rounded-lg object-cover object-top border border-slate-300 bg-white shrink-0" onerror="this.src='https://ui-avatars.com/api/?name=Seklur&background=165B33&color=fff'">
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold text-slate-400 block uppercase">{{ $struktur['sekretariat']['seklur']['title'] }}</span>
                                <h5 class="text-xs font-extrabold text-slate-900 truncate">{{ $struktur['sekretariat']['seklur']['name'] }}</h5>
                                <p class="text-[10px] text-slate-500 truncate">{{ !empty($struktur['sekretariat']['seklur']['nip']) ? 'NIP. ' . $struktur['sekretariat']['seklur']['nip'] : 'Sekretariat Kelurahan' }}</p>
                            </div>
                        </div>
                        <button type="button" onclick="bukaModalEditStaf('seklur', '{{ addslashes($struktur['sekretariat']['seklur']['name']) }}', '{{ addslashes($struktur['sekretariat']['seklur']['title'] ?? 'SEKRETARIS LURAH') }}', '{{ $struktur['sekretariat']['seklur']['photo'] }}', '{{ addslashes($struktur['sekretariat']['seklur']['nip'] ?? '') }}')" class="p-2 rounded-xl bg-white hover:bg-slate-100 text-sky-700 text-xs border border-slate-200 transition shadow-2xs shrink-0" title="Edit Seklur">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </div>

                    <!-- Operator -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3 w-full">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $struktur['sekretariat']['operator']['photo'] }}" alt="Operator" class="w-12 h-14 rounded-lg object-cover object-top border border-slate-300 bg-white shrink-0" onerror="this.src='https://ui-avatars.com/api/?name=Operator&background=165B33&color=fff'">
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold text-slate-400 block uppercase">{{ $struktur['sekretariat']['operator']['title'] }}</span>
                                <h5 class="text-xs font-extrabold text-slate-900 truncate">{{ $struktur['sekretariat']['operator']['name'] }}</h5>
                                <p class="text-[10px] text-slate-500 truncate">{{ $struktur['sekretariat']['operator']['role'] }}</p>
                                @if(!empty($struktur['sekretariat']['operator']['nip']))
                                    <p class="text-[10px] text-emerald-600 font-semibold truncate">NIP. {{ $struktur['sekretariat']['operator']['nip'] }}</p>
                                @endif
                            </div>
                        </div>
                        <button type="button" onclick="bukaModalEditStaf('op_seklur', '{{ addslashes($struktur['sekretariat']['operator']['name']) }}', '{{ addslashes($struktur['sekretariat']['operator']['role'] ?? '') }}', '{{ $struktur['sekretariat']['operator']['photo'] }}', '{{ addslashes($struktur['sekretariat']['operator']['nip'] ?? '') }}')" class="p-2 rounded-xl bg-white hover:bg-slate-100 text-sky-700 text-xs border border-slate-200 transition shadow-2xs shrink-0" title="Edit Operator">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </div>
                </div>

                <!-- Daftar Staf Sekretariat (FULL WIDTH & EDITABLE) -->
                <div class="w-full">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 block mb-2.5">
                        Daftar Staf Sekretariat ({{ count($struktur['sekretariat']['staff'] ?? []) }} Staf):
                    </span>

                    <div class="space-y-2.5 w-full">
                        @forelse($struktur['sekretariat']['staff'] as $st)
                            <div class="p-3.5 rounded-2xl bg-white border border-slate-200 flex items-center justify-between gap-3 hover:border-emerald-300 hover:shadow-2xs transition w-full">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img src="{{ $st['photo'] }}" alt="{{ $st['name'] }}" class="w-11 h-13 rounded-xl object-cover object-top border border-slate-200 bg-slate-100 shrink-0" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($st['name']) }}&background=165B33&color=fff'">
                                    <div class="min-w-0">
                                        <h6 class="text-xs font-extrabold text-slate-900">{{ $st['name'] }}</h6>
                                        <span class="text-[11px] text-slate-500 block">{{ $st['role'] ?? 'Staff Sekretariat' }}</span>
                                        @if(!empty($st['nip']))
                                            <span class="text-[10px] text-emerald-600 font-semibold block">NIP. {{ $st['nip'] }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" onclick="bukaModalEditStaf('{{ $st['id'] ?? $st['name'] }}', '{{ addslashes($st['name']) }}', '{{ addslashes($st['role'] ?? 'Staff Sekretariat') }}', '{{ $st['photo'] }}', '{{ addslashes($st['nip'] ?? '') }}')" class="p-2 rounded-xl bg-slate-50 hover:bg-sky-50 text-sky-600 hover:text-sky-700 border border-slate-200 text-xs transition" title="Edit Staf">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <form action="{{ route('admin.profil.staf.delete', $st['id'] ?? $st['name']) }}" method="POST" data-confirm="Hapus staf {{ $st['name'] }}?" data-confirm-title="Hapus Data Staf" data-confirm-type="danger" data-confirm-ok="Ya, Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-xl bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 text-xs transition" title="Hapus Staf">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic">Belum ada staf tambahan di Sekretariat.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- 3. SEKSI-SEKSI PELAYANAN (TAPEM, PPM, TRANTIB) - FULL WIDTH & EDITABLE -->
            @foreach($struktur['seksi'] as $index => $seksi)
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4 w-full">
                    <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-extrabold">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-900">{{ $seksi['title'] }}</h3>
                                <p class="text-[11px] text-slate-400">{{ $seksi['shortTitle'] }} Kelurahan Palanro</p>
                            </div>
                        </div>
                        <button type="button" onclick="bukaModalTambahStafKhusus('{{ $seksi['id'] }}')" class="px-3.5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                            <i class="fa-solid fa-plus"></i> Tambah Staf {{ $seksi['shortTitle'] }}
                        </button>
                    </div>

                    <!-- Kepala Seksi (Kasi) -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3 w-full">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $seksi['kasi']['photo'] }}" alt="{{ $seksi['kasi']['name'] }}" class="w-12 h-14 rounded-lg object-cover object-top border border-slate-300 bg-white shrink-0" onerror="this.src='https://ui-avatars.com/api/?name=Kasi&background=165B33&color=fff'">
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold text-sky-700 block uppercase">KEPALA SEKSI</span>
                                <h5 class="text-xs font-extrabold text-slate-900 truncate">{{ $seksi['kasi']['name'] }}</h5>
                                <p class="text-[10px] text-slate-500 truncate">{{ $seksi['title'] }}</p>
                                @if(!empty($seksi['kasi']['nip']))
                                    <p class="text-[10px] text-emerald-600 font-semibold truncate">NIP. {{ $seksi['kasi']['nip'] }}</p>
                                @endif
                            </div>
                        </div>
                        <button type="button" onclick="bukaModalEditStaf('{{ $seksi['id'] }}', '{{ addslashes($seksi['kasi']['name']) }}', '{{ addslashes($seksi['title']) }}', '{{ $seksi['kasi']['photo'] }}', '{{ addslashes($seksi['kasi']['nip'] ?? '') }}')" class="p-2 rounded-xl bg-white hover:bg-slate-100 text-sky-700 text-xs border border-slate-200 transition shadow-2xs shrink-0" title="Edit Kepala Seksi">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </div>

                    @if(($seksi['id'] ?? '') === 'seksi_tapem' || str_contains(strtolower($seksi['title']), 'pemerintahan'))
                        <!-- KANVAS TANDA TANGAN DIGITAL LEMONADEJS UNTUK KEPALA SEKSI TATA PEMERINTAHAN -->
                        <div class="p-5 rounded-2xl bg-gradient-to-br from-emerald-50/70 via-white to-sky-50/40 border-2 border-emerald-200/80 shadow-xs space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-emerald-100">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-xs font-bold shadow-xs">
                                        <i class="fa-solid fa-signature text-sm"></i>
                                    </span>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h4 class="text-xs sm:text-sm font-extrabold text-slate-900">
                                                Tanda Tangan Digital Kasi Tata Pemerintahan
                                            </h4>
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full border border-emerald-300">
                                                LemonadeJS Canvas
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-0.5">
                                            Tanda tangan ini otomatis tersemat pada cetakan surat resmi (Model N1 & Pengantar Catin Sehat) yang ditandatangani oleh <strong>{{ $seksi['kasi']['name'] }}</strong>.
                                        </p>
                                    </div>
                                </div>

                                <div id="status-badge-signature-tapem" class="flex items-center gap-2">
                                    @if(!empty($seksi['kasi']['signature']))
                                        <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-[11px] font-bold border border-emerald-300 flex items-center gap-1.5 shadow-2xs">
                                            <i class="fa-solid fa-circle-check text-emerald-600"></i> Tanda Tangan Aktif
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 text-[11px] font-bold border border-amber-300 flex items-center gap-1.5">
                                            <i class="fa-solid fa-triangle-exclamation text-amber-600"></i> Belum Dibuat
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                                <!-- Area Kanvas Interaktif LemonadeJS -->
                                <div class="lg:col-span-8 space-y-3">
                                    <div class="flex items-center justify-between text-xs">
                                        <label class="font-extrabold text-slate-700 flex items-center gap-1.5">
                                            <i class="fa-solid fa-pen-nib text-emerald-600"></i>
                                            Goreskan Tanda Tangan di Bawah:
                                        </label>
                                        <span class="text-[11px] text-slate-400 font-medium">Mendukung Mouse, Touchscreen & Stylus</span>
                                    </div>

                                    <!-- Canvas Wrapper -->
                                    <div class="bg-white rounded-2xl border-2 border-dashed border-emerald-300 p-3 shadow-inner flex flex-col items-center justify-center relative overflow-hidden group">
                                        <div id="lemonade-signature-pad-tapem" class="w-full flex justify-center py-1"></div>
                                        <div class="text-[10px] text-slate-400 mt-1 italic text-center">
                                            *Tarik mouse atau sentuh layar di dalam kotak canvas untuk menandatangani.
                                        </div>
                                    </div>

                                    <!-- Tombol Aksi Kanvas -->
                                    <div class="flex items-center justify-between gap-2 flex-wrap pt-1">
                                        <button type="button" onclick="clearSignatureTapem()" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition flex items-center gap-1.5 border border-slate-200 shadow-2xs">
                                            <i class="fa-solid fa-eraser text-slate-500"></i> Bersihkan Kanvas
                                        </button>

                                        <button type="button" onclick="simpanSignatureTapem()" id="btn-simpan-signature-tapem" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-extrabold text-xs transition flex items-center gap-2 shadow-xs">
                                            <i class="fa-solid fa-floppy-disk"></i> Simpan Tanda Tangan Kasi
                                        </button>
                                    </div>

                                    <!-- Alert Notifikasi Feedback -->
                                    <div id="signature-feedback-tapem" class="hidden p-3 rounded-xl text-xs font-bold transition duration-200"></div>
                                </div>

                                <!-- Pratinjau Tanda Tangan Tersimpan -->
                                <div class="lg:col-span-4 bg-white/95 p-4 rounded-2xl border border-slate-200 shadow-2xs space-y-3">
                                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                                        <span class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                                            <i class="fa-solid fa-eye text-sky-600"></i> Tanda Tangan Saat Ini
                                        </span>
                                        <span class="text-[10px] text-slate-400 font-medium">Pratinjau Resmi</span>
                                    </div>

                                    <div class="h-32 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center p-3 relative overflow-hidden">
                                        <img id="img-preview-signature-tapem" src="{{ !empty($seksi['kasi']['signature']) ? $seksi['kasi']['signature'] : '' }}" alt="Pratinjau Tanda Tangan" class="{{ !empty($seksi['kasi']['signature']) ? '' : 'hidden' }} max-h-28 max-w-full object-contain filter drop-shadow-sm transition">
                                        <div id="empty-signature-tapem" class="{{ !empty($seksi['kasi']['signature']) ? 'hidden' : '' }} text-center text-slate-400 space-y-1">
                                            <i class="fa-solid fa-file-signature text-2xl text-slate-300"></i>
                                            <p class="text-[11px] font-medium">Belum ada tanda tangan tersimpan.</p>
                                        </div>
                                    </div>

                                    <div class="text-[10.5px] text-slate-500 bg-slate-50 p-2.5 rounded-xl border border-slate-200/70 leading-relaxed">
                                        <strong>Pejabat:</strong> {{ $seksi['kasi']['name'] }}<br>
                                        <strong>Jabatan:</strong> Kepala Seksi Tata Pemerintahan
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Daftar Staf Seksi (FULL WIDTH & EDITABLE) -->
                    <div class="w-full">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 block mb-2">
                            Daftar Staf Pelaksana {{ $seksi['shortTitle'] }} ({{ count($seksi['staff'] ?? []) }} Staf):
                        </span>

                        <div class="space-y-2.5 w-full">
                            @forelse($seksi['staff'] as $st)
                                <div class="p-3.5 rounded-2xl bg-white border border-slate-200 flex items-center justify-between gap-3 hover:border-sky-300 hover:shadow-2xs transition w-full">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <img src="{{ $st['photo'] }}" alt="{{ $st['name'] }}" class="w-11 h-13 rounded-xl object-cover object-top border border-slate-200 bg-slate-100 shrink-0" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($st['name']) }}&background=165B33&color=fff'">
                                        <div class="min-w-0">
                                            <h6 class="text-xs font-extrabold text-slate-900">{{ $st['name'] }}</h6>
                                            <span class="text-[11px] text-slate-500 block">{{ $st['role'] ?? 'Staff Pelaksana' }}</span>
                                            @if(!empty($st['nip']))
                                                <span class="text-[10px] text-emerald-600 font-semibold block">NIP. {{ $st['nip'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <button type="button" onclick="bukaModalEditStaf('{{ $st['id'] ?? $st['name'] }}', '{{ addslashes($st['name']) }}', '{{ addslashes($st['role'] ?? 'Staff Pelaksana') }}', '{{ $st['photo'] }}', '{{ addslashes($st['nip'] ?? '') }}')" class="p-2 rounded-xl bg-slate-50 hover:bg-sky-50 text-sky-600 hover:text-sky-700 border border-slate-200 text-xs transition" title="Edit Staf">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <form action="{{ route('admin.profil.staf.delete', $st['id'] ?? $st['name']) }}" method="POST" data-confirm="Hapus staf {{ $st['name'] }}?" data-confirm-title="Hapus Data Staf" data-confirm-type="danger" data-confirm-ok="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-xl bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 text-xs transition" title="Hapus Staf">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-400 italic">Belum ada staf terdaftar pada seksi ini.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- 4. KEPALA LINGKUNGAN & RUKUN TETANGGA (RT) - FULL WIDTH & EDITABLE -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-6 w-full">
                <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-people-roof"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Perangkat Lingkungan & Rukun Tetangga (RT)</h3>
                            <p class="text-[11px] text-slate-400">Kepala Lingkungan (Kaling) dan Ketua RT se-Kelurahan Palanro</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 w-full">
                    @foreach($struktur['lingkungan'] as $lingk)
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4 w-full">
                            <!-- Header Lingkungan -->
                            <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                                <div>
                                    <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wide">{{ $lingk['shortTitle'] }}</h4>
                                    <p class="text-[10px] text-slate-500 font-medium">Kepala Lingkungan & Jajaran RT</p>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="bukaModalEditStaf('kaling_{{ $lingk['id'] }}', '{{ addslashes($lingk['kaling']['name']) }}', 'Kepala Lingkungan', '{{ $lingk['kaling']['photo'] }}', '{{ addslashes($lingk['kaling']['nip'] ?? '') }}')" class="p-2 rounded-xl bg-white hover:bg-slate-100 text-sky-700 text-xs border border-slate-200 transition shadow-2xs" title="Edit Kepala Lingkungan">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button type="button" onclick="bukaModalTambahStafKhusus('{{ $lingk['id'] }}')" class="px-2.5 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-[11px] font-bold transition flex items-center gap-1 shadow-xs">
                                        <i class="fa-solid fa-plus"></i> Tambah RT
                                    </button>
                                </div>
                            </div>

                            <!-- Kaling Card -->
                            <div class="p-3.5 rounded-xl bg-white border border-slate-200 flex items-center justify-between gap-3 w-full">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img src="{{ $lingk['kaling']['photo'] }}" alt="{{ $lingk['kaling']['name'] }}" class="w-11 h-13 rounded-lg object-cover object-top border border-slate-200 bg-slate-100 shrink-0" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($lingk['kaling']['name']) }}&background=165B33&color=fff'">
                                    <div class="min-w-0">
                                        <span class="text-[10px] font-bold text-amber-700 block uppercase">Kepala Lingkungan</span>
                                        <h5 class="text-xs font-extrabold text-slate-900 truncate">{{ $lingk['kaling']['name'] }}</h5>
                                        @if(!empty($lingk['kaling']['nip']))
                                            <p class="text-[10px] text-emerald-600 font-semibold truncate">NIP. {{ $lingk['kaling']['nip'] }}</p>
                                        @endif
                                    </div>
                                </div>
                                <button type="button" onclick="bukaModalEditStaf('kaling_{{ $lingk['id'] }}', '{{ addslashes($lingk['kaling']['name']) }}', 'Kepala Lingkungan', '{{ $lingk['kaling']['photo'] }}', '{{ addslashes($lingk['kaling']['nip'] ?? '') }}')" class="p-1.5 rounded-lg bg-slate-50 hover:bg-sky-50 text-sky-600 border border-slate-200 text-xs transition" title="Edit Kaling">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                            </div>

                            <!-- List RT (FULL WIDTH & SEMUA BISA DIEDIT) -->
                            <div class="space-y-2 w-full">
                                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">
                                    Daftar Ketua RT ({{ count($lingk['rts'] ?? []) }} RT):
                                </span>
                                
                                <div class="space-y-1.5 w-full">
                                    @foreach($lingk['rts'] as $rt)
                                        <div class="p-2.5 rounded-xl bg-white border border-slate-200 flex items-center justify-between gap-2 text-xs w-full hover:border-amber-300 transition">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <img src="{{ $rt['photo'] }}" alt="{{ $rt['name'] }}" class="w-8 h-9 rounded-lg object-cover object-top border border-slate-200 bg-slate-50 shrink-0" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($rt['name']) }}&background=165B33&color=fff'">
                                                <div class="min-w-0">
                                                    <span class="font-extrabold text-amber-700 text-[11px] block">{{ $rt['no'] }}</span>
                                                    <span class="font-bold text-slate-800 text-[11px] truncate block">{{ $rt['name'] }}</span>
                                                    @if(!empty($rt['nip']))
                                                        <span class="text-[9.5px] text-emerald-600 font-semibold truncate block">NIP. {{ $rt['nip'] }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-1 shrink-0">
                                                <button type="button" onclick="bukaModalEditStaf('{{ $rt['id'] ?? $rt['name'] }}', '{{ addslashes($rt['name']) }}', '{{ addslashes($rt['no']) }}', '{{ $rt['photo'] }}', '{{ addslashes($rt['nip'] ?? '') }}')" class="p-1.5 rounded-lg text-slate-500 hover:text-sky-600 hover:bg-sky-50 transition" title="Edit RT">
                                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                                </button>
                                                <form action="{{ route('admin.profil.staf.delete', $rt['id'] ?? $rt['name']) }}" method="POST" data-confirm="Hapus {{ $rt['no'] }} {{ $rt['name'] }}?" data-confirm-title="Hapus Data RT/RW" data-confirm-type="danger" data-confirm-ok="Ya, Hapus">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus RT">
                                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>

    <!-- ============================================================== -->
    <!-- TAB 3: VISI & MISI KELURAHAN PALANRO                          -->
    <!-- ============================================================== -->
    <div id="tab-visimisi" class="tab-content hidden space-y-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
            <div class="flex items-center gap-2.5 pb-3.5 border-b border-slate-100 mb-5">
                <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-bullseye"></i>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Visi & Misi Kelurahan Palanro</h3>
                    <p class="text-[11px] text-slate-400">Kelola visi utama dan daftar misi terstruktur yang tampil di profil publik</p>
                </div>
            </div>

            <form action="{{ route('admin.profil.visimisi.update') }}" method="POST" class="space-y-6 text-xs">
                @csrf

                <!-- Visi Utama -->
                <div class="p-5 rounded-2xl bg-sky-50/60 border border-sky-100 space-y-3">
                    <div>
                        <label class="block font-bold text-slate-900 mb-1.5">
                            Pernyataan Visi Utama: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <textarea name="visi" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white leading-relaxed">{{ old('visi', $profilData['visi_misi']['visi'] ?? 'MEWUJUDKAN KELURAHAN PALANRO YANG MAJU, SEJAHTERA, MANDIRI, BERDAYA SAING MENUJU KUALITAS PELAYANAN PRIMA, YANG BERLANDASKAN NILAI-NILAI KEAGAMAAN') }}</textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1.5">
                            Sub-Visi / Uraian Penjelasan Singkat:
                        </label>
                        <input type="text" name="sub_visi" value="{{ old('sub_visi', $profilData['visi_misi']['sub_visi'] ?? 'Indikator Visi: Maju, Sejahtera, Mandiri, Berdaya Saing, Berkualitas, dan Berlandaskan Nilai-Nilai Keagamaan.') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                    </div>
                </div>

                <!-- Daftar Misi -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Daftar Misi Kelurahan:</h4>
                            <p class="text-[11px] text-slate-400">Tambahkan atau sesuaikan setiap item misi secara terpisah</p>
                        </div>
                        <button type="button" onclick="tambahBarisMisi()" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs transition flex items-center gap-1.5 shadow-xs">
                            <i class="fa-solid fa-plus"></i> Tambah Misi Baru
                        </button>
                    </div>

                    <div id="misi-list-container" class="space-y-3">
                        @php
                            $misiItems = $profilData['visi_misi']['misi'] ?? [
                                ['judul' => 'Pemerintahan Kelurahan yang Baik', 'deskripsi' => 'Mewujudkan pemerintahan kelurahan yang baik.'],
                                ['judul' => 'Pemberdayaan Sumber Daya Lokal', 'deskripsi' => 'Memberdayakan potensi kelurahan berbasis sumber daya lokal.'],
                                ['judul' => 'Sarana dan Prasarana Wilayah', 'deskripsi' => 'Mewujudkan sarana dan prasarana wilayah kelurahan.'],
                                ['judul' => 'Kualitas SDM & Motivasi Kerja', 'deskripsi' => 'Meningkatkan kualitas SDM dan motivasi kerja aparat kelurahan.'],
                                ['judul' => 'Kualitas Pelayanan Masyarakat', 'deskripsi' => 'Meningkatkan manajemen peningkatan kualitas pelayanan masyarakat.'],
                                ['judul' => 'Nilai-Nilai Keagamaan', 'deskripsi' => 'Meningkatkan kualitas nilai-nilai keagamaan.']
                            ];
                        @endphp

                        @foreach($misiItems as $idx => $misi)
                            <div class="misi-item p-4 rounded-2xl bg-white border border-slate-200 shadow-2xs space-y-3 relative group">
                                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                                    <span class="misi-badge text-[10px] font-extrabold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                                        Misi #{{ $idx + 1 }}
                                    </span>
                                    <button type="button" onclick="hapusBarisMisi(this)" class="text-slate-400 hover:text-rose-600 p-1 text-xs transition" title="Hapus Misi Ini">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                                    <div class="md:col-span-4">
                                        <label class="block font-bold text-slate-700 mb-1">Judul Misi:</label>
                                        <input type="text" name="misi_judul[]" required value="{{ $misi['judul'] }}" placeholder="Contoh: Digitalisasi Layanan" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-emerald-500">
                                    </div>
                                    <div class="md:col-span-8">
                                        <label class="block font-bold text-slate-700 mb-1">Uraian / Deskripsi Misi:</label>
                                        <textarea name="misi_deskripsi[]" rows="2" required placeholder="Jelaskan implementasi dan tujuan misi..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:border-emerald-500 leading-relaxed">{{ $misi['deskripsi'] }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition shadow-xs flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Visi & Daftar Misi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TAB 4: PERTANYAAN YANG SERING DIAJUKAN (FAQ) TERKELOLA        -->
    <!-- ============================================================== -->
    <div id="tab-faq" class="tab-content hidden space-y-6">
        
        <!-- FORM TAMBAH FAQ BARU -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
            <div class="flex items-center gap-2.5 pb-3.5 border-b border-slate-100">
                <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-plus"></i>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Tambah Pertanyaan & Jawaban Baru (FAQ)</h3>
                    <p class="text-[11px] text-slate-400">Pertanyaan ini akan langsung muncul di halaman profil publik Kelurahan Palanro</p>
                </div>
            </div>

            <form action="{{ route('admin.profil.faq.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div class="md:col-span-8">
                        <label class="block font-bold text-slate-800 mb-1.5">
                            Pertanyaan Warga / FAQ: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <input type="text" name="tanya" required placeholder="Contoh: Bagaimana prosedur permohonan surat jika diwakilkan?" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-amber-500">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block font-bold text-slate-800 mb-1.5">
                            Pilih Ikon:
                        </label>
                        <select name="icon" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-800 focus:outline-none focus:border-amber-500 bg-white">
                            <option value="fa-regular fa-circle-question">Ikon Tanya Default</option>
                            <option value="fa-solid fa-file-invoice">Ikon Dokumen Surat</option>
                            <option value="fa-solid fa-hand-holding-dollar">Ikon Bebas Biaya</option>
                            <option value="fa-solid fa-stopwatch">Ikon Waktu / SLA</option>
                            <option value="fa-solid fa-clock">Ikon Jam Operasional</option>
                            <option value="fa-solid fa-bullhorn">Ikon Pengaduan Warga</option>
                            <option value="fa-solid fa-print">Ikon Cetak Mandiri</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-800 mb-1.5">
                        Jawaban Resmi Kelurahan: <span class="text-rose-600 font-bold">*</span>
                    </label>
                    <textarea name="jawab" rows="3" required placeholder="Tuliskan penjelasan resmi yang ramah, informatif, dan jelas..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-900 focus:outline-none focus:border-amber-500 leading-relaxed"></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold transition shadow-xs flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Tambahkan FAQ
                    </button>
                </div>
            </form>
        </div>

        <!-- DAFTAR FAQ AKTIF -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
            <div class="flex items-center gap-2.5 pb-3.5 border-b border-slate-100">
                <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-sm font-bold">
                    <i class="fa-regular fa-circle-question"></i>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Daftar Tanya Jawab Aktif Terdaftar</h3>
                    <p class="text-[11px] text-slate-400">Total {{ count($profilData['faq'] ?? []) }} pertanyaan tanya jawab terdaftar di sistem</p>
                </div>
            </div>

            <div class="space-y-3 text-xs">
                @forelse($profilData['faq'] ?? [] as $faq)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-start justify-between gap-4 hover:border-amber-300 transition">
                        <div class="flex items-start gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-amber-600 flex items-center justify-center text-sm shrink-0 mt-0.5">
                                <i class="{{ $faq['icon'] ?? 'fa-regular fa-circle-question' }}"></i>
                            </span>
                            <div class="space-y-1 min-w-0">
                                <h5 class="font-extrabold text-slate-900 text-xs sm:text-sm">{{ $faq['tanya'] }}</h5>
                                <p class="text-slate-600 leading-relaxed text-xs">{{ $faq['jawab'] }}</p>
                            </div>
                        </div>

                        <form action="{{ route('admin.profil.faq.delete', $faq['id']) }}" method="POST" data-confirm="Hapus pertanyaan ini dari FAQ?" data-confirm-title="Hapus FAQ" data-confirm-type="danger" data-confirm-ok="Ya, Hapus">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-xl bg-white hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 transition text-xs shrink-0" title="Hapus FAQ">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic text-center py-6">Belum ada item Tanya Jawab (FAQ) terdaftar.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TAB 5: KONTAK PELAYANAN, JAM OPERASIONAL & LOKASI KANTOR       -->
    <!-- ============================================================== -->
    <div id="tab-kontak" class="tab-content hidden space-y-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
            <div class="flex items-center gap-2.5 pb-3.5 border-b border-slate-100 mb-5">
                <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-address-book"></i>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Kontak Pelayanan, Jam Operasional & Lokasi Kantor</h3>
                    <p class="text-[11px] text-slate-400">Kelola nomor WhatsApp, telepon, email, jam kerja pelayanan, alamat, dan peta yang terhubung langsung ke footer website</p>
                </div>
            </div>

            <!-- Banner Keterangan Sinkronisasi Footer -->
            <div class="mb-5 p-4 rounded-2xl bg-sky-50 border border-sky-200 text-sky-900 text-xs flex items-center gap-3">
                <i class="fa-solid fa-circle-info text-sky-600 text-base shrink-0"></i>
                <div class="leading-relaxed">
                    <strong>Sinkronisasi Otomatis ke Footer:</strong> Seluruh informasi alamat, jam operasional, telepon kantor, email resmi, dan link WhatsApp yang Anda simpan di bawah ini akan langsung tampil secara otomatis pada Footer di seluruh halaman publik.
                </div>
            </div>

            <form action="{{ route('admin.profil.geografis.update') }}" method="POST" class="space-y-5 text-xs">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Nama Kantor / Instansi Pemerintah: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <input type="text" name="nama_kantor" required value="{{ old('nama_kantor', $profilData['geografis']['nama_kantor'] ?? $profil->nama_kelurahan ?? 'Kantor Kelurahan Palanro') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Jam Pelayanan Tatap Muka: <span class="text-rose-600 font-bold">*</span>
                        </label>
                        <input type="text" name="jam_layanan" required value="{{ old('jam_layanan', $profilData['geografis']['jam_layanan'] ?? 'Senin s.d. Jumat: 07.30 - 16.00 WITA') }}" placeholder="Contoh: Senin s.d. Jumat: 07.30 - 16.00 WITA" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-800 mb-1">
                        Alamat Lengkap Kantor Kelurahan: <span class="text-rose-600 font-bold">*</span>
                    </label>
                    <textarea name="alamat" required rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500">{{ old('alamat', $profilData['geografis']['alamat'] ?? $profil->alamat ?? 'Jl. Veteran No. 01, Palanro, Kec. Mallusetasi, Kab. Barru, Sulawesi Selatan 90753') }}</textarea>
                </div>

                <!-- Kontak: Telepon, WhatsApp, Email -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Nomor Telepon Kantor:
                        </label>
                        <input type="text" name="telepon" value="{{ old('telepon', $profilData['geografis']['telepon'] ?? '(0427) 123456') }}" placeholder="(0427) 123456" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500">
                        <span class="text-[10px] text-slate-400 block mt-0.5">Telepon kabel / PSTN kantor</span>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Nomor WhatsApp Helpdesk:
                        </label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $profilData['geografis']['whatsapp'] ?? '081234567890') }}" placeholder="081234567890" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-emerald-500">
                        <span class="text-[10px] text-slate-400 block mt-0.5">Masyarakat langsung klik chat WA di footer</span>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Email Resmi Kelurahan:
                        </label>
                        <input type="email" name="email" value="{{ old('email', $profilData['geografis']['email'] ?? 'kelurahanpalanro@barrukab.go.id') }}" placeholder="kelurahanpalanro@barrukab.go.id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500">
                        <span class="text-[10px] text-slate-400 block mt-0.5">Email resmi penerimaan aduan / surat</span>
                    </div>
                </div>

                <!-- Google Maps Link & Iframe Embed -->
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                    <span class="text-xs font-extrabold text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-map-pin text-rose-600"></i> Pengaturan Peta Lokasi (Google Maps)
                    </span>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Link Langsung Google Maps (Tombol Navigasi / Buka Maps):
                        </label>
                        <input type="url" name="maps_link" value="{{ old('maps_link', $profilData['geografis']['maps_link'] ?? 'https://maps.google.com/?q=Kantor+Kelurahan+Palanro+Mallusetasi+Barru') }}" placeholder="https://maps.google.com/?q=..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                        <span class="text-[10px] text-slate-400 block mt-1">Link ini dibuka saat masyarakat mengklik tombol "Buka di Google Maps" di footer atau halaman profil.</span>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1">
                            Kode Iframe Embed Google Maps:
                        </label>
                        <textarea name="maps_iframe" rows="3" placeholder='Tempelkan kode &lt;iframe src="https://www.google.com/maps/embed?..."&gt;&lt;/iframe&gt;' class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-[11px] text-slate-800 focus:outline-none focus:border-sky-500 bg-white">{{ old('maps_iframe', $profilData['geografis']['maps_iframe'] ?? '') }}</textarea>
                        <span class="text-[10px] text-slate-400 block mt-1">Dapat diisi link URL embed langsung atau keseluruhan tag &lt;iframe src="..."&gt;&lt;/iframe&gt;. Sistem akan memprosesnya otomatis.</span>
                    </div>

                    <!-- Live Iframe Preview -->
                    @if(!empty($profilData['geografis']['maps_iframe']))
                        <div class="mt-3">
                            <span class="text-[11px] font-bold text-slate-600 block mb-2">Pratinjau Live Peta Saat Ini:</span>
                            <div class="w-full h-64 rounded-xl overflow-hidden border border-slate-300 bg-slate-200">
                                <iframe src="{{ $profilData['geografis']['maps_iframe'] }}" class="w-full h-full border-0" allowfullscreen="" loading="lazy"></iframe>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold transition shadow-xs flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Kontak & Jam Operasi
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<!-- ============================================================== -->
<!-- MODAL: TAMBAH STAF BARU KE DALAM STRUKTUR ORGANISASI           -->
<!-- ============================================================== -->
<div id="modal-tambah-staf" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4 animate-in fade-in duration-200">
        
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-user-plus"></i>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Tambah Staf / Perangkat Baru</h3>
                    <p class="text-[11px] text-slate-400">Tambahkan aparatur pelaksana ke dalam struktur organisasi</p>
                </div>
            </div>
            <button type="button" onclick="tutupModalTambahStaf()" class="text-slate-400 hover:text-slate-700 p-1">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form action="{{ route('admin.profil.staf.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf

            <!-- Penempatan Unit Kerja -->
            <div>
                <label class="block font-bold text-slate-800 mb-1.5">
                    Penempatan Unit Kerja / Seksi: <span class="text-rose-600 font-bold">*</span>
                </label>
                <select name="unit" id="modal-staf-unit" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                    <option value="seklur">Sekretariat Kelurahan Palanro</option>
                    <option value="seksi_tapem">Seksi Tata Pemerintahan (Tapem)</option>
                    <option value="seksi_ppm">Seksi Pemberdayaan Masyarakat (PPM)</option>
                    <option value="seksi_trantib">Seksi Ketentraman & Ketertiban (Trantib)</option>
                    <option value="lingk_utara">Lingkungan Palanro Utara (RT)</option>
                    <option value="lingk_selatan">Lingkungan Palanro Selatan (RT)</option>
                    <option value="lingk_kampungbaru">Lingkungan Kampung Baru (RT)</option>
                    <option value="lingk_pekkae">Lingkungan Pekkae (RT)</option>
                </select>
            </div>

            <!-- Nama Lengkap Staf -->
            <div>
                <label class="block font-bold text-slate-800 mb-1.5">
                    Nama Lengkap & Gelar Staf: <span class="text-rose-600 font-bold">*</span>
                </label>
                <input type="text" name="nama" required placeholder="Contoh: NURHIDAYAH, S.Tr.Pel" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500">
            </div>

            <!-- NIP Staf (Opsional) -->
            <div>
                <label class="block font-bold text-slate-800 mb-1.5">
                    NIP (Nomor Induk Pegawai / Identitas):
                </label>
                <input type="text" name="nip" placeholder="Contoh: 19800416 200901 2 004 (Opsional)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500">
            </div>

            <!-- Peran / Jabatan Staf -->
            <div>
                <label class="block font-bold text-slate-800 mb-1.5">
                    Jabatan / Peran Staf / No RT:
                </label>
                <input type="text" name="role" placeholder="Contoh: Staff Pelayanan & Kearsipan (atau RT 05 untuk lingkungan)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500">
            </div>

            <!-- Upload Foto Staf -->
            <div>
                <label class="block font-bold text-slate-800 mb-1.5">
                    Foto Profil Staf (Opsional):
                </label>
                <input type="file" name="photo" id="edit-staf-photo-input" accept="image/*" onchange="onPilihFotoBaruStaf(this)" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                <span class="text-[10px] text-slate-400 block mt-1">Format: JPG, JPEG, atau PNG (Maks 3MB). Jika kosong, avatar resmi akan dibuatkan otomatis.</span>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="tutupModalTambahStaf()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs transition shadow-xs flex items-center gap-1.5">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Staf Baru
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL UNIVERSAL: EDIT STAF, RT, DAN KEPALA LINGKUNGAN          -->
<!-- ============================================================== -->
<div id="modal-edit-staf" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4 animate-in fade-in duration-200">
        
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-user-pen"></i>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Perbarui Profil Staf / RT / Perangkat</h3>
                    <p class="text-[11px] text-slate-400" id="modal-edit-staf-subtitle">Edit nama lengkap, jabatan, dan foto</p>
                </div>
            </div>
            <button type="button" onclick="tutupModalEditStaf()" class="text-slate-400 hover:text-slate-700 p-1">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form action="{{ route('admin.profil.staf.update') }}" method="POST" enctype="multipart/form-data" id="form-edit-staf" data-no-loader="true" onsubmit="return simpanEditStafAjax(event)" class="space-y-4 text-xs">
            @csrf
            <input type="hidden" name="staf_id" id="edit-staf-id" value="">
            <input type="hidden" name="cropped_photo_data" id="edit-staf-cropped-data" value="">

            <!-- Preview Foto Saat Ini & Opsi Hapus Foto / Atur Potongan -->
            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <img id="edit-staf-preview-img" src="" alt="Foto" class="w-12 h-14 rounded-xl object-cover object-top border border-slate-300 bg-white shrink-0">
                        <div id="edit-staf-preview-empty" class="hidden w-12 h-14 rounded-xl border border-slate-300 bg-slate-100 text-slate-400 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold text-slate-400 block uppercase">Foto Saat Ini</span>
                            <span id="edit-staf-preview-label" class="text-xs font-bold text-slate-700">Pilih berkas di bawah untuk mengganti</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" id="btn-toggle-crop-staf" onclick="toggleCropperStaf()" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 font-bold text-[11px] transition">
                            <i class="fa-solid fa-crop-simple"></i> Atur Potongan
                        </button>
                        <label class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px] cursor-pointer transition">
                            <input type="checkbox" name="remove_photo" id="edit-staf-remove-photo" value="1" onchange="toggleHapusFotoStaf(this.checked)" class="rounded border-rose-300 text-rose-600 focus:ring-rose-500">
                            <i class="fa-solid fa-trash-can"></i> Hapus
                        </label>
                    </div>
                </div>

                <!-- Interactive Cropper.js Box -->
                <div id="edit-staf-cropper-box" class="hidden pt-3 border-t border-slate-200 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[11px] font-bold text-slate-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-crop-simple text-sky-600"></i> Crop Foto (seret &amp; ubah ukuran kotak)
                        </span>
                        <div class="flex items-center gap-1">
                            <button type="button" onclick="aturRasioCropStaf(6/7, this)" class="staf-crop-ratio-btn px-2 py-0.5 rounded-lg text-[10px] font-bold bg-sky-600 text-white border border-sky-600 transition">6:7</button>
                            <button type="button" onclick="aturRasioCropStaf(1, this)" class="staf-crop-ratio-btn px-2 py-0.5 rounded-lg text-[10px] font-bold bg-white text-slate-600 border border-slate-200 hover:border-sky-300 transition">1:1</button>
                            <button type="button" onclick="aturRasioCropStaf(NaN, this)" class="staf-crop-ratio-btn px-2 py-0.5 rounded-lg text-[10px] font-bold bg-white text-slate-600 border border-slate-200 hover:border-sky-300 transition">Bebas</button>
                        </div>
                    </div>

                    <div class="w-full h-64 sm:h-72 rounded-2xl border-2 border-sky-500 bg-slate-900 overflow-hidden relative">
                        <img id="edit-staf-crop-source" src="" alt="Crop Source" crossorigin="anonymous" class="block max-w-full">
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5">
                            <button type="button" onclick="aksiCropStaf('zoomOut')" title="Perkecil" class="w-8 h-8 rounded-xl bg-white border border-slate-200 hover:border-sky-300 text-slate-700 hover:text-sky-600 flex items-center justify-center transition">
                                <i class="fa-solid fa-magnifying-glass-minus text-xs"></i>
                            </button>
                            <button type="button" onclick="aksiCropStaf('zoomIn')" title="Perbesar" class="w-8 h-8 rounded-xl bg-white border border-slate-200 hover:border-sky-300 text-slate-700 hover:text-sky-600 flex items-center justify-center transition">
                                <i class="fa-solid fa-magnifying-glass-plus text-xs"></i>
                            </button>
                            <button type="button" onclick="aksiCropStaf('rotateLeft')" title="Putar Kiri 90°" class="w-8 h-8 rounded-xl bg-white border border-slate-200 hover:border-sky-300 text-slate-700 hover:text-sky-600 flex items-center justify-center transition">
                                <i class="fa-solid fa-rotate-left text-xs"></i>
                            </button>
                            <button type="button" onclick="aksiCropStaf('rotateRight')" title="Putar Kanan 90°" class="w-8 h-8 rounded-xl bg-white border border-slate-200 hover:border-sky-300 text-slate-700 hover:text-sky-600 flex items-center justify-center transition">
                                <i class="fa-solid fa-rotate-right text-xs"></i>
                            </button>
                            <button type="button" onclick="resetCropperStaf()" title="Reset Crop" class="px-2.5 h-8 rounded-xl bg-white border border-slate-200 hover:border-sky-300 text-slate-600 hover:text-sky-700 font-bold text-[11px] transition">
                                Reset
                            </button>
                        </div>
                        <button type="button" onclick="terapkanPreviewCropStaf()" class="inline-flex items-center gap-1.5 px-3 h-8 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] shadow-xs transition">
                            <i class="fa-solid fa-check"></i> Terapkan Crop
                        </button>
                    </div>
                </div>
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label class="block font-bold text-slate-800 mb-1.5">
                    Nama Lengkap & Gelar: <span class="text-rose-600 font-bold">*</span>
                </label>
                <input type="text" name="nama" id="edit-staf-nama" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500">
            </div>

            <!-- NIP (Nomor Induk Pegawai) -->
            <div>
                <label class="block font-bold text-slate-800 mb-1.5">
                    NIP (Nomor Induk Pegawai / Keterangan):
                </label>
                <input type="text" name="nip" id="edit-staf-nip" placeholder="Contoh: 19800416 200901 2 004 (Opsional)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500">
            </div>

            <!-- Jabatan / Peran / No RT -->
            <div>
                <label class="block font-bold text-slate-800 mb-1.5">
                    Jabatan / Peran / Keterangan (atau No. RT):
                </label>
                <input type="text" name="role" id="edit-staf-role" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500">
            </div>

            <!-- Upload Foto Baru -->
            <div>
                <label class="block font-bold text-slate-800 mb-1.5">
                    Ganti Foto (Opsional):
                </label>
                <input type="file" name="photo" id="edit-staf-photo-input" accept="image/*" onchange="onPilihFotoBaruStaf(this)" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                <span class="text-[10px] text-slate-400 block mt-1">Kosongkan jika tidak ingin mengubah foto profil.</span>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="tutupModalEditStaf()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                    Batal
                </button>
                <button type="submit" id="btn-submit-edit-staf" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs transition shadow-xs flex items-center gap-1.5">
                    <i class="fa-solid fa-check"></i> <span>Terapkan (Belum Disimpan)</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- FLOATING BAR SIMPAN SEMUA PERUBAHAN STRUKTUR -->
<div id="bar-simpan-semua-struktur" class="hidden fixed bottom-5 left-1/2 -translate-x-1/2 z-[70] w-[94vw] max-w-2xl bg-slate-900 text-white rounded-2xl shadow-2xl border border-slate-700 px-4 py-3 flex flex-col sm:flex-row items-center justify-between gap-3">
    <div class="flex items-center gap-2.5 text-xs">
        <span class="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-300 border border-amber-400/30 flex items-center justify-center shrink-0">
            <i class="fa-solid fa-layer-group"></i>
        </span>
        <div>
            <span class="font-extrabold block leading-tight"><span id="jumlah-draft-struktur">0</span> perubahan struktur belum disimpan</span>
            <span class="text-[11px] text-slate-300">Lanjutkan edit RT/staf lain, lalu klik Simpan Semua.</span>
        </div>
    </div>
    <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto justify-end">
        <button type="button" onclick="batalSemuaDraftStruktur()" class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs border border-slate-600 transition">
            Batal
        </button>
        <button type="button" id="btn-simpan-semua-struktur" onclick="simpanSemuaPerubahanStruktur()" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs shadow-sm transition flex items-center gap-1.5">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Simpan Semua Perubahan</span>
        </button>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<style>
#lemonade-signature-pad-tapem canvas,
#lemonade-signature-pad-lurah canvas {
    border: 1.5px solid #94a3b8;
    border-radius: 12px;
    background: #ffffff;
    cursor: crosshair;
    box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05);
    touch-action: none;
    max-width: 100%;
}
#lemonade-signature-pad-tapem > div > div,
#lemonade-signature-pad-lurah > div > div {
    font-size: 11px;
    color: #475569;
    text-align: center;
    margin-top: 6px;
    font-weight: 600;
}
</style>

<script src="{{ asset('vendor/lemonade/lemonade.min.js') }}"></script>
<script src="{{ asset('vendor/lemonade/signature.min.js') }}"></script>

<script>
    // Tab Switching Function
    function pindahTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-sky-600', 'text-white', 'shadow-xs');
            btn.classList.add('text-slate-600', 'hover:bg-slate-100');
        });

        const activeContent = document.getElementById(tabId);
        if (activeContent) activeContent.classList.remove('hidden');

        const activeBtn = document.getElementById('btn-' + tabId);
        if (activeBtn) {
            activeBtn.classList.add('bg-sky-600', 'text-white', 'shadow-xs');
            activeBtn.classList.remove('text-slate-600', 'hover:bg-slate-100');
        }

        if (tabId === 'tab-struktur') {
            setTimeout(inisialisasiSignatureLurah, 200);
            setTimeout(inisialisasiSignatureTapem, 200);
        }

        try {
            const url = new URL(window.location.href);
            url.searchParams.set('tab', tabId);
            url.searchParams.delete('subtab');
            window.history.replaceState(null, '', url.toString());
        } catch (err) {}
    }

    // Sub-tab Sambutan & Kartu Pelayanan Switching Function
    function pindahSubTabSambutan(subtabId) {
        if (subtabId === 'subtab-sambutan-wilayah') {
            pindahTab('tab-wilayah');
        } else {
            pindahTab('tab-sambutan');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        let tab = urlParams.get('tab');
        const subtab = urlParams.get('subtab');
        if (subtab) {
            if (subtab === 'subtab-sambutan-wilayah') tab = 'tab-wilayah';
            else if (subtab === 'subtab-sambutan-amanat') tab = 'tab-sambutan';
        }
        if (tab) {
            pindahTab(tab);
        }

        // Auto init signature if tab-struktur is visible
        const tabStruktur = document.getElementById('tab-struktur');
        if (tabStruktur && !tabStruktur.classList.contains('hidden')) {
            setTimeout(inisialisasiSignatureLurah, 200);
            setTimeout(inisialisasiSignatureTapem, 200);
        }
    });

    // ==============================================================
    // KANVAS TANDA TANGAN DIGITAL LEMONADEJS - KEPALA KELURAHAN (LURAH)
    // ==============================================================
    let signaturePadLurah = null;

    function inisialisasiSignatureLurah() {
        const container = document.getElementById('lemonade-signature-pad-lurah');
        if (!container) return;

        if (signaturePadLurah && container.querySelector('canvas')) return;

        if (typeof Signature === 'undefined') {
            console.warn('Signature library LemonadeJS belum siap.');
            return;
        }

        container.innerHTML = '';
        const widthCalc = Math.min(480, Math.max(300, (container.parentElement ? container.parentElement.clientWidth - 40 : 450)));

        signaturePadLurah = Signature(container, {
            width: widthCalc,
            height: 180,
            line: 2.5,
            instructions: 'Bubuhi tanda tangan Kepala Kelurahan (Lurah) pada kotak di atas'
        });
    }

    function clearSignatureLurah() {
        if (signaturePadLurah && typeof signaturePadLurah.setValue === 'function') {
            signaturePadLurah.setValue([]);
        }
    }

    async function simpanSignatureLurah() {
        if (!signaturePadLurah || typeof signaturePadLurah.getImage !== 'function') {
            showReusableAlert('Kanvas tanda tangan belum siap.', 'warning');
            return;
        }

        const val = signaturePadLurah.getValue();
        if (!val || val.length === 0) {
            showReusableAlert('Silakan bubuhkan goresan tanda tangan terlebih dahulu pada kanvas sebelum menyimpan.', 'warning');
            return;
        }

        const dataUrl = signaturePadLurah.getImage();
        const btn = document.getElementById('btn-simpan-signature-lurah');
        const feedback = document.getElementById('signature-feedback-lurah');

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
        if (feedback) feedback.className = 'hidden';

        try {
            const response = await fetch("{{ route('admin.profil.signature.update') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    target: 'lurah',
                    signature_data: dataUrl
                })
            });

            const result = await response.json();

            if (response.ok && result.success) {
                if (feedback) {
                    feedback.className = 'p-3 rounded-xl text-xs font-bold bg-sky-50 text-sky-800 border border-sky-200 flex items-center gap-2';
                    feedback.innerHTML = '<i class="fa-solid fa-circle-check text-sky-600"></i> ' + (result.message || 'Tanda tangan Lurah berhasil disimpan.');
                }

                // Update preview image
                const previewImg = document.getElementById('img-preview-signature-lurah');
                const emptyState = document.getElementById('empty-signature-lurah');
                const statusBadge = document.getElementById('status-badge-signature-lurah');

                if (previewImg) {
                    previewImg.src = result.url + '?t=' + new Date().getTime();
                    previewImg.classList.remove('hidden');
                }
                if (emptyState) emptyState.classList.add('hidden');
                if (statusBadge) {
                    statusBadge.innerHTML = '<span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-[11px] font-bold border border-emerald-300 flex items-center gap-1.5 shadow-2xs"><i class="fa-solid fa-circle-check text-emerald-600"></i> Tanda Tangan Aktif</span>';
                }
            } else {
                throw new Error(result.message || 'Gagal menyimpan tanda tangan.');
            }
        } catch (err) {
            if (feedback) {
                feedback.className = 'p-3 rounded-xl text-xs font-bold bg-rose-50 text-rose-800 border border-rose-200 flex items-center gap-2';
                feedback.innerHTML = '<i class="fa-solid fa-circle-exclamation text-rose-600"></i> ' + err.message;
            }
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Tanda Tangan Lurah';
        }
    }

    // ==============================================================
    // KANVAS TANDA TANGAN DIGITAL LEMONADEJS - KASI TATA PEMERINTAHAN
    // ==============================================================
    let signaturePadTapem = null;

    function inisialisasiSignatureTapem() {
        const container = document.getElementById('lemonade-signature-pad-tapem');
        if (!container) return;

        if (signaturePadTapem && container.querySelector('canvas')) return;

        if (typeof Signature === 'undefined') {
            console.warn('Signature library LemonadeJS belum siap.');
            return;
        }

        container.innerHTML = '';
        const widthCalc = Math.min(480, Math.max(300, (container.parentElement ? container.parentElement.clientWidth - 40 : 450)));

        signaturePadTapem = Signature(container, {
            width: widthCalc,
            height: 180,
            line: 2.5,
            instructions: 'Bubuhi tanda tangan Kasi Tata Pemerintahan pada kotak di atas'
        });
    }

    function clearSignatureTapem() {
        if (signaturePadTapem && typeof signaturePadTapem.setValue === 'function') {
            signaturePadTapem.setValue([]);
        }
    }

    async function simpanSignatureTapem() {
        if (!signaturePadTapem || typeof signaturePadTapem.getImage !== 'function') {
            showReusableAlert('Kanvas tanda tangan belum siap.', 'warning');
            return;
        }

        const val = signaturePadTapem.getValue();
        if (!val || val.length === 0) {
            showReusableAlert('Silakan bubuhkan goresan tanda tangan terlebih dahulu pada kanvas sebelum menyimpan.', 'warning');
            return;
        }

        const dataUrl = signaturePadTapem.getImage();
        const btn = document.getElementById('btn-simpan-signature-tapem');
        const feedback = document.getElementById('signature-feedback-tapem');

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
        if (feedback) feedback.className = 'hidden';

        try {
            const response = await fetch("{{ route('admin.profil.signature.update') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    target: 'seksi_tapem',
                    signature_data: dataUrl
                })
            });

            const result = await response.json();

            if (response.ok && result.success) {
                if (feedback) {
                    feedback.className = 'p-3 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center gap-2';
                    feedback.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-600"></i> ' + (result.message || 'Tanda tangan berhasil disimpan.');
                }

                // Update preview image
                const previewImg = document.getElementById('img-preview-signature-tapem');
                const emptyState = document.getElementById('empty-signature-tapem');
                const statusBadge = document.getElementById('status-badge-signature-tapem');

                if (previewImg) {
                    previewImg.src = result.url + '?t=' + new Date().getTime();
                    previewImg.classList.remove('hidden');
                }
                if (emptyState) emptyState.classList.add('hidden');
                if (statusBadge) {
                    statusBadge.innerHTML = '<span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-[11px] font-bold border border-emerald-300 flex items-center gap-1.5 shadow-2xs"><i class="fa-solid fa-circle-check text-emerald-600"></i> Tanda Tangan Aktif</span>';
                }
            } else {
                throw new Error(result.message || 'Gagal menyimpan tanda tangan.');
            }
        } catch (err) {
            if (feedback) {
                feedback.className = 'p-3 rounded-xl text-xs font-bold bg-rose-50 text-rose-800 border border-rose-200 flex items-center gap-2';
                feedback.innerHTML = '<i class="fa-solid fa-circle-exclamation text-rose-600"></i> ' + err.message;
            }
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Tanda Tangan Kasi';
        }
    }

    // Modal Tambah Staf
    function bukaModalTambahStaf() {
        document.getElementById('modal-tambah-staf').classList.remove('hidden');
    }

    function bukaModalTambahStafKhusus(unitVal) {
        const select = document.getElementById('modal-staf-unit');
        if (select) select.value = unitVal;
        bukaModalTambahStaf();
    }

    function tutupModalTambahStaf() {
        document.getElementById('modal-tambah-staf').classList.add('hidden');
    }

    let stafCropperInstance = null;
    const stafCropState = {
        active: false,
        dirty: false,
        originalSrc: '',
        aspectRatio: 6 / 7,
    };

    function hancurkanCropperStaf() {
        if (stafCropperInstance) {
            stafCropperInstance.destroy();
            stafCropperInstance = null;
        }
    }

    // Modal Edit Universal untuk Staf, RT, Kaling, Seklur, Operator, Kasi
    function bukaModalEditStaf(id, nama, role, photo, nip = '') {
        const draft = (window.pendingStrukturEdits || {})[id];
        if (draft) {
            nama = draft.nama;
            role = draft.role;
            nip = draft.nip;
            photo = draft.remove_photo ? '' : (draft.previewPhoto || photo);
        }

        document.getElementById('edit-staf-id').value = id;
        document.getElementById('edit-staf-nama').value = nama;
        document.getElementById('edit-staf-role').value = role || '';
        document.getElementById('edit-staf-nip').value = nip || '';
        document.getElementById('modal-edit-staf-subtitle').innerText = 'Mengedit: ' + nama;

        const removeCheckbox = document.getElementById('edit-staf-remove-photo');
        const photoInput = document.getElementById('edit-staf-photo-input');
        const croppedInput = document.getElementById('edit-staf-cropped-data');
        const cropBox = document.getElementById('edit-staf-cropper-box');
        const btnCrop = document.getElementById('btn-toggle-crop-staf');

        hancurkanCropperStaf();
        if (removeCheckbox) removeCheckbox.checked = false;
        if (photoInput) photoInput.value = '';
        if (croppedInput) croppedInput.value = '';
        if (cropBox) cropBox.classList.add('hidden');
        stafCropState.active = false;
        stafCropState.dirty = false;
        stafCropState.originalSrc = photo || '';

        const imgEl = document.getElementById('edit-staf-preview-img');
        const emptyEl = document.getElementById('edit-staf-preview-empty');
        const labelEl = document.getElementById('edit-staf-preview-label');

        if (photo) {
            imgEl.src = photo;
            imgEl.classList.remove('hidden');
            if (emptyEl) emptyEl.classList.add('hidden');
            if (labelEl) labelEl.innerText = 'Pilih berkas di bawah untuk mengganti';
            if (btnCrop) btnCrop.classList.remove('hidden');
        } else {
            imgEl.src = '';
            imgEl.classList.add('hidden');
            if (emptyEl) emptyEl.classList.remove('hidden');
            if (labelEl) labelEl.innerText = 'Tanpa foto profil';
            if (btnCrop) btnCrop.classList.add('hidden');
        }

        document.getElementById('modal-edit-staf').classList.remove('hidden');
    }

    function onPilihFotoBaruStaf(input) {
        if (input.files && input.files.length) {
            document.getElementById('edit-staf-remove-photo').checked = false;
            toggleHapusFotoStaf(false);
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgEl = document.getElementById('edit-staf-preview-img');
                imgEl.src = e.target.result;
                imgEl.classList.remove('hidden');
                stafCropState.originalSrc = e.target.result;
                document.getElementById('edit-staf-preview-empty')?.classList.add('hidden');
                document.getElementById('btn-toggle-crop-staf')?.classList.remove('hidden');
                muatGambarKeCropperStaf(e.target.result, true);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function toggleCropperStaf() {
        const box = document.getElementById('edit-staf-cropper-box');
        const imgEl = document.getElementById('edit-staf-preview-img');
        const src = stafCropState.originalSrc || (imgEl ? imgEl.getAttribute('src') : '');
        if (!box || !src) return;

        if (box.classList.contains('hidden')) {
            muatGambarKeCropperStaf(src, true);
        } else {
            box.classList.add('hidden');
            stafCropState.active = false;
            hancurkanCropperStaf();
        }
    }

    function muatGambarKeCropperStaf(src, openBox = true) {
        const box = document.getElementById('edit-staf-cropper-box');
        const cropImg = document.getElementById('edit-staf-crop-source');
        if (!cropImg || !box) return;

        hancurkanCropperStaf();
        if (openBox) {
            box.classList.remove('hidden');
            stafCropState.active = true;
        }

        cropImg.onload = function() {
            hancurkanCropperStaf();
            if (typeof Cropper === 'undefined') return;
            stafCropperInstance = new Cropper(cropImg, {
                aspectRatio: stafCropState.aspectRatio,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.9,
                restore: false,
                guides: true,
                center: true,
                highlight: false,
                cropBoxMovable: true,
                cropBoxResizable: true,
                toggleDragModeOnDblclick: false,
                crop() {
                    stafCropState.dirty = true;
                },
            });
        };
        cropImg.src = src;
    }

    function aturRasioCropStaf(ratio, btn) {
        stafCropState.aspectRatio = ratio;
        document.querySelectorAll('.staf-crop-ratio-btn').forEach((el) => {
            el.classList.remove('bg-sky-600', 'text-white', 'border-sky-600');
            el.classList.add('bg-white', 'text-slate-600', 'border-slate-200');
        });
        if (btn) {
            btn.classList.remove('bg-white', 'text-slate-600', 'border-slate-200');
            btn.classList.add('bg-sky-600', 'text-white', 'border-sky-600');
        }
        if (stafCropperInstance) {
            stafCropperInstance.setAspectRatio(ratio);
            stafCropState.dirty = true;
        }
    }

    function aksiCropStaf(aksi) {
        if (!stafCropperInstance) return;
        stafCropState.dirty = true;
        if (aksi === 'zoomIn') stafCropperInstance.zoom(0.1);
        else if (aksi === 'zoomOut') stafCropperInstance.zoom(-0.1);
        else if (aksi === 'rotateLeft') stafCropperInstance.rotate(-90);
        else if (aksi === 'rotateRight') stafCropperInstance.rotate(90);
    }

    function resetCropperStaf() {
        if (stafCropperInstance) {
            stafCropperInstance.reset();
            stafCropState.dirty = true;
        }
    }

    function ambilDataUrlCropStaf() {
        if (!stafCropperInstance) return '';
        try {
            const canvas = stafCropperInstance.getCroppedCanvas({
                maxWidth: 800,
                maxHeight: 900,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });
            return canvas ? canvas.toDataURL('image/jpeg', 0.92) : '';
        } catch (err) {
            return '';
        }
    }

    function terapkanPreviewCropStaf() {
        const dataUrl = ambilDataUrlCropStaf();
        if (!dataUrl) return;
        const imgEl = document.getElementById('edit-staf-preview-img');
        const croppedInput = document.getElementById('edit-staf-cropped-data');
        const labelEl = document.getElementById('edit-staf-preview-label');
        if (imgEl) imgEl.src = dataUrl;
        if (croppedInput) croppedInput.value = dataUrl;
        if (labelEl) labelEl.innerText = 'Hasil crop siap disimpan';
        stafCropState.dirty = true;
    }

    function siapkanHasilCropStaf() {
        const croppedInput = document.getElementById('edit-staf-cropped-data');
        const removeCheckbox = document.getElementById('edit-staf-remove-photo');

        if (!croppedInput) return;
        if (removeCheckbox?.checked) {
            croppedInput.value = '';
            return;
        }

        if (stafCropperInstance && stafCropState.dirty) {
            const dataUrl = ambilDataUrlCropStaf();
            if (dataUrl) {
                croppedInput.value = dataUrl;
            }
        }
    }

    function toggleHapusFotoStaf(isChecked) {
        const imgEl = document.getElementById('edit-staf-preview-img');
        const emptyEl = document.getElementById('edit-staf-preview-empty');
        const labelEl = document.getElementById('edit-staf-preview-label');
        const photoInput = document.getElementById('edit-staf-photo-input');
        const croppedInput = document.getElementById('edit-staf-cropped-data');
        const cropBox = document.getElementById('edit-staf-cropper-box');

        if (isChecked) {
            if (photoInput) photoInput.value = '';
            if (croppedInput) croppedInput.value = '';
            if (cropBox) cropBox.classList.add('hidden');
            hancurkanCropperStaf();
            imgEl.classList.add('hidden');
            if (emptyEl) emptyEl.classList.remove('hidden');
            if (labelEl) labelEl.innerText = 'Akan disimpan tanpa foto profil';
        } else if (imgEl.getAttribute('src')) {
            imgEl.classList.remove('hidden');
            if (emptyEl) emptyEl.classList.add('hidden');
            if (labelEl) labelEl.innerText = 'Pilih berkas di bawah untuk mengganti';
        }
    }

    function tutupModalEditStaf() {
        hancurkanCropperStaf();
        document.getElementById('modal-edit-staf').classList.add('hidden');
    }

    function tampilToastStruktur(pesan, isError = false) {
        const old = document.getElementById('struktur-ajax-toast');
        if (old) old.remove();
        const toast = document.createElement('div');
        toast.id = 'struktur-ajax-toast';
        toast.className = `fixed bottom-5 right-5 z-[90] px-4 py-3 rounded-2xl shadow-xl border text-xs font-bold flex items-center gap-2 transition-all duration-300 ${
            isError
                ? 'bg-rose-600 text-white border-rose-500'
                : 'bg-emerald-600 text-white border-emerald-500'
        }`;
        toast.innerHTML = `<i class="fa-solid ${isError ? 'fa-circle-exclamation' : 'fa-circle-check'}"></i><span>${pesan}</span>`;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 2800);
    }

    window.pendingStrukturEdits = window.pendingStrukturEdits || {};

    function perbaruiBarDraftStruktur() {
        const count = Object.keys(window.pendingStrukturEdits).length;
        const bar = document.getElementById('bar-simpan-semua-struktur');
        const countEl = document.getElementById('jumlah-draft-struktur');
        if (countEl) countEl.textContent = String(count);
        if (bar) {
            if (count > 0) bar.classList.remove('hidden');
            else bar.classList.add('hidden');
        }
    }

    function batalSemuaDraftStruktur() {
        window.pendingStrukturEdits = {};
        window.location.href = "{{ route('admin.profil', ['tab' => 'tab-struktur']) }}";
    }

    function perbaruiKartuStrukturDom(staf, isDraft = false) {
        if (!staf || !staf.id) return;
        const escJs = (v) => String(v ?? '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
        const buttons = document.querySelectorAll(`button[onclick*="bukaModalEditStaf('${staf.id}'"]`);
        buttons.forEach((btn) => {
            const newOnclick = `bukaModalEditStaf('${escJs(staf.id)}', '${escJs(staf.nama)}', '${escJs(staf.role)}', '${escJs(staf.photo)}', '${escJs(staf.nip)}')`;
            btn.setAttribute('onclick', newOnclick);

            const card = btn.closest('.p-3\\.5, .p-2\\.5, .p-4, .p-5');
            if (!card) return;
            const img = card.querySelector('img');
            if (img && staf.photo) {
                img.src = staf.photo;
            }
            const nameEl = card.querySelector('h5, h4, .font-bold.text-slate-800');
            if (nameEl && staf.nama) {
                nameEl.textContent = staf.nama;
            }
            const nipEl = card.querySelector('.text-emerald-600');
            if (staf.nip) {
                if (nipEl) {
                    nipEl.textContent = 'NIP. ' + staf.nip;
                } else if (nameEl && nameEl.parentElement) {
                    const p = document.createElement('p');
                    p.className = 'text-[10px] text-emerald-600 font-semibold truncate';
                    p.textContent = 'NIP. ' + staf.nip;
                    nameEl.parentElement.appendChild(p);
                }
            } else if (nipEl) {
                nipEl.remove();
            }

            let draftBadge = card.querySelector('.staf-draft-badge');
            if (isDraft) {
                card.classList.add('ring-2', 'ring-amber-400', 'bg-amber-50/30');
                if (!draftBadge && nameEl && nameEl.parentElement) {
                    draftBadge = document.createElement('span');
                    draftBadge.className = 'staf-draft-badge inline-block mt-0.5 text-[9px] font-extrabold uppercase tracking-wider text-amber-800 bg-amber-100 border border-amber-300 px-1.5 py-0.5 rounded-md';
                    draftBadge.textContent = 'Belum Disimpan';
                    nameEl.parentElement.appendChild(draftBadge);
                }
            } else {
                card.classList.remove('ring-2', 'ring-amber-400', 'bg-amber-50/30');
                if (draftBadge) draftBadge.remove();
            }
        });
    }

    function simpanEditStafAjax(event) {
        event.preventDefault();
        siapkanHasilCropStaf();

        const stafId = document.getElementById('edit-staf-id')?.value || '';
        const nama = (document.getElementById('edit-staf-nama')?.value || '').trim();
        const role = (document.getElementById('edit-staf-role')?.value || '').trim();
        const nip = (document.getElementById('edit-staf-nip')?.value || '').trim();
        const croppedData = document.getElementById('edit-staf-cropped-data')?.value || '';
        const removePhoto = Boolean(document.getElementById('edit-staf-remove-photo')?.checked);
        const photoInput = document.getElementById('edit-staf-photo-input');
        const photoFile = (photoInput && photoInput.files && photoInput.files[0]) ? photoInput.files[0] : null;
        const previewImgSrc = document.getElementById('edit-staf-preview-img')?.getAttribute('src') || '';

        if (!stafId || !nama) {
            tampilToastStruktur('Nama wajib diisi.', true);
            return false;
        }

        const previewPhoto = removePhoto ? '' : (croppedData || previewImgSrc);

        window.pendingStrukturEdits[stafId] = {
            staf_id: stafId,
            nama: nama,
            role: role,
            nip: nip,
            cropped_photo_data: croppedData,
            remove_photo: removePhoto ? '1' : '0',
            photoFile: croppedData ? null : photoFile,
            previewPhoto: previewPhoto,
        };

        perbaruiKartuStrukturDom({
            id: stafId,
            nama: nama.toUpperCase(),
            role: role,
            nip: nip,
            photo: previewPhoto,
        }, true);

        perbaruiBarDraftStruktur();
        tutupModalEditStaf();
        tampilToastStruktur(`Perubahan ${nama} masuk antrean. Klik "Simpan Semua Perubahan" setelah selesai edit.`);
        return false;
    }

    async function simpanSemuaPerubahanStruktur() {
        const entries = Object.values(window.pendingStrukturEdits || {});
        if (!entries.length) return;

        const btn = document.getElementById('btn-simpan-semua-struktur');
        const origHtml = btn ? btn.innerHTML : '';
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Menyimpan Semua...</span>';
        }

        try {
            const fd = new FormData();
            fd.append('_token', '{{ csrf_token() }}');
            entries.forEach((item, idx) => {
                fd.append(`items[${idx}][staf_id]`, item.staf_id);
                fd.append(`items[${idx}][nama]`, item.nama);
                fd.append(`items[${idx}][role]`, item.role || '');
                fd.append(`items[${idx}][nip]`, item.nip || '');
                fd.append(`items[${idx}][remove_photo]`, item.remove_photo || '0');
                if (item.cropped_photo_data) {
                    fd.append(`items[${idx}][cropped_photo_data]`, item.cropped_photo_data);
                } else if (item.photoFile) {
                    fd.append(`items[${idx}][photo]`, item.photoFile);
                }
            });

            const response = await fetch("{{ route('admin.profil.staf.batch') }}", {
                method: 'POST',
                body: fd,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Gagal menyimpan semua perubahan.');
            }

            (data.items || []).forEach((staf) => perbaruiKartuStrukturDom(staf, false));
            window.pendingStrukturEdits = {};
            perbaruiBarDraftStruktur();
            tampilToastStruktur(data.message || 'Semua perubahan berhasil disimpan.');
        } catch (err) {
            tampilToastStruktur(err.message || 'Terjadi kendala saat menyimpan semua perubahan.', true);
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = origHtml;
            }
        }
    }

    // Tambah dan Hapus Baris Misi Dinamis
    function tambahBarisMisi() {
        const container = document.getElementById('misi-list-container');
        const count = container.querySelectorAll('.misi-item').length + 1;

        const div = document.createElement('div');
        div.className = 'misi-item p-4 rounded-2xl bg-white border border-slate-200 shadow-2xs space-y-3 relative group animate-in fade-in duration-150';
        div.innerHTML = `
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <span class="misi-badge text-[10px] font-extrabold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                    Misi #${count}
                </span>
                <button type="button" onclick="hapusBarisMisi(this)" class="text-slate-400 hover:text-rose-600 p-1 text-xs transition" title="Hapus Misi Ini">
                    <i class="fa-solid fa-trash-can"></i> Hapus
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-4">
                    <label class="block font-bold text-slate-700 mb-1">Judul Misi:</label>
                    <input type="text" name="misi_judul[]" required placeholder="Judul misi baru..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-emerald-500">
                </div>
                <div class="md:col-span-8">
                    <label class="block font-bold text-slate-700 mb-1">Uraian / Deskripsi Misi:</label>
                    <textarea name="misi_deskripsi[]" rows="2" required placeholder="Jelaskan implementasi dan tujuan misi..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:border-emerald-500 leading-relaxed"></textarea>
                </div>
            </div>
        `;
        container.appendChild(div);
    }

    function hapusBarisMisi(btn) {
        const item = btn.closest('.misi-item');
        const container = document.getElementById('misi-list-container');
        if (container.querySelectorAll('.misi-item').length <= 1) {
            showReusableAlert('Minimal harus ada satu misi kelurahan.', 'warning');
            return;
        }
        item.remove();
        
        // Re-index badges
        container.querySelectorAll('.misi-item').forEach((el, index) => {
            const badge = el.querySelector('.misi-badge');
            if (badge) badge.innerText = `Misi #${index + 1}`;
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            tutupModalTambahStaf();
            tutupModalEditStaf();
        }
    });
</script>
@endsection
