<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    /**
     * Resolve the configured Fonnte API token.
     */
    protected static function getToken(): string
    {
        $configured = config('services.fonnte.token');

        return is_string($configured) ? trim($configured) : '';
    }

    /**
     * Send WhatsApp message via Fonnte API.
     *
     * @param string $target Phone number (Indonesian format 08..., 628..., etc.)
     * @param string $message Text content of WhatsApp message
     * @return array{success: bool, response: ?string, error: ?string}
     */
    public static function send(string $target, string $message): array
    {
        // Bersihkan karakter non-numerik pada nomor tujuan
        $cleanTarget = preg_replace('/[^0-9]/', '', $target) ?? '';

        // Jika nomor diawali 08, ubah jadi 628 untuk memastikan format internasional Fonnte
        if (str_starts_with($cleanTarget, '08')) {
            $cleanTarget = '62' . substr($cleanTarget, 1);
        }

        if ($cleanTarget === '') {
            Log::warning('FonnteService: target phone number is empty.');

            return [
                'success' => false,
                'response' => null,
                'error' => 'Nomor HP tujuan kosong atau tidak valid.',
            ];
        }

        $token = self::getToken();
        if ($token === '') {
            Log::warning('FonnteService: FONNTE_TOKEN is not configured.');

            return [
                'success' => false,
                'response' => null,
                'error' => 'FONNTE_TOKEN belum dikonfigurasi di file .env.',
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->asForm()->timeout(15)->post('https://api.fonnte.com/send', [
                'target' => $cleanTarget,
                'message' => $message,
                'countryCode' => '62',
                'delay' => '1',
            ]);

            $body = $response->body();
            $decoded = $response->json();

            if ($response->failed() || (is_array($decoded) && isset($decoded['status']) && $decoded['status'] === false)) {
                $reason = is_array($decoded)
                    ? ($decoded['reason'] ?? $decoded['detail'] ?? "HTTP {$response->status()}")
                    : "HTTP {$response->status()}";

                Log::error('FonnteService API Rejected', [
                    'target' => $cleanTarget,
                    'http_code' => $response->status(),
                    'reason' => $reason,
                    'response' => $body,
                ]);

                return [
                    'success' => false,
                    'response' => $body,
                    'error' => (string) $reason,
                ];
            }

            Log::info('FonnteService Send Success', [
                'target' => $cleanTarget,
                'http_code' => $response->status(),
                'response' => $body,
            ]);

            return [
                'success' => true,
                'response' => $body,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            Log::error('FonnteService Exception: ' . $e->getMessage(), ['target' => $cleanTarget]);

            return [
                'success' => false,
                'response' => null,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send 6-digit password reset OTP message to citizen/staff WhatsApp via Fonnte.
     *
     * @return array{success: bool, response: ?string, error: ?string}
     */
    public static function sendPasswordResetOtp(string $target, string $userName, string $otp): array
    {
        $msg = "🔐 *PEMULIHAN KATA SANDI*\n"
             . "Kantor Kelurahan Palanro, Barru\n"
             . "----------------------------------------\n"
             . "Halo *{$userName}*,\n\n"
             . "Kami menerima permintaan pengaturan ulang kata sandi akun Portal Layanan Mandiri Anda.\n\n"
             . "🔑 *Kode OTP Anda:* *{$otp}*\n"
             . "⏳ *Berlaku selama:* 10 Menit\n\n"
             . "⚠️ _Jangan bagikan kode OTP ini kepada siapa pun termasuk pihak yang mengaku petugas kelurahan._\n\n"
             . "_Pesan otomatis resmi Pemerintah Kelurahan Palanro_";

        return self::send($target, $msg);
    }

    /**
     * Resolve citizen WhatsApp number from Warga record or embedded FORM_DATA JSON.
     */
    protected static function resolveSuratPhone(PengajuanSurat $surat): string
    {
        $wargaPhone = trim((string) ($surat->warga?->no_hp ?? ''));
        if ($wargaPhone !== '') {
            return $wargaPhone;
        }

        $keperluan = (string) ($surat->keperluan ?? '');
        if (preg_match('/<!--FORM_DATA:([A-Za-z0-9+\/=]+)-->/', $keperluan, $matches)) {
            $decoded = json_decode((string) base64_decode($matches[1], true), true);
            if (is_array($decoded)) {
                $fallback = $decoded['no_hp'] ?? $decoded['sku']['no_hp'] ?? '';
                if (is_string($fallback) && trim($fallback) !== '') {
                    return trim($fallback);
                }
            }
        }

        return '';
    }

    /**
     * Resolve Kelurahan admin WhatsApp number from profile JSON or active Admin record.
     */
    protected static function resolveAdminPhone(): string
    {
        $profilDataPath = storage_path('app/profil_lengkap.json');
        if (file_exists($profilDataPath)) {
            $profilData = json_decode((string) file_get_contents($profilDataPath), true);
            $wa = trim((string) ($profilData['geografis']['whatsapp'] ?? ''));
            if ($wa !== '') {
                return $wa;
            }
        }

        $admin = Admin::whereNotNull('no_hp')->where('no_hp', '!=', '')->first();

        return trim((string) ($admin?->no_hp ?? ''));
    }

    /**
     * Normalize phone digits for comparison.
     */
    protected static function normalizeDigits(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone) ?? '';
        if (str_starts_with($digits, '08')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }

    /**
     * Send notification when citizen submits a letter application.
     *
     * @return array{success: bool, response: ?string, error: ?string}
     */
    public static function notifyLetterSubmitted(PengajuanSurat $surat, ?string $phone, string $applicantName): array
    {
        $target = trim((string) ($phone ?: self::resolveSuratPhone($surat)));
        if ($target === '') {
            return [
                'success' => false,
                'response' => null,
                'error' => 'Nomor WhatsApp pemohon belum tersedia.',
            ];
        }

        $tanggal = $surat->tanggal_pengajuan ? date('d-m-Y', strtotime($surat->tanggal_pengajuan)) : date('d-m-Y');
        $trackUrl = url('/layanan-mandiri?track=' . $surat->id_pengajuan);

        $msg = "🏛️ *KANTOR KELURAHAN PALANRO*\n"
             . "Kecamatan Mallusetasi, Kabupaten Barru\n"
             . "----------------------------------------\n"
             . "Halo Bapak/Ibu *{$applicantName}*,\n\n"
             . "Permohonan surat resmi Anda telah *BERHASIL DITERIMA* oleh sistem pelayanan kelurahan:\n\n"
             . "📋 *Nomor Tiket:* `{$surat->id_pengajuan}`\n"
             . "📄 *Jenis Surat:* {$surat->jenis_surat}\n"
             . "📅 *Tanggal:* {$tanggal}\n"
             . "⏳ *Status:* Menunggu Verifikasi Petugas\n\n"
             . "Anda dapat memantau progres permohonan melalui tautan berikut:\n"
             . "🔗 {$trackUrl}\n\n"
             . "Petugas kami akan segera meninjau dan memproses dokumen Anda.\n\n"
             . "_Pesan otomatis resmi Pemerintah Kelurahan Palanro_";

        $result = self::send($target, $msg);

        $adminPhone = self::resolveAdminPhone();
        if ($adminPhone !== '' && self::normalizeDigits($adminPhone) !== self::normalizeDigits($target)) {
            $adminUrl = url('/admin/layanan-surat/' . $surat->id_pengajuan);
            $adminMsg = "📥 *PERMOHONAN SURAT BARU MASUK*\n"
                      . "Kelurahan Palanro, Barru\n"
                      . "----------------------------------------\n"
                      . "📋 *Nomor Tiket:* `{$surat->id_pengajuan}`\n"
                      . "👤 *Pemohon:* {$applicantName}\n"
                      . "📄 *Jenis Surat:* {$surat->jenis_surat}\n"
                      . "📅 *Tanggal:* {$tanggal}\n\n"
                      . "🔗 *Proses di Panel Admin:* {$adminUrl}";

            self::send($adminPhone, $adminMsg);
        }

        return $result;
    }

    /**
     * Send notification when admin updates letter status.
     *
     * @return array{success: bool, response: ?string, error: ?string}
     */
    public static function notifyLetterStatusUpdated(PengajuanSurat $surat): array
    {
        $target = self::resolveSuratPhone($surat);
        if ($target === '') {
            return [
                'success' => false,
                'response' => null,
                'error' => 'Nomor WhatsApp pemohon belum tersedia.',
            ];
        }

        $nama = $surat->warga?->nama ?? 'Warga';
        $statusLabels = [
            'menunggu' => '⏳ Menunggu Verifikasi',
            'proses' => '🔄 Sedang Diproses Petugas',
            'selesai' => '✅ Selesai / Siap Diambil / Dicetak',
            'ditolak' => '❌ Ditolak / Berkas Belum Sesuai',
        ];
        $statusText = $statusLabels[$surat->status] ?? ucfirst($surat->status);
        $trackUrl = url('/layanan-mandiri?track=' . $surat->id_pengajuan);

        $msg = "🏛️ *KANTOR KELURAHAN PALANRO*\n"
             . "Kecamatan Mallusetasi, Kabupaten Barru\n"
             . "----------------------------------------\n"
             . "Halo Bapak/Ibu *{$nama}*,\n\n"
             . "Terdapat pembaruan status permohonan surat Anda:\n\n"
             . "📋 *Nomor Tiket:* `{$surat->id_pengajuan}`\n"
             . "📄 *Jenis Surat:* {$surat->jenis_surat}\n"
             . "📌 *Status Terkini:* *{$statusText}*\n";

        if (!empty($surat->catatan)) {
            $msg .= "💬 *Catatan Petugas:* {$surat->catatan}\n";
        }

        if ($surat->status === 'selesai') {
            $cetakUrl = url('/layanan-mandiri/cetak/' . $surat->id_pengajuan);
            $msg .= "\n🖨️ *Cetak Surat Resmi:* {$cetakUrl}\n";
        }

        $msg .= "\n🔗 Cek status & pratinjau surat: {$trackUrl}\n\n"
              . "_Pesan otomatis resmi Pemerintah Kelurahan Palanro_";

        return self::send($target, $msg);
    }

    /**
     * Send notification when citizen submits a complaint.
     *
     * @return array{success: bool, response: ?string, error: ?string}
     */
    public static function notifyComplaintSubmitted(Pengaduan $pengaduan, ?string $phone, string $complainantName): array
    {
        $target = trim((string) ($phone ?: ($pengaduan->warga?->no_hp ?? '')));
        if ($target === '') {
            return [
                'success' => false,
                'response' => null,
                'error' => 'Nomor WhatsApp pelapor belum tersedia.',
            ];
        }

        $tanggal = $pengaduan->tanggal_pengaduan ? date('d-m-Y', strtotime($pengaduan->tanggal_pengaduan)) : date('d-m-Y');
        $trackUrl = url('/pengaduan-warga?track=' . $pengaduan->id_pengaduan);

        $msg = "📢 *PELAYANAN PENGADUAN WARGA*\n"
             . "Kantor Kelurahan Palanro, Barru\n"
             . "----------------------------------------\n"
             . "Halo Bapak/Ibu *{$complainantName}*,\n\n"
             . "Laporan pengaduan Anda telah *BERHASIL DIDAFTARKAN*:\n\n"
             . "🎫 *Kode Tiket:* `{$pengaduan->id_pengaduan}`\n"
             . ($pengaduan->kategori ? "📂 *Kategori:* {$pengaduan->kategori}\n" : "")
             . "📝 *Judul Laporan:* {$pengaduan->judul}\n"
             . "📅 *Tanggal:* {$tanggal}\n"
             . "⏳ *Status:* Menunggu Verifikasi & Disposisi\n\n"
             . "Pantau tindak lanjut pengaduan melalui tautan:\n"
             . "🔗 {$trackUrl}\n\n"
             . "Terima kasih atas kepedulian Anda dalam menjaga lingkungan Kelurahan Palanro.\n\n"
             . "_Pesan otomatis resmi Pemerintah Kelurahan Palanro_";

        $result = self::send($target, $msg);

        $adminPhone = self::resolveAdminPhone();
        if ($adminPhone !== '' && self::normalizeDigits($adminPhone) !== self::normalizeDigits($target)) {
            $adminUrl = url('/admin/pengaduan-warga/' . $pengaduan->id_pengaduan);
            $adminMsg = "🚨 *PENGADUAN WARGA BARU MASUK*\n"
                      . "Kelurahan Palanro, Barru\n"
                      . "----------------------------------------\n"
                      . "🎫 *Kode Tiket:* `{$pengaduan->id_pengaduan}`\n"
                      . "👤 *Pelapor:* {$complainantName}\n"
                      . ($pengaduan->kategori ? "📂 *Kategori:* {$pengaduan->kategori}\n" : "")
                      . "📝 *Judul:* {$pengaduan->judul}\n\n"
                      . "🔗 *Tindak Lanjuti di Panel Admin:* {$adminUrl}";

            self::send($adminPhone, $adminMsg);
        }

        return $result;
    }

    /**
     * Send notification when admin updates complaint status / official response.
     *
     * @return array{success: bool, response: ?string, error: ?string}
     */
    public static function notifyComplaintStatusUpdated(Pengaduan $pengaduan): array
    {
        $target = trim((string) ($pengaduan->warga?->no_hp ?? ''));
        if ($target === '') {
            return [
                'success' => false,
                'response' => null,
                'error' => 'Nomor WhatsApp pelapor belum tersedia.',
            ];
        }

        $nama = $pengaduan->warga?->nama ?? 'Warga';
        $statusLabels = [
            'menunggu' => '⏳ Menunggu Verifikasi',
            'proses' => '🔄 Sedang Ditindaklanjuti Lapangan',
            'selesai' => '✅ Selesai / Permasalahan Teratasi',
            'ditolak' => '❌ Ditolak / Di Luar Kewenangan',
        ];
        $statusText = $statusLabels[$pengaduan->status] ?? ucfirst($pengaduan->status);
        $trackUrl = url('/pengaduan-warga?track=' . $pengaduan->id_pengaduan);

        $msg = "📢 *TANGGAPAN RESMI KELURAHAN PALANRO*\n"
             . "----------------------------------------\n"
             . "Halo Bapak/Ibu *{$nama}*,\n\n"
             . "Laporan pengaduan Anda telah ditindaklanjuti oleh petugas kelurahan:\n\n"
             . "🎫 *Kode Tiket:* `{$pengaduan->id_pengaduan}`\n"
             . ($pengaduan->kategori ? "📂 *Kategori:* {$pengaduan->kategori}\n" : "")
             . "📝 *Judul Laporan:* {$pengaduan->judul}\n"
             . "📌 *Status:* *{$statusText}*\n";

        if (!empty($pengaduan->tanggapan)) {
            $msg .= "🏛️ *Tanggapan Resmi:* \"{$pengaduan->tanggapan}\"\n";
        }

        $msg .= "\n🔗 Cek rincian laporan: {$trackUrl}\n\n"
              . "_Pemerintah Kelurahan Palanro, Kec. Mallusetasi, Kab. Barru_";

        return self::send($target, $msg);
    }

    /**
     * Send welcome WhatsApp notification when a citizen registers a new account.
     *
     * @return array{success: bool, response: ?string, error: ?string}
     */
    public static function notifyCitizenRegistered(User $user, Warga $warga): array
    {
        $target = trim((string) ($warga->no_hp ?? ''));
        if ($target === '') {
            return [
                'success' => false,
                'response' => null,
                'error' => 'Nomor WhatsApp warga belum tersedia.',
            ];
        }

        $nik = (string) ($warga->nik ?? '');
        $maskedNik = strlen($nik) >= 10
            ? substr($nik, 0, 6) . '******' . substr($nik, -4)
            : $nik;

        $profileUrl = url('/profil-saya#biodata');

        $msg = "👋 *PENDAFTARAN AKUN WARGA BERHASIL*\n"
             . "Kantor Kelurahan Palanro, Barru\n"
             . "----------------------------------------\n"
             . "Halo Bapak/Ibu *{$user->nama}*,\n\n"
             . "Akun layanan digital Kelurahan Palanro Anda telah *BERHASIL DIDAFTARKAN*:\n\n"
             . "🆔 *ID Akun:* `{$user->id_user}`\n"
             . "🪪 *NIK:* `{$maskedNik}`\n"
             . "📧 *Email:* {$user->email}\n"
             . "📌 *Status:* Menunggu Kelengkapan Biodata & Verifikasi Admin\n\n"
             . "Silakan lengkapi biodata serta unggah dokumen kependudukan (KTP/KK) melalui tautan berikut agar akun Anda dapat diverifikasi admin:\n"
             . "🔗 {$profileUrl}\n\n"
             . "_Pesan otomatis resmi Pemerintah Kelurahan Palanro_";

        $result = self::send($target, $msg);

        $adminPhone = self::resolveAdminPhone();
        if ($adminPhone !== '' && self::normalizeDigits($adminPhone) !== self::normalizeDigits($target)) {
            $adminWargaUrl = url('/admin/data-warga');
            $adminMsg = "🆕 *PENDAFTARAN AKUN WARGA BARU*\n"
                      . "Kelurahan Palanro, Barru\n"
                      . "----------------------------------------\n"
                      . "👤 *Nama:* {$user->nama}\n"
                      . "🪪 *NIK:* `{$maskedNik}`\n"
                      . "📱 *No. WA:* {$target}\n\n"
                      . "🔗 *Kelola Data Warga:* {$adminWargaUrl}";

            self::send($adminPhone, $adminMsg);
        }

        return $result;
    }

    /**
     * Send WhatsApp notification when citizen verification status changes.
     *
     * @return array{success: bool, response: ?string, error: ?string}
     */
    public static function notifyWargaVerificationStatusUpdated(Warga $warga): array
    {
        $target = trim((string) ($warga->no_hp ?? ''));
        if ($target === '') {
            return [
                'success' => false,
                'response' => null,
                'error' => 'Nomor WhatsApp warga belum tersedia.',
            ];
        }

        $nama = $warga->nama ?? 'Warga';
        $nik = (string) ($warga->nik ?? '');
        $maskedNik = strlen($nik) >= 10
            ? substr($nik, 0, 6) . '******' . substr($nik, -4)
            : $nik;

        $statusLabels = [
            'terverifikasi' => '✅ Terverifikasi (Disetujui Admin)',
            'menunggu' => '⏳ Menunggu Verifikasi Admin',
            'ditolak' => '❌ Verifikasi Ditolak (Perlu Perbaikan)',
            'belum_lengkap' => '📝 Biodata Belum Lengkap',
        ];
        $statusText = $statusLabels[$warga->status_verifikasi] ?? ucfirst((string) $warga->status_verifikasi);

        $actionHint = match ($warga->status_verifikasi) {
            'terverifikasi' => 'Akun Anda kini sudah aktif sepenuhnya untuk mengajukan Layanan Surat Mandiri dan Pengaduan Warga melalui: ' . url('/layanan-mandiri'),
            'ditolak' => 'Silakan perbaiki biodata serta unggah ulang dokumen kependudukan Anda melalui: ' . url('/profil-saya#biodata'),
            'menunggu' => 'Biodata Anda sedang dalam antrean verifikasi petugas Kelurahan Palanro. Pantau status melalui: ' . url('/profil-saya'),
            default => 'Silakan lengkapi biodata Anda melalui: ' . url('/profil-saya#biodata'),
        };

        $msg = "🪪 *PEMBARUAN STATUS VERIFIKASI AKUN WARGA*\n"
             . "Kantor Kelurahan Palanro, Barru\n"
             . "----------------------------------------\n"
             . "Halo Bapak/Ibu *{$nama}*,\n\n"
             . "Status verifikasi data kependudukan Anda telah diperbarui:\n\n"
             . "🪪 *NIK:* `{$maskedNik}`\n"
             . "📌 *Status Baru:* *{$statusText}*\n";

        if (! empty($warga->catatan_verifikasi)) {
            $msg .= "🏛️ *Catatan Petugas:* \"{$warga->catatan_verifikasi}\"\n";
        }

        $msg .= "\n{$actionHint}\n\n"
              . "_Pesan otomatis resmi Pemerintah Kelurahan Palanro_";

        return self::send($target, $msg);
    }
}

