<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Verifikasi Email Baru</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #1f2937;
            background-color: #f3f4f6;
            padding: 20px;
        }
        
        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #4f46e5 100%);
            color: white;
            padding: 30px;
        }
        
        .header-brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .logo {
            width: 60px;
            height: 60px;
            object-fit: contain;
            background: white;
            padding: 8px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            display: block;
        }
        
        .brand-text {
            flex: 1;
            text-align: left;
        }
        
        .brand-text h1 {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 4px 0;
            letter-spacing: -0.3px;
            line-height: 1.3;
        }
        
        .subtitle {
            font-size: 13px;
            font-weight: 500;
            margin: 0;
            opacity: 0.9;
            letter-spacing: 0.5px;
        }
        
        .header-icon {
            width: 56px;
            height: 56px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            backdrop-filter: blur(10px);
        }
        
        .header-icon svg {
            width: 28px;
            height: 28px;
            stroke: white;
            fill: none;
            stroke-width: 2;
        }
        
        .header h2 {
            font-size: 22px;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
        }
        
        .content {
            padding: 40px 30px;
        }
        
        .greeting {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 20px;
        }
        
        .text-block {
            margin-bottom: 20px;
            color: #4b5563;
            font-size: 15px;
        }
        
        .highlight-box {
            background: #f0f9ff;
            border-left: 4px solid #3b82f6;
            padding: 16px 20px;
            border-radius: 8px;
            margin: 24px 0;
        }
        
        .highlight-box p {
            margin: 0;
            color: #1e40af;
            font-size: 15px;
        }
        
        .highlight-box strong {
            color: #1e3a8a;
            font-weight: 600;
        }
        
        .button-container {
            text-align: center;
            margin: 32px 0;
        }
        
        .button {
            display: inline-block;
            padding: 16px 40px;
            background: #ffffff;
            color: #4f46e5;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border: 2px solid #ffffff;
        }
        
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            background: #f8f9fa;
        }
        
        .link-box {
            background: #f9fafb;
            border: 1px dashed #d1d5db;
            padding: 16px;
            border-radius: 8px;
            margin: 24px 0;
        }
        
        .link-box p {
            margin: 0 0 8px 0;
            color: #6b7280;
            font-size: 13px;
            font-weight: 500;
        }
        
        .link-text {
            word-break: break-all;
            color: #4f46e5;
            font-size: 13px;
            line-height: 1.5;
        }
        
        .alert-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 16px 20px;
            border-radius: 8px;
            margin: 24px 0;
            display: flex;
            align-items: start;
            gap: 12px;
        }
        
        .alert-icon {
            flex-shrink: 0;
            width: 20px;
            height: 20px;
            margin-top: 2px;
        }
        
        .alert-icon svg {
            width: 100%;
            height: 100%;
            fill: #f59e0b;
        }
        
        .alert-box p {
            margin: 0;
            color: #92400e;
            font-size: 14px;
        }
        
        .info-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 16px 20px;
            border-radius: 8px;
            margin: 24px 0;
        }
        
        .info-box p {
            margin: 0;
            color: #1e40af;
            font-size: 14px;
        }
        
        .divider {
            height: 1px;
            background: #e5e7eb;
            margin: 32px 0;
        }
        
        .footer {
            background: #f9fafb;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        
        .footer p {
            margin: 8px 0;
            color: #6b7280;
            font-size: 13px;
        }
        
        @media only screen and (max-width: 600px) {
            body {
                padding: 10px;
            }
            
            .header {
                padding: 20px;
            }
            
            .header-brand {
                flex-direction: row;
                text-align: left;
            }
            
            .logo {
                width: 50px;
                height: 50px;
            }
            
            .brand-text h1 {
                font-size: 15px;
            }
            
            .subtitle {
                font-size: 12px;
            }
            
            .content {
                padding: 30px 20px;
            }
            
            .button {
                padding: 12px 24px;
                font-size: 15px;
                display: block;
                width: 100%;
            }
            
            .footer {
                padding: 24px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="header">
            <div class="header-brand">
                <div class="brand-text">
                    <h1>ADI MAHFUDZ WUHADJI</h1>
                    <p class="subtitle">Admin Panel System</p>
                </div>
            </div>
        </div>
        
        <div class="content">
            <p class="greeting">Halo, <strong>{{ $user->name }}</strong>! 👋</p>
            
            <p class="text-block">
                Anda telah meminta untuk mengubah alamat email akun Anda di {{ config('app.name') }}.
            </p>
            
            <div class="highlight-box">
                <p><strong>Email Anda saat ini:</strong></p>
                <p><strong>{{ $user->email }}</strong></p>
            </div>
            
            <p class="text-block">
                Untuk menyelesaikan perubahan email, silakan klik tombol di bawah ini:
            </p>
            
            <div class="button-container">
                <a href="{{ $verificationUrl }}" class="button">
                    ✓ Verifikasi Email Baru
                </a>
            </div>
            
            <div class="link-box">
                <p>Jika tombol di atas tidak berfungsi, salin dan tempel link berikut di browser Anda:</p>
                <div class="link-text">{{ $verificationUrl }}</div>
            </div>
            
            <div class="alert-box">
                <div class="alert-icon">
                    <svg viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <p><strong>Penting:</strong> Link ini akan kedaluwarsa dalam 60 menit.</p>
            </div>
            
            <div class="info-box">
                <p>Jika Anda tidak meminta perubahan ini, Anda dapat mengabaikan email ini.</p>
            </div>
        </div>
        
        <div class="footer">
            <p><strong>{{ config('app.name') }}</strong></p>
            <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
            <p style="margin-top: 16px;">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>