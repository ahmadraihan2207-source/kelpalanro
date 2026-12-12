<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Berita;
use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use App\Models\ProfilKelurahan;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\Warga;
use App\Services\FonnteService;
use App\Services\GoogleDriveService;
use App\Services\JwtService;
use App\Support\HtmlSanitizer;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the main administrator dashboard with statistics and recent activity.
     */
    public function dashboard(): View
    {
        // Safe count queries with fallbacks
        try {
            $totalSurat = PengajuanSurat::count();
            $pendingSuratCount = PengajuanSurat::where('status', 'menunggu')->count();
            $prosesSuratCount = PengajuanSurat::where('status', 'proses')->count();
            $selesaiSuratCount = PengajuanSurat::where('status', 'selesai')->count();
            $ditolakSuratCount = PengajuanSurat::where('status', 'ditolak')->count();

            $totalPengaduan = Pengaduan::count();
            $pendingPengaduanCount = Pengaduan::where('status', 'menunggu')->count();
            $prosesPengaduanCount = Pengaduan::where('status', 'proses')->count();
            $selesaiPengaduanCount = Pengaduan::where('status', 'selesai')->count();
            $ditolakPengaduanCount = Pengaduan::where('status', 'ditolak')->count();

            $totalBerita = Berita::count();
            $totalWarga = Warga::count();

            $wargaTerverifikasi = Warga::where('status_verifikasi', 'terverifikasi')->count();
            $wargaMenunggu = Warga::where('status_verifikasi', 'menunggu')->count();
            $wargaDitolak = Warga::where('status_verifikasi', 'ditolak')->count();
            $wargaBelumLengkap = max(0, $totalWarga - ($wargaTerverifikasi + $wargaMenunggu + $wargaDitolak));
            $wargaLaki = Warga::where('jenis_kelamin', 'Laki-laki')->count();
            $wargaPerempuan = Warga::where('jenis_kelamin', 'Perempuan')->count();

            $monthlyLabels = [];
            $monthlySuratCounts = [];
            $monthlyPengaduanCounts = [];
            for ($i = 5; $i >= 0; $i--) {
                $monthDate = now()->subMonths($i);
                $start = $monthDate->copy()->startOfMonth()->toDateString();
                $end = $monthDate->copy()->endOfMonth()->toDateString();

                $monthlyLabels[] = $monthDate->translatedFormat('M Y');
                $monthlySuratCounts[] = PengajuanSurat::whereBetween('tanggal_pengajuan', [$start, $end])->count();
                $monthlyPengaduanCounts[] = Pengaduan::whereBetween('tanggal_pengajuan', [$start, $end])->count();
            }

            $topJenisSurat = PengajuanSurat::selectRaw('jenis_surat, COUNT(*) as total')
                ->groupBy('jenis_surat')
                ->orderByDesc('total')
                ->take(5)
                ->get();

            $topKategoriPengaduan = Pengaduan::selectRaw("COALESCE(NULLIF(kategori, ''), 'Lainnya') as kategori_label, COUNT(*) as total")
                ->groupBy('kategori_label')
                ->orderByDesc('total')
                ->take(6)
                ->get();

            $recentSurat = PengajuanSurat::with('warga')
                ->latest('tanggal_pengajuan')
                ->latest('created_at')
                ->take(5)
                ->get();

            $recentPengaduan = Pengaduan::with('warga')
                ->latest('tanggal_pengaduan')
                ->latest('created_at')
                ->take(5)
                ->get();

            $recentBerita = Berita::latest('tanggal_post')
                ->latest('created_at')
                ->take(4)
                ->get();
        } catch (\Throwable $e) {
            $totalSurat = 0;
            $pendingSuratCount = 0;
            $prosesSuratCount = 0;
            $selesaiSuratCount = 0;
            $ditolakSuratCount = 0;
            $totalPengaduan = 0;
            $pendingPengaduanCount = 0;
            $prosesPengaduanCount = 0;
            $selesaiPengaduanCount = 0;
            $ditolakPengaduanCount = 0;
            $totalBerita = 0;
            $totalWarga = 0;
            $wargaTerverifikasi = 0;
            $wargaMenunggu = 0;
            $wargaDitolak = 0;
            $wargaBelumLengkap = 0;
            $wargaLaki = 0;
            $wargaPerempuan = 0;
            $monthlyLabels = [];
            $monthlySuratCounts = [];
            $monthlyPengaduanCounts = [];
            $topJenisSurat = collect();
            $topKategoriPengaduan = collect();
            $recentSurat = collect();
            $recentPengaduan = collect();
            $recentBerita = collect();
        }

        return view('admin.dashboard', [
            'totalSurat' => $totalSurat,
            'pendingSuratCount' => $pendingSuratCount,
            'prosesSuratCount' => $prosesSuratCount,
            'selesaiSuratCount' => $selesaiSuratCount,
            'ditolakSuratCount' => $ditolakSuratCount,
            'totalPengaduan' => $totalPengaduan,
            'pendingPengaduanCount' => $pendingPengaduanCount,
            'prosesPengaduanCount' => $prosesPengaduanCount,
            'selesaiPengaduanCount' => $selesaiPengaduanCount,
            'ditolakPengaduanCount' => $ditolakPengaduanCount,
            'totalBerita' => $totalBerita,
            'totalWarga' => $totalWarga,
            'wargaStats' => [
                'terverifikasi' => $wargaTerverifikasi,
                'menunggu' => $wargaMenunggu,
                'ditolak' => $wargaDitolak,
                'belum_lengkap' => $wargaBelumLengkap,
                'laki_laki' => $wargaLaki,
                'perempuan' => $wargaPerempuan,
            ],
            'monthlyChart' => [
                'labels' => $monthlyLabels,
                'surat' => $monthlySuratCounts,
                'pengaduan' => $monthlyPengaduanCounts,
            ],
            'topJenisSurat' => $topJenisSurat,
            'topKategoriPengaduan' => $topKategoriPengaduan,
            'recentSurat' => $recentSurat,
            'recentPengaduan' => $recentPengaduan,
            'recentBerita' => $recentBerita,
        ]);
    }

    /**
     * Display letter applications management matching public portal letters.
     */
    public function surat(Request $request): View
    {
        $query = PengajuanSurat::with('warga');

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        // Filter jenis surat
        if ($request->filled('jenis')) {
            $query->where('jenis_surat', 'like', '%' . $request->query('jenis') . '%');
        }

        // Search by keyword, ID ticket, citizen name or NIK
        if ($request->filled('q')) {
            $search = trim($request->query('q'));
            $query->where(function ($w) use ($search) {
                $w->where('id_pengajuan', 'like', "%{$search}%")
                  ->orWhere('jenis_surat', 'like', "%{$search}%")
                  ->orWhere('keperluan', 'like', "%{$search}%")
                  ->orWhereHas('warga', function ($qw) use ($search) {
                      $qw->where('nama', 'like', "%{$search}%")
                         ->orWhere('nik', 'like', "%{$search}%");
                  });
            });
        }

        $daftarSurat = $query->latest('created_at')
            ->latest('tanggal_pengajuan')
            ->paginate(10)
            ->withQueryString();

        $pendingSuratCount = PengajuanSurat::where('status', 'menunggu')->count();
        $pendingPengaduanCount = Pengaduan::where('status', 'menunggu')->count();

        return view('admin.surat', [
            'daftarSurat' => $daftarSurat,
            'pendingSuratCount' => $pendingSuratCount,
            'pendingPengaduanCount' => $pendingPengaduanCount,
        ]);
    }

    /**
     * Update the status and officer's response note on a letter application.
     */
    public function updateSuratStatus(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,proses,selesai,ditolak',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $surat = PengajuanSurat::findOrFail($id);
        $surat->update([
            'status' => $validated['status'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        // Kirim notifikasi WhatsApp pembaruan status ke pemohon
        $waResult = FonnteService::notifyLetterStatusUpdated($surat);

        $driveNote = '';
        if ($validated['status'] === 'selesai') {
            try {
                $html = app(LayananSuratController::class)->renderApprovedLetterHtml($surat);
                $driveResult = app(GoogleDriveService::class)->syncApprovedLetter($surat, $html);
                if ($driveResult['synced']) {
                    $driveNote = ' Salinan surat otomatis tersimpan ke Google Drive pemohon.';
                } elseif ($driveResult['connected'] && ! empty($driveResult['error'])) {
                    $driveNote = ' (Cadangan Google Drive gagal: ' . $driveResult['error'] . ')';
                }
            } catch (\Throwable $e) {
                Log::error('Auto sync surat to Google Drive failed: ' . $e->getMessage());
            }
        }

        $msgType = $validated['status'] === 'ditolak' ? 'warning' : 'success';
        $waNote = $waResult['success']
            ? ' Notifikasi WhatsApp Fonnte telah dikirim ke pemohon.'
            : ' (WhatsApp tidak terkirim: ' . ($waResult['error'] ?? 'gagal') . ')';

        return redirect()->back()->with($msgType, "Status permohonan surat #{$id} berhasil diperbarui menjadi '{$validated['status']}'.{$waNote}{$driveNote}");
    }

    /**
     * Display citizen complaints management matching public portal aspirations.
     */
    public function pengaduan(Request $request): View
    {
        $query = Pengaduan::with('warga');

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        // Search keyword
        if ($request->filled('q')) {
            $search = trim($request->query('q'));
            $query->where(function ($w) use ($search) {
                $w->where('id_pengaduan', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('isi_pengaduan', 'like', "%{$search}%")
                  ->orWhereHas('warga', function ($qw) use ($search) {
                      $qw->where('nama', 'like', "%{$search}%")
                         ->orWhere('nik', 'like', "%{$search}%");
                  });
            });
        }

        $daftarPengaduan = $query->latest('tanggal_pengaduan')
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        $pendingSuratCount = PengajuanSurat::where('status', 'menunggu')->count();
        $pendingPengaduanCount = Pengaduan::where('status', 'menunggu')->count();

        return view('admin.pengaduan', [
            'daftarPengaduan' => $daftarPengaduan,
            'pendingSuratCount' => $pendingSuratCount,
            'pendingPengaduanCount' => $pendingPengaduanCount,
        ]);
    }

    /**
     * Update complaint status and provide official sub-district response.
     */
    public function updatePengaduanStatus(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,proses,selesai,ditolak',
            'tanggapan' => 'required|string|max:2000',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update([
            'status' => $validated['status'],
            'tanggapan' => $validated['tanggapan'],
        ]);

        // Kirim notifikasi WhatsApp pembaruan status & tanggapan ke pelapor
        $waResult = FonnteService::notifyComplaintStatusUpdated($pengaduan);

        $msgType = $validated['status'] === 'ditolak' ? 'warning' : 'success';
        $waNote = $waResult['success']
            ? ' Notifikasi WhatsApp Fonnte telah dikirim ke pelapor.'
            : ' (WhatsApp tidak terkirim: ' . ($waResult['error'] ?? 'gagal') . ')';

        return redirect()->back()->with($msgType, "Tanggapan resmi untuk pengaduan #{$id} berhasil disimpan (Status: {$validated['status']}).{$waNote}");
    }

    /**
     * Display detailed verification and response view for a specific citizen complaint.
     */
    public function pengaduanDetail(string $id): View
    {
        $pengaduan = Pengaduan::with(['warga', 'user'])->where('id_pengaduan', $id)->firstOrFail();
        $warga = $pengaduan->warga;

        $pendingSuratCount = PengajuanSurat::where('status', 'menunggu')->count();
        $pendingPengaduanCount = Pengaduan::where('status', 'menunggu')->count();

        return view('admin.pengaduan-detail', [
            'pengaduan' => $pengaduan,
            'warga' => $warga,
            'pendingSuratCount' => $pendingSuratCount,
            'pendingPengaduanCount' => $pendingPengaduanCount,
        ]);
    }

    /**
     * Display news and announcements publication management.
     */
    public function berita(Request $request): View
    {
        $query = Berita::with('user');

        if ($request->filled('q')) {
            $search = trim((string) $request->query('q'));
            $query->where(function ($w) use ($search) {
                $w->where('judul', 'like', "%{$search}%")
                  ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        $daftarBerita = $query->latest('tanggal_post')
            ->latest('created_at')
            ->paginate(4)
            ->withQueryString();

        $totalBerita = Berita::count();
        $beritaBulanIni = Berita::whereMonth('tanggal_post', now()->month)
            ->whereYear('tanggal_post', now()->year)
            ->count();
        $beritaDenganFoto = Berita::whereNotNull('gambar')->where('gambar', '!=', '')->count();

        $pendingSuratCount = PengajuanSurat::where('status', 'menunggu')->count();
        $pendingPengaduanCount = Pengaduan::where('status', 'menunggu')->count();

        return view('admin.berita', [
            'daftarBerita' => $daftarBerita,
            'totalBerita' => $totalBerita,
            'beritaBulanIni' => $beritaBulanIni,
            'beritaDenganFoto' => $beritaDenganFoto,
            'pendingSuratCount' => $pendingSuratCount,
            'pendingPengaduanCount' => $pendingPengaduanCount,
        ]);
    }

    /**
     * Show dedicated standalone page for creating a new news article.
     */
    public function createBerita(): View
    {
        $pendingSuratCount = PengajuanSurat::where('status', 'menunggu')->count();
        $pendingPengaduanCount = Pengaduan::where('status', 'menunggu')->count();

        return view('admin.berita.create', [
            'pendingSuratCount' => $pendingSuratCount,
            'pendingPengaduanCount' => $pendingPengaduanCount,
        ]);
    }

    /**
     * Store newly published news.
     */
    public function storeBerita(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal_post' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'judul.required' => 'Judul kabar atau berita wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'isi.required' => 'Uraian isi berita wajib dituliskan secara lengkap.',
            'tanggal_post.required' => 'Tanggal publikasi berita wajib ditentukan.',
            'gambar.image' => 'File unggahan harus berupa berkas gambar.',
            'gambar.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('berita', 'public');
        }

        $userId = (app()->bound('request') && auth()->guard()->hasUser()) ? auth()->user()?->id_user : null;
        $idBerita = 'BRT-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        $berita = Berita::create([
            'id_berita' => $idBerita,
            'user_id' => $userId,
            'judul' => $validated['judul'],
            'isi' => HtmlSanitizer::clean($validated['isi']),
            'gambar' => $gambarPath,
            'tanggal_post' => $validated['tanggal_post'],
        ]);

        return redirect()->route('admin.berita.show', $berita->id_berita)
            ->with('success', "Kabar berita \"{$berita->judul}\" berhasil diterbitkan secara resmi.");
    }

    /**
     * Display a single news article in administrative preview mode with photos, lists, paragraphs, and tables.
     */
    public function showBerita(string $id): View
    {
        $berita = Berita::with('user')->findOrFail($id);

        $pendingSuratCount = PengajuanSurat::where('status', 'menunggu')->count();
        $pendingPengaduanCount = Pengaduan::where('status', 'menunggu')->count();

        return view('admin.berita.show', [
            'berita' => $berita,
            'pendingSuratCount' => $pendingSuratCount,
            'pendingPengaduanCount' => $pendingPengaduanCount,
        ]);
    }

    /**
     * Show dedicated standalone page for editing an existing news article.
     */
    public function editBerita(string $id): View
    {
        $berita = Berita::findOrFail($id);

        $pendingSuratCount = PengajuanSurat::where('status', 'menunggu')->count();
        $pendingPengaduanCount = Pengaduan::where('status', 'menunggu')->count();

        return view('admin.berita.edit', [
            'berita' => $berita,
            'pendingSuratCount' => $pendingSuratCount,
            'pendingPengaduanCount' => $pendingPengaduanCount,
        ]);
    }

    /**
     * Update an existing news article.
     */
    public function updateBerita(Request $request, string $id): RedirectResponse
    {
        $berita = Berita::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal_post' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'judul.required' => 'Judul kabar atau berita wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'isi.required' => 'Uraian isi berita wajib dituliskan secara lengkap.',
            'tanggal_post.required' => 'Tanggal publikasi berita wajib ditentukan.',
            'gambar.image' => 'File unggahan harus berupa berkas gambar.',
            'gambar.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        $updateData = [
            'judul' => $validated['judul'],
            'isi' => HtmlSanitizer::clean($validated['isi']),
            'tanggal_post' => $validated['tanggal_post'],
        ];

        if ($request->hasFile('gambar')) {
            if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $updateData['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        $berita->update($updateData);

        return redirect()->route('admin.berita.show', $berita->id_berita)
            ->with('success', "Kabar berita \"{$berita->judul}\" berhasil diperbarui.");
    }

    /**
     * Upload an inline image attachment for the news visual editor.
     */
    public function uploadBeritaSisipan(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'image.required' => 'Silakan pilih file gambar yang akan disisipkan.',
            'image.image' => 'File unggahan harus berupa berkas gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto sisipan maksimal 5MB.',
        ]);

        $path = $request->file('image')->store('berita/sisipan', 'public');

        return response()->json([
            'url' => asset('storage/' . $path),
            'path' => $path,
        ]);
    }

    /**
     * Delete news article.
     */
    public function deleteBerita(string $id): RedirectResponse
    {
        $berita = Berita::findOrFail($id);
        $judul = $berita->judul;

        if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
            Storage::disk('public')->delete($berita->gambar);
        }
        $berita->delete();

        return redirect()->route('admin.berita')->with('success', "Berita \"{$judul}\" berhasil dihapus dari sistem.");
    }

    /**
     * Display public sub-district profile page with live structure data.
     */
    public function publicProfil(): View
    {
        try {
            $profil = ProfilKelurahan::first();
            if (! $profil) {
                $profil = ProfilKelurahan::create([
                    'id_profile' => 'PRF-001',
                    'user_id' => 'USR-ADMIN-001',
                    'nama_kelurahan' => 'Kelurahan Palanro',
                    'visi_misi' => "VISI:\nMEWUJUDKAN KELURAHAN PALANRO YANG MAJU, SEJAHTERA, MANDIRI, BERDAYA SAING MENUJU KUALITAS PELAYANAN PRIMA, YANG BERLANDASKAN NILAI-NILAI KEAGAMAAN\n\nMISI:\n1. Mewujudkan pemerintahan kelurahan yang baik\n2. Memberdayakan potensi kelurahan berbasis sumber daya lokal\n3. Mewujudkan sarana dan prasarana wilayah kelurahan\n4. Meningkatkan kualitas SDM dan motivasi kerja aparat kelurahan\n5. Meningkatkan manajemen peningkatan kualitas pelayanan masyarakat\n6. Meningkatkan kualitas nilai-nilai keagamaan",
                    'sejarah' => 'Kelurahan Palanro adalah pusat pemerintahan Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan yang berada di kawasan pesisir Selat Makassar dan dilintasi jalur strategis Trans-Sulawesi.',
                    'alamat' => 'Jl. Veteran No. 01, Palanro, Kec. Mallusetasi, Kab. Barru, Sulawesi Selatan 90753',
                    'kontak' => '(0427) 123456 / kelurahanpalanro@barrukab.go.id',
                ]);
            }
        } catch (\Throwable $e) {
            $profil = $this->getDefaultProfilModel();
        }

        $struktur = $this->getStrukturData();
        $profilData = $this->getProfilLengkapData();
        $statistikSains = $this->buildStatistikDataSains($profilData);

        return view('profil', [
            'profil' => $profil,
            'struktur' => $struktur,
            'profilData' => $profilData,
            'statistikSains' => $statistikSains,
        ]);
    }

    /**
     * Build quantitative data-science & descriptive statistics for the public profile page.
     *
     * @param  array<string, mixed>  $profilData
     * @return array<string, mixed>
     */
    private function buildStatistikDataSains(array $profilData): array
    {
        $sambutan = $profilData['sambutan'] ?? [];

        $pendudukStr = (string) ($sambutan['stat_penduduk'] ?? '5421');
        $penduduk = (int) preg_replace('/\D+/', '', $pendudukStr);
        if ($penduduk <= 0) {
            $penduduk = 5421;
        }

        $kkStr = (string) ($sambutan['stat_kk'] ?? '1385');
        $kk = (int) preg_replace('/\D+/', '', $kkStr);
        if ($kk <= 0) {
            $kk = 1385;
        }

        $luasStr = (string) ($sambutan['stat_luas'] ?? '8.45');
        $luas = 8.45;
        if (preg_match('/[\d.,]+/', $luasStr, $luasMatch)) {
            $parsedLuas = (float) str_replace(',', '.', str_replace('.', '', str_contains($luasMatch[0], ',') ? $luasMatch[0] : str_replace('.', ',', $luasMatch[0])));
            if ($parsedLuas > 0) {
                $luas = $parsedLuas;
            }
        }

        $lingkunganStr = (string) ($sambutan['stat_lingkungan'] ?? '4 Lingkungan / 14 RT');
        preg_match_all('/\d+/', $lingkunganStr, $lingMatches);
        $jumlahLingkungan = (int) ($lingMatches[0][0] ?? 4);
        $jumlahRt = (int) ($lingMatches[0][1] ?? 14);
        if ($jumlahLingkungan <= 0) {
            $jumlahLingkungan = 4;
        }
        if ($jumlahRt <= 0) {
            $jumlahRt = 14;
        }

        $kepadatanPenduduk = $luas > 0 ? round($penduduk / $luas, 2) : 0.0;
        $rataJiwaPerKk = $kk > 0 ? round($penduduk / $kk, 2) : 0.0;
        $rataJiwaPerRt = $jumlahRt > 0 ? round($penduduk / $jumlahRt, 2) : 0.0;
        $rataRtPerLingkungan = $jumlahLingkungan > 0 ? round($jumlahRt / $jumlahLingkungan, 2) : 0.0;

        $totalWarga = 0;
        $wargaTerverifikasi = 0;
        $lakiLaki = 0;
        $perempuan = 0;
        $usiaList = [];
        $kelompokAnak = 0;
        $kelompokProduktif = 0;
        $kelompokLansia = 0;

        $totalSurat = 0;
        $suratSelesai = 0;
        $totalPengaduan = 0;
        $pengaduanSelesai = 0;
        $topJenisSurat = [];

        try {
            $wargaRows = Warga::select('jenis_kelamin', 'tanggal_lahir', 'status_verifikasi')->get();
            $totalWarga = $wargaRows->count();

            foreach ($wargaRows as $warga) {
                if (($warga->status_verifikasi ?? '') === 'terverifikasi') {
                    $wargaTerverifikasi++;
                }

                $jk = strtolower(trim((string) ($warga->jenis_kelamin ?? '')));
                if (str_contains($jk, 'laki')) {
                    $lakiLaki++;
                } elseif (str_contains($jk, 'perempuan')) {
                    $perempuan++;
                }

                if (! empty($warga->tanggal_lahir)) {
                    $umur = Carbon::parse($warga->tanggal_lahir)->age;
                    if ($umur >= 0 && $umur <= 120) {
                        $usiaList[] = $umur;
                        if ($umur < 18) {
                            $kelompokAnak++;
                        } elseif ($umur < 60) {
                            $kelompokProduktif++;
                        } else {
                            $kelompokLansia++;
                        }
                    }
                }
            }

            $totalSurat = PengajuanSurat::count();
            $suratSelesai = PengajuanSurat::where('status', 'selesai')->count();
            $totalPengaduan = Pengaduan::count();
            $pengaduanSelesai = Pengaduan::where('status', 'selesai')->count();

            if ($totalSurat > 0) {
                $topJenisSurat = PengajuanSurat::select('jenis_surat', DB::raw('COUNT(*) as total'))
                    ->groupBy('jenis_surat')
                    ->orderByDesc('total')
                    ->limit(3)
                    ->get()
                    ->map(function ($row) use ($totalSurat): array {
                        $count = (int) $row->total;

                        return [
                            'jenis' => (string) $row->jenis_surat,
                            'jumlah' => $count,
                            'persen' => round(($count / $totalSurat) * 100, 1),
                        ];
                    })
                    ->all();
            }
        } catch (\Throwable $e) {
            // Fallback to zeroed live DB metrics if tables are unavailable
        }

        $nUsia = count($usiaList);
        $meanUsia = 0.0;
        $medianUsia = 0.0;
        $minUsia = 0;
        $maxUsia = 0;
        $rangeUsia = 0;
        $stdDevUsia = 0.0;

        if ($nUsia > 0) {
            sort($usiaList);
            $meanUsia = round(array_sum($usiaList) / $nUsia, 2);
            $minUsia = $usiaList[0];
            $maxUsia = $usiaList[$nUsia - 1];
            $rangeUsia = $maxUsia - $minUsia;

            $mid = intdiv($nUsia, 2);
            if ($nUsia % 2 === 0) {
                $medianUsia = round(($usiaList[$mid - 1] + $usiaList[$mid]) / 2, 2);
            } else {
                $medianUsia = (float) $usiaList[$mid];
            }

            $sumSqDiff = 0.0;
            foreach ($usiaList as $u) {
                $sumSqDiff += ($u - $meanUsia) ** 2;
            }
            $stdDevUsia = round(sqrt($sumSqDiff / $nUsia), 2);
        }

        $persenTerverifikasi = $totalWarga > 0 ? round(($wargaTerverifikasi / $totalWarga) * 100, 1) : 0.0;
        $totalGender = $lakiLaki + $perempuan;
        $persenLaki = $totalGender > 0 ? round(($lakiLaki / $totalGender) * 100, 1) : 0.0;
        $persenPerempuan = $totalGender > 0 ? round(($perempuan / $totalGender) * 100, 1) : 0.0;
        $sexRatio = $perempuan > 0 ? round(($lakiLaki / $perempuan) * 100, 1) : ($lakiLaki > 0 ? 100.0 : 0.0);

        $persenAnak = $nUsia > 0 ? round(($kelompokAnak / $nUsia) * 100, 1) : 0.0;
        $persenProduktif = $nUsia > 0 ? round(($kelompokProduktif / $nUsia) * 100, 1) : 0.0;
        $persenLansia = $nUsia > 0 ? round(($kelompokLansia / $nUsia) * 100, 1) : 0.0;

        $persenSuratSelesai = $totalSurat > 0 ? round(($suratSelesai / $totalSurat) * 100, 1) : 0.0;
        $persenPengaduanSelesai = $totalPengaduan > 0 ? round(($pengaduanSelesai / $totalPengaduan) * 100, 1) : 0.0;

        return [
            'monografi' => [
                'penduduk' => $penduduk,
                'kk' => $kk,
                'luas' => $luas,
                'lingkungan' => $jumlahLingkungan,
                'rt' => $jumlahRt,
                'kepadatan_penduduk' => $kepadatanPenduduk,
                'rata_jiwa_per_kk' => $rataJiwaPerKk,
                'rata_jiwa_per_rt' => $rataJiwaPerRt,
                'rata_rt_per_lingkungan' => $rataRtPerLingkungan,
            ],
            'warga' => [
                'total' => $totalWarga,
                'terverifikasi' => $wargaTerverifikasi,
                'persen_terverifikasi' => $persenTerverifikasi,
                'laki_laki' => $lakiLaki,
                'perempuan' => $perempuan,
                'persen_laki' => $persenLaki,
                'persen_perempuan' => $persenPerempuan,
                'sex_ratio' => $sexRatio,
                'usia' => [
                    'n' => $nUsia,
                    'mean' => $meanUsia,
                    'median' => $medianUsia,
                    'min' => $minUsia,
                    'max' => $maxUsia,
                    'range' => $rangeUsia,
                    'std_dev' => $stdDevUsia,
                    'anak' => $kelompokAnak,
                    'produktif' => $kelompokProduktif,
                    'lansia' => $kelompokLansia,
                    'persen_anak' => $persenAnak,
                    'persen_produktif' => $persenProduktif,
                    'persen_lansia' => $persenLansia,
                ],
            ],
            'layanan' => [
                'total_surat' => $totalSurat,
                'surat_selesai' => $suratSelesai,
                'persen_surat_selesai' => $persenSuratSelesai,
                'total_pengaduan' => $totalPengaduan,
                'pengaduan_selesai' => $pengaduanSelesai,
                'persen_pengaduan_selesai' => $persenPengaduanSelesai,
                'top_jenis_surat' => $topJenisSurat,
            ],
        ];
    }

    /**
     * Display and manage sub-district official profile information.
     */
    public function profil(): View
    {
        try {
            $profil = ProfilKelurahan::first();
            if (! $profil) {
                $profil = ProfilKelurahan::create([
                    'id_profile' => 'PRF-001',
                    'user_id' => 'USR-ADMIN-001',
                    'nama_kelurahan' => 'Kelurahan Palanro',
                    'visi_misi' => "VISI:\nMEWUJUDKAN KELURAHAN PALANRO YANG MAJU, SEJAHTERA, MANDIRI, BERDAYA SAING MENUJU KUALITAS PELAYANAN PRIMA, YANG BERLANDASKAN NILAI-NILAI KEAGAMAAN\n\nMISI:\n1. Mewujudkan pemerintahan kelurahan yang baik\n2. Memberdayakan potensi kelurahan berbasis sumber daya lokal\n3. Mewujudkan sarana dan prasarana wilayah kelurahan\n4. Meningkatkan kualitas SDM dan motivasi kerja aparat kelurahan\n5. Meningkatkan manajemen peningkatan kualitas pelayanan masyarakat\n6. Meningkatkan kualitas nilai-nilai keagamaan",
                    'sejarah' => 'Kelurahan Palanro adalah pusat pemerintahan Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan yang berada di kawasan pesisir Selat Makassar dan dilintasi jalur strategis Trans-Sulawesi.',
                    'alamat' => 'Jl. Veteran No. 01, Palanro, Kec. Mallusetasi, Kab. Barru, Sulawesi Selatan 90753',
                    'kontak' => '(0427) 123456 / kelurahanpalanro@barrukab.go.id',
                ]);
            }
        } catch (\Throwable $e) {
            $profil = $this->getDefaultProfilModel();
        }

        $struktur = $this->getStrukturData();
        $profilData = $this->getProfilLengkapData();

        try {
            $pendingSuratCount = PengajuanSurat::where('status', 'menunggu')->count();
            $suratSelesaiCount = PengajuanSurat::where('status', 'selesai')->count();
            $suratTotalCount = PengajuanSurat::count();
            $pendingPengaduanCount = Pengaduan::where('status', 'menunggu')->count();
            $pengaduanSelesaiCount = Pengaduan::where('status', 'selesai')->count();
            $pengaduanTotalCount = Pengaduan::count();
            $wargaCount = Warga::count();
            $wargaLakiCount = Warga::where('jenis_kelamin', 'Laki-laki')->count();
            $wargaPerempuanCount = Warga::where('jenis_kelamin', 'Perempuan')->count();
            $beritaCount = Berita::count();
        } catch (\Throwable $e) {
            $pendingSuratCount = 0;
            $suratSelesaiCount = 0;
            $suratTotalCount = 0;
            $pendingPengaduanCount = 0;
            $pengaduanSelesaiCount = 0;
            $pengaduanTotalCount = 0;
            $wargaCount = 0;
            $wargaLakiCount = 0;
            $wargaPerempuanCount = 0;
            $beritaCount = 0;
        }

        return view('admin.profil', [
            'profil' => $profil,
            'struktur' => $struktur,
            'profilData' => $profilData,
            'pendingSuratCount' => $pendingSuratCount,
            'suratSelesaiCount' => $suratSelesaiCount,
            'suratTotalCount' => $suratTotalCount,
            'pendingPengaduanCount' => $pendingPengaduanCount,
            'pengaduanSelesaiCount' => $pengaduanSelesaiCount,
            'pengaduanTotalCount' => $pengaduanTotalCount,
            'wargaCount' => $wargaCount,
            'wargaLakiCount' => $wargaLakiCount,
            'wargaPerempuanCount' => $wargaPerempuanCount,
            'beritaCount' => $beritaCount,
        ]);
    }

    /**
     * Update sub-district profile in storage.
     */
    public function updateProfil(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kelurahan' => 'required|string|max:255',
            'visi_misi' => 'nullable|string',
            'sejarah' => 'nullable|string',
            'alamat' => 'nullable|string',
            'kontak' => 'nullable|string',
        ]);

        $profil = ProfilKelurahan::first();
        if ($profil) {
            $profil->update($validated);
        } else {
            ProfilKelurahan::create(array_merge($validated, [
                'id_profile' => 'PRF-' . strtoupper(Str::random(8)),
            ]));
        }

        return redirect()->back()->with('success', 'Data Profil Kelurahan Palanro berhasil diperbarui.');
    }

    /**
     * Update Lurah profile and opening speech.
     */
    public function updateSambutan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lurah' => 'required|string|max:150',
            'nip_lurah' => 'nullable|string|max:100',
            'jabatan_lurah' => 'nullable|string|max:150',
            'badge' => 'nullable|string|max:100',
            'judul' => 'required|string|max:255',
            'sub_judul' => 'nullable|string|max:500',
            'falsafah_label' => 'nullable|string|max:100',
            'falsafah_teks' => 'nullable|string|max:255',
            'falsafah_arti' => 'nullable|string|max:255',
            'teks' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
            'stat_mode' => 'nullable|string|in:auto,manual',
            'stat_penduduk' => 'nullable|string|max:100',
            'stat_penduduk_sub' => 'nullable|string|max:150',
            'stat_kk' => 'nullable|string|max:100',
            'stat_kk_sub' => 'nullable|string|max:150',
            'stat_luas' => 'nullable|string|max:100',
            'stat_luas_sub' => 'nullable|string|max:150',
            'stat_lingkungan' => 'nullable|string|max:100',
            'stat_lingkungan_sub' => 'nullable|string|max:150',
            'stat_fasilitas' => 'nullable|string|max:100',
            'stat_fasilitas_sub' => 'nullable|string|max:150',
            'stat_badge_1_judul' => 'nullable|string|max:100',
            'stat_badge_1_sub' => 'nullable|string|max:150',
            'stat_badge_2_judul' => 'nullable|string|max:100',
            'stat_badge_2_sub' => 'nullable|string|max:150',
        ]);

        $profilData = $this->getProfilLengkapData();
        $struktur = $this->getStrukturData();

        $photoUrl = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('lurah', 'public');
            $photoUrl = '/storage/' . $path;
        }

        // Update profil lengkap
        $profilData['sambutan']['nama'] = $validated['nama_lurah'];
        $profilData['sambutan']['nip'] = $validated['nip_lurah'] ?? '19770724 200604 1 015';
        $profilData['sambutan']['jabatan'] = $validated['jabatan_lurah'] ?? 'Kepala Kelurahan Palanro, Kec. Mallusetasi';
        $profilData['sambutan']['badge'] = $validated['badge'] ?? ($profilData['sambutan']['badge'] ?? 'Amanat Pimpinan Wilayah');
        $profilData['sambutan']['judul'] = $validated['judul'];
        $profilData['sambutan']['sub_judul'] = $validated['sub_judul'] ?? ($profilData['sambutan']['sub_judul'] ?? 'Komitmen integritas birokrasi, transformasi persuratan mandiri bebas calo, dan kebersamaan membangun 4 Lingkungan Kelurahan Palanro.');
        $profilData['sambutan']['falsafah_label'] = $validated['falsafah_label'] ?? ($profilData['sambutan']['falsafah_label'] ?? 'Falsafah Bugis Barru');
        $profilData['sambutan']['falsafah_teks'] = $validated['falsafah_teks'] ?? ($profilData['sambutan']['falsafah_teks'] ?? '"Mali siparappe, rebba sipatokkong, malilu sipakainge"');
        $profilData['sambutan']['falsafah_arti'] = $validated['falsafah_arti'] ?? ($profilData['sambutan']['falsafah_arti'] ?? '(Hanyut saling mengait, rebah saling menegakkan, khilaf saling mengingatkan)');
        $profilData['sambutan']['teks'] = $validated['teks'];
        if ($photoUrl) {
            $profilData['sambutan']['foto'] = $photoUrl;
        }

        // Statistik Kuantitatif Kelurahan Palanro (Selalu Otomatis Real-Time Database)
        $profilData['sambutan']['stat_mode'] = 'auto';
        $profilData['sambutan']['stat_penduduk'] = $validated['stat_penduduk'] ?? ($profilData['sambutan']['stat_penduduk'] ?? '5.420+ Jiwa');
        $profilData['sambutan']['stat_penduduk_sub'] = $validated['stat_penduduk_sub'] ?? ($profilData['sambutan']['stat_penduduk_sub'] ?? 'Total Penduduk Terdata');
        $profilData['sambutan']['stat_kk'] = $validated['stat_kk'] ?? ($profilData['sambutan']['stat_kk'] ?? '1.385+ KK');
        $profilData['sambutan']['stat_kk_sub'] = $validated['stat_kk_sub'] ?? ($profilData['sambutan']['stat_kk_sub'] ?? 'Kepala Keluarga Terdaftar');
        $profilData['sambutan']['stat_luas'] = $validated['stat_luas'] ?? ($profilData['sambutan']['stat_luas'] ?? '8,45 km²');
        $profilData['sambutan']['stat_luas_sub'] = $validated['stat_luas_sub'] ?? ($profilData['sambutan']['stat_luas_sub'] ?? 'Luas Wilayah Administratif');
        $profilData['sambutan']['stat_lingkungan'] = $validated['stat_lingkungan'] ?? ($profilData['sambutan']['stat_lingkungan'] ?? '4 Lingkungan / 16 RT');
        $profilData['sambutan']['stat_lingkungan_sub'] = $validated['stat_lingkungan_sub'] ?? ($profilData['sambutan']['stat_lingkungan_sub'] ?? 'Palanro Utara, Selatan, Pekkae, Madello');
        $profilData['sambutan']['stat_fasilitas'] = $validated['stat_fasilitas'] ?? ($profilData['sambutan']['stat_fasilitas'] ?? '12 Sarana Ibadah & 8 Posyandu');
        $profilData['sambutan']['stat_fasilitas_sub'] = $validated['stat_fasilitas_sub'] ?? ($profilData['sambutan']['stat_fasilitas_sub'] ?? 'Fasilitas Sosial Kemasyarakatan');

        // Kompatibilitas indikator badge lama
        $profilData['sambutan']['stat_badge_1_judul'] = $profilData['sambutan']['stat_penduduk'];
        $profilData['sambutan']['stat_badge_1_sub'] = $profilData['sambutan']['stat_penduduk_sub'];
        $profilData['sambutan']['stat_badge_2_judul'] = $profilData['sambutan']['stat_lingkungan'];
        $profilData['sambutan']['stat_badge_2_sub'] = $profilData['sambutan']['stat_luas'];

        $this->saveProfilLengkapData($profilData);

        // Sync with struktur organisasi lurah node
        $struktur['lurah']['name'] = strtoupper($validated['nama_lurah']);
        if ($validated['nip_lurah']) {
            $struktur['lurah']['nip'] = $validated['nip_lurah'];
        }
        if ($photoUrl) {
            $struktur['lurah']['photo'] = $photoUrl;
        }
        $this->saveStrukturData($struktur);

        // Also update database profil_kelurahan table if exists
        $pk = ProfilKelurahan::first();
        if ($pk) {
            $pk->update(['sejarah' => $validated['judul']]);
        }

        // Sync name to current logged-in admin user if applicable
        if (Auth::check() && Auth::user()->role === 'admin') {
            Auth::user()->update([
                'nama' => $validated['nama_lurah'],
            ]);
        }

        return redirect()->route('admin.profil', ['tab' => 'tab-sambutan', 'subtab' => 'subtab-sambutan-amanat'])->with('success', 'Profil Lurah dan Naskah Sambutan berhasil diperbarui.');
    }

    /**
     * Update 4 Lingkungan & Potensi Wilayah.
     */
    public function updateWilayah(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:1000',
            'lingkungan_1_nama' => 'required|string|max:150',
            'lingkungan_1_sub' => 'required|string|max:200',
            'lingkungan_1_deskripsi' => 'required|string|max:1000',
            'lingkungan_2_nama' => 'required|string|max:150',
            'lingkungan_2_sub' => 'required|string|max:200',
            'lingkungan_2_deskripsi' => 'required|string|max:1000',
            'lingkungan_3_nama' => 'required|string|max:150',
            'lingkungan_3_sub' => 'required|string|max:200',
            'lingkungan_3_deskripsi' => 'required|string|max:1000',
            'lingkungan_4_nama' => 'required|string|max:150',
            'lingkungan_4_sub' => 'required|string|max:200',
            'lingkungan_4_deskripsi' => 'required|string|max:1000',
        ]);

        $profilData = $this->getProfilLengkapData();
        $profilData['wilayah'] = [
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'lingkungan_1_nama' => $validated['lingkungan_1_nama'],
            'lingkungan_1_sub' => $validated['lingkungan_1_sub'],
            'lingkungan_1_deskripsi' => $validated['lingkungan_1_deskripsi'],
            'lingkungan_2_nama' => $validated['lingkungan_2_nama'],
            'lingkungan_2_sub' => $validated['lingkungan_2_sub'],
            'lingkungan_2_deskripsi' => $validated['lingkungan_2_deskripsi'],
            'lingkungan_3_nama' => $validated['lingkungan_3_nama'],
            'lingkungan_3_sub' => $validated['lingkungan_3_sub'],
            'lingkungan_3_deskripsi' => $validated['lingkungan_3_deskripsi'],
            'lingkungan_4_nama' => $validated['lingkungan_4_nama'],
            'lingkungan_4_sub' => $validated['lingkungan_4_sub'],
            'lingkungan_4_deskripsi' => $validated['lingkungan_4_deskripsi'],
        ];

        $this->saveProfilLengkapData($profilData);

        return redirect()->route('admin.profil', ['tab' => 'tab-wilayah'])
            ->with('success', 'Data 4 Lingkungan & Potensi Wilayah berhasil diperbarui.');
    }

    /**
     * Update hero banner text for public profile page.
     */
    public function updateHero(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_badge' => 'required|string|max:150',
            'hero_judul' => 'required|string|max:255',
            'hero_sub_judul' => 'required|string|max:1000',
        ], [
            'hero_badge.required' => 'Label badge header wajib diisi.',
            'hero_judul.required' => 'Judul utama header wajib diisi.',
            'hero_sub_judul.required' => 'Deskripsi / sub-judul header wajib diisi.',
        ]);

        $profilData = $this->getProfilLengkapData();
        $profilData['hero'] = [
            'badge' => $validated['hero_badge'],
            'judul' => $validated['hero_judul'],
            'sub_judul' => $validated['hero_sub_judul'],
        ];

        $this->saveProfilLengkapData($profilData);

        return redirect()->route('admin.profil', ['tab' => 'tab-sambutan'])
            ->with('success', 'Teks Header & Judul Halaman Profil berhasil diperbarui.');
    }

    /**
     * Update sub-district history (Sejarah Kelurahan).
     */
    public function updateSejarah(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sejarah_judul' => 'required|string|max:255',
            'sejarah_sub_judul' => 'nullable|string|max:500',
            'sejarah_narasi' => 'required|string',
        ], [
            'sejarah_judul.required' => 'Judul sejarah kelurahan wajib diisi.',
            'sejarah_narasi.required' => 'Isi sejarah kelurahan wajib diisi.',
        ]);

        $profilData = $this->getProfilLengkapData();
        $profilData['sejarah'] = [
            'judul' => $validated['sejarah_judul'],
            'sub_judul' => $validated['sejarah_sub_judul'] ?? '',
            'narasi' => $validated['sejarah_narasi'],
        ];

        $this->saveProfilLengkapData($profilData);

        $pk = ProfilKelurahan::first();
        if ($pk) {
            $pk->update(['sejarah' => $validated['sejarah_narasi']]);
        }

        return redirect()->route('admin.profil', ['tab' => 'tab-sejarah'])
            ->with('success', 'Sejarah Kelurahan Palanro berhasil diperbarui.');
    }

    /**
     * Display the authenticated administrator's profile management page.
     */
    public function profile(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $admin = $user->admin ?? Admin::where('user_id', $user->id_user)->first();

        return view('admin.profile', [
            'user' => $user,
            'admin' => $admin,
        ]);
    }

    /**
     * Update admin user identity (nama, email, password, foto).
     */
    public function updateAdminProfile(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $admin = $user->admin ?? Admin::where('user_id', $user->id_user)->first();

        $emailChanged = $request->input('email') !== $user->email;
        $passwordSubmitted = $request->filled('password');

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id_user . ',id_user'],
            'current_password' => [
                ($emailChanged || $passwordSubmitted) ? 'required' : 'nullable',
                'string',
                'current_password',
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
                static function (string $attribute, mixed $value, \Closure $fail): void {
                    $password = (string) $value;
                    $hasUppercase = preg_match('/[A-Z]/', $password) === 1;
                    $hasLowercase = preg_match('/[a-z]/', $password) === 1;
                    $hasNumber = preg_match('/[0-9]/', $password) === 1;
                    $hasSymbol = preg_match('/[\p{P}\p{S}]/u', $password) === 1;

                    if (! $hasUppercase || ! $hasLowercase || ! $hasNumber || ! $hasSymbol) {
                        $fail('Sandi 8 karakter yang kuat harus menggabungkan huruf kapital, huruf kecil, angka, dan simbol.');
                    }
                },
            ],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'nama.required' => 'Nama lengkap admin wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'current_password.required' => 'Password saat ini wajib diisi untuk mengubah email atau kata sandi admin.',
            'current_password.current_password' => 'Password saat ini tidak sesuai dengan akun Anda.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dari password saat ini.',
            'foto.image' => 'Berkas foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus berupa JPG, JPEG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal 3MB.',
        ]);

        $user->nama = $validated['nama'];
        $user->email = $validated['email'];

        $passwordChanged = ! empty($validated['password']);
        if ($passwordChanged) {
            $user->password = Hash::make($validated['password']);
            $user->setRememberToken(Str::random(60));
        }

        $photoUrl = null;
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('lurah', 'public');
            $photoUrl = '/storage/' . $path;

            // Also copy to public/images/lurah.jpg so direct assets update immediately
            try {
                $dest = public_path('images/lurah.jpg');
                copy($request->file('foto')->getRealPath(), $dest);
            } catch (\Throwable $e) {}
        }

        $user->save();

        $freshJwtCookie = null;
        if ($passwordChanged || $emailChanged) {
            $jwtService = app(JwtService::class);
            $jwtService->invalidateUserTokens((string) $user->id_user);
            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id_user)
                    ->where('id', '!=', $request->session()->getId())
                    ->delete();
            }

            $jwt = $jwtService->issueForUser($user, JwtService::ACTOR_ADMIN);
            if ($request->hasSession()) {
                $request->session()->regenerate();
                $request->session()->put([
                    'jwt_jti' => $jwt['jti'],
                    'jwt_iat_us' => $jwt['iat_us'],
                ]);
            }
            $freshJwtCookie = $jwtService->makeCookie(JwtService::ACTOR_ADMIN, $jwt['token'], $jwt['ttl_minutes']);
        }

        if ($admin) {
            $admin->nama = $validated['nama'];
            if (!empty($validated['no_hp'])) {
                $admin->no_hp = $validated['no_hp'];
            }
            if ($photoUrl) {
                $admin->pas_foto = $photoUrl;
            }
            $admin->save();
        }

        // Sync with sambutan & struktur Lurah so changes appear system-wide
        try {
            $profilData = $this->getProfilLengkapData();
            $profilData['sambutan']['nama'] = $validated['nama'];
            if ($photoUrl) {
                $profilData['sambutan']['foto'] = $photoUrl;
            }
            $this->saveProfilLengkapData($profilData);

            $struktur = $this->getStrukturData();
            $struktur['lurah']['name'] = strtoupper($validated['nama']);
            if ($photoUrl) {
                $struktur['lurah']['photo'] = $photoUrl;
            }
            $this->saveStrukturData($struktur);
        } catch (\Throwable $e) {}

        $redirect = redirect()->route('admin.profile')->with('success', 'Profil dan keamanan akun admin berhasil diperbarui!');
        if ($freshJwtCookie !== null) {
            $redirect->withCookie($freshJwtCookie);
        }

        return $redirect;
    }

    /**
     * Revoke all active JWTs and database sessions on other devices for the authenticated admin.
     */
    public function logoutAdminOtherSessions(Request $request): RedirectResponse
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        $request->validate([
            'session_password' => ['required', 'string', 'current_password'],
        ], [
            'session_password.required' => 'Masukkan password admin Anda untuk mengonfirmasi pencabutan sesi.',
            'session_password.current_password' => 'Password tidak sesuai dengan akun Anda.',
        ]);

        $jwtService = app(JwtService::class);
        $jwtService->invalidateUserTokens((string) $user->id_user);

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id_user)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        $jwt = $jwtService->issueForUser($user, JwtService::ACTOR_ADMIN);
        if ($request->hasSession()) {
            $request->session()->regenerate();
            $request->session()->put([
                'jwt_jti' => $jwt['jti'],
                'jwt_iat_us' => $jwt['iat_us'],
            ]);
        }

        return redirect()->route('admin.profile')
            ->withCookie($jwtService->makeCookie(JwtService::ACTOR_ADMIN, $jwt['token'], $jwt['ttl_minutes']))
            ->with('success', 'Seluruh sesi login admin di perangkat lain berhasil dikeluarkan.');
    }

    /**
     * Update Vision & structured Mission list.
     */
    public function updateVisiMisi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'visi' => 'required|string',
            'sub_visi' => 'nullable|string',
            'misi_judul' => 'required|array',
            'misi_judul.*' => 'required|string',
            'misi_deskripsi' => 'required|array',
            'misi_deskripsi.*' => 'required|string',
        ]);

        $profilData = $this->getProfilLengkapData();
        $profilData['visi_misi']['visi'] = $validated['visi'];
        $profilData['visi_misi']['sub_visi'] = $validated['sub_visi'] ?? '';

        $icons = [
            'fa-solid fa-laptop-code',
            'fa-solid fa-scale-balanced',
            'fa-solid fa-fish-fins',
            'fa-solid fa-shield-heart',
            'fa-solid fa-seedling',
            'fa-solid fa-handshake-angle',
        ];

        $misiList = [];
        foreach ($validated['misi_judul'] as $i => $judul) {
            $misiList[] = [
                'id' => $i + 1,
                'judul' => $judul,
                'deskripsi' => $validated['misi_deskripsi'][$i] ?? '',
                'icon' => $icons[$i % count($icons)],
            ];
        }

        $profilData['visi_misi']['misi'] = $misiList;
        $this->saveProfilLengkapData($profilData);

        // Sync to database
        $pk = ProfilKelurahan::first();
        if ($pk) {
            $pk->update(['visi_misi' => $validated['visi']]);
        }

        return redirect()->back()->with('success', 'Visi dan daftar Misi berhasil diperbarui.');
    }

    /**
     * Store new FAQ item.
     */
    public function storeFaq(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanya' => 'required|string|max:255',
            'jawab' => 'required|string|max:2000',
            'icon' => 'nullable|string|max:50',
        ]);

        $profilData = $this->getProfilLengkapData();
        $faqList = $profilData['faq'] ?? [];

        $newId = count($faqList) > 0 ? max(array_column($faqList, 'id')) + 1 : 1;

        $faqList[] = [
            'id' => $newId,
            'tanya' => $validated['tanya'],
            'jawab' => $validated['jawab'],
            'icon' => $validated['icon'] ?: 'fa-solid fa-circle-question',
        ];

        $profilData['faq'] = $faqList;
        $this->saveProfilLengkapData($profilData);

        return redirect()->back()->with('success', 'Pertanyaan & Jawaban (FAQ) baru berhasil ditambahkan.');
    }

    /**
     * Delete an FAQ item.
     */
    public function deleteFaq(Request $request, int $id): RedirectResponse
    {
        $profilData = $this->getProfilLengkapData();
        $faqList = $profilData['faq'] ?? [];

        $filtered = array_filter($faqList, fn($f) => ($f['id'] ?? 0) != $id);
        $profilData['faq'] = array_values($filtered);

        $this->saveProfilLengkapData($profilData);

        return redirect()->back()->with('success', 'Item FAQ berhasil dihapus.');
    }

    /**
     * Update geography, contact info, and Google Maps embed/link.
     */
    public function updateGeografis(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kantor' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:100',
            'whatsapp' => 'nullable|string|max:100',
            'email' => 'nullable|string|max:100',
            'jam_layanan' => 'nullable|string|max:150',
            'hari_layanan' => 'nullable|string|max:150',
            'maps_link' => 'nullable|string|max:500',
            'maps_iframe' => 'nullable|string',
        ]);

        $profilData = $this->getProfilLengkapData();

        // Extract src if full <iframe> tag was pasted, and enforce https:// scheme
        $mapsIframe = trim((string) ($validated['maps_iframe'] ?? ''));
        if (preg_match('/src=["\']([^"\']+)["\']/i', $mapsIframe, $matches)) {
            $mapsIframe = trim($matches[1]);
        }
        if ($mapsIframe !== '' && (filter_var($mapsIframe, FILTER_VALIDATE_URL) === false || strtolower((string) parse_url($mapsIframe, PHP_URL_SCHEME)) !== 'https')) {
            return redirect()->back()->withErrors(['maps_iframe' => 'URL embed peta harus menggunakan protokol https:// yang valid.'])->withInput();
        }

        $mapsLink = trim((string) ($validated['maps_link'] ?? ''));
        if ($mapsLink !== '' && (filter_var($mapsLink, FILTER_VALIDATE_URL) === false || strtolower((string) parse_url($mapsLink, PHP_URL_SCHEME)) !== 'https')) {
            return redirect()->back()->withErrors(['maps_link' => 'Tautan peta harus menggunakan protokol https:// yang valid.'])->withInput();
        }

        $profilData['geografis'] = [
            'nama_kantor' => $validated['nama_kantor'],
            'alamat' => $validated['alamat'],
            'telepon' => $validated['telepon'] ?? '',
            'whatsapp' => $validated['whatsapp'] ?? '',
            'email' => $validated['email'] ?? '',
            'jam_layanan' => $validated['jam_layanan'] ?? 'Senin s.d. Jumat: 07.30 - 16.00 WITA',
            'hari_layanan' => $validated['hari_layanan'] ?? 'Senin s.d. Jumat',
            'maps_link' => $mapsLink,
            'maps_iframe' => $mapsIframe,
        ];

        $this->saveProfilLengkapData($profilData);

        // Sync to database
        $pk = ProfilKelurahan::first();
        if ($pk) {
            $kontakText = trim(($validated['telepon'] ?? '') . ' / ' . ($validated['whatsapp'] ? 'WA: ' . $validated['whatsapp'] . ' / ' : '') . ($validated['email'] ?? ''), ' /');
            $pk->update([
                'nama_kelurahan' => $validated['nama_kantor'],
                'alamat' => $validated['alamat'],
                'kontak' => $kontakText,
            ]);
        }

        return redirect()->back()->with('success', 'Informasi kantor, kontak resmi, jam operasional, dan Google Maps berhasil diperbarui.');
    }

    /**
     * Store new staff in the organization structure.
     */
    public function storeStaf(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'unit' => 'required|string',
            'nama' => 'required|string|max:150',
            'role' => 'nullable|string|max:150',
            'nip' => 'nullable|string|max:150',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
        ]);

        $photoUrl = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('staf', 'public');
            $photoUrl = '/storage/' . $path;
        } else {
            $initials = urlencode($validated['nama']);
            $photoUrl = "https://ui-avatars.com/api/?name={$initials}&background=165B33&color=fff&size=128";
        }

        $struktur = $this->getStrukturData();
        $newId = 'st_' . Str::slug($validated['unit']) . '_' . time();

        $newStaff = [
            'id' => $newId,
            'name' => strtoupper($validated['nama']),
            'role' => $validated['role'] ?: 'Staff Kelurahan',
            'nip' => $validated['nip'] ?? '',
            'photo' => $photoUrl,
        ];

        $unit = $validated['unit'];

        if ($unit === 'seklur') {
            $struktur['sekretariat']['staff'][] = $newStaff;
        } elseif (str_starts_with($unit, 'seksi_')) {
            foreach ($struktur['seksi'] as &$seksi) {
                if ($seksi['id'] === $unit) {
                    $seksi['staff'][] = $newStaff;
                    break;
                }
            }
        } elseif (str_starts_with($unit, 'lingk_')) {
            foreach ($struktur['lingkungan'] as &$lingk) {
                if ($lingk['id'] === $unit) {
                    $rtCount = count($lingk['rts'] ?? []) + 1;
                    $lingk['rts'][] = [
                        'id' => $newId,
                        'no' => $validated['role'] ?: sprintf('RT %02d', $rtCount),
                        'name' => strtoupper($validated['nama']),
                        'nip' => $validated['nip'] ?? '',
                        'photo' => $photoUrl,
                    ];
                    break;
                }
            }
        }

        $this->saveStrukturData($struktur);

        return redirect()->back()->with('success', "Staf baru {$validated['nama']} berhasil ditambahkan ke dalam struktur organisasi.");
    }

    /**
     * Delete a staff member from the organization structure.
     */
    public function deleteStaf(Request $request, string $id): RedirectResponse
    {
        $struktur = $this->getStrukturData();
        $deleted = false;

        // Check sekretariat staff
        if (isset($struktur['sekretariat']['staff'])) {
            foreach ($struktur['sekretariat']['staff'] as $k => $st) {
                if (($st['id'] ?? '') === $id || ($st['name'] ?? '') === $id) {
                    unset($struktur['sekretariat']['staff'][$k]);
                    $struktur['sekretariat']['staff'] = array_values($struktur['sekretariat']['staff']);
                    $deleted = true;
                    break;
                }
            }
        }

        // Check seksi staff
        if (! $deleted && isset($struktur['seksi'])) {
            foreach ($struktur['seksi'] as &$seksi) {
                if (isset($seksi['staff'])) {
                    foreach ($seksi['staff'] as $k => $st) {
                        if (($st['id'] ?? '') === $id || ($st['name'] ?? '') === $id) {
                            unset($seksi['staff'][$k]);
                            $seksi['staff'] = array_values($seksi['staff']);
                            $deleted = true;
                            break 2;
                        }
                    }
                }
            }
        }

        // Check lingkungan rts
        if (! $deleted && isset($struktur['lingkungan'])) {
            foreach ($struktur['lingkungan'] as &$lingk) {
                if (isset($lingk['rts'])) {
                    foreach ($lingk['rts'] as $k => $rt) {
                        if (($rt['id'] ?? '') === $id || ($rt['name'] ?? '') === $id) {
                            unset($lingk['rts'][$k]);
                            $lingk['rts'] = array_values($lingk['rts']);
                            $deleted = true;
                            break 2;
                        }
                    }
                }
            }
        }

        $this->saveStrukturData($struktur);

        return redirect()->back()->with('success', 'Staf berhasil dihapus dari struktur organisasi.');
    }

    /**
     * Update leadership / head officer in organization structure.
     */
    public function updatePejabat(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'posisi' => 'required|string',
            'nama' => 'required|string|max:150',
            'nip' => 'nullable|string|max:150',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
        ]);

        $struktur = $this->getStrukturData();
        $posisi = $validated['posisi'];

        $photoUrl = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('pejabat', 'public');
            $photoUrl = '/storage/' . $path;
        }

        if ($posisi === 'lurah') {
            $struktur['lurah']['name'] = strtoupper($validated['nama']);
            if (! empty($validated['nip'])) {
                $struktur['lurah']['nip'] = $validated['nip'];
            }
            if ($photoUrl) {
                $struktur['lurah']['photo'] = $photoUrl;
            }
        } elseif ($posisi === 'seklur') {
            $struktur['sekretariat']['seklur']['name'] = strtoupper($validated['nama']);
            if (! empty($validated['nip'])) {
                $struktur['sekretariat']['seklur']['nip'] = $validated['nip'];
            }
            if ($photoUrl) {
                $struktur['sekretariat']['seklur']['photo'] = $photoUrl;
            }
        } elseif ($posisi === 'operator') {
            $struktur['sekretariat']['operator']['name'] = strtoupper($validated['nama']);
            if (! empty($validated['nip'])) {
                $struktur['sekretariat']['operator']['role'] = $validated['nip'];
            }
            if ($photoUrl) {
                $struktur['sekretariat']['operator']['photo'] = $photoUrl;
            }
        } elseif (str_starts_with($posisi, 'seksi_')) {
            foreach ($struktur['seksi'] as &$seksi) {
                if ($seksi['id'] === $posisi) {
                    $seksi['kasi']['name'] = strtoupper($validated['nama']);
                    if ($photoUrl) {
                        $seksi['kasi']['photo'] = $photoUrl;
                    }
                    break;
                }
            }
        } elseif (str_starts_with($posisi, 'kaling_')) {
            $lingkId = str_replace('kaling_', 'lingk_', $posisi);
            foreach ($struktur['lingkungan'] as &$lingk) {
                if ($lingk['id'] === $lingkId) {
                    $lingk['kaling']['name'] = strtoupper($validated['nama']);
                    if ($photoUrl) {
                        $lingk['kaling']['photo'] = $photoUrl;
                    }
                    break;
                }
            }
        }

        $this->saveStrukturData($struktur);

        return redirect()->back()->with('success', 'Data pejabat berhasil diperbarui.');
    }

    /**
     * Update any staff or RT member in the organization structure.
     */
    public function updateStaf(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'staf_id' => 'required|string',
            'nama' => 'required|string|max:150',
            'role' => 'nullable|string|max:150',
            'nip' => 'nullable|string|max:150',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
            'cropped_photo_data' => 'nullable|string',
            'remove_photo' => 'nullable|boolean',
        ]);

        $struktur = $this->getStrukturData();
        $saved = $this->applySingleStafUpdate(
            $struktur,
            $validated,
            $request->file('photo'),
            $request->boolean('remove_photo')
        );
        $this->saveStrukturData($struktur);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Data staf / perangkat {$validated['nama']} berhasil diperbarui.",
                'staf' => $saved,
            ]);
        }

        return redirect()->route('admin.profil', ['tab' => 'tab-struktur'])
            ->with('success', "Data staf / perangkat {$validated['nama']} berhasil diperbarui.");
    }

    /**
     * Batch-update multiple staff or RT members in the organization structure at once.
     */
    public function updateStafBatch(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.staf_id' => 'required|string',
            'items.*.nama' => 'required|string|max:150',
            'items.*.role' => 'nullable|string|max:150',
            'items.*.nip' => 'nullable|string|max:150',
            'items.*.photo' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
            'items.*.cropped_photo_data' => 'nullable|string',
            'items.*.remove_photo' => 'nullable|boolean',
        ]);

        $struktur = $this->getStrukturData();
        $savedItems = [];

        foreach ($validated['items'] as $idx => $item) {
            $removeFlag = filter_var($item['remove_photo'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $savedItems[] = $this->applySingleStafUpdate(
                $struktur,
                $item,
                $request->file("items.{$idx}.photo"),
                $removeFlag
            );
        }

        $this->saveStrukturData($struktur);
        $count = count($savedItems);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Semua perubahan ({$count} data) berhasil disimpan.",
                'items' => $savedItems,
            ]);
        }

        return redirect()->route('admin.profil', ['tab' => 'tab-struktur'])
            ->with('success', "Semua perubahan ({$count} data) berhasil disimpan.");
    }

    /**
     * Apply a single staff/RT update to the structure array.
     *
     * @param  array<string, mixed>  $struktur
     * @param  array<string, mixed>  $validated
     * @return array<string, string>
     */
    private function applySingleStafUpdate(
        array &$struktur,
        array $validated,
        ?\Illuminate\Http\UploadedFile $photoFile = null,
        bool $removePhoto = false
    ): array {
        $stafId = (string) $validated['staf_id'];
        $photoUrl = null;
        $croppedData = $validated['cropped_photo_data'] ?? '';

        if (! $removePhoto && is_string($croppedData) && preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/', $croppedData, $matches)) {
            $binary = base64_decode($matches[2], true);
            if ($binary !== false && strlen($binary) <= 3145728) {
                $ext = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
                $cropPath = 'staf/staf_crop_' . Str::random(12) . '.' . $ext;
                Storage::disk('public')->put($cropPath, $binary);
                $photoUrl = '/storage/' . $cropPath;
                $removePhoto = false;
            }
        } elseif ($photoFile !== null) {
            $path = $photoFile->store('staf', 'public');
            $photoUrl = '/storage/' . $path;
            $removePhoto = false;
        }

        $applyPhotoUpdate = static function (array &$target) use ($photoUrl, $removePhoto): void {
            if ($photoUrl !== null) {
                $target['photo'] = $photoUrl;
            } elseif ($removePhoto) {
                $oldPhoto = (string) ($target['photo'] ?? '');
                if (str_starts_with($oldPhoto, '/storage/staf/')) {
                    Storage::disk('public')->delete(substr($oldPhoto, strlen('/storage/')));
                }
                $target['photo'] = '';
            }
        };

        $nipProvided = array_key_exists('nip', $validated);
        $nipValue = trim((string) ($validated['nip'] ?? ''));
        $updated = false;
        $savedPhoto = $photoUrl ?? ($removePhoto ? '' : '');

        if ($stafId === 'lurah') {
            $struktur['lurah']['name'] = strtoupper($validated['nama']);
            if ($nipProvided) {
                $struktur['lurah']['nip'] = $nipValue;
            }
            if (! empty($validated['role'])) {
                $struktur['lurah']['title'] = strtoupper($validated['role']);
            }
            $applyPhotoUpdate($struktur['lurah']);
            $savedPhoto = (string) ($struktur['lurah']['photo'] ?? '');
            $updated = true;
        }

        if (! $updated && $stafId === 'seklur') {
            $struktur['sekretariat']['seklur']['name'] = strtoupper($validated['nama']);
            if ($nipProvided) {
                $struktur['sekretariat']['seklur']['nip'] = $nipValue;
            }
            if (! empty($validated['role'])) {
                $struktur['sekretariat']['seklur']['title'] = strtoupper($validated['role']);
            }
            $applyPhotoUpdate($struktur['sekretariat']['seklur']);
            $savedPhoto = (string) ($struktur['sekretariat']['seklur']['photo'] ?? '');
            $updated = true;
        }

        if (! $updated && $stafId === 'op_seklur') {
            $struktur['sekretariat']['operator']['name'] = strtoupper($validated['nama']);
            if (! empty($validated['role'])) {
                $struktur['sekretariat']['operator']['role'] = $validated['role'];
            }
            if ($nipProvided) {
                $struktur['sekretariat']['operator']['nip'] = $nipValue;
            }
            $applyPhotoUpdate($struktur['sekretariat']['operator']);
            $savedPhoto = (string) ($struktur['sekretariat']['operator']['photo'] ?? '');
            $updated = true;
        }

        if (! $updated && isset($struktur['sekretariat']['staff'])) {
            foreach ($struktur['sekretariat']['staff'] as &$st) {
                if (($st['id'] ?? '') === $stafId || ($st['name'] ?? '') === $stafId) {
                    $st['name'] = strtoupper($validated['nama']);
                    if (! empty($validated['role'])) {
                        $st['role'] = $validated['role'];
                    }
                    if ($nipProvided) {
                        $st['nip'] = $nipValue;
                    }
                    $applyPhotoUpdate($st);
                    $savedPhoto = (string) ($st['photo'] ?? '');
                    $updated = true;
                    break;
                }
            }
        }

        if (! $updated && isset($struktur['seksi'])) {
            foreach ($struktur['seksi'] as &$seksi) {
                if ($seksi['id'] === $stafId) {
                    $seksi['kasi']['name'] = strtoupper($validated['nama']);
                    if ($nipProvided) {
                        $seksi['kasi']['nip'] = $nipValue;
                    }
                    if (! empty($validated['role'])) {
                        $seksi['title'] = strtoupper($validated['role']);
                    }
                    $applyPhotoUpdate($seksi['kasi']);
                    $savedPhoto = (string) ($seksi['kasi']['photo'] ?? '');
                    $updated = true;
                    break;
                }
                if (isset($seksi['staff'])) {
                    foreach ($seksi['staff'] as &$st) {
                        if (($st['id'] ?? '') === $stafId || ($st['name'] ?? '') === $stafId) {
                            $st['name'] = strtoupper($validated['nama']);
                            if (! empty($validated['role'])) {
                                $st['role'] = $validated['role'];
                            }
                            if ($nipProvided) {
                                $st['nip'] = $nipValue;
                            }
                            $applyPhotoUpdate($st);
                            $savedPhoto = (string) ($st['photo'] ?? '');
                            $updated = true;
                            break 2;
                        }
                    }
                }
            }
        }

        if (! $updated && isset($struktur['lingkungan'])) {
            foreach ($struktur['lingkungan'] as &$lingk) {
                if ($lingk['id'] === $stafId || ('kaling_' . $lingk['id']) === $stafId) {
                    $lingk['kaling']['name'] = strtoupper($validated['nama']);
                    if ($nipProvided) {
                        $lingk['kaling']['nip'] = $nipValue;
                    }
                    if (! empty($validated['role'])) {
                        $lingk['title'] = strtoupper($validated['role']);
                    }
                    $applyPhotoUpdate($lingk['kaling']);
                    $savedPhoto = (string) ($lingk['kaling']['photo'] ?? '');
                    $updated = true;
                    break;
                }
                if (isset($lingk['rts'])) {
                    foreach ($lingk['rts'] as &$rt) {
                        if (($rt['id'] ?? '') === $stafId || ($rt['name'] ?? '') === $stafId) {
                            $rt['name'] = strtoupper($validated['nama']);
                            if (! empty($validated['role'])) {
                                $rt['no'] = $validated['role'];
                            }
                            if ($nipProvided) {
                                $rt['nip'] = $nipValue;
                            }
                            $applyPhotoUpdate($rt);
                            $savedPhoto = (string) ($rt['photo'] ?? '');
                            $updated = true;
                            break 2;
                        }
                    }
                }
            }
        }

        return [
            'id' => $stafId,
            'nama' => strtoupper($validated['nama']),
            'nip' => $nipValue,
            'role' => (string) ($validated['role'] ?? ''),
            'photo' => $savedPhoto,
        ];
    }

    /**
     * Update digital signature for an official (e.g. Kasi Tapem).
     */
    public function updateSignature(Request $request): JsonResponse
    {
        if (! Auth::check() || Auth::user()?->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'target' => 'required|string|max:100',
            'signature_data' => 'required|string|max:1500000',
        ]);

        $struktur = $this->getStrukturData();
        $target = $validated['target'];
        $dataUrl = $validated['signature_data'];

        if (! preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,/i', $dataUrl)) {
            return response()->json(['success' => false, 'message' => 'Format gambar tanda tangan tidak valid.'], 422);
        }

        $encoded = substr($dataUrl, strpos($dataUrl, ',') + 1);
        $image = base64_decode($encoded, true);

        if ($image === false || $image === '') {
            return response()->json(['success' => false, 'message' => 'Gagal membaca data gambar tanda tangan.'], 422);
        }

        $imageInfo = @getimagesizefromstring($image);
        if ($imageInfo === false || ! in_array($imageInfo['mime'] ?? '', ['image/png', 'image/jpeg', 'image/webp'], true)) {
            return response()->json(['success' => false, 'message' => 'Konten berkas tanda tangan bukan gambar yang valid.'], 422);
        }

        $fileName = 'ttd_' . Str::slug($target) . '_' . time() . '.png';
        Storage::disk('public')->put('ttd/' . $fileName, $image);
        $signatureUrl = '/storage/ttd/' . $fileName;

        if ($target === 'seksi_tapem' || $target === 'tapem') {
            if (isset($struktur['seksi'][0])) {
                $struktur['seksi'][0]['kasi']['signature'] = $signatureUrl;
            }
        } elseif ($target === 'lurah') {
            $struktur['lurah']['signature'] = $signatureUrl;
            $profilData = $this->getProfilLengkapData();
            $profilData['sambutan']['signature'] = $signatureUrl;
            $this->saveProfilLengkapData($profilData);
        } elseif ($target === 'seklur') {
            $struktur['sekretariat']['seklur']['signature'] = $signatureUrl;
        } else {
            foreach ($struktur['seksi'] as &$seksi) {
                if (($seksi['id'] ?? '') === $target) {
                    $seksi['kasi']['signature'] = $signatureUrl;
                    break;
                }
            }
        }

        $this->saveStrukturData($struktur);

        return response()->json([
            'success' => true,
            'message' => 'Tanda tangan digital berhasil disimpan.',
            'url' => $signatureUrl,
        ]);
    }

    /**
     * Get or initialize full profile information (Sambutan, Visi Misi, FAQ, Geografis).
     */
    public function getProfilLengkapData(): array
    {
        $default = $this->getDefaultProfilLengkapData();
        $path = storage_path('app/profil_lengkap.json');
        if (file_exists($path)) {
            $decoded = json_decode(file_get_contents($path), true);
            if (is_array($decoded) && isset($decoded['sambutan'])) {
                $merged = array_replace_recursive($default, $decoded);
                // Pisahkan otomatis jika sebelumnya NIP dan Jabatan masih menyatu atau berisi teks nama alamat/jabatan
                if (isset($merged['sambutan']['nip'])) {
                    if (str_contains($merged['sambutan']['nip'], '/')) {
                        $parts = explode('/', $merged['sambutan']['nip'], 2);
                        $merged['sambutan']['nip'] = trim($parts[0]);
                        if (empty($merged['sambutan']['jabatan']) || $merged['sambutan']['jabatan'] === 'Kepala Kelurahan Palanro, Kec. Mallusetasi') {
                            $merged['sambutan']['jabatan'] = trim($parts[1]);
                        }
                    } elseif (str_contains($merged['sambutan']['nip'], 'Kelurahan') || str_contains($merged['sambutan']['nip'], 'Mallusetasi')) {
                        $merged['sambutan']['nip'] = '197707242006041015';
                    }
                }
                return $merged;
            }
        }

        $this->saveProfilLengkapData($default);

        return $default;
    }

    /**
     * Save full profile information into storage.
     */
    public function saveProfilLengkapData(array $data): void
    {
        $dir = storage_path('app');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents(storage_path('app/profil_lengkap.json'), json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Get default initial full profile payload.
     */
    public function getDefaultProfilLengkapData(): array
    {
        return [
            'hero' => [
                'badge' => 'Profil Resmi Pemerintah Kelurahan',
                'judul' => 'Mengenal Kelurahan Palanro & Tata Kelola Pelayanan',
                'sub_judul' => 'Pusat pemerintahan Kecamatan Mallusetasi, Kabupaten Barru. Berkomitmen menghadirkan birokrasi yang melayani, transparan, terpadu, dan berorientasi pada kemaslahatan masyarakat.',
            ],
            'sambutan' => [
                'nama' => 'Khaerul Ihwan, S.Kom., M.AP.',
                'nip' => '197707242006041015',
                'jabatan' => 'Kepala Kelurahan Palanro, Kec. Mallusetasi',
                'foto' => '/images/lurah.jpg',
                'badge' => 'Amanat Pimpinan Wilayah',
                'judul' => 'Melayani dengan Ketulusan, Memajukan Palanro Bersama Warga',
                'sub_judul' => 'Komitmen integritas birokrasi, transformasi persuratan mandiri bebas calo, dan kebersamaan membangun 4 Lingkungan Kelurahan Palanro.',
                'falsafah_label' => 'Falsafah Bugis Barru',
                'falsafah_teks' => '"Mali siparappe, rebba sipatokkong, malilu sipakainge"',
                'falsafah_arti' => '(Hanyut saling mengait, rebah saling menegakkan, khilaf saling mengingatkan)',
                'teks' => "Assalamu’alaikum Warahmatullahi Wabarakatuh, Salam Sejahtera, dan Tabe’ Tapada Salama’ untuk seluruh warga masyarakat Kelurahan Palanro yang kami muliakan.\n\nPuji dan syukur senantiasa kita panjatkan ke hadirat Allah SWT, Tuhan Yang Maha Esa. Atas limpahan rahmat dan karunia-Nya, kita terus diberi kekuatan dan kesehatan dalam mengabdi dan membangun Kelurahan Palanro, gerbang kebanggaan di pesisir Kecamatan Mallusetasi, Kabupaten Barru.\n\nKelurahan Palanro memiliki anugerah luar biasa—terbentang dari ketangguhan para nelayan pesisir Selat Makassar, geliat denyut ekonomi pasar sentral dan para pelaku UMKM, hingga persaudaraan erat yang terjalin di empat lingkungan kita: Palanro Utara, Palanro Selatan, Pekkae, dan Madello.\n\nDi era keterbukaan dan kemajuan teknologi saat ini, kami bertekad merombak paradigma lama birokrasi. Pelayanan publik tidak boleh lagi lambat, berbelit-belit, apalagi membebani masyarakat. Melalui portal mandiri resmi ini, warga dapat mengurus administrasi persuratan kapan saja tanpa calo, memantau transparansi tindak lanjut aduan, dan mengakses informasi pembangunan dengan mudah dan terbuka.\n\nKami senantiasa memegang teguh falsafah luhur leluhur tanah Bugis Barru: \"Mali siparappe, rebba sipatokkong, malilu sipakainge\" (jika hanyut saling mengaitkan, jika rebah saling menegakkan, dan jika khilaf saling mengingatkan), serta nilai luhur \"Sipakatau, Sipakalebbi, Sipakainge\". Kemajuan Palanro bukanlah hasil kerja seorang lurah semata, melainkan buah dari sinergi, ketulusan gotong royong, dan kepedulian seluruh elemen masyarakat.\n\nPintu kantor kami, saluran aduan kami, dan hati kami senantiasa terbuka menerima saran yang membangun. Seluruh layanan administrasi di Kelurahan Palanro adalah 100% Bebas Biaya (Gratis) dan bersih dari pungutan liar. Mari bersama kita wujudkan Palanro yang maju, tertib, sejahtera, dan bermartabat.\n\nWassalamu’alaikum Warahmatullahi Wabarakatuh.",
                'stat_mode' => 'auto',
                'stat_penduduk' => '5.420+ Jiwa',
                'stat_penduduk_sub' => 'Total Penduduk Terdata',
                'stat_kk' => '1.385+ KK',
                'stat_kk_sub' => 'Kepala Keluarga Terdaftar',
                'stat_luas' => '8,45 km²',
                'stat_luas_sub' => 'Luas Wilayah Administratif',
                'stat_lingkungan' => '4 Lingkungan / 16 RT',
                'stat_lingkungan_sub' => 'Palanro Utara, Selatan, Pekkae, Madello',
                'stat_fasilitas' => '12 Sarana Ibadah & 8 Posyandu',
                'stat_fasilitas_sub' => 'Fasilitas Sosial Kemasyarakatan',
                'stat_badge_1_judul' => '5.420+ Jiwa',
                'stat_badge_1_sub' => 'Total Penduduk Terdata',
                'stat_badge_2_judul' => '4 Lingkungan / 16 RT',
                'stat_badge_2_sub' => '8,45 km² Luas Wilayah',
            ],
            'visi_misi' => [
                'visi' => 'MEWUJUDKAN KELURAHAN PALANRO YANG MAJU, SEJAHTERA, MANDIRI, BERDAYA SAING MENUJU KUALITAS PELAYANAN PRIMA, YANG BERLANDASKAN NILAI-NILAI KEAGAMAAN',
                'sub_visi' => 'Indikator Visi: Maju, Sejahtera, Mandiri, Berdaya Saing, Berkualitas, dan Berlandaskan Nilai-Nilai Keagamaan.',
                'misi' => [
                    [
                        'id' => 1,
                        'judul' => 'Pemerintahan Kelurahan yang Baik',
                        'deskripsi' => 'Mewujudkan pemerintahan kelurahan yang baik.',
                        'icon' => 'fa-solid fa-landmark',
                    ],
                    [
                        'id' => 2,
                        'judul' => 'Pemberdayaan Sumber Daya Lokal',
                        'deskripsi' => 'Memberdayakan potensi kelurahan berbasis sumber daya lokal.',
                        'icon' => 'fa-solid fa-seedling',
                    ],
                    [
                        'id' => 3,
                        'judul' => 'Sarana dan Prasarana Wilayah',
                        'deskripsi' => 'Mewujudkan sarana dan prasarana wilayah kelurahan.',
                        'icon' => 'fa-solid fa-road',
                    ],
                    [
                        'id' => 4,
                        'judul' => 'Kualitas SDM & Motivasi Kerja',
                        'deskripsi' => 'Meningkatkan kualitas SDM dan motivasi kerja aparat kelurahan.',
                        'icon' => 'fa-solid fa-users-gear',
                    ],
                    [
                        'id' => 5,
                        'judul' => 'Kualitas Pelayanan Masyarakat',
                        'deskripsi' => 'Meningkatkan manajemen peningkatan kualitas pelayanan masyarakat.',
                        'icon' => 'fa-solid fa-hand-holding-heart',
                    ],
                    [
                        'id' => 6,
                        'judul' => 'Nilai-Nilai Keagamaan',
                        'deskripsi' => 'Meningkatkan kualitas nilai-nilai keagamaan.',
                        'icon' => 'fa-solid fa-mosque',
                    ],
                ],
            ],
            'faq' => [
                [
                    'id' => 1,
                    'tanya' => 'Bagaimana cara mengajukan surat keterangan (SKU, Domisili, dll.) secara online?',
                    'jawab' => 'Warga dapat mendaftar atau masuk ke akun melalui tombol "Masuk" atau "Daftar Warga" di menu atas. Setelah masuk, pilih menu Layanan Surat, tentukan jenis surat yang dibutuhkan, lengkapi formulir biodata, dan unggah berkas pendukung (KTP/KK). Notifikasi verifikasi akan diperbarui secara transparan di dashboard Anda.',
                    'icon' => 'fa-solid fa-file-invoice',
                ],
                [
                    'id' => 2,
                    'tanya' => 'Apakah pembuatan surat atau pengaduan warga dipungut biaya?',
                    'jawab' => '100% Bebas Biaya (Gratis). Seluruh pengurusan dokumen administrasi kependudukan dan penyampaian aduan masyarakat di Kelurahan Palanro tidak dikenakan biaya apa pun. Kami menolak segala bentuk gratifikasi maupun pungutan liar (pungli).',
                    'icon' => 'fa-solid fa-hand-holding-dollar',
                ],
                [
                    'id' => 3,
                    'tanya' => 'Berapa lama estimasi waktu verifikasi surat hingga selesai diterbitkan?',
                    'jawab' => 'Jika berkas persyaratan yang diunggah sudah lengkap dan sesuai, estimasi verifikasi hingga surat ditandatangani adalah maksimal 1x24 jam kerja (Senin s.d. Jumat).',
                    'icon' => 'fa-solid fa-stopwatch',
                ],
                [
                    'id' => 4,
                    'tanya' => 'Kapan jam operasional kantor kelurahan untuk layanan tatap muka?',
                    'jawab' => 'Kantor Kelurahan Palanro buka pada hari Senin sampai Jumat, pukul 07.30 s.d. 16.00 WITA (Istirahat: 12.00 - 12.40 WITA, Jumat: 12.00 - 13.00 WITA). Hari Sabtu, Minggu, dan Libur Nasional kantor tutup, namun permohonan daring melalui website ini tetap dapat dikirimkan 24 jam.',
                    'icon' => 'fa-solid fa-clock',
                ],
                [
                    'id' => 5,
                    'tanya' => 'Bagaimana jika saya ingin melaporkan keluhan lingkungan yang butuh penanganan segera?',
                    'jawab' => 'Gunakan fitur Pengaduan Warga Online dengan melampirkan foto kendala serta lokasi detail. Anda juga dapat menghubungi layanan darurat WhatsApp posko siaga kelurahan melalui tombol kontak yang tersedia di footer halaman.',
                    'icon' => 'fa-solid fa-bullhorn',
                ],
                [
                    'id' => 6,
                    'tanya' => 'Apakah surat keterangan yang sudah jadi dapat diunduh langsung?',
                    'jawab' => 'Ya. Surat keterangan yang telah diverifikasi dan disetujui oleh Kepala Kelurahan akan diterbitkan dalam format PDF resmi dengan tanda tangan serta stempel digital yang dapat Anda unduh dan cetak secara mandiri, atau dapat diambil langsung lembar aslinya di loket kelurahan bila diperlukan stempel basah.',
                    'icon' => 'fa-solid fa-print',
                ],
            ],
            'geografis' => [
                'nama_kantor' => 'Kantor Kelurahan Palanro',
                'alamat' => 'Jl. Veteran No. 01, Palanro, Kec. Mallusetasi, Kab. Barru, Sulawesi Selatan 90753',
                'telepon' => '(0427) 123456',
                'email' => 'kelurahanpalanro@barrukab.go.id',
                'jam_layanan' => 'Senin s.d. Jumat: 07.30 - 16.00 WITA',
                'maps_link' => 'https://maps.google.com/?q=Kantor+Kelurahan+Palanro+Mallusetasi+Barru',
                'maps_iframe' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15909.28424213708!2d119.6105!3d-4.2865!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d95b58327a3c30f%3A0x6b1b4b9b7e73e04!2sPalanro%2C%20Mallusetasi%2C%20Barru%20Regency%2C%20South%20Sulawesi!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid',
            ],
            'wilayah' => [
                'judul' => 'Karakteristik & Potensi 4 Lingkungan Kelurahan Palanro',
                'deskripsi' => 'Setiap lingkungan di Palanro memiliki keunikan sosial, letak geografis, serta kontribusi penting bagi pergerakan kemajuan wilayah.',
                'lingkungan_1_nama' => 'Lingkungan Palanro Utara',
                'lingkungan_1_sub' => 'Pesisir & Sentra Nelayan Selat Makassar',
                'lingkungan_1_deskripsi' => 'Kawasan bahari tangguh dengan dermaga perahu nelayan, budidaya tambak, serta aktivitas perikanan laut yang menopang kedaulatan pangan bahari Barru.',
                'lingkungan_2_nama' => 'Lingkungan Palanro Selatan',
                'lingkungan_2_sub' => 'Jantung Perdagangan & Pasar Sentral',
                'lingkungan_2_deskripsi' => 'Denyut perekonomian utama yang dihuni oleh para pelaku UMKM, pedagang pasar tradisional Palanro, deretan pertokoan, serta perputaran komersial kecamatan.',
                'lingkungan_3_nama' => 'Lingkungan Pekkae',
                'lingkungan_3_sub' => 'Koridor Mobilitas & Poros Trans-Sulawesi',
                'lingkungan_3_deskripsi' => 'Simpul transit transportasi antar-kabupaten, sentra layanan pendidikan, fasilitas rumah ibadah, serta keterhubungan cepat menuju pusat ibu kota kabupaten.',
                'lingkungan_4_nama' => 'Lingkungan Madello',
                'lingkungan_4_sub' => 'Kawasan Hijau, Pertanian & Tambak',
                'lingkungan_4_deskripsi' => 'Membentang hamparan sawah produktif dan tambak ikan air payau, permukiman warga yang rukun, serta menjadi lumbung ketahanan pangan lokal yang asri.',
            ],
            'sejarah' => [
                'judul' => 'Sejarah Kelurahan Palanro',
                'sub_judul' => 'Dari Kelurahan Persiapan (1993) hingga Kelurahan Definitif di Kecamatan Mallusetasi, Kabupaten Barru.',
                'narasi' => "Pada tahun 1993 Kelurahan Palanro mendapat pengakuan secara hukum dari Pemerintah Kabupaten Barru, sebagai Kelurahan yang berdiri sendiri dengan status sebagai KELURAHAN PERSIAPAN PALANRO dan sebagai Lurah pertama adalah MAMMA HUSAIN.\n\nPada tahun 1997 Kelurahan Palanro menjadi Kelurahan yang definitif dan MAMMA HUSAIN masih dipercayakan oleh Pemerintah Kabupaten Barru menjadi Lurah Palanro sampai tahun 1999.\n\nPada tahun 1999 Lurah Palanro MAMMA HUSAIN berakhir masa jabatannya dan digantikan oleh Lurah yang baru yaitu ANDI ACHMAD periode 1999 – 2010; Tahun 2010 Lurah Palanro yang kedua berakhir masa jabatannya dan digantikan oleh S. RIFATULLAH AKIL, S.STP, MM, sampai sekarang.",
            ],
        ];
    }

    /**
     * Reset organization structure back to initial default configuration.
     */
    public function resetStruktur(): RedirectResponse
    {
        $default = $this->getDefaultStrukturData();
        $this->saveStrukturData($default);

        return redirect()->back()->with('success', 'Struktur organisasi berhasil direset ke susunan awal.');
    }

    /**
     * Get or initialize the organizational structure data.
     */
    public function getStrukturData(): array
    {
        $path = storage_path('app/struktur_organisasi.json');
        if (file_exists($path)) {
            $content = file_get_contents($path);
            $decoded = json_decode($content, true);
            if (is_array($decoded) && isset($decoded['lurah'])) {
                return $decoded;
            }
        }

        $default = $this->getDefaultStrukturData();
        $this->saveStrukturData($default);

        return $default;
    }

    /**
     * Save the organizational structure data.
     */
    public function saveStrukturData(array $data): void
    {
        $dir = storage_path('app');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents(storage_path('app/struktur_organisasi.json'), json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Get default subdistrict profile model instance.
     */
    private function getDefaultProfilModel(): ProfilKelurahan
    {
        return new ProfilKelurahan([
            'nama_kelurahan' => 'Kelurahan Palanro',
            'visi_misi' => "VISI:\nMEWUJUDKAN KELURAHAN PALANRO YANG MAJU, SEJAHTERA, MANDIRI, BERDAYA SAING MENUJU KUALITAS PELAYANAN PRIMA, YANG BERLANDASKAN NILAI-NILAI KEAGAMAAN\n\nMISI:\n1. Mewujudkan pemerintahan kelurahan yang baik\n2. Memberdayakan potensi kelurahan berbasis sumber daya lokal\n3. Mewujudkan sarana dan prasarana wilayah kelurahan\n4. Meningkatkan kualitas SDM dan motivasi kerja aparat kelurahan\n5. Meningkatkan manajemen peningkatan kualitas pelayanan masyarakat\n6. Meningkatkan kualitas nilai-nilai keagamaan",
            'sejarah' => 'Kelurahan Palanro adalah pusat pemerintahan Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan yang berada di kawasan pesisir Selat Makassar dan dilintasi jalur strategis Trans-Sulawesi.',
            'alamat' => 'Jl. Veteran No. 01, Palanro, Kec. Mallusetasi, Kab. Barru, Sulawesi Selatan 90753',
            'kontak' => '(0427) 123456 / kelurahanpalanro@barrukab.go.id',
        ]);
    }

    /**
     * Get default organizational structure hierarchy.
     */
    public function getDefaultStrukturData(): array
    {
        return [
            'lurah' => [
                'id' => 'lurah',
                'title' => 'LURAH',
                'name' => 'KHAERUL IHWAN, S.Kom., M.AP',
                'nip' => '197707242006041015',
                'photo' => '/images/lurah.jpg',
                'badge' => 'Pimpinan Wilayah',
            ],
            'sekretariat' => [
                'seklur' => [
                    'id' => 'seklur',
                    'title' => 'SEKRETARIS LURAH',
                    'name' => 'SULFAN, S.Hut',
                    'nip' => 'Sekretaris Kelurahan Palanro',
                    'photo' => '/images/sample/seklur_sulfan.jpg',
                ],
                'staff' => [
                    [
                        'id' => 'st_seklur_1',
                        'name' => 'HERAWATI SYAMSUDDIN, S.Sos',
                        'role' => 'Staff Administrasi Umum',
                        'photo' => '/images/sample/staff_herawati.jpg',
                    ],
                    [
                        'id' => 'st_seklur_2',
                        'name' => 'ANDI MUHAMMAD SINRANG',
                        'role' => 'Staff Pelayanan Publik',
                        'photo' => '/images/sample/staff_sinrang.jpg',
                    ],
                ],
                'operator' => [
                    'id' => 'op_seklur',
                    'title' => 'OPERATOR',
                    'name' => 'SRI PARWATI ABDULLAH, A.Md. Kep',
                    'role' => 'Operator Sistem & Data Kependudukan',
                    'photo' => '/images/sample/operator_sri_parwati.jpg',
                ],
            ],
            'seksi' => [
                [
                    'id' => 'seksi_tapem',
                    'title' => 'KEPALA SEKSI TATA PEMERINTAHAN',
                    'shortTitle' => 'SEKSI PEMERINTAHAN',
                    'kasi' => [
                        'name' => 'SARRAPA, S.Sos',
                        'photo' => '/images/sample/kasi_tapem_sarrapa.jpg',
                        'signature' => '/storage/ttd/ttd_seksi_tapem.png',
                    ],
                    'staff' => [
                        ['id' => 'st_tapem_1', 'name' => 'YUHANISU, S.Sos', 'role' => 'Staff Tata Pemerintahan', 'photo' => '/images/sample/staff_yuhanisu.jpg'],
                        ['id' => 'st_tapem_2', 'name' => 'KASMIN, S.Sos', 'role' => 'Staff Tata Pemerintahan', 'photo' => '/images/sample/staff_kasmin.jpg'],
                        ['id' => 'st_tapem_3', 'name' => 'MIRNASARI USMAN, S.S', 'role' => 'Staff Tata Pemerintahan', 'photo' => '/images/sample/staff_mirnasari.jpg'],
                    ],
                ],
                [
                    'id' => 'seksi_ppm',
                    'title' => 'KEPALA SEKSI PPM',
                    'shortTitle' => 'SEKSI PPM (Pemberdayaan)',
                    'kasi' => [
                        'name' => '(Plt. Kepala Seksi PPM)',
                        'photo' => '/images/sample/kasi_ppm.jpg',
                    ],
                    'staff' => [
                        ['id' => 'st_ppm_1', 'name' => 'HARTINA, S.H', 'role' => 'Staff Pemberdayaan Masyarakat', 'photo' => '/images/sample/staff_hartina.jpg'],
                        ['id' => 'st_ppm_2', 'name' => 'NUR ANNA, S.E', 'role' => 'Staff Pemberdayaan Masyarakat', 'photo' => '/images/sample/staff_nur_anna.jpg'],
                    ],
                ],
                [
                    'id' => 'seksi_trantib',
                    'title' => 'KEPALA SEKSI TRANTIB',
                    'shortTitle' => 'SEKSI KETENTRAMAN & KETERTIBAN',
                    'kasi' => [
                        'name' => '(Plt. Kepala Seksi Trantib)',
                        'photo' => '/images/sample/kasi_trantib.jpg',
                    ],
                    'staff' => [
                        ['id' => 'st_trantib_1', 'name' => 'MUNAWARAH', 'role' => 'Staff Ketentraman & Ketertiban', 'photo' => '/images/sample/staff_munawwarah.jpg'],
                        ['id' => 'st_trantib_2', 'name' => 'NURWAHIDA, S.Km', 'role' => 'Staff Ketentraman & Ketertiban', 'photo' => '/images/sample/staff_nurwahida.jpg'],
                    ],
                ],
            ],
            'lingkungan' => [
                [
                    'id' => 'lingk_utara',
                    'title' => 'KEPALA LINGKUNGAN PALANRO UTARA',
                    'shortTitle' => 'Lingkungan Palanro Utara',
                    'kaling' => [
                        'name' => 'MUHAMMAD IRHAM YAKUB',
                        'photo' => '/images/sample/kaling_irham.jpg',
                    ],
                    'rts' => [
                        ['id' => 'rt_utara_1', 'no' => 'RT 01', 'name' => 'MUH. RUSDI', 'photo' => '/images/sample/rt_rusdi.jpg'],
                        ['id' => 'rt_utara_2', 'no' => 'RT 02', 'name' => 'KASMAWATI', 'photo' => '/images/sample/rt_kasmawati.jpg'],
                        ['id' => 'rt_utara_3', 'no' => 'RT 03', 'name' => 'YUSRIANI', 'photo' => '/images/sample/rt_yusriani.jpg'],
                        ['id' => 'rt_utara_4', 'no' => 'RT 04', 'name' => 'WAHYULLAH RUSTAM', 'photo' => '/images/sample/rt_wahyullah.jpg'],
                    ],
                ],
                [
                    'id' => 'lingk_selatan',
                    'title' => 'KEPALA LINGKUNGAN PALANRO SELATAN',
                    'shortTitle' => 'Lingkungan Palanro Selatan',
                    'kaling' => [
                        'name' => 'RAMLI. P',
                        'photo' => '/images/sample/kaling_ramli.jpg',
                    ],
                    'rts' => [
                        ['id' => 'rt_selatan_1', 'no' => 'RT 01', 'name' => 'SRIANTI', 'photo' => '/images/sample/rt_srianti.jpg'],
                        ['id' => 'rt_selatan_2', 'no' => 'RT 02', 'name' => 'DARMAN ARSYAM', 'photo' => '/images/sample/rt_darman.jpg'],
                        ['id' => 'rt_selatan_3', 'no' => 'RT 03', 'name' => 'MUSHAF', 'photo' => '/images/sample/rt_mushaf.jpg'],
                        ['id' => 'rt_selatan_4', 'no' => 'RT 04', 'name' => 'MATTINGARA', 'photo' => '/images/sample/rt_mattingara.jpg'],
                    ],
                ],
                [
                    'id' => 'lingk_kampungbaru',
                    'title' => 'KEPALA LINGKUNGAN KAMPUNG BARU',
                    'shortTitle' => 'Lingkungan Kampung Baru',
                    'kaling' => [
                        'name' => 'SULTAN BANDE, B.Sc',
                        'photo' => '/images/sample/kaling_sultan.jpg',
                    ],
                    'rts' => [
                        ['id' => 'rt_kb_1', 'no' => 'RT 01', 'name' => 'MUH. NUNG', 'photo' => '/images/sample/rt_nung.jpg'],
                        ['id' => 'rt_kb_2', 'no' => 'RT 02', 'name' => 'RAHMAWATI', 'photo' => '/images/sample/rt_rahmawati.jpg'],
                        ['id' => 'rt_kb_3', 'no' => 'RT 03', 'name' => 'MUAMALAH', 'photo' => '/images/sample/rt_muamalah.jpg'],
                    ],
                ],
                [
                    'id' => 'lingk_pekkae',
                    'title' => 'KEPALA LINGKUNGAN PEKKAE',
                    'shortTitle' => 'Lingkungan Pekkae',
                    'kaling' => [
                        'name' => 'BAHARUDDIN NILA',
                        'photo' => '/images/sample/kaling_baharuddin.jpg',
                    ],
                    'rts' => [
                        ['id' => 'rt_pekkae_1', 'no' => 'RT 01', 'name' => 'ERWIN', 'photo' => '/images/sample/rt_erwin.jpg'],
                        ['id' => 'rt_pekkae_2', 'no' => 'RT 02', 'name' => 'FITRIANI', 'photo' => '/images/sample/rt_fitriani.jpg'],
                        ['id' => 'rt_pekkae_3', 'no' => 'RT 03', 'name' => 'HASNAENI', 'photo' => '/images/sample/rt_hasnaeni.jpg'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Display registered citizens directory with advanced filters and live summary metrics.
     */
    public function warga(Request $request): View
    {
        $query = Warga::with(['user', 'pengaduan', 'pengajuanSurat']);

        // 1. Text Search Filter
        if ($request->filled('q')) {
            $search = trim((string) $request->query('q'));
            $query->where(function ($w) use ($search) {
                $w->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('pekerjaan', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%")
                  ->orWhere('tempat_lahir', 'like', "%{$search}%")
                  ->orWhere('binti', 'like', "%{$search}%")
                  ->orWhere('nama_ayah', 'like', "%{$search}%")
                  ->orWhere('nama_ibu', 'like', "%{$search}%");
            });
        }

        // 2. Gender Filter
        if ($request->filled('jenis_kelamin') && in_array($request->query('jenis_kelamin'), ['Laki-laki', 'Perempuan'], true)) {
            $query->where('jenis_kelamin', $request->query('jenis_kelamin'));
        }

        // 3. Marital Status Filter
        if ($request->filled('status_pernikahan') && in_array($request->query('status_pernikahan'), ['jejaka', 'duda', 'beristri', 'perawan', 'janda'], true)) {
            $query->where('status_pernikahan', $request->query('status_pernikahan'));
        }

        // 4. Religion Filter
        if ($request->filled('agama')) {
            $query->where('agama', $request->query('agama'));
        }

        // 5. User Account Filter
        if ($request->filled('status_akun')) {
            if ($request->query('status_akun') === 'ada') {
                $query->whereNotNull('user_id');
            } elseif ($request->query('status_akun') === 'belum') {
                $query->whereNull('user_id');
            }
        }

        // 6. Verification Status Filter
        if ($request->filled('status_verifikasi') && in_array($request->query('status_verifikasi'), ['belum_lengkap', 'menunggu', 'terverifikasi', 'ditolak'], true)) {
            $query->where('status_verifikasi', $request->query('status_verifikasi'));
        }

        $daftarWarga = $query->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        // Summary counts
        $totalWarga = Warga::count();
        $totalLaki = Warga::where('jenis_kelamin', 'Laki-laki')->count();
        $totalPerempuan = Warga::where('jenis_kelamin', 'Perempuan')->count();
        $totalAkun = Warga::whereNotNull('user_id')->count();
        $pendingVerifikasiCount = Warga::where('status_verifikasi', 'menunggu')->count();

        $pendingSuratCount = PengajuanSurat::where('status', 'menunggu')->count();
        $pendingPengaduanCount = Pengaduan::where('status', 'menunggu')->count();

        return view('admin.warga', [
            'daftarWarga' => $daftarWarga,
            'totalWarga' => $totalWarga,
            'totalLaki' => $totalLaki,
            'totalPerempuan' => $totalPerempuan,
            'totalAkun' => $totalAkun,
            'pendingVerifikasiCount' => $pendingVerifikasiCount,
            'pendingSuratCount' => $pendingSuratCount,
            'pendingPengaduanCount' => $pendingPengaduanCount,
        ]);
    }

    /**
     * Store a newly created citizen in storage with optional user account linkage.
     */
    public function storeWarga(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nik' => 'required|digits:16|unique:warga,nik',
            'nama' => 'required|string|max:150',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'kewarganegaraan' => 'nullable|in:WNI,WNA',
            'pekerjaan' => 'required|string|max:150',
            'binti' => 'nullable|string|max:150',
            'agama' => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu',
            'alamat' => 'required|string|max:500',
            'no_hp' => 'nullable|string|max:20',
            'status_pernikahan' => 'required|in:jejaka,duda,beristri,perawan,janda',
            'nama_istri_suami_terdahulu' => 'nullable|string|max:150',

            // Data Orang Tua - Ayah
            'nama_ayah' => 'nullable|string|max:150',
            'nik_ayah' => 'nullable|digits:16',
            'tempat_lahir_ayah' => 'nullable|string|max:100',
            'tanggal_lahir_ayah' => 'nullable|date',
            'kewarganegaraan_ayah' => 'nullable|in:WNI,WNA',
            'agama_ayah' => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu',
            'pekerjaan_ayah' => 'nullable|string|max:150',
            'alamat_ayah' => 'nullable|string|max:500',

            // Data Orang Tua - Ibu
            'nama_ibu' => 'nullable|string|max:150',
            'nik_ibu' => 'nullable|digits:16',
            'tempat_lahir_ibu' => 'nullable|string|max:100',
            'tanggal_lahir_ibu' => 'nullable|date',
            'kewarganegaraan_ibu' => 'nullable|in:WNI,WNA',
            'agama_ibu' => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu',
            'pekerjaan_ibu' => 'nullable|string|max:150',
            'alamat_ibu' => 'nullable|string|max:500',

            // Berkas Dokumen
            'foto_ktp' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'pas_foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',

            // Akun User Opsional
            'buat_akun' => 'nullable|boolean',
            'email' => 'nullable|email|max:150|unique:users,email',
            'password' => 'nullable|string|min:8',
        ], [
            'nik.required' => 'NIK 16 digit wajib diisi.',
            'nik.digits' => 'NIK harus tepat 16 digit angka.',
            'nik.unique' => 'NIK ini telah terdaftar pada database kependudukan.',
            'nama.required' => 'Nama lengkap warga wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'pekerjaan.required' => 'Pekerjaan wajib diisi.',
            'alamat.required' => 'Alamat domisili wajib diisi.',
            'email.unique' => 'Alamat email ini sudah terdaftar sebagai akun lain.',
        ]);

        $userId = null;
        if ($request->boolean('buat_akun') || !empty($validated['email'])) {
            if (empty($validated['email'])) {
                return redirect()->back()->withInput()->with('error', 'Silakan masukkan alamat email yang valid untuk membuat akun login warga.');
            }
            $userId = 'USR-' . date('Ymd') . '-' . strtoupper(Str::random(6));
            User::create([
                'id_user' => $userId,
                'nama' => strtoupper($validated['nama']),
                'email' => strtolower($validated['email']),
                'password' => Hash::make($validated['password'] ?? 'Palanro123!'),
                'role' => 'warga',
            ]);
        }

        $fotoKtpPath = null;
        if ($request->hasFile('foto_ktp')) {
            $fotoKtpPath = $request->file('foto_ktp')->store('warga/ktp', 'local');
        }

        $pasFotoPath = null;
        if ($request->hasFile('pas_foto')) {
            $pasFotoPath = $request->file('pas_foto')->store('warga/pasfoto', 'local');
        }

        $wargaId = 'WRG-' . $validated['nik'];
        if (Warga::where('id_warga', $wargaId)->exists()) {
            $wargaId = 'WRG-' . $validated['nik'] . '-' . strtoupper(Str::random(4));
        }

        Warga::create([
            'id_warga' => $wargaId,
            'user_id' => $userId,
            'nik' => $validated['nik'],
            'nama' => strtoupper($validated['nama']),
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'kewarganegaraan' => $validated['kewarganegaraan'] ?? 'WNI',
            'pekerjaan' => $validated['pekerjaan'],
            'binti' => $validated['binti'] ?? null,
            'agama' => $validated['agama'],
            'alamat' => $validated['alamat'],
            'no_hp' => $validated['no_hp'] ?? null,
            'status_pernikahan' => $validated['status_pernikahan'],
            'status_verifikasi' => 'terverifikasi',
            'biodata_lengkap_at' => now(),
            'verified_at' => now(),
            'verified_by' => auth()->user()?->id_user,
            'nama_istri_suami_terdahulu' => $validated['nama_istri_suami_terdahulu'] ?? null,

            // Berkas
            'foto_ktp' => $fotoKtpPath,
            'pas_foto' => $pasFotoPath,

            // Ayah
            'nama_ayah' => !empty($validated['nama_ayah']) ? strtoupper($validated['nama_ayah']) : null,
            'nik_ayah' => $validated['nik_ayah'] ?? null,
            'tempat_lahir_ayah' => $validated['tempat_lahir_ayah'] ?? null,
            'tanggal_lahir_ayah' => $validated['tanggal_lahir_ayah'] ?? null,
            'kewarganegaraan_ayah' => $validated['kewarganegaraan_ayah'] ?? 'WNI',
            'agama_ayah' => $validated['agama_ayah'] ?? null,
            'pekerjaan_ayah' => $validated['pekerjaan_ayah'] ?? null,
            'alamat_ayah' => $validated['alamat_ayah'] ?? null,

            // Ibu
            'nama_ibu' => !empty($validated['nama_ibu']) ? strtoupper($validated['nama_ibu']) : null,
            'nik_ibu' => $validated['nik_ibu'] ?? null,
            'tempat_lahir_ibu' => $validated['tempat_lahir_ibu'] ?? null,
            'tanggal_lahir_ibu' => $validated['tanggal_lahir_ibu'] ?? null,
            'kewarganegaraan_ibu' => $validated['kewarganegaraan_ibu'] ?? 'WNI',
            'agama_ibu' => $validated['agama_ibu'] ?? null,
            'pekerjaan_ibu' => $validated['pekerjaan_ibu'] ?? null,
            'alamat_ibu' => $validated['alamat_ibu'] ?? null,
        ]);

        return redirect()->route('admin.warga')->with('success', "Data warga {$validated['nama']} (NIK: {$validated['nik']}) berhasil ditambahkan ke direktori kependudukan.");
    }

    /**
     * Verify (approve) or reject a citizen account/biodata so they can access services.
     */
    public function verifyWarga(Request $request, string $id): RedirectResponse
    {
        $warga = Warga::findOrFail($id);

        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['action'] === 'approve') {
            $warga->update([
                'status_verifikasi' => 'terverifikasi',
                'biodata_lengkap_at' => $warga->biodata_lengkap_at ?? now(),
                'verified_at' => now(),
                'verified_by' => auth()->user()?->id_user,
                'catatan_verifikasi' => null,
            ]);

            $waResult = FonnteService::notifyWargaVerificationStatusUpdated($warga->fresh());
            $waNote = $waResult['success']
                ? ' Notifikasi WhatsApp Fonnte telah dikirim ke warga.'
                : ' (WhatsApp tidak terkirim: ' . ($waResult['error'] ?? 'gagal') . ')';

            return redirect()->route('admin.warga')->with('success', "Akun & NIK warga {$warga->nama} ({$warga->nik}) berhasil diverifikasi (ACC).{$waNote}");
        }

        $warga->update([
            'status_verifikasi' => 'ditolak',
            'verified_at' => null,
            'verified_by' => auth()->user()?->id_user,
            'catatan_verifikasi' => $validated['catatan_verifikasi'] ?? 'Data kependudukan / NIK perlu diperbaiki oleh warga.',
        ]);

        $waResult = FonnteService::notifyWargaVerificationStatusUpdated($warga->fresh());
        $waNote = $waResult['success']
            ? ' Notifikasi WhatsApp Fonnte telah dikirim ke warga.'
            : ' (WhatsApp tidak terkirim: ' . ($waResult['error'] ?? 'gagal') . ')';

        return redirect()->route('admin.warga')->with('warning', "Verifikasi warga {$warga->nama} ({$warga->nik}) ditandai ditolak.{$waNote}");
    }

    /**
     * Update the specified citizen record in storage.
     */
    public function updateWarga(Request $request, string $id): RedirectResponse
    {
        $warga = Warga::findOrFail($id);

        $validated = $request->validate([
            'nik' => 'required|digits:16|unique:warga,nik,' . $warga->id_warga . ',id_warga',
            'nama' => 'required|string|max:150',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'kewarganegaraan' => 'nullable|in:WNI,WNA',
            'pekerjaan' => 'required|string|max:150',
            'binti' => 'nullable|string|max:150',
            'agama' => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu',
            'alamat' => 'required|string|max:500',
            'no_hp' => 'nullable|string|max:20',
            'status_pernikahan' => 'required|in:jejaka,duda,beristri,perawan,janda',
            'nama_istri_suami_terdahulu' => 'nullable|string|max:150',

            // Data Orang Tua - Ayah
            'nama_ayah' => 'nullable|string|max:150',
            'nik_ayah' => 'nullable|digits:16',
            'tempat_lahir_ayah' => 'nullable|string|max:100',
            'tanggal_lahir_ayah' => 'nullable|date',
            'kewarganegaraan_ayah' => 'nullable|in:WNI,WNA',
            'agama_ayah' => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu',
            'pekerjaan_ayah' => 'nullable|string|max:150',
            'alamat_ayah' => 'nullable|string|max:500',

            // Data Orang Tua - Ibu
            'nama_ibu' => 'nullable|string|max:150',
            'nik_ibu' => 'nullable|digits:16',
            'tempat_lahir_ibu' => 'nullable|string|max:100',
            'tanggal_lahir_ibu' => 'nullable|date',
            'kewarganegaraan_ibu' => 'nullable|in:WNI,WNA',
            'agama_ibu' => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Khonghucu',
            'pekerjaan_ibu' => 'nullable|string|max:150',
            'alamat_ibu' => 'nullable|string|max:500',

            // Berkas Dokumen
            'foto_ktp' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'pas_foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ], [
            'nik.required' => 'NIK 16 digit wajib diisi.',
            'nik.digits' => 'NIK harus tepat 16 digit angka.',
            'nik.unique' => 'NIK ini telah digunakan oleh warga lain.',
            'nama.required' => 'Nama lengkap wajib diisi.',
        ]);

        $updateData = [
            'nik' => $validated['nik'],
            'nama' => strtoupper($validated['nama']),
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'kewarganegaraan' => $validated['kewarganegaraan'] ?? 'WNI',
            'pekerjaan' => $validated['pekerjaan'],
            'binti' => $validated['binti'] ?? null,
            'agama' => $validated['agama'],
            'alamat' => $validated['alamat'],
            'no_hp' => $validated['no_hp'] ?? null,
            'status_pernikahan' => $validated['status_pernikahan'],
            'status_verifikasi' => 'terverifikasi',
            'biodata_lengkap_at' => now(),
            'verified_at' => now(),
            'verified_by' => auth()->user()?->id_user,
            'nama_istri_suami_terdahulu' => $validated['nama_istri_suami_terdahulu'] ?? null,

            // Ayah
            'nama_ayah' => !empty($validated['nama_ayah']) ? strtoupper($validated['nama_ayah']) : null,
            'nik_ayah' => $validated['nik_ayah'] ?? null,
            'tempat_lahir_ayah' => $validated['tempat_lahir_ayah'] ?? null,
            'tanggal_lahir_ayah' => $validated['tanggal_lahir_ayah'] ?? null,
            'kewarganegaraan_ayah' => $validated['kewarganegaraan_ayah'] ?? 'WNI',
            'agama_ayah' => $validated['agama_ayah'] ?? null,
            'pekerjaan_ayah' => $validated['pekerjaan_ayah'] ?? null,
            'alamat_ayah' => $validated['alamat_ayah'] ?? null,

            // Ibu
            'nama_ibu' => !empty($validated['nama_ibu']) ? strtoupper($validated['nama_ibu']) : null,
            'nik_ibu' => $validated['nik_ibu'] ?? null,
            'tempat_lahir_ibu' => $validated['tempat_lahir_ibu'] ?? null,
            'tanggal_lahir_ibu' => $validated['tanggal_lahir_ibu'] ?? null,
            'kewarganegaraan_ibu' => $validated['kewarganegaraan_ibu'] ?? 'WNI',
            'agama_ibu' => $validated['agama_ibu'] ?? null,
            'pekerjaan_ibu' => $validated['pekerjaan_ibu'] ?? null,
            'alamat_ibu' => $validated['alamat_ibu'] ?? null,
        ];

        if ($request->hasFile('foto_ktp')) {
            if ($warga->foto_ktp && Storage::disk('public')->exists($warga->foto_ktp)) {
                Storage::disk('public')->delete($warga->foto_ktp);
            }
            $updateData['foto_ktp'] = $request->file('foto_ktp')->store('warga/ktp', 'local');
        }

        if ($request->hasFile('pas_foto')) {
            if ($warga->pas_foto && Storage::disk('public')->exists($warga->pas_foto)) {
                Storage::disk('public')->delete($warga->pas_foto);
            }
            $updateData['pas_foto'] = $request->file('pas_foto')->store('warga/pasfoto', 'local');
        }

        $wasVerified = $warga->status_verifikasi === 'terverifikasi';
        $warga->update($updateData);

        // Sync name to user account if exists
        if ($warga->user) {
            $warga->user->update([
                'nama' => strtoupper($validated['nama']),
            ]);
        }

        if (! $wasVerified) {
            FonnteService::notifyWargaVerificationStatusUpdated($warga->fresh());
        }

        return redirect()->route('admin.warga')->with('success', "Data warga {$warga->nama} (NIK: {$warga->nik}) berhasil diperbarui.");
    }

    /**
     * Remove the specified citizen from storage.
     */
    public function deleteWarga(Request $request, string $id): RedirectResponse
    {
        $warga = Warga::findOrFail($id);
        $namaWarga = $warga->nama;
        $nikWarga = $warga->nik;

        if ($warga->foto_ktp && Storage::disk('public')->exists($warga->foto_ktp)) {
            Storage::disk('public')->delete($warga->foto_ktp);
        }
        if ($warga->pas_foto && Storage::disk('public')->exists($warga->pas_foto)) {
            Storage::disk('public')->delete($warga->pas_foto);
        }
        if ($warga->foto_keluarga && Storage::disk('public')->exists($warga->foto_keluarga)) {
            Storage::disk('public')->delete($warga->foto_keluarga);
        }
        if ($warga->foto_akte_kelahiran && Storage::disk('public')->exists($warga->foto_akte_kelahiran)) {
            Storage::disk('public')->delete($warga->foto_akte_kelahiran);
        }

        $user = $warga->user;

        $warga->delete();

        if ($user && $user->role === 'warga') {
            $user->delete();
        }

        return redirect()->route('admin.warga')->with('success', "Data warga {$namaWarga} (NIK: {$nikWarga}) beserta akun terkait berhasil dihapus.");
    }

    /**
     * Create or sync user login account credentials for a citizen.
     */
    public function syncAkunWarga(Request $request, string $id): RedirectResponse
    {
        $warga = Warga::findOrFail($id);
        $userId = $warga->user_id;

        $rules = [
            'email' => 'required|email|max:150|unique:users,email' . ($userId ? (',' . $userId . ',id_user') : ''),
            'password' => $userId ? 'nullable|string|min:8' : 'required|string|min:8',
        ];

        $validated = $request->validate($rules, [
            'email.required' => 'Email login warga wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'password.required' => 'Kata sandi akun wajib diisi minimal 8 karakter.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        if ($userId && $warga->user) {
            $user = $warga->user;
            $user->email = strtolower($validated['email']);
            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }
            $user->save();

            return redirect()->route('admin.warga')->with('success', "Akun login portal warga {$warga->nama} berhasil diperbarui (Email: {$user->email}).");
        } else {
            $newUserId = 'USR-' . date('Ymd') . '-' . strtoupper(Str::random(6));
            $user = User::create([
                'id_user' => $newUserId,
                'nama' => $warga->nama,
                'email' => strtolower($validated['email']),
                'password' => Hash::make($validated['password']),
                'role' => 'warga',
            ]);

            $warga->user_id = $user->id_user;
            $warga->save();

            return redirect()->route('admin.warga')->with('success', "Akun portal baru berhasil dibuat untuk {$warga->nama} (Email: {$user->email}).");
        }
    }

    /**
     * Return JSON details for modal preview.
     */
    public function detailWargaJson(string $id): JsonResponse
    {
        $warga = Warga::with(['user', 'pengaduan' => function ($q) {
            $q->latest('created_at')->take(5);
        }, 'pengajuanSurat' => function ($q) {
            $q->latest('created_at')->take(5);
        }])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $warga,
            'surat_count' => $warga->pengajuanSurat()->count(),
            'pengaduan_count' => $warga->pengaduan()->count(),
            'formatted_tgl_lahir' => $warga->tanggal_lahir ? Carbon::parse($warga->tanggal_lahir)->translatedFormat('d F Y') : '-',
            'formatted_tgl_lahir_ayah' => $warga->tanggal_lahir_ayah ? Carbon::parse($warga->tanggal_lahir_ayah)->translatedFormat('d F Y') : '-',
            'formatted_tgl_lahir_ibu' => $warga->tanggal_lahir_ibu ? Carbon::parse($warga->tanggal_lahir_ibu)->translatedFormat('d F Y') : '-',
            'umur' => $warga->tanggal_lahir ? Carbon::parse($warga->tanggal_lahir)->age : null,
            'foto_ktp_url' => $warga->foto_ktp ? route('private.file', ['path' => $warga->foto_ktp]) : null,
            'pas_foto_url' => $warga->pas_foto ? route('private.file', ['path' => $warga->pas_foto]) : null,
        ]);
    }

    /**
     * Display detailed verification view for a specific marriage letter.
     */
    public function suratDetail(string $id): View
    {
        $surat = PengajuanSurat::with('warga')->where('id_pengajuan', $id)->firstOrFail();
        $warga = $surat->warga;
        $detail = $surat->getParsedData();
        $pasangan = $detail['pasangan'] ?? $this->parsePartnerFromKeperluan($surat->keperluan ?? '');
        $template = $detail['template_slug'] ?? $this->detectTemplate($surat->jenis_surat);

        $pendingSuratCount = PengajuanSurat::where('status', 'menunggu')->count();
        $pendingPengaduanCount = Pengaduan::where('status', 'menunggu')->count();

        return view('admin.surat-detail', [
            'surat' => $surat,
            'warga' => $warga,
            'pasangan' => $pasangan,
            'detail' => $detail,
            'template' => $template,
            'pendingSuratCount' => $pendingSuratCount,
            'pendingPengaduanCount' => $pendingPengaduanCount,
        ]);
    }

    /**
     * Ensure realistic sample records exist (disabled to preserve real user data).
     */
    private function ensureSampleSuratExist(): void
    {
        // Sample creation disabled by user preference
    }

    /**
     * Detect template slug from letter name.
     */
    private function detectTemplate(string $jenisSurat): string
    {
        $j = strtolower($jenisSurat);
        if (str_contains($j, 'usaha') || str_contains($j, 'sku')) {
            return 'sku';
        }
        if (str_contains($j, 'tidak mampu') || str_contains($j, 'sktm')) {
            return 'sktm';
        }
        if (str_contains($j, 'kematian') || str_contains($j, 'meninggal')) {
            return 'kematian';
        }
        if (str_contains($j, 'hilang') || str_contains($j, 'kehilangan')) {
            return 'hilang';
        }
        if (str_contains($j, 'tidak berada') || str_contains($j, 'luar negeri') || str_contains($j, 'tidak di tempat')) {
            return 'tidak_berada';
        }
        if (str_contains($j, 'rekomendasi')) {
            return 'rekomendasi';
        }
        if (str_contains($j, 'pekerjaan') || str_contains($j, 'tidak bekerja')) {
            return 'pekerjaan';
        }
        if (str_contains($j, 'n1') || str_contains($j, 'pengantar nikah')) {
            return 'n1';
        }
        if (str_contains($j, 'n2') || str_contains($j, 'kehendak')) {
            return 'n2';
        }
        if (str_contains($j, 'n4') || str_contains($j, 'persetujuan')) {
            return 'n4';
        }
        if (str_contains($j, 'n5') || str_contains($j, 'izin orang tua')) {
            return 'n5';
        }
        if (str_contains($j, 'catin') || str_contains($j, 'puskesmas')) {
            return 'catin';
        }

        return 'n1';
    }

    /**
     * Parse structured partner and parent data from keperluan text.
     */
    private function parsePartnerFromKeperluan(string $keperluan): array
    {
        $pasangan = [
            'nama' => '',
            'nik' => '',
            'tempat_lahir' => '',
            'tanggal_lahir' => '',
            'kewarganegaraan' => 'INDONESIA',
            'agama' => 'ISLAM',
            'pekerjaan' => '',
            'alamat' => '',
            'hari_tgl_akad' => '',
            'tempat_akad' => '',
            'binti' => '',
            'bin_ayah' => '',
            'binti_ibu' => '',
            'bin_binti_anak' => '',
            'lampiran_list' => [],
        ];

        if (preg_match('/\[DATA PASANGAN\]:\s*([^,\n\(]+)/i', $keperluan, $m)) {
            $pasangan['nama'] = trim($m[1]);
        }
        if (preg_match('/\(NIK:\s*([0-9]{16})\)/i', $keperluan, $m)) {
            $pasangan['nik'] = trim($m[1]);
        }
        if (preg_match('/TTL:\s*([^,\n]+),\s*([^,\n]+)/i', $keperluan, $m)) {
            $pasangan['tempat_lahir'] = trim($m[1]);
            $pasangan['tanggal_lahir'] = trim($m[2]);
        }
        if (preg_match('/Kewarganegaraan:\s*([^,\n]+)/i', $keperluan, $m)) {
            $pasangan['kewarganegaraan'] = trim($m[1]);
        }
        if (preg_match('/Agama:\s*([^,\n]+)/i', $keperluan, $m)) {
            $pasangan['agama'] = trim($m[1]);
        }
        if (preg_match('/Pekerjaan:\s*([^,\n]+)/i', $keperluan, $m)) {
            $pasangan['pekerjaan'] = trim($m[1]);
        }
        if (preg_match('/Alamat:\s*([^,\n]+)/i', $keperluan, $m)) {
            $pasangan['alamat'] = trim($m[1]);
        }
        if (preg_match('/Binti:\s*([^,\n]+)/i', $keperluan, $m)) {
            $pasangan['binti'] = trim($m[1]);
        }
        if (preg_match('/\[JADWAL AKAD\]:\s*([^\n]+)/i', $keperluan, $m)) {
            $pasangan['hari_tgl_akad'] = trim($m[1]);
        }
        if (preg_match('/\[TEMPAT AKAD\]:\s*([^\n]+)/i', $keperluan, $m)) {
            $pasangan['tempat_akad'] = trim($m[1]);
        }
        if (preg_match('/\[DATA AYAH\]:\s*Bin:\s*([^\n]+)/i', $keperluan, $m)) {
            $pasangan['bin_ayah'] = trim($m[1]);
        }
        if (preg_match('/\[DATA IBU\]:\s*Binti:\s*([^\n]+)/i', $keperluan, $m)) {
            $pasangan['binti_ibu'] = trim($m[1]);
        }
        if (preg_match('/\[DATA ANAK\]:\s*Bin\/Binti:\s*([^\n]+)/i', $keperluan, $m)) {
            $pasangan['bin_binti_anak'] = trim($m[1]);
        }

        if (preg_match('/\[BERKAS PERSYARATAN TERUNGGAH\]:\s*([\s\S]+)$/i', $keperluan, $m)) {
            $lines = explode("\n", trim($m[1]));
            $cleaned = [];
            foreach ($lines as $line) {
                $line = trim($line, " \t\n\r\0\x0B-");
                if ($line !== '') {
                    $cleaned[] = $line;
                }
            }
            $pasangan['lampiran_list'] = $cleaned;
        }

        return $pasangan;
    }

    /**
     * Ensure realistic sample citizen complaints exist (disabled to preserve real user data).
     */
    private function ensureSamplePengaduanExist(): void
    {
        // Sample creation disabled by user preference
    }

    /**
     * Display website settings page (SEO, Maintenance Mode, and General Website Settings).
     */
    public function pengaturan(): View
    {
        return view('admin.pengaturan', [
            'settings' => SiteSetting::getAllCached(),
            'isMaintenanceActive' => SiteSetting::isMaintenanceActive(),
        ]);
    }

    /**
     * Persist website settings (SEO, Maintenance Mode schedule, and General settings).
     */
    public function updatePengaturan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'seo_meta_title' => ['required', 'string', 'max:160'],
            'seo_meta_description' => ['nullable', 'string', 'max:320'],
            'seo_meta_keywords' => ['nullable', 'string', 'max:300'],
            'seo_robots' => ['required', Rule::in(['index, follow', 'noindex, nofollow', 'index, nofollow', 'noindex, follow'])],
            'seo_og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'maintenance_enabled' => ['nullable', 'in:0,1'],
            'maintenance_start' => ['nullable', 'date'],
            'maintenance_end' => ['nullable', 'date', 'after_or_equal:maintenance_start'],
            'maintenance_title' => ['required', 'string', 'max:150'],
            'maintenance_message' => ['required', 'string', 'max:600'],

            'site_name' => ['required', 'string', 'max:150'],
            'site_tagline' => ['nullable', 'string', 'max:150'],
            'site_announcement' => ['nullable', 'string', 'max:300'],
            'site_contact_email' => ['nullable', 'email', 'max:150'],
            'site_contact_phone' => ['nullable', 'string', 'max:50'],
            'site_footer_copyright' => ['nullable', 'string', 'max:200'],
            'google_analytics_id' => ['nullable', 'string', 'max:50'],
            'allow_registration' => ['nullable', 'in:0,1'],
        ], [
            'seo_meta_title.required' => 'Judul SEO (Meta Title) wajib diisi.',
            'maintenance_end.after_or_equal' => 'Waktu selesai maintenance harus sama atau setelah waktu mulai.',
            'maintenance_title.required' => 'Judul halaman maintenance wajib diisi.',
            'maintenance_message.required' => 'Pesan halaman maintenance wajib diisi.',
            'site_name.required' => 'Nama website wajib diisi.',
        ]);

        $payload = [
            'seo_meta_title' => $validated['seo_meta_title'],
            'seo_meta_description' => $validated['seo_meta_description'] ?? '',
            'seo_meta_keywords' => $validated['seo_meta_keywords'] ?? '',
            'seo_robots' => $validated['seo_robots'],

            'maintenance_enabled' => $request->boolean('maintenance_enabled') ? '1' : '0',
            'maintenance_start' => $validated['maintenance_start'] ?? '',
            'maintenance_end' => $validated['maintenance_end'] ?? '',
            'maintenance_title' => $validated['maintenance_title'],
            'maintenance_message' => $validated['maintenance_message'],

            'site_name' => $validated['site_name'],
            'site_tagline' => $validated['site_tagline'] ?? '',
            'site_announcement' => $validated['site_announcement'] ?? '',
            'site_contact_email' => $validated['site_contact_email'] ?? '',
            'site_contact_phone' => $validated['site_contact_phone'] ?? '',
            'site_footer_copyright' => $validated['site_footer_copyright'] ?? '',
            'google_analytics_id' => $validated['google_analytics_id'] ?? '',
            'allow_registration' => $request->boolean('allow_registration') ? '1' : '0',
        ];

        if ($request->boolean('remove_og_image')) {
            $oldImage = SiteSetting::getValue('seo_og_image');
            if ($oldImage !== '' && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
            $payload['seo_og_image'] = '';
        }

        if ($request->hasFile('seo_og_image')) {
            $oldImage = SiteSetting::getValue('seo_og_image');
            if ($oldImage !== '' && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
            $payload['seo_og_image'] = $request->file('seo_og_image')->store('seo', 'public');
        }

        SiteSetting::setMany($payload);

        return redirect()->route('admin.pengaturan')->with('success', 'Pengaturan website (SEO, Maintenance, & Umum) berhasil disimpan!');
    }
}

