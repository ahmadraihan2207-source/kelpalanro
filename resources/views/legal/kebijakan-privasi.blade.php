@extends('layouts.main')

@section('title', 'Kebijakan Privasi - Kelurahan Palanro')

@section('content')
<section class="py-12 sm:py-16 bg-slate-50 min-h-[70vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 sm:p-10 space-y-6">
            <div class="border-b border-slate-100 pb-5">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-50 text-sky-700 border border-sky-200 text-xs font-bold mb-3">
                    <i class="fa-solid fa-shield-halved"></i> Dokumen Resmi Layanan Digital
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Kebijakan Privasi</h1>
                <p class="text-xs text-slate-500 mt-1">Portal Layanan Digital Pemerintah Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru</p>
            </div>

            <div class="space-y-5 text-sm text-slate-700 leading-relaxed">
                <div>
                    <h2 class="text-base font-bold text-slate-900 mb-1.5">1. Informasi yang Kami Kumpulkan</h2>
                    <p>Portal Kelurahan Palanro mengumpulkan data identitas kependudukan yang Anda serahkan secara sukarela saat pendaftaran dan pengajuan layanan administrasi, meliputi nama lengkap, NIK, alamat, nomor WhatsApp/telepon, alamat email, serta dokumen pendukung seperti KTP, Kartu Keluarga, Pas Foto, dan Akta Kelahiran.</p>
                </div>

                <div>
                    <h2 class="text-base font-bold text-slate-900 mb-1.5">2. Penggunaan Data</h2>
                    <p>Seluruh data dan dokumen digunakan semata-mata untuk keperluan verifikasi kependudukan, penerbitan surat keterangan resmi kelurahan, penanganan pengaduan warga, serta pengiriman pemberitahuan status layanan kepada pemohon.</p>
                </div>

                <div>
                    <h2 class="text-base font-bold text-slate-900 mb-1.5">3. Integrasi Google Drive</h2>
                    <p>Apabila Anda memilih untuk menghubungkan akun Google Drive melalui halaman Profil Saya, portal ini hanya meminta izin terbatas (<code class="px-1.5 py-0.5 rounded bg-slate-100 text-xs">drive.file</code> dan alamat email Google) untuk:</p>
                    <ul class="list-disc pl-5 mt-2 space-y-1">
                        <li>Membuat folder khusus <strong>Kelurahan Palanro - Berkas Warga</strong> di Google Drive pribadi Anda.</li>
                        <li>Mencadangkan dokumen kependudukan yang Anda unggah serta salinan surat resmi yang telah disetujui oleh petugas kelurahan.</li>
                    </ul>
                    <p class="mt-2">Portal ini tidak membaca, mengubah, atau menghapus berkas lain di luar berkas yang dibuat oleh aplikasi ini, dan tidak membagikan data Google Anda kepada pihak ketiga mana pun. Anda dapat memutuskan hubungan Google Drive kapan saja melalui halaman Profil Saya.</p>
                </div>

                <div>
                    <h2 class="text-base font-bold text-slate-900 mb-1.5">4. Keamanan &amp; Kontak</h2>
                    <p>Dokumen kependudukan warga disimpan secara tertutup dan hanya dapat diakses oleh pemilik akun serta petugas berwenang Kelurahan Palanro. Pertanyaan terkait privasi dapat disampaikan ke Kantor Kelurahan Palanro melalui email <a href="mailto:kelurahanpalanro@barrukab.go.id" class="text-sky-600 font-semibold hover:underline">kelurahanpalanro@barrukab.go.id</a>.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
