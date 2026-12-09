<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use App\Models\ProfilKelurahan;
use App\Models\SiteSetting;
use App\Models\Warga;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the official public home page with live database data.
     */
    public function index(): View
    {
        // 1. Data Profil Kelurahan dari Database
        try {
            $profil = ProfilKelurahan::first();
        } catch (\Throwable $e) {
            $profil = null;
        }

        // 2. Data Struktur Organisasi & Profil Lengkap (Lurah, Sambutan, Visi Misi, dll)
        $adminCtrl = new AdminController();
        $profilData = $adminCtrl->getProfilLengkapData();
        $struktur = $adminCtrl->getStrukturData();

        $lurah = $struktur['lurah'] ?? [];
        $sambutan = $profilData['sambutan'] ?? [];
        $visiMisi = $profilData['visi_misi'] ?? [];

        // 3. Kabar & Berita Terbaru dari Database (Tabel berita)
        try {
            $beritaTerbaru = Berita::orderByDesc('tanggal_post')
                ->orderByDesc('created_at')
                ->take(3)
                ->get();
        } catch (\Throwable $e) {
            $beritaTerbaru = collect();
        }

        // 4. Statistik Pelayanan & Data Publik Real-Time dari Database
        try {
            $stats = [
                'totalWarga' => Warga::count(),
                'totalSuratSelesai' => PengajuanSurat::where('status', 'selesai')->count(),
                'totalSuratProses' => PengajuanSurat::whereIn('status', ['menunggu', 'proses'])->count(),
                'totalSuratTotal' => PengajuanSurat::count(),
                'totalPengaduanSelesai' => Pengaduan::where('status', 'selesai')->count(),
                'totalPengaduanProses' => Pengaduan::where('status', 'proses')->count(),
                'totalPengaduanMenunggu' => Pengaduan::where('status', 'menunggu')->count(),
                'totalPengaduanTotal' => Pengaduan::count(),
                'totalBerita' => Berita::count(),
            ];
        } catch (\Throwable $e) {
            $stats = [
                'totalWarga' => 0,
                'totalSuratSelesai' => 0,
                'totalSuratProses' => 0,
                'totalSuratTotal' => 0,
                'totalPengaduanSelesai' => 0,
                'totalPengaduanProses' => 0,
                'totalPengaduanMenunggu' => 0,
                'totalPengaduanTotal' => 0,
                'totalBerita' => 0,
            ];
        }

        // 5. Headline Pengumuman Terbaru (Dari Pengaturan Website)
        $runningAnnouncement = SiteSetting::getValue(
            'site_announcement',
            'Pelayanan Mandiri Masyarakat Kelurahan Palanro Kini Aktif Daring 24 Jam'
        );

        return view('welcome', compact(
            'profil',
            'profilData',
            'struktur',
            'lurah',
            'sambutan',
            'visiMisi',
            'beritaTerbaru',
            'stats',
            'runningAnnouncement'
        ));
    }
}

