<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['maintenance_title'] ?? 'Situs Sedang Dalam Pemeliharaan' }} - {{ $settings['site_name'] ?? 'Kelurahan Palanro' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-barru.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body class="min-h-full bg-slate-900 text-white antialiased flex items-center justify-center p-4 sm:p-6">
    <div class="max-w-xl w-full bg-slate-800/90 border border-slate-700 rounded-3xl p-6 sm:p-10 text-center shadow-2xl relative overflow-hidden">
        <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-sky-500 to-indigo-500 absolute top-0 left-0 right-0"></div>

        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-amber-500/15 border border-amber-400/30 text-amber-400 flex items-center justify-center text-3xl sm:text-4xl mx-auto mb-5">
            <i class="fa-solid fa-screwdriver-wrench"></i>
        </div>

        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-400/30 mb-3">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
            Mode Pemeliharaan
        </span>

        <h1 class="text-xl sm:text-3xl font-black tracking-tight text-white">
            {{ $settings['maintenance_title'] ?? 'Situs Sedang Dalam Pemeliharaan' }}
        </h1>

        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mt-3">
            {{ $settings['maintenance_message'] ?? 'Kami sedang melakukan pemeliharaan layanan untuk meningkatkan kualitas pelayanan. Silakan kunjungi kembali beberapa saat lagi.' }}
        </p>

        @if(!empty($settings['maintenance_start']) || !empty($settings['maintenance_end']))
            <div class="mt-6 p-4 rounded-2xl bg-slate-900/70 border border-slate-700 grid grid-cols-1 sm:grid-cols-2 gap-3 text-left text-xs">
                @if(!empty($settings['maintenance_start']))
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Mulai Pemeliharaan</span>
                        <span class="font-bold text-sky-300 mt-0.5 block">
                            <i class="fa-regular fa-clock mr-1"></i>
                            {{ \Carbon\Carbon::parse($settings['maintenance_start'])->translatedFormat('d M Y, H:i') }} WITA
                        </span>
                    </div>
                @endif
                @if(!empty($settings['maintenance_end']))
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Perkiraan Selesai</span>
                        <span class="font-bold text-emerald-300 mt-0.5 block">
                            <i class="fa-regular fa-calendar-check mr-1"></i>
                            {{ \Carbon\Carbon::parse($settings['maintenance_end'])->translatedFormat('d M Y, H:i') }} WITA
                        </span>
                    </div>
                @endif
            </div>
        @endif

        <div class="mt-7 pt-5 border-t border-slate-700/80 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-slate-400">
            <span>{{ $settings['site_name'] ?? 'Pemerintah Kelurahan Palanro' }}</span>
            <a href="{{ route('login') }}" class="text-sky-400 hover:text-sky-300 font-bold">
                <i class="fa-solid fa-shield-halved mr-1"></i> Masuk Administrator
            </a>
        </div>
    </div>
</body>
</html>
