@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi')

@section('content')
<div class="max-w-[420px] mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        
        <!-- Header -->
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">
                Lupa Kata Sandi
            </h2>
            <p class="text-slate-500 text-xs mt-1">
                Masukkan nomor WhatsApp atau email terdaftar untuk menerima kode verifikasi OTP.
            </p>
        </div>

        <form action="{{ route('password.send') }}" method="POST" class="space-y-4">
            @csrf
            
            <!-- Pilihan Metode (WhatsApp / Email) -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Kirim Kode Melalui
                </label>
                <div class="grid grid-cols-2 gap-2.5">
                    <label class="flex items-center justify-center space-x-2 py-2 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition has-[:checked]:border-sky-500 has-[:checked]:bg-sky-50/50 has-[:checked]:text-sky-800">
                        <input type="radio" name="otp_channel" value="whatsapp" {{ old('otp_channel', 'whatsapp') === 'whatsapp' ? 'checked' : '' }} onchange="switchChannel('whatsapp')" class="text-sky-600 focus:ring-sky-500">
                        <span class="text-xs font-medium">WhatsApp</span>
                    </label>
                    <label class="flex items-center justify-center space-x-2 py-2 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition has-[:checked]:border-sky-500 has-[:checked]:bg-sky-50/50 has-[:checked]:text-sky-800">
                        <input type="radio" name="otp_channel" value="email" {{ old('otp_channel') === 'email' ? 'checked' : '' }} onchange="switchChannel('email')" class="text-sky-600 focus:ring-sky-500">
                        <span class="text-xs font-medium">Email</span>
                    </label>
                </div>
            </div>

            <!-- Input Kontak -->
            <div>
                <label for="contact" class="block text-xs font-semibold text-slate-700 mb-1.5" id="label-contact">
                    Nomor WhatsApp
                </label>
                <input type="text" name="contact" id="contact" required
                    value="{{ old('contact') }}"
                    placeholder="08xxxxxxxxxx"
                    class="w-full px-3.5 py-2.5 bg-white border @error('contact') border-rose-300 @else border-slate-200 @enderror rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                <p class="text-[11px] text-slate-400 mt-1" id="hint-contact">
                    Pastikan nomor WhatsApp Anda aktif untuk menerima 6 digit kode OTP.
                </p>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" 
                    class="w-full py-2.5 px-4 bg-sky-500 hover:bg-sky-600 text-white font-semibold text-sm rounded-xl shadow-sm transition duration-150">
                    Kirim Kode OTP
                </button>
            </div>
        </form>

        <!-- Kembali ke Login / Daftar -->
        <div class="mt-6 pt-5 border-t border-slate-100 text-center space-y-2">
            <a href="{{ route('login') }}" class="block text-xs text-slate-500 hover:text-slate-800 font-medium transition">
                ← Kembali ke halaman masuk
            </a>
            <p class="text-xs text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-sky-600 font-semibold hover:text-sky-700 hover:underline">
                    Daftar akun warga
                </a>
            </p>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function switchChannel(channel) {
        const label = document.getElementById('label-contact');
        const input = document.getElementById('contact');
        const hint = document.getElementById('hint-contact');

        if (channel === 'email') {
            label.innerText = 'Alamat Email Terdaftar';
            input.type = 'email';
            input.placeholder = 'nama@email.com';
            hint.innerText = 'Pastikan email aktif dan periksa kotak masuk atau folder spam.';
        } else {
            label.innerText = 'Nomor WhatsApp';
            input.type = 'tel';
            input.placeholder = '08xxxxxxxxxx';
            hint.innerText = 'Pastikan nomor WhatsApp Anda aktif untuk menerima 6 digit kode OTP.';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const selected = document.querySelector('input[name="otp_channel"]:checked');
        if (selected) {
            switchChannel(selected.value);
        }
    });
</script>
@endpush
