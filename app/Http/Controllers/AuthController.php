<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use App\Models\Warga;
use App\Services\FonnteService;
use App\Services\JwtService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(public JwtService $jwtService) { }

    /**
     * Show the login page.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login request for both Warga and Pegawai / Admin.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
            'login_type' => ['nullable', 'string', 'in:warga,admin'],
        ], [
            'identifier.required' => 'Email, NIK, atau Username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $identifier = trim($validated['identifier']);
        $password = $validated['password'];
        $loginType = $request->input('login_type', 'warga');
        $remember = $request->boolean('remember');

        $user = null;

        // 1. Try matching User by email
        $user = User::where('email', $identifier)->first();

        // 2. If not found, check if it's NIK from Warga table
        if (! $user) {
            $warga = Warga::where('nik', $identifier)->first();
            if ($warga && $warga->user_id) {
                $user = User::find($warga->user_id);
            }
        }

        // 3. If still not found, check Admin table (username, NIK, or email)
        if (! $user) {
            $admin = Admin::where('username', $identifier)
                ->orWhere('nik', $identifier)
                ->orWhere('email', $identifier)
                ->first();

            if ($admin && $admin->user_id) {
                $user = User::find($admin->user_id);
            }
        }

        // 4. Validate user and password
        if (! $user || ! Hash::check($password, $user->password)) {
            return redirect()->back()
                ->withInput($request->only('identifier', 'login_type'))
                ->withErrors([
                    'identifier' => 'Kombinasi akun (Email/NIK/Username) dan kata sandi yang Anda masukkan tidak sesuai.',
                ]);
        }

        // 5. Role & actor separation based on login tab
        if ($loginType === 'admin') {
            if ($user->role !== 'admin') {
                return redirect()->back()
                    ->withInput($request->only('identifier', 'login_type'))
                    ->withErrors([
                        'identifier' => 'Akun ini terdaftar sebagai Warga dan tidak memiliki hak akses Panel Pegawai.',
                    ]);
            }

            Auth::login($user, $remember);
            $jwt = $this->jwtService->issueForUser($user, JwtService::ACTOR_ADMIN, $remember);
            if ($request->hasSession()) {
                $request->session()->regenerate();
                $request->session()->put([
                    'jwt_jti' => $jwt['jti'],
                    'jwt_iat_us' => $jwt['iat_us'],
                ]);
            }

            return redirect()->intended(route('admin.dashboard'))
                ->withCookie($this->jwtService->forgetCookie(JwtService::ACTOR_WARGA))
                ->withCookie($this->jwtService->makeCookie(JwtService::ACTOR_ADMIN, $jwt['token'], $jwt['ttl_minutes']))
                ->with('success', "Selamat datang di Panel Administrator Kelurahan Palanro, {$user->nama}.");
        }

        if ($user->role !== 'warga') {
            return redirect()->back()
                ->withInput($request->only('identifier', 'login_type'))
                ->withErrors([
                    'identifier' => 'Akun ini terdaftar sebagai Pegawai / Admin. Silakan masuk melalui tab Login Pegawai / Admin.',
                ]);
        }

        // Regular citizen login
        Auth::login($user, $remember);
        $jwt = $this->jwtService->issueForUser($user, JwtService::ACTOR_WARGA, $remember);
        if ($request->hasSession()) {
            $request->session()->regenerate();
            $request->session()->put([
                'jwt_jti' => $jwt['jti'],
                'jwt_iat_us' => $jwt['iat_us'],
            ]);
        }

        $targetRoute = $user->isVerifiedWarga() ? redirect()->intended(route('layanan')) : redirect()->route('profile');
        $welcomeMsg = $user->isVerifiedWarga()
            ? "Selamat datang kembali di Portal Layanan Mandiri Warga, {$user->nama}."
            : "Selamat datang, {$user->nama}. Lengkapi biodata Anda dan tunggu verifikasi admin untuk mengakses Layanan Surat & Pengaduan.";

        return $targetRoute
            ->withCookie($this->jwtService->forgetCookie(JwtService::ACTOR_ADMIN))
            ->withCookie($this->jwtService->makeCookie(JwtService::ACTOR_WARGA, $jwt['token'], $jwt['ttl_minutes']))
            ->with('success', $welcomeMsg);
    }

    /**
     * Handle citizen registration.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nik' => ['required', 'digits:16', 'unique:warga,nik'],
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                function (string $attribute, mixed $value, \Closure $fail): void {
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
        ], [
            'nik.required' => 'NIK 16 digit wajib diisi.',
            'nik.digits' => 'NIK harus berjumlah 16 digit angka sesuai KTP.',
            'nik.unique' => 'NIK ini sudah terdaftar sebelumnya. Silakan langsung masuk ke akun Anda.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Alamat email ini sudah digunakan oleh akun lain.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Sandi 8 karakter yang kuat harus menggabungkan huruf kapital, huruf kecil, angka, dan simbol.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $userId = 'USR-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        $user = User::create([
            'id_user' => $userId,
            'nama' => $validated['nama'],
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
            'role' => 'warga',
        ]);

        $wargaId = 'WRG-' . $validated['nik'];
        $warga = Warga::create([
            'id_warga' => $wargaId,
            'user_id' => $user->id_user,
            'nik' => $validated['nik'],
            'nama' => strtoupper($validated['nama']),
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '2000-01-01',
            'kewarganegaraan' => 'WNI',
            'pekerjaan' => 'Warga Kelurahan',
            'agama' => 'Islam',
            'alamat' => 'Kelurahan Palanro, Kec. Mallusetasi, Kab. Barru',
            'no_hp' => $validated['no_hp'],
            'status_pernikahan' => 'jejaka',
            'status_verifikasi' => 'belum_lengkap',
        ]);

        FonnteService::notifyCitizenRegistered($user, $warga);

        // Auto-login newly registered citizen with warga-scoped JWT
        Auth::login($user);
        $jwt = $this->jwtService->issueForUser($user, JwtService::ACTOR_WARGA);
        if ($request->hasSession()) {
            $request->session()->regenerate();
            $request->session()->put([
                'jwt_jti' => $jwt['jti'],
                'jwt_iat_us' => $jwt['iat_us'],
            ]);
        }

        return redirect()->route('profile')
            ->withCookie($this->jwtService->forgetCookie(JwtService::ACTOR_ADMIN))
            ->withCookie($this->jwtService->makeCookie(JwtService::ACTOR_WARGA, $jwt['token'], $jwt['ttl_minutes']))
            ->with('success', "Pendaftaran berhasil! Silakan lengkapi biodata & dokumen kependudukan Anda terlebih dahulu, lalu tunggu verifikasi admin sebelum mengakses Layanan Surat dan Pengaduan.");
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request): RedirectResponse
    {
        $this->jwtService->revokeToken($request->cookie($this->jwtService->cookieName(JwtService::ACTOR_ADMIN)), JwtService::ACTOR_ADMIN);
        $this->jwtService->revokeToken($request->cookie($this->jwtService->cookieName(JwtService::ACTOR_WARGA)), JwtService::ACTOR_WARGA);
        $this->jwtService->revokeToken($request->bearerToken(), JwtService::ACTOR_ADMIN);
        $this->jwtService->revokeToken($request->bearerToken(), JwtService::ACTOR_WARGA);

        Auth::logout();
        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('home')
            ->withCookie($this->jwtService->forgetCookie(JwtService::ACTOR_ADMIN))
            ->withCookie($this->jwtService->forgetCookie(JwtService::ACTOR_WARGA))
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    /**
     * Show the citizen registration page.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Show the forgot password request page.
     */
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Validate the contact channel and issue a 6-digit password reset OTP.
     */
    public function sendResetOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'otp_channel' => ['required', 'string', 'in:whatsapp,email'],
            'contact' => ['required', 'string', 'max:150'],
        ], [
            'otp_channel.required' => 'Pilih metode pengiriman kode OTP.',
            'otp_channel.in' => 'Metode pengiriman tidak valid.',
            'contact.required' => 'Nomor WhatsApp atau alamat email wajib diisi.',
        ]);

        $channel = $validated['otp_channel'];
        $contact = trim($validated['contact']);
        $account = $this->findAccountForReset($channel, $contact);

        if (! $account) {
            $errorMsg = $channel === 'email'
                ? 'Alamat email tersebut tidak terdaftar pada akun mana pun.'
                : 'Nomor WhatsApp tersebut tidak terdaftar pada akun warga atau pegawai.';

            return redirect()->back()
                ->withInput($request->only('otp_channel', 'contact'))
                ->withErrors(['contact' => $errorMsg]);
        }

        $delivery = $this->issueOtpToken(
            $account['user'],
            $channel,
            $account['display_contact'],
            $account['masked_contact']
        );

        if (! $delivery['success']) {
            return redirect()->back()
                ->withInput($request->only('otp_channel', 'contact'))
                ->withErrors([
                    'contact' => 'Gagal mengirim kode OTP via WhatsApp (Fonnte): ' . ($delivery['error'] ?? 'Layanan tidak merespons.') . ' Pastikan nomor aktif atau coba metode Email.',
                ]);
        }

        $channelLabel = $channel === 'email' ? 'email' : 'WhatsApp (Fonnte)';

        return redirect()->route('password.otp')
            ->with('success', "Kode OTP 6 digit telah dikirimkan melalui {$channelLabel} ke {$account['masked_contact']}.");
    }

    /**
     * Show the OTP verification page.
     */
    public function showOtp(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('password_reset_email');
        if (! $email) {
            return redirect()->route('password.request')
                ->with('error', 'Silakan masukkan nomor WhatsApp atau alamat email akun Anda terlebih dahulu.');
        }

        $sentAt = (int) $request->session()->get('password_reset_otp_sent_at', now()->timestamp);
        $elapsed = max(0, now()->timestamp - $sentAt);
        $remainingSeconds = max(0, 119 - $elapsed);

        return view('auth.verify-otp', [
            'maskedContact' => $request->session()->get('password_reset_contact_masked', $this->maskEmail((string) $email)),
            'otpChannel' => $request->session()->get('password_reset_channel', 'whatsapp'),
            'remainingSeconds' => $remainingSeconds,
            'devOtp' => $request->session()->get('password_reset_dev_otp'),
        ]);
    }

    /**
     * Verify the submitted 6-digit OTP code against the stored reset token.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $email = $request->session()->get('password_reset_email');
        if (! $email) {
            return redirect()->route('password.request')
                ->with('error', 'Sesi pemulihan kata sandi telah berakhir. Silakan ulangi permintaan OTP.');
        }

        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Masukkan 6 digit kode OTP terlebih dahulu.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 digit angka.',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (! $record || ! $record->created_at) {
            return redirect()->route('password.request')
                ->with('error', 'Permintaan reset kata sandi tidak ditemukan. Silakan minta kode OTP baru.');
        }

        $isExpired = Carbon::parse($record->created_at)->addMinutes(10)->isPast();
        if ($isExpired) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            Cache::forget('otp_attempts:' . $email);
            $this->clearResetSession($request);

            return redirect()->route('password.request')
                ->with('error', 'Kode OTP telah kedaluwarsa (lebih dari 10 menit). Silakan minta kode baru.');
        }

        $attemptKey = 'otp_attempts:' . $email;
        if (! Hash::check($validated['otp'], $record->token)) {
            $attempts = (int) Cache::get($attemptKey, 0) + 1;
            if ($attempts >= 5) {
                DB::table('password_reset_tokens')->where('email', $email)->delete();
                Cache::forget($attemptKey);
                $this->clearResetSession($request);

                return redirect()->route('password.request')
                    ->with('error', 'Terlalu banyak percobaan OTP yang salah. Silakan minta kode OTP baru.');
            }
            Cache::put($attemptKey, $attempts, now()->addMinutes(10));

            return redirect()->back()
                ->withErrors(['otp' => 'Kode OTP yang Anda masukkan tidak sesuai. Silakan periksa kembali.']);
        }

        Cache::forget($attemptKey);
        $request->session()->put('password_reset_verified', true);
        $request->session()->put('password_reset_verified_at', now()->timestamp);
        $request->session()->forget('password_reset_dev_otp');

        return redirect()->route('password.reset')
            ->with('success', 'Verifikasi OTP berhasil. Silakan buat kata sandi baru untuk akun Anda.');
    }

    /**
     * Re-issue a fresh 6-digit OTP code for the active recovery session.
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        $email = $request->session()->get('password_reset_email');
        $channel = (string) $request->session()->get('password_reset_channel', 'whatsapp');
        $displayContact = (string) $request->session()->get('password_reset_contact', (string) $email);
        $maskedContact = (string) $request->session()->get('password_reset_contact_masked', $this->maskEmail((string) $email));

        if (! $email) {
            return redirect()->route('password.request')
                ->with('error', 'Sesi pemulihan telah berakhir. Silakan masukkan kembali kontak akun Anda.');
        }

        $sentAt = (int) $request->session()->get('password_reset_otp_sent_at', 0);
        if ($sentAt > 0 && (now()->timestamp - $sentAt) < 60) {
            $wait = 60 - (now()->timestamp - $sentAt);

            return redirect()->route('password.otp')
                ->with('error', "Tunggu {$wait} detik sebelum meminta kode OTP baru.");
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            $this->clearResetSession($request);

            return redirect()->route('password.request')
                ->with('error', 'Akun tidak ditemukan.');
        }

        $delivery = $this->issueOtpToken($user, $channel, $displayContact, $maskedContact);

        if (! $delivery['success']) {
            return redirect()->route('password.otp')
                ->with('error', 'Gagal mengirim ulang kode OTP via WhatsApp (Fonnte): ' . ($delivery['error'] ?? 'Terjadi gangguan koneksi.'));
        }

        return redirect()->route('password.otp')
            ->with('success', "Kode OTP baru telah dikirimkan kembali ke {$maskedContact}.");
    }

    /**
     * Show the password reset page.
     */
    public function showResetPassword(Request $request): View|RedirectResponse
    {
        if (! $this->hasValidVerifiedResetSession($request)) {
            return redirect()->route('password.request')
                ->with('error', 'Silakan selesaikan verifikasi kode OTP terlebih dahulu sebelum mengubah kata sandi.');
        }

        return view('auth.reset-password');
    }

    /**
     * Persist the new password for the verified user account.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        if (! $this->hasValidVerifiedResetSession($request)) {
            return redirect()->route('password.request')
                ->with('error', 'Sesi verifikasi OTP telah kedaluwarsa. Silakan ulangi proses lupa kata sandi.');
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal harus terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $email = (string) $request->session()->get('password_reset_email');
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->clearResetSession($request);

            return redirect()->route('password.request')
                ->with('error', 'Akun pengguna tidak ditemukan.');
        }

        $hashedPassword = Hash::make($validated['password']);
        $user->password = $hashedPassword;
        $user->save();

        if ($user->admin) {
            $user->admin->password = $hashedPassword;
            $user->admin->save();
        }

        $this->jwtService->invalidateUserTokens((string) $user->id_user);
        $user->setRememberToken(Str::random(60));
        $user->save();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id_user)
                ->delete();
        }

        DB::table('password_reset_tokens')->where('email', $email)->delete();
        $this->clearResetSession($request);

        return redirect()->route('login')
            ->with('success', 'Kata sandi berhasil diperbarui! Silakan masuk menggunakan kata sandi baru Anda.');
    }

    /**
     * Locate a user account and formatted contact details by reset channel.
     *
     * @return array{user: User, display_contact: string, masked_contact: string}|null
     */
    private function findAccountForReset(string $channel, string $contact): ?array
    {
        if ($channel === 'email') {
            $normalizedEmail = strtolower($contact);
            $user = User::where('email', $normalizedEmail)->first();

            if (! $user) {
                $admin = Admin::where('email', $normalizedEmail)->first();
                if ($admin && $admin->user_id) {
                    $user = User::find($admin->user_id);
                }
            }

            if (! $user) {
                return null;
            }

            return [
                'user' => $user,
                'display_contact' => $normalizedEmail,
                'masked_contact' => $this->maskEmail($normalizedEmail),
            ];
        }

        $digits = preg_replace('/\D+/', '', $contact) ?? '';
        if ($digits === '') {
            return null;
        }

        $candidates = array_values(array_unique(array_filter([
            $contact,
            $digits,
            str_starts_with($digits, '62') ? '0' . substr($digits, 2) : null,
            str_starts_with($digits, '0') ? '62' . substr($digits, 1) : null,
            str_starts_with($digits, '0') ? '+62' . substr($digits, 1) : null,
        ])));

        $warga = Warga::whereIn('no_hp', $candidates)->whereNotNull('user_id')->first();
        if (! $warga) {
            $warga = Warga::whereNotNull('user_id')
                ->whereNotNull('no_hp')
                ->get()
                ->first(function (Warga $item) use ($digits): bool {
                    $itemDigits = preg_replace('/\D+/', '', (string) $item->no_hp) ?? '';

                    return $this->phonesMatch($digits, $itemDigits);
                });
        }

        $user = $warga ? User::find($warga->user_id) : null;

        if (! $user) {
            $admin = Admin::whereIn('no_hp', $candidates)->whereNotNull('user_id')->first();
            if (! $admin) {
                $admin = Admin::whereNotNull('user_id')
                    ->whereNotNull('no_hp')
                    ->get()
                    ->first(function (Admin $item) use ($digits): bool {
                        $itemDigits = preg_replace('/\D+/', '', (string) $item->no_hp) ?? '';

                        return $this->phonesMatch($digits, $itemDigits);
                    });
            }

            if ($admin) {
                $user = User::find($admin->user_id);
            }
        }

        if (! $user) {
            return null;
        }

        return [
            'user' => $user,
            'display_contact' => $contact,
            'masked_contact' => $this->maskPhone($digits),
        ];
    }

    /**
     * Check whether two digit-only phone numbers represent the same local number.
     */
    private function phonesMatch(string $firstDigits, string $secondDigits): bool
    {
        if ($firstDigits === '' || $secondDigits === '') {
            return false;
        }

        $normalize = static function (string $num): string {
            if (str_starts_with($num, '62')) {
                return '0' . substr($num, 2);
            }

            return $num;
        };

        return $normalize($firstDigits) === $normalize($secondDigits);
    }

    /**
     * Generate, store, and dispatch a 6-digit OTP token for password reset.
     *
     * @return array{success: bool, error: ?string}
     */
    private function issueOtpToken(User $user, string $channel, string $displayContact, string $maskedContact): array
    {
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        Log::info('OTP reset kata sandi dibuat', [
            'user_id' => $user->id_user,
            'email' => $user->email,
            'channel' => $channel,
            'contact' => $maskedContact,
        ]);

        if ($channel === 'whatsapp') {
            $fonnteResult = FonnteService::sendPasswordResetOtp($displayContact, $user->nama, $otp);

            if (! $fonnteResult['success']) {
                DB::table('password_reset_tokens')->where('email', $user->email)->delete();

                return [
                    'success' => false,
                    'error' => $fonnteResult['error'] ?? 'Gagal mengirim pesan WhatsApp melalui Fonnte.',
                ];
            }
        } elseif ($channel === 'email') {
            try {
                Mail::raw(
                    "Halo {$user->nama},\n\nKode OTP verifikasi ubah kata sandi Portal Kelurahan Palanro Anda adalah: {$otp}\n\nKode ini berlaku selama 10 menit. Abaikan pesan ini jika Anda tidak merasa melakukan permintaan reset kata sandi.",
                    function ($message) use ($user): void {
                        $message->to($user->email)
                            ->subject('Kode OTP Reset Kata Sandi - Kelurahan Palanro');
                    }
                );
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim email OTP reset kata sandi', [
                    'email' => $user->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $sessionData = [
            'password_reset_email' => $user->email,
            'password_reset_channel' => $channel,
            'password_reset_contact' => $displayContact,
            'password_reset_contact_masked' => $maskedContact,
            'password_reset_otp_sent_at' => now()->timestamp,
            'password_reset_verified' => false,
        ];

        session()->forget('password_reset_dev_otp');
        session($sessionData);

        return [
            'success' => true,
            'error' => null,
        ];
    }

    /**
     * Verify whether the session has a valid OTP-verified password reset state.
     */
    private function hasValidVerifiedResetSession(Request $request): bool
    {
        $email = $request->session()->get('password_reset_email');
        $verified = (bool) $request->session()->get('password_reset_verified', false);
        $verifiedAt = (int) $request->session()->get('password_reset_verified_at', 0);

        if (! $email || ! $verified || $verifiedAt <= 0) {
            return false;
        }

        return (now()->timestamp - $verifiedAt) <= 900;
    }

    /**
     * Remove all password reset state keys from the current session.
     */
    private function clearResetSession(Request $request): void
    {
        $request->session()->forget([
            'password_reset_email',
            'password_reset_channel',
            'password_reset_contact',
            'password_reset_contact_masked',
            'password_reset_otp_sent_at',
            'password_reset_verified',
            'password_reset_verified_at',
            'password_reset_dev_otp',
        ]);
    }

    /**
     * Mask a phone number for safe display (e.g. 0812-••••-7890).
     */
    private function maskPhone(string $digits): string
    {
        $normalized = str_starts_with($digits, '62') ? '0' . substr($digits, 2) : $digits;
        $len = strlen($normalized);

        if ($len <= 6) {
            return substr($normalized, 0, 2) . '••••';
        }

        return substr($normalized, 0, 4) . '-••••-' . substr($normalized, -4);
    }

    /**
     * Mask an email address for safe display (e.g. ad•••@gmail.com).
     */
    private function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return $email;
        }

        [$local, $domain] = $parts;
        $prefix = substr($local, 0, min(2, strlen($local)));

        return $prefix . '•••@' . $domain;
    }
}
