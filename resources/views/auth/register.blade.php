<?php

use Illuminate\Support\Facades\Route;

?>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Daftar — Brewora Coffee</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --primary: #c8830a;
                --primary-light: #e8a020;
                --primary-bright: #ffc845;
                --dark-bg: #0f1419;
                --card-bg: #1a1f2e;
                --border-light: rgba(255, 255, 255, 0.08);
                --border-focus: rgba(200, 131, 10, 0.3);
                --text-primary: #f5f5f5;
                --text-secondary: #b0b0b0;
                --text-tertiary: #808080;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            html {
                scroll-behavior: smooth;
            }

            body {
                background: linear-gradient(135deg, var(--dark-bg) 0%, #0d0f18 50%, var(--dark-bg) 100%);
                font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                color: var(--text-primary);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                overflow-x: hidden;
                padding: 20px 0;
            }

            /* Subtle animated background */
            body::before {
                content: '';
                position: fixed;
                inset: 0;
                background: 
                    radial-gradient(ellipse at 25% 40%, rgba(200, 131, 10, 0.06) 0%, transparent 50%),
                    radial-gradient(ellipse at 75% 60%, rgba(100, 150, 255, 0.04) 0%, transparent 50%);
                animation: bgShift 15s ease-in-out infinite;
                pointer-events: none;
                z-index: 0;
            }

            @keyframes bgShift {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.7; }
            }

            /* Grid pattern */
            body::after {
                content: '';
                position: fixed;
                inset: 0;
                background-image: 
                    linear-gradient(90deg, rgba(200, 131, 10, 0.02) 1px, transparent 1px),
                    linear-gradient(rgba(200, 131, 10, 0.02) 1px, transparent 1px);
                background-size: 60px 60px;
                pointer-events: none;
                z-index: 0;
            }

            /* Register container */
            .register-wrapper {
                position: relative;
                z-index: 10;
                width: 100%;
                max-width: 400px;
                padding: 20px;
            }

            /* Card */
            .auth-card {
                background: rgba(26, 31, 46, 0.6);
                backdrop-filter: blur(10px);
                border: 1px solid var(--border-light);
                border-radius: 16px;
                padding: 40px 36px;
                box-shadow: 
                    0 8px 32px rgba(0, 0, 0, 0.3),
                    inset 0 1px 0 rgba(255, 255, 255, 0.05);
                position: relative;
            }

            /* Header */
            .auth-header {
                text-align: center;
                margin-bottom: 32px;
            }

            .logo-container {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 12px;
                margin-bottom: 16px;
            }

            .logo-icon {
                width: 56px;
                height: 56px;
                background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 28px;
                box-shadow: 0 4px 16px rgba(200, 131, 10, 0.2);
                flex-shrink: 0;
            }

            .logo-text {
                font-family: 'Playfair Display', serif;
                font-size: 26px;
                font-weight: 600;
                color: var(--primary-bright);
                letter-spacing: -0.5px;
            }

            .logo-subtitle {
                font-size: 12px;
                color: var(--text-tertiary);
                letter-spacing: 0.8px;
                text-transform: uppercase;
                margin-top: 6px;
                font-weight: 500;
            }

            /* Alert messages */
            .alert {
                padding: 12px 14px;
                border-radius: 10px;
                margin-bottom: 20px;
                font-size: 13px;
                border: 1px solid;
                display: flex;
                align-items: flex-start;
                gap: 10px;
                animation: slideInDown 0.3s ease;
            }

            @keyframes slideInDown {
                from {
                    opacity: 0;
                    transform: translateY(-8px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .alert-error {
                background: rgba(220, 38, 38, 0.08);
                border-color: rgba(220, 38, 38, 0.25);
                color: #fca5a5;
            }

            .alert-icon {
                flex-shrink: 0;
                margin-top: 2px;
            }

            /* Form */
            .form-group {
                margin-bottom: 16px;
            }

            .form-label {
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-size: 13px;
                font-weight: 600;
                color: var(--text-secondary);
                margin-bottom: 8px;
                letter-spacing: 0.3px;
                text-transform: uppercase;
            }

            .form-input {
                width: 100%;
                padding: 11px 14px;
                background: rgba(255, 255, 255, 0.04);
                border: 1px solid var(--border-light);
                border-radius: 10px;
                color: var(--text-primary);
                font-size: 14px;
                font-family: 'DM Sans', sans-serif;
                transition: all 0.25s ease;
                outline: none;
            }

            .form-input::placeholder {
                color: var(--text-tertiary);
            }

            .form-input:hover {
                border-color: rgba(255, 255, 255, 0.12);
                background: rgba(255, 255, 255, 0.05);
            }

            .form-input:focus {
                border-color: rgba(200, 131, 10, 0.5);
                background: rgba(255, 255, 255, 0.06);
                box-shadow: 0 0 0 3px var(--border-focus);
            }

            .form-error {
                font-size: 12px;
                color: #fca5a5;
                margin-top: 6px;
                display: flex;
                align-items: center;
                gap: 4px;
                font-weight: 500;
            }

            /* Submit button */
            .btn-submit {
                width: 100%;
                padding: 11px 20px;
                background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
                border: none;
                border-radius: 10px;
                color: #000;
                font-size: 13px;
                font-weight: 700;
                font-family: 'DM Sans', sans-serif;
                cursor: pointer;
                transition: all 0.25s ease;
                box-shadow: 0 4px 12px rgba(200, 131, 10, 0.25);
                text-transform: uppercase;
                letter-spacing: 0.5px;
                position: relative;
                overflow: hidden;
                margin-top: 6px;
            }

            .btn-submit::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                transition: left 0.4s ease;
            }

            .btn-submit:hover::before {
                left: 100%;
            }

            .btn-submit:hover {
                transform: translateY(-1px);
                box-shadow: 0 6px 16px rgba(200, 131, 10, 0.3);
            }

            .btn-submit:active {
                transform: translateY(0);
                box-shadow: 0 2px 8px rgba(200, 131, 10, 0.2);
            }

            .btn-submit:disabled {
                opacity: 0.6;
                cursor: not-allowed;
            }

            /* Divider */
            .divider {
                position: relative;
                margin: 24px 0;
                text-align: center;
            }

            .divider::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 0;
                right: 0;
                height: 1px;
                background: linear-gradient(90deg, transparent, var(--border-light), transparent);
            }

            .divider-text {
                position: relative;
                background: rgba(26, 31, 46, 0.6);
                padding: 0 12px;
                font-size: 12px;
                color: var(--text-tertiary);
                font-weight: 500;
                letter-spacing: 0.3px;
            }

            /* Footer links */
            .footer-links {
                text-align: center;
            }

            .footer-link {
                color: var(--primary-bright);
                text-decoration: none;
                font-size: 13px;
                font-weight: 600;
                transition: all 0.25s ease;
                display: inline-block;
            }

            .footer-link:hover {
                color: var(--primary-light);
                transform: translateX(2px);
            }

            /* Responsive */
            @media (max-width: 500px) {
                .auth-card {
                    padding: 32px 28px;
                    border-radius: 14px;
                }

                .logo-text {
                    font-size: 24px;
                }

                .logo-icon {
                    width: 52px;
                    height: 52px;
                    font-size: 26px;
                }

                .logo-subtitle {
                    font-size: 11px;
                }

                .auth-header {
                    margin-bottom: 28px;
                }

                .form-group {
                    margin-bottom: 14px;
                }
            }

            @media (max-width: 360px) {
                .register-wrapper {
                    padding: 16px;
                }

                .auth-card {
                    padding: 28px 20px;
                }

                .logo-container {
                    flex-direction: column;
                    gap: 8px;
                }

                .logo-icon {
                    width: 48px;
                    height: 48px;
                    font-size: 24px;
                }

                .logo-text {
                    font-size: 22px;
                }
            }
        </style>
    </head>
    <body>
        <div class="register-wrapper">
            <div class="auth-card">
                <!-- Header -->
                <div class="auth-header">
                    <div class="logo-container">
                        <div class="logo-icon">☕</div>
                        <div class="logo-text">Brewora</div>
                    </div>
                    <div class="logo-subtitle">Coffee Management System</div>
                </div>

                <!-- Alerts -->
                @if ($errors->any())
                    <div class="alert alert-error">
                        <span class="alert-icon">⚠</span>
                        <div>
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Register Form -->
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input 
                            id="name"
                            type="text"
                            name="name"
                            class="form-input"
                            placeholder="Nama Anda"
                            value="{{ old('name') }}"
                            required
                            autofocus
                        />
                        @error('name')
                            <div class="form-error">✗ {{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label">Alamat Email</label>
                        <input 
                            id="email"
                            type="email"
                            name="email"
                            class="form-input"
                            placeholder="nama@brewora.com"
                            value="{{ old('email') }}"
                            required
                        />
                        @error('email')
                            <div class="form-error">✗ {{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input 
                            id="password"
                            type="password"
                            name="password"
                            class="form-input"
                            placeholder="••••••••"
                            required
                        />
                        @error('password')
                            <div class="form-error">✗ {{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password Confirm -->
                    <div class="form-group">
                        <label class="form-label">confirmasi Password</label>
                        <input 
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="form-input"
                            placeholder="••••••••"
                            required
                        />
                        @error('password_confirmation')
                            <div class="form-error">✗ {{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-submit">Buat Akun</button>
                </form>

                <!-- Login -->
                <div class="divider">
                    <span class="divider-text">Sudah punya akun?</span>
                </div>

                <div class="footer-links">
                    <a href="{{ route('login') }}" class="footer-link">
                        Masuk Sekarang →
                    </a>
                </div>
            </div>
        </div>
    </body>
</html>