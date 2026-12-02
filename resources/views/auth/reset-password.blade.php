@extends('layouts.auth')

@section('title', 'Ubah Kata Sandi')

@section('content')
<div class="max-w-[420px] mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        
        <!-- Header -->
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">
                Ubah Kata Sandi
            </h2>
            <p class="text-slate-500 text-xs mt-1">
                Buat kata sandi baru untuk akun Anda (minimal 8 karakter).
            </p>
        </div>

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4" onsubmit="return handleSave(event)">
            @csrf

            <!-- Kata Sandi Baru -->
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Kata Sandi Baru
                </label>
                <div class="relative">
                    <input type="password" name="password" id="password" required minlength="8"
                        placeholder="Minimal 8 karakter"
                        oninput="validateMatch()"
                        class="w-full pl-3.5 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                    <button type="button" onclick="togglePassword('password', 'icon-pass')"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                        <i class="fa-regular fa-eye text-xs" id="icon-pass"></i>
                    </button>
                </div>
            </div>

            <!-- Konfirmasi Kata Sandi Baru -->
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Konfirmasi Kata Sandi Baru
                </label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8"
                        placeholder="Ulangi kata sandi baru"
                        oninput="validateMatch()"
                        class="w-full pl-3.5 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                    <button type="button" onclick="togglePassword('password_confirmation', 'icon-confirm')"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                        <i class="fa-regular fa-eye text-xs" id="icon-confirm"></i>
                    </button>
                </div>
                <span id="match-msg" class="text-[11px] text-slate-400 block mt-1">Gunakan kombinasi huruf dan angka</span>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" 
                    class="w-full py-2.5 px-4 bg-sky-500 hover:bg-sky-600 text-white font-semibold text-sm rounded-xl shadow-sm transition duration-150">
                    Simpan Kata Sandi Baru
                </button>
            </div>
        </form>

        <!-- Kembali ke Login -->
        <div class="mt-6 pt-5 border-t border-slate-100 text-center">
            <a href="{{ route('login') }}" class="text-xs text-slate-500 hover:text-slate-800 font-medium transition">
                ← Batal dan kembali ke halaman masuk
            </a>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function validateMatch() {
        const p1 = document.getElementById('password').value;
        const p2 = document.getElementById('password_confirmation').value;
        const msg = document.getElementById('match-msg');
        const confirmInput = document.getElementById('password_confirmation');

        if (p2.length === 0) {
            msg.innerText = "Gunakan kombinasi huruf dan angka";
            msg.className = "text-[11px] text-slate-400 block mt-1";
            confirmInput.classList.remove('border-red-300', 'border-emerald-300');
        } else if (p1 === p2) {
            msg.innerText = "✓ Kata sandi cocok";
            msg.className = "text-[11px] text-emerald-600 font-medium block mt-1";
            confirmInput.classList.remove('border-red-300');
            confirmInput.classList.add('border-emerald-300');
        } else {
            msg.innerText = "Kata sandi belum cocok";
            msg.className = "text-[11px] text-red-500 font-medium block mt-1";
            confirmInput.classList.remove('border-emerald-300');
            confirmInput.classList.add('border-red-300');
        }
    }

    function handleSave(e) {
        const p1 = document.getElementById('password').value;
        const p2 = document.getElementById('password_confirmation').value;

        if (p1 !== p2 || p1.length < 8) {
            e.preventDefault();
            showReusableAlert('Pastikan kata sandi minimal 8 karakter dan konfirmasi sandi cocok.', 'warning');
            return false;
        }

        return true;
    }
</script>
@endpush
