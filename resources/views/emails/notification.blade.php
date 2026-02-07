<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'Notifikasi' }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border: 1px solid #dddddd;
        }
        .header {
            background-color: #1e40af;
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
        }
        .message {
            font-size: 15px;
            margin-bottom: 20px;
            color: #555555;
        }
        .button-container {
            text-align: center;
            margin: 35px 0;
        }
        .action-button {
            display: inline-block;
            padding: 14px 40px;
            background-color: #1e40af;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            font-size: 16px;
        }
        .action-button:hover {
            background-color: #1e3a8a;
        }
        .footer {
            background-color: #f9fafb;
            padding: 25px 30px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            font-size: 13px;
            color: #6b7280;
        }
        .footer p {
            margin: 5px 0;
        }
        .divider {
            height: 1px;
            background-color: #e5e7eb;
            margin: 25px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <img src="{{ config('app.url') }}/images/ciasmara.png" alt="Logo Desa Ciasmara" style="width: 80px; height: auto; margin-bottom: 15px;">
            <h1>SIAP SK</h1>
            <p>Sistem Informasi Administrasi Pelayanan Surat Keterangan</p>
            <p>Desa Ciasmara, Kecamatan Pamijahan</p>
        </div>

        <!-- Content -->
        <div class="content">
            @if(isset($greeting))
            <div class="greeting">
                <strong>{{ $greeting }}</strong>
            </div>
            @endif

            <div class="message">
                @foreach($lines as $line)
                <p>{!! $line !!}</p>
                @endforeach
            </div>

            @if(isset($actionText) && isset($actionUrl))
            <div class="button-container">
                <a href="{{ $actionUrl }}" class="action-button">{{ $actionText }}</a>
            </div>
            @endif

            @if(isset($additionalLines) && count($additionalLines) > 0)
            <div class="divider"></div>
            <div class="message">
                @foreach($additionalLines as $line)
                <p>{!! $line !!}</p>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Kantor Desa Ciasmara</strong></p>
            <p>Jl. Raya Ciasmara, Kecamatan Pamijahan</p>
            <p>Kabupaten Bogor, Jawa Barat</p>
            <div class="divider" style="margin: 15px 50px;"></div>
            <p>Email: administrasi@siapsk-ciasmara.com</p>
            <p>Website: <a href="https://siapsk-ciasmara.com" style="color: #1e40af; text-decoration: none;">siapsk-ciasmara.com</a></p>
            <p style="margin-top: 15px; font-size: 12px; color: #9ca3af;">
                Email ini dikirim secara otomatis oleh sistem. Mohon tidak membalas email ini.
            </p>
        </div>
    </div>
</body>
</html>
