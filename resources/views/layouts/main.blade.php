<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Pemerintah Kelurahan Palanro - Layanan Publik & Informasi Warga')</title>
    
    <!-- Favicon Logo Barru -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-barru.png') }}">
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AOS (Animate On Scroll) CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    @vite(['resources/css/app.css', 'resources/js/app.jsx'])

    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-sky-500 selection:text-white flex flex-col min-h-full overflow-x-clip">

    <!-- Reusable Full Loading Screen -->
    @include('partials.loading-screen')

    <!-- Reusable Navbar Component -->
    @include('partials.navbar')

    <!-- Reusable Flash Notification Alert (Sukses, Gagal, Peringatan) -->
    @include('partials.alerts')

    <!-- Konten Halaman Utama -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Reusable Footer Component -->
    @include('partials.footer')

    <!-- Reusable Floating Nav (Scroll Atas & Bawah di Sudut Kanan Bawah) -->
    @include('partials.floating-nav')

    <!-- AOS (Animate On Scroll) JS -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            AOS.init({
                duration: 750,
                once: true,
                easing: 'ease-out-cubic'
            });
        });
    </script>

    @stack('scripts')
</body>
</html>

