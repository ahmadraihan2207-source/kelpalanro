@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('page_title', 'Pengaturan Website')
@section('header_title', 'Pengaturan SEO, Mode Maintenance & Konfigurasi Website')

@section('content')
<div class="space-y-6">

    <!-- HEADER STATUS BANNER -->
    <div class="bg-slate-900 text-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-800 relative overflow-hidden">
        <div class="h-1.5 w-full bg-gradient-to-r from-sky-400 via-indigo-500 to-amber-400 absolute top-0 left-0 right-0"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-black uppercase tracking-wider bg-sky-500/20 text-sky-300 border border-sky-400/30 mb-2">
                    <i class="fa-solid fa-sliders"></i> Pengaturan Portal
                </span>
                <h1 class="text-xl sm:text-2xl font-black tracking-tight">Pengaturan Website Kelurahan Palanro</h1>
                <p class="text-xs text-slate-300 mt-1 max-w-2xl">
                    Kelola optimasi mesin pencari (SEO), jadwal pemeliharaan website (mulai & selesai), serta konfigurasi umum portal publik.
                </p>
            </div>
            <div class="shrink-0">
                @if($isMaintenanceActive)
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-500/20 text-amber-300 border border-amber-400/40 text-xs font-extrabold">
                        <i class="fa-solid fa-screwdriver-wrench text-amber-400"></i>
                        Mode Maintenance AKTIF
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500/20 text-emerald-300 border border-emerald-400/40 text-xs font-extrabold">
                        <i class="fa-solid fa-circle-check text-emerald-400"></i>
                        Portal Publik ONLINE
                    </span>
                @endif
            </div>
        </div>
    </div>

    <form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- 1. PENGATURAN SEO & METADATA -->
        <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <span class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-base font-bold shrink-0">
                    <i class="fa-solid fa-magnifying-glass-chart"></i>
                </span>
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">1. Pengaturan SEO & Metadata</h2>
                    <p class="text-[11px] text-slate-500">Menentukan judul, deskripsi, kata kunci, dan gambar pratinjau di Google Search & Media Sosial</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="md:col-span-2">
                    <label for="seo_meta_title" class="block font-bold text-slate-800 mb-1.5">Meta Title (Judul Utama Website) <span class="text-rose-600">*</span></label>
                    <input type="text" id="seo_meta_title" name="seo_meta_title" value="{{ old('seo_meta_title', $settings['seo_meta_title'] ?? '') }}" required maxlength="160"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                    <p class="text-[11px] text-slate-400 mt-1">Disarankan 50–60 karakter agar tampil optimal di hasil pencarian.</p>
                </div>

                <div class="md:col-span-2">
                    <label for="seo_meta_description" class="block font-bold text-slate-800 mb-1.5">Meta Description</label>
                    <textarea id="seo_meta_description" name="seo_meta_description" rows="2" maxlength="320"
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:border-sky-500 bg-white">{{ old('seo_meta_description', $settings['seo_meta_description'] ?? '') }}</textarea>
                </div>

                <div>
                    <label for="seo_meta_keywords" class="block font-bold text-slate-800 mb-1.5">Meta Keywords (Pisahkan dengan koma)</label>
                    <input type="text" id="seo_meta_keywords" name="seo_meta_keywords" value="{{ old('seo_meta_keywords', $settings['seo_meta_keywords'] ?? '') }}" maxlength="300"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                </div>

                <div>
                    <label for="seo_robots" class="block font-bold text-slate-800 mb-1.5">Visibilitas di Mesin Pencari (Google)</label>
                    <select id="seo_robots" name="seo_robots" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                        @foreach(['index, follow' => 'Index & Follow (Direkomendasikan)', 'noindex, follow' => 'No-Index, Follow', 'index, nofollow' => 'Index, No-Follow', 'noindex, nofollow' => 'Sembunyikan dari Google (No-Index, No-Follow)'] as $val => $label)
                            <option value="{{ $val }}" {{ old('seo_robots', $settings['seo_robots'] ?? 'index, follow') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2.5">
                    <label for="seo_og_image" class="block font-bold text-slate-800">Gambar Pratinjau Tautan (Saat Dibagikan ke WhatsApp / Media Sosial)</label>
                    @if(!empty($settings['seo_og_image']))
                        <div class="flex flex-wrap items-center gap-3 pb-1">
                            <img src="{{ asset('storage/' . ltrim($settings['seo_og_image'], '/')) }}" alt="OG Image" class="w-24 h-14 object-cover rounded-lg border border-slate-300 bg-white">
                            <label class="inline-flex items-center gap-1.5 text-rose-600 font-bold cursor-pointer">
                                <input type="checkbox" name="remove_og_image" value="1" class="rounded border-slate-300 text-rose-600">
                                <span>Hapus gambar OG saat ini</span>
                            </label>
                        </div>
                    @endif
                    <input type="file" id="seo_og_image" name="seo_og_image" accept=".jpg,.jpeg,.png,.webp"
                           class="block w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                </div>
            </div>
        </div>

        <!-- 2. MODE MAINTENANCE (MULAI & SELESAI) -->
        <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center text-base font-bold shrink-0">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </span>
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">2. Mode Maintenance (Jadwal Mulai & Selesai)</h2>
                    <p class="text-[11px] text-slate-500">Aktifkan mode pemeliharaan sementara untuk pengunjung publik (panel admin tetap dapat diakses)</p>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200 flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-xs font-extrabold text-amber-950">Aktifkan Mode Maintenance</h3>
                    <p class="text-[11px] text-amber-800 mt-0.5">Apabila diaktifkan, pengunjung umum akan melihat halaman pemberitahuan pemeliharaan sesuai jadwal waktu yang ditentukan di bawah ini.</p>
                </div>
                <label class="inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" name="maintenance_enabled" value="1" {{ old('maintenance_enabled', $settings['maintenance_enabled'] ?? '0') === '1' ? 'checked' : '' }}
                           class="w-5 h-5 rounded border-amber-400 text-amber-600 focus:ring-amber-500">
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div>
                    <label for="maintenance_start" class="block font-bold text-slate-800 mb-1.5">Waktu Mulai Maintenance (Opsional)</label>
                    <input type="datetime-local" id="maintenance_start" name="maintenance_start"
                           value="{{ old('maintenance_start', $settings['maintenance_start'] ?? '') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                    <p class="text-[11px] text-slate-400 mt-1">Kosongkan untuk langsung aktif saat tombol di atas dicentang.</p>
                </div>

                <div>
                    <label for="maintenance_end" class="block font-bold text-slate-800 mb-1.5">Waktu Selesai Maintenance (Opsional)</label>
                    <input type="datetime-local" id="maintenance_end" name="maintenance_end"
                           value="{{ old('maintenance_end', $settings['maintenance_end'] ?? '') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                    <p class="text-[11px] text-slate-400 mt-1">Website otomatis online kembali setelah melewati waktu selesai.</p>
                </div>

                <div class="md:col-span-2">
                    <label for="maintenance_title" class="block font-bold text-slate-800 mb-1.5">Judul Halaman Maintenance <span class="text-rose-600">*</span></label>
                    <input type="text" id="maintenance_title" name="maintenance_title" required maxlength="150"
                           value="{{ old('maintenance_title', $settings['maintenance_title'] ?? '') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                </div>

                <div class="md:col-span-2">
                    <label for="maintenance_message" class="block font-bold text-slate-800 mb-1.5">Pesan Informasi Pemeliharaan <span class="text-rose-600">*</span></label>
                    <textarea id="maintenance_message" name="maintenance_message" rows="2" required maxlength="600"
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:border-sky-500 bg-white">{{ old('maintenance_message', $settings['maintenance_message'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- 3. PENGATURAN WEBSITE LAINNYA -->
        <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-base font-bold shrink-0">
                    <i class="fa-solid fa-globe"></i>
                </span>
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">3. Pengaturan Website Lainnya</h2>
                    <p class="text-[11px] text-slate-500">Identitas portal, kontak resmi, analitik, dan kontrol pendaftaran warga</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div>
                    <label for="site_name" class="block font-bold text-slate-800 mb-1.5">Nama Website / Instansi <span class="text-rose-600">*</span></label>
                    <input type="text" id="site_name" name="site_name" required maxlength="150"
                           value="{{ old('site_name', $settings['site_name'] ?? '') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                </div>

                <div>
                    <label for="site_tagline" class="block font-bold text-slate-800 mb-1.5">Tagline / Wilayah</label>
                    <input type="text" id="site_tagline" name="site_tagline" maxlength="150"
                           value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                </div>

                <div class="md:col-span-2">
                    <label for="site_announcement" class="block font-bold text-slate-800 mb-1.5">Teks Pengumuman Singkat (Ticker Beranda)</label>
                    <input type="text" id="site_announcement" name="site_announcement" maxlength="300"
                           value="{{ old('site_announcement', $settings['site_announcement'] ?? '') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                </div>

                <div>
                    <label for="site_contact_email" class="block font-bold text-slate-800 mb-1.5">Email Resmi Website</label>
                    <input type="email" id="site_contact_email" name="site_contact_email" maxlength="150"
                           value="{{ old('site_contact_email', $settings['site_contact_email'] ?? '') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                </div>

                <div>
                    <label for="site_contact_phone" class="block font-bold text-slate-800 mb-1.5">Telepon / WhatsApp Resmi</label>
                    <input type="text" id="site_contact_phone" name="site_contact_phone" maxlength="50"
                           value="{{ old('site_contact_phone', $settings['site_contact_phone'] ?? '') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                </div>

                <div>
                    <label for="google_analytics_id" class="block font-bold text-slate-800 mb-1.5">Kode Pemantauan Pengunjung / Google Analytics (Opsional)</label>
                    <input type="text" id="google_analytics_id" name="google_analytics_id" maxlength="50" placeholder="Contoh: G-XXXXXXXXXX"
                           value="{{ old('google_analytics_id', $settings['google_analytics_id'] ?? '') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono font-semibold text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                </div>

                <div>
                    <label for="site_footer_copyright" class="block font-bold text-slate-800 mb-1.5">Teks Hak Cipta Footer</label>
                    <input type="text" id="site_footer_copyright" name="site_footer_copyright" maxlength="200"
                           value="{{ old('site_footer_copyright', $settings['site_footer_copyright'] ?? '') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:border-sky-500 bg-white">
                </div>

                <div class="md:col-span-2 p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-slate-800">Izinkan Pendaftaran Akun Warga Baru</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Menampilkan atau menonaktifkan akses pendaftaran warga mandiri.</p>
                    </div>
                    <input type="checkbox" name="allow_registration" value="1" {{ old('allow_registration', $settings['allow_registration'] ?? '1') === '1' ? 'checked' : '' }}
                           class="w-5 h-5 rounded border-slate-300 text-sky-600 focus:ring-sky-500 shrink-0">
                </div>
            </div>
        </div>

        <!-- TOMBOL SIMPAN -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3">
            <button type="submit" class="px-6 py-3 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs shadow-md hover:shadow-lg transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Seluruh Pengaturan Website
            </button>
        </div>
    </form>

    <!-- 4. PRATINJAU FORMAT TEMPLATE SURAT RESMI -->
    <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-4">
        <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
            <span class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center text-base font-bold shrink-0">
                <i class="fa-solid fa-file-lines"></i>
            </span>
            <div>
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900">4. Pratinjau Format Template Surat Resmi</h2>
                <p class="text-[11px] text-slate-500">Buka pratinjau cetak seluruh format template surat Kelurahan Palanro pada tab baru</p>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <span class="text-xs font-bold text-slate-500 mr-1">Pratinjau Format:</span>
            <a href="{{ route('layanan.preview_template', 'n1') }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition border border-slate-200" title="Model N1 (Surat Pengantar Nikah)">
                N1
            </a>
            <a href="{{ route('layanan.preview_template', 'n2') }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition border border-slate-200" title="Model N2 (Permohonan Kehendak Nikah)">
                N2
            </a>
            <a href="{{ route('layanan.preview_template', 'n4') }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition border border-slate-200" title="Model N4 (Persetujuan Calon Pengantin)">
                N4
            </a>
            <a href="{{ route('layanan.preview_template', 'n5') }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition border border-slate-200" title="Model N5 (Izin Orang Tua)">
                N5
            </a>
            <a href="{{ route('layanan.preview_template', 'catin') }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition border border-slate-200" title="Pengantar Catin Sehat">
                Catin
            </a>
            <a href="{{ route('layanan.preview_template', 'sku') }}?sub=offline" target="_blank" class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold transition border border-emerald-200" title="Surat Keterangan Usaha (Format Offline / Biasa)">
                SKU (Offline)
            </a>
            <a href="{{ route('layanan.preview_template', 'sku') }}?sub=online" target="_blank" class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold transition border border-emerald-200" title="Surat Keterangan Usaha (Format Online - Pendampingan OSS / NIB)">
                SKU (Online OSS)
            </a>
            <a href="{{ route('layanan.preview_template', 'sktm') }}?sub=bpjs" target="_blank" class="px-3 py-1.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-800 text-xs font-bold transition border border-teal-200" title="SKTM 1. BPJS (Tabel Anggota Keluarga)">
                SKTM (BPJS)
            </a>
            <a href="{{ route('layanan.preview_template', 'sktm') }}?sub=pelajar" target="_blank" class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-800 text-xs font-bold transition border border-indigo-200" title="SKTM 2. Pelajar (Siswa/Mahasiswa & Orang Tua)">
                SKTM (Pelajar)
            </a>
            <a href="{{ route('layanan.preview_template', 'sktm') }}?sub=umum" target="_blank" class="px-3 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-800 text-xs font-bold transition border border-sky-200" title="SKTM 3. Umum (Perorangan Warga)">
                SKTM (Umum)
            </a>
            <a href="{{ route('layanan.preview_template', 'kematian') }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-800 text-xs font-bold transition border border-rose-200" title="Surat Keterangan Kematian">
                Ket. Kematian
            </a>
            <a href="{{ route('layanan.preview_template', 'hilang') }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold transition border border-amber-200" title="Surat Keterangan Pengantar Hilang">
                Pengantar Hilang
            </a>
            <a href="{{ route('layanan.preview_template', 'tidak_berada') }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-purple-50 hover:bg-purple-100 text-purple-800 text-xs font-bold transition border border-purple-200" title="Surat Keterangan Tidak Berada Di Tempat">
                Tidak Berada di Tempat
            </a>
            <a href="{{ route('layanan.preview_template', 'rekomendasi') }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-cyan-50 hover:bg-cyan-100 text-cyan-800 text-xs font-bold transition border border-cyan-200" title="Surat Rekomendasi Kegiatan">
                Rekomendasi
            </a>
            <a href="{{ route('layanan.preview_template', 'pekerjaan') }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-orange-50 hover:bg-orange-100 text-orange-800 text-xs font-bold transition border border-orange-200" title="Surat Keterangan Pekerjaan">
                Ket. Pekerjaan
            </a>
        </div>
    </div>

</div>
@endsection
