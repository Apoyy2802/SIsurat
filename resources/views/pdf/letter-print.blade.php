<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Surat - {{ $letter_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #000;
            padding: 2cm 2.5cm 2.5cm 2.5cm;
        }

        /* ---- KOP SURAT ---- */
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }

        .kop-surat h1 {
            font-size: 18pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 3px;
        }

        .kop-surat h2 {
            font-size: 13pt;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .kop-surat p {
            font-size: 10pt;
            margin: 1px 0;
        }

        /* ---- NOMOR & PERIHAL ---- */
        .nomor-surat {
            text-align: center;
            margin: 16px 0 12px 0;
        }

        .nomor-surat h3 {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .nomor-surat p {
            font-size: 11pt;
        }

        /* ---- DETAIL SURAT ---- */
        .detail-surat {
            margin: 14px 0 20px 0;
        }

        .detail-surat table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail-surat td {
            padding: 2px 0;
            vertical-align: top;
            font-size: 11pt;
        }

        .detail-surat td:first-child {
            width: 22%;
            font-weight: bold;
        }

        .detail-surat td:nth-child(2) {
            width: 3%;
        }

        /* ---- ISI SURAT ---- */
        .isi-surat {
            margin: 20px 0 30px 0;
            text-align: justify;
        }

        /* ---- TANDA TANGAN ---- */
        .ttd-section {
            margin-top: 35px;
        }

        /* Manual single / right-align */
        .ttd-single {
            text-align: right;
        }

        .ttd-box {
            display: inline-block;
            text-align: center;
            min-width: 190px;
        }

        .ttd-tempat-tanggal {
            margin-bottom: 6px;
            font-size: 11pt;
        }

        .ttd-jabatan {
            font-weight: bold;
            font-size: 11pt;
            /* ruang untuk tanda tangan basah */
            margin-bottom: 55px;
        }

        .ttd-nama {
            font-weight: bold;
            font-size: 11pt;
            text-decoration: underline;
        }

        /* Multi-signer table */
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .ttd-table td {
            text-align: center;
            vertical-align: top;
            padding: 0 10px;
        }

        /* QR section */
        .qr-wrapper {
            text-align: right;
            margin-top: 30px;
        }

        .qr-inner {
            display: inline-block;
            text-align: center;
        }

        .qr-inner img {
            width: 110px;
            height: 110px;
        }

        .qr-inner .qr-label {
            font-size: 8pt;
            color: #333;
            margin-top: 4px;
        }

        .qr-inner .ttd-jabatan {
            margin-bottom: 8px;
        }

        .qr-inner .ttd-nama {
            margin-top: 6px;
        }

        /* ---- FOOTER ---- */
        .footer {
            position: fixed;
            bottom: 0.8cm;
            left: 2.5cm;
            right: 2.5cm;
            text-align: center;
            font-size: 8.5pt;
            color: #555;
            border-top: 1px solid #aaa;
            padding-top: 6px;
        }
    </style>
</head>
<body>

    <!-- Kop Surat -->
    <div class="kop-surat">
        <h1>YAYASAN AR RAHMAN</h1>
        <h2>AR RAHMAN ISLAMIC CENTER</h2>
        <p>Jl. Contoh Alamat No. 123, Kota, Provinsi 12345</p>
        <p>Telp: (021) 12345678 &nbsp;|&nbsp; Email: info@arrahman.ac.id &nbsp;|&nbsp; Website: www.arrahman.ac.id</p>
    </div>

    <!-- Nomor & Perihal -->
    <div class="nomor-surat">
        <h3>{{ $subject }}</h3>
        <p>Nomor: {{ $letter_number }}</p>
    </div>

    <!-- Detail -->
    <div class="detail-surat">
        <table>
            <tr>
                <td>Jenis Surat</td>
                <td>:</td>
                <td>{{ $letter_code }}</td>
            </tr>
            <tr>
                <td>Kepada</td>
                <td>:</td>
                <td>{{ $recipient }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>{{ $letter_date }}</td>
            </tr>
            <tr>
                <td>Divisi</td>
                <td>:</td>
                <td>{{ $division }}@if($division_code) ({{ $division_code }})@endif</td>
            </tr>
        </table>
    </div>

    <!-- Isi Surat -->
    <div class="isi-surat">
        {!! nl2br(e($content)) !!}
    </div>

    <!-- ======================================================
         TANDA TANGAN
         ====================================================== -->

    @if($signature_type === 'qr_code')

        {{-- ---- QR CODE SIGNATURE ---- --}}
        @php
            // Gunakan file SVG QR code yang sudah tersimpan di storage
            // (di-generate saat surat disetujui, tidak butuh imagick)
            $qrSvgContent = null;
            if (!empty($qr_code_path)) {
                $svgFile = storage_path('app/public/' . $qr_code_path);
                if (file_exists($svgFile)) {
                    $qrSvgContent = file_get_contents($svgFile);
                    // Pastikan SVG punya dimensi yang terdefinisi untuk DomPDF
                    $qrSvgContent = preg_replace(
                        '/<svg([^>]*)>/',
                        '<svg$1 width="110" height="110">',
                        $qrSvgContent,
                        1
                    );
                }
            }
        @endphp
        <div class="qr-wrapper">
            <div class="qr-inner">
                <div class="ttd-jabatan">
                    Hormat Kami,<br>
                    {{ $division }}
                </div>
                @if($qrSvgContent)
                    {!! $qrSvgContent !!}
                @else
                    <div style="width:110px;height:110px;border:1px dashed #999;display:inline-block;line-height:110px;text-align:center;font-size:9pt;color:#666;">QR Code</div>
                @endif
                <div class="qr-label">Scan untuk verifikasi keaslian surat</div>
                <div class="ttd-nama" style="margin-top: 10px;">{{ $created_by }}</div>
            </div>
        </div>

    @else

        {{-- ---- MANUAL SIGNATURE ---- --}}
        @if($signer_count <= 1)

            {{-- 1 penanda tangan --}}
            <div class="ttd-single">
                <div class="ttd-box">
                    <div class="ttd-tempat-tanggal">{{ $letter_date }}</div>
                    <div class="ttd-jabatan">{{ $signer_1_position ?? '-' }}</div>
                    <div class="ttd-nama">{{ $signer_1_name ?? '-' }}</div>
                </div>
            </div>

        @elseif($signer_count === 2)

            {{-- 2 penanda tangan - sejajar --}}
            <table class="ttd-table">
                <tr>
                    <td>
                        <div class="ttd-tempat-tanggal">{{ $letter_date }}</div>
                        <div class="ttd-jabatan">{{ $signer_1_position ?? '-' }}</div>
                        <div class="ttd-nama">{{ $signer_1_name ?? '-' }}</div>
                    </td>
                    <td>
                        <div class="ttd-tempat-tanggal">{{ $letter_date }}</div>
                        <div class="ttd-jabatan">{{ $signer_2_position ?? '-' }}</div>
                        <div class="ttd-nama">{{ $signer_2_name ?? '-' }}</div>
                    </td>
                </tr>
            </table>

        @elseif($signer_count === 3)

            {{-- 3 penanda tangan - 2 atas, 1 di tengah bawah --}}
            <table class="ttd-table">
                <tr>
                    <td>
                        <div class="ttd-tempat-tanggal">{{ $letter_date }}</div>
                        <div class="ttd-jabatan">{{ $signer_1_position ?? '-' }}</div>
                        <div class="ttd-nama">{{ $signer_1_name ?? '-' }}</div>
                    </td>
                    <td>
                        <div class="ttd-tempat-tanggal">{{ $letter_date }}</div>
                        <div class="ttd-jabatan">{{ $signer_2_position ?? '-' }}</div>
                        <div class="ttd-nama">{{ $signer_2_name ?? '-' }}</div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 30px;">
                        <div class="ttd-tempat-tanggal">{{ $letter_date }}</div>
                        <div class="ttd-jabatan">{{ $signer_3_position ?? '-' }}</div>
                        <div class="ttd-nama">{{ $signer_3_name ?? '-' }}</div>
                    </td>
                </tr>
            </table>

        @endif

    @endif

    <!-- Footer -->
    <div class="footer">
        @if($signature_type === 'qr_code')
            Dokumen ini ditandatangani secara digital. Scan QR Code untuk memverifikasi keaslian surat ini.
        @else
            Dokumen ini sah dengan {{ max(1, $signer_count) }} tanda tangan.
        @endif
        &nbsp;&mdash;&nbsp; {{ $division }} &nbsp;&mdash;&nbsp; Dicetak: {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}
    </div>

</body>
</html>
