<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BeritaController extends Controller
{
    /**
     * Display a listing of news and announcements, with search and detail view.
     */
    public function index(Request $request): View
    {
        // Auto-seed default initial news if database is empty
        $this->ensureInitialNewsExist();

        $search = trim($request->input('q', ''));
        $query = Berita::query();

        if ($search !== '') {
            $query->where(function ($w) use ($search) {
                $w->where('judul', 'like', "%{$search}%")
                  ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        // Ordered by latest post date and created_at
        $beritaList = $query->orderBy('tanggal_post', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(4)
            ->withQueryString();

        // Single article detail reader
        $selectedBerita = null;
        if ($request->filled('b')) {
            $selectedBerita = Berita::where('id_berita', $request->input('b'))->first();
        }

        // Top 5 latest news for sidebar highlights
        $beritaTerbaru = Berita::orderBy('tanggal_post', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('berita', [
            'beritaList' => $beritaList,
            'selectedBerita' => $selectedBerita,
            'beritaTerbaru' => $beritaTerbaru,
            'search' => $search,
        ]);
    }

    /**
     * Display a single news article with rich typography (photo, paragraph, list, table).
     */
    public function show(string $id): View
    {
        $this->ensureInitialNewsExist();

        $selectedBerita = Berita::with('user')->where('id_berita', $id)->firstOrFail();

        $beritaList = Berita::where('id_berita', '!=', $id)
            ->orderBy('tanggal_post', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(4)
            ->withQueryString();

        $beritaTerbaru = Berita::where('id_berita', '!=', $id)
            ->orderBy('tanggal_post', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('berita', [
            'beritaList' => $beritaList,
            'selectedBerita' => $selectedBerita,
            'beritaTerbaru' => $beritaTerbaru,
            'search' => '',
        ]);
    }

    /**
     * Store a newly created news article in storage according to migration & model.
     */
    public function store(Request $request): RedirectResponse
    {
        if (!auth()->check() || auth()->user()?->role !== 'admin') {
            return redirect()->route('berita')->with('error', 'Hanya administrator yang memiliki wewenang untuk mempublikasikan berita kelurahan.');
        }

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string', 'max:50000'],
            'tanggal_post' => ['required', 'date'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], // Max 5MB
        ], [
            'judul.required' => 'Judul kabar atau berita wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'isi.required' => 'Isi uraian informasi berita wajib dituliskan secara lengkap.',
            'tanggal_post.required' => 'Tanggal publikasi berita wajib ditentukan.',
            'gambar.image' => 'File unggahan harus berupa gambar atau foto dokumentasi.',
            'gambar.mimes' => 'Format gambar yang diperbolehkan adalah JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        // Handle upload foto dokumentasi
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('berita', 'public');
        }

        // Generate unique Primary Key ID Berita (misal: BRT-20261102-8X9Y)
        $idBerita = 'BRT-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        $berita = Berita::create([
            'id_berita' => $idBerita,
            'user_id' => auth()->user()?->id_user,
            'judul' => $validated['judul'],
            'isi' => HtmlSanitizer::clean($validated['isi']),
            'gambar' => $gambarPath,
            'tanggal_post' => $validated['tanggal_post'],
        ]);

        return redirect()->route('berita', ['b' => $idBerita])->with('success', [
            'id_berita' => $idBerita,
            'judul' => $validated['judul'],
            'pesan' => 'Kabar & Berita Kelurahan Palanro berhasil dipublikasikan!',
        ]);
    }

    /**
     * Ensure initial official news entries exist if table is fresh/empty.
     */
    protected function ensureInitialNewsExist(): void
    {
        if (Berita::count() > 0) {
            return;
        }

        $initialNews = [
            [
                'id_berita' => 'BRT-20261028-001',
                'judul' => 'Peluncuran Sistem Informasi Administrasi Digital Kelurahan Palanro',
                'isi' => "Pemerintah Kelurahan Palanro, Kecamatan Mallusetasi resmi meluncurkan Sistem Informasi Administrasi dan Layanan Mandiri Digital untuk seluruh warga masyarakat.\n\nDengan sistem daring ini, warga dapat mengurus Surat Keterangan Usaha (SKU), Surat Keterangan Domisili, Surat Pengantar Nikah (N1-N4), hingga menyampaikan laporan pengaduan fasilitas umum tanpa harus antre berlama-lama di loket kelurahan.\n\nLurah Palanro, Khaerul Ihwan, S.Kom., M.AP menyampaikan bahwa langkah digitalisasi ini merupakan wujud transformasi birokrasi yang transparan, akuntabel, dan berorientasi pada kemudahan warga. Seluruh pelayanan persuratan kependudukan dipastikan bebas biaya (Rp 0,- / Gratis) dan terverifikasi secara resmi oleh perangkat kelurahan.",
                'gambar' => null,
                'tanggal_post' => '2026-10-28',
            ],
            [
                'id_berita' => 'BRT-20261022-002',
                'judul' => 'Penyaluran Bantuan Sosial Pangan Tahap IV untuk Warga Berpenghasilan Rendah',
                'isi' => "Sebanyak 250 Keluarga Penerima Manfaat (KPM) di 4 Lingkungan Kelurahan Palanro (Palanro Utara, Palanro Selatan, Kampung Baru, dan Pekkae) menerima penyaluran Bantuan Sosial Pangan Cadangan Beras Pemerintah (CBP) Tahap IV.\n\nPembagian beras kualitas medium seberat 10 kg per KPM berlangsung tertib di Aula Pertemuan Kantor Kelurahan Palanro dengan didampingi Kepala Seksi PPM bersama Babinsa dan Bhabinkamtibmas.\n\nDalam arahannya, perangkat kelurahan mengingatkan para penerima manfaat untuk memastikan identitas KTP dan Kartu Keluarga asli saat pengambilan, serta menegaskan komitmen pengawasan agar bantuan tepat sasaran kepada warga yang membutuhkan.",
                'gambar' => null,
                'tanggal_post' => '2026-10-22',
            ],
            [
                'id_berita' => 'BRT-20261015-003',
                'judul' => 'Aksi Bersih Pantai & Penghijauan Pesisir Bersama Pemuda Kelurahan Palanro',
                'isi' => "Memperingati hari kepedulian lingkungan hidup pesisir Selat Makassar, jajaran staf Kelurahan Palanro bersama organisasi pemuda karang taruna dan masyarakat nelayan menggelar kegiatan gotong royong 'Aksi Bersih Pantai dan Penanaman Mangrove'.\n\nKegiatan ini berhasil membersihkan lebih dari 500 kilogram sampah anorganik di sepanjang garis pantai Mallusetasi dan menanam bibit cemara laut serta mangrove di area abrasi pantai.\n\nPihak kelurahan mengajak seluruh warga untuk terus menjaga kebersihan lingkungan dengan tidak membuang sampah ke aliran sungai dan pantai, demi mewujudkan Palanro yang asri, lestari, dan ramah lingkungan.",
                'gambar' => null,
                'tanggal_post' => '2026-10-15',
            ],
        ];

        foreach ($initialNews as $item) {
            Berita::create($item);
        }
    }
}

