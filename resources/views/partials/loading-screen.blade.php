{{-- ========================================================================= --}}
{{-- REUSABLE FULL LOADING SCREEN - PEMERINTAH KELURAHAN PALANRO             --}}
{{-- Digunakan di seluruh halaman publik dan portal masyarakat               --}}
{{-- ========================================================================= --}}

<div id="global-loading-screen" 
     class="global-loader-container" 
     role="status" 
     aria-live="polite" 
     aria-label="Memuat layanan Kelurahan Palanro">
    
    <div class="loader-content-box">
        <!-- Logo Kelurahan Palanro dengan Ambient Glow & Circular Progress Ring -->
        <div class="loader-logo-wrapper">
            <div class="loader-ambient-glow"></div>
            <svg class="loader-circular-svg" viewBox="0 0 116 116" aria-hidden="true">
                <circle class="loader-circular-track" cx="58" cy="58" r="52" fill="none" stroke-width="4.5" />
                <circle id="global-loader-progress-bar" class="loader-circular-arc" cx="58" cy="58" r="52" fill="none" stroke-width="4.5" stroke-linecap="round" />
            </svg>
            <div class="loader-logo-card">
                <img src="{{ asset('images/logo-barru.png') }}" 
                     alt="Logo Kabupaten Barru - Kelurahan Palanro" 
                     class="loader-logo-img">
            </div>
        </div>

        <!-- Identitas Resmi Pemerintahan -->
        <div class="loader-text-wrapper">
            <h2 class="loader-title">
                {{ $title ?? 'Pemerintah Kelurahan Palanro' }}
            </h2>
            <p class="loader-subtitle">
                {{ $subtitle ?? 'Kecamatan Mallusetasi, Kabupaten Barru' }}
            </p>
            <div class="loader-badge">
                <span id="global-loader-badge-text">{{ $badge ?? 'Layanan Informasi & Warga' }}</span>
            </div>
        </div>

        <!-- Status Indikator -->
        <div class="loader-progress-section">
            <div class="loader-status-row">
                <span id="global-loader-status-text">Menyiapkan halaman...</span>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling Dasar Loading Screen (Inline CSS menjamin tidak FOUC sebelum CSS eksternal terunduh) */
    .global-loader-container {
        position: fixed;
        inset: 0;
        z-index: 9999999;
        display: flex;
        align-items: center;
        justify-content: center;
        background: radial-gradient(circle at center, rgba(255, 255, 255, 0.98) 0%, rgba(248, 250, 252, 0.97) 100%);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        opacity: 1;
        visibility: visible;
        transition: opacity 0.45s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.45s cubic-bezier(0.4, 0, 0.2, 1);
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    }

    .global-loader-container.loader-hidden {
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }

    .loader-content-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
        max-width: 90vw;
        animation: loaderFadeInUp 0.4s ease-out;
    }

    /* Logo Wrapper & Animasi Cincin */
    .loader-logo-wrapper {
        position: relative;
        width: 116px;
        height: 116px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.25rem;
    }

    .loader-ambient-glow {
        position: absolute;
        inset: -12px;
        z-index: 0;
        border-radius: 9999px;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.22) 0%, rgba(2, 132, 199, 0.08) 70%, transparent 100%);
        filter: blur(14px);
        animation: loaderPulseAmbient 2.5s ease-in-out infinite;
    }

    .loader-logo-card {
        position: absolute;
        inset: 13px;
        z-index: 1;
        background: #ffffff;
        border-radius: 9999px;
        box-shadow: 0 10px 25px -5px rgba(2, 132, 199, 0.18), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        border: 1.5px solid rgba(226, 232, 240, 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 13px;
        animation: loaderBounceSoft 2.5s ease-in-out infinite;
    }

    .loader-logo-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.08));
    }

    /* Tipografi */
    .loader-text-wrapper {
        margin-bottom: 1.5rem;
    }

    .loader-title {
        font-size: 1.05rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        color: #0f172a;
        text-transform: uppercase;
        margin: 0 0 0.25rem 0;
        line-height: 1.3;
    }

    .loader-subtitle {
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 500;
        margin: 0;
    }

    .loader-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        font-size: 0.7rem;
        font-weight: 700;
        color: #0369a1;
        margin-top: 0.65rem;
    }

    /* Circular Spinner Melingkari Logo */
    .loader-circular-svg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 2;
        pointer-events: none;
        animation: loaderSpinCircle 1.1s linear infinite;
    }

    .loader-circular-track {
        stroke: #e2e8f0;
    }

    .loader-circular-arc {
        stroke: #0284c7;
        stroke-dasharray: 326.73;
        stroke-dashoffset: 212;
        transition: stroke-dashoffset 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .loader-progress-section {
        width: auto;
        max-width: 85vw;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .loader-status-row {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
    }

    /* Keyframe Animations */
    @keyframes loaderSpinCircle {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    @keyframes loaderPulseAmbient {
        0%, 100% { transform: scale(0.95); opacity: 0.55; }
        50% { transform: scale(1.15); opacity: 0.9; }
    }

    @keyframes loaderBounceSoft {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }

    @keyframes loaderGradientShift {
        0% { background-position: 0% 50%; }
        100% { background-position: 200% 50%; }
    }

    @keyframes loaderFadeInUp {
        0% { opacity: 0; transform: translateY(8px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>

<script>
    (function() {
        const loader = document.getElementById('global-loading-screen');
        const progressBar = document.getElementById('global-loader-progress-bar');
        const statusText = document.getElementById('global-loader-status-text');
        const badgeText = document.getElementById('global-loader-badge-text');

        let isDismissed = false;

        const CIRCLE_CIRCUMFERENCE = 326.73;

        // Fungsi Global untuk Mengontrol Loading Screen dari JavaScript halaman mana pun
        window.setGlobalLoaderProgress = function(percent, message) {
            if (!progressBar) return;
            const clamped = Math.min(100, Math.max(12, percent));
            const offset = CIRCLE_CIRCUMFERENCE - (clamped / 100) * CIRCLE_CIRCUMFERENCE;
            progressBar.style.strokeDashoffset = offset.toFixed(2);
            if (message && statusText) {
                statusText.textContent = message;
            }
        };

        window.showGlobalLoader = function(message = 'Memproses data...', badge = null) {
            if (!loader) return;
            isDismissed = false;
            if (statusText) statusText.textContent = message;
            if (badge && badgeText) badgeText.textContent = badge;
            window.setGlobalLoaderProgress(35);
            loader.classList.remove('loader-hidden');
            loader.style.display = 'flex';
        };

        window.hideGlobalLoader = function(delayMs = 150) {
            if (!loader || isDismissed) return;
            isDismissed = true;
            window.setGlobalLoaderProgress(100);
            if (statusText) statusText.textContent = 'Selesai!';

            setTimeout(function() {
                loader.classList.add('loader-hidden');
                setTimeout(function() {
                    if (isDismissed) {
                        loader.style.display = 'none';
                    }
                }, 460);
            }, delayMs);
        };

        // 1. Awal halaman: Mulai progress di 35%
        window.setGlobalLoaderProgress(35, 'Memuat halaman...');

        // 2. Saat DOM siap: Tingkatkan progress ke 75%
        document.addEventListener('DOMContentLoaded', function() {
            window.setGlobalLoaderProgress(75, 'Menyiapkan tampilan...');
        });

        // 3. Saat seluruh asset (gambar, font, css) selesai diunduh: Selesaikan dan sembunyikan
        window.addEventListener('load', function() {
            window.hideGlobalLoader(150);
        });

        // 4. Fallback Timeout: Jangan pernah membiarkan loading stuck melebihi 2.2 detik jika jaringan lambat
        setTimeout(function() {
            if (!isDismissed) {
                window.hideGlobalLoader(0);
            }
        }, 2200);

        // 5. Tangani bfcache (Back/Forward Cache browser agar saat tombol back ditekan tidak loading terus)
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                window.hideGlobalLoader(0);
            }
        });

        // 6. Otomatis tampilkan saat submit form publik & masyarakat (Pengajuan surat, login, pendaftaran)
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (!form || form.tagName !== 'FORM') return;
            
            // Abaikan jika form ditangani AJAX (preventDefault), membuka tab baru, atau memiliki data-no-loader
            if (e.defaultPrevented || form.target === '_blank' || form.hasAttribute('data-no-loader')) {
                return;
            }

            // Jangan tampilkan loader sebelum dialog konfirmasi reusable disetujui
            const submitter = e.submitter;
            const hasConfirm = (submitter && submitter.dataset && submitter.dataset.confirm) || form.dataset.confirm;
            if (hasConfirm && form.dataset.reusableConfirmed !== 'true') {
                return;
            }

            // Validasi HTML5 jika ada
            if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                return;
            }

            // Tentukan teks status sesuai jenis form
            let submitMsg = 'Memproses permohonan Anda...';
            const action = (form.getAttribute('action') || '').toLowerCase();
            if (action.includes('login') || action.includes('masuk')) {
                submitMsg = 'Memeriksa data akun...';
            } else if (action.includes('register') || action.includes('daftar')) {
                submitMsg = 'Mendaftarkan akun...';
            } else if (action.includes('pengaduan')) {
                submitMsg = 'Mengirim laporan pengaduan warga...';
            } else if (action.includes('layanan') || action.includes('surat')) {
                submitMsg = 'Menyimpan berkas permohonan surat...';
            }

            window.showGlobalLoader(submitMsg, 'Pemerintah Kelurahan Palanro');
        });
    })();
</script>
