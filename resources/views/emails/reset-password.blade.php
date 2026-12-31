<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SISURAT</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 28px;
        }
        .email-body {
            padding: 30px 20px;
        }
        .email-body p {
            margin: 15px 0;
        }
        .reset-button {
            display: inline-block;
            background-color: #667eea;
            color: #ffffff;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        .reset-button:hover {
            background-color: #5568d3;
        }
        .reset-link {
            word-break: break-all;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            font-size: 12px;
            color: #555;
        }
        .email-footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
        }
        .warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .warning p {
            margin: 5px 0;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>Reset Password SISURAT</h1>
        </div>

        <div class="email-body">
            <p>Halo,</p>

            <p>Kami menerima permintaan untuk me-reset password akun Anda. Klik tombol di bawah untuk membuat password baru:</p>

            <center>
                <a href="{{ $resetUrl }}" class="reset-button">
                    Reset Password
                </a>
            </center>

            <p>Atau gunakan link berikut:</p>

            <div class="reset-link">
                {{ $resetUrl }}
            </div>

            <div class="warning">
                <p><strong>⚠️ Perhatian Penting:</strong></p>
                <p>• Link ini hanya berlaku selama 1 jam</p>
                <p>• Link ini hanya bisa digunakan sekali</p>
                <p>• Jika Anda tidak meminta reset password, abaikan email ini</p>
            </div>

            <p>Jika tombol tidak bekerja, salin dan tempel URL di atas ke browser Anda.</p>

            <p>
                Salam,<br>
                <strong>Tim SISURAT</strong>
            </p>
        </div>

        <div class="email-footer">
            <p>© {{ date('Y') }} SISURAT. Semua hak dilindungi.</p>
            <p>Email ini dikirim karena ada permintaan reset password untuk akun ini.</p>
        </div>
    </div>
</body>
</html>
