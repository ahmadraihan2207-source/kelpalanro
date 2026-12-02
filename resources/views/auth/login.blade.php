@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="max-w-[420px] mx-auto">
    
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        
        <!-- Tab Pemilih Aktor (Minimalist Pill) -->
        <div class="flex p-1 bg-slate-100 rounded-xl mb-6 text-xs font-semibold">
            <button type="button" id="tab-warga" onclick="switchLoginRole('warga')" 
                class="flex-1 py-1.5 rounded-lg text-center transition-all duration-150 bg-white text-slate-900 shadow-sm">
                Warga
            </button>
            <button type="button" id="tab-admin" onclick="switchLoginRole('admin')" 
                class="flex-1 py-1.5 rounded-lg text-center transition-all duration-150 text-slate-500 hover:text-slate-800">
                Pegawai
            </button>
        </div>

        <!-- Judul Form -->
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900 tracking-tight" id="login-title">
                Masuk ke Akun
            </h2>
            <p class="text-slate-500 text-xs mt-1" id="login-desc">
                Gunakan email atau NIK untuk mengakses layanan.
            </p>
        </div>

        <form action="{{ url('/login') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="login_type" id="login_type" value="{{ old('login_type', 'warga') }}">

            <!-- Identifier (NIK/Email) -->
            <div>
                <label for="identifier" class="block text-xs font-semibold text-slate-700 mb-1.5" id="label-identifier">
                    Email atau NIK
                </label>
                <input type="text" name="identifier" id="identifier" required autofocus
                    value="{{ old('identifier') }}"
                    placeholder="nama@email.com atau 16 digit NIK"
                    class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-semibold text-slate-700">
                        Kata Sandi
                    </label>
                    <a href="{{ route('password.request') }}" class="text-xs text-sky-600 hover:text-sky-700 font-medium">
                        Lupa sandi?
                    </a>
                </div>
                <div class="relative">
                    <input type="password" name="password" id="password" required
                        placeholder="••••••••"
                        class="w-full pl-3.5 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                    <button type="button" onclick="togglePasswordVisibility('password', 'toggle-pass-icon')"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                        <i class="fa-regular fa-eye text-xs" id="toggle-pass-icon"></i>
                    </button>
                </div>
            </div>

            <!-- Ingat Saya -->
            <div class="flex items-center pt-1">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded text-sky-600 border-slate-300 focus:ring-sky-500">
                    <span class="text-xs text-slate-600">Ingat sesi saya</span>
                </label>
            </div>

            <!-- Tombol Submit -->
            <div class="pt-2">
                <button type="submit" 
                    class="w-full py-2.5 px-4 bg-sky-500 hover:bg-sky-600 text-white font-semibold text-sm rounded-xl shadow-sm transition duration-150">
                    Masuk
                </button>
            </div>
        </form>

        <!-- Registrasi Link (Hanya untuk Warga) -->
        <div class="mt-6 pt-5 border-t border-slate-100 text-center" id="register-container">
            <p class="text-xs text-slate-500">
                Belum memiliki akun warga? 
                <a href="{{ route('register') }}" class="text-sky-600 font-semibold hover:text-sky-700 hover:underline">
                    Daftar sekarang
                </a>
            </p>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function togglePasswordVisibility(inputId, iconId) {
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

    function switchLoginRole(role) {
        const tabWarga = document.getElementById('tab-warga');
        const tabAdmin = document.getElementById('tab-admin');
        const loginType = document.getElementById('login_type');
        const labelIdentifier = document.getElementById('label-identifier');
        const identifierInput = document.getElementById('identifier');
        const registerContainer = document.getElementById('register-container');
        const loginTitle = document.getElementById('login-title');
        const loginDesc = document.getElementById('login-desc');

        if (role === 'admin') {
            tabAdmin.className = "flex-1 py-1.5 rounded-lg text-center transition-all duration-150 bg-white text-slate-900 shadow-sm";
            tabWarga.className = "flex-1 py-1.5 rounded-lg text-center transition-all duration-150 text-slate-500 hover:text-slate-800";
            loginType.value = 'admin';
            labelIdentifier.innerText = 'Username atau Email Pegawai';
            identifierInput.placeholder = 'username atau email instansi';
            registerContainer.classList.add('hidden');
            loginTitle.innerText = 'Masuk Staf Kelurahan';
            loginDesc.innerText = 'Masuk sebagai aparatur kelurahan.';
        } else {
            tabWarga.className = "flex-1 py-1.5 rounded-lg text-center transition-all duration-150 bg-white text-slate-900 shadow-sm";
            tabAdmin.className = "flex-1 py-1.5 rounded-lg text-center transition-all duration-150 text-slate-500 hover:text-slate-800";
            loginType.value = 'warga';
            labelIdentifier.innerText = 'Email atau NIK';
            identifierInput.placeholder = 'nama@email.com atau 16 digit NIK';
            registerContainer.classList.remove('hidden');
            loginTitle.innerText = 'Masuk ke Akun';
            loginDesc.innerText = 'Gunakan email atau NIK untuk mengakses layanan.';
        }
    }
</script>
@endpush
