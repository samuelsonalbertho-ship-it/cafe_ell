<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Brewora — Lupa Kata Sandi</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #0a0a0f;
      padding: 2rem;
      font-family: 'DM Sans', sans-serif;
      position: relative;
      overflow: hidden;
    }

    .bg-glow {
      position: fixed;
      width: 600px; height: 600px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(180,117,23,0.18) 0%, transparent 70%);
      top: 50%; left: 50%;
      transform: translate(-50%, -55%);
      pointer-events: none;
    }

    .card {
      position: relative;
      width: 100%;
      max-width: 420px;
      background: rgba(18, 14, 10, 0.85);
      border: 0.5px solid rgba(180,117,23,0.35);
      border-radius: 24px;
      padding: 2.5rem 2.25rem;
      box-shadow: 0 0 0 1px rgba(255,255,255,0.03) inset;
      animation: cardIn 0.6s cubic-bezier(.16,1,.3,1) both;
    }

    @keyframes cardIn {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* Dekorasi sudut kartu */
    .card::before {
      content: '';
      position: absolute;
      top: 18px; right: 22px;
      width: 28px; height: 28px;
      border-radius: 50%;
      border: 0.5px solid rgba(239,159,39,0.2);
      pointer-events: none;
    }

    .icon-wrap {
      width: 58px; height: 58px;
      border-radius: 16px;
      background: linear-gradient(135deg, #BA7517 0%, #EF9F27 100%);
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 1.25rem;
      font-size: 26px;
      box-shadow: 0 8px 24px rgba(186,117,23,0.35);
    }

    .brand {
      font-family: 'Cormorant Garamond', serif;
      font-size: 26px; font-weight: 700;
      color: #EF9F27;
      text-align: center;
      letter-spacing: 0.02em;
      margin-bottom: 4px;
    }

    .eyebrow {
      text-align: center;
      font-size: 10px; font-weight: 500;
      color: rgba(255,255,255,0.3);
      letter-spacing: 0.22em;
      text-transform: uppercase;
      margin-bottom: 1.5rem;
    }

    .divider {
      width: 100%; height: 0.5px;
      background: linear-gradient(90deg, transparent, rgba(180,117,23,0.4), transparent);
      margin-bottom: 1.5rem;
    }

    .desc {
      font-size: 13.5px;
      color: rgba(255,255,255,0.45);
      text-align: center;
      line-height: 1.7;
      margin-bottom: 1.75rem;
    }

    .form-group { margin-bottom: 1.4rem; }

    label {
      display: block;
      font-size: 10.5px; font-weight: 500;
      color: rgba(255,255,255,0.4);
      letter-spacing: 0.14em;
      text-transform: uppercase;
      margin-bottom: 8px;
    }

    input[type="email"] {
      width: 100%;
      background: rgba(255,255,255,0.04);
      border: 0.5px solid rgba(255,255,255,0.1);
      border-radius: 12px;
      padding: 13px 16px;
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      color: rgba(255,255,255,0.85);
      outline: none;
      transition: border-color 0.2s, background 0.2s;
    }

    input[type="email"]::placeholder { color: rgba(255,255,255,0.2); }

    input[type="email"]:focus {
      border-color: rgba(186,117,23,0.6);
      background: rgba(186,117,23,0.05);
    }

    .btn-submit {
      width: 100%;
      padding: 13px 16px;
      border: none; border-radius: 12px;
      background: linear-gradient(135deg, #BA7517 0%, #EF9F27 100%);
      color: #1a0e00;
      font-family: 'DM Sans', sans-serif;
      font-size: 12px; font-weight: 600;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      cursor: pointer;
      transition: opacity 0.2s, transform 0.15s;
      box-shadow: 0 4px 20px rgba(186,117,23,0.3);
    }

    .btn-submit:hover { opacity: 0.9; transform: translateY(-1px); }
    .btn-submit:active { transform: scale(0.98); }

    .back-link {
      display: block;
      text-align: center;
      margin-top: 1rem;
      font-size: 13px;
      color: rgba(186,117,23,0.75);
      text-decoration: none;
      transition: color 0.2s;
    }
    .back-link:hover { color: #EF9F27; }

    .footer {
      margin-top: 1.75rem;
      padding-top: 1.25rem;
      border-top: 0.5px solid rgba(255,255,255,0.06);
      text-align: center;
      font-size: 10px;
      color: rgba(255,255,255,0.2);
      line-height: 1.8;
    }
  </style>
</head>
<body>
  <div class="bg-glow"></div>

  <div class="card">
    <div class="icon-wrap">☕</div>
    <div class="brand">Brewora Coffee</div>
    <div class="eyebrow">Lupa Kata Sandi</div>
    <div class="divider"></div>
    <p class="desc">
      Masukkan alamat email Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
    </p>

    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <div class="form-group">
        <label for="email">Alamat Email</label>
        <input type="email" id="email" name="email" placeholder="contoh@email.com" required />
      </div>
      <button type="submit" class="btn-submit">Kirim Link Reset →</button>
    </form>

    <a href="{{ route('login') }}" class="back-link">← Kembali ke Login</a>

    <div class="footer">
      © 2026 Brewora Management System.<br>Semua hak dilindungi undang-undang.
    </div>
  </div>
</body>
</html>