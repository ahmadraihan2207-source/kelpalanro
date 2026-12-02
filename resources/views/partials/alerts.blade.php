{{-- Reusable Alert Flash Notification: Sukses, Gagal / Error, Peringatan / Warning --}}
@php
    $flashEnabled = $flashEnabled ?? true;
    $alertWrapperClass = $alertWrapperClass ?? 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-2';
@endphp

@if($flashEnabled && (session('success') || session('error') || session('gagal') || session('warning') || session('peringatan') || (isset($errors) && $errors->any())))
    <div class="{{ $alertWrapperClass }}" id="flash-alerts-container">
        
        {{-- ========================================================= --}}
        {{-- 1. ALERT SUKSES (SUCCESS)                                 --}}
        {{-- ========================================================= --}}
        @if(session('success'))
            @php
                $successData = session('success');
                $isSuratArray = is_array($successData) && isset($successData['id_pengajuan']) && str_starts_with($successData['id_pengajuan'], 'SRT-');
                $isPengaduanArray = is_array($successData) && isset($successData['id_pengajuan']) && str_starts_with($successData['id_pengajuan'], 'PGD-');
            @endphp

            <div id="alert-success" class="mb-4 p-4 sm:p-5 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-950 shadow-md shadow-emerald-500/10 flex flex-col sm:flex-row items-start justify-between gap-4 transition duration-300 relative overflow-hidden" role="alert">
                <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-emerald-500"></div>
                
                <div class="flex items-start gap-3.5 flex-1 pl-1">
                    <div class="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-base shrink-0 shadow-xs mt-0.5">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full border border-emerald-200">
                                Berhasil
                            </span>
                            <h4 class="font-black text-sm sm:text-base text-emerald-950">
                                @if($isSuratArray)
                                    Permohonan Surat Berhasil Dikirimkan!
                                @elseif($isPengaduanArray)
                                    Laporan Pengaduan Berhasil Terdaftar!
                                @else
                                    Aksi Berhasil Diproses!
                                @endif
                            </h4>
                        </div>

                        @if(is_array($successData))
                            <p class="text-xs sm:text-sm text-emerald-900 leading-relaxed font-medium">
                                {{ $successData['pesan'] ?? 'Permohonan Anda telah berhasil dikirim dan akan segera diproses.' }}
                            </p>

                            @if(isset($successData['id_pengajuan']))
                                <div class="mt-3 p-3 bg-white/90 rounded-xl border border-emerald-200 flex flex-wrap items-center justify-between gap-3 text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="text-slate-500 font-bold">Kode Tiket:</span>
                                        <span class="font-mono font-black text-emerald-700 bg-emerald-100/70 px-2.5 py-1 rounded-lg border border-emerald-300 text-xs tracking-wider">
                                            {{ $successData['id_pengajuan'] }}
                                        </span>
                                        <button type="button" onclick="salinKodeTiket('{{ $successData['id_pengajuan'] }}', this)" class="text-emerald-700 hover:text-emerald-900 text-xs font-bold px-2.5 py-1 rounded-lg bg-emerald-100/70 hover:bg-emerald-200/80 border border-emerald-300 transition flex items-center gap-1">
                                            <i class="fa-regular fa-copy"></i>
                                            <span>Salin Kode</span>
                                        </button>
                                    </div>
                                    
                                    @if(isset($successData['jenis_surat']))
                                        <div class="text-[11px] text-slate-600 font-medium">
                                            Surat: <strong class="text-slate-800">{{ $successData['jenis_surat'] }}</strong>
                                        </div>
                                    @elseif(isset($successData['judul']))
                                        <div class="text-[11px] text-slate-600 font-medium">
                                            Judul: <strong class="text-slate-800">"{{ $successData['judul'] }}"</strong>
                                        </div>
                                    @endif

                                    @if($isSuratArray)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 font-bold text-xs">
                                            <i class="fa-solid fa-clock"></i> Menunggu Persetujuan untuk Cetak
                                        </span>
                                    @endif
                                </div>
                            @endif
                        @else
                            <p class="text-xs sm:text-sm text-emerald-900 leading-relaxed font-medium">
                                {{ $successData }}
                            </p>
                        @endif
                    </div>
                </div>

                <button type="button" onclick="document.getElementById('alert-success').remove()" class="text-emerald-600 hover:text-emerald-900 text-sm p-1 transition" title="Tutup pemberitahuan">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>
        @endif

        {{-- ========================================================= --}}
        {{-- 2. ALERT GAGAL / ERROR                                    --}}
        {{-- ========================================================= --}}
        @if(session('error') || session('gagal') || (isset($errors) && $errors->any()))
            <div id="alert-error" class="mb-4 p-4 sm:p-5 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-950 shadow-md shadow-rose-500/10 flex flex-col sm:flex-row items-start justify-between gap-4 transition duration-300 relative overflow-hidden" role="alert">
                <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-rose-500"></div>

                <div class="flex items-start gap-3.5 flex-1 pl-1">
                    <div class="w-9 h-9 rounded-xl bg-rose-500 text-white flex items-center justify-center text-base shrink-0 shadow-xs mt-0.5">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>

                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-rose-800 bg-rose-100 px-2 py-0.5 rounded-full border border-rose-200">
                                Gagal / Error
                            </span>
                            <h4 class="font-black text-sm sm:text-base text-rose-950">
                                Terjadi Kendala Pada Proses Anda
                            </h4>
                        </div>

                        @if(session('error'))
                            <p class="text-xs sm:text-sm text-rose-900 leading-relaxed font-semibold">
                                {{ session('error') }}
                            </p>
                        @endif

                        @if(session('gagal'))
                            <p class="text-xs sm:text-sm text-rose-900 leading-relaxed font-semibold">
                                {{ session('gagal') }}
                            </p>
                        @endif

                        @if(isset($errors) && $errors->any())
                            <div class="mt-2.5 text-xs text-rose-900 bg-white/90 p-3.5 rounded-xl border border-rose-200">
                                <p class="font-bold mb-1.5 text-rose-950 flex items-center gap-1.5">
                                    <i class="fa-solid fa-triangle-exclamation text-rose-500"></i> Mohon lengkapi atau perbaiki kolom berikut:
                                </p>
                                <ul class="list-disc list-inside space-y-1 text-rose-800 font-medium pl-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>

                <button type="button" onclick="document.getElementById('alert-error').remove()" class="text-rose-600 hover:text-rose-900 text-sm p-1 transition" title="Tutup pemberitahuan">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>
        @endif

        {{-- ========================================================= --}}
        {{-- 3. ALERT PERINGATAN (WARNING)                             --}}
        {{-- ========================================================= --}}
        @if(session('warning') || session('peringatan'))
            <div id="alert-warning" class="mb-4 p-4 sm:p-5 rounded-2xl bg-amber-50 border-2 border-amber-300 text-amber-950 shadow-md shadow-amber-500/10 flex flex-col sm:flex-row items-start justify-between gap-4 transition duration-300 relative overflow-hidden" role="alert">
                <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-amber-500"></div>

                <div class="flex items-start gap-3.5 flex-1 pl-1">
                    <div class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center text-base shrink-0 shadow-xs mt-0.5">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>

                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-800 bg-amber-100 px-2 py-0.5 rounded-full border border-amber-200">
                                Peringatan / Himbauan
                            </span>
                            <h4 class="font-black text-sm sm:text-base text-amber-950">
                                Perhatian Sebelum Memproses
                            </h4>
                        </div>

                        <p class="text-xs sm:text-sm text-amber-900 leading-relaxed font-semibold">
                            {{ session('warning') ?? session('peringatan') }}
                        </p>
                    </div>
                </div>

                <button type="button" onclick="document.getElementById('alert-warning').remove()" class="text-amber-600 hover:text-amber-900 text-sm p-1 transition" title="Tutup pemberitahuan">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>
        @endif

    </div>
@endif

@once
    <style>
        .reusable-toast-container {
            position: fixed;
            top: 1.25rem;
            right: 1.25rem;
            z-index: 9999;
            width: min(26rem, calc(100vw - 2rem));
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            pointer-events: none;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .reusable-toast-card {
            pointer-events: auto;
            border-radius: 1rem;
            border-width: 2px;
            border-style: solid;
            padding: 0.9rem 1rem;
            box-shadow: 0 18px 36px -12px rgba(15, 23, 42, 0.22);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            position: relative;
            overflow: hidden;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .reusable-toast-card-bar {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
        }
        .reusable-confirm-backdrop {
            position: fixed;
            inset: 0;
            z-index: 10000;
            background: rgba(15, 23, 42, 0.58);
            backdrop-filter: blur(3px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .reusable-confirm-backdrop.is-open {
            display: flex;
        }
        .reusable-confirm-card {
            width: 100%;
            max-width: 26rem;
            background: #ffffff;
            border-radius: 1.25rem;
            border: 2px solid #e2e8f0;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35);
            overflow: hidden;
        }
        @media print {
            .no-print { display: none !important; }
        }
    </style>

    {{-- Reusable Toast Container --}}
    <div id="reusable-toast-container" class="reusable-toast-container no-print" aria-live="polite"></div>

    {{-- Reusable Incomplete Data Popup Modal --}}
    <div id="reusable-incomplete-modal" class="reusable-confirm-backdrop no-print" role="dialog" aria-modal="true" aria-labelledby="reusable-incomplete-title">
        <div class="reusable-confirm-card">
            <div style="padding: 1.35rem 1.35rem 1rem; display: flex; align-items: flex-start; gap: 0.9rem;">
                <div style="width: 2.5rem; height: 2.5rem; border-radius: 0.85rem; display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; background: #fee2e2; color: #e11d48;">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div style="flex: 1; min-width: 0;">
                    <span style="display: inline-block; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; padding: 0.15rem 0.55rem; border-radius: 9999px; background: #ffe4e6; color: #9f1239; margin-bottom: 0.35rem;">
                        Perhatian
                    </span>
                    <h3 id="reusable-incomplete-title" style="margin: 0; font-size: 0.95rem; font-weight: 800; color: #0f172a;">
                        Data Belum Lengkap
                    </h3>
                    <p style="margin: 0.35rem 0 0; font-size: 0.8rem; line-height: 1.5; color: #475569; font-weight: 500;">
                        Silakan lengkapi seluruh kolom wajib yang bertanda bintang merah (<strong style="color: #e11d48;">*</strong>) terlebih dahulu:
                    </p>
                    <ul id="reusable-incomplete-list" style="margin: 0.65rem 0 0; padding-left: 1.1rem; font-size: 0.78rem; line-height: 1.55; color: #be123c; font-weight: 700; max-height: 11rem; overflow-y: auto;"></ul>
                </div>
            </div>
            <div style="padding: 0.85rem 1.35rem; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: flex-end;">
                <button type="button" id="reusable-incomplete-ok" style="padding: 0.55rem 1.15rem; border-radius: 0.75rem; border: none; background: #e11d48; color: #ffffff; font-size: 0.75rem; font-weight: 800; cursor: pointer;">
                    Lengkapi Sekarang
                </button>
            </div>
        </div>
    </div>

    {{-- Reusable Confirmation Dialog --}}
    <div id="reusable-confirm-modal" class="reusable-confirm-backdrop no-print" role="dialog" aria-modal="true" aria-labelledby="reusable-confirm-title">
        <div class="reusable-confirm-card">
            <div style="padding: 1.35rem 1.35rem 1rem; display: flex; align-items: flex-start; gap: 0.9rem;">
                <div id="reusable-confirm-icon-wrap" style="width: 2.5rem; height: 2.5rem; border-radius: 0.85rem; display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; background: #fee2e2; color: #e11d48;">
                    <i id="reusable-confirm-icon" class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div style="flex: 1; min-width: 0;">
                    <span id="reusable-confirm-badge" style="display: inline-block; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; padding: 0.15rem 0.55rem; border-radius: 9999px; background: #ffe4e6; color: #9f1239; margin-bottom: 0.35rem;">
                        Konfirmasi
                    </span>
                    <h3 id="reusable-confirm-title" style="margin: 0; font-size: 0.95rem; font-weight: 800; color: #0f172a;">
                        Konfirmasi Tindakan
                    </h3>
                    <p id="reusable-confirm-message" style="margin: 0.35rem 0 0; font-size: 0.8rem; line-height: 1.55; color: #475569; font-weight: 500;"></p>
                </div>
            </div>
            <div style="padding: 0.85rem 1.35rem; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: flex-end; gap: 0.6rem;">
                <button type="button" id="reusable-confirm-cancel" style="padding: 0.55rem 1rem; border-radius: 0.75rem; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; font-size: 0.75rem; font-weight: 700; cursor: pointer;">
                    Batal
                </button>
                <button type="button" id="reusable-confirm-ok" style="padding: 0.55rem 1.1rem; border-radius: 0.75rem; border: none; background: #e11d48; color: #ffffff; font-size: 0.75rem; font-weight: 800; cursor: pointer;">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    <script>
        if (!window.__reusableAlertsInitialized) {
            window.__reusableAlertsInitialized = true;

            function escapeAlertText(text) {
                return String(text ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            window.salinKodeTiket = function(code, btn) {
                if (!navigator.clipboard) {
                    const el = document.createElement('textarea');
                    el.value = code;
                    document.body.appendChild(el);
                    el.select();
                    document.execCommand('copy');
                    document.body.removeChild(el);
                } else {
                    navigator.clipboard.writeText(code);
                }
                if (btn) {
                    const oldHtml = btn.innerHTML;
                    btn.innerHTML = '<i class="fa-solid fa-check"></i> <span>Tersalin!</span>';
                    btn.classList.add('bg-emerald-200', 'text-emerald-950');
                    setTimeout(() => {
                        btn.innerHTML = oldHtml;
                        btn.classList.remove('bg-emerald-200', 'text-emerald-950');
                    }, 2000);
                }
            };

            window.showReusableAlert = function(message, type = 'info', title = null, duration = 4200) {
                const container = document.getElementById('reusable-toast-container');
                if (!container) return;

                const palettes = {
                    success: {
                        bg: '#ecfdf5',
                        border: '#6ee7b7',
                        bar: '#10b981',
                        iconBg: '#10b981',
                        text: '#064e3b',
                        badgeBg: '#d1fae5',
                        badgeText: '#065f46',
                        badgeLabel: 'Berhasil',
                        defaultTitle: 'Berhasil',
                        icon: 'fa-solid fa-circle-check',
                    },
                    error: {
                        bg: '#fff1f2',
                        border: '#fda4af',
                        bar: '#f43f5e',
                        iconBg: '#f43f5e',
                        text: '#881337',
                        badgeBg: '#ffe4e6',
                        badgeText: '#9f1239',
                        badgeLabel: 'Gagal / Error',
                        defaultTitle: 'Terjadi Kendala',
                        icon: 'fa-solid fa-circle-xmark',
                    },
                    warning: {
                        bg: '#fffbeb',
                        border: '#fcd34d',
                        bar: '#f59e0b',
                        iconBg: '#f59e0b',
                        text: '#78350f',
                        badgeBg: '#fef3c7',
                        badgeText: '#92400e',
                        badgeLabel: 'Peringatan',
                        defaultTitle: 'Perhatian',
                        icon: 'fa-solid fa-triangle-exclamation',
                    },
                    info: {
                        bg: '#f0f9ff',
                        border: '#7dd3fc',
                        bar: '#0284c7',
                        iconBg: '#0284c7',
                        text: '#0c4a6e',
                        badgeBg: '#e0f2fe',
                        badgeText: '#075985',
                        badgeLabel: 'Informasi',
                        defaultTitle: 'Pemberitahuan',
                        icon: 'fa-solid fa-circle-info',
                    },
                };

                const p = palettes[type] || palettes.info;
                const toast = document.createElement('div');
                toast.className = 'reusable-toast-card';
                toast.setAttribute('role', 'alert');
                toast.style.background = p.bg;
                toast.style.borderColor = p.border;
                toast.style.color = p.text;

                toast.innerHTML = `
                    <div class="reusable-toast-card-bar" style="background: ${p.bar};"></div>
                    <div style="display:flex; align-items:flex-start; gap:0.7rem; flex:1; padding-left:0.25rem;">
                        <div style="width:2rem; height:2rem; border-radius:0.65rem; background:${p.iconBg}; color:#fff; display:flex; align-items:center; justify-content:center; font-size:0.85rem; flex-shrink:0; margin-top:0.1rem;">
                            <i class="${p.icon}"></i>
                        </div>
                        <div style="flex:1; min-width:0;">
                            <span style="display:inline-block; font-size:9px; font-weight:800; text-transform:uppercase; letter-spacing:0.05em; padding:0.1rem 0.45rem; border-radius:9999px; background:${p.badgeBg}; color:${p.badgeText}; margin-bottom:0.2rem;">
                                ${escapeAlertText(p.badgeLabel)}
                            </span>
                            <div style="font-size:0.82rem; font-weight:800; line-height:1.25;">${escapeAlertText(title || p.defaultTitle)}</div>
                            <div style="font-size:0.76rem; font-weight:600; line-height:1.45; margin-top:0.2rem;">${escapeAlertText(message)}</div>
                        </div>
                    </div>
                    <button type="button" aria-label="Tutup pemberitahuan" style="border:none; background:transparent; color:${p.text}; opacity:0.65; cursor:pointer; padding:0.2rem; font-size:0.85rem;">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                `;

                const closeBtn = toast.querySelector('button');
                const removeToast = () => {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-4px)';
                    setTimeout(() => toast.remove(), 180);
                };
                if (closeBtn) closeBtn.addEventListener('click', removeToast);

                container.appendChild(toast);
                if (duration > 0) {
                    setTimeout(removeToast, duration);
                }
            };

            let activeConfirmCallback = null;

            window.showReusableConfirm = function(options) {
                const modal = document.getElementById('reusable-confirm-modal');
                if (!modal) return;

                const opts = typeof options === 'string' ? { message: options } : (options || {});
                const type = opts.type || 'danger';
                const styles = {
                    danger: { iconBg: '#ffe4e6', iconColor: '#e11d48', badgeBg: '#ffe4e6', badgeColor: '#9f1239', badge: 'Konfirmasi Hapus', okBg: '#e11d48', icon: 'fa-solid fa-trash-can' },
                    warning: { iconBg: '#fef3c7', iconColor: '#d97706', badgeBg: '#fef3c7', badgeColor: '#92400e', badge: 'Konfirmasi', okBg: '#d97706', icon: 'fa-solid fa-triangle-exclamation' },
                    info: { iconBg: '#e0f2fe', iconColor: '#0284c7', badgeBg: '#e0f2fe', badgeColor: '#075985', badge: 'Konfirmasi', okBg: '#0284c7', icon: 'fa-solid fa-circle-question' },
                }[type] || { iconBg: '#ffe4e6', iconColor: '#e11d48', badgeBg: '#ffe4e6', badgeColor: '#9f1239', badge: 'Konfirmasi', okBg: '#e11d48', icon: 'fa-solid fa-triangle-exclamation' };

                const iconWrap = document.getElementById('reusable-confirm-icon-wrap');
                const iconEl = document.getElementById('reusable-confirm-icon');
                const badgeEl = document.getElementById('reusable-confirm-badge');
                const titleEl = document.getElementById('reusable-confirm-title');
                const msgEl = document.getElementById('reusable-confirm-message');
                const okBtn = document.getElementById('reusable-confirm-ok');

                if (iconWrap) {
                    iconWrap.style.background = styles.iconBg;
                    iconWrap.style.color = styles.iconColor;
                }
                if (iconEl) iconEl.className = styles.icon;
                if (badgeEl) {
                    badgeEl.style.background = styles.badgeBg;
                    badgeEl.style.color = styles.badgeColor;
                    badgeEl.textContent = opts.badge || styles.badge;
                }
                if (titleEl) titleEl.textContent = opts.title || 'Konfirmasi Tindakan';
                if (msgEl) msgEl.textContent = opts.message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                if (okBtn) {
                    okBtn.textContent = opts.confirmText || 'Ya, Lanjutkan';
                    okBtn.style.background = styles.okBg;
                }

                activeConfirmCallback = typeof opts.onConfirm === 'function' ? opts.onConfirm : null;
                modal.classList.add('is-open');
            };

            window.closeReusableConfirm = function() {
                const modal = document.getElementById('reusable-confirm-modal');
                if (modal) modal.classList.remove('is-open');
                activeConfirmCallback = null;
            };

            document.addEventListener('click', function(e) {
                const modal = document.getElementById('reusable-confirm-modal');
                if (!modal) return;
                if (e.target.id === 'reusable-confirm-cancel' || e.target === modal) {
                    window.closeReusableConfirm();
                } else if (e.target.id === 'reusable-confirm-ok') {
                    const cb = activeConfirmCallback;
                    window.closeReusableConfirm();
                    if (typeof cb === 'function') cb();
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    window.closeReusableConfirm();
                    if (typeof window.closeIncompleteModal === 'function') {
                        window.closeIncompleteModal();
                    }
                }
            });

            // Reusable Required (*) Popup Validator for Forms with data-validate-required-stars
            let __firstInvalidEl = null;
            window.closeIncompleteModal = function(focusTarget = false) {
                const modal = document.getElementById('reusable-incomplete-modal');
                if (modal) {
                    modal.classList.remove('is-open');
                }
                if (focusTarget && __firstInvalidEl) {
                    const target = __firstInvalidEl.__dateProxy || __firstInvalidEl;
                    __firstInvalidEl = null;
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    setTimeout(() => {
                        if (typeof target.focus === 'function') {
                            target.focus({ preventScroll: true });
                        }
                    }, 300);
                }
            };

            const incompleteModal = document.getElementById('reusable-incomplete-modal');
            const incompleteOkBtn = document.getElementById('reusable-incomplete-ok');
            if (incompleteOkBtn) {
                incompleteOkBtn.addEventListener('click', () => window.closeIncompleteModal(true));
            }
            if (incompleteModal) {
                incompleteModal.addEventListener('click', function(e) {
                    if (e.target === incompleteModal) {
                        window.closeIncompleteModal(true);
                    }
                });
            }

            function findStarredLabelFor(el) {
                const container = el.closest('div, td, p');
                if (!container) return null;

                let label = null;
                if (el.id) {
                    label = container.querySelector(`label[for="${CSS.escape(el.id)}"]`);
                }
                if (!label) {
                    label = container.querySelector('label');
                }
                if (!label) {
                    const parentLabel = el.closest('label');
                    if (parentLabel) label = parentLabel;
                }
                return label;
            }

            function hasRedStarIndicator(label) {
                if (!label) return false;
                const spans = label.querySelectorAll('span');
                for (const sp of spans) {
                    if (sp.textContent.includes('*') && /rose|red/i.test(sp.className || '')) {
                        return true;
                    }
                }
                return false;
            }

            function extractCleanFieldName(el, label) {
                if (el.dataset && el.dataset.fieldLabel) {
                    return el.dataset.fieldLabel;
                }
                if (el.type === 'checkbox' && el.closest('label')) {
                    const text = el.closest('label').textContent.replace(/\s+/g, ' ').trim();
                    return text.length > 60 ? 'Kotak persetujuan pernyataan kebenaran data' : text;
                }
                if (label) {
                    const clone = label.cloneNode(true);
                    clone.querySelectorAll('i, svg').forEach(n => n.remove());
                    const cleaned = clone.textContent.replace(/\*/g, '').replace(/\s+/g, ' ').trim();
                    if (cleaned) return cleaned;
                }
                return el.getAttribute('placeholder') || el.getAttribute('name') || 'Kolom wajib';
            }

            function isFieldEmpty(form, el) {
                if (el.type === 'file') {
                    return !el.files || el.files.length === 0;
                }
                if (el.type === 'checkbox') {
                    return el.required && !el.checked;
                }
                if (el.type === 'radio') {
                    if (!el.name) return !el.checked;
                    const group = form.querySelectorAll(`input[type="radio"][name="${CSS.escape(el.name)}"]:not(:disabled)`);
                    return !Array.from(group).some(r => r.checked);
                }
                return !el.value || el.value.trim() === '';
            }

            function clearFieldErrorHighlight(el) {
                el.classList.remove('ring-2', 'ring-rose-400', 'border-rose-500');
                if (el.__dateProxy) {
                    el.__dateProxy.classList.remove('ring-2', 'ring-rose-400', 'border-rose-500');
                }
            }

            document.addEventListener('input', function(e) {
                if (e.target instanceof HTMLElement) clearFieldErrorHighlight(e.target);
            });
            document.addEventListener('change', function(e) {
                if (e.target instanceof HTMLElement) clearFieldErrorHighlight(e.target);
            });

            // Intercept form submissions that specify data-validate-required-stars
            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (!form.hasAttribute('data-validate-required-stars')) return;

                const fields = form.querySelectorAll('input:not([type="hidden"]):not([type="submit"]):not([type="button"]):not(:disabled), select:not(:disabled), textarea:not(:disabled)');
                const missingLabels = [];
                const seenNames = new Set();
                let firstInvalid = null;

                fields.forEach(el => {
                    if (el.dataset && el.dataset.dateProxy === '1') return;
                    if (el.offsetParent === null) return;
                    const label = findStarredLabelFor(el);
                    const isRequired = el.hasAttribute('required') || hasRedStarIndicator(label);
                    if (!isRequired) return;

                    if (el.type === 'radio' && el.name) {
                        if (seenNames.has('radio:' + el.name)) return;
                        seenNames.add('radio:' + el.name);
                    }

                    if (isFieldEmpty(form, el)) {
                        const highlightTarget = el.__dateProxy || el;
                        highlightTarget.classList.add('ring-2', 'ring-rose-400', 'border-rose-500');
                        if (!firstInvalid) firstInvalid = el;
                        const cleanName = extractCleanFieldName(el, label);
                        if (!missingLabels.includes(cleanName)) {
                            missingLabels.push(cleanName);
                        }
                    } else {
                        clearFieldErrorHighlight(el);
                    }
                });

                if (missingLabels.length > 0) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    __firstInvalidEl = firstInvalid;

                    const listEl = document.getElementById('reusable-incomplete-list');
                    const modalEl = document.getElementById('reusable-incomplete-modal');
                    if (listEl && modalEl) {
                        const maxItems = 8;
                        const shown = missingLabels.slice(0, maxItems);
                        let html = shown.map(item => `<li>${escapeAlertText(item)}</li>`).join('');
                        if (missingLabels.length > maxItems) {
                            html += `<li style="color:#64748b;font-weight:600;">... dan ${missingLabels.length - maxItems} kolom wajib lainnya</li>`;
                        }
                        listEl.innerHTML = html;
                        modalEl.classList.add('is-open');
                    }
                }
            }, true);

            // Enforce DD/MM/YYYY display and strictly 4-digit year on all date inputs
            function initIndonesianDateInputs() {
                document.querySelectorAll('input[type="date"]').forEach(function(nativeInput) {
                    if (nativeInput.dataset.idDateInit === '1') return;
                    nativeInput.dataset.idDateInit = '1';

                    if (!nativeInput.getAttribute('max')) {
                        nativeInput.setAttribute('max', '9999-12-31');
                    }

                    const wrapper = document.createElement('div');
                    wrapper.className = 'relative flex items-center w-full';

                    nativeInput.parentNode.insertBefore(wrapper, nativeInput);
                    wrapper.appendChild(nativeInput);

                    const proxy = document.createElement('input');
                    proxy.type = 'text';
                    proxy.inputMode = 'numeric';
                    proxy.maxLength = 10;
                    proxy.placeholder = 'hh/bb/tttt';
                    proxy.autocomplete = 'off';
                    proxy.dataset.dateProxy = '1';
                    proxy.className = (nativeInput.className || 'w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-xs font-semibold') + ' pr-9';
                    proxy.disabled = nativeInput.disabled;

                    const calBtn = document.createElement('button');
                    calBtn.type = 'button';
                    calBtn.tabIndex = -1;
                    calBtn.setAttribute('aria-label', 'Pilih tanggal dari kalender');
                    calBtn.className = 'absolute right-2.5 text-slate-500 hover:text-sky-600 p-1 transition cursor-pointer';
                    calBtn.innerHTML = '<i class="fa-regular fa-calendar text-sm"></i>';

                    nativeInput.tabIndex = -1;
                    nativeInput.setAttribute('aria-hidden', 'true');
                    nativeInput.style.position = 'absolute';
                    nativeInput.style.inset = '0';
                    nativeInput.style.opacity = '0';
                    nativeInput.style.pointerEvents = 'none';
                    nativeInput.style.width = '100%';
                    nativeInput.style.height = '100%';
                    nativeInput.style.margin = '0';

                    nativeInput.__dateProxy = proxy;

                    wrapper.appendChild(proxy);
                    wrapper.appendChild(calBtn);

                    const syncFromNative = function() {
                        const val = (nativeInput.value || '').trim();
                        const match = val.match(/^(\d{4})-(\d{2})-(\d{2})$/);
                        if (match) {
                            proxy.value = `${match[3]}/${match[2]}/${match[1]}`;
                        } else if (!val) {
                            proxy.value = '';
                        }
                    };

                    syncFromNative();

                    proxy.addEventListener('input', function() {
                        let digits = proxy.value.replace(/\D/g, '').slice(0, 8);

                        if (digits.length >= 2) {
                            let dd = parseInt(digits.slice(0, 2), 10);
                            if (dd > 31) {
                                dd = 31;
                            } else if (dd === 0) {
                                dd = 1;
                            }
                            digits = String(dd).padStart(2, '0') + digits.slice(2);
                        }

                        if (digits.length >= 4) {
                            let mm = parseInt(digits.slice(2, 4), 10);
                            if (mm > 12) {
                                mm = 12;
                            } else if (mm === 0) {
                                mm = 1;
                            }
                            digits = digits.slice(0, 2) + String(mm).padStart(2, '0') + digits.slice(4);
                        }

                        let formatted = digits;
                        if (digits.length > 4) {
                            formatted = digits.slice(0, 2) + '/' + digits.slice(2, 4) + '/' + digits.slice(4, 8);
                        } else if (digits.length > 2) {
                            formatted = digits.slice(0, 2) + '/' + digits.slice(2);
                        }
                        proxy.value = formatted;

                        if (digits.length === 8) {
                            const dd = parseInt(digits.slice(0, 2), 10);
                            const mm = parseInt(digits.slice(2, 4), 10);
                            const yyyy = parseInt(digits.slice(4, 8), 10);
                            const checkDate = new Date(yyyy, mm - 1, dd);
                            const isValidDate = yyyy >= 1000 && yyyy <= 9999
                                && mm >= 1 && mm <= 12
                                && dd >= 1 && dd <= 31
                                && checkDate.getFullYear() === yyyy
                                && checkDate.getMonth() === (mm - 1)
                                && checkDate.getDate() === dd;

                            if (isValidDate) {
                                const iso = `${String(yyyy).padStart(4, '0')}-${String(mm).padStart(2, '0')}-${String(dd).padStart(2, '0')}`;
                                nativeInput.value = iso;
                                clearFieldErrorHighlight(nativeInput);
                                nativeInput.dispatchEvent(new Event('change', { bubbles: true }));
                            } else {
                                nativeInput.value = '';
                            }
                        } else {
                            nativeInput.value = '';
                        }
                    });

                    nativeInput.addEventListener('change', function() {
                        syncFromNative();
                        clearFieldErrorHighlight(nativeInput);
                    });

                    calBtn.addEventListener('click', function() {
                        if (proxy.disabled || nativeInput.disabled) return;
                        if (typeof nativeInput.showPicker === 'function') {
                            try {
                                nativeInput.showPicker();
                            } catch (err) {
                                nativeInput.focus();
                            }
                        } else {
                            nativeInput.focus();
                        }
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initIndonesianDateInputs);
            } else {
                initIndonesianDateInputs();
            }

            // Intercept form submissions that specify data-confirm
            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;

                const submitter = e.submitter;
                const message = (submitter && submitter.dataset && submitter.dataset.confirm) || form.dataset.confirm;
                if (!message || form.dataset.reusableConfirmed === 'true') {
                    if (form.dataset.reusableConfirmed === 'true') {
                        delete form.dataset.reusableConfirmed;
                    }
                    return;
                }

                e.preventDefault();
                const source = (submitter && submitter.dataset && submitter.dataset.confirm) ? submitter.dataset : form.dataset;
                window.showReusableConfirm({
                    title: source.confirmTitle || 'Konfirmasi Tindakan',
                    message: message,
                    confirmText: source.confirmOk || 'Ya, Lanjutkan',
                    type: source.confirmType || 'danger',
                    onConfirm: function() {
                        form.dataset.reusableConfirmed = 'true';
                        if (typeof form.requestSubmit === 'function') {
                            form.requestSubmit(submitter || undefined);
                        } else {
                            form.submit();
                        }
                    },
                });
            });
        }
    </script>
@endonce
