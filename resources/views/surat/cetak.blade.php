<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pengajuan->jenis_surat ?? 'Format Surat Resmi' }} - Kelurahan Palanro</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-barru.png') }}">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        /* Basic reset and paper layout */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Calibri, 'Segoe UI', Arial, Helvetica, sans-serif;
            font-size: 12pt;
            line-height: 1.35;
            color: #000;
            background-color: #f1f5f9;
        }

        /* Toolbar Screen Only */
        .toolbar-wrapper {
            position: sticky;
            top: 0;
            z-index: 1000;
            background-color: #0f172a;
            color: #fff;
            padding: 10px 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 13px;
        }

        .toolbar-left, .toolbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-toolbar {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }

        .btn-back {
            background-color: #334155;
            color: #e2e8f0;
        }
        .btn-back:hover {
            background-color: #475569;
            color: #fff;
        }

        .btn-print {
            background-color: #0284c7;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(2, 132, 199, 0.4);
        }
        .btn-print:hover {
            background-color: #0369a1;
        }

        .tab-btn {
            background-color: #1e293b;
            color: #94a3b8;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
            transition: all 0.2s;
            border: 1px solid #334155;
        }
        .tab-btn:hover {
            background-color: #334155;
            color: #fff;
        }
        .tab-btn.active {
            background-color: #0284c7;
            color: #ffffff;
            border-color: #0284c7;
        }

        /* Printable Sheet / Document Container (F4 untuk N2, A4 untuk lainnya) */
        .paper-container {
            max-width: {{ $template == 'n2' ? '215mm' : '210mm' }};
            min-height: {{ $template == 'n2' ? '330mm' : '297mm' }};
            margin: 25px auto;
            background: #ffffff;
            padding: 20mm 25mm 20mm 25mm;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            position: relative;
        }

        /* Semua isi surat menggunakan font Calibri, sedangkan judul jenis surat menggunakan Times New Roman */
        .surat-word-calibri {
            font-family: Calibri, 'Segoe UI', Arial, Helvetica, sans-serif;
        }
        .surat-word-calibri h1,
        .surat-word-calibri h2,
        .surat-word-calibri h3,
        .surat-word-calibri p,
        .surat-word-calibri td,
        .surat-word-calibri th,
        .surat-word-calibri span,
        .surat-word-calibri div,
        .surat-word-calibri table {
            font-family: Calibri, 'Segoe UI', Arial, Helvetica, sans-serif !important;
        }
        .surat-word-calibri .judul-surat h2,
        .surat-word-calibri .judul-surat-tnr {
            font-family: 'Times New Roman', Times, serif !important;
        }

        /* Header / Kop Resmi Kelurahan Palanro */
        .kop-surat {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            margin-bottom: 8px;
        }

        .kop-logo {
            position: absolute;
            left: 5px;
            top: 0;
            width: 75px;
            height: 90px;
            object-fit: contain;
        }

        .kop-teks {
            text-align: center;
            width: 100%;
            padding-left: 70px;
            padding-right: 20px;
        }

        .kop-teks h3 {
            font-size: 13pt;
            font-weight: normal;
            letter-spacing: 0.5px;
            margin-bottom: 1px;
            text-transform: uppercase;
        }

        .kop-teks h2 {
            font-size: 10.5pt;
            font-weight: normal;
            letter-spacing: 0.5px;
            margin-bottom: 1px;
            text-transform: uppercase;
        }

        .kop-teks h1 {
            font-size: 15pt;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 2px;
            text-transform: uppercase;
        }

        .kop-teks p {
            font-size: 10pt;
            font-style: normal;
        }

        /* Garis KOP: Garis tipis diatas, garis tebal dibawah sesuai foto resmi */
        .kop-garis {
            margin-top: 8px;
            margin-bottom: 16px;
        }
        .kop-garis-tipis {
            border-top: 1px solid #000;
            margin-bottom: 2.5px;
            width: 100%;
        }
        .kop-garis-tebal {
            border-top: 3.5px solid #000;
            width: 100%;
        }
        .kop-garis:empty {
            border-top: 1px solid #000;
            border-bottom: 3.5px solid #000;
            height: 3px;
        }

        /* Header Dokumen Lampiran Dirjen (Model N1, N2, N4, N5) */
        .lampiran-dirjen {
            font-size: 11pt;
            font-weight: bold;
            line-height: 1.35;
            margin-bottom: 16px;
        }
        .lampiran-dirjen-title {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .model-badge {
            float: right;
            font-size: 12pt;
            font-weight: bold;
        }

        /* Judul Surat */
        .judul-surat {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 16px;
        }

        .judul-surat h2,
        .judul-surat-tnr {
            font-family: 'Times New Roman', Times, serif !important;
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .judul-surat p {
            font-size: 11pt;
        }

        /* Data table alignment */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            margin-bottom: 8px;
            font-size: 11.5pt;
        }

        .data-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        .data-table .col-num {
            width: 24px;
            text-align: left;
        }
        .data-table .col-label {
            width: 215px;
        }
        .data-table .col-colon {
            width: 15px;
            text-align: center;
        }
        .data-table .col-value {
            text-align: justify;
        }

        /* Tabel Surat Keterangan / Arsip Resmi Standar Kelurahan */
        .table-arsip {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 11.5pt;
            font-family: Calibri, 'Segoe UI', Arial, Helvetica, sans-serif;
            margin-bottom: 14px;
        }

        .table-arsip .col-arsip-label,
        .col-arsip-label {
            width: 210px;
            min-width: 210px;
            font-family: Calibri, 'Segoe UI', Arial, Helvetica, sans-serif;
            font-weight: normal;
            text-transform: uppercase;
            white-space: nowrap;
            padding: 3px 0;
            vertical-align: top;
        }

        .label-arsip-text {
            display: inline-block;
            font-family: Calibri, 'Segoe UI', Arial, Helvetica, sans-serif;
            text-transform: uppercase;
        }

        .label-arsip-long {
            letter-spacing: normal !important;
            word-spacing: normal !important;
        }

        .table-arsip .col-arsip-colon,
        .col-arsip-colon {
            width: 20px;
            min-width: 20px;
            text-align: center;
            padding: 3px 0;
            vertical-align: top;
            font-family: Calibri, 'Segoe UI', Arial, Helvetica, sans-serif;
        }

        .table-arsip .col-arsip-value,
        .col-arsip-value {
            padding: 3px 0 3px 8px;
            vertical-align: top;
            font-family: Calibri, 'Segoe UI', Arial, Helvetica, sans-serif;
        }

        .indent-sub {
            padding-left: 20px;
        }

        p.paragraf {
            text-align: justify;
            text-indent: 32px;
            margin-top: 10px;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        /* Tanda Tangan Section */
        .ttd-wrapper {
            margin-top: 25px;
            display: flex;
            justify-content: flex-end;
            page-break-inside: avoid;
        }

        .ttd-dual {
            display: flex;
            justify-content: space-between;
            width: 100%;
            margin-top: 25px;
            page-break-inside: avoid;
        }

        .ttd-triple {
            display: flex;
            justify-content: space-between;
            width: 100%;
            margin-top: 25px;
            page-break-inside: avoid;
        }

        .ttd-box {
            text-align: center;
            min-width: 210px;
            font-size: 11pt;
        }

        .ttd-space {
            height: 65px;
        }

        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
        }

        /* Print styles */
        @media print {
            body {
                background: none !important;
                color: #000 !important;
            }
            .no-print {
                display: none !important;
            }
            .paper-container {
                margin: 0 !important;
                padding: 10mm 15mm !important;
                box-shadow: none !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            @page {
                size: {{ $template == 'n2' ? '215mm 330mm' : 'A4 portrait' }};
                margin: 10mm 15mm 10mm 15mm;
            }
        }
    </style>
</head>
<body>

    <!-- SCREEN ONLY: CONTROL TOOLBAR -->
    <div class="toolbar-wrapper no-print">
        <div class="toolbar-left">
            <a href="{{ route('layanan') }}" class="btn-toolbar btn-back">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Layanan
            </a>
            <span style="color: #64748b;">|</span>
            <span style="color: #94a3b8; font-size: 11px;">
                Dokumen: <strong style="color: #fff;">{{ $pengajuan->jenis_surat ?? 'Format Resmi' }}</strong>
                @if($is_preview)
                    <span style="background-color: #0369a1; color: #fff; padding: 2px 6px; border-radius: 4px; font-size: 10px; margin-left: 4px;">CONTOH FORMAT CETAK</span>
                @else
                    <span style="background-color: #059669; color: #fff; padding: 2px 6px; border-radius: 4px; font-size: 10px; margin-left: 4px;">TIKET: {{ $pengajuan->id_pengajuan }}</span>
                @endif
                <span style="background-color: #1e293b; color: #38bdf8; padding: 2px 6px; border-radius: 4px; font-size: 10px; margin-left: 6px; border: 1px solid #334155;">
                    <i class="fa-regular fa-file"></i> KERTAS: {{ $template == 'n2' ? 'F4 (FOLIO)' : 'A4' }}
                </span>
            </span>
        </div>

        <!-- Control Buttons -->
        <div class="toolbar-right">
            @if(!$is_preview)
                <button type="button" onclick="bukaModalTtd('lurah')" class="btn-toolbar" style="background: #0369a1; color: #ffffff; border: 1px solid #075985; font-weight: bold; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-signature"></i> TTD Lurah
                </button>
                <button type="button" onclick="bukaModalTtd('seksi_tapem')" class="btn-toolbar" style="background: #165b33; color: #ffffff; border: 1px solid #14532d; font-weight: bold; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-signature"></i> TTD Kasi Pemerintahan
                </button>
            @endif

            <button type="button" onclick="window.print()" class="btn-toolbar btn-print">
                <i class="fa-solid fa-print"></i> Cetak Dokumen / Simpan PDF
            </button>
        </div>
    </div>

    <!-- PRINTABLE PAPER CONTAINER -->
    <div class="paper-container surat-word-calibri">
        @php
            $resolveSigner = function (?string $jabatan = null, ?string $nama = null) use ($signature_lurah, $signature_kasi_tapem): array {
                $j = strtolower((string) $jabatan);
                $n = strtolower((string) $nama);
                $isLurah = str_contains($j, 'lurah') && !str_contains($j, 'sekretaris');
                if (! $isLurah && $j === '' && str_contains($n, 'khaerul')) {
                    $isLurah = true;
                }

                if ($isLurah) {
                    return [
                        'target' => 'lurah',
                        'img_class' => 'img-ttd-lurah',
                        'src' => !empty($signature_lurah) ? asset($signature_lurah) : '',
                        'has_sig' => !empty($signature_lurah),
                        'alt' => 'Tanda Tangan Digital Lurah Palanro',
                    ];
                }

                return [
                    'target' => 'seksi_tapem',
                    'img_class' => 'img-ttd-kasi',
                    'src' => !empty($signature_kasi_tapem) ? asset($signature_kasi_tapem) : '',
                    'has_sig' => !empty($signature_kasi_tapem),
                    'alt' => 'Tanda Tangan Digital Kasi Pemerintahan',
                ];
            };
        @endphp

        {{-- ========================================================================= --}}
        {{-- TEMPLATE 1: MODEL N1 - FORMULIR PENGANTAR NIKAH (SESUAI FOTO 5)           --}}
        {{-- ========================================================================= --}}
        @if($template == 'n1')
            <div class="lampiran-dirjen" style="font-weight: normal; font-size: 9.5pt; line-height: 1.2; margin-bottom: 4px;">
                LAMPIRAN V<br>
                KEPUTUSAN DIREKTUR JENDERAL BIMBINGAN MASYARAKAT ISLAM<br>
                NOMOR 473 TAHUN 2021<br>
                TENTANG<br>
                PETUNJUK TEKNIS PELAKSANAAN PENCATATAN NIKAH
            </div>

            <div style="text-align: center; margin-bottom: 2px;">
                <h3 style="font-size: 10.5pt; font-weight: bold; text-transform: uppercase; text-decoration: underline; margin: 0;">FORMULIR PENGANTAR NIKAH</h3>
            </div>

            <div style="text-align: right; font-size: 10.5pt; font-weight: bold; margin-bottom: 4px;">
                Model N1
            </div>

            <div style="text-align: left; font-size: 10.5pt; margin-bottom: 10px; line-height: 1.25; font-weight: normal;">
                <table style="width: auto; border-collapse: collapse; font-weight: normal;">
                    <tr>
                        <td style="width: 215px; padding: 1px 0;">KANTOR DESA / KELURAHAN</td>
                        <td style="width: 15px; text-align: center; padding: 1px 0;">:</td>
                        <td style="padding: 1px 0;">PALANRO</td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 0;">KECAMATAN</td>
                        <td style="text-align: center; padding: 1px 0;">:</td>
                        <td style="padding: 1px 0;">MALLUSETASI</td>
                    </tr>
                    <tr>
                        <td style="padding: 1px 0;">KABUPATEN / KOTA</td>
                        <td style="text-align: center; padding: 1px 0;">:</td>
                        <td style="padding: 1px 0;">BARRU</td>
                    </tr>
                </table>
            </div>

            <div class="judul-surat" style="margin-bottom: 10px;">
                <h2 style="font-size: 11pt; text-decoration: underline; font-weight: bold; margin: 0;">PENGANTAR NIKAH</h2>
                <p style="font-size: 10.5pt; margin-top: 2px; font-weight: normal;">
                    Nomor : 472.2.21/&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/Kel. Palanro
                </p>
            </div>

            <p style="margin-bottom: 4px; font-weight: bold; font-size: 10.5pt;">Yang bertanda tangan di bawah ini menjelaskan dengan sesungguhnya bahwa :</p>

            <table class="data-table" style="font-size: 10.5pt; margin-bottom: 4px;">
                <tr>
                    <td class="col-num" style="width: 22px; padding: 1.5px 0;">1.</td>
                    <td class="col-label" style="width: 250px; padding: 1.5px 0;">Nama</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : strtoupper($warga->nama) }}</td>
                </tr>
                <tr>
                    <td class="col-num" style="width: 22px; padding: 1.5px 0;">2.</td>
                    <td class="col-label" style="width: 250px; padding: 1.5px 0;">Nomor Induk Kependudukan (NIK)</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : $warga->nik }}</td>
                </tr>
                <tr>
                    <td class="col-num" style="width: 22px; padding: 1.5px 0;">3.</td>
                    <td class="col-label" style="width: 250px; padding: 1.5px 0;">Jenis Kelamin</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : strtoupper($warga->jenis_kelamin) }}</td>
                </tr>
                <tr>
                    <td class="col-num" style="width: 22px; padding: 1.5px 0;">4.</td>
                    <td class="col-label" style="width: 250px; padding: 1.5px 0;">Tempat dan tanggal lahir</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : ($warga->tempat_lahir ? strtoupper($warga->tempat_lahir) . ',' . ($warga->tanggal_lahir ? $warga->tanggal_lahir->translatedFormat('d-m-Y') : '-') : '') }}</td>
                </tr>
                <tr>
                    <td class="col-num" style="width: 22px; padding: 1.5px 0;">5.</td>
                    <td class="col-label" style="width: 250px; padding: 1.5px 0;">Kewarganegaraan</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">INDONESIA</td>
                </tr>
                <tr>
                    <td class="col-num" style="width: 22px; padding: 1.5px 0;">6.</td>
                    <td class="col-label" style="width: 250px; padding: 1.5px 0;">Agama</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">ISLAM</td>
                </tr>
                <tr>
                    <td class="col-num" style="width: 22px; padding: 1.5px 0;">7.</td>
                    <td class="col-label" style="width: 250px; padding: 1.5px 0;">Pekerjaan</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : strtoupper($warga->pekerjaan ?? '-') }}</td>
                </tr>
                <tr>
                    <td class="col-num" style="width: 22px; padding: 1.5px 0;">8.</td>
                    <td class="col-label" style="width: 250px; padding: 1.5px 0;">Alamat</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : strtoupper($warga->alamat) }}</td>
                </tr>
                <tr>
                    <td class="col-num" style="width: 22px; padding: 1.5px 0;">9.</td>
                    <td class="col-label" style="width: 250px; padding: 1.5px 0;">Status Pernikahan</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;"></td>
                </tr>
                <tr>
                    <td class="col-num" style="width: 22px; padding: 1.5px 0;"></td>
                    <td class="col-label" style="width: 250px; padding: 1.5px 0; padding-left: 12px;">a. Laki-laki : Jejaka, Duda,</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : ($warga->jenis_kelamin == 'Laki-laki' ? strtoupper($warga->status_pernikahan ?? 'JEJAKA') : '-') }}</td>
                </tr>
                <tr>
                    <td class="col-num" style="width: 22px; padding: 1.5px 0;"></td>
                    <td class="col-label" style="width: 250px; padding: 1.5px 0; padding-left: 12px;">b. atau beristri ke .....</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : '-' }}</td>
                </tr>
                <tr>
                    <td class="col-num" style="width: 22px; padding: 1.5px 0;"></td>
                    <td class="col-label" style="width: 250px; padding: 1.5px 0; padding-left: 12px;">c. Perempuan : Perawan, Janda</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : ($warga->jenis_kelamin == 'Perempuan' ? strtoupper($warga->status_pernikahan ?? 'PERAWAN') : '-') }}</td>
                </tr>
                <tr>
                    <td class="col-num" style="width: 22px; padding: 1.5px 0;">10.</td>
                    <td class="col-label" style="width: 250px; padding: 1.5px 0;">Nama isteri/ suami terdahulu</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : ($warga->nama_istri_suami_terdahulu ?: '-') }}</td>
                </tr>
            </table>

            <p style="margin-top: 4px; margin-bottom: 2px; font-weight: bold; text-decoration: underline; font-size: 10.5pt;">
                Adalah benar anak dari pernikahan seorang pria
            </p>
            <table class="data-table" style="font-size: 10.5pt; margin-bottom: 4px;">
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Nama Lengkap dan alias</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : strtoupper($warga->nama_ayah ?? '') }}</td>
                </tr>
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Nomor Induk Kependudukan ( NIK )</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : ($warga->nik_ayah ?? '7311051508650002') }}</td>
                </tr>
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Tempat dan tanggal lahir</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : (strtoupper($warga->tempat_lahir_ayah ?? 'BARRU') . ',' . ($warga->tanggal_lahir_ayah ? $warga->tanggal_lahir_ayah->translatedFormat('d-m-Y') : '15-08-1965')) }}</td>
                </tr>
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Kewarganegaraan</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">INDONESIA</td>
                </tr>
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Agama</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">ISLAM</td>
                </tr>
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Pekerjaan</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : strtoupper($warga->pekerjaan_ayah ?? 'WIRASWASTA') }}</td>
                </tr>
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Alamat</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : strtoupper($warga->alamat_ayah ?? $warga->alamat) }}</td>
                </tr>
            </table>

            <p style="margin-top: 4px; margin-bottom: 2px; font-weight: bold; text-decoration: underline; font-size: 10.5pt;">
                dengan seorang wanita
            </p>
            <table class="data-table" style="font-size: 10.5pt; margin-bottom: 6px;">
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Nama Lengkap dan alias</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : strtoupper($warga->nama_ibu ?? '') }}</td>
                </tr>
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Nomor Induk Kependudukan ( NIK )</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : ($warga->nik_ibu ?? '7311054510700003') }}</td>
                </tr>
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Tempat dan tanggal lahir</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : (strtoupper($warga->tempat_lahir_ibu ?? 'PALANRO') . ',' . ($warga->tanggal_lahir_ibu ? $warga->tanggal_lahir_ibu->translatedFormat('d-m-Y') : '05-10-1970')) }}</td>
                </tr>
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Kewarganegaraan</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">INDONESIA</td>
                </tr>
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Agama</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">ISLAM</td>
                </tr>
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Pekerjaan</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : strtoupper($warga->pekerjaan_ibu ?? 'MRT') }}</td>
                </tr>
                <tr>
                    <td class="col-label" style="width: 272px; padding: 1.5px 0;">Alamat</td>
                    <td class="col-colon" style="padding: 1.5px 0;">:</td>
                    <td class="col-value" style="padding: 1.5px 0;">{{ $is_preview ? '' : strtoupper($warga->alamat_ibu ?? $warga->alamat) }}</td>
                </tr>
            </table>

            <p style="margin-top: 6px; margin-bottom: 10px; text-align: left; text-indent: 0; font-size: 10.5pt; line-height: 1.35;">
                Demikian, surat pengantar ini dibuat dengan mengingat sumpah jabatan dan untuk dipergunakan sebagaimana mestinya.
            </p>

            <div class="ttd-wrapper" style="margin-top: 12px; display: flex; justify-content: flex-end;">
                <div class="ttd-box" style="text-align: left; min-width: 250px; font-size: 10.5pt; font-weight: bold;">
                    <p style="margin: 0 0 2px 0;">Palanro, {{ $tanggal_surat }}</p>
                    <p style="font-weight: bold; margin: 0 0 8px 0;">KASI TATA PEMERINTAHAN</p>
                    @include('surat.partials.ttd-img', [
                        'jabatan' => 'KASI TATA PEMERINTAHAN',
                        'nama' => $pejabat_kasi ?? 'SARRAPA,S.Sos',
                        'imgId' => 'img-ttd-n1',
                    ])
                    <div style="text-align: left; margin-top: 4px;">
                        <p class="ttd-nama" style="font-weight: bold; text-decoration: underline; font-size: 10.5pt; margin: 0; line-height: 1.35;">{{ $pejabat_kasi ?? 'SARRAPA,S.Sos' }}</p>
                        <p style="font-weight: bold; font-size: 10.5pt; margin: 0; line-height: 1.35;">Nip.{{ $nip_kasi ?? '19800416 200901 2 004' }}</p>
                    </div>
                </div>
            </div>

        {{-- ========================================================================= --}}
        {{-- TEMPLATE 2: PENGANTAR CATIN SEHAT KE PUSKESMAS PALANRO (SESUAI FOTO RESMI) --}}
        {{-- ========================================================================= --}}
        @elseif($template == 'catin')
            <!-- KOP RESMI PEMERINTAH KABUPATEN BARRU -->
            <div class="kop-surat" style="margin-bottom: 2px;">
                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kabupaten Barru" class="kop-logo">
                <div class="kop-teks">
                    <h3 style="font-weight: normal; font-size: 14pt; margin: 0 0 1px 0; text-transform: uppercase;">PEMERINTAH KABUPATEN BARRU</h3>
                    <h2 style="font-weight: normal; font-size: 15pt; margin: 0 0 1px 0; text-transform: uppercase;">KECAMATAN MALLUSETASI</h2>
                    <h1 style="font-weight: bold; font-size: 16pt; margin: 0 0 2px 0; text-transform: uppercase;">KELURAHAN PALANRO</h1>
                    <p style="margin: 0; text-align: center; font-size: 10pt; font-weight: normal;">Jl. Veteran No. 01 Palanro</p>
                </div>
            </div>
            <div style="text-align: right; font-weight: bold; font-size: 10pt; margin-top: 2px; margin-bottom: 4px;">
                Kode Pos : 90753
            </div>
            <div class="kop-garis" style="margin-top: 2px; margin-bottom: 14px;">
                <div class="kop-garis-tipis"></div>
                <div class="kop-garis-tebal"></div>
            </div>

            <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 11pt;">
                <div>
                    <table>
                        <tr>
                            <td style="width: 70px;">Nomor</td>
                            <td style="width: 15px;">:</td>
                            <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/KEL. PALANRO</td>
                        </tr>
                        <tr>
                            <td>Lamp</td>
                            <td>:</td>
                            <td>-</td>
                        </tr>
                        <tr>
                            <td>Perihal</td>
                            <td>:</td>
                            <td>Pelayanan Catin Sehat</td>
                        </tr>
                    </table>
                </div>
                <div style="text-align: left; min-width: 200px;">
                    <p>Palanro, {{ $tanggal_surat }}</p>
                    <br>
                    <p>Kepada,</p>
                    <p>Yth. Kepala UPT Puskesmas</p>
                    <p>Palanro</p>
                    <p>di-</p>
                    <p style="padding-left: 20px;">Tempat</p>
                </div>
            </div>

            <p style="margin-top: 14px; margin-bottom: 10px; margin-left: 25px;">
                Dengan hormat di minta bantuan saudara (i), agar calon pengantin :
            </p>

            @php
                $namaIstriCatin = $detail['catin']['istri']['nama'] ?? ($pasangan['nama'] ?: ($warga->jenis_kelamin === 'Perempuan' ? $warga->nama : ($is_preview ? '' : '-')));
                $ttlIstriCatin = !empty($detail['catin']['istri']['tempat_lahir']) && $detail['catin']['istri']['tempat_lahir'] !== '-'
                    ? strtoupper($detail['catin']['istri']['tempat_lahir']) . ', ' . ($detail['catin']['istri']['tanggal_lahir'] ?? '')
                    : ($warga->jenis_kelamin === 'Perempuan' 
                        ? strtoupper($warga->tempat_lahir) . ', ' . ($warga->tanggal_lahir ? $warga->tanggal_lahir->translatedFormat('d-m-Y') : '-')
                        : ($pasangan['tempat_lahir'] ? strtoupper($pasangan['tempat_lahir']) . ', ' . $pasangan['tanggal_lahir'] : ($is_preview ? '' : '-')));
                $pekerjaanIstriCatin = $detail['catin']['istri']['pekerjaan'] ?? ($pasangan['pekerjaan'] ?: ($warga->jenis_kelamin === 'Perempuan' ? $warga->pekerjaan : ($is_preview ? '' : '-')));
                $alamatIstriCatin = $detail['catin']['istri']['alamat'] ?? ($pasangan['alamat'] ?: ($warga->jenis_kelamin === 'Perempuan' ? $warga->alamat : ($is_preview ? '' : '-')));

                $namaSuamiCatin = $detail['catin']['suami']['nama'] ?? ($warga->jenis_kelamin === 'Laki-laki' ? $warga->nama : ($pasangan['nama'] ?: ($is_preview ? '' : '-')));
                $ttlSuamiCatin = !empty($detail['catin']['suami']['tempat_lahir']) && $detail['catin']['suami']['tempat_lahir'] !== '-'
                    ? strtoupper($detail['catin']['suami']['tempat_lahir']) . ', ' . ($detail['catin']['suami']['tanggal_lahir'] ?? '')
                    : ($warga->jenis_kelamin === 'Laki-laki'
                        ? strtoupper($warga->tempat_lahir) . ', ' . ($warga->tanggal_lahir ? $warga->tanggal_lahir->translatedFormat('d-m-Y') : '-')
                        : ($pasangan['tempat_lahir'] ? strtoupper($pasangan['tempat_lahir']) . ', ' . $pasangan['tanggal_lahir'] : ($is_preview ? '' : '-')));
                $pekerjaanSuamiCatin = $detail['catin']['suami']['pekerjaan'] ?? ($warga->jenis_kelamin === 'Laki-laki' ? $warga->pekerjaan : ($pasangan['pekerjaan'] ?: ($is_preview ? '' : '-')));
                $alamatSuamiCatin = $detail['catin']['suami']['alamat'] ?? ($warga->jenis_kelamin === 'Laki-laki' ? $warga->alamat : ($pasangan['alamat'] ?: ($is_preview ? '' : '-')));
            @endphp

            <!-- A. Istri -->
            <div style="margin-left: 0; margin-bottom: 8px;">
                <p style="font-weight: normal; margin-bottom: 2px;">A. Istri</p>
                <table class="data-table" style="margin-left: 15px; font-weight: normal;">
                    <tr>
                        <td class="col-num" style="width: 20px; font-weight: normal;">1.</td>
                        <td class="col-label" style="width: 180px; font-weight: normal;">Nama</td>
                        <td class="col-colon" style="font-weight: normal;">:</td>
                        <td class="col-value" style="font-weight: normal;">{{ strtoupper($namaIstriCatin) }}</td>
                    </tr>
                    <tr>
                        <td class="col-num" style="font-weight: normal;">2.</td>
                        <td class="col-label" style="font-weight: normal;">Tempat/Tgl Lahir</td>
                        <td class="col-colon" style="font-weight: normal;">:</td>
                        <td class="col-value" style="font-weight: normal;">{{ strtoupper($ttlIstriCatin) }}</td>
                    </tr>
                    <tr>
                        <td class="col-num" style="font-weight: normal;">3.</td>
                        <td class="col-label" style="font-weight: normal;">Pekerjaan</td>
                        <td class="col-colon" style="font-weight: normal;">:</td>
                        <td class="col-value" style="font-weight: normal;">{{ strtoupper($pekerjaanIstriCatin) }}</td>
                    </tr>
                    <tr>
                        <td class="col-num" style="font-weight: normal;">4.</td>
                        <td class="col-label" style="font-weight: normal;">Alamat</td>
                        <td class="col-colon" style="font-weight: normal;">:</td>
                        <td class="col-value" style="font-weight: normal;">{{ strtoupper($alamatIstriCatin) }}</td>
                    </tr>
                </table>
            </div>

            <!-- B. Suami -->
            <div style="margin-left: 0; margin-bottom: 12px;">
                <p style="font-weight: normal; margin-bottom: 2px;">B. Suami</p>
                <table class="data-table" style="margin-left: 15px; font-weight: normal;">
                    <tr>
                        <td class="col-num" style="width: 20px; font-weight: normal;">1.</td>
                        <td class="col-label" style="width: 180px; font-weight: normal;">Nama</td>
                        <td class="col-colon" style="font-weight: normal;">:</td>
                        <td class="col-value" style="font-weight: normal;">{{ strtoupper($namaSuamiCatin) }}</td>
                    </tr>
                    <tr>
                        <td class="col-num" style="font-weight: normal;">2.</td>
                        <td class="col-label" style="font-weight: normal;">Tempat/Tgl Lahir</td>
                        <td class="col-colon" style="font-weight: normal;">:</td>
                        <td class="col-value" style="font-weight: normal;">{{ strtoupper($ttlSuamiCatin) }}</td>
                    </tr>
                    <tr>
                        <td class="col-num" style="font-weight: normal;">3.</td>
                        <td class="col-label" style="font-weight: normal;">Pekerjaan</td>
                        <td class="col-colon" style="font-weight: normal;">:</td>
                        <td class="col-value" style="font-weight: normal;">{{ strtoupper($pekerjaanSuamiCatin) }}</td>
                    </tr>
                    <tr>
                        <td class="col-num" style="font-weight: normal;">4.</td>
                        <td class="col-label" style="font-weight: normal;">Alamat</td>
                        <td class="col-colon" style="font-weight: normal;">:</td>
                        <td class="col-value" style="font-weight: normal;">{{ strtoupper($alamatSuamiCatin) }}</td>
                    </tr>
                </table>
            </div>

            <p style="text-align: justify; text-indent: 0; margin-top: 14px; margin-bottom: 12px; line-height: 1.4;">
                Dapat diberikan pelayanan catin sehat (PCS), sebagai salah satu persyaratan untuk dinikahkan, atas perhatian dan kerjasamanya diucapkan terima kasih.
            </p>

            <div class="ttd-wrapper" style="margin-top: 30px; display: flex; justify-content: flex-end;">
                <div class="ttd-box" style="text-align: left; min-width: 250px;">
                    <p style="margin: 0; font-weight: bold; letter-spacing: 0.5px; margin-bottom: 8px;">KASI PEMERINTAHAN</p>
                    @include('surat.partials.ttd-img', [
                        'jabatan' => 'KASI PEMERINTAHAN',
                        'nama' => $pejabat_catin ?? ($pejabat_kasi ?? 'SARRAPA,S.Sos'),
                        'imgId' => 'img-ttd-catin',
                    ])
                    <div style="display: inline-block; text-align: left; margin-top: 4px;">
                        <p class="ttd-nama" style="margin: 0; font-weight: bold; text-decoration: underline; font-size: 11pt; line-height: 1.35;">{{ $pejabat_catin ?? ($pejabat_kasi ?? 'SARRAPA,S.Sos') }}</p>
                        <p style="margin: 0; font-weight: bold; font-size: 11pt; line-height: 1.35;">NIP. {{ $nip_catin ?? ($nip_kasi ?? '19800416 200901 2 004') }}</p>
                    </div>
                </div>
            </div>

        {{-- ========================================================================= --}}
        {{-- TEMPLATE 3: MODEL N2 - PERMOHONAN KEHENDAK NIKAH (SESUAI FOTO 3)          --}}
        {{-- ========================================================================= --}}
        @elseif($template == 'n2')
            <div class="lampiran-dirjen" style="font-weight: normal; font-size: 9.5pt; line-height: 1.25; margin-bottom: 10px;">
                LAMPIRAN VI<br>
                KEPUTUSAN DIREKTUR JENDERAL BIMBINGAN MASYARAKAT ISLAM<br>
                NOMOR 473 TAHUN 2020<br>
                TENTANG<br>
                PETUNJUK TEKNIS PELAKSANAAN PENCATATAN NIKAH
            </div>

            <div class="judul-surat" style="margin-top: 4px; margin-bottom: 18px; position: relative;">
                <span style="position: absolute; right: 0; top: 0; font-size: 10.5pt; font-weight: bold;">Model N2</span>
                <h2 style="font-size: 11pt; text-decoration: none; font-weight: bold;">FORMULIR PERMOHONAN KEHENDAK NIKAH</h2>
            </div>

            <div style="margin-bottom: 14px; font-size: 10.5pt; line-height: 1.4;">
                <p><strong>Perihal &nbsp;&nbsp;: Permohonan kehendak nikah</strong></p>
                <br>
                <p>Kepada Yth,</p>
                <p>Kepala KUA Kecamatan / PPN LN</p>
                <p>di ............................................</p>
            </div>

            <p style="margin-top: 10px; margin-bottom: 6px; text-indent: 32px; font-size: 10.5pt;">
                Dengan hormat, kami mengajukan permohonan kehendak nikah untuk atas nama :
            </p>

            @php
                $suamiN2 = $detail['n2']['suami']['nama'] ?? ($warga->jenis_kelamin == 'Laki-laki' ? $warga->nama : ($pasangan['nama'] ?: ($is_preview ? '' : '-')));
                $istriN2 = $detail['n2']['istri']['nama'] ?? ($warga->jenis_kelamin == 'Perempuan' ? $warga->nama : ($pasangan['nama'] ?: ($is_preview ? '' : '-')));
                $akadHariN2 = $detail['n2']['hari_tgl_akad'] ?? ($pasangan['hari_tgl_akad'] ?: ($is_preview ? '' : '-'));
                $akadTempatN2 = $detail['n2']['tempat_akad'] ?? ($pasangan['tempat_akad'] ?: ($is_preview ? '' : '-'));
            @endphp
            <table class="data-table" style="margin-left: 0; font-size: 10.5pt;">
                <tr>
                    <td class="col-label" style="width: 150px;">Calon suami</td>
                    <td class="col-colon">:</td>
                    <td class="col-value"><strong>{{ strtoupper($suamiN2) }}</strong></td>
                </tr>
                <tr>
                    <td class="col-label">Calon istri</td>
                    <td class="col-colon">:</td>
                    <td class="col-value"><strong>{{ strtoupper($istriN2) }}</strong></td>
                </tr>
                <tr>
                    <td class="col-label">Hari/Tanggal/Jam</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $akadHariN2 }}</td>
                </tr>
                <tr>
                    <td class="col-label">Tempat akad nikah</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $akadTempatN2 }}</td>
                </tr>
            </table>

            <p style="margin-top: 10px; margin-bottom: 6px; text-indent: 32px; font-size: 10.5pt;">
                Bersama ini kami sampaikan surat-surat yang diperlukan untuk diperiksa sebagai berikut :
            </p>
            <table style="width: 100%; border-collapse: collapse; font-size: 10.5pt; margin-left: 0; line-height: 1.5;">
                <tr><td style="width: 24px; vertical-align: top;">1.</td><td>Surat pengantar nikah dari Desa / Kelurahan</td></tr>
                <tr><td style="vertical-align: top;">2.</td><td>Persetujuan calon mempelai</td></tr>
                <tr><td style="vertical-align: top;">3.</td><td>Fotokopi KTP</td></tr>
                <tr><td style="vertical-align: top;">4.</td><td>Fotokopi akte kelahiran</td></tr>
                <tr><td style="vertical-align: top;">5.</td><td>Fotokopi kartu keluarga</td></tr>
                <tr><td style="vertical-align: top;">6.</td><td>Pas poto 2x3 = 3 lembar berlatatar belakang biru</td></tr>
                <tr><td style="vertical-align: top;">7.</td><td>......</td></tr>
                <tr><td style="vertical-align: top;">8.</td><td>......</td></tr>
            </table>

            <p class="paragraf" style="text-align: left; margin-top: 12px; text-indent: 32px; font-size: 10.5pt;">
                Demikian permohonan ini kami sampaikan, kiranya dapat diperiksa, dihadiri dan dicatat sesuai dengan ketentuan peraturan perundangan undangan.
            </p>

            <div class="ttd-dual" style="margin-top: 25px;">
                <div class="ttd-box" style="text-align: left; min-width: 240px;">
                    <p style="margin: 0;">Diterima tanggal : ..............................</p>
                    <p style="margin: 0;">Yang menerima,</p>
                    <p style="margin: 0;">Kepala KUA / PPN LN</p>
                    <div class="ttd-space" style="height: 60px;"></div>
                    <p>..................................................</p>
                </div>
                <div class="ttd-box" style="text-align: left; min-width: 200px;">
                    <p style="margin: 0;">Pemohon</p>
                    <p style="margin: 0;">&nbsp;</p>
                    <p style="margin: 0;">&nbsp;</p>
                    <div class="ttd-space" style="height: 60px;"></div>
                    <p>..................................................</p>
                </div>
            </div>

        {{-- ========================================================================= --}}
        {{-- TEMPLATE 4: MODEL N4 - PERSETUJUAN CALON PENGANTIN (SESUAI FOTO 1)        --}}
        {{-- ========================================================================= --}}
        @elseif($template == 'n4')
            <div class="lampiran-dirjen" style="font-weight: normal; font-size: 9.5pt; line-height: 1.25; margin-bottom: 10px;">
                LAMPIRAN VIII<br>
                KEPUTUSAN DIREKTUR JENDERAL BIMBINGAN MASYARAKAT ISLAM<br>
                NOMOR 473 TAHUN 2020<br>
                TENTANG<br>
                PETUNJUK TEKNIS PELAKSANAAN PENCATATAN NIKAH
            </div>

            <div class="judul-surat" style="margin-top: 4px; margin-bottom: 12px; position: relative;">
                <span style="position: absolute; right: 0; top: 10px; font-size: 10.5pt; font-weight: bold;">Model N4</span>
                <h3 style="font-size: 10.5pt; font-weight: normal; margin-bottom: 4px;">FORMULIR PERSETUJUAN CALON PENGANTIN</h3>
                <h2 style="font-size: 11.5pt; font-weight: bold; text-decoration: underline;">PERSETUJUAN CALON PENGANTIN</h2>
            </div>

            <p style="margin-bottom: 4px; font-size: 10.5pt;">Yang bertanda tangan di bawah ini :</p>

            @php
                $suamiNamaN4 = $detail['n4']['suami']['nama'] ?? ($warga->jenis_kelamin == 'Laki-laki' ? $warga->nama : ($pasangan['nama'] ?: ($is_preview ? '' : '-')));
                $suamiBinN4 = $detail['n4']['suami']['bin'] ?? ($warga->jenis_kelamin == 'Laki-laki' ? ($warga->nama_ayah ?? ($is_preview ? '' : '-')) : ($pasangan['bin_ayah'] ?? ($pasangan['binti'] ?: ($is_preview ? '' : '-'))));
                $suamiNikN4 = $detail['n4']['suami']['nik'] ?? ($warga->jenis_kelamin == 'Laki-laki' ? $warga->nik : ($pasangan['nik'] ?: ($is_preview ? '' : '-')));
                $suamiTtlN4 = !empty($detail['n4']['suami']['tempat_lahir']) && $detail['n4']['suami']['tempat_lahir'] !== '-'
                    ? $detail['n4']['suami']['tempat_lahir'] . ', ' . ($detail['n4']['suami']['tanggal_lahir'] ?? '')
                    : ($warga->jenis_kelamin == 'Laki-laki' 
                        ? $warga->tempat_lahir . ', ' . ($warga->tanggal_lahir ? $warga->tanggal_lahir->translatedFormat('d-m-Y') : '-')
                        : ($pasangan['tempat_lahir'] ? $pasangan['tempat_lahir'] . ', ' . $pasangan['tanggal_lahir'] : ($is_preview ? '' : '-')));
                $suamiPekerjaanN4 = $detail['n4']['suami']['pekerjaan'] ?? ($warga->jenis_kelamin == 'Laki-laki' ? $warga->pekerjaan : ($pasangan['pekerjaan'] ?: ($is_preview ? '' : '-')));
                $suamiAlamatN4 = $detail['n4']['suami']['alamat'] ?? ($warga->jenis_kelamin == 'Laki-laki' ? $warga->alamat : ($pasangan['alamat'] ?: ($is_preview ? '' : '-')));

                $istriNamaN4 = $detail['n4']['istri']['nama'] ?? ($warga->jenis_kelamin == 'Perempuan' ? $warga->nama : ($pasangan['nama'] ?: ($is_preview ? '' : '-')));
                $istriBintiN4 = $detail['n4']['istri']['binti'] ?? ($warga->jenis_kelamin == 'Perempuan' ? ($warga->binti ?: ($warga->nama_ayah ?? ($is_preview ? '' : '-'))) : ($pasangan['binti'] ?: ($is_preview ? '' : '-')));
                $istriNikN4 = $detail['n4']['istri']['nik'] ?? ($warga->jenis_kelamin == 'Perempuan' ? $warga->nik : ($pasangan['nik'] ?: ($is_preview ? '' : '-')));
                $istriTtlN4 = !empty($detail['n4']['istri']['tempat_lahir']) && $detail['n4']['istri']['tempat_lahir'] !== '-'
                    ? $detail['n4']['istri']['tempat_lahir'] . ', ' . ($detail['n4']['istri']['tanggal_lahir'] ?? '')
                    : ($warga->jenis_kelamin == 'Perempuan'
                        ? $warga->tempat_lahir . ', ' . ($warga->tanggal_lahir ? $warga->tanggal_lahir->translatedFormat('d-m-Y') : '-')
                        : ($pasangan['tempat_lahir'] ? $pasangan['tempat_lahir'] . ', ' . $pasangan['tanggal_lahir'] : ($is_preview ? '' : '-')));
                $istriPekerjaanN4 = $detail['n4']['istri']['pekerjaan'] ?? ($warga->jenis_kelamin == 'Perempuan' ? $warga->pekerjaan : ($pasangan['pekerjaan'] ?: ($is_preview ? '' : '-')));
                $istriAlamatN4 = $detail['n4']['istri']['alamat'] ?? ($warga->jenis_kelamin == 'Perempuan' ? $warga->alamat : ($pasangan['alamat'] ?: ($is_preview ? '' : '-')));
            @endphp

            <!-- A. Calon Suami -->
            <div style="margin-bottom: 8px;">
                <p style="font-size: 10.5pt; margin-bottom: 2px;"><strong>A. &nbsp;Calon Suami</strong></p>
                <table class="data-table" style="margin-left: 20px; width: calc(100% - 20px); font-size: 10.5pt;">
                    <tr>
                        <td class="col-num">1.</td>
                        <td class="col-label">Nama lengkap dan alias</td>
                        <td class="col-colon">:</td>
                        <td class="col-value"><strong>{{ strtoupper($suamiNamaN4) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="col-num">2.</td>
                        <td class="col-label">Bin</td>
                        <td class="col-colon">:</td>
                        <td class="col-value">{{ $suamiBinN4 }}</td>
                    </tr>
                    <tr>
                        <td class="col-num">3.</td>
                        <td class="col-label">Nomor Induk Kependudukan</td>
                        <td class="col-colon">:</td>
                        <td class="col-value">{{ $suamiNikN4 }}</td>
                    </tr>
                    <tr>
                        <td class="col-num">4.</td>
                        <td class="col-label">Tempat dan tanggal lahir</td>
                        <td class="col-colon">:</td>
                        <td class="col-value">{{ $suamiTtlN4 }}</td>
                    </tr>
                    <tr>
                        <td class="col-num">5.</td>
                        <td class="col-label">Agama</td>
                        <td class="col-colon">:</td>
                        <td class="col-value">{{ $is_preview ? '' : 'ISLAM' }}</td>
                    </tr>
                    <tr>
                        <td class="col-num">6.</td>
                        <td class="col-label">Pekerjaan</td>
                        <td class="col-colon">:</td>
                        <td class="col-value">{{ $suamiPekerjaanN4 }}</td>
                    </tr>
                    <tr>
                        <td class="col-num">7.</td>
                        <td class="col-label">Alamat</td>
                        <td class="col-colon">:</td>
                        <td class="col-value">{{ $suamiAlamatN4 }}</td>
                    </tr>
                </table>
            </div>

            <!-- B. Calon Istri -->
            <div style="margin-bottom: 8px;">
                <p style="font-size: 10.5pt; margin-bottom: 2px;"><strong>B. &nbsp;Calon Istri</strong></p>
                <table class="data-table" style="margin-left: 20px; width: calc(100% - 20px); font-size: 10.5pt;">
                    <tr>
                        <td class="col-num">1.</td>
                        <td class="col-label">Nama lengkap dan alias</td>
                        <td class="col-colon">:</td>
                        <td class="col-value"><strong>{{ strtoupper($istriNamaN4) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="col-num">2.</td>
                        <td class="col-label">Binti</td>
                        <td class="col-colon">:</td>
                        <td class="col-value">{{ $istriBintiN4 }}</td>
                    </tr>
                    <tr>
                        <td class="col-num">3.</td>
                        <td class="col-label">Nomor Induk Kependudukan</td>
                        <td class="col-colon">:</td>
                        <td class="col-value">{{ $istriNikN4 }}</td>
                    </tr>
                    <tr>
                        <td class="col-num">4.</td>
                        <td class="col-label">Tempat dan tanggal lahir</td>
                        <td class="col-colon">:</td>
                        <td class="col-value">{{ $istriTtlN4 }}</td>
                    </tr>
                    <tr>
                        <td class="col-num">5.</td>
                        <td class="col-label">Kewarganegaraan</td>
                        <td class="col-colon">:</td>
                        <td class="col-value">{{ $is_preview ? '' : 'INDONESIA' }}</td>
                    </tr>
                    <tr>
                        <td class="col-num">6.</td>
                        <td class="col-label">Agama</td>
                        <td class="col-colon">:</td>
                        <td class="col-value">{{ $is_preview ? '' : 'ISLAM' }}</td>
                    </tr>
                    <tr>
                        <td class="col-num">7.</td>
                        <td class="col-label">Pekerjaan</td>
                        <td class="col-colon">:</td>
                        <td class="col-value">{{ $istriPekerjaanN4 }}</td>
                    </tr>
                    <tr>
                        <td class="col-num">8.</td>
                        <td class="col-label">Alamat</td>
                        <td class="col-colon">:</td>
                        <td class="col-value">{{ $istriAlamatN4 }}</td>
                    </tr>
                </table>
            </div>

            <p style="text-align: left; margin-top: 10px; margin-bottom: 6px; line-height: 1.4; font-size: 10.5pt;">
                Menyatakan dengan sesungguhnya bahwa atas dasar suka rela, dengan kesadaran sendiri , tanpa ada paksaan dari siapapun juga , setuju untuk melangsungkan pernikahan.
            </p>

            <p style="text-align: left; margin-bottom: 12px; line-height: 1.4; font-size: 10.5pt;">
                Demikian surat persetujuan ini dibuat untuk dipergunakan seperlunya.
            </p>

            <div class="ttd-dual" style="margin-top: 20px;">
                <div class="ttd-box" style="text-align: left; margin-left: 20px;">
                    <p style="margin: 0;">&nbsp;</p>
                    <p style="margin: 0;">Calon suami</p>
                    <div class="ttd-space" style="height: 60px;"></div>
                    <p>...........................</p>
                </div>
                <div class="ttd-box" style="text-align: left;">
                    <p style="margin: 0;">Palanro, </p>
                    <p style="margin: 0; padding-left: 24px;">Calon istri</p>
                    <div class="ttd-space" style="height: 60px;"></div>
                    <p style="padding-left: 16px;">...........................</p>
                </div>
            </div>

        {{-- ========================================================================= --}}
        {{-- TEMPLATE 5: MODEL N5 - SURAT IZIN ORANG TUA (SESUAI FOTO RESMI DIRJEN)    --}}
        {{-- ========================================================================= --}}
        @elseif($template == 'n5')
            <div class="lampiran-dirjen" style="font-weight: normal; font-size: 9.5pt; line-height: 1.25; margin-bottom: 10px;">
                LAMPIRAN IX<br>
                KEPUTUSAN DIREKTUR JENDERAL BIMBINGAN MASYARAKAT ISLAM<br>
                NOMOR 473 TAHUN 2020<br>
                TENTANG<br>
                PETUNJUK TEKNIS PELAKSANAAN PENCATATAN NIKAH
            </div>

            <div class="judul-surat" style="margin-top: 4px; margin-bottom: 10px; position: relative;">
                <span style="position: absolute; right: 0; top: 14px; font-size: 10.5pt; font-weight: bold;">Model N5</span>
                <h3 style="font-size: 10.5pt; font-weight: normal; margin-bottom: 2px;">FORMULIR SURAT IZIN ORANG TUA</h3>
                <h2 style="font-size: 11.5pt;">SURAT IZIN ORANG TUA</h2>
            </div>

            <p style="margin-bottom: 4px; font-weight: bold; font-size: 10.5pt;">Yang bertanda tangan di bawah ini :</p>

            <!-- 1. Ayah Kandung -->
            <table class="data-table" style="margin-left: 16px; margin-bottom: 4px; font-size: 10.5pt; width: calc(100% - 16px);">
                <tr>
                    <td class="col-num">1.</td>
                    <td class="col-label">Nama lengkap dan alias</td>
                    <td class="col-colon">:</td>
                    <td class="col-value"><strong>{{ $is_preview ? '' : strtoupper($warga->nama_ayah ?? '') }}</strong></td>
                </tr>
                <tr>
                    <td class="col-num">&nbsp;</td>
                    <td class="col-label">Bin</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : ($pasangan['bin_ayah'] ?? '-') }}</td>
                </tr>
                <tr>
                    <td class="col-num">2.</td>
                    <td class="col-label">Nomor Induk Kependudukan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : ($warga->nik_ayah ?? '7311051508650002') }}</td>
                </tr>
                <tr>
                    <td class="col-num">3.</td>
                    <td class="col-label">Tempat dan tanggal lahir</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : (($warga->tempat_lahir_ayah ?? 'Barru') . ', ' . ($warga->tanggal_lahir_ayah ? $warga->tanggal_lahir_ayah->translatedFormat('d-m-Y') : '15-08-1965')) }}</td>
                </tr>
                <tr>
                    <td class="col-num">4.</td>
                    <td class="col-label">Kewarganegaraan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : strtoupper($warga->kewarganegaraan_ayah ?? 'INDONESIA') }}</td>
                </tr>
                <tr>
                    <td class="col-num">5.</td>
                    <td class="col-label">Agama</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : strtoupper($warga->agama_ayah ?? 'ISLAM') }}</td>
                </tr>
                <tr>
                    <td class="col-num">6.</td>
                    <td class="col-label">Pekerjaan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : ($warga->pekerjaan_ayah ?? 'Petani / Pekebun') }}</td>
                </tr>
                <tr>
                    <td class="col-num">7.</td>
                    <td class="col-label">Alamat</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : ($warga->alamat_ayah ?? $warga->alamat) }}</td>
                </tr>
            </table>

            <!-- A. Ibu Kandung -->
            <table class="data-table" style="margin-bottom: 4px; font-size: 10.5pt;">
                <tr>
                    <td class="col-num" style="width: 16px;">A.</td>
                    <td class="col-label" style="width: 239px;">1. Nama lengkap dan alias</td>
                    <td class="col-colon">:</td>
                    <td class="col-value"><strong>{{ $is_preview ? '' : strtoupper($warga->nama_ibu ?? '') }}</strong></td>
                </tr>
                <tr>
                    <td class="col-num">&nbsp;</td>
                    <td class="col-label" style="padding-left: 16px;">2. Binti</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : ($pasangan['binti_ibu'] ?? '-') }}</td>
                </tr>
                <tr>
                    <td class="col-num">&nbsp;</td>
                    <td class="col-label" style="padding-left: 16px;">3. Nomor Induk Kependudukan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : ($warga->nik_ibu ?? '7311054510700003') }}</td>
                </tr>
                <tr>
                    <td class="col-num">&nbsp;</td>
                    <td class="col-label" style="padding-left: 16px;">4. Tempat dan tanggal lahir</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : (($warga->tempat_lahir_ibu ?? 'Palanro') . ', ' . ($warga->tanggal_lahir_ibu ? $warga->tanggal_lahir_ibu->translatedFormat('d-m-Y') : '05-10-1970')) }}</td>
                </tr>
                <tr>
                    <td class="col-num">&nbsp;</td>
                    <td class="col-label" style="padding-left: 16px;">5. Agama</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : strtoupper($warga->agama_ibu ?? 'ISLAM') }}</td>
                </tr>
                <tr>
                    <td class="col-num">&nbsp;</td>
                    <td class="col-label" style="padding-left: 16px;">6. Pekerjaan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : ($warga->pekerjaan_ibu ?? 'Mengurus Rumah Tangga') }}</td>
                </tr>
                <tr>
                    <td class="col-num">&nbsp;</td>
                    <td class="col-label" style="padding-left: 16px;">7. Alamat</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : ($warga->alamat_ibu ?? $warga->alamat) }}</td>
                </tr>
            </table>

            <p style="margin-top: 6px; margin-bottom: 4px; font-weight: bold; font-size: 10.5pt;">
                adalah ayah dan ibu kandung / wali / laki-laki dari :
            </p>
            <table class="data-table" style="margin-left: 16px; margin-bottom: 4px; font-size: 10.5pt; width: calc(100% - 16px);">
                <tr>
                    <td class="col-num">1.</td>
                    <td class="col-label">Nama lengkap dan alias</td>
                    <td class="col-colon">:</td>
                    <td class="col-value"><strong>{{ $is_preview ? '' : strtoupper($warga->nama) }}</strong></td>
                </tr>
                <tr>
                    <td class="col-num">2.</td>
                    <td class="col-label">Binti</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : ($warga->binti ?: ($pasangan['bin_binti_anak'] ?? ($warga->nama_ayah ?? '-'))) }}</td>
                </tr>
                <tr>
                    <td class="col-num">3.</td>
                    <td class="col-label">Nomor Induk Kependudukan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : $warga->nik }}</td>
                </tr>
                <tr>
                    <td class="col-num">4.</td>
                    <td class="col-label">Tempat dan tanggal lahir</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : ($warga->tempat_lahir ? $warga->tempat_lahir . ', ' . ($warga->tanggal_lahir ? $warga->tanggal_lahir->translatedFormat('d-m-Y') : '-') : '') }}</td>
                </tr>
                <tr>
                    <td class="col-num">5.</td>
                    <td class="col-label">Kewarganegaraan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : strtoupper($warga->kewarganegaraan ?? 'INDONESIA') }}</td>
                </tr>
                <tr>
                    <td class="col-num">6.</td>
                    <td class="col-label">Agama</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : strtoupper($warga->agama ?? '-') }}</td>
                </tr>
                <tr>
                    <td class="col-num">7.</td>
                    <td class="col-label">Pekerjaan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : ($warga->pekerjaan ?? '-') }}</td>
                </tr>
                <tr>
                    <td class="col-num">8.</td>
                    <td class="col-label">Alamat</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : $warga->alamat }}</td>
                </tr>
            </table>

            <p style="margin-top: 6px; margin-bottom: 4px; font-weight: bold; font-size: 10.5pt;">
                memberikan izin kepada anak kami untuk melakukan pernikahan dengan :
            </p>
            @php
                $pasanganNamaN5 = $detail['n5']['pasangan']['nama'] ?? ($pasangan['nama'] ?: ($is_preview ? '' : '-'));
                $pasanganBinN5 = $detail['n5']['pasangan']['binti'] ?? ($pasangan['binti'] ?: ($is_preview ? '' : '-'));
                $pasanganNikN5 = $detail['n5']['pasangan']['nik'] ?? ($pasangan['nik'] ?: ($is_preview ? '' : '-'));
                $pasanganTtlN5 = !empty($detail['n5']['pasangan']['tempat_lahir']) && $detail['n5']['pasangan']['tempat_lahir'] !== '-'
                    ? $detail['n5']['pasangan']['tempat_lahir'] . ', ' . ($detail['n5']['pasangan']['tanggal_lahir'] ?? '')
                    : ($pasangan['tempat_lahir'] ? $pasangan['tempat_lahir'] . ', ' . $pasangan['tanggal_lahir'] : ($is_preview ? '' : '-'));
                $pasanganWarganegaraN5 = $detail['n5']['pasangan']['kewarganegaraan'] ?? ($pasangan['kewarganegaraan'] ?: 'INDONESIA');
                $pasanganAgamaN5 = $detail['n5']['pasangan']['agama'] ?? ($pasangan['agama'] ?: 'ISLAM');
                $pasanganPekerjaanN5 = $detail['n5']['pasangan']['pekerjaan'] ?? ($pasangan['pekerjaan'] ?: ($is_preview ? '' : '-'));
                $pasanganAlamatN5 = $detail['n5']['pasangan']['alamat'] ?? ($pasangan['alamat'] ?: ($is_preview ? '' : '-'));
            @endphp
            <table class="data-table" style="margin-left: 16px; margin-bottom: 4px; font-size: 10.5pt; width: calc(100% - 16px);">
                <tr>
                    <td class="col-num">1.</td>
                    <td class="col-label">Nama lengkap dan alias</td>
                    <td class="col-colon">:</td>
                    <td class="col-value"><strong>{{ strtoupper($pasanganNamaN5) }}</strong></td>
                </tr>
                <tr>
                    <td class="col-num">&nbsp;</td>
                    <td class="col-label">Bin</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $pasanganBinN5 }}</td>
                </tr>
                <tr>
                    <td class="col-num">2.</td>
                    <td class="col-label">Nomor Induk Kependudukan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $pasanganNikN5 }}</td>
                </tr>
                <tr>
                    <td class="col-num">3.</td>
                    <td class="col-label">Tempat dan tanggal lahir</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $pasanganTtlN5 }}</td>
                </tr>
                <tr>
                    <td class="col-num">4.</td>
                    <td class="col-label">Kewarganegaraan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ strtoupper($pasanganWarganegaraN5) }}</td>
                </tr>
                <tr>
                    <td class="col-num">5.</td>
                    <td class="col-label">Agama</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ strtoupper($pasanganAgamaN5) }}</td>
                </tr>
                <tr>
                    <td class="col-num">6.</td>
                    <td class="col-label">Pekerjaan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $pasanganPekerjaanN5 }}</td>
                </tr>
                <tr>
                    <td class="col-num">7.</td>
                    <td class="col-label">Alamat</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $pasanganAlamatN5 }}</td>
                </tr>
            </table>

            <p style="text-align: left; margin-top: 8px; margin-bottom: 10px; line-height: 1.4; font-size: 10.5pt;">
                Demikian surat izin ini dibuat dengan kesadaran tanpa ada paksaan dari siapapun dan untuk dipergunakan seperlunya.
            </p>

            <div class="ttd-dual" style="margin-top: 16px;">
                <div class="ttd-box" style="text-align: left;">
                    <p style="margin: 0;">&nbsp;</p>
                    <p style="margin: 0;">Ayah / Wali / Pengampun</p>
                    <div class="ttd-space" style="height: 55px;"></div>
                    <p>....................................................</p>
                </div>
                <div class="ttd-box" style="text-align: left;">
                    <p style="margin: 0;">Palanro, </p>
                    <p style="margin: 0;">Ibu / Wali / Pengampun</p>
                    <div class="ttd-space" style="height: 55px;"></div>
                    <p>....................................................</p>
                </div>
            </div>

        {{-- ========================================================================= --}}
        {{-- TEMPLATE 6: SURAT KETERANGAN USAHA (SKU) SESUAI FOTO RESMI (FOTO 5)       --}}
        {{-- ========================================================================= --}}
        @elseif($template == 'sku')
            @php
                $skuData = $detail['sku'] ?? [];
                $rawSkuSub = request('sub') ?? ($subformat ?? ($skuData['subformat'] ?? 'offline'));
                $skuSubformat = in_array($rawSkuSub, ['online', 'oss']) ? 'online' : 'offline';

                $namaWargaSku = strtoupper($skuData['nama'] ?? ($warga->nama ?? '-'));
                $tempatLahirSku = strtoupper($skuData['tempat_lahir'] ?? ($warga->tempat_lahir ?? '-'));
                $tglLahirSku = !empty($skuData['tanggal_lahir']) ? \Carbon\Carbon::parse($skuData['tanggal_lahir'])->format('d-m-Y') : ($warga->tanggal_lahir ? $warga->tanggal_lahir->format('d-m-Y') : '-');
                $pekerjaanSku = strtoupper($skuData['pekerjaan'] ?? ($warga->pekerjaan ?? '-'));
                $nipSku = $skuData['nip'] ?? ($skuData['nip_pemilik'] ?? null);
                $jabatanSku = $skuData['jabatan'] ?? ($skuData['jabatan_pemilik'] ?? null);
                $jenisUsahaSku = strtoupper($skuData['jenis_usaha'] ?? ($skuData['nama_usaha'] ?? '-'));
                $alamatUsahaSku = strtoupper($skuData['alamat_usaha'] ?? ($warga->alamat ?? '-'));
                $nikSku = $skuData['nik'] ?? ($warga->nik ?? '-');

                $pejabatSkuNama = $skuData['pejabat_nama'] ?? ($pejabat_lurah ?? 'KHAERUL IHWAN,S.Kom.M.A.P');
                $pejabatSkuNip = $skuData['pejabat_nip'] ?? ($nip_lurah ?? '19770724 200604 1 015');
                $pejabatSkuJabatan = $skuData['pejabat_jabatan'] ?? 'LURAH PALANRO';
            @endphp

            @if($skuSubformat === 'online')
                {{-- ========================================================================= --}}
                {{-- FORMAT 2: SKU ONLINE (PERMOHONAN PENDAMPINGAN DATA UMK PADA SISTEM OSS)  --}}
                {{-- SESUAI FOTO RESMI BLANKO PEMERINTAH KABUPATEN BARRU KELURAHAN PALANRO    --}}
                {{-- ========================================================================= --}}
                <!-- KOP RESMI PEMERINTAH KABUPATEN BARRU -->
                <div class="kop-surat" style="margin-bottom: 2px;">
                    <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kabupaten Barru" class="kop-logo" style="width: 70px; height: auto; object-fit: contain;">
                    <div class="kop-teks" style="text-align: center; flex: 1;">
                        <h3 style="font-size: 14pt; font-weight: normal; margin: 0 0 1px 0; text-transform: uppercase;">PEMERINTAH KABUPATEN BARRU</h3>
                        <h2 style="font-size: 15pt; font-weight: normal; margin: 0 0 1px 0; text-transform: uppercase;">KECAMATAN MALLUSETASI</h2>
                        <h1 style="font-size: 16pt; font-weight: bold; margin: 0 0 2px 0; text-transform: uppercase;">KELURAHAN PALANRO</h1>
                        <p style="margin: 0; text-align: center; font-size: 10pt; font-weight: normal;">Jl. Veteran No. 01 Palanro</p>
                    </div>
                </div>
                <div style="text-align: right; font-weight: bold; font-size: 10pt; margin-top: 2px; margin-bottom: 4px;">
                    Kode Pos : 90753
                </div>
                <div style="border-top: 2px solid #000; margin-top: 2px; margin-bottom: 10px;"></div>

                <!-- JUDUL FORMULIR OSS -->
                <div style="text-align: center; margin-bottom: 10px;">
                    <h2 class="judul-surat-tnr" style="font-size: 11pt; font-weight: bold; letter-spacing: 0.5px; margin: 0; text-transform: uppercase; line-height: 1.35; text-decoration: none;">
                        PERMOHONAN PENDAMPINGAN PENGINPUTAN<br>DATA UMK PERSEORANGAN PADA SISTEM OSS
                    </h2>
                </div>

                @php
                    $permohonanUntuk = (array)($skuData['permohonan_untuk'] ?? ['Penerbitan NIB']);
                    $bentukPerusahaan = $skuData['bentuk_perusahaan'] ?? 'Perseorangan';
                @endphp

                <!-- KOTAK ATAS: PERMOHONAN UNTUK & BENTUK PERUSAHAAN -->
                <table style="width: 100%; border-collapse: collapse; border: 1.5px solid #000; margin-bottom: 0; font-size: 10pt; background-color: #d8e4d8;">
                    <tr>
                        <td style="padding: 5px 8px;">
                            <div style="font-weight: bold; margin-bottom: 3px;">Permohonan Untuk :</div>
                            <div style="display: flex; gap: 20px; align-items: center; flex-wrap: wrap; margin-bottom: 8px;">
                                <label style="display: inline-flex; align-items: center; gap: 5px;">
                                    <span style="display: inline-block; width: 13px; height: 13px; border: 1.5px solid #000; text-align: center; line-height: 11px; font-size: 10px; font-weight: bold; background: #fff;">{{ (!$is_preview && in_array('Penerbitan NIB', $permohonanUntuk)) ? '✓' : '' }}</span> <em>Penerbitan NIB</em>
                                </label>
                                <label style="display: inline-flex; align-items: center; gap: 5px;">
                                    <span style="display: inline-block; width: 13px; height: 13px; border: 1.5px solid #000; text-align: center; line-height: 11px; font-size: 10px; font-weight: bold; background: #fff;">{{ (!$is_preview && in_array('Penerbitan Sertifikat Standar', $permohonanUntuk)) ? '✓' : '' }}</span> <em>Penerbitan Sertifikat Standar</em>
                                </label>
                                <label style="display: inline-flex; align-items: center; gap: 5px;">
                                    <span style="display: inline-block; width: 13px; height: 13px; border: 1.5px solid #000; text-align: center; line-height: 11px; font-size: 10px; font-weight: bold; background: #fff;">{{ (!$is_preview && in_array('Penerbitan Izin', $permohonanUntuk)) ? '✓' : '' }}</span> <em>Penerbitan Izin</em>
                                </label>
                            </div>
                            <div style="font-weight: bold; margin-bottom: 3px;">Bentuk Perusahaan :</div>
                            <div>
                                <label style="display: inline-flex; align-items: center; gap: 5px;">
                                    <span style="display: inline-block; width: 13px; height: 13px; border: 1.5px solid #000; text-align: center; line-height: 11px; font-size: 10px; font-weight: bold; background: #fff;">{{ (!$is_preview && $bentukPerusahaan === 'Perseorangan') ? '✓' : '' }}</span> <em>Perseorangan</em>
                                </label>
                            </div>
                        </td>
                    </tr>
                </table>

                <!-- SECTION I. DATA PEMOHON -->
                <table style="width: 100%; border-collapse: collapse; border: 1.5px solid #000; border-top: none; font-size: 10pt;">
                    <tr style="background-color: #d8e4d8;">
                        <th colspan="3" style="text-align: left; padding: 3px 8px; font-weight: bold; border-bottom: 1px solid #000; font-size: 10.5pt;">I. Data Pemohon</th>
                    </tr>
                    <tr>
                        <td style="width: 155px; white-space: nowrap; padding: 2px 8px;">Nama</td>
                        <td style="width: 15px; text-align: center;">:</td>
                        <td style="padding: 2px 8px;">{{ $is_preview ? '' : strtoupper($skuData['nama'] ?? ($warga->nama ?? '')) }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; white-space: nowrap;">NIK</td>
                        <td style="text-align: center;">:</td>
                        <td style="padding: 2px 8px;">{{ $is_preview ? '' : ($skuData['nik'] ?? ($warga->nik ?? '')) }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; vertical-align: top; white-space: nowrap;">Alamat</td>
                        <td style="text-align: center; vertical-align: top;">:</td>
                        <td style="padding: 2px 8px;">
                            <div>{{ $is_preview ? '' : strtoupper($skuData['alamat'] ?? ($warga->alamat ?? '')) }}</div>
                            <table style="border-collapse: collapse; margin-top: 2px; font-size: 9.5pt;">
                                <tr>
                                    <td style="width: 80px; padding: 1px 0;">Desa/Kel.</td>
                                    <td style="width: 15px; text-align: center;">:</td>
                                    <td style="padding: 1px 0;">{{ $is_preview ? '' : strtoupper($skuData['desa_kelurahan'] ?? '') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 1px 0;">Kecamatan</td>
                                    <td style="text-align: center;">:</td>
                                    <td style="padding: 1px 0;">{{ $is_preview ? '' : strtoupper($skuData['kecamatan'] ?? '') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 1px 0;">Kab./Kota</td>
                                    <td style="text-align: center;">:</td>
                                    <td style="padding: 1px 0;">{{ $is_preview ? '' : strtoupper($skuData['kabupaten_kota'] ?? '') }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; white-space: nowrap;">Email</td>
                        <td style="text-align: center;">:</td>
                        <td style="padding: 2px 8px;">
                            <span>{{ $is_preview ? '............................................' : ($skuData['email'] ?? '') }}</span>
                            &nbsp;&nbsp;Password : {{ $is_preview ? '............................................' : '••••••••' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; white-space: nowrap;">Akun OSS</td>
                        <td style="text-align: center;">:</td>
                        <td style="padding: 2px 8px;">
                            <span>{{ $is_preview ? '............................................' : ($skuData['akun_oss'] ?: '............................................') }}</span>
                            &nbsp;&nbsp;Password : {{ $is_preview ? '............................................' : '••••••••' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; white-space: nowrap;">No. Telp./Handphone</td>
                        <td style="text-align: center;">:</td>
                        <td style="padding: 2px 8px;">{{ $is_preview ? '' : ($skuData['no_hp'] ?? ($warga->no_hp ?? '')) }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; white-space: nowrap;">Jabatan</td>
                        <td style="text-align: center;">:</td>
                        <td style="padding: 2px 8px;">{{ $is_preview ? '............................................................................................' : ($skuData['jabatan'] ?: 'Pemilik Usaha') }}</td>
                    </tr>
                </table>

                <!-- SECTION II. DATA USAHA -->
                <table style="width: 100%; border-collapse: collapse; border: 1.5px solid #000; border-top: none; font-size: 10pt;">
                    <tr style="background-color: #d8e4d8;">
                        <th colspan="3" style="text-align: left; padding: 3px 8px; font-weight: bold; border-bottom: 1px solid #000; font-size: 10.5pt;">II. Data Usaha</th>
                    </tr>
                    <tr>
                        <td style="width: 155px; white-space: nowrap; padding: 2px 8px;">Nama Usaha</td>
                        <td style="width: 15px; text-align: center;">:</td>
                        <td style="padding: 2px 8px;">{{ $is_preview ? '' : ($skuData['nama_usaha'] ?? ($skuData['jenis_usaha'] ?? '')) }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; white-space: nowrap;">Alamat Usaha</td>
                        <td style="text-align: center;">:</td>
                        <td style="padding: 2px 8px;">{{ $is_preview ? '' : ($skuData['alamat_usaha'] ?? '') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; white-space: nowrap;">KBLI</td>
                        <td style="text-align: center;">:</td>
                        <td style="padding: 2px 8px;">{{ $is_preview ? '' : ($skuData['kbli'] ?? '') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; vertical-align: top; white-space: nowrap;">Tingkat Resiko</td>
                        <td style="text-align: center; vertical-align: top;">:</td>
                        <td style="padding: 2px 8px; text-align: left; line-height: 1.3;">{{ $is_preview ? '' : ($skuData['deskripsi_kbli'] ?? '') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; white-space: nowrap;">NPWP</td>
                        <td style="text-align: center;">:</td>
                        <td style="padding: 2px 8px;">{{ $is_preview ? '............................................................................................' : ($skuData['npwp'] ?: '............................................................................................') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; white-space: nowrap;">Luas Tempat Usaha</td>
                        <td style="text-align: center;">:</td>
                        <td style="padding: 2px 8px;">{{ $is_preview ? '............ m²' : ($skuData['luas_tempat'] ?? '15 m²') }} /Ha</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; white-space: nowrap;">Status Tempat Usaha</td>
                        <td style="text-align: center;">:</td>
                        <td style="padding: 2px 8px;">
                            <span style="display: inline-flex; align-items: center; gap: 5px;">
                                <span style="display: inline-block; width: 13px; height: 13px; border: 1.5px solid #000; text-align: center; line-height: 11px; font-size: 10px; font-weight: bold; background: #fff;">{{ (!$is_preview && ($skuData['status_tempat'] ?? 'Bukan Sewa') !== 'Sewa') ? '✓' : '' }}</span> <em>Bukan Sewa</em>
                            </span>
                            &nbsp;&nbsp;&nbsp;&nbsp;
                            <span style="display: inline-flex; align-items: center; gap: 5px;">
                                <span style="display: inline-block; width: 13px; height: 13px; border: 1.5px solid #000; text-align: center; line-height: 11px; font-size: 10px; font-weight: bold; background: #fff;">{{ (!$is_preview && ($skuData['status_tempat'] ?? '') === 'Sewa') ? '✓' : '' }}</span> <em>Sewa</em>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; white-space: nowrap;">Tenaga Kerja</td>
                        <td style="text-align: center;">:</td>
                        <td style="padding: 2px 8px;">
                            Laki-Laki : {{ $is_preview ? '......' : ($skuData['tenaga_kerja_l'] ?? 0) }} Orang &nbsp;&nbsp;&nbsp;&nbsp; Perempuan : {{ $is_preview ? '......' : ($skuData['tenaga_kerja_p'] ?? 1) }} Orang
                        </td>
                    </tr>
                </table>

                <!-- SECTION III. DATA RENCANA INVESTASI -->
                <table style="width: 100%; border-collapse: collapse; border: 1.5px solid #000; border-top: none; font-size: 10pt;">
                    <tr style="background-color: #d8e4d8;">
                        <th colspan="3" style="text-align: left; padding: 3px 8px; font-weight: bold; border-bottom: 1px solid #000; font-size: 10.5pt;">III. Data Rencana Investasi</th>
                    </tr>
                    <tr>
                        <td style="width: 155px; white-space: nowrap; padding: 2px 8px;">Modal Usaha</td>
                        <td style="width: 15px; text-align: center;">:</td>
                        <td style="padding: 2px 8px;">{{ $is_preview ? 'Rp. ...................................' : (str_starts_with($skuData['modal_usaha'] ?? '', 'Rp') ? $skuData['modal_usaha'] : 'Rp. ' . ($skuData['modal_usaha'] ?? '25.000.000,-')) }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 8px; white-space: nowrap;">Kapasitas</td>
                        <td style="text-align: center;">:</td>
                        <td style="padding: 2px 8px;">{{ $is_preview ? '................................... /Tahun' : ($skuData['kapasitas'] ?? '24.000.000,-/Tahun') }} &nbsp;&nbsp; Satuan: {{ $is_preview ? 'Rp.' : ($skuData['satuan_kapasitas'] ?? 'Rp.') }}</td>
                    </tr>
                </table>

                <!-- KELENGKAPAN DOKUMEN -->
                <table style="width: 100%; border-collapse: collapse; border: 1.5px solid #000; border-top: none; font-size: 10pt;">
                    <tr>
                        <td style="padding: 4px 8px;">
                            <div style="font-weight: bold; margin-bottom: 3px;">Permohonan ini dilengkapi dengan :</div>
                            @php $kel = (array)($skuData['kelengkapan'] ?? ['Fotocopy KTP', 'Email Aktif']); @endphp
                            <div style="display: flex; flex-direction: column; gap: 2px;">
                                <label style="display: inline-flex; align-items: center; gap: 5px;">
                                    <span style="display: inline-block; width: 13px; height: 13px; border: 1.5px solid #000; text-align: center; line-height: 11px; font-size: 10px; font-weight: bold; background: #fff;">{{ (!$is_preview && in_array('Fotocopy KTP', $kel)) ? '✓' : '' }}</span> Fotocopy KTP
                                </label>
                                <label style="display: inline-flex; align-items: center; gap: 5px;">
                                    <span style="display: inline-block; width: 13px; height: 13px; border: 1.5px solid #000; text-align: center; line-height: 11px; font-size: 10px; font-weight: bold; background: #fff;">{{ (!$is_preview && in_array('Fotocopy NPWP Pribadi', $kel)) ? '✓' : '' }}</span> Fotocopy NPWP Pribadi
                                </label>
                                <label style="display: inline-flex; align-items: center; gap: 5px;">
                                    <span style="display: inline-block; width: 13px; height: 13px; border: 1.5px solid #000; text-align: center; line-height: 11px; font-size: 10px; font-weight: bold; background: #fff;">{{ (!$is_preview && in_array('Email Aktif', $kel)) ? '✓' : '' }}</span> Email Aktif
                                </label>
                            </div>
                        </td>
                    </tr>
                </table>

                <!-- KOTAK BAWAH: PERNYATAAN & TANDA TANGAN DUAL -->
                <table style="width: 100%; border-collapse: collapse; border: 1.5px solid #000; border-top: none; font-size: 9.5pt; margin-top: 0; page-break-inside: avoid;">
                    <tr>
                        <!-- Kolom Kiri: Pernyataan Pemohon -->
                        <td style="width: 50%; padding: 6px 8px; vertical-align: top; border-right: 1.5px solid #000; background-color: #d8e4d8; text-align: left; line-height: 1.35;">
                            Dengan ini bermohon untuk didampingi penginputan data pada laman <strong>oss.go.id</strong> dan bersedia memberikan akses atas identitas sebagai pelaku usaha serta menyatakan bahwa data yang disampaikan adalah benar dan menjadi tanggung jawab pelaku usaha.
                        </td>
                        <!-- Kolom Kanan: Tempat Tanggal & Tanda Tangan -->
                        <td style="width: 50%; padding: 0; vertical-align: top; background-color: #ffffff;">
                            <div style="text-align: right; padding: 3px 8px; font-size: 9.5pt; border-bottom: 1px solid #000; background-color: #ffffff;">
                                Palanro, {{ $tanggal_surat }}
                            </div>
                            <table style="width: 100%; border-collapse: collapse; text-align: center; font-size: 9.5pt;">
                                <tr style="background-color: #d8e4d8;">
                                    <th style="width: 50%; padding: 3px 6px; border-right: 1px solid #000; border-bottom: 1px solid #000; font-weight: bold;">Petugas,</th>
                                    <th style="width: 50%; padding: 3px 6px; border-bottom: 1px solid #000; font-weight: bold;">Pemohon,</th>
                                </tr>
                                <tr style="background-color: #ffffff;">
                                    <td style="width: 50%; padding: 4px 6px; border-right: 1px solid #000; vertical-align: top;">
                                        <div style="height: 40px;"></div>
                                        <p style="margin: 0; text-decoration: underline;">{{ $is_preview ? '................................' : ($skuData['petugas_nama'] ?? 'YUHANISU, S.Sos.') }}</p>
                                        <p style="margin: 0; font-size: 9pt; font-style: italic;">(Nama Jelas)</p>
                                    </td>
                                    <td style="width: 50%; padding: 4px 6px; vertical-align: top;">
                                        <div style="height: 40px;"></div>
                                        <p style="margin: 0; text-decoration: underline;">{{ $is_preview ? '................................' : strtoupper($skuData['nama'] ?? ($warga->nama ?? 'PEMOHON')) }}</p>
                                        <p style="margin: 0; font-size: 9pt; font-style: italic;">(Nama Jelas)</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

            @else
                {{-- ========================================================================= --}}
                {{-- FORMAT 1: SKU OFFLINE (SURAT KETERANGAN USAHA BIASA / KONVENSIONAL)      --}}
                {{-- ========================================================================= --}}

            <!-- KOP RESMI PEMERINTAH KABUPATEN BARRU -->
            <div class="kop-surat" style="margin-bottom: 2px;">
                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kabupaten Barru" class="kop-logo">
                <div class="kop-teks">
                    <h3 style="font-weight: normal; font-size: 14pt; margin: 0 0 1px 0; text-transform: uppercase;">PEMERINTAH KABUPATEN BARRU</h3>
                    <h2 style="font-weight: normal; font-size: 15pt; margin: 0 0 1px 0; text-transform: uppercase;">KECAMATAN MALLUSETASI</h2>
                    <h1 style="font-weight: bold; font-size: 16pt; margin: 0 0 2px 0; text-transform: uppercase;">KELURAHAN PALANRO</h1>
                    <p style="margin: 0; text-align: center; font-size: 10pt; font-weight: normal;">Jl. Veteran No. 01 Palanro</p>
                </div>
            </div>
            <div style="text-align: right; font-weight: bold; font-size: 10pt; margin-top: 2px; margin-bottom: 4px;">
                Kode Pos : 90753
            </div>
            <div class="kop-garis" style="margin-top: 2px; margin-bottom: 14px;">
                <div class="kop-garis-tipis"></div>
                <div class="kop-garis-tebal"></div>
            </div>

            <!-- JUDUL SURAT -->
            <div class="judul-surat" style="margin-top: 8px; margin-bottom: 18px;">
                <h2 style="font-size: 13pt; text-decoration: underline; font-weight: bold; letter-spacing: 0.3px; margin-bottom: 2px;">SURAT KETERANGAN USAHA</h2>
                <p style="font-size: 11pt; font-weight: normal;">
                    NOMOR : 400.10.5 / <span style="display:inline-block; min-width: 65px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> / Kel. Palanro
                </p>
            </div>

            <p style="margin-bottom: 6px; font-weight: normal; font-size: 11.5pt;">Yang bertanda tangan dibawah ini :</p>

            <table style="border-collapse: collapse; margin: 4px 0 14px 48px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0;">NAMA</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ str_replace(', ', ',', $pejabatSkuNama) }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; font-weight: normal;">NIP</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ $pejabatSkuNip }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0;">JABATAN</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ $pejabatSkuJabatan }}</td>
                </tr>
            </table>

            <p style="margin-top: 14px; margin-bottom: 6px; font-size: 11.5pt;">Menerangkan Bahwa</p>

            <table style="border-collapse: collapse; margin: 4px 0 14px 48px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0; white-space: nowrap;">NAMA</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $namaWargaSku }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">TEMPAT TANGGAL LAHIR</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $tempatLahirSku }},{{ $tglLahirSku }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">PEKERJAAN</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $pekerjaanSku }}</td>
                </tr>
                @if(!empty($nipSku))
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">NIP</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $nipSku }}</td>
                </tr>
                @endif
                @if(!empty($jabatanSku))
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">JABATAN</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ strtoupper($jabatanSku) }}</td>
                </tr>
                @endif
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">JENIS USAHA</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $jenisUsahaSku }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; vertical-align: top; white-space: nowrap;">ALAMAT USAHA</td>
                    <td style="text-align: center; padding: 2px 0; vertical-align: top;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $alamatUsahaSku }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">NIK</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px; font-size: 11.5pt;">{{ $nikSku }}</td>
                </tr>
            </table>

            <p class="paragraf" style="text-align: justify; text-indent: 32px; line-height: 1.5; margin-bottom: 12px; font-size: 11.5pt;">
                Bahwa yang tersebut namanya diatas benar melaporkan memiliki Usaha {{ ucwords(strtolower($jenisUsahaSku)) }} di Lingkungan {{ $alamatUsahaSku }}.
            </p>

            <p class="paragraf" style="text-align: justify; text-indent: 32px; line-height: 1.5; margin-bottom: 24px; font-size: 11.5pt;">
                Demikian Surat Keterangan ini dibuat dan diberikan kepada yang bersangkutan untuk di pergunakan seperlunya.
            </p>

            <div class="ttd-wrapper" style="margin-top: 30px; display: flex; justify-content: flex-end;">
                <div class="ttd-box" style="text-align: left; min-width: 250px;">
                    <p style="margin-bottom: 2px;">Palanro, {{ $tanggal_surat }}</p>
                    <p style="font-weight: bold; margin-bottom: 8px;">{{ $pejabatSkuJabatan }}</p>
                    @include('surat.partials.ttd-img', [
                        'jabatan' => $pejabatSkuJabatan,
                        'nama' => $pejabatSkuNama,
                        'imgId' => 'img-ttd-sku',
                    ])
                    <div style="display: inline-block; text-align: left; margin-top: 4px;">
                        <p class="ttd-nama" style="font-weight: bold; text-decoration: underline; font-size: 11pt; margin: 0; line-height: 1.35;">{{ $pejabatSkuNama }}</p>
                        <p style="font-weight: bold; font-size: 11pt; margin: 0; line-height: 1.35;">NIP. {{ $pejabatSkuNip }}</p>
                    </div>
                </div>
            </div>
            @endif

        {{-- ========================================================================= --}}
        {{-- TEMPLATE 7: SURAT KETERANGAN TIDAK MAMPU (SKTM) 3 FORMAT (BPJS, PELAJAR, UMUM) --}}
        {{-- ========================================================================= --}}
        @elseif($template == 'sktm')
            @php
                $sktmData = $detail['sktm'] ?? [];
                $rawSub = request('sub') ?? ($subformat ?? ($sktmData['subformat'] ?? null));
                if (in_array($rawSub, ['bpjs', 'keluarga'])) {
                    $subformat = 'bpjs';
                } elseif (in_array($rawSub, ['pelajar', 'dengan_ortu'])) {
                    $subformat = 'pelajar';
                } elseif (in_array($rawSub, ['umum', 'perorangan'])) {
                    $subformat = 'umum';
                } else {
                    if (!empty($sktmData['orang_tua']['nama_ayah']) && $sktmData['orang_tua']['nama_ayah'] !== '-') {
                        $subformat = 'pelajar';
                    } elseif (!empty($sktmData['anggota_keluarga']) && count($sktmData['anggota_keluarga']) > 0) {
                        $subformat = 'bpjs';
                    } else {
                        $subformat = 'umum';
                    }
                }

                $namaSktm = strtoupper($sktmData['nama'] ?? ($warga->nama ?? '-'));
                $tempatLahirSktm = strtoupper($sktmData['tempat_lahir'] ?? ($warga->tempat_lahir ?? '-'));
                $tglLahirSktm = !empty($sktmData['tanggal_lahir']) ? \Carbon\Carbon::parse($sktmData['tanggal_lahir'])->format('d-m-Y') : ($warga->tanggal_lahir ? $warga->tanggal_lahir->format('d-m-Y') : '-');
                $agamaSktm = strtoupper($sktmData['agama'] ?? ($warga->agama ?? 'ISLAM'));
                $pekerjaanSktm = strtoupper($sktmData['pekerjaan'] ?? ($warga->pekerjaan ?? ($subformat === 'pelajar' ? 'PELAJAR/MAHASISWA' : 'MAHASISWA')));
                $nikSktm = $sktmData['nik'] ?? ($warga->nik ?? '-');
                $alamatSktm = strtoupper($sktmData['alamat'] ?? ($warga->alamat ?? '-'));
                $lingkunganSktm = $sktmData['lingkungan'] ?? ($sktmData['anggota_keluarga'][0]['alamat'] ?? ($warga->alamat ?? '-'));

                $anggotaKeluarga = $sktmData['anggota_keluarga'] ?? [];

                if ($subformat === 'pelajar') {
                    $defaultPejabatNama = $pejabat_lurah ?? 'KHAERUL IHWAN S, Kom, M.A.P';
                    $defaultPejabatNip = $nip_lurah ?? '19770724 200604 1 015';
                    $defaultPejabatJabatan = 'LURAH PALANRO';
                } else {
                    $defaultPejabatNama = $pejabat_kasi ?? 'SARRAPA,S.Sos';
                    $defaultPejabatNip = $nip_kasi ?? '198004162009012004';
                    $defaultPejabatJabatan = 'KASI TATA PEMERINTAHAN';
                }

                $pejabatSktmNama = $sktmData['pejabat_nama'] ?? $defaultPejabatNama;
                $pejabatSktmNip = $sktmData['pejabat_nip'] ?? $defaultPejabatNip;
                $pejabatSktmJabatan = $sktmData['pejabat_jabatan'] ?? $defaultPejabatJabatan;
            @endphp

            <!-- KOP RESMI PEMERINTAH KABUPATEN BARRU -->
            <div class="kop-surat" style="margin-bottom: 2px;">
                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kabupaten Barru" class="kop-logo">
                <div class="kop-teks">
                    <h3 style="font-weight: normal; font-size: 14pt; margin: 0 0 1px 0; text-transform: uppercase;">PEMERINTAH KABUPATEN BARRU</h3>
                    <h2 style="font-weight: normal; font-size: 15pt; margin: 0 0 1px 0; text-transform: uppercase;">KECAMATAN MALLUSETASI</h2>
                    <h1 style="font-weight: bold; font-size: 16pt; margin: 0 0 2px 0; text-transform: uppercase;">KELURAHAN PALANRO</h1>
                    <p style="margin: 0; text-align: center; font-size: 10pt; font-weight: normal;">Jl. Veteran No. 01 Palanro</p>
                </div>
            </div>
            <div style="text-align: right; font-weight: bold; font-size: 10pt; margin-top: 2px; margin-bottom: 4px;">
                Kode Pos : 90753
            </div>
            <div class="kop-garis" style="margin-top: 2px; margin-bottom: 14px;">
                <div class="kop-garis-tipis"></div>
                <div class="kop-garis-tebal"></div>
            </div>

            <!-- JUDUL SURAT -->
            <div class="judul-surat" style="margin-top: 8px; margin-bottom: 18px;">
                <h2 style="font-size: 13pt; text-decoration: underline; font-weight: bold; letter-spacing: 0.3px; margin-bottom: 2px;">SURAT KETERANGAN TIDAK MAMPU</h2>
                <p style="font-size: 11pt; font-weight: normal;">
                    NOMOR : 401 / <span style="display:inline-block; min-width: 65px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> / KEL. PALANRO
                </p>
            </div>

            <p style="margin-bottom: 6px; font-weight: bold; font-size: 11.5pt;">Yang bertanda tangan dibawah ini :</p>

            <table style="border-collapse: collapse; margin: 4px 0 14px 48px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0;">NAMA</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ str_replace(', ', ',', $pejabatSktmNama) }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; font-weight: normal;">NIP</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ $pejabatSktmNip }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0;">JABATAN</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ $pejabatSktmJabatan }}</td>
                </tr>
            </table>

            <p style="margin-bottom: 6px; font-size: 11.5pt;">Menerangkan :</p>

            @if($subformat == 'bpjs')
                {{-- FORMAT 1: BPJS - TABEL ANGGOTA KELUARGA (SESUAI FOTO RESMI BPJS) --}}
                <table style="width: 100%; border-collapse: collapse; margin: 10px 0 16px 0; font-size: 11pt; border: 1.5px solid #000;">
                    <thead>
                        <tr>
                            <th style="border: 1px solid #000; padding: 5px 6px; width: 45px; text-align: center;">NO</th>
                            <th style="border: 1px solid #000; padding: 5px 8px; text-align: left; width: 220px;">NAMA</th>
                            <th style="border: 1px solid #000; padding: 5px 8px; text-align: left; width: 170px;">ALAMAT</th>
                            <th style="border: 1px solid #000; padding: 5px 8px; text-align: left;">TEMPAT/TANGGAL LAHIR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggotaKeluarga as $idx => $item)
                            <tr>
                                <td style="border: 1px solid #000; padding: 4px 6px; text-align: center;">{{ $item['no'] ?? ($idx + 1) }}.</td>
                                <td style="border: 1px solid #000; padding: 4px 8px; font-weight: bold;">{{ strtoupper($item['nama'] ?? '') }}</td>
                                <td style="border: 1px solid #000; padding: 4px 8px;">{{ $item['alamat'] ?? ($lingkunganSktm ?? 'Palanro Utara') }}</td>
                                <td style="border: 1px solid #000; padding: 4px 8px;">{{ $item['ttl'] ?? ($item['tempat_lahir'] ?? '-') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td style="border: 1px solid #000; padding: 4px 6px; text-align: center;">1.</td>
                                <td style="border: 1px solid #000; padding: 4px 8px; font-weight: bold;">{{ $namaSktm }}</td>
                                <td style="border: 1px solid #000; padding: 4px 8px;">{{ $lingkunganSktm ?? 'Palanro Utara' }}</td>
                                <td style="border: 1px solid #000; padding: 4px 8px;">{{ $tempatLahirSktm }}, {{ $tglLahirSktm }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <p class="paragraf" style="text-align: left; text-indent: 32px; line-height: 1.5; margin-bottom: 12px; font-size: 11.5pt;">
                    Bahwa yang tersebut namanya diatas benar-benar penduduk lingkungan {{ $lingkunganSktm ?? 'Palanro Utara' }}, Kelurahan Palanro Kecamatan Mallusetasi Kabupaten Barru, dan tergolong keluarga yang kurang mampu.
                </p>

            @elseif($subformat == 'pelajar')
                {{-- FORMAT 2: PELAJAR - INDIVIDU DENGAN DATA ORANG TUA / WALI (SESUAI FOTO RESMI PELAJAR) --}}
                <table style="border-collapse: collapse; margin: 4px 0 16px 48px; font-size: 11.5pt;">
                    <tr>
                        <td style="width: 185px; padding: 2px 0;">NAMA</td>
                        <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                        <td style="padding: 2px 0;"><strong>{{ $namaSktm }}</strong></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 0;">TEMPAT/TGL LAHIR</td>
                        <td style="text-align: center; padding: 2px 0;">:</td>
                        <td style="padding: 2px 0;">{{ $tempatLahirSktm }}, {{ $tglLahirSktm }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 0;">AGAMA</td>
                        <td style="text-align: center; padding: 2px 0;">:</td>
                        <td style="padding: 2px 0;">{{ $agamaSktm }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 0;">PEKERJAAN</td>
                        <td style="text-align: center; padding: 2px 0;">:</td>
                        <td style="padding: 2px 0;">{{ $pekerjaanSktm ?: 'PELAJAR/MAHASISWA' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 0; vertical-align: top;">ALAMAT</td>
                        <td style="text-align: center; padding: 2px 0; vertical-align: top;">:</td>
                        <td style="padding: 2px 0;">{{ $alamatSktm }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 0; vertical-align: top;">ORANG TUA/WALI</td>
                        <td style="text-align: center; padding: 2px 0; vertical-align: top;">:</td>
                        <td style="padding: 2px 0;">
                            <div>AYAH &nbsp;: {{ $is_preview ? '' : strtoupper($sktmData['orang_tua']['nama_ayah'] ?? '') }}</div>
                            <div style="margin-top: 2px;">IBU &nbsp;&nbsp;&nbsp;: {{ $is_preview ? '' : strtoupper($sktmData['orang_tua']['nama_ibu'] ?? '') }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 0; vertical-align: top;">PEKERJAAN</td>
                        <td style="text-align: center; padding: 2px 0; vertical-align: top;">:</td>
                        <td style="padding: 2px 0;">
                            <div>AYAH &nbsp;: {{ $is_preview ? '' : strtoupper($sktmData['orang_tua']['pekerjaan_ayah'] ?? '') }}</div>
                            <div style="margin-top: 2px;">IBU &nbsp;&nbsp;&nbsp;: {{ $is_preview ? '' : strtoupper($sktmData['orang_tua']['pekerjaan_ibu'] ?? '') }}</div>
                        </td>
                    </tr>
                </table>

                <p class="paragraf" style="text-align: left; text-indent: 32px; line-height: 1.5; margin-bottom: 12px; font-size: 11.5pt;">
                    Bahwa yang tersebut namanya diatas benar-benar Penduduk {{ $lingkunganSktm ?? 'RT.03/RW.04 Pekkae' }}, Kelurahan Palanro Kecamatan Mallusetasi Kabupaten Barru, dan yang bersangkutan Keluarga yang tidak mampu.
                </p>

            @else
                {{-- FORMAT 3: UMUM - PERORANGAN WARGA UMUM (SESUAI FOTO RESMI UMUM) --}}
                <table style="border-collapse: collapse; margin: 4px 0 16px 48px; font-size: 11.5pt;">
                    <tr>
                        <td style="width: 185px; white-space: nowrap; padding: 2.5px 0;">NAMA</td>
                        <td style="width: 25px; text-align: center; padding: 2.5px 0;">:</td>
                        <td style="padding: 2.5px 0;"><strong>{{ $namaSktm }}</strong></td>
                    </tr>
                    <tr>
                        <td style="padding: 2.5px 0;">TEMPAT/TGL LAHIR</td>
                        <td style="text-align: center; padding: 2.5px 0;">:</td>
                        <td style="padding: 2.5px 0;">{{ $tempatLahirSktm }}, {{ $tglLahirSktm }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2.5px 0;">AGAMA</td>
                        <td style="text-align: center; padding: 2.5px 0;">:</td>
                        <td style="padding: 2.5px 0;">{{ $agamaSktm }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2.5px 0;">PEKERJAAN</td>
                        <td style="text-align: center; padding: 2.5px 0;">:</td>
                        <td style="padding: 2.5px 0;">{{ $pekerjaanSktm }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2.5px 0;">NIK</td>
                        <td style="text-align: center; padding: 2.5px 0;">:</td>
                        <td style="padding: 2.5px 0; font-size: 11.5pt;">{{ $nikSktm }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2.5px 0; vertical-align: top;">ALAMAT</td>
                        <td style="text-align: center; padding: 2.5px 0; vertical-align: top;">:</td>
                        <td style="padding: 2.5px 0;">{{ $alamatSktm }}</td>
                    </tr>
                </table>

                <p class="paragraf" style="text-align: left; text-indent: 32px; line-height: 1.5; margin-bottom: 12px; font-size: 11.5pt;">
                    Bahwa yang tersebut namanya diatas benar-benar Penduduk {{ $lingkunganSktm ?? 'RT.03/RW.04 Pekkae' }}, Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru, dan tergolong Keluarga yang tidak mampu .
                </p>
            @endif

            <p class="paragraf" style="text-align: left; text-indent: 32px; line-height: 1.5; margin-bottom: 24px; font-size: 11.5pt;">
                Demikian Surat Keterangan ini dibuat dan diberikan kepada yang bersangkutan untuk dipergunakan seperlunya.
            </p>

            <!-- TANDA TANGAN DUAL (KIRI: CAMAT MALLUSETASI, KANAN: KASI TAPEM) SESUAI FOTO RESMI -->
            <div class="ttd-dual" style="display: flex; justify-content: space-between; width: 100%; margin-top: 30px; page-break-inside: avoid;">
                <!-- Kiri: Mengetahui Camat (Sesuai Foto Lampiran) -->
                <div class="ttd-box" style="text-align: left; min-width: 250px;">
                    <div style="text-align: left; width: 235px;">
                        <p style="margin: 0 0 2px 0; font-weight: bold; font-size: 11.5pt;">Agno:</p>
                        <p style="margin: 0 0 2px 0; font-weight: bold; font-size: 11.5pt;">Mengetahui,</p>
                        <p style="margin: 0; font-weight: bold; font-size: 11.5pt;">Camat Mallusetasi</p>
                    </div>
                    <div style="height: 55px;"></div>
                    <div style="width: 235px; border-bottom: 1.5px solid #000; line-height: 0.65; margin-bottom: 3px; overflow: hidden; white-space: nowrap;">
                        <span style="font-family: monospace; font-size: 11pt; letter-spacing: 0.5px;">....................................................</span>
                    </div>
                    <div style="width: 235px; font-size: 11pt; overflow: hidden; white-space: nowrap; line-height: 1.2;">
                        <span style="font-weight: bold;">NIP</span><span style="font-family: monospace; letter-spacing: 0.5px;">................................................</span>
                    </div>
                </div>

                <!-- Kanan: Pejabat Penandatangan -->
                <div class="ttd-box" style="text-align: left; min-width: 250px;">
                    <p style="margin-bottom: 2px;">Palanro, {{ $tanggal_surat }}</p>
                    <p style="font-weight: bold; margin-bottom: 8px;">{{ $pejabatSktmJabatan }}</p>
                    @include('surat.partials.ttd-img', [
                        'jabatan' => $pejabatSktmJabatan,
                        'nama' => $pejabatSktmNama,
                        'imgId' => 'img-ttd-sktm',
                        'height' => 60,
                    ])
                    <div style="display: inline-block; text-align: left; margin-top: 4px;">
                        <p class="ttd-nama" style="font-weight: bold; text-decoration: underline; font-size: 11pt; margin: 0; line-height: 1.35;">{{ $pejabatSktmNama }}</p>
                        @php
                            $cleanNip = preg_replace('/^NIP\.?\s*/i', '', $pejabatSktmNip);
                            $formattedNip = (!str_contains($cleanNip, ' ') && strlen($cleanNip) === 18)
                                ? substr($cleanNip, 0, 8) . ' ' . substr($cleanNip, 8, 6) . ' ' . substr($cleanNip, 14, 1) . ' ' . substr($cleanNip, 15)
                                : $cleanNip;
                        @endphp
                        <p style="font-weight: bold; font-size: 11pt; margin: 0; line-height: 1.35;">NIP. {{ $formattedNip }}</p>
                    </div>
                </div>
            </div>

        {{-- ========================================================================= --}}
        {{-- TEMPLATE 8: SURAT KETERANGAN KEMATIAN SESUAI CONTOH FOTO RESMI (FOTO 4)     --}}
        {{-- ========================================================================= --}}
        @elseif($template == 'kematian')
            @php
                $kematianData = $detail['kematian'] ?? [];
                $namaAlmarhum = strtoupper($kematianData['nama_almarhum'] ?? '-');
                $umurAlmarhum = strtoupper($kematianData['umur'] ?? '-');
                $alamatAlmarhum = strtoupper($kematianData['alamat_almarhum'] ?? '-');
                $hariMeninggal = strtoupper($kematianData['hari_meninggal'] ?? '-');

                $rawTglMeninggal = $kematianData['tanggal_meninggal'] ?? date('Y-m-d');
                try {
                    $tglMeninggal = \Carbon\Carbon::parse($rawTglMeninggal)->locale('id')->isoFormat('DD MMMM Y');
                } catch (\Throwable $e) {
                    $tglMeninggal = $rawTglMeninggal;
                }

                $tempatMeninggal = strtoupper($kematianData['tempat_meninggal'] ?? '-');
                $sebabMeninggal = strtoupper($kematianData['sebab_meninggal'] ?? '-');
                $rawNamaPelapor = $kematianData['nama_pelapor'] ?? ($kematianData['pelapor']['nama'] ?? ($warga->nama ?? '-'));
                $namaPelapor = ucwords(strtolower($rawNamaPelapor));
                $nikPelapor = $kematianData['nik_pelapor'] ?? ($kematianData['pelapor']['nik'] ?? ($warga->nik ?? '-'));
                $rawHubunganPelapor = $kematianData['hubungan_pelapor'] ?? ($kematianData['pelapor']['hubungan'] ?? '-');
                $hubunganPelapor = ucwords(strtolower($rawHubunganPelapor));

                $pejabatKematianNama = $kematianData['pejabat_nama'] ?? ($pejabat_kasi ?? 'SARRAPA,S.Sos');
                $pejabatKematianNip = $kematianData['pejabat_nip'] ?? ($nip_kasi ?? '198004162009012004');
                $pejabatKematianJabatan = $kematianData['pejabat_jabatan'] ?? 'KASI TATA PEMERINTAHAN';
            @endphp

            <!-- KOP RESMI PEMERINTAH KABUPATEN BARRU -->
            <div class="kop-surat" style="margin-bottom: 2px;">
                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kabupaten Barru" class="kop-logo">
                <div class="kop-teks">
                    <h3 style="font-weight: normal; font-size: 14pt; margin: 0 0 1px 0; text-transform: uppercase;">PEMERINTAH KABUPATEN BARRU</h3>
                    <h2 style="font-weight: normal; font-size: 15pt; margin: 0 0 1px 0; text-transform: uppercase;">KECAMATAN MALLUSETASI</h2>
                    <h1 style="font-weight: bold; font-size: 16pt; margin: 0 0 2px 0; text-transform: uppercase;">KELURAHAN PALANRO</h1>
                    <p style="margin: 0; text-align: center; font-size: 10pt; font-weight: normal;">Jl. Veteran No. 01 Palanro</p>
                </div>
            </div>
            <div style="text-align: right; font-weight: bold; font-size: 10pt; margin-top: 2px; margin-bottom: 4px;">
                Kode Pos : 90753
            </div>
            <div class="kop-garis" style="margin-top: 2px; margin-bottom: 14px;">
                <div class="kop-garis-tipis"></div>
                <div class="kop-garis-tebal"></div>
            </div>

            <!-- JUDUL SURAT -->
            <div class="judul-surat" style="margin-top: 8px; margin-bottom: 18px;">
                <h2 style="font-size: 13pt; text-decoration: underline; font-weight: bold; letter-spacing: 0.3px; margin-bottom: 2px;">SURAT KETERANGAN KEMATIAN</h2>
                <p style="font-size: 11pt; font-weight: normal;">
                    NOMOR : 472.1.12 / <span style="display:inline-block; min-width: 65px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> / KEL. PALANRO
                </p>
            </div>

            <p style="margin-bottom: 6px; font-weight: bold; font-size: 11.5pt;">Yang bertanda tangan dibawah ini :</p>

            <table style="border-collapse: collapse; margin: 4px 0 14px 48px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0;">NAMA</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: normal;">{{ str_replace(', ', ',', $pejabatKematianNama) }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0;">JABATAN</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: normal;">{{ $pejabatKematianJabatan }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; font-weight: normal;">NIP</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: normal;">{{ $pejabatKematianNip }}</td>
                </tr>
            </table>

            <p style="margin-bottom: 6px; font-size: 11.5pt;">Menerangkan Bahwa :</p>

            <table style="border-collapse: collapse; margin: 4px 0 14px 48px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0;">NAMA</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: normal;">{{ $namaAlmarhum }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0;">UMUR</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: normal;">{{ $umurAlmarhum }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; vertical-align: top;">ALAMAT</td>
                    <td style="text-align: center; padding: 2px 0; vertical-align: top;">:</td>
                    <td style="padding: 2px 0; font-weight: normal;">{{ $alamatAlmarhum }}</td>
                </tr>
            </table>

            <p style="margin-bottom: 6px; font-size: 11.5pt;">Telah meninggal dunia pada :</p>

            <table style="border-collapse: collapse; margin: 4px 0 6px 48px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0;">Hari</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: normal;">{{ $hariMeninggal }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0;">Tanggal</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: normal;">{{ $tglMeninggal }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0;">Di</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: normal;">{{ $tempatMeninggal }}</td>
                </tr>
            </table>

            <p style="margin-bottom: 12px; font-size: 11.5pt;">Disebabkan karena : <strong>{{ $sebabMeninggal }}</strong></p>

            <p style="margin-bottom: 6px; margin-left: 24px; font-weight: bold; font-size: 11.5pt;">Data Pelapor :</p>

            <table style="border-collapse: collapse; margin: 4px 0 16px 24px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 100px; padding: 2px 0; font-weight: bold;">Nama</td>
                    <td style="width: 20px; text-align: center; padding: 2px 0; font-weight: bold;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ $namaPelapor }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; font-weight: bold;">NIK</td>
                    <td style="text-align: center; padding: 2px 0; font-weight: bold;">:</td>
                    <td style="padding: 2px 0; font-weight: bold; font-size: 11.5pt;">{{ $nikPelapor }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; font-weight: bold;">HUBUNGAN</td>
                    <td style="text-align: center; padding: 2px 0; font-weight: bold;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ $hubunganPelapor }}</td>
                </tr>
            </table>

            <p class="paragraf" style="text-align: left; text-indent: 0; line-height: 1.5; margin-bottom: 24px; font-size: 11.5pt;">
                Demikian Surat keterangan ini dibuat atas dasar yang sebenarnya.
            </p>

            <div class="ttd-wrapper" style="margin-top: 30px; display: flex; justify-content: flex-end;">
                <div class="ttd-box" style="text-align: left; min-width: 250px;">
                    <p style="margin-bottom: 2px;">Palanro, {{ $tanggal_surat }}</p>
                    <p style="font-weight: bold; margin-bottom: 8px;">{{ $pejabatKematianJabatan }}</p>
                    @include('surat.partials.ttd-img', [
                        'jabatan' => $pejabatKematianJabatan,
                        'nama' => $pejabatKematianNama,
                        'imgId' => 'img-ttd-kematian',
                    ])
                    <div style="display: inline-block; text-align: left; margin-top: 4px;">
                        <p class="ttd-nama" style="font-weight: bold; text-decoration: underline; font-size: 11pt; margin: 0; line-height: 1.35;">{{ $pejabatKematianNama }}</p>
                        @php
                            $cleanKematianNip = preg_replace('/^NIP\.?\s*/i', '', $pejabatKematianNip);
                            $formattedKematianNip = (!str_contains($cleanKematianNip, ' ') && strlen($cleanKematianNip) === 18)
                                ? substr($cleanKematianNip, 0, 8) . ' ' . substr($cleanKematianNip, 8, 6) . ' ' . substr($cleanKematianNip, 14, 1) . ' ' . substr($cleanKematianNip, 15)
                                : $cleanKematianNip;
                        @endphp
                        <p style="font-weight: bold; font-size: 11pt; margin: 0; line-height: 1.35;">NIP. {{ $formattedKematianNip }}</p>
                    </div>
                </div>
            </div>

        {{-- ========================================================================= --}}
        {{-- TEMPLATE: SURAT KETERANGAN PENGANTAR HILANG (SESUAI FOTO RESMI 1)          --}}
        {{-- ========================================================================= --}}
        @elseif($template == 'hilang')
            @php
                $hilangData = $detail['hilang'] ?? [];
                $namaHilang = strtoupper($hilangData['nama'] ?? ($warga->nama ?? '-'));
                $ttlHilang = strtoupper(($hilangData['tempat_lahir'] ?? ($warga->tempat_lahir ?? '-')) . ',' . ($hilangData['tanggal_lahir'] ?? ($warga->tanggal_lahir ? $warga->tanggal_lahir->format('d-m-Y') : '-')));
                $jkHilang = strtoupper($hilangData['jenis_kelamin'] ?? ($warga->jenis_kelamin ?? 'LAKI-LAKI'));
                $agamaHilang = strtoupper($hilangData['agama'] ?? ($warga->agama ?? '-'));
                $alamatHilang = strtoupper($hilangData['alamat'] ?? ($warga->alamat ?? '-'));
                $lingkunganHilang = $hilangData['lingkungan'] ?? '-';
                $barangHilang = $hilangData['barang_hilang'] ?? '-';
                $nomorDokumenHilang = $hilangData['nomor_dokumen_hilang'] ?? '-';
                $lokasiKehilangan = $hilangData['lokasi_kehilangan'] ?? '-';

                $pejabatHilangNama = $hilangData['pejabat_nama'] ?? ($pejabat_kasi ?? 'SARRAPA,S.Sos');
                $pejabatHilangNip = $hilangData['pejabat_nip'] ?? ($nip_kasi ?? '198004162009012004');
                $pejabatHilangJabatan = $hilangData['pejabat_jabatan'] ?? 'KASI TATA PEMERINTAHAN';
                $pekerjaanHilang = strtoupper($hilangData['pekerjaan'] ?? ($warga->pekerjaan ?? '-'));
            @endphp

            <!-- KOP RESMI PEMERINTAH KABUPATEN BARRU -->
            <div class="kop-surat" style="margin-bottom: 2px;">
                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kabupaten Barru" class="kop-logo">
                <div class="kop-teks">
                    <h3 style="font-weight: normal; font-size: 14pt; margin: 0 0 1px 0; text-transform: uppercase;">PEMERINTAH KABUPATEN BARRU</h3>
                    <h2 style="font-weight: normal; font-size: 15pt; margin: 0 0 1px 0; text-transform: uppercase;">KECAMATAN MALLUSETASI</h2>
                    <h1 style="font-weight: bold; font-size: 16pt; margin: 0 0 2px 0; text-transform: uppercase;">KELURAHAN PALANRO</h1>
                    <p style="margin: 0; text-align: center; font-size: 10pt; font-weight: normal;">Jl. Veteran No. 01 Palanro</p>
                </div>
            </div>
            <div style="text-align: right; font-weight: bold; font-size: 10pt; margin-top: 2px; margin-bottom: 4px;">
                Kode Pos : 90753
            </div>
            <div class="kop-garis" style="margin-top: 2px; margin-bottom: 14px;">
                <div class="kop-garis-tipis"></div>
                <div class="kop-garis-tebal"></div>
            </div>

            <!-- JUDUL SURAT -->
            <div class="judul-surat" style="margin-top: 8px; margin-bottom: 18px;">
                <h2 style="font-size: 13pt; text-decoration: underline; font-weight: bold; margin-bottom: 2px;">SURAT KETERANGAN PENGANTAR HILANG</h2>
                <p style="font-size: 11pt; font-weight: normal;">
                    NOMOR : 400.12 / <span style="display:inline-block; min-width: 65px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> / Kel. Palanro
                </p>
            </div>

            <p style="margin-bottom: 6px; font-weight: bold; font-size: 11.5pt;">Yang bertanda tangan dibawah ini :</p>

            <table style="border-collapse: collapse; margin: 4px 0 14px 48px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0;">NAMA</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ str_replace(', ', ',', $pejabatHilangNama) }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; font-weight: normal;">NIP</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ trim(preg_replace('/^NIP\.?\s*/i', '', $pejabatHilangNip)) }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0;">JABATAN</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ $pejabatHilangJabatan }}</td>
                </tr>
            </table>

            <p style="margin-top: 16px; margin-bottom: 6px; font-size: 11.5pt;">Menerangkan bahwa :</p>

            <table style="border-collapse: collapse; margin: 4px 0 14px 48px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0; white-space: nowrap;">NAMA</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;"><strong>{{ $namaHilang }}</strong></td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">TEMPAT TANGGAL LAHIR</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $ttlHilang }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">JENIS KELAMIN</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $jkHilang }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">AGAMA</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $agamaHilang }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">PEKERJAAN</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $pekerjaanHilang }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; vertical-align: top; white-space: nowrap;">ALAMAT</td>
                    <td style="text-align: center; padding: 2px 0; vertical-align: top;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $alamatHilang }}</td>
                </tr>
            </table>

            <p class="paragraf" style="text-align: justify; text-indent: 32px; line-height: 1.5; margin-bottom: 12px; font-size: 11.5pt;">
                Benar bahwa nama tersebut diatas adalah penduduk lingkungan {{ $lingkunganHilang }}, Kel. Palanro , Kecamatan Mallusetasi, Kabupaten Barru dan melaporkan telah kehilangan/tercecer {{ $barangHilang }} @if($nomorDokumenHilang) dengan Nomor KK {{ $nomorDokumenHilang }} @endif {{ $lokasiKehilangan }}.
            </p>

            <p class="paragraf" style="text-align: justify; text-indent: 32px; line-height: 1.5; margin-bottom: 24px; font-size: 11.5pt;">
                Demikian Surat Keterangan ini kami buat untuk dipergunakan sebagaimana mestinya.
            </p>

            <div class="ttd-wrapper" style="margin-top: 30px; display: flex; justify-content: flex-end;">
                <div class="ttd-box" style="text-align: left; min-width: 250px;">
                    <p style="margin-bottom: 2px;">Palanro, {{ $tanggal_surat }}</p>
                    <p style="font-weight: bold; margin-bottom: 8px;">{{ $pejabatHilangJabatan }}</p>
                    @include('surat.partials.ttd-img', [
                        'jabatan' => $pejabatHilangJabatan,
                        'nama' => $pejabatHilangNama,
                        'imgId' => 'img-ttd-hilang',
                    ])
                    <div style="display: inline-block; text-align: left; margin-top: 4px;">
                        <p class="ttd-nama" style="font-weight: bold; text-decoration: underline; font-size: 11pt; margin: 0; line-height: 1.35;">{{ $pejabatHilangNama }}</p>
                        <p style="font-weight: bold; font-size: 11pt; margin: 0; line-height: 1.35;">NIP. {{ $pejabatHilangNip }}</p>
                    </div>
                </div>
            </div>

        {{-- ========================================================================= --}}
        {{-- TEMPLATE: SURAT KETERANGAN TIDAK BERADA DI TEMPAT (SESUAI FOTO RESMI 2)    --}}
        {{-- ========================================================================= --}}
        @elseif($template == 'tidak_berada')
            @php
                $tidakBeradaData = $detail['tidak_berada'] ?? [];
                $namaTdkBerada = strtoupper($tidakBeradaData['nama'] ?? ($warga->nama ?? '-'));
                $ttlTdkBerada = strtoupper(($tidakBeradaData['tempat_lahir'] ?? ($warga->tempat_lahir ?? '-')) . ',' . ($tidakBeradaData['tanggal_lahir'] ?? ($warga->tanggal_lahir ? $warga->tanggal_lahir->format('d-m-Y') : '-')));
                $alamatTdkBerada = strtoupper($tidakBeradaData['alamat'] ?? ($warga->alamat ?? '-'));
                $pekerjaanTdkBerada = strtoupper($tidakBeradaData['pekerjaan'] ?? ($warga->pekerjaan ?? 'WIRASWASTA'));
                $lingkunganTdkBerada = $tidakBeradaData['lingkungan'] ?? '-';
                $keteranganKeberadaan = $tidakBeradaData['keterangan_keberadaan'] ?? ('Sedang berada di ' . ($tidakBeradaData['lokasi_sekarang'] ?? '-'));

                $pejabatTdkBeradaNama = $tidakBeradaData['pejabat_nama'] ?? ($pejabat_lurah ?? 'KHAERUL IHWAN, S.Kom., M.AP');
                $pejabatTdkBeradaNip = $tidakBeradaData['pejabat_nip'] ?? ($nip_lurah ?? '19770724 200604 1 015');
                $pejabatTdkBeradaJabatan = $tidakBeradaData['pejabat_jabatan'] ?? 'LURAH PALANRO';
            @endphp

            <!-- KOP RESMI PEMERINTAH KABUPATEN BARRU -->
            <div class="kop-surat" style="margin-bottom: 2px;">
                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kabupaten Barru" class="kop-logo">
                <div class="kop-teks">
                    <h3 style="font-weight: normal; font-size: 14pt; margin: 0 0 1px 0; text-transform: uppercase;">PEMERINTAH KABUPATEN BARRU</h3>
                    <h2 style="font-weight: normal; font-size: 15pt; margin: 0 0 1px 0; text-transform: uppercase;">KECAMATAN MALLUSETASI</h2>
                    <h1 style="font-weight: bold; font-size: 16pt; margin: 0 0 2px 0; text-transform: uppercase;">KELURAHAN PALANRO</h1>
                    <p style="margin: 0; text-align: center; font-size: 10pt; font-weight: normal;">Jl. Veteran No. 01 Palanro</p>
                </div>
            </div>
            <div style="text-align: right; font-weight: bold; font-size: 10pt; margin-top: 2px; margin-bottom: 4px;">
                Kode Pos : 90753
            </div>
            <div class="kop-garis" style="margin-top: 2px; margin-bottom: 14px;">
                <div class="kop-garis-tipis"></div>
                <div class="kop-garis-tebal"></div>
            </div>

            <!-- JUDUL SURAT -->
            <div class="judul-surat" style="margin-top: 8px; margin-bottom: 18px;">
                <h2 style="font-size: 13pt; text-decoration: underline; font-weight: bold; margin-bottom: 2px;">SURAT KETERANGAN TIDAK BERADA DI TEMPAT</h2>
                <p style="font-size: 11pt; font-weight: normal;">
                    NOMOR : 400.10.2.1 / <span style="display:inline-block; min-width: 65px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> / KEL.PALANRO
                </p>
            </div>

            <p style="margin-bottom: 6px; font-size: 11.5pt; font-weight: bold;">Yang bertanda tangan dibawah ini :</p>

            <table style="border-collapse: collapse; margin: 4px 0 14px 48px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0;">NAMA</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ str_replace(', ', ',', $pejabatTdkBeradaNama) }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; font-weight: normal;">NIP</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ trim(preg_replace('/^NIP\.?\s*/i', '', $pejabatTdkBeradaNip)) }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0;">JABATAN</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ $pejabatTdkBeradaJabatan }}</td>
                </tr>
            </table>

            <p style="margin-bottom: 6px; font-size: 11.5pt;">Menerangkan :</p>

            <table style="border-collapse: collapse; margin: 4px 0 14px 48px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0; white-space: nowrap;">NAMA</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;"><strong>{{ $namaTdkBerada }}</strong></td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">TEMPAT TANGGAL LAHIR</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $ttlTdkBerada }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; vertical-align: top; white-space: nowrap;">ALAMAT</td>
                    <td style="text-align: center; padding: 2px 0; vertical-align: top;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $alamatTdkBerada }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">PEKERJAAN</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $pekerjaanTdkBerada }}</td>
                </tr>
            </table>

            <p class="paragraf" style="text-align: justify; text-indent: 32px; line-height: 1.5; margin-bottom: 12px; font-size: 11.5pt;">
                Bahwa yang tersebut namanya diatas benar-benar Penduduk {{ $lingkunganTdkBerada }}, Kelurahan Palanro, Kec. Mallusetasi Kab. Barru, dan sekarang tidak berada di tempat {{ $keteranganKeberadaan }}.
            </p>

            <p class="paragraf" style="text-align: justify; text-indent: 32px; line-height: 1.5; margin-bottom: 24px; font-size: 11.5pt;">
                Demikian Surat Keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.
            </p>

            <div class="ttd-wrapper" style="margin-top: 30px; display: flex; justify-content: flex-end;">
                <div class="ttd-box" style="text-align: left; min-width: 250px;">
                    <p style="margin-bottom: 2px;">Palanro, {{ $tanggal_surat }}</p>
                    <p style="font-weight: bold; margin-bottom: 8px;">{{ $pejabatTdkBeradaJabatan }}</p>
                    @include('surat.partials.ttd-img', [
                        'jabatan' => $pejabatTdkBeradaJabatan,
                        'nama' => $pejabatTdkBeradaNama,
                        'imgId' => 'img-ttd-tidak-berada',
                    ])
                    <div style="display: inline-block; text-align: left; margin-top: 4px;">
                        <p class="ttd-nama" style="font-weight: bold; text-decoration: underline; font-size: 11pt; margin: 0; line-height: 1.35;">{{ $pejabatTdkBeradaNama }}</p>
                        <p style="font-weight: bold; font-size: 11pt; margin: 0; line-height: 1.35;">NIP. {{ $pejabatTdkBeradaNip }}</p>
                    </div>
                </div>
            </div>

        {{-- ========================================================================= --}}
        {{-- TEMPLATE: SURAT REKOMENDASI (SESUAI FOTO RESMI 3)                         --}}
        {{-- ========================================================================= --}}
        @elseif($template == 'rekomendasi')
            @php
                $rekomData = $detail['rekomendasi'] ?? [];
                $namaKetuaRekom = strtoupper($rekomData['nama_ketua'] ?? ($warga->nama ?? '-'));
                $hariTglKegiatanRekom = $rekomData['hari_tgl_kegiatan'] ?? '-';
                $tempatPelaksanaanRekom = $rekomData['tempat_pelaksanaan'] ?? '-';
                $kegiatanRekom = $rekomData['kegiatan'] ?? '-';
                $tembusanRekom = $rekomData['tembusan'] ?? '-';

                $pejabatRekomNama = $rekomData['pejabat_nama'] ?? ($pejabat_lurah ?? 'KHAERUL IHWAN, S.Kom., M.AP');
                $pejabatRekomNip = $rekomData['pejabat_nip'] ?? ($nip_lurah ?? '19770724 200604 1 015');
                $pejabatRekomJabatan = $rekomData['pejabat_jabatan'] ?? 'LURAH PALANRO';
            @endphp

            <!-- KOP RESMI PEMERINTAH KABUPATEN BARRU -->
            <div class="kop-surat" style="margin-bottom: 2px;">
                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kabupaten Barru" class="kop-logo">
                <div class="kop-teks">
                    <h3 style="font-weight: normal; font-size: 14pt; margin: 0 0 1px 0; text-transform: uppercase;">PEMERINTAH KABUPATEN BARRU</h3>
                    <h2 style="font-weight: normal; font-size: 15pt; margin: 0 0 1px 0; text-transform: uppercase;">KECAMATAN MALLUSETASI</h2>
                    <h1 style="font-weight: bold; font-size: 16pt; margin: 0 0 2px 0; text-transform: uppercase;">KELURAHAN PALANRO</h1>
                    <p style="margin: 0; text-align: center; font-size: 10pt; font-weight: normal;">Jl. Veteran No. 01 Palanro</p>
                </div>
            </div>
            <div style="text-align: right; font-weight: bold; font-size: 10pt; margin-top: 2px; margin-bottom: 4px;">
                Kode Pos : 90753
            </div>
            <div class="kop-garis" style="margin-top: 2px; margin-bottom: 14px;">
                <div class="kop-garis-tipis"></div>
                <div class="kop-garis-tebal"></div>
            </div>

            <!-- JUDUL SURAT -->
            <div class="judul-surat" style="margin-top: 8px; margin-bottom: 18px;">
                <h2 style="font-size: 13pt; text-decoration: underline; font-weight: bold; margin-bottom: 2px;">SURAT REKOMENDASI</h2>
                <p style="font-size: 11pt; font-weight: normal;">
                    NO : 500.2.2.7 / <span style="display:inline-block; min-width: 65px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> / KEL.PALANRO
                </p>
            </div>

            <p style="margin-bottom: 6px; font-weight: bold; font-size: 11.5pt;">Yang bertanda tangan dibawah ini :</p>

            <table style="border-collapse: collapse; margin: 4px 0 14px 48px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0;">Nama</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ str_replace(', ', ',', $pejabatRekomNama) }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0;">Jabatan</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ $pejabatRekomJabatan }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; font-weight: normal;">NIP</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ trim(preg_replace('/^NIP\.?\s*/i', '', $pejabatRekomNip)) }}</td>
                </tr>
            </table>

            <p style="margin-bottom: 6px; font-size: 11pt;">Dengan ini memberikan rekomendasi Kepada :</p>

            <table style="border-collapse: collapse; margin: 4px 0 14px 48px; font-size: 11pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0; white-space: nowrap;">Nama Ketua</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;"><strong>{{ $namaKetuaRekom }}</strong></td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">Hari/ Tanggal Kegiatan</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $hariTglKegiatanRekom }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">Tempat Pelaksanaan</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $tempatPelaksanaanRekom }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">Kegiatan</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;"><strong>{{ $kegiatanRekom }}</strong></td>
                </tr>
            </table>

            <p style="text-align: left; text-indent: 0; line-height: 1.5; margin-bottom: 12px; font-size: 11pt;">
                Sehubungan dengan pelaksanaan kegiatan diatas maka sebagai Kepala Kelurahan Palanro memberikan rekomendasi untuk kegiatan tersebut.
            </p>

            <p style="text-align: left; text-indent: 0; line-height: 1.5; margin-bottom: 24px; font-size: 11pt;">
                Demikian Surat rekomendasi kami berikan untuk digunakan sebagaimana mestinya.
            </p>

            <div class="ttd-wrapper" style="margin-top: 30px; display: flex; justify-content: flex-end;">
                <div class="ttd-box" style="text-align: left; min-width: 250px;">
                    <p style="margin-bottom: 2px;">Palanro, {{ $tanggal_surat }}</p>
                    <p style="font-weight: bold; margin-bottom: 8px;">{{ $pejabatRekomJabatan }}</p>
                    @include('surat.partials.ttd-img', [
                        'jabatan' => $pejabatRekomJabatan,
                        'nama' => $pejabatRekomNama,
                        'imgId' => 'img-ttd-rekomendasi',
                    ])
                    <div style="display: inline-block; text-align: left; margin-top: 4px;">
                        <p class="ttd-nama" style="font-weight: bold; text-decoration: underline; font-size: 11pt; margin: 0; line-height: 1.35;">{{ $pejabatRekomNama }}</p>
                        <p style="font-weight: bold; font-size: 11pt; margin: 0; line-height: 1.35;">NIP. {{ $pejabatRekomNip }}</p>
                    </div>
                </div>
            </div>

            <!-- TEMBUSAN -->
            <div style="margin-top: 20px; font-size: 11pt; text-align: left;">
                <p style="text-decoration: underline; font-weight: bold; margin-bottom: 2px;">Tembusan disampaikan kepada Yth:</p>
                <p>1. {{ $is_preview ? 'Camat Mallusetasi' : ($tembusanRekom ?: 'Camat Mallusetasi') }}</p>
            </div>

        {{-- ========================================================================= --}}
        {{-- TEMPLATE: SURAT KETERANGAN PEKERJAAN (SESUAI FOTO RESMI 4)                --}}
        {{-- ========================================================================= --}}
        @elseif($template == 'pekerjaan')
            @php
                $pekerjaanData = $detail['pekerjaan'] ?? [];
                $namaPekerjaan = strtoupper($pekerjaanData['nama'] ?? ($warga->nama ?? '-'));
                $ttlPekerjaan = strtoupper(($pekerjaanData['tempat_lahir'] ?? ($warga->tempat_lahir ?? '-')) . ', ' . ($pekerjaanData['tanggal_lahir'] ?? ($warga->tanggal_lahir ? $warga->tanggal_lahir->format('d-m-Y') : '-')));
                $jkPekerjaan = strtoupper($pekerjaanData['jenis_kelamin'] ?? ($warga->jenis_kelamin ?? 'LAKI-LAKI'));
                $agamaPekerjaan = strtoupper($pekerjaanData['agama'] ?? ($warga->agama ?? '-'));
                $pekerjaanLama = strtoupper($pekerjaanData['pekerjaan_lama'] ?? '-');
                $pekerjaanSekarang = strtoupper($pekerjaanData['pekerjaan_sekarang'] ?? '-');
                $alamatPekerjaan = strtoupper($pekerjaanData['alamat'] ?? ($warga->alamat ?? '-'));
                $lingkunganPekerjaan = $pekerjaanData['lingkungan'] ?? '-';

                $pejabatPekerjaanNama = $pekerjaanData['pejabat_nama'] ?? ($pejabat_kasi ?? 'SARRAPA,S.Sos');
                $pejabatPekerjaanNip = $pekerjaanData['pejabat_nip'] ?? ($nip_kasi ?? '198004162009012004');
                $pejabatPekerjaanJabatan = $pekerjaanData['pejabat_jabatan'] ?? 'KASI TATA PEMERINTAHAN';
            @endphp

            <!-- KOP RESMI PEMERINTAH KABUPATEN BARRU -->
            <div class="kop-surat" style="margin-bottom: 2px;">
                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kabupaten Barru" class="kop-logo">
                <div class="kop-teks">
                    <h3 style="font-weight: normal; font-size: 14pt; margin: 0 0 1px 0; text-transform: uppercase;">PEMERINTAH KABUPATEN BARRU</h3>
                    <h2 style="font-weight: normal; font-size: 15pt; margin: 0 0 1px 0; text-transform: uppercase;">KECAMATAN MALLUSETASI</h2>
                    <h1 style="font-weight: bold; font-size: 16pt; margin: 0 0 2px 0; text-transform: uppercase;">KELURAHAN PALANRO</h1>
                    <p style="margin: 0; text-align: center; font-size: 10pt; font-weight: normal;">Jl. Veteran No. 01 Palanro</p>
                </div>
            </div>
            <div style="text-align: right; font-weight: bold; font-size: 10pt; margin-top: 2px; margin-bottom: 4px;">
                Kode Pos : 90753
            </div>
            <div class="kop-garis" style="margin-top: 2px; margin-bottom: 14px;">
                <div class="kop-garis-tipis"></div>
                <div class="kop-garis-tebal"></div>
            </div>

            <!-- JUDUL SURAT -->
            <div class="judul-surat" style="margin-top: 2px; margin-bottom: 18px;">
                <h2 style="font-size: 12.5pt; text-decoration: underline; font-weight: bold; margin-bottom: 2px;">SURAT KETERANGAN PEKERJAAN</h2>
                <p style="font-size: 11pt; font-weight: normal; margin: 0;">
                    NOMOR : 400.10.2/ <span style="display:inline-block; min-width: 65px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> / KEL.PALANRO
                </p>
            </div>

            <p style="margin-bottom: 6px; font-weight: bold; font-size: 11.5pt;">Yang bertanda tangan dibawah ini :</p>

            <table style="border-collapse: collapse; margin: 4px 0 14px 48px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0;">NAMA</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ str_replace(', ', ',', $pejabatPekerjaanNama) }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; font-weight: normal;">NIP</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ trim(preg_replace('/^NIP\.?\s*/i', '', $pejabatPekerjaanNip)) }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0;">JABATAN</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0; font-weight: bold;">{{ $pejabatPekerjaanJabatan }}</td>
                </tr>
            </table>

            <p style="margin-top: 16px; margin-bottom: 6px; font-size: 11.5pt;">Menerangkan bahwa :</p>

            <table style="border-collapse: collapse; margin: 4px 0 14px 48px; font-size: 11.5pt;">
                <tr>
                    <td style="width: 185px; padding: 2px 0; white-space: nowrap;">NAMA</td>
                    <td style="width: 25px; text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;"><strong>{{ $namaPekerjaan }}</strong></td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">TEMPAT TANGGAL LAHIR</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $ttlPekerjaan }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">JENIS KELAMIN</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $jkPekerjaan }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">AGAMA</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $agamaPekerjaan }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; white-space: nowrap;">PEKERJAAN</td>
                    <td style="text-align: center; padding: 2px 0;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $pekerjaanLama }}</td>
                </tr>
                <tr>
                    <td style="padding: 2px 0; vertical-align: top; white-space: nowrap;">ALAMAT</td>
                    <td style="text-align: center; padding: 2px 0; vertical-align: top;">:</td>
                    <td style="padding: 2px 0 2px 8px;">{{ $alamatPekerjaan }}</td>
                </tr>
            </table>

            <p class="paragraf" style="text-align: justify; text-indent: 40px; line-height: 1.5; margin-bottom: 14px; font-size: 11pt;">
                Benar nama yang tersebut diatas adalah penduduk lingkungan {{ $lingkunganPekerjaan }}, RT 04, RW. 02 ,Kel. Palanro, Kec. Mallusetasi, Kab. Barru. Bersama Surat ini menerangkan bahwa yang bernama diatas sebelumnya memiliki Pekerjaan sebagai <strong>{{ $pekerjaanLama }}</strong> menjadi <strong>{{ $pekerjaanSekarang }}</strong>.
            </p>

            <p class="paragraf" style="text-align: justify; text-indent: 40px; line-height: 1.5; margin-bottom: 24px; font-size: 11pt;">
                Demikian Surat Keterangan ini kami buat untuk dipergunakan sebagaimana mestinya.
            </p>

            <div class="ttd-wrapper" style="margin-top: 25px; display: flex; justify-content: flex-end;">
                <div class="ttd-box" style="min-width: 260px; text-align: left;">
                    <p style="margin-bottom: 2px; font-size: 11pt;">Palanro, {{ $tanggal_surat }}</p>
                    <p style="font-weight: bold; margin-bottom: 6px; font-size: 11pt;">{{ $pejabatPekerjaanJabatan }}</p>
                    @include('surat.partials.ttd-img', [
                        'jabatan' => $pejabatPekerjaanJabatan,
                        'nama' => $pejabatPekerjaanNama,
                        'imgId' => 'img-ttd-pekerjaan',
                    ])
                    <div style="display: inline-block; text-align: left; margin-top: 4px;">
                        <p class="ttd-nama" style="font-weight: bold; text-decoration: underline; font-size: 11pt; margin: 0; line-height: 1.35;">{{ $pejabatPekerjaanNama }}</p>
                        <p style="font-weight: bold; font-size: 11pt; margin: 0; line-height: 1.35;">Nip. {{ $pejabatPekerjaanNip }}</p>
                    </div>
                </div>
            </div>

        {{-- ========================================================================= --}}
        {{-- TEMPLATE 6: SURAT KETERANGAN RESMI STANDAR (SKU, SKTM, DOMISILI, DLL)     --}}
        {{-- ========================================================================= --}}
        @else
            <!-- KOP RESMI PEMERINTAH KABUPATEN BARRU -->
            <div class="kop-surat" style="margin-bottom: 2px;">
                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Kabupaten Barru" class="kop-logo">
                <div class="kop-teks">
                    <h3 style="font-weight: normal; font-size: 14pt; margin: 0 0 1px 0; text-transform: uppercase;">PEMERINTAH KABUPATEN BARRU</h3>
                    <h2 style="font-weight: normal; font-size: 15pt; margin: 0 0 1px 0; text-transform: uppercase;">KECAMATAN MALLUSETASI</h2>
                    <h1 style="font-weight: bold; font-size: 16pt; margin: 0 0 2px 0; text-transform: uppercase;">KELURAHAN PALANRO</h1>
                    <p style="margin: 0; text-align: center; font-size: 10pt; font-weight: normal;">Jl. Veteran No. 01 Palanro</p>
                </div>
            </div>
            <div style="text-align: right; font-weight: bold; font-size: 10pt; margin-top: 2px; margin-bottom: 4px;">
                Kode Pos : 90753
            </div>
            <div class="kop-garis" style="margin-top: 2px; margin-bottom: 14px;">
                <div class="kop-garis-tipis"></div>
                <div class="kop-garis-tebal"></div>
            </div>

            <div class="judul-surat">
                <h2>{{ strtoupper($pengajuan->jenis_surat ?? 'SURAT KETERANGAN') }}</h2>
                <p>Nomor : {!! preg_replace('/\/\s+\//', '/ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; /', e($nomor_surat)) !!}</p>
            </div>

            <p style="margin-bottom: 8px;">
                Yang bertanda tangan di bawah ini, Lurah Palanro, Kecamatan Mallusetasi, Kabupaten Barru, dengan ini menerangkan bahwa :
            </p>

            <table class="data-table">
                <tr>
                    <td class="col-num">1.</td>
                    <td class="col-label">Nama Lengkap</td>
                    <td class="col-colon">:</td>
                    <td class="col-value"><strong>{{ $is_preview ? '' : strtoupper($warga->nama) }}</strong></td>
                </tr>
                <tr>
                    <td class="col-num">2.</td>
                    <td class="col-label">Nomor Induk Kependudukan (NIK)</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : $warga->nik }}</td>
                </tr>
                <tr>
                    <td class="col-num">3.</td>
                    <td class="col-label">Jenis Kelamin</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : $warga->jenis_kelamin }}</td>
                </tr>
                <tr>
                    <td class="col-num">4.</td>
                    <td class="col-label">Tempat / Tanggal Lahir</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : ($warga->tempat_lahir ? $warga->tempat_lahir . ', ' . ($warga->tanggal_lahir ? $warga->tanggal_lahir->translatedFormat('d-m-Y') : '-') : '') }}</td>
                </tr>
                <tr>
                    <td class="col-num">5.</td>
                    <td class="col-label">Kewarganegaraan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $warga->kewarganegaraan ?? 'WNI' }}</td>
                </tr>
                <tr>
                    <td class="col-num">6.</td>
                    <td class="col-label">Agama</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $warga->agama ?? 'Islam' }}</td>
                </tr>
                <tr>
                    <td class="col-num">7.</td>
                    <td class="col-label">Pekerjaan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : ($warga->pekerjaan ?? '-') }}</td>
                </tr>
                <tr>
                    <td class="col-num">8.</td>
                    <td class="col-label">Status Pernikahan</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ ucfirst($warga->status_pernikahan ?? 'Belum Kawin') }}</td>
                </tr>
                <tr>
                    <td class="col-num">9.</td>
                    <td class="col-label">Alamat / Tempat Tinggal</td>
                    <td class="col-colon">:</td>
                    <td class="col-value">{{ $is_preview ? '' : $warga->alamat }}</td>
                </tr>
            </table>

            <p class="paragraf">
                Orang tersebut di atas adalah benar-benar warga yang berdomisili di wilayah Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru. Berdasarkan keterangan dan verifikasi data yang ada pada kami, yang bersangkutan benar mengajukan permohonan dengan maksud dan keterangan sebagai berikut:
            </p>

            <div style="background-color: #f8fafc; border-left: 3px solid #000; padding: 10px 14px; margin: 10px 0; font-size: 11.5pt;">
                <strong>Keterangan / Keperluan:</strong><br>
                {{ $pengajuan->keperluan }}
            </div>

            <p class="paragraf">
                Demikian surat keterangan ini kami berikan kepada yang bersangkutan untuk dapat dipergunakan sebagaimana mestinya dan penuh tanggung jawab.
            </p>

            <div class="ttd-wrapper" style="margin-top: 30px; display: flex; justify-content: flex-end;">
                <div class="ttd-box" style="text-align: left; min-width: 250px;">
                    <p style="margin-bottom: 2px;">Palanro, {{ $tanggal_surat }}</p>
                    <p style="font-weight: bold; margin-bottom: 8px;">LURAH PALANRO</p>
                    @include('surat.partials.ttd-img', [
                        'jabatan' => 'LURAH PALANRO',
                        'nama' => $pejabat_lurah ?? 'KHAERUL IHWAN, S.Kom., M.AP',
                        'imgId' => 'img-ttd-default',
                    ])
                    <div style="display: inline-block; text-align: left; margin-top: 4px;">
                        <p class="ttd-nama" style="font-weight: bold; text-decoration: underline; font-size: 11pt; margin: 0; line-height: 1.35;">{{ $pejabat_lurah ?? 'KHAERUL IHWAN, S.Kom., M.AP' }}</p>
                        <p style="font-weight: bold; font-size: 11pt; margin: 0; line-height: 1.35;">NIP. {{ $nip_lurah ?? '19770724 200604 1 015' }}</p>
                    </div>
                </div>
            </div>
        @endif

    </div>

    <!-- MODAL POPUP LEMONADEJS SIGNATURE PAD (DISEMBUNYIKAN SAAT PRINT) -->
    <div id="modal-ttd-catin" class="no-print" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.7); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
        <div style="background: #ffffff; border-radius: 20px; width: 90%; max-width: 520px; padding: 24px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); border: 1px solid #e2e8f0; font-family: ui-sans-serif, system-ui, -apple-system, sans-serif;">
            <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 16px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div id="modal-ttd-icon-box" style="width: 38px; height: 38px; border-radius: 10px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-signature"></i>
                    </div>
                    <div>
                        <h4 id="modal-ttd-title" style="margin: 0; font-size: 14px; font-weight: 800; color: #0f172a;">Tanda Tangan Digital Kasi Pemerintahan</h4>
                        <p id="modal-ttd-subtitle" style="margin: 0; font-size: 11px; color: #64748b;">{{ $pejabat_kasi ?? 'SARRAPA, S.Sos' }} • Kepala Seksi Tata Pemerintahan</p>
                    </div>
                </div>
                <button type="button" onclick="tutupModalTtdCatin()" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <p style="font-size: 12px; color: #475569; margin-bottom: 12px; line-height: 1.5;">
                Goreskan tanda tangan pada area di bawah ini. Tanda tangan akan langsung tersimpan dan terpasang pada seluruh surat yang ditandatangani oleh pejabat terkait.
            </p>

            <div style="background: #f8fafc; border: 2px dashed #10b981; border-radius: 14px; padding: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                <div id="lemonade-pad-surat" style="width: 100%; display: flex; justify-content: center;"></div>
                <span style="font-size: 11px; color: #94a3b8; margin-top: 6px; font-style: italic;">*Goreskan tanda tangan menggunakan mouse, sentuhan layar, atau stylus pen.</span>
            </div>

            <div id="feedback-ttd-surat" style="display: none; margin-top: 12px; padding: 10px 14px; border-radius: 10px; font-size: 12px; font-weight: bold;"></div>

            <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: 18px; padding-top: 12px; border-top: 1px solid #f1f5f9;">
                <button type="button" onclick="clearTtdSurat()" style="padding: 9px 16px; border-radius: 10px; background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; font-weight: bold; font-size: 12px; cursor: pointer;">
                    <i class="fa-solid fa-eraser"></i> Bersihkan
                </button>
                <div style="display: flex; gap: 8px;">
                    <button type="button" onclick="tutupModalTtdCatin()" style="padding: 9px 16px; border-radius: 10px; background: #ffffff; border: 1px solid #cbd5e1; color: #475569; font-weight: bold; font-size: 12px; cursor: pointer;">
                        Batal
                    </button>
                    <button type="button" onclick="simpanTtdSurat()" id="btn-save-ttd-surat" style="padding: 9px 18px; border-radius: 10px; background: #165b33; border: none; color: #ffffff; font-weight: 800; font-size: 12px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Tanda Tangan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
    #lemonade-pad-surat canvas {
        border: 1px solid #94a3b8;
        border-radius: 10px;
        background: #ffffff;
        cursor: crosshair;
        box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05);
        touch-action: none;
        max-width: 100%;
    }
    #lemonade-pad-surat > div > div {
        font-size: 11px;
        color: #475569;
        text-align: center;
        margin-top: 6px;
        font-weight: 600;
    }
    </style>

    @include('partials.alerts', ['flashEnabled' => false])

    <script src="{{ asset('vendor/lemonade/lemonade.min.js') }}"></script>
    <script src="{{ asset('vendor/lemonade/signature.min.js') }}"></script>

    <script>
    let signaturePadSurat = null;
    let activeSignatureTarget = 'seksi_tapem';
    const signerConfigs = {
        lurah: {
            title: 'Tanda Tangan Digital Lurah Palanro',
            subtitle: @json(($pejabat_lurah ?? 'KHAERUL IHWAN, S.Kom., M.AP') . ' • Lurah Palanro'),
            instructions: 'Tanda tangan digital Lurah Palanro',
            imgClass: 'img-ttd-lurah',
            accentBg: '#0369a1'
        },
        seksi_tapem: {
            title: 'Tanda Tangan Digital Kasi Pemerintahan',
            subtitle: @json(($pejabat_kasi ?? 'SARRAPA, S.Sos') . ' • Kepala Seksi Tata Pemerintahan'),
            instructions: 'Tanda tangan digital Kasi Pemerintahan',
            imgClass: 'img-ttd-kasi',
            accentBg: '#165b33'
        }
    };

    function bukaModalTtd(target) {
        activeSignatureTarget = (target === 'lurah') ? 'lurah' : 'seksi_tapem';
        const cfg = signerConfigs[activeSignatureTarget];

        const modal = document.getElementById('modal-ttd-catin');
        const titleEl = document.getElementById('modal-ttd-title');
        const subEl = document.getElementById('modal-ttd-subtitle');
        const saveBtn = document.getElementById('btn-save-ttd-surat');
        const feedback = document.getElementById('feedback-ttd-surat');
        if (!modal) return;

        if (titleEl) titleEl.innerText = cfg.title;
        if (subEl) subEl.innerText = cfg.subtitle;
        if (saveBtn) saveBtn.style.background = cfg.accentBg;
        if (feedback) feedback.style.display = 'none';

        modal.style.display = 'flex';

        setTimeout(() => {
            const container = document.getElementById('lemonade-pad-surat');
            if (!container) return;

            container.innerHTML = '';
            const widthCalc = Math.min(460, Math.max(300, (container.clientWidth || 440) - 20));
            if (typeof Signature !== 'undefined') {
                signaturePadSurat = Signature(container, {
                    width: widthCalc,
                    height: 170,
                    line: 2.5,
                    instructions: cfg.instructions
                });
            }
        }, 100);
    }

    function bukaModalTtdCatin() {
        bukaModalTtd('seksi_tapem');
    }

    function tutupModalTtdCatin() {
        const modal = document.getElementById('modal-ttd-catin');
        if (modal) modal.style.display = 'none';
    }

    function clearTtdSurat() {
        if (signaturePadSurat && typeof signaturePadSurat.setValue === 'function') {
            signaturePadSurat.setValue([]);
        }
    }

    async function simpanTtdSurat() {
        if (!signaturePadSurat || typeof signaturePadSurat.getImage !== 'function') {
            showReusableAlert('Kanvas tanda tangan belum siap.', 'warning');
            return;
        }

        const val = signaturePadSurat.getValue();
        if (!val || val.length === 0) {
            showReusableAlert('Silakan bubuhkan tanda tangan terlebih dahulu pada kanvas sebelum menyimpan.', 'warning');
            return;
        }

        const dataUrl = signaturePadSurat.getImage();
        const btn = document.getElementById('btn-save-ttd-surat');
        const feedback = document.getElementById('feedback-ttd-surat');

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
        if (feedback) feedback.style.display = 'none';

        try {
            const response = await fetch("{{ route('layanan.signature.update') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    target: activeSignatureTarget,
                    signature_data: dataUrl
                })
            });

            const result = await response.json();

            if (response.ok && result.success) {
                if (feedback) {
                    feedback.style.display = 'block';
                    feedback.style.background = '#ecfdf5';
                    feedback.style.color = '#065f46';
                    feedback.style.border = '1px solid #a7f3d0';
                    feedback.innerHTML = '<i class="fa-solid fa-circle-check"></i> ' + (result.message || 'Tanda tangan berhasil disimpan.');
                }

                // Update live images & hide placeholders matching active target
                const cfg = signerConfigs[activeSignatureTarget];
                const newUrl = result.url + '?t=' + new Date().getTime();
                document.querySelectorAll('.' + cfg.imgClass).forEach((img) => {
                    img.src = newUrl;
                    img.style.display = 'block';
                });
                document.querySelectorAll('.' + cfg.imgClass + '-placeholder').forEach((ph) => {
                    ph.style.display = 'none';
                });

                setTimeout(() => {
                    tutupModalTtdCatin();
                }, 1000);
            } else {
                throw new Error(result.message || 'Gagal menyimpan tanda tangan.');
            }
        } catch (err) {
            if (feedback) {
                feedback.style.display = 'block';
                feedback.style.background = '#fff1f2';
                feedback.style.color = '#9f1239';
                feedback.style.border = '1px solid #fecdd3';
                feedback.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> ' + err.message;
            }
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Simpan Tanda Tangan';
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            tutupModalTtdCatin();
        }
    });
    </script>
</body>
</html>

