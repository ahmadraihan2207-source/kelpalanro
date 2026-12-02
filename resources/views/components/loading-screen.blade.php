@props([
    'title' => 'Pemerintah Kelurahan Palanro',
    'subtitle' => 'Kecamatan Mallusetasi, Kabupaten Barru',
    'badge' => 'Portal Pelayanan Publik & Warga',
])

@include('partials.loading-screen', [
    'title' => $title,
    'subtitle' => $subtitle,
    'badge' => $badge,
])
