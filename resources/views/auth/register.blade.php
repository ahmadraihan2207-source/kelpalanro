@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
<div class="max-w-[500px] mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        
        <!-- Header -->
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">
                Pendaftaran Warga
            </h2>
            <p class="text-slate-500 text-xs mt-1">
                Lengkapi identitas diri untuk pembuatan akun layanan digital.
            </p>
        </div>

        <form action="{{ url('/register') }}" method="POST" class="space-y-4" onsubmit="return validateRegisterForm(event)">
            @csrf

            <!-- NIK (16 Digit) -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="nik" class="block text-xs font-semibold text-slate-700">
                        NIK KTP
                    </label>
                    <span id="nik-counter" class="text-[11px] text-slate-400">0/16</span>
                </div>
                <input type="text" name="nik" id="nik" required maxlength="16" pattern="[0-9]{16}"
                    value="{{ old('nik') }}"
                    placeholder="16 digit NIK sesuai KTP"
                    oninput="updateNik(this)"
                    class="w-full px-3.5 py-2.5 bg-white border @error('nik') border-rose-300 @else border-slate-200 @enderror rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                @error('nik')
                    <p class="text-[11px] text-rose-600 mt-1">
                        {{ $message }}
                        <a href="{{ route('password.request') }}" class="font-semibold text-sky-600 hover:underline ml-1">Lupa kata sandi?</a>
                    </p>
                @enderror
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Nama Lengkap
                </label>
                <input type="text" name="nama" id="nama" required
                    value="{{ old('nama') }}"
                    placeholder="Nama sesuai KTP"
                    class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
            </div>

            <!-- Email & No. HP -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Alamat Email
                    </label>
                    <input type="email" name="email" id="email" required
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        class="w-full px-3.5 py-2.5 bg-white border @error('email') border-rose-300 @else border-slate-200 @enderror rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                    @error('email')
                        <p class="text-[11px] text-rose-600 mt-1">
                            {{ $message }}
                            <a href="{{ route('password.request') }}" class="font-semibold text-sky-600 hover:underline ml-1">Lupa sandi?</a>
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="no_hp" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        No. WhatsApp / HP
                    </label>
                    <input type="tel" name="no_hp" id="no_hp" required
                        value="{{ old('no_hp') }}"
                        placeholder="08xxxxxxxxxx"
                        class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                </div>
            </div>

            <!-- Jenis Kelamin (Clean Segmented Selector) -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Jenis Kelamin
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center justify-center space-x-2 py-2 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition has-[:checked]:border-sky-500 has-[:checked]:bg-sky-50/50 has-[:checked]:text-sky-800">
                        <input type="radio" name="jenis_kelamin" value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'checked' : '' }} required class="text-sky-600 focus:ring-sky-500">
                        <span class="text-xs font-medium">Laki-laki</span>
                    </label>
                    <label class="flex items-center justify-center space-x-2 py-2 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition has-[:checked]:border-sky-500 has-[:checked]:bg-sky-50/50 has-[:checked]:text-sky-800">
                        <input type="radio" name="jenis_kelamin" value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'checked' : '' }} required class="text-sky-600 focus:ring-sky-500">
                        <span class="text-xs font-medium">Perempuan</span>
                    </label>
                </div>
            </div>

            <!-- Kata Sandi & Konfirmasi -->
            <div class="space-y-2.5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required minlength="8"
                                placeholder="Min. 8 karakter kuat"
                                oninput="checkPasswordStrength(); checkMatch();"
                                class="w-full pl-3.5 pr-10 py-2.5 bg-white border @error('password') border-rose-300 @else border-slate-200 @enderror rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                            <button type="button" onclick="togglePasswordVisibility('password', 'toggle-pass-icon')"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                                title="Tampilkan / Sembunyikan Kata Sandi">
                                <i class="fa-regular fa-eye text-xs" id="toggle-pass-icon"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Konfirmasi Sandi
                        </label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8"
                                placeholder="Ulangi sandi"
                                oninput="checkMatch()"
                                class="w-full pl-3.5 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                            <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'toggle-confirm-pass-icon')"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                                title="Tampilkan / Sembunyikan Konfirmasi Sandi">
                                <i class="fa-regular fa-eye text-xs" id="toggle-confirm-pass-icon"></i>
                            </button>
                        </div>
                    </div>
                </div>

                @error('password')
                    <p class="text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                @enderror
                <p id="password-client-error" class="text-[11px] text-rose-600 font-medium hidden"></p>

                <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3 text-[11px] space-y-2">
                    <p class="font-semibold text-slate-700 leading-snug">
                        Sandi 8 karakter yang kuat harus menggabungkan huruf kapital, huruf kecil, angka, dan simbol.
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5">
                        <div id="rule-length" class="flex items-center gap-1.5 text-slate-500">
                            <i class="fa-regular fa-circle text-[10px]"></i>
                            <span>Min. 8 karakter</span>
                        </div>
                        <div id="rule-upper" class="flex items-center gap-1.5 text-slate-500">
                            <i class="fa-regular fa-circle text-[10px]"></i>
                            <span>Huruf kapital (A-Z)</span>
                        </div>
                        <div id="rule-lower" class="flex items-center gap-1.5 text-slate-500">
                            <i class="fa-regular fa-circle text-[10px]"></i>
                            <span>Huruf kecil (a-z)</span>
                        </div>
                        <div id="rule-number" class="flex items-center gap-1.5 text-slate-500">
                            <i class="fa-regular fa-circle text-[10px]"></i>
                            <span>Angka (0-9)</span>
                        </div>
                        <div id="rule-symbol" class="flex items-center gap-1.5 text-slate-500 sm:col-span-2">
                            <i class="fa-regular fa-circle text-[10px]"></i>
                            <span>Simbol (!@#$%^&amp;*)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Checkbox Persetujuan -->
            <div class="pt-1">
                <label class="flex items-start space-x-2.5 cursor-pointer">
                    <input type="checkbox" required class="w-4 h-4 mt-0.5 rounded text-sky-600 border-slate-300 focus:ring-sky-500">
                    <span class="text-xs text-slate-500 leading-normal">
                        Saya menyetujui bahwa data yang diisikan benar dan sesuai dokumen kependudukan yang sah.
                    </span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" 
                    class="w-full py-2.5 px-4 bg-sky-500 hover:bg-sky-600 text-white font-semibold text-sm rounded-xl shadow-sm transition duration-150">
                    Daftar Akun
                </button>
            </div>
        </form>

        <!-- Link ke Login & Lupa Kata Sandi -->
        <div class="mt-6 pt-5 border-t border-slate-100 text-center space-y-2">
            <p class="text-xs text-slate-500">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="text-sky-600 font-semibold hover:text-sky-700 hover:underline">
                    Masuk
                </a>
            </p>
            <p class="text-xs text-slate-500">
                Akun sudah terdaftar tapi lupa sandi? 
                <a href="{{ route('password.request') }}" class="text-sky-600 font-semibold hover:text-sky-700 hover:underline">
                    Lupa kata sandi?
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
        if (!input || !icon) return;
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

    function updateNik(input) {
        input.value = input.value.replace(/[^0-9]/g, '');
        const counter = document.getElementById('nik-counter');
        const len = input.value.length;
        counter.innerText = `${len}/16`;
        if (len === 16) {
            counter.className = "text-[11px] font-semibold text-emerald-600";
        } else {
            counter.className = "text-[11px] text-slate-400";
        }
    }

    function updateRuleBadge(id, isValid) {
        const el = document.getElementById(id);
        if (!el) return;
        const icon = el.querySelector('i');
        if (isValid) {
            el.classList.remove('text-slate-500');
            el.classList.add('text-emerald-600', 'font-semibold');
            if (icon) {
                icon.className = 'fa-solid fa-circle-check text-[10px]';
            }
        } else {
            el.classList.remove('text-emerald-600', 'font-semibold');
            el.classList.add('text-slate-500');
            if (icon) {
                icon.className = 'fa-regular fa-circle text-[10px]';
            }
        }
    }

    function checkPasswordStrength() {
        const password = document.getElementById('password').value;
        const rules = {
            length: password.length >= 8,
            upper: /[A-Z]/.test(password),
            lower: /[a-z]/.test(password),
            number: /[0-9]/.test(password),
            symbol: /[^A-Za-z0-9\s]/.test(password),
        };

        updateRuleBadge('rule-length', rules.length);
        updateRuleBadge('rule-upper', rules.upper);
        updateRuleBadge('rule-lower', rules.lower);
        updateRuleBadge('rule-number', rules.number);
        updateRuleBadge('rule-symbol', rules.symbol);

        const clientError = document.getElementById('password-client-error');
        const allValid = rules.length && rules.upper && rules.lower && rules.number && rules.symbol;
        if (clientError && allValid) {
            clientError.classList.add('hidden');
            clientError.textContent = '';
        }

        return allValid;
    }

    function checkMatch() {
        const p1 = document.getElementById('password').value;
        const p2 = document.getElementById('password_confirmation').value;
        const confirmInput = document.getElementById('password_confirmation');

        if (p2.length > 0) {
            if (p1 === p2) {
                confirmInput.classList.remove('border-rose-300', 'focus:border-rose-500');
                confirmInput.classList.add('border-emerald-300', 'focus:border-emerald-500');
            } else {
                confirmInput.classList.remove('border-emerald-300', 'focus:border-emerald-500');
                confirmInput.classList.add('border-rose-300', 'focus:border-rose-500');
            }
        } else {
            confirmInput.classList.remove('border-emerald-300', 'focus:border-emerald-500', 'border-rose-300', 'focus:border-rose-500');
        }
    }

    function validateRegisterForm(event) {
        const p1 = document.getElementById('password').value;
        const p2 = document.getElementById('password_confirmation').value;
        const clientError = document.getElementById('password-client-error');

        if (!checkPasswordStrength()) {
            event.preventDefault();
            if (clientError) {
                clientError.textContent = 'Sandi 8 karakter yang kuat harus menggabungkan huruf kapital, huruf kecil, angka, dan simbol.';
                clientError.classList.remove('hidden');
            }
            document.getElementById('password').focus();
            return false;
        }

        if (p1 !== p2) {
            event.preventDefault();
            if (clientError) {
                clientError.textContent = 'Konfirmasi kata sandi tidak cocok.';
                clientError.classList.remove('hidden');
            }
            document.getElementById('password_confirmation').focus();
            return false;
        }

        return true;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const nikInput = document.getElementById('nik');
        if (nikInput && nikInput.value.length > 0) {
            updateNik(nikInput);
        }
        checkPasswordStrength();
    });
</script>
@endpush
