<?php

namespace App\Providers;

use App\Models\ProfilKelurahan;
use App\Models\PengajuanSurat;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Bagikan data kontak resmi & jam operasional ke partials.footer dan view lainnya secara global
        View::composer(['partials.footer', 'layouts.main', 'layouts.admin', 'welcome', 'profil'], function ($view) {
            try {
                $pk = ProfilKelurahan::first();
            } catch (\Throwable $e) {
                $pk = null;
            }

            $profilDataPath = storage_path('app/profil_lengkap.json');
            $profilData = [];
            if (file_exists($profilDataPath)) {
                $profilData = json_decode(file_get_contents($profilDataPath), true) ?? [];
            }
            $geografis = $profilData['geografis'] ?? [];

            $kontakInfo = [
                'nama_kantor' => !empty($geografis['nama_kantor']) ? $geografis['nama_kantor'] : ($pk->nama_kelurahan ?? 'Pemerintah Kelurahan Palanro'),
                'alamat' => !empty($geografis['alamat']) ? $geografis['alamat'] : ($pk->alamat ?? 'Jl. Veteran No. 01, Palanro, Kec. Mallusetasi, Kab. Barru, Sulawesi Selatan 90753'),
                'jam_layanan' => !empty($geografis['jam_layanan']) ? $geografis['jam_layanan'] : 'Senin s.d. Jumat: 07.30 - 16.00 WITA',
                'telepon' => !empty($geografis['telepon']) ? $geografis['telepon'] : ($pk->kontak ?? '(0427) 123456'),
                'whatsapp' => !empty($geografis['whatsapp']) ? $geografis['whatsapp'] : (!empty($geografis['telepon']) ? $geografis['telepon'] : '081234567890'),
                'email' => !empty($geografis['email']) ? $geografis['email'] : 'kelurahan.palanro@barrukab.go.id',
                'maps_link' => !empty($geografis['maps_link']) ? $geografis['maps_link'] : 'https://maps.google.com/?q=Kantor+Kelurahan+Palanro+Mallusetasi+Barru',
            ];

            $view->with('kontakFooter', $kontakInfo);
        });

        // Bagikan data notifikasi dan permohonan masuk ke layouts.admin
        View::composer('layouts.admin', function ($view) {
            try {
                $pendingSuratCount = PengajuanSurat::where('status', 'menunggu')->count();
                $pendingPengaduanCount = Pengaduan::where('status', 'menunggu')->count();

                // Ambil daftar permohonan surat menunggu terbaru (maks 6). Jika tidak ada, ambil 3 permohonan terakhir sebagai riwayat singkat.
                $notifSuratList = PengajuanSurat::with('warga')
                    ->where('status', 'menunggu')
                    ->latest('tanggal_pengajuan')
                    ->latest('created_at')
                    ->take(6)
                    ->get();

                if ($notifSuratList->isEmpty()) {
                    $notifSuratList = PengajuanSurat::with('warga')
                        ->latest('tanggal_pengajuan')
                        ->latest('created_at')
                        ->take(3)
                        ->get();
                }

                // Ambil daftar aduan warga menunggu terbaru (maks 6). Jika tidak ada, ambil 3 aduan terakhir sebagai riwayat singkat.
                $notifPengaduanList = Pengaduan::with('warga')
                    ->where('status', 'menunggu')
                    ->latest('tanggal_pengaduan')
                    ->latest('created_at')
                    ->take(6)
                    ->get();

                if ($notifPengaduanList->isEmpty()) {
                    $notifPengaduanList = Pengaduan::with('warga')
                        ->latest('tanggal_pengaduan')
                        ->latest('created_at')
                        ->take(3)
                        ->get();
                }
            } catch (\Throwable $e) {
                $pendingSuratCount = 0;
                $pendingPengaduanCount = 0;
                $notifSuratList = collect();
                $notifPengaduanList = collect();
            }

            $viewData = $view->getData();
            $suratCount = $viewData['pendingSuratCount'] ?? $pendingSuratCount;
            $pengaduanCount = $viewData['pendingPengaduanCount'] ?? $pendingPengaduanCount;

            $view->with([
                'pendingSuratCount' => $suratCount,
                'pendingPengaduanCount' => $pengaduanCount,
                'notifSuratList' => $notifSuratList,
                'notifPengaduanList' => $notifPengaduanList,
            ]);
        });
    }
}
