<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Surat - {{ $letter_number }}</title>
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
            padding: 2cm 2.5cm;
        }
        
        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .kop-surat h1 {
            font-size: 18pt;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        
        .kop-surat h2 {
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .kop-surat p {
            font-size: 10pt;
            margin: 2px 0;
        }
        
        .nomor-surat {
            margin: 20px 0;
            text-align: center;
        }
        
        .nomor-surat h3 {
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
        }
        
        .nomor-surat p {
            font-size: 11pt;
        }
        
        .detail-surat {
            margin: 20px 0;
        }
        
        .detail-surat table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .detail-surat td {
            padding: 3px 0;
            vertical-align: top;
        }
        
        .detail-surat td:first-child {
            width: 25%;
            font-weight: bold;
        }
        
        .detail-surat td:nth-child(2) {
            width: 5%;
        }
        
        .detail-surat td:last-child {
            width: 70%;
        }
        
        .isi-surat {
            margin: 30px 0;
            text-align: justify;
            text-indent: 50px;
        }
        
        .isi-surat p {
            margin-bottom: 12px;
        }
        
        .ttd-section {
            margin-top: 40px;
            text-align: right;
        }
        
        .ttd-box {
            display: inline-block;
            text-align: center;
            min-width: 200px;
        }
        
        .ttd-tempat-tanggal {
            margin-bottom: 10px;
        }
        
        .ttd-jabatan {
            font-weight: bold;
            margin-bottom: 60px;
        }
        
        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
        }
        
        .footer {
            position: fixed;
            bottom: 1cm;
            left: 2.5cm;
            right: 2.5cm;
            text-align: center;
            font-size: 9pt;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 72pt;
            color: rgba(255, 0, 0, 0.1);
            font-weight: bold;
            z-index: -1;
        }
    </style>
</head>
<body>
    <!-- Watermark untuk Preview -->
    @if(isset($is_preview) && $is_preview)
    <div class="watermark">PREVIEW</div>
    @endif
    
    <!-- Kop Surat -->
    <div class="kop-surat">
        <h1>YAYASAN AR RAHMAN</h1>
        <h2>AR RAHMAN ISLAMIC CENTER</h2>
        <p>Jl. Contoh Alamat No. 123, Kota, Provinsi 12345</p>
        <p>Telp: (021) 12345678 | Email: info@arrahman.ac.id | Website: www.arrahman.ac.id</p>
    </div>
    
    <!-- Nomor dan Perihal Surat -->
    <div class="nomor-surat">
        <h3>{{ strtoupper($subject) }}</h3>
        <p>Nomor: {{ $letter_number }}</p>
    </div>
    
    <!-- Detail Surat -->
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
                <td>{{ $division }} ({{ $division_code }})</td>
            </tr>
        </table>
    </div>
    
    <!-- Isi Surat -->
    <div class="isi-surat">
        {!! nl2br(e($content)) !!}
    </div>
    
    <!-- Tanda Tangan -->
    <div class="ttd-section">
        @if($signature_type === 'qr_code')
            <!-- QR Code Signature -->
            <div class="ttd-box">
                <div class="ttd-tempat-tanggal">
                    {{ $letter_date }}
                </div>
                <div class="ttd-jabatan">
                    Hormat Kami,<br>
                    {{ $division }}
                </div>
                <div style="margin: 20px 0;">
                    <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==" 
                         alt="QR Code" style="width: 100px; height: 100px; border: 1px solid #000;">
                    <p style="font-size: 9pt; margin-top: 5px;">QR Code Signature</p>
                </div>
                <div class="ttd-nama">
                    {{ $created_by }}
                </div>
            </div>
        @else
            <!-- Manual Signature -->
            @if($signer_count === 1)
                <!-- Single Signer -->
                <div class="ttd-box">
                    <div class="ttd-tempat-tanggal">
                        {{ $letter_date }}
                    </div>
                    <div class="ttd-jabatan">
                        {{ $signer_1_position ?? 'Jabatan' }}
                    </div>
                    <div class="ttd-nama">
                        {{ $signer_1_name ?? 'Nama' }}
                    </div>
                </div>
            @elseif($signer_count === 2)
                <!-- Two Signers - Side by Side -->
                <table style="width: 100%; margin-top: 20px;">
                    <tr>
                        <td style="width: 50%; text-align: center; vertical-align: top;">
                            <div class="ttd-box">
                                <div class="ttd-tempat-tanggal">
                                    {{ $letter_date }}
                                </div>
                                <div class="ttd-jabatan">
                                    {{ $signer_1_position ?? 'Jabatan 1' }}
                                </div>
                                <div class="ttd-nama">
                                    {{ $signer_1_name ?? 'Nama 1' }}
                                </div>
                            </div>
                        </td>
                        <td style="width: 50%; text-align: center; vertical-align: top;">
                            <div class="ttd-box">
                                <div class="ttd-tempat-tanggal">
                                    {{ $letter_date }}
                                </div>
                                <div class="ttd-jabatan">
                                    {{ $signer_2_position ?? 'Jabatan 2' }}
                                </div>
                                <div class="ttd-nama">
                                    {{ $signer_2_name ?? 'Nama 2' }}
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>
            @elseif($signer_count === 3)
                <!-- Three Signers - 2 on top, 1 below -->
                <table style="width: 100%; margin-top: 20px;">
                    <tr>
                        <td style="width: 50%; text-align: center; vertical-align: top;">
                            <div class="ttd-box">
                                <div class="ttd-tempat-tanggal">
                                    {{ $letter_date }}
                                </div>
                                <div class="ttd-jabatan">
                                    {{ $signer_1_position ?? 'Jabatan 1' }}
                                </div>
                                <div class="ttd-nama">
                                    {{ $signer_1_name ?? 'Nama 1' }}
                                </div>
                            </div>
                        </td>
                        <td style="width: 50%; text-align: center; vertical-align: top;">
                            <div class="ttd-box">
                                <div class="ttd-tempat-tanggal">
                                    {{ $letter_date }}
                                </div>
                                <div class="ttd-jabatan">
                                    {{ $signer_2_position ?? 'Jabatan 2' }}
                                </div>
                                <div class="ttd-nama">
                                    {{ $signer_2_name ?? 'Nama 2' }}
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: center; vertical-align: top; padding-top: 30px;">
                            <div class="ttd-box">
                                <div class="ttd-tempat-tanggal">
                                    {{ $letter_date }}
                                </div>
                                <div class="ttd-jabatan">
                                    {{ $signer_3_position ?? 'Jabatan 3' }}
                                </div>
                                <div class="ttd-nama">
                                    {{ $signer_3_name ?? 'Nama 3' }}
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>
            @endif
        @endif
    </div>
    
    <!-- Footer -->
    <div class="footer">
        @if($signature_type === 'qr_code')
            <p>Dokumen ini ditandatangani secara digital dengan QR Code dan sah tanpa tanda tangan basah</p>
        @else
            <p>Dokumen ini sah dengan {{ $signer_count }} tanda tangan</p>
        @endif
    </div>
</body>
</html>
