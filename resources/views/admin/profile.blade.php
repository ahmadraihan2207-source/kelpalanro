@extends('layouts.admin')

@section('title', 'Profil Akun Admin - Panel Admin')
@section('page_title', 'Profil Akun Saya')
@section('header_title', 'Pengaturan Profil & Foto Administrator')

@section('content')
<div class="space-y-6">

    <!-- FLASH NOTIFIKASI SUKSES / ERROR -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-circle-check text-base text-emerald-600 shrink-0"></i>
                <span class="font-bold">{{ is_array(session('success')) ? (session('success')['pesan'] ?? 'Operasi berhasil disimpan.') : session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1 shadow-2xs">
            <div class="flex items-center gap-2 font-bold">
                <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                <span>Terdapat kesalahan pengisian formulir:</span>
            </div>
            <ul class="list-disc list-inside pl-5 text-[11px] space-y-0.5 text-rose-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 1. KARTU HEADER BANNER PROFIL ADMIN -->
    <div class="bg-slate-900 text-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-800 relative overflow-hidden">
        <!-- Garis Aksen Gradient Tegas di Bagian Atas -->
        <div class="h-1.5 w-full bg-gradient-to-r from-sky-400 via-blue-500 to-indigo-500 absolute top-0 left-0 right-0"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-4 sm:gap-5">
                <!-- Foto Avatar dengan Ring -->
                <div class="relative shrink-0 group">
                    <img id="banner-foto-preview"
                         src="{{ $admin?->pas_foto ? asset(ltrim($admin->pas_foto, '/')) : (file_exists(public_path('images/lurah.jpg')) ? asset('images/lurah.jpg') . '?v=' . filemtime(public_path('images/lurah.jpg')) : 'https://ui-avatars.com/api/?name=' . urlencode($user->nama) . '&background=0284c7&color=fff') }}" 
                         alt="Foto Profil Admin"
                         class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover ring-4 ring-sky-500/30 border-2 border-slate-700 shadow-xl bg-slate-800"
                         onerror="this.src='https://ui-avatars.com/api/?name=Admin+Palanro&background=0284c7&color=fff'">
                </div>

                <div>
                    <div class="flex items-center gap-2 flex-wrap mb-1.5">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-black uppercase tracking-wider bg-sky-500/20 text-sky-300 border border-sky-400/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse"></span>
                            ADMINISTRATOR KELURAHAN
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-mono font-bold bg-slate-800 text-slate-300 border border-slate-700">
                            ID: {{ $user->id_user }}
                        </span>
                    </div>

                    <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight">
                        {{ $user->nama }}
                    </h1>

                    <div class="text-xs text-slate-300 mt-2 flex items-center gap-2.5 flex-wrap font-medium">
                        <span class="inline-flex items-center gap-1.5 bg-slate-800/80 px-2.5 py-1 rounded-lg border border-slate-700 text-slate-300">
                            <i class="fa-regular fa-envelope text-sky-400"></i> {{ $user->email }}
                        </span>
                        @if($admin?->no_hp)
                            <span class="inline-flex items-center gap-1.5 bg-slate-800/80 px-2.5 py-1 rounded-lg border border-slate-700 text-slate-300">
                                <i class="fa-brands fa-whatsapp text-emerald-400"></i> {{ $admin->no_hp }}
                            </span>
                        @endif
                        <span class="inline-flex items-center gap-1.5 bg-slate-800/80 px-2.5 py-1 rounded-lg border border-slate-700 text-slate-300">
                            <i class="fa-solid fa-shield-halved text-amber-400"></i> Hak Akses Penuh
                        </span>
                    </div>
                </div>
            </div>

            <!-- Tombol Pintasan -->
            <div class="flex items-center gap-2.5 flex-wrap">
                <label for="input-foto-admin" class="cursor-pointer px-4 py-2.5 rounded-xl bg-sky-500 hover:bg-sky-400 text-white font-extrabold text-xs shadow-md transition flex items-center gap-2 active:scale-95">
                    <i class="fa-solid fa-camera"></i> Ganti Foto Profil
                </label>
                <a href="{{ route('admin.profil') }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white font-extrabold text-xs border border-slate-700 transition flex items-center gap-2 shadow-xs active:scale-95">
                    <i class="fa-solid fa-landmark text-sky-400"></i> Profil Kelurahan
                </a>
            </div>
        </div>
    </div>

    <!-- 2. FORMULIR KELOLA PROFIL & GANTI FOTO ADMIN -->
    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- KOLOM KIRI: UPLOAD FOTO PROFIL ADMIN (4 Kolom) -->
            <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-5">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-sm font-bold shrink-0">
                        <i class="fa-solid fa-image"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Foto Profil Administrator</h3>
                        <p class="text-[11px] text-slate-400">Foto resmi pimpinan / pengelola sistem</p>
                    </div>
                </div>

                <!-- Preview Frame Foto -->
                <div class="flex flex-col items-center text-center space-y-3">
                    <div class="relative w-44 h-52 rounded-2xl overflow-hidden bg-slate-100 border-2 border-sky-500 shadow-md group">
                        <img id="form-foto-preview"
                             src="{{ $admin?->pas_foto ? asset(ltrim($admin->pas_foto, '/')) : (file_exists(public_path('images/lurah.jpg')) ? asset('images/lurah.jpg') . '?v=' . filemtime(public_path('images/lurah.jpg')) : 'https://ui-avatars.com/api/?name=' . urlencode($user->nama) . '&background=0284c7&color=fff') }}" 
                             alt="Preview Foto Admin"
                             class="w-full h-full object-cover object-top"
                             onerror="this.src='https://ui-avatars.com/api/?name=Admin+Palanro&background=0284c7&color=fff'">
                        
                        <label for="input-foto-admin" class="absolute inset-0 bg-slate-950/60 opacity-0 group-hover:opacity-100 transition flex flex-col items-center justify-center text-white cursor-pointer gap-1.5 p-2">
                            <i class="fa-solid fa-camera text-2xl text-sky-300"></i>
                            <span class="text-[11px] font-bold">Pilih Gambar Baru</span>
                        </label>
                    </div>

                    <!-- Input Berkas Foto -->
                    <div class="w-full">
                        <input type="file" 
                               name="foto" 
                               id="input-foto-admin" 
                               accept="image/*" 
                               onchange="handlePreviewFoto(this)"
                               class="block w-full text-xs text-slate-500 file:mr-2.5 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 cursor-pointer">
                        <span class="text-[10px] text-slate-400 block mt-1.5 leading-relaxed">
                            Format didukung: <strong>JPG, JPEG, PNG, WebP</strong> (Maksimal 3MB).
                        </span>
                    </div>

                    <!-- Info Integrasi Sistem -->
                    <div class="w-full p-3 bg-sky-50/70 border border-sky-100 rounded-xl text-left text-[11px] text-slate-600 space-y-1">
                        <div class="flex items-center gap-1.5 font-bold text-sky-800">
                            <i class="fa-solid fa-circle-info text-sky-600"></i>
                            <span>Sinkronisasi Otomatis</span>
                        </div>
                        <p class="leading-relaxed">
                            Foto profil ini otomatis sinkron pada foto pimpinan Lurah di halaman <strong>Sambutan</strong> dan <strong>Bagan Struktur Organisasi</strong>.
                        </p>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: IDENTITAS & KATA SANDI (8 Kolom) -->
            <div class="lg:col-span-8 space-y-6">

                <!-- KARTU 1: IDENTITAS UTAMA AKUN -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-sm font-bold shrink-0">
                            <i class="fa-solid fa-user-pen"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Identitas Akun Administrator</h3>
                            <p class="text-[11px] text-slate-400">Nama lengkap pejabat, gelar, dan kontak resmi</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <!-- Nama Lengkap & Gelar -->
                        <div class="sm:col-span-2 space-y-1.5">
                            <label for="nama" class="block font-bold text-slate-700">
                                Nama Lengkap & Gelar <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-user-tie text-xs"></i>
                                </span>
                                <input type="text" 
                                       name="nama" 
                                       id="nama" 
                                       required 
                                       value="{{ old('nama', $user->nama) }}" 
                                       placeholder="Contoh: Khaerul Ihwan, S.Kom., M.AP."
                                       class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-900 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                            </div>
                            <span class="text-[10px] text-slate-400 block">Nama ini akan digunakan pada semua dokumen dan laporan resmi</span>
                        </div>

                        <!-- Email Akun -->
                        <div class="space-y-1.5">
                            <label for="email" class="block font-bold text-slate-700">
                                Email Resmi Akun <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-envelope text-xs"></i>
                                </span>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       required 
                                       value="{{ old('email', $user->email) }}" 
                                       placeholder="admin@palanro.id"
                                       class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-200 font-semibold text-slate-900 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                            </div>
                            <span class="text-[10px] text-slate-400 block">Digunakan saat proses login ke Panel Admin</span>
                        </div>

                        <!-- Nomor WhatsApp / HP -->
                        <div class="space-y-1.5">
                            <label for="no_hp" class="block font-bold text-slate-700">
                                Nomor WhatsApp / HP Aktif
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-500">
                                    <i class="fa-brands fa-whatsapp text-sm"></i>
                                </span>
                                <input type="text" 
                                       name="no_hp" 
                                       id="no_hp" 
                                       value="{{ old('no_hp', $admin?->no_hp) }}" 
                                       placeholder="Contoh: 081234567890"
                                       class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-200 font-semibold text-slate-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition">
                            </div>
                            <span class="text-[10px] text-slate-400 block">Untuk konfirmasi darurat dan koordinasi</span>
                        </div>
                    </div>
                </div>

                <!-- KARTU 2: KEAMANAN & GANTI KATA SANDI -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-sm font-bold shrink-0">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Keamanan & Ganti Kata Sandi</h3>
                            <p class="text-[11px] text-slate-400">Kosongkan kolom ini jika Anda tidak ingin mengubah password akun</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <!-- Password Baru -->
                        <div class="space-y-1.5">
                            <label for="password" class="block font-bold text-slate-700">
                                Password Baru
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-key text-xs"></i>
                                </span>
                                <input type="password" 
                                       name="password" 
                                       id="input-password-admin" 
                                       placeholder="Minimal 6 karakter"
                                       class="w-full pl-9 pr-10 py-2.5 rounded-xl border border-slate-200 text-slate-900 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                                <button type="button" 
                                        onclick="toggleLihatPassword('input-password-admin', 'icon-eye-1')"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                    <i id="icon-eye-1" class="fa-solid fa-eye-slash text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Konfirmasi Password Baru -->
                        <div class="space-y-1.5">
                            <label for="password_confirmation" class="block font-bold text-slate-700">
                                Konfirmasi Password Baru
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-shield-check text-xs"></i>
                                </span>
                                <input type="password" 
                                       name="password_confirmation" 
                                       id="input-confirm-admin" 
                                       placeholder="Ketik ulang password baru"
                                       class="w-full pl-9 pr-10 py-2.5 rounded-xl border border-slate-200 text-slate-900 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-100 transition">
                                <button type="button" 
                                        onclick="toggleLihatPassword('input-confirm-admin', 'icon-eye-2')"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                    <i id="icon-eye-2" class="fa-solid fa-eye-slash text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SUBMIT BUTTON BAR -->
                <div class="flex items-center justify-between p-4 bg-white rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] text-slate-500 font-medium">
                        <i class="fa-solid fa-circle-check text-emerald-500 mr-1"></i> Data disimpan langsung ke server
                    </span>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-xs shadow-md transition flex items-center gap-2 active:scale-95 cursor-pointer">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Profil Admin
                    </button>
                </div>

            </div>
        </div>
    </form>

</div>

<script>
    // Preview gambar foto profil langsung ketika dipilih
    function handlePreviewFoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const formPreview = document.getElementById('form-foto-preview');
                const bannerPreview = document.getElementById('banner-foto-preview');
                if (formPreview) formPreview.src = e.target.result;
                if (bannerPreview) bannerPreview.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Toggle visibilitas password
    function toggleLihatPassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input && icon) {
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    }
</script>
@endsection
