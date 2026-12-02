@extends('layouts.admin')

@section('title', 'Kelola Layanan Surat Nikah')
@section('page_title', 'Layanan Surat')
@section('header_title', 'Kelola Pengajuan & Verifikasi Surat Resmi')

@section('content')
<div class="space-y-6">

    <!-- HEADER FILTER & AKSI PENCARIAN -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="shrink-0">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-sky-600 bg-sky-50 px-2.5 py-1 rounded-md border border-sky-200 inline-block mb-1">
                    Administrasi Persuratan
                </span>
                <h2 class="text-xl font-extrabold text-slate-900">
                    Daftar Pengajuan Surat Warga
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Verifikasi berkas, perbarui status pengajuan, dan cetak dokumen resmi layanan surat Kelurahan Palanro.
                </p>
            </div>

            <!-- Format Cetak Cepat Template -->
            <div class="flex items-center gap-2 flex-wrap lg:justify-end">
                <span class="text-xs font-bold text-slate-500">Pratinjau Format:</span>
                <a href="{{ route('layanan.preview_template', 'n1') }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition border border-slate-200" title="Model N1 (Surat Pengantar Nikah)">
                    N1
                </a>
                <a href="{{ route('layanan.preview_template', 'n2') }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition border border-slate-200" title="Model N2 (Permohonan Kehendak Nikah)">
                    N2
                </a>
                <a href="{{ route('layanan.preview_template', 'n4') }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition border border-slate-200" title="Model N4 (Persetujuan Calon Pengantin)">
                    N4
                </a>
                <a href="{{ route('layanan.preview_template', 'n5') }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition border border-slate-200" title="Model N5 (Izin Orang Tua)">
                    N5
                </a>
                <a href="{{ route('layanan.preview_template', 'catin') }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition border border-slate-200" title="Pengantar Catin Sehat">
                    Catin
                </a>
                <a href="{{ route('layanan.preview_template', 'sku') }}?sub=offline" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold transition border border-emerald-200" title="Surat Keterangan Usaha (Format Offline / Biasa)">
                    SKU (Offline)
                </a>
                <a href="{{ route('layanan.preview_template', 'sku') }}?sub=online" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold transition border border-emerald-200" title="Surat Keterangan Usaha (Format Online - Pendampingan OSS / NIB)">
                    SKU (Online OSS)
                </a>
                <a href="{{ route('layanan.preview_template', 'sktm') }}?sub=bpjs" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-800 text-xs font-bold transition border border-teal-200" title="SKTM 1. BPJS (Tabel Anggota Keluarga)">
                    SKTM (BPJS)
                </a>
                <a href="{{ route('layanan.preview_template', 'sktm') }}?sub=pelajar" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-800 text-xs font-bold transition border border-indigo-200" title="SKTM 2. Pelajar (Siswa/Mahasiswa & Orang Tua)">
                    SKTM (Pelajar)
                </a>
                <a href="{{ route('layanan.preview_template', 'sktm') }}?sub=umum" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-800 text-xs font-bold transition border border-sky-200" title="SKTM 3. Umum (Perorangan Warga)">
                    SKTM (Umum)
                </a>
                <a href="{{ route('layanan.preview_template', 'kematian') }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-800 text-xs font-bold transition border border-rose-200" title="Surat Keterangan Kematian">
                    Ket. Kematian
                </a>
                <a href="{{ route('layanan.preview_template', 'hilang') }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold transition border border-amber-200" title="Surat Keterangan Pengantar Hilang">
                    Pengantar Hilang
                </a>
                <a href="{{ route('layanan.preview_template', 'tidak_berada') }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-purple-50 hover:bg-purple-100 text-purple-800 text-xs font-bold transition border border-purple-200" title="Surat Keterangan Tidak Berada Di Tempat">
                    Tidak Berada di Tempat
                </a>
                <a href="{{ route('layanan.preview_template', 'rekomendasi') }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-cyan-50 hover:bg-cyan-100 text-cyan-800 text-xs font-bold transition border border-cyan-200" title="Surat Rekomendasi Kegiatan">
                    Rekomendasi
                </a>
                <a href="{{ route('layanan.preview_template', 'pekerjaan') }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-orange-50 hover:bg-orange-100 text-orange-800 text-xs font-bold transition border border-orange-200" title="Surat Keterangan Pekerjaan">
                    Ket. Pekerjaan
                </a>
            </div>
        </div>

        <!-- FORM FILTER & PENCARIAN -->
        <form action="{{ route('admin.surat') }}" method="GET" class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor permohonan, nama pemohon, atau NIK 16 digit..." class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 font-semibold focus:outline-none focus:border-sky-500 focus:bg-white transition">
            </div>

            <!-- Filter Status -->
            <select name="status" class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 font-bold focus:outline-none focus:border-sky-500 transition">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Sedang Diproses</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai / Siap Cetak</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>

            <!-- Filter Jenis Surat -->
            <select name="jenis" class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 font-bold focus:outline-none focus:border-sky-500 transition">
                <option value="">Semua Jenis Surat</option>
                <option value="N1" {{ request('jenis') == 'N1' ? 'selected' : '' }}>Model N1 (Pengantar Nikah)</option>
                <option value="N2" {{ request('jenis') == 'N2' ? 'selected' : '' }}>Model N2 (Permohonan Kehendak)</option>
                <option value="N4" {{ request('jenis') == 'N4' ? 'selected' : '' }}>Model N4 (Persetujuan Catin)</option>
                <option value="N5" {{ request('jenis') == 'N5' ? 'selected' : '' }}>Model N5 (Izin Orang Tua)</option>
                <option value="Catin" {{ request('jenis') == 'Catin' ? 'selected' : '' }}>Catin Sehat Puskesmas</option>
            </select>

            <button type="submit" class="px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-xs">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
            
            @if(request()->hasAny(['q', 'status', 'jenis']))
                <a href="{{ route('admin.surat') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition flex items-center justify-center">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- TABEL DATA PERMOHONAN SURAT -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4 sm:px-6">Pemohon & No. Permohonan</th>
                        <th class="py-3.5 px-4">Jenis Surat</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Aksi Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($daftarSurat as $surat)
                        <tr class="hover:bg-slate-50/70 transition">
                            
                            <!-- 1. Pemohon & No. Permohonan -->
                            <td class="py-4 px-4 sm:px-6">
                                <a href="{{ route('admin.surat.detail', $surat->id_pengajuan) }}" class="font-extrabold text-slate-900 hover:text-sky-600 block text-xs sm:text-sm">
                                    {{ $surat->warga?->nama ?? 'Warga Kelurahan' }}
                                </a>
                                <div class="flex items-center gap-2 flex-wrap text-[11px] text-slate-500 mt-1">
                                    <span class="font-mono font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded border border-sky-200">
                                        {{ $surat->id_pengajuan }}
                                    </span>
                                    @if($surat->warga?->nik)
                                        <span class="text-slate-600">NIK: {{ $surat->warga->nik }}</span>
                                    @endif
                                    <span class="text-slate-400">• {{ \Carbon\Carbon::parse($surat->tanggal_pengajuan)->translatedFormat('d M Y') }}</span>
                                </div>
                            </td>

                            <!-- 2. Jenis Surat -->
                            <td class="py-4 px-4">
                                @php
                                    $badgeColor = 'bg-sky-50 text-sky-700 border-sky-200';
                                    if(str_contains($surat->jenis_surat, 'N1')) $badgeColor = 'bg-blue-50 text-blue-700 border-blue-200';
                                    elseif(str_contains($surat->jenis_surat, 'N2')) $badgeColor = 'bg-indigo-50 text-indigo-700 border-indigo-200';
                                    elseif(str_contains($surat->jenis_surat, 'N4')) $badgeColor = 'bg-teal-50 text-teal-700 border-teal-200';
                                    elseif(str_contains($surat->jenis_surat, 'N5')) $badgeColor = 'bg-purple-50 text-purple-700 border-purple-200';
                                    elseif(str_contains($surat->jenis_surat, 'Catin')) $badgeColor = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                    elseif(str_contains($surat->jenis_surat, 'SKU') || str_contains($surat->jenis_surat, 'Usaha')) $badgeColor = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                    elseif(str_contains($surat->jenis_surat, 'SKTM') || str_contains($surat->jenis_surat, 'Tidak Mampu')) $badgeColor = 'bg-rose-50 text-rose-700 border-rose-200';
                                @endphp
                                <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-bold border {{ $badgeColor }}">
                                    {{ $surat->jenis_surat }}
                                </span>
                            </td>

                            <!-- 3. Status Badge -->
                            <td class="py-4 px-4 text-center">
                                @if($surat->status == 'menunggu')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="fa-regular fa-clock text-amber-600 text-[10px]"></i>
                                        Menunggu
                                    </span>
                                @elseif($surat->status == 'proses')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                        <i class="fa-solid fa-arrows-rotate text-sky-600 text-[10px]"></i>
                                        Diproses
                                    </span>
                                @elseif($surat->status == 'selesai')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-check text-[10px]"></i>
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="fa-solid fa-xmark text-[10px]"></i>
                                        Ditolak
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi Tindakan (Lihat Rincian Detail Lengkap) -->
                            <td class="py-4 px-4 sm:px-6 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    
                                    <!-- Tombol Rincian / Detail Formulir Lengkap -->
                                    <a href="{{ route('admin.surat.detail', $surat->id_pengajuan) }}" 
                                        class="px-2.5 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold transition text-[11px] flex items-center gap-1 shadow-2xs" title="Lihat Rincian Formulir Lengkap">
                                        <i class="fa-solid fa-circle-info"></i> Detail
                                    </a>

                                    <!-- Tombol Buka Modal Verifikasi -->
                                    <button type="button" 
                                        onclick="bukaModalVerifikasi('{{ $surat->id_pengajuan }}', '{{ $surat->warga?->nama ?? 'Warga' }}', '{{ $surat->jenis_surat }}', '{{ $surat->status }}', '{{ addslashes($surat->catatan ?? '') }}')"
                                        class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold border border-slate-200 transition text-[11px] flex items-center gap-1" title="Ubah Status Verifikasi">
                                        <i class="fa-solid fa-pen-to-square"></i> Status
                                    </button>

                                    <!-- Tombol Cetak Dokumen Resmi (Hanya jika disetujui / selesai) -->
                                    @if($surat->status === 'selesai')
                                        <a href="{{ route('layanan.cetak', $surat->id_pengajuan) }}" target="_blank" 
                                            class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-slate-700 font-bold border border-slate-300 transition text-[11px] flex items-center gap-1" title="Pratinjau & Cetak Surat">
                                            <i class="fa-solid fa-print"></i> Cetak
                                        </a>
                                    @elseif($surat->status === 'ditolak')
                                        <span class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-600 font-bold border border-rose-200 text-[11px] flex items-center gap-1 cursor-not-allowed select-none" title="Surat ditolak, tidak dapat dicetak">
                                            <i class="fa-solid fa-ban"></i> Ditolak
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-400 font-bold border border-slate-200 text-[11px] flex items-center gap-1 cursor-not-allowed select-none" title="Setujui permohonan ke status Selesai terlebih dahulu untuk mencetak">
                                            <i class="fa-solid fa-lock"></i> Cetak
                                        </span>
                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400">
                                <i class="fa-regular fa-folder-open text-4xl mb-3 text-slate-300 block"></i>
                                Tidak ditemukan data permohonan surat yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($daftarSurat->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50">
                {{ $daftarSurat->links() }}
            </div>
        @endif
    </div>

</div>

<!-- MODAL FORM VERIFIKASI & UPDATE STATUS SURAT -->
<div id="modal-verifikasi" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-5 animate-in fade-in duration-200">
        
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-stamp"></i>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Verifikasi Permohonan Surat</h3>
                    <p class="text-[11px] text-slate-400" id="modal-surat-id">ID: -</p>
                </div>
            </div>
            <button type="button" onclick="tutupModalVerifikasi()" class="text-slate-400 hover:text-slate-700 p-1">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form id="form-update-status" method="POST" action="" class="space-y-4 text-xs">
            @csrf

            <div>
                <label class="block font-bold text-slate-700 mb-1">Nama Pemohon & Jenis Surat</label>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="font-extrabold text-slate-900 text-xs" id="modal-nama-pemohon">-</p>
                    <p class="text-[11px] text-sky-700 font-semibold mt-0.5" id="modal-jenis-surat">-</p>
                </div>
            </div>

            <!-- Pilih Status -->
            <div>
                <label class="block font-bold text-slate-800 mb-1">
                    Status Surat <span class="text-rose-600 font-bold">*</span>
                </label>
                <select name="status" id="modal-select-status" onchange="terapkanCatatanOtomatisSurat(this.value)" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-sky-500">
                    <option value="proses">Sedang Diproses Petugas</option>
                    <option value="selesai">Selesai / Siap Diterbitkan & Dicetak</option>
                    <option value="ditolak">Ditolak / Berkas Tidak Lengkap</option>
                </select>
            </div>

            <!-- Catatan Petugas -->
            <div>
                <label class="block font-bold text-slate-800 mb-1">
                    Catatan / Pesan Petugas Kelurahan (Dapat dilihat oleh warga)
                </label>
                <textarea name="catatan" id="modal-textarea-catatan" rows="3" placeholder="Contoh: Berkas persyaratan telah diverifikasi lengkap, dokumen siap diambil di kantor lurah atau dicetak mandiri." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-900 focus:outline-none focus:border-sky-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="tutupModalVerifikasi()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold transition shadow-xs flex items-center gap-1.5">
                    <i class="fa-solid fa-check"></i> Simpan Status Permohonan
                </button>
            </div>

        </form>

    </div>
</div>

<script>
    const SURAT_DEFAULT_NOTES = {
        proses: 'Berkas persyaratan telah diverifikasi dan disetujui. Permohonan surat sedang dalam proses penyusunan draf dan penomoran oleh petugas Kelurahan Palanro.',
        selesai: 'Surat resmi Kelurahan Palanro telah selesai diproses, ditandatangani, dan siap diterbitkan/dicetak oleh pemohon.',
        ditolak: 'Mohon maaf, permohonan surat ditolak karena berkas atau data persyaratan belum lengkap/sesuai. Silakan perbaiki dan ajukan kembali.'
    };

    function terapkanCatatanOtomatisSurat(status) {
        const textarea = document.getElementById('modal-textarea-catatan');
        if (textarea && SURAT_DEFAULT_NOTES[status]) {
            textarea.value = SURAT_DEFAULT_NOTES[status];
        }
    }

    function bukaModalVerifikasi(id, nama, jenis, status, catatan) {
        document.getElementById('modal-surat-id').innerText = 'Nomor Permohonan: ' + id;
        document.getElementById('modal-nama-pemohon').innerText = nama;
        document.getElementById('modal-jenis-surat').innerText = jenis;

        const targetStatus = (status === 'menunggu' || !SURAT_DEFAULT_NOTES[status]) ? 'proses' : status;
        document.getElementById('modal-select-status').value = targetStatus;
        document.getElementById('modal-textarea-catatan').value = (status === 'menunggu' || !catatan)
            ? SURAT_DEFAULT_NOTES[targetStatus]
            : catatan;

        const form = document.getElementById('form-update-status');
        form.action = "{{ url('/admin/layanan-surat') }}/" + id + "/status";

        document.getElementById('modal-verifikasi').classList.remove('hidden');
    }

    function tutupModalVerifikasi() {
        document.getElementById('modal-verifikasi').classList.add('hidden');
    }
</script>
@endsection

