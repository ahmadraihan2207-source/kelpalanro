@extends('layouts.admin')

@section('title', 'Kelola Pengaduan Warga')
@section('page_title', 'Pengaduan Warga')
@section('header_title', 'Kelola Aspirasi & Laporan Pengaduan Warga')

@section('content')
<div class="space-y-6">

    <!-- HEADER FILTER & PENCARIAN -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-rose-600 bg-rose-50 px-2.5 py-1 rounded-md border border-rose-200 inline-block mb-1">
                    Aspirasi Lingkungan
                </span>
                <h2 class="text-xl font-extrabold text-slate-900">
                    Daftar Pengaduan Warga Palanro
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Tindaklanjuti aspirasi, keluhan jalan, kebersihan, lampu jalan, dan berikan tanggapan resmi pemerintah kelurahan.
                </p>
            </div>

            <!-- Tombol Buka Laman Publik Pengaduan -->
            <a href="{{ route('pengaduan') }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 border border-slate-200 self-start md:self-auto">
                <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i> Laman Publik Pengaduan
            </a>
        </div>

        <form action="{{ route('admin.pengaduan') }}" method="GET" class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul aduan, isi laporan, atau nama warga..." class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 font-semibold focus:outline-none focus:border-rose-500 focus:bg-white transition">
            </div>

            <!-- Filter Status -->
            <select name="status" class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 font-bold focus:outline-none focus:border-rose-500 transition">
                <option value="">Semua Status Pengaduan</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu Tanggapan</option>
                <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Sedang Ditindaklanjuti</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai Ditangani</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>

            <button type="submit" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-xs">
                <i class="fa-solid fa-filter"></i> Filter
            </button>

            @if(request()->hasAny(['q', 'status']))
                <a href="{{ route('admin.pengaduan') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition flex items-center justify-center">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- TABEL DATA PENGADUAN -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4 sm:px-6">Pelapor & No. Tiket</th>
                        <th class="py-3.5 px-4">Judul Pengaduan</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Aksi Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($daftarPengaduan as $aduan)
                        <tr class="hover:bg-slate-50/70 transition">
                            
                            <!-- 1. Pelapor & No. Tiket -->
                            <td class="py-4 px-4 sm:px-6">
                                <a href="{{ route('admin.pengaduan.detail', $aduan->id_pengaduan) }}" class="font-extrabold text-slate-900 hover:text-rose-600 block text-xs sm:text-sm">
                                    {{ $aduan->warga?->nama ?? 'Warga Kelurahan' }}
                                </a>
                                <div class="flex items-center gap-2 flex-wrap text-[11px] text-slate-500 mt-1">
                                    <span class="font-mono font-bold text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200">
                                        {{ $aduan->id_pengaduan }}
                                    </span>
                                    @if($aduan->warga?->nik)
                                        <span class="text-slate-600">NIK: {{ $aduan->warga->nik }}</span>
                                    @endif
                                    <span class="text-slate-400">• {{ \Carbon\Carbon::parse($aduan->tanggal_pengaduan)->translatedFormat('d M Y') }}</span>
                                </div>
                            </td>

                            <!-- 2. Judul Pengaduan -->
                            <td class="py-4 px-4 max-w-sm">
                                <div class="flex items-center gap-1.5 flex-wrap mb-1">
                                    @if($aduan->kategori)
                                        <span class="inline-block text-[10px] font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded border border-sky-200">
                                            {{ $aduan->kategori }}
                                        </span>
                                    @endif
                                </div>
                                <h4 class="font-bold text-slate-900 text-xs sm:text-sm mb-1 leading-snug">
                                    <a href="{{ route('admin.pengaduan.detail', $aduan->id_pengaduan) }}" class="hover:text-rose-600">
                                        {{ $aduan->judul }}
                                    </a>
                                </h4>
                                <p class="text-[11px] text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ Str::limit($aduan->isi_pengaduan, 120) }}
                                </p>
                            </td>

                            <!-- 3. Status Badge -->
                            <td class="py-4 px-4 text-center">
                                @if($aduan->status == 'menunggu')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="fa-regular fa-clock text-amber-600 text-[10px]"></i>
                                        Menunggu
                                    </span>
                                @elseif($aduan->status == 'proses')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                        <i class="fa-solid fa-arrows-rotate text-sky-600 text-[10px]"></i>
                                        Ditindaklanjuti
                                    </span>
                                @elseif($aduan->status == 'selesai')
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

                            <!-- Aksi Tindakan -->
                            <td class="py-4 px-4 sm:px-6 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- Tombol Rincian / Detail Lengkap -->
                                    <a href="{{ route('admin.pengaduan.detail', $aduan->id_pengaduan) }}" 
                                        class="px-2.5 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold transition text-[11px] inline-flex items-center gap-1 shadow-2xs" title="Lihat Rincian Laporan Lengkap">
                                        <i class="fa-solid fa-circle-info"></i> Detail
                                    </a>
                                    <!-- Tombol Tanggapi / Update Status -->
                                    <button type="button" 
                                        onclick="bukaModalTanggapan('{{ $aduan->id_pengaduan }}', '{{ addslashes($aduan->judul) }}', '{{ $aduan->warga?->nama ?? 'Warga' }}', '{{ $aduan->status }}', '{{ addslashes($aduan->tanggapan ?? '') }}')"
                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold border border-rose-200 transition text-[11px] inline-flex items-center gap-1 shadow-2xs" title="Beri Tanggapan & Perbarui Status">
                                        <i class="fa-solid fa-reply"></i> Tanggapi
                                    </button>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400">
                                <i class="fa-regular fa-comment-dots text-4xl mb-3 text-slate-300 block"></i>
                                Tidak ditemukan data pengaduan yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($daftarPengaduan->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50">
                {{ $daftarPengaduan->links() }}
            </div>
        @endif
    </div>

</div>

<!-- MODAL FORM RESPON PENGADUAN -->
<div id="modal-tanggapan" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-5 animate-in fade-in duration-200">
        
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-reply"></i>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Beri Tanggapan Resmi Kelurahan</h3>
                    <p class="text-[11px] text-slate-400" id="modal-aduan-id">ID: -</p>
                </div>
            </div>
            <button type="button" onclick="tutupModalTanggapan()" class="text-slate-400 hover:text-slate-700 p-1">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form id="form-tanggapan-aduan" method="POST" action="" class="space-y-4 text-xs">
            @csrf

            <div>
                <label class="block font-bold text-slate-700 mb-1">Pengaduan Dari</label>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="font-bold text-slate-900 text-xs" id="modal-aduan-pelapor">-</p>
                    <p class="text-[11px] text-slate-600 mt-0.5 font-medium" id="modal-aduan-judul">-</p>
                </div>
            </div>

            <!-- Pilih Status -->
            <div>
                <label class="block font-bold text-slate-800 mb-1">
                    Status Penanganan <span class="text-rose-600 font-bold">*</span>
                </label>
                <select name="status" id="modal-aduan-status" onchange="terapkanTanggapanOtomatis(this.value)" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-rose-500">
                    <option value="proses">Sedang Ditindaklanjuti Tim Lapangan</option>
                    <option value="selesai">Selesai Ditangani / Tuntas</option>
                    <option value="ditolak">Ditolak / Di Luar Wewenang Kelurahan</option>
                </select>
            </div>

            <!-- Isi Tanggapan Resmi -->
            <div>
                <label class="block font-bold text-slate-800 mb-1">
                    Isi Tanggapan Resmi Kelurahan Palanro <span class="text-rose-600 font-bold">*</span>
                </label>
                <textarea name="tanggapan" id="modal-aduan-tanggapan" rows="4" required placeholder="Tuliskan respon resmi, langkah koordinasi teknis, atau jadwal pengerjaan tim kelurahan..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-900 focus:outline-none focus:border-rose-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="tutupModalTanggapan()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold transition shadow-xs flex items-center gap-1.5">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Tanggapan Resmi
                </button>
            </div>

        </form>

    </div>
</div>

<script>
    const PENGADUAN_DEFAULT_NOTES = {
        proses: 'Laporan pengaduan telah kami terima dan didisposisikan. Tim Kelurahan Palanro saat ini sedang melakukan peninjauan dan tindak lanjut di lapangan.',
        selesai: 'Terima kasih atas laporan Anda. Permasalahan yang dilaporkan telah selesai ditangani dan ditindaklanjuti oleh tim Kelurahan Palanro.',
        ditolak: 'Mohon maaf, laporan pengaduan tidak dapat diproses karena berada di luar kewenangan Kelurahan Palanro atau informasi lokasi/uraian belum mencukupi.'
    };

    function terapkanTanggapanOtomatis(status) {
        const textarea = document.getElementById('modal-aduan-tanggapan');
        if (textarea && PENGADUAN_DEFAULT_NOTES[status]) {
            textarea.value = PENGADUAN_DEFAULT_NOTES[status];
        }
    }

    function bukaModalTanggapan(id, judul, pelapor, status, tanggapan) {
        document.getElementById('modal-aduan-id').innerText = 'Nomor Pengaduan: ' + id;
        document.getElementById('modal-aduan-pelapor').innerText = 'Pelapor: ' + pelapor;
        document.getElementById('modal-aduan-judul').innerText = '"' + judul + '"';

        const targetStatus = (status === 'menunggu' || !PENGADUAN_DEFAULT_NOTES[status]) ? 'proses' : status;
        document.getElementById('modal-aduan-status').value = targetStatus;
        document.getElementById('modal-aduan-tanggapan').value = (status === 'menunggu' || !tanggapan)
            ? PENGADUAN_DEFAULT_NOTES[targetStatus]
            : tanggapan;

        const form = document.getElementById('form-tanggapan-aduan');
        form.action = "{{ url('/admin/pengaduan-warga') }}/" + id + "/status";

        document.getElementById('modal-tanggapan').classList.remove('hidden');
    }

    function tutupModalTanggapan() {
        document.getElementById('modal-tanggapan').classList.add('hidden');
    }
</script>
@endsection

