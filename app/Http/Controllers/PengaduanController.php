<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\User;
use App\Models\Warga;
use App\Services\FonnteService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    /**
     * Display the complaints & aspirations portal.
     */
    public function index(Request $request): View|RedirectResponse
    {
        /** @var User|null $authUser */
        $authUser = auth()->user();
        if ($authUser && $authUser->role === 'warga' && ! $authUser->isVerifiedWarga()) {
            return redirect()->route('profile')->with('error', 'Lengkapi biodata Anda dan tunggu verifikasi admin terlebih dahulu sebelum mengakses Pengaduan Warga.');
        }

        $trackingResult = collect();
        $trackingSearched = false;

        if ($request->filled('track')) {
            $trackingSearched = true;
            $search = trim((string) $request->input('track'));

            // Hanya tampilkan hasil pelacakan milik pengguna yang sedang login
            if ($authUser !== null) {
                $trackingResult = $this->queryOwnedComplaints($authUser)
                    ->where(function ($q) use ($search): void {
                        $q->where('id_pengaduan', $search)
                            ->orWhereHas('warga', function ($w) use ($search): void {
                                $w->where('nik', $search);
                            });
                    })
                    ->latest('tanggal_pengaduan')
                    ->latest('created_at')
                    ->get();
            }
        }

        // Complaint categories
        $kategoriAspirasi = [
            [
                'id' => 'infrastruktur',
                'nama' => 'Jalan & Drainase',
                'icon' => 'fa-road',
                'deskripsi' => 'Laporan jalan berlubang, drainase tersumbat, jembatan rusak, atau fasilitas fisik lingkungan.',
            ],
            [
                'id' => 'penerangan',
                'nama' => 'Lampu Jalan (PJU)',
                'icon' => 'fa-lightbulb',
                'deskripsi' => 'Lampu penerangan jalan umum mati, tiang rapuh, atau area rawan gelap di pemukiman.',
            ],
            [
                'id' => 'kebersihan',
                'nama' => 'Kebersihan & Sampah',
                'icon' => 'fa-trash-can',
                'deskripsi' => 'Tumpukan sampah liar, jadwal angkut sampah terhambat, atau saluran pembuangan kotor.',
            ],
            [
                'id' => 'trantib',
                'nama' => 'Ketentraman & Trantib',
                'icon' => 'fa-shield-halved',
                'deskripsi' => 'Gangguan ketertiban umum, kebisingan berlebih, perselisihan batas pekarangan, atau hewan liar.',
            ],
            [
                'id' => 'bansos',
                'nama' => 'Bantuan Sosial & Warga',
                'icon' => 'fa-hand-holding-heart',
                'deskripsi' => 'Usulan penerima bantuan, kelayakan data bansos, atau pendataan lansia dan disabilitas.',
            ],
            [
                'id' => 'layanan',
                'nama' => 'Pelayanan Kantor Kelurahan',
                'icon' => 'fa-id-card',
                'deskripsi' => 'Kritik, saran, masukan perbaikan prosedur administrasi pelayanan kelurahan Palanro.',
            ],
        ];

        // Riwayat pengaduan khusus milik pengguna yang sedang login (tidak menampilkan laporan orang lain)
        $userPengaduan = collect();
        if ($authUser !== null) {
            $userPengaduan = $this->queryOwnedComplaints($authUser)
                ->latest('tanggal_pengaduan')
                ->latest('created_at')
                ->get();
        }

        return view('pengaduan', [
            'trackingResult' => $trackingResult,
            'trackingSearched' => $trackingSearched,
            'userPengaduan' => $userPengaduan,
            'pengaduanPublik' => $userPengaduan->take(6),
            'kategoriAspirasi' => $kategoriAspirasi,
        ]);
    }

    /**
     * Scope complaints strictly to records owned by the authenticated user.
     */
    private function queryOwnedComplaints(User $user): Builder
    {
        $userWarga = $user->warga ?? Warga::where('user_id', $user->id_user)->first();

        return Pengaduan::with('warga')->where(function ($q) use ($user, $userWarga): void {
            $q->where('user_id', $user->id_user);
            if ($userWarga?->id_warga) {
                $q->orWhere('warga_id', $userWarga->id_warga);
            }
            if ($userWarga?->nik) {
                $q->orWhereHas('warga', function ($w) use ($userWarga): void {
                    $w->where('nik', $userWarga->nik);
                });
            }
        });
    }

    /**
     * Store a newly created citizen complaint in database.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User|null $authUser */
        $authUser = auth()->user();
        if ($authUser && $authUser->role === 'warga' && ! $authUser->isVerifiedWarga()) {
            return redirect()->route('profile')->with('error', 'Akun Anda belum diverifikasi oleh admin. Lengkapi biodata di halaman profil dan tunggu verifikasi.');
        }

        $kategoriFotoOpsional = [
            'Bantuan Sosial & Warga',
            'Pelayanan Kantor Kelurahan',
        ];
        $isFotoOptional = in_array((string) $request->input('kategori'), $kategoriFotoOpsional, true);

        $fotoIsArray = is_array($request->file('foto')) || is_array($request->input('foto'));
        $fotoRules = $fotoIsArray
            ? [
                'foto' => [$isFotoOptional ? 'nullable' : 'required', 'array', 'max:5'],
                'foto.*' => ['image', 'mimes:jpg,jpeg,png', 'max:5120'],
            ]
            : [
                'foto' => [$isFotoOptional ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            ];

        $validated = $request->validate(array_merge([
            // Identitas Pelapor / Warga
            'nik' => ['required', 'digits:16'],
            'nama' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'string', 'max:15'],
            'alamat' => ['required', 'string', 'max:255'],

            // Data Pengaduan
            'kategori' => ['required', 'string', 'max:100'],
            'judul' => ['required', 'string', 'max:200'],
            'isi_pengaduan' => ['required', 'string', 'max:3000'],
        ], $fotoRules), [
            'nik.required' => 'Nomor Induk Kependudukan (NIK) pelapor wajib diisi.',
            'nik.digits' => 'NIK harus berjumlah 16 digit angka sesuai KTP.',
            'nama.required' => 'Nama lengkap pelapor wajib diisi.',
            'no_hp.required' => 'Nomor HP / WhatsApp aktif wajib diisi agar petugas dapat mengabari tindak lanjut.',
            'kategori.required' => 'Pilih jenis atau kategori masalah yang ingin Anda laporkan.',
            'judul.required' => 'Judul pengaduan / laporan wajib diisi.',
            'isi_pengaduan.required' => 'Uraikan isi permasalahan, kronologi, serta lokasi kejadian dengan jelas.',
            'foto.required' => 'Foto bukti kejadian wajib dilampirkan untuk kategori pengaduan ini.',
            'foto.array' => 'Format unggahan foto tidak valid.',
            'foto.max' => 'Maksimal 5 foto bukti kejadian yang dapat diunggah.',
            'foto.image' => 'File foto bukti kejadian harus berupa gambar.',
            'foto.mimes' => 'Format foto harus berupa JPG, JPEG, atau PNG.',
            'foto.*.image' => 'Setiap berkas foto bukti kejadian harus berupa gambar.',
            'foto.*.mimes' => 'Format setiap foto harus berupa JPG, JPEG, atau PNG.',
            'foto.*.max' => 'Ukuran setiap foto maksimal 5MB.',
        ]);

        // Gunakan data warga milik user login; tolak pengambilalihan NIK milik warga lain
        $authUser = (app()->bound('request') && auth()->guard()->hasUser()) ? auth()->user() : null;
        $warga = $authUser ? ($authUser->warga ?? Warga::where('user_id', $authUser->id_user)->first()) : null;

        if (! $warga && Warga::where('nik', $validated['nik'])->exists()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['nik' => 'NIK tersebut sudah terdaftar pada data warga lain. Silakan hubungi admin kelurahan untuk penautan akun.']);
        }

        if (! $warga) {
            $idWarga = 'WRG-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            $warga = Warga::create([
                'id_warga' => $idWarga,
                'user_id' => $authUser?->id_user,
                'nik' => $validated['nik'],
                'nama' => $validated['nama'],
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Barru',
                'tanggal_lahir' => '2000-01-01',
                'kewarganegaraan' => 'WNI',
                'pekerjaan' => 'Masyarakat',
                'agama' => 'Islam',
                'alamat' => $validated['alamat'],
                'no_hp' => $validated['no_hp'],
                'status_pernikahan' => 'jejaka',
            ]);
        } else {
            // Perbarui nomor kontak, alamat & nama terkini pada profil warga
            $updatePayload = [
                'nama' => $validated['nama'],
                'no_hp' => $validated['no_hp'],
                'alamat' => $validated['alamat'],
            ];
            if ($authUser && empty($warga->user_id)) {
                $updatePayload['user_id'] = $authUser->id_user;
            }
            $warga->update($updatePayload);
        }

        // Sinkronisasi nama pada akun pengguna jika login
        if ($authUser && $validated['nama'] && $authUser->nama !== $validated['nama']) {
            $authUser->update(['nama' => $validated['nama']]);
        }

        // Handle upload foto bukti (mendukung 1 atau banyak foto hingga 5 foto)
        $fotoPaths = [];
        $rawFotos = $request->file('foto');
        if ($rawFotos) {
            $fotoFiles = is_array($rawFotos) ? $rawFotos : [$rawFotos];
            foreach (array_slice($fotoFiles, 0, 5) as $file) {
                if ($file && $file->isValid()) {
                    $fotoPaths[] = $file->store('pengaduan', 'public');
                }
            }
        }
        $fotoPath = $fotoPaths[0] ?? null;

        // Generate unique ID Pengaduan (misal: PGD-20261102-7K2M)
        $idPengaduan = 'PGD-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        try {
            $pengaduan = Pengaduan::create([
                'id_pengaduan' => $idPengaduan,
                'warga_id' => $warga->id_warga,
                'user_id' => auth()->user()?->id_user,
                'kategori' => $validated['kategori'],
                'judul' => $validated['judul'],
                'isi_pengaduan' => $validated['isi_pengaduan'],
                'foto' => $fotoPath,
                'foto_lampiran' => $fotoPaths,
                'status' => 'menunggu',
                'tanggapan' => 'Laporan telah diterima sistem dan segera diteruskan kepada Kepala Seksi terkait untuk ditinjau.',
                'tanggal_pengaduan' => now()->toDateString(),
            ]);

            // Kirim notifikasi WhatsApp via Fonnte otomatis ke pelapor
            FonnteService::notifyComplaintSubmitted($pengaduan, $validated['no_hp'], $validated['nama']);

            return redirect()->route('pengaduan', ['track' => $idPengaduan])->with('success', [
                'id_pengajuan' => $idPengaduan,
                'judul' => $validated['judul'],
                'nama' => $validated['nama'],
                'pesan' => 'Laporan pengaduan Anda berhasil didaftarkan! Simpan kode tiket pengaduan untuk memantau proses tindak lanjut petugas kelurahan.',
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem saat menyimpan laporan pengaduan: ' . $e->getMessage());
        }
    }
}

