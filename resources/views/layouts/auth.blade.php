<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Layanan Mandiri') - Kelurahan Palanro</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body class="h-full bg-gradient-to-b from-sky-50/40 via-white to-slate-50 text-slate-800 antialiased flex flex-col justify-between selection:bg-sky-500 selection:text-white">

    <!-- Reusable Full Loading Screen -->
    @include('partials.loading-screen', [
        'badge' => 'Portal Layanan Mandiri Warga'
    ])

    <!-- Minimal Header / Brand -->
    <header class="pt-8 pb-4 text-center">
        <a href="{{ route('home') }}" class="inline-flex flex-col items-center group">
            <div class="w-16 h-16 flex items-center justify-center mb-2.5 group-hover:scale-105 transition-transform duration-200">
                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kabupaten Barru" class="w-full h-full object-contain">
            </div>
            <h1 class="text-sm font-bold tracking-tight text-slate-900 uppercase">
                Pemerintah Kelurahan Palanro
            </h1>
            <p class="text-xs text-slate-500 font-medium">
                Kecamatan Mallusetasi, Kabupaten Barru
            </p>
        </a>
    </header>

    <!-- Main Container -->
    <main class="flex-grow flex items-center justify-center px-4 py-4 sm:px-6">
        <div class="w-full">
            @include('partials.alerts', ['alertWrapperClass' => 'max-w-[480px] mx-auto mb-4'])

            @yield('content')
        </div>
    </main>

    <!-- Minimal Clean Footer -->
    <footer class="py-6 text-center text-xs text-slate-400">
        <div class="max-w-md mx-auto px-4 flex flex-col sm:flex-row items-center justify-center space-y-1 sm:space-y-0 sm:space-x-3">
            <span>© {{ date('Y') }} Kelurahan Palanro</span>
            <span class="hidden sm:inline text-slate-300">•</span>
            <span>Pelayanan Publik Terpadu</span>
            <span class="hidden sm:inline text-slate-300">•</span>
            <a href="https://wa.me/" target="_blank" class="hover:text-sky-600 transition">Bantuan</a>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
