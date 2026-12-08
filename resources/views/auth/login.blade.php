<?php

use Illuminate\Support\Facades\Route;

?>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk — Brewora</title>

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
                background: #0d0500;
                font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                color: var(--text-primary);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                overflow-x: hidden;
            }

            body::before {
                content: '';
                position: fixed;
                inset: 0;
                background:
                    radial-gradient(ellipse at 20% 30%, rgba(107,58,31,.3) 0%, transparent 50%),
                    radial-gradient(ellipse at 80% 70%, rgba(59,26,8,.4) 0%, transparent 50%),
                    radial-gradient(ellipse at 50% 50%, rgba(200,131,10,.04) 0%, transparent 60%);
                pointer-events: none;
                z-index: 0;
            }

            @keyframes bgShift {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.7; }
            }

            body::after {
                content: '';
                position: fixed;
                inset: 0;
                background-image:
                    linear-gradient(90deg, rgba(200,131,10,.015) 1px, transparent 1px),
                    linear-gradient(rgba(200,131,10,.015) 1px, transparent 1px);
                background-size: 60px 60px;
                pointer-events: none;
                z-index: 0;
            }

            /* Login container */
            .login-wrapper {
                position: relative;
                z-index: 10;
                width: 100%;
                max-width: 400px;
                padding: 20px;
            }

            /* Card */
            .auth-card {
                background: linear-gradient(135deg, rgba(59,26,8,.55), rgba(26,10,0,.75));
                backdrop-filter: blur(16px);
                border: 1px solid rgba(200,131,10,.18);
                border-radius: 20px;
                padding: 40px 36px;
                box-shadow:
                    0 8px 40px rgba(0,0,0,.5),
                    0 0 0 1px rgba(200,131,10,.08),
                    inset 0 1px 0 rgba(255,255,255,.05);
                position: relative;
            }

            /* Steam mini */
            .steam-mini{display:flex;gap:5px;justify-content:center;margin-bottom:10px}
            .sm{width:3px;border-radius:3px;background:linear-gradient(to top,transparent,rgba(245,230,208,.4),transparent);filter:blur(1px);animation:sm 2.5s ease-in-out infinite}
            .sm:nth-child(1){height:22px}
            .sm:nth-child(2){height:28px;animation-delay:.4s}
            .sm:nth-child(3){height:20px;animation-delay:.8s}
            @keyframes sm{0%,100%{transform:translateY(0);opacity:0}20%{opacity:.7}80%{opacity:.2}50%{transform:translateY(-12px) scaleX(1.4);opacity:.4}}

            /* Password toggle */
            .pwd-wrap{position:relative}
            .pwd-wrap .form-input{padding-right:44px}
            .pwd-toggle{
                position:absolute;right:12px;top:50%;transform:translateY(-50%);
                background:none;border:none;cursor:pointer;
                color:rgba(200,131,10,.6);font-size:16px;padding:4px;
                transition:.2s;line-height:1;
            }
            .pwd-toggle:hover{color:rgba(200,131,10,1)}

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

            .alert-success {
                background: rgba(34, 197, 94, 0.08);
                border-color: rgba(34, 197, 94, 0.25);
                color: #86efac;
            }

            .alert-icon {
                flex-shrink: 0;
                margin-top: 2px;
            }

            /* Form */
            .form-group {
                margin-bottom: 18px;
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

            /* Forgot password link */
            .forgot-link {
                color: var(--primary-bright);
                text-decoration: none;
                font-size: 12px;
                font-weight: 600;
                transition: all 0.25s ease;
                white-space: nowrap;
            }

            .forgot-link:hover {
                color: var(--primary-light);
            }

            /* Checkbox */
            .checkbox-group {
                display: flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 24px;
                font-size: 13px;
                color: var(--text-secondary);
                font-weight: 500;
            }

            .checkbox-group input[type="checkbox"] {
                width: 16px;
                height: 16px;
                accent-color: var(--primary-light);
                cursor: pointer;
                border-radius: 4px;
            }

            .checkbox-group label {
                cursor: pointer;
                user-select: none;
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

            /* Demo section */
            .demo-section {
                margin-top: 24px;
                padding-top: 18px;
                border-top: 1px solid var(--border-light);
            }

            .demo-label {
                font-size: 11px;
                color: var(--text-tertiary);
                letter-spacing: 0.8px;
                text-transform: uppercase;
                margin-bottom: 10px;
                font-weight: 600;
                display: block;
            }

            .demo-buttons {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 8px;
            }

            .demo-btn {
                padding: 10px 6px;
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid var(--border-light);
                border-radius: 9px;
                color: var(--text-secondary);
                font-size: 11px;
                font-family: 'DM Sans', sans-serif;
                cursor: pointer;
                transition: all 0.25s ease;
                font-weight: 600;
                position: relative;
                overflow: hidden;
                text-align: center;
            }

            .demo-btn::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(135deg, rgba(200, 131, 10, 0.1) 0%, transparent 100%);
                opacity: 0;
                transition: opacity 0.25s ease;
            }

            .demo-btn:hover {
                border-color: rgba(200, 131, 10, 0.4);
                background: rgba(200, 131, 10, 0.06);
                color: var(--primary-bright);
            }

            .demo-btn:hover::before {
                opacity: 1;
            }

            .demo-icon {
                font-size: 18px;
                margin-bottom: 4px;
                display: block;
            }

            /* Logout Banner */
            .logout-banner {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 14px 16px;
                background: rgba(34, 197, 94, 0.1);
                border: 1px solid rgba(34, 197, 94, 0.35);
                border-radius: 12px;
                margin-bottom: 20px;
                animation: slideInDown 0.4s ease, fadeOut 0.5s ease 4.5s forwards;
                position: relative;
            }

            @keyframes slideInDown {
                from { opacity: 0; transform: translateY(-12px); }
                to   { opacity: 1; transform: translateY(0); }
            }

            @keyframes fadeOut {
                from { opacity: 1; }
                to   { opacity: 0; height: 0; margin: 0; padding: 0; overflow: hidden; }
            }

            .logout-check {
                width: 36px;
                height: 36px;
                border-radius: 50%;
                background: rgba(34, 197, 94, 0.2);
                border: 1px solid rgba(34, 197, 94, 0.4);
                display: flex;
                align-items: center;
                justify-content: center;
                color: #86efac;
                font-size: 16px;
                font-weight: 700;
                flex-shrink: 0;
            }

            .logout-title {
                font-size: 14px;
                font-weight: 700;
                color: #86efac;
                margin-bottom: 2px;
            }

            .logout-sub {
                font-size: 12px;
                color: rgba(134, 239, 172, 0.7);
            }

            .logout-close {
                margin-left: auto;
                background: none;
                border: none;
                color: rgba(134, 239, 172, 0.5);
                cursor: pointer;
                font-size: 14px;
                padding: 4px;
                line-height: 1;
                transition: color .2s;
                flex-shrink: 0;
            }

            .logout-close:hover { color: #86efac; }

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

                .demo-buttons {
                    grid-template-columns: 1fr;
                    gap: 6px;
                }

                .demo-btn {
                    padding: 9px;
                    font-size: 12px;
                }
            }

            @media (max-width: 360px) {
                .login-wrapper {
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
        <div class="login-wrapper">
            <div class="auth-card">
                <!-- Header -->
                <div class="auth-header">
                    <div class="logo-container">
                        <div class="logo-icon">☕</div>
                        <div class="logo-text">Brewora</div>
                    </div>
                    <div class="steam-mini"><div class="sm"></div><div class="sm"></div><div class="sm"></div></div>
                    <div class="logo-subtitle">Sistem Manajemen Kopi</div>
                </div>

                <!-- Logout Success Banner -->
                @if(session('logout'))
                @php
                    $loggedOutRole = session('logout');
                    $roleIcon = match($loggedOutRole) {
                        'admin'     => '👑',
                        'kasir'     => '👨‍💼',
                        'dapur'     => '🍳',
                        'pelanggan' => '👤',
                        default     => '👋',
                    };
                    $roleName = match($loggedOutRole) {
                        'admin'     => 'Admin',
                        'kasir'     => 'Kasir',
                        'dapur'     => 'Petugas Dapur',
                        'pelanggan' => 'Pelanggan',
                        default     => ucfirst($loggedOutRole),
                    };
                @endphp
                <div class="logout-banner" id="logout-banner">
                    <div class="logout-check">✓</div>
                    <div>
                        <div class="logout-title">Berhasil Keluar</div>
                        <div class="logout-sub">{{ $roleIcon }} {{ $roleName }} telah logout dari sistem</div>
                    </div>
                    <button onclick="document.getElementById('logout-banner').remove()" class="logout-close">✕</button>
                </div>
                @endif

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

                @if (session('status'))
                    <div class="alert alert-success">
                        <span class="alert-icon">✓</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="auth-form">
                    @csrf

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
                            autofocus
                        />
                        @error('email')
                            <div class="form-error">✗ {{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <div class="form-label">
                            <span>Kata Sandi</span>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="forgot-link">Lupa?</a>
                            @endif
                        </div>
                        <div class="pwd-wrap">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-input"
                                placeholder="••••••••"
                                required
                            />
                            <button type="button" class="pwd-toggle" onclick="togglePwd('password','eye-login')" title="Tampilkan/sembunyikan">
                                <span id="eye-login">👁</span>
                            </button>
                        </div>
                        @error('password')
                            <div class="form-error">✗ {{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember -->
                    <div class="checkbox-group">
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember">Ingat saya</label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-submit">Masuk ke Brewora</button>
                </form>

                <!-- Register -->
                <div class="divider">
                    <span class="divider-text">Belum punya akun?</span>
                </div>

                <div class="footer-links">
                    <a href="{{ route('register') }}" class="footer-link">
                        Daftar Sekarang →
                    </a>
                </div>

                <!-- Demo Accounts -->
                <div class="demo-section">
                    <span class="demo-label">Demo Akun</span>
                    <div class="demo-buttons">
                        <button 
                            type="button"
                            onclick="setDemo('admin@brewora.com', 'password')"
                            class="demo-btn"
                        >
                            <span class="demo-icon">👑</span>
                            Admin
                        </button>
                        <button 
                            type="button"
                            onclick="setDemo('kasir@brewora.com', 'password')"
                            class="demo-btn"
                        >
                            <span class="demo-icon">👨‍💼</span>
                            Kasir
                        </button>
                        <button 
                            type="button"
                            onclick="setDemo('pelanggan@brewora.com', 'password')"
                            class="demo-btn"
                        >
                            <span class="demo-icon">👤</span>
                            Pelanggan
                        </button>
                        <button 
                            type="button"
                            onclick="setDemoKitchen('dapur@brewora.com', 'password')"
                            class="demo-btn"
                            style="border-color:rgba(14,165,90,.25);color:#4ade80"
                            title="Login via Portal Dapur"
                        >
                            <span class="demo-icon">🍳</span>
                            Dapur
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function setDemo(email, password) {
                document.getElementById('email').value = email;
                document.getElementById('password').value = password;
                document.getElementById('email').focus();
            }
            function setDemoKitchen(email, password) {
                // Redirect to dedicated kitchen login portal
                const url = new URL('{{ route("dapur.login") }}', window.location.origin);
                window.location.href = url.toString();
            }
            function togglePwd(inputId, iconId) {
                const input = document.getElementById(inputId);
                const icon  = document.getElementById(iconId);
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.textContent = '🙈';
                } else {
                    input.type = 'password';
                    icon.textContent = '👁';
                }
            }
        </script>
    </body>
</html>