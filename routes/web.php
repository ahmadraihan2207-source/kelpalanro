<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananSuratController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\DenyAdminActorMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Halaman Utama / Publik)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/kebijakan-privasi', 'legal.kebijakan-privasi')->name('privacy');
Route::view('/syarat-ketentuan', 'legal.syarat-ketentuan')->name('terms');

Route::get('/profil-kelurahan', [AdminController::class, 'publicProfil'])->name('profil');

Route::get('/layanan-mandiri', [LayananSuratController::class, 'index'])->name('layanan')->middleware(DenyAdminActorMiddleware::class);
Route::post('/layanan-mandiri', [LayananSuratController::class, 'store'])->name('layanan.store')->middleware(['jwt.actor:warga', 'role:warga']);
Route::get('/layanan-mandiri/cetak/{id}', [LayananSuratController::class, 'cetak'])->name('layanan.cetak')->middleware('jwt.actor');
Route::get('/layanan-mandiri/preview-template/{template}', [LayananSuratController::class, 'previewTemplate'])->name('layanan.preview_template');
Route::post('/layanan-mandiri/signature', [AdminController::class, 'updateSignature'])->name('layanan.signature.update')->middleware(['jwt.actor:admin', 'role:admin']);

Route::get('/pengaduan-warga', [PengaduanController::class, 'index'])->name('pengaduan')->middleware(DenyAdminActorMiddleware::class);
Route::post('/pengaduan-warga', [PengaduanController::class, 'store'])->name('pengaduan.store')->middleware(['jwt.actor:warga', 'role:warga']);

Route::get('/kabar-berita', [BeritaController::class, 'index'])->name('berita');
Route::get('/kabar-berita/{id}', [BeritaController::class, 'show'])->name('berita.detail_public');
Route::post('/kabar-berita', [BeritaController::class, 'store'])->name('berita.store')->middleware(['jwt.actor:admin', 'role:admin']);
Route::view('/developer', 'developer')->name('developer');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetOtp'])->name('password.send')->middleware('throttle:10,1');
Route::get('/verify-otp', [AuthController::class, 'showOtp'])->name('password.otp');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('password.otp.verify')->middleware('throttle:10,1');
Route::post('/verify-otp/resend', [AuthController::class, 'resendOtp'])->name('password.otp.resend')->middleware('throttle:5,1');
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

/*
|--------------------------------------------------------------------------
| User / Citizen Profile Routes (Terhubung Tabel Users & Warga)
|--------------------------------------------------------------------------
*/
Route::middleware('jwt.actor')->group(function () {
    Route::get('/profil-saya', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profil-saya', [ProfileController::class, 'update'])->name('profile.update')->middleware('throttle:15,1');
    Route::post('/profil-saya/foto', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update')->middleware('throttle:15,1');
    Route::delete('/profil-saya/foto', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete')->middleware('throttle:15,1');
    Route::put('/profil-saya/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update')->middleware('throttle:5,1');
    Route::post('/profil-saya/logout-semua', [ProfileController::class, 'logoutOtherSessions'])->name('profile.sessions.logout')->middleware('throttle:5,1');
    Route::get('/profil-saya/google-drive/connect', [ProfileController::class, 'connectGoogleDrive'])->name('profile.google_drive.connect');
    Route::get('/profil-saya/google-drive/callback', [ProfileController::class, 'callbackGoogleDrive'])->name('profile.google_drive.callback');
    Route::post('/profil-saya/google-drive/sync', [ProfileController::class, 'syncGoogleDrive'])->name('profile.google_drive.sync')->middleware('throttle:10,1');
    Route::delete('/profil-saya/google-drive/disconnect', [ProfileController::class, 'disconnectGoogleDrive'])->name('profile.google_drive.disconnect')->middleware('throttle:10,1');
    Route::get('/berkas-privasi/{path}', [ProfileController::class, 'showPrivateFile'])->where('path', '.*')->name('private.file');
});

/*
|--------------------------------------------------------------------------
| Administrator Panel Routes (Menyesuaikan Fitur Utama / Publik)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['jwt.actor:admin', 'role:admin'])->group(function () {
    // 1. Dashboard Utama Admin
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // 2. Kelola Layanan Surat (Model N1, N2, N4, N5, Catin Sehat)
    Route::get('/layanan-surat', [AdminController::class, 'surat'])->name('surat');
    Route::get('/layanan-surat/{id}', [AdminController::class, 'suratDetail'])->name('surat.detail');
    Route::post('/layanan-surat/{id}/status', [AdminController::class, 'updateSuratStatus'])->name('surat.status');

    // 3. Kelola Pengaduan Warga / Aspirasi
    Route::get('/pengaduan-warga', [AdminController::class, 'pengaduan'])->name('pengaduan');
    Route::get('/pengaduan-warga/{id}', [AdminController::class, 'pengaduanDetail'])->name('pengaduan.detail');
    Route::post('/pengaduan-warga/{id}/status', [AdminController::class, 'updatePengaduanStatus'])->name('pengaduan.status');

    // 4. Kelola Kabar & Berita Kelurahan (CRUD Halaman Penuh Tanpa Modal)
    Route::get('/kabar-berita', [AdminController::class, 'berita'])->name('berita');
    Route::get('/kabar-berita/create', [AdminController::class, 'createBerita'])->name('berita.create');
    Route::post('/kabar-berita', [AdminController::class, 'storeBerita'])->name('berita.store');
    Route::post('/kabar-berita/upload-sisipan', [AdminController::class, 'uploadBeritaSisipan'])->name('berita.upload_sisipan');
    Route::get('/kabar-berita/{id}', [AdminController::class, 'showBerita'])->name('berita.show');
    Route::get('/kabar-berita/{id}/edit', [AdminController::class, 'editBerita'])->name('berita.edit');
    Route::post('/kabar-berita/{id}/update', [AdminController::class, 'updateBerita'])->name('berita.update');
    Route::delete('/kabar-berita/{id}', [AdminController::class, 'deleteBerita'])->name('berita.delete');

    // 5. Kelola Profil Kelurahan & Struktur Organisasi
    Route::get('/profil-saya', [AdminController::class, 'profile'])->name('profile');
    Route::post('/profil-saya', [AdminController::class, 'updateAdminProfile'])->name('profile.update')->middleware('throttle:10,1');
    Route::post('/profil-saya/logout-semua', [AdminController::class, 'logoutAdminOtherSessions'])->name('profile.sessions.logout')->middleware('throttle:5,1');
    Route::post('/profil-admin/update', [AdminController::class, 'updateAdminProfile'])->name('profile.update.legacy')->middleware('throttle:10,1');
    Route::get('/profil-kelurahan', [AdminController::class, 'profil'])->name('profil');
    Route::post('/profil-kelurahan', [AdminController::class, 'updateProfil'])->name('profil.update');
    Route::post('/profil-kelurahan/hero', [AdminController::class, 'updateHero'])->name('profil.hero.update');
    Route::post('/profil-kelurahan/sambutan', [AdminController::class, 'updateSambutan'])->name('profil.sambutan.update');
    Route::post('/profil-kelurahan/wilayah', [AdminController::class, 'updateWilayah'])->name('profil.wilayah.update');
    Route::post('/profil-kelurahan/sejarah', [AdminController::class, 'updateSejarah'])->name('profil.sejarah.update');
    Route::post('/profil-kelurahan/visimisi', [AdminController::class, 'updateVisiMisi'])->name('profil.visimisi.update');
    Route::post('/profil-kelurahan/faq', [AdminController::class, 'storeFaq'])->name('profil.faq.store');
    Route::delete('/profil-kelurahan/faq/{id}', [AdminController::class, 'deleteFaq'])->name('profil.faq.delete');
    Route::post('/profil-kelurahan/geografis', [AdminController::class, 'updateGeografis'])->name('profil.geografis.update');
    Route::post('/profil-kelurahan/staf', [AdminController::class, 'storeStaf'])->name('profil.staf.store');
    Route::post('/profil-kelurahan/staf/update', [AdminController::class, 'updateStaf'])->name('profil.staf.update');
    Route::post('/profil-kelurahan/staf/batch', [AdminController::class, 'updateStafBatch'])->name('profil.staf.batch');
    Route::delete('/profil-kelurahan/staf/{id}', [AdminController::class, 'deleteStaf'])->name('profil.staf.delete');
    Route::post('/profil-kelurahan/pejabat', [AdminController::class, 'updatePejabat'])->name('profil.pejabat.update');
    Route::post('/profil-kelurahan/signature', [AdminController::class, 'updateSignature'])->name('profil.signature.update');
    Route::post('/profil-kelurahan/reset-struktur', [AdminController::class, 'resetStruktur'])->name('profil.struktur.reset');

    // 6. Data Master Kependudukan & Pemohon Warga
    Route::get('/data-warga', [AdminController::class, 'warga'])->name('warga');
    Route::post('/data-warga', [AdminController::class, 'storeWarga'])->name('warga.store');
    Route::get('/data-warga/{id}/detail', [AdminController::class, 'detailWargaJson'])->name('warga.detail');
    Route::post('/data-warga/{id}/update', [AdminController::class, 'updateWarga'])->name('warga.update');
    Route::delete('/data-warga/{id}', [AdminController::class, 'deleteWarga'])->name('warga.delete');
    Route::post('/data-warga/{id}/akun', [AdminController::class, 'syncAkunWarga'])->name('warga.akun');
    Route::post('/data-warga/{id}/verifikasi', [AdminController::class, 'verifyWarga'])->name('warga.verify');

    // 7. Pengaturan Website (SEO, Maintenance Mode, & Pengaturan Umum)
    Route::get('/pengaturan', [AdminController::class, 'pengaturan'])->name('pengaturan');
    Route::post('/pengaturan', [AdminController::class, 'updatePengaturan'])->name('pengaturan.update');
});
