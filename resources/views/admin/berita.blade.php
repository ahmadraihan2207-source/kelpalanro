@extends('layouts.admin')

@section('title', 'Kelola Kabar & Berita')
@section('page_title', 'Kabar & Berita')
@section('header_title', 'Publikasi Informasi & Berita Kelurahan')

@section('content')
<div class="space-y-6">

    <!-- 1. STATISTIK RINGKASAN BERITA -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Total Berita -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 text-xl shrink-0">
                <i class="fa-regular fa-newspaper"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Berita</span>
                <span class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-tight block">{{ number_format($totalBerita ?? 0, 0, ',', '.') }}</span>
                <span class="text-[10px] text-slate-500 font-medium">Artikel & Pengumuman</span>
            </div>
        </div>

        <!-- Terbit Bulan Ini -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-sky-50 border border-sky-100 flex items-center justify-center text-sky-600 text-xl shrink-0">
                <i class="fa-regular fa-calendar-check"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Bulan Ini</span>
                <span class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-tight block">{{ number_format($beritaBulanIni ?? 0, 0, ',', '.') }}</span>
                <span class="text-[10px] text-sky-600 font-semibold">{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</span>
            </div>
        </div>

        <!-- Berita dengan Foto Dokumentasi -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 text-xl shrink-0">
                <i class="fa-solid fa-camera"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Dokumentasi Foto</span>
                <span class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-tight block">{{ number_format($beritaDenganFoto ?? 0, 0, ',', '.') }}</span>
                <span class="text-[10px] text-indigo-600 font-semibold">Artikel Bergambar</span>
            </div>
        </div>
    </div>

    <!-- 2. HEADER & AKSI TAMBAH BERITA (DEDICATED PAGE TANPA MODAL) -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200 inline-block mb-1">
                    Publikasi Resmi Kelurahan
                </span>
                <h2 class="text-xl font-extrabold text-slate-900">
                    Kabar, Agenda & Warta Palanro
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Kelola artikel kegiatan kemasyarakatan, jadwal agenda, penyaluran bantuan, dan tabel dokumentasi kegiatan.
                </p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('berita') }}" target="_blank" class="px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 border border-slate-200">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i> Portal Berita Publik
                </a>
                <!-- LINK KE HALAMAN FORM TAMBAH BERITA PENUH (NON-MODAL) -->
                <a href="{{ route('admin.berita.create') }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white rounded-xl text-xs font-extrabold transition flex items-center gap-2 shadow-xs">
                    <i class="fa-solid fa-pen-to-square text-xs"></i> Tulis Berita Baru
                </a>
            </div>
        </div>

        <form action="{{ route('admin.berita') }}" method="GET" class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau uraian isi berita..." class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 font-semibold focus:outline-none focus:border-emerald-500 focus:bg-white transition">
            </div>

            <button type="submit" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-xs">
                <i class="fa-solid fa-magnifying-glass"></i> Cari Data
            </button>

            @if(request()->filled('q'))
                <a href="{{ route('admin.berita') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition flex items-center justify-center">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- 3. TABEL DAFTAR BERITA -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-newspaper text-emerald-600 text-base"></i>
                <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">
                    Daftar Artikel & Warta Terbit ({{ $daftarBerita->total() }} Artikel)
                </h3>
            </div>
            <span class="text-[11px] text-slate-400 font-semibold">
                Halaman {{ $daftarBerita->currentPage() }} dari {{ $daftarBerita->lastPage() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4 sm:px-6">Foto Banner</th>
                        <th class="py-3.5 px-4">Judul & Cuplikan Konten</th>
                        <th class="py-3.5 px-4">Tanggal Tayang</th>
                        <th class="py-3.5 px-4">Penulis / Akun</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 sm:px-6 text-center">Aksi Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($daftarBerita as $item)
                        <tr class="hover:bg-slate-50/70 transition group">
                            
                            <!-- Gambar / Foto Dokumentasi -->
                            <td class="py-4 px-4 sm:px-6 w-28">
                                <a href="{{ route('admin.berita.show', $item->id_berita) }}" class="block overflow-hidden rounded-xl group-hover:scale-105 transition-transform">
                                    @if($item->gambar)
                                        <img src="{{ str_starts_with($item->gambar, 'http') ? $item->gambar : asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="w-20 h-14 object-cover rounded-xl border border-slate-200 shadow-2xs">
                                    @else
                                        <div class="w-20 h-14 rounded-xl bg-slate-100 border border-slate-200 flex flex-col items-center justify-center text-slate-400 text-xs gap-1">
                                            <i class="fa-regular fa-image text-sm"></i>
                                            <span class="text-[9px]">Tanpa Foto</span>
                                        </div>
                                    @endif
                                </a>
                            </td>

                            <!-- Judul & Isi Ringkas -->
                            <td class="py-4 px-4 max-w-md">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-mono text-[9.5px] font-bold text-slate-400 bg-slate-100 px-1.5 py-0.2 rounded border border-slate-200">
                                        {{ $item->id_berita }}
                                    </span>
                                    @if(str_contains(strtolower($item->isi), '<table'))
                                        <span class="text-[9px] font-bold text-indigo-700 bg-indigo-50 px-1.5 py-0.2 rounded border border-indigo-200" title="Artikel ini memuat Tabel Data">
                                            <i class="fa-solid fa-table mr-0.5"></i> Ada Tabel
                                        </span>
                                    @endif
                                    @if(str_contains(strtolower($item->isi), '<ul') || str_contains(strtolower($item->isi), '<ol'))
                                        <span class="text-[9px] font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.2 rounded border border-emerald-200" title="Artikel ini memuat Daftar List">
                                            <i class="fa-solid fa-list-check mr-0.5"></i> Ada List
                                        </span>
                                    @endif
                                </div>
                                <h4 class="font-extrabold text-slate-900 text-xs mb-1 line-clamp-1 group-hover:text-emerald-700 transition">
                                    <a href="{{ route('admin.berita.show', $item->id_berita) }}">
                                        {{ $item->judul }}
                                    </a>
                                </h4>
                                <p class="text-[11px] text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ strip_tags($item->isi) }}
                                </p>
                            </td>

                            <!-- Tanggal Post -->
                            <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                <span class="font-bold text-slate-800 text-xs block">
                                    {{ \Carbon\Carbon::parse($item->tanggal_post)->translatedFormat('d F Y') }}
                                </span>
                                <span class="text-[10px] text-slate-400">
                                    {{ \Carbon\Carbon::parse($item->tanggal_post)->diffForHumans() }}
                                </span>
                            </td>

                            <!-- Penulis / User -->
                            <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                <span class="text-xs font-bold text-slate-800 block">
                                    {{ $item->user?->nama ?? 'Aparatur Kelurahan' }}
                                </span>
                                <span class="text-[10px] text-slate-400">Pemerintah Palanro</span>
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    <i class="fa-solid fa-circle-check text-[9px] mr-1"></i> Terbit Aktif
                                </span>
                            </td>

                            <!-- Aksi Tindakan Non-Modal -->
                            <td class="py-4 px-4 sm:px-6 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    
                                    <!-- Halaman Detail Berita (Preview Lengkap Foto, List, Paragraf, Tabel) -->
                                    <a href="{{ route('admin.berita.show', $item->id_berita) }}" class="p-2 rounded-xl bg-slate-50 hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 border border-slate-200 transition shadow-2xs text-xs" title="Buka Detail Berita Lengkap">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <!-- Halaman Edit Berita Mandiri -->
                                    <a href="{{ route('admin.berita.edit', $item->id_berita) }}" class="p-2 rounded-xl bg-slate-50 hover:bg-sky-50 text-slate-600 hover:text-sky-700 border border-slate-200 transition shadow-2xs text-xs" title="Edit Halaman Berita">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <!-- Lihat di Portal Publik -->
                                    <a href="{{ route('berita.detail_public', $item->id_berita) }}" target="_blank" class="p-2 rounded-xl bg-slate-50 hover:bg-indigo-50 text-slate-600 hover:text-indigo-700 border border-slate-200 transition shadow-2xs text-xs" title="Buka Tampilan Publik">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>

                                    <!-- Form Hapus Berita -->
                                    <form action="{{ route('admin.berita.delete', $item->id_berita) }}" method="POST" data-confirm="Hapus berita &quot;{{ $item->judul }}&quot; secara permanen?" data-confirm-title="Hapus Berita" data-confirm-type="danger" data-confirm-ok="Ya, Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-xl bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200 transition shadow-2xs text-xs" title="Hapus Berita">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center text-slate-400">
                                <div class="w-16 h-16 rounded-3xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-300 mx-auto mb-3">
                                    <i class="fa-regular fa-newspaper text-3xl"></i>
                                </div>
                                <h4 class="text-sm font-bold text-slate-700">Belum Ada Publikasi Berita</h4>
                                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                                    Belum ada artikel warta kegiatan atau kata kunci pencarian Anda tidak ditemukan.
                                </p>
                                <a href="{{ route('admin.berita.create') }}" class="mt-4 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition inline-flex items-center gap-1.5 shadow-xs">
                                    <i class="fa-solid fa-plus"></i> Tulis Berita Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($daftarBerita->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/70">
                {{ $daftarBerita->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
