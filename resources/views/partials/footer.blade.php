<!-- Footer Reusable Komponen (Terhubung Dinamis ke Database & Pengaturan Profil) -->
@php
    $cleanWa = preg_replace('/[^0-9]/', '', $kontakFooter['whatsapp'] ?? '');
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $cleanTelp = preg_replace('/[^0-9+]/', '', $kontakFooter['telepon'] ?? '');
@endphp

<footer class="bg-white border-t border-slate-200/80 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8 text-xs">
            
            <!-- Kolom 1: Identitas Kelurahan -->
            <div class="md:col-span-2">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-9 h-9 flex items-center justify-center flex-shrink-0">
                        <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kabupaten Barru" class="w-full h-full object-contain">
                    </div>
                    <span class="text-sm font-bold text-slate-900">{{ $kontakFooter['nama_kantor'] ?? 'Pemerintah Kelurahan Palanro' }}</span>
                </div>
                <p class="text-slate-500 leading-relaxed max-w-sm mb-4">
                    Kecamatan Mallusetasi, Kabupaten Barru, Provinsi Sulawesi Selatan. Mengedepankan pelayanan prima, transparan, dan terpadu berbasis teknologi untuk kesejahteraan masyarakat.
                </p>
                <div class="text-[11px] text-slate-500 space-y-1.5">
                    <p class="flex items-start">
                        <i class="fa-solid fa-location-dot text-sky-500 mr-2 mt-0.5 shrink-0"></i>
                        <span>{{ $kontakFooter['alamat'] ?? 'Jl. Veteran No. 01, Palanro, Kec. Mallusetasi, Kab. Barru' }}</span>
                    </p>
                    <p class="flex items-center">
                        <i class="fa-regular fa-clock text-sky-500 mr-2 shrink-0"></i>
                        <span>Jam Layanan: <strong>{{ $kontakFooter['jam_layanan'] ?? 'Senin - Jumat, 07.30 - 16.00 WITA' }}</strong></span>
                    </p>
                </div>
            </div>

            <!-- Kolom 2: Navigasi Cepat -->
            <div>
                <h4 class="font-bold text-slate-900 mb-3 uppercase tracking-wider text-[11px]">Menu Layanan</h4>
                <ul class="space-y-2 text-slate-500">
                    <li><a href="{{ route('home') }}#hero" class="hover:text-sky-600 transition">Beranda Utama</a></li>
                    <li><a href="{{ route('profil') }}" class="hover:text-sky-600 transition">Profil Kelurahan</a></li>
                    @if(!Auth::check() || Auth::user()->role !== 'admin')
                        <li><a href="{{ route('layanan') }}" class="hover:text-sky-600 transition">Pengajuan Surat Online</a></li>
                        <li><a href="{{ route('pengaduan') }}" class="hover:text-sky-600 transition">Pengaduan Masyarakat</a></li>
                    @endif
                    <li><a href="{{ route('berita') }}" class="hover:text-sky-600 transition">Kabar & Pengumuman</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Kontak & Bantuan (Dinamis dari Profil Admin) -->
            <div>
                <h4 class="font-bold text-slate-900 mb-3 uppercase tracking-wider text-[11px]">Bantuan & Kontak</h4>
                <ul class="space-y-2.5 text-slate-500">
                    <li>
                        <a href="{{ !empty($cleanWa) ? 'https://wa.me/' . $cleanWa : 'https://wa.me/' }}" target="_blank" class="hover:text-emerald-600 transition flex items-center group">
                            <i class="fa-brands fa-whatsapp text-emerald-500 text-sm mr-2 group-hover:scale-110 transition-transform"></i>
                            <span class="font-semibold">{{ !empty($kontakFooter['whatsapp']) ? 'WhatsApp: ' . $kontakFooter['whatsapp'] : 'Helpdesk WhatsApp' }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:{{ $kontakFooter['email'] ?? 'kelurahan.palanro@barrukab.go.id' }}" class="hover:text-sky-600 transition flex items-center">
                            <i class="fa-regular fa-envelope text-sky-500 mr-2 shrink-0"></i>
                            <span class="truncate">{{ $kontakFooter['email'] ?? 'kelurahan.palanro@barrukab.go.id' }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ !empty($cleanTelp) ? 'tel:' . $cleanTelp : '#' }}" class="hover:text-sky-600 transition flex items-center">
                            <i class="fa-solid fa-phone text-slate-400 mr-2 shrink-0"></i>
                            <span>{{ $kontakFooter['telepon'] ?? '(0427) 123456' }}</span>
                        </a>
                    </li>
                    @if(!empty($kontakFooter['maps_link']))
                        <li class="pt-1">
                            <a href="{{ $kontakFooter['maps_link'] }}" target="_blank" class="text-sky-600 hover:text-sky-700 font-bold inline-flex items-center gap-1">
                                <i class="fa-solid fa-map-location-dot text-xs"></i>
                                <span>Buka Lokasi Google Maps</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

        </div>

        <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 space-y-2 sm:space-y-0 gap-2">
            <div class="flex flex-col sm:flex-row items-center gap-1 sm:gap-2 text-center sm:text-left">
                <span>© {{ date('Y') }} <strong>{{ $kontakFooter['nama_kantor'] ?? 'Pemerintah Kelurahan Palanro' }}</strong>. Hak Cipta Dilindungi.</span>
                <span class="hidden sm:inline text-slate-300">•</span>
                <a href="{{ route('developer') }}" class="inline-flex items-center gap-1 text-[11px] text-slate-500 hover:text-sky-600 transition">
                    <i class="fa-solid fa-code text-sky-600 text-[10px]"></i>
                    <span>Powered by <strong class="text-slate-700 hover:text-sky-600">KKN Universitas Dipa Makassar 2026</strong></span>
                </a>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-[11px]">
                <a href="https://palsibas-ai.web.id/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 hover:text-sky-600 font-bold text-emerald-700">
                    <i class="fa-solid fa-globe text-[10px]"></i>
                    <span>Palsibas</span>
                </a>
                <span>•</span>
                @if(!Auth::check() || Auth::user()->role !== 'warga')
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-sky-600 font-bold text-sky-700">Panel Administrator</a>
                    <span>•</span>
                @endif
                <a href="{{ route('login') }}" class="hover:text-sky-600">Masuk Pegawai / Staf</a>
                <span>•</span>
                <a href="{{ route('register') }}" class="hover:text-sky-600">Pendaftaran Warga</a>
            </div>
        </div>
    </div>
</footer>
