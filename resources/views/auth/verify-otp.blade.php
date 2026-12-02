@extends('layouts.auth')

@section('title', 'Verifikasi OTP')

@section('content')
<div class="max-w-[420px] mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 text-center">
        
        <!-- Header -->
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">
                Verifikasi OTP
            </h2>
            <p class="text-slate-500 text-xs mt-1">
                Masukkan 6 digit kode yang telah dikirim via {{ ($otpChannel ?? 'whatsapp') === 'email' ? 'Email' : 'WhatsApp' }} ke:
            </p>
            <p class="text-xs font-semibold text-slate-800 mt-0.5">
                {{ $maskedContact ?? '0812-••••-7890' }}
                <a href="{{ route('password.request') }}" class="text-sky-600 font-normal hover:underline ml-1">Ubah</a>
            </p>
        </div>

        @if(!empty($devOtp))
            <div class="mb-5 p-3 rounded-xl bg-sky-50 border border-sky-200 text-sky-900 text-xs text-left flex items-center justify-between gap-2">
                <div>
                    <span class="font-bold block">Mode Uji Lokal:</span>
                    <span>Kode OTP Anda adalah <strong class="font-mono tracking-widest text-sky-700">{{ $devOtp }}</strong></span>
                </div>
                <button type="button" onclick="fillDevOtp('{{ $devOtp }}')"
                    class="px-2.5 py-1 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-semibold text-[11px] flex-shrink-0 transition">
                    Isi Otomatis
                </button>
            </div>
        @endif

        <form action="{{ route('password.otp.verify') }}" method="POST" id="otp-verify-form" class="space-y-6">
            @csrf
            <input type="hidden" name="otp" id="otp-combined">
            
            <!-- 6 Digit Inputs -->
            <div class="flex items-center justify-center space-x-2" id="otp-group">
                <input type="text" maxlength="1" pattern="[0-9]" inputmode="numeric" autofocus
                    class="otp-digit w-11 h-12 text-center text-xl font-bold text-slate-900 bg-white border border-slate-200 rounded-xl focus:border-sky-500 focus:ring-2 focus:ring-sky-100 focus:outline-none transition">
                <input type="text" maxlength="1" pattern="[0-9]" inputmode="numeric"
                    class="otp-digit w-11 h-12 text-center text-xl font-bold text-slate-900 bg-white border border-slate-200 rounded-xl focus:border-sky-500 focus:ring-2 focus:ring-sky-100 focus:outline-none transition">
                <input type="text" maxlength="1" pattern="[0-9]" inputmode="numeric"
                    class="otp-digit w-11 h-12 text-center text-xl font-bold text-slate-900 bg-white border border-slate-200 rounded-xl focus:border-sky-500 focus:ring-2 focus:ring-sky-100 focus:outline-none transition">
                <span class="text-slate-300 font-bold">-</span>
                <input type="text" maxlength="1" pattern="[0-9]" inputmode="numeric"
                    class="otp-digit w-11 h-12 text-center text-xl font-bold text-slate-900 bg-white border border-slate-200 rounded-xl focus:border-sky-500 focus:ring-2 focus:ring-sky-100 focus:outline-none transition">
                <input type="text" maxlength="1" pattern="[0-9]" inputmode="numeric"
                    class="otp-digit w-11 h-12 text-center text-xl font-bold text-slate-900 bg-white border border-slate-200 rounded-xl focus:border-sky-500 focus:ring-2 focus:ring-sky-100 focus:outline-none transition">
                <input type="text" maxlength="1" pattern="[0-9]" inputmode="numeric"
                    class="otp-digit w-11 h-12 text-center text-xl font-bold text-slate-900 bg-white border border-slate-200 rounded-xl focus:border-sky-500 focus:ring-2 focus:ring-sky-100 focus:outline-none transition">
            </div>

            <!-- Timer / Resend -->
            <div class="text-xs text-slate-400">
                <span id="timer-box" class="{{ ($remainingSeconds ?? 119) <= 0 ? 'hidden' : '' }}">Kirim ulang dalam <strong id="timer-text" class="text-slate-700">01:59</strong></span>
                <button type="button" id="resend-link" onclick="handleResend()" class="{{ ($remainingSeconds ?? 119) <= 0 ? '' : 'hidden' }} text-sky-600 font-semibold hover:underline">
                    Kirim ulang kode
                </button>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" 
                    class="w-full py-2.5 px-4 bg-sky-500 hover:bg-sky-600 text-white font-semibold text-sm rounded-xl shadow-sm transition duration-150">
                    Verifikasi & Lanjutkan
                </button>
            </div>
        </form>

        <form action="{{ route('password.otp.resend') }}" method="POST" id="otp-resend-form" class="hidden">
            @csrf
        </form>

        <!-- Kembali ke Login -->
        <div class="mt-6 pt-5 border-t border-slate-100 text-center">
            <a href="{{ route('password.request') }}" class="text-xs text-slate-500 hover:text-slate-800 font-medium transition">
                ← Ganti nomor atau email
            </a>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const inputs = document.querySelectorAll('.otp-digit');
    const otpCombined = document.getElementById('otp-combined');
    const otpForm = document.getElementById('otp-verify-form');

    function syncCombinedOtp() {
        let code = '';
        inputs.forEach((input) => {
            code += input.value.replace(/[^0-9]/g, '');
        });
        if (otpCombined) {
            otpCombined.value = code;
        }
        return code;
    }

    function fillDevOtp(code) {
        const chars = String(code).replace(/[^0-9]/g, '').slice(0, 6).split('');
        chars.forEach((char, i) => {
            if (inputs[i]) inputs[i].value = char;
        });
        syncCombinedOtp();
    }

    inputs.forEach((input, index) => {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/[^0-9]/g, '');
            syncCombinedOtp();
            if (input.value.length === 1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && input.value.length === 0 && index > 0) {
                inputs[index - 1].focus();
            }
        });

        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const pasteData = e.clipboardData.getData('text').replace(/[^0-9]/g, '').slice(0, 6);
            if (pasteData.length > 0) {
                pasteData.split('').forEach((char, i) => {
                    if (inputs[i]) inputs[i].value = char;
                });
                syncCombinedOtp();
                inputs[Math.min(pasteData.length, inputs.length - 1)].focus();
            }
        });
    });

    if (otpForm) {
        otpForm.addEventListener('submit', function(e) {
            const code = syncCombinedOtp();
            if (code.length !== 6) {
                e.preventDefault();
                showReusableAlert('Silakan masukkan lengkap 6 digit kode OTP.', 'warning');
            }
        });
    }

    let sec = {{ (int) ($remainingSeconds ?? 119) }};
    const timerText = document.getElementById('timer-text');
    const timerBox = document.getElementById('timer-box');
    const resendLink = document.getElementById('resend-link');

    function renderTimer() {
        const m = Math.floor(Math.max(0, sec) / 60);
        const s = Math.max(0, sec) % 60;
        if (timerText) {
            timerText.innerText = `${m < 10 ? '0' : ''}${m}:${s < 10 ? '0' : ''}${s}`;
        }
    }

    renderTimer();

    if (sec > 0) {
        const interval = setInterval(() => {
            sec--;
            renderTimer();
            if (sec <= 0) {
                clearInterval(interval);
                if (timerBox) timerBox.classList.add('hidden');
                if (resendLink) resendLink.classList.remove('hidden');
            }
        }, 1000);
    }

    function handleResend() {
        const resendForm = document.getElementById('otp-resend-form');
        if (resendForm) {
            resendForm.submit();
        }
    }
</script>
@endpush
