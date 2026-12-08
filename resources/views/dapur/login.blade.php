<?php use Illuminate\Support\Facades\Route; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Login Dapur — Brewora Kitchen</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍳</text></svg>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
@vite(['resources/css/app.css','resources/js/app.js'])
<style>
:root{
  --bg:#060407;--amber:#c8830a;--amber2:#e8a020;--amber3:#ffc845;
  --brown:#7c4a1e;--brown2:#a0622a;
  --text:#f0ece4;--text2:#9e8f7a;--text3:#5c4e3a;
  --border:rgba(200,131,10,.18);--border-focus:rgba(200,131,10,.4);
  --card:rgba(12,8,4,.88);
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}

body{
  background:var(--bg);
  font-family:'DM Sans',sans-serif;
  color:var(--text);
  min-height:100vh;
  display:flex;align-items:flex-start;justify-content:center;
  position:relative;overflow-y:auto;
  padding:40px 16px;
}

/* Animated BG */
body::before{content:'';position:fixed;inset:0;
  background:radial-gradient(ellipse at 25% 40%,rgba(200,131,10,.12) 0%,transparent 55%),
             radial-gradient(ellipse at 75% 60%,rgba(120,60,10,.16) 0%,transparent 55%),
             radial-gradient(ellipse at 50% 10%,rgba(200,131,10,.06) 0%,transparent 50%);
  pointer-events:none;animation:bgPulse 6s ease-in-out infinite}
@keyframes bgPulse{0%,100%{opacity:1}50%{opacity:.7}}

body::after{content:'';position:fixed;inset:0;
  background-image:linear-gradient(rgba(200,131,10,.015) 1px,transparent 1px),
                   linear-gradient(90deg,rgba(200,131,10,.015) 1px,transparent 1px);
  background-size:50px 50px;pointer-events:none}

/* Floating orbs */
.orb{position:fixed;border-radius:50%;filter:blur(80px);pointer-events:none;animation:float 8s ease-in-out infinite}
.orb-1{width:300px;height:300px;background:rgba(200,131,10,.1);top:-100px;left:-100px}
.orb-2{width:250px;height:250px;background:rgba(120,60,10,.14);bottom:-80px;right:-80px;animation-delay:-4s}

/* Wrapper */
.wrapper{position:relative;z-index:10;width:100%;max-width:420px;padding:20px}

/* Card */
.card{
  background:linear-gradient(135deg,rgba(20,10,4,.75),rgba(6,4,1,.88));
  backdrop-filter:blur(20px);
  border:1px solid rgba(200,131,10,.22);
  border-radius:22px;
  padding:44px 40px;
  box-shadow:0 8px 48px rgba(0,0,0,.55),0 0 0 1px rgba(200,131,10,.07),
             inset 0 1px 0 rgba(255,255,255,.04);
}

/* Header */
.header{text-align:center;margin-bottom:36px}
.logo-ring{width:72px;height:72px;border-radius:18px;
  background:linear-gradient(135deg,var(--amber),var(--amber2));
  display:flex;align-items:center;justify-content:center;
  font-size:34px;margin:0 auto 14px;
  box-shadow:0 0 32px rgba(200,131,10,.35),0 4px 16px rgba(0,0,0,.3)}
.logo-ring{animation:ringPulse 3s ease-in-out infinite}
@keyframes ringPulse{0%,100%{box-shadow:0 0 32px rgba(200,131,10,.35),0 4px 16px rgba(0,0,0,.3)}
  50%{box-shadow:0 0 52px rgba(200,131,10,.55),0 4px 24px rgba(0,0,0,.4)}}

.brand{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:var(--amber3);letter-spacing:-.3px}
.brand-sub{font-size:11px;color:var(--text3);letter-spacing:1.5px;text-transform:uppercase;margin-top:4px}
.portal-badge{
  display:inline-block;margin-top:12px;
  padding:4px 14px;border-radius:20px;
  background:rgba(200,131,10,.15);border:1px solid rgba(200,131,10,.35);
  color:var(--amber3);font-size:11px;font-weight:600;letter-spacing:.8px;text-transform:uppercase}

/* Steam */
.steam{display:flex;gap:6px;justify-content:center;margin:10px 0 0}
.s{width:3px;border-radius:3px;background:linear-gradient(to top,transparent,rgba(200,131,10,.45),transparent);
   filter:blur(1px);animation:steam 2.5s ease-in-out infinite}
.s:nth-child(1){height:20px}.s:nth-child(2){height:26px;animation-delay:.4s}.s:nth-child(3){height:18px;animation-delay:.8s}
@keyframes steam{0%,100%{transform:translateY(0);opacity:0}20%{opacity:.7}50%{transform:translateY(-14px) scaleX(1.5);opacity:.3}80%{opacity:.1}}

/* Alert */
.alert{padding:12px 14px;border-radius:10px;margin-bottom:20px;font-size:13px;
  border:1px solid;display:flex;align-items:flex-start;gap:10px;
  animation:slideDown .3s ease}
@keyframes slideDown{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
.alert-error{background:rgba(220,38,38,.08);border-color:rgba(220,38,38,.25);color:#fca5a5}
.alert-success{background:rgba(200,131,10,.09);border-color:rgba(200,131,10,.28);color:var(--amber3)}

/* Form */
.form-group{margin-bottom:18px}
.form-label{display:block;font-size:12px;font-weight:600;color:var(--text2);
  margin-bottom:8px;letter-spacing:.5px;text-transform:uppercase}
.form-input{width:100%;padding:11px 14px;
  background:rgba(255,255,255,.04);border:1px solid rgba(200,131,10,.2);
  border-radius:10px;color:var(--text);font-size:14px;font-family:'DM Sans',sans-serif;
  transition:.25s;outline:none}
.form-input::placeholder{color:var(--text3)}
.form-input:hover{border-color:rgba(200,131,10,.35);background:rgba(255,255,255,.05)}
.form-input:focus{border-color:rgba(200,131,10,.55);background:rgba(255,255,255,.06);
  box-shadow:0 0 0 3px rgba(200,131,10,.12)}
.form-error{font-size:12px;color:#fca5a5;margin-top:6px;display:flex;align-items:center;gap:4px}

/* Password toggle */
.pwd-wrap{position:relative}
.pwd-wrap .form-input{padding-right:44px}
.pwd-toggle{position:absolute;right:12px;top:50%;transform:translateY(-50%);
  background:none;border:none;cursor:pointer;color:rgba(200,131,10,.55);font-size:15px;padding:4px;transition:.2s}
.pwd-toggle:hover{color:var(--amber2)}

/* Submit */
.btn-submit{width:100%;padding:13px 20px;
  background:linear-gradient(135deg,var(--amber),var(--amber2));
  border:none;border-radius:10px;color:#000;font-size:14px;font-weight:700;
  font-family:'DM Sans',sans-serif;cursor:pointer;transition:.25s;
  box-shadow:0 4px 16px rgba(200,131,10,.3);
  text-transform:uppercase;letter-spacing:.6px;
  position:relative;overflow:hidden;margin-top:4px}
.btn-submit::before{content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;
  background:linear-gradient(90deg,transparent,rgba(255,255,255,.25),transparent);transition:left .4s}
.btn-submit:hover::before{left:100%}
.btn-submit:hover{transform:translateY(-1px);box-shadow:0 6px 22px rgba(200,131,10,.4)}
.btn-submit:active{transform:translateY(0)}

/* Other logins */
.other-logins{margin-top:20px;padding:16px;background:rgba(200,131,10,.05);
  border:1px solid rgba(200,131,10,.12);border-radius:12px;text-align:center}
.other-logins-title{font-size:11px;color:var(--text3);letter-spacing:1px;text-transform:uppercase;margin-bottom:10px}
.other-btn{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;
  background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);
  border-radius:8px;font-size:12px;color:var(--text2);text-decoration:none;margin:3px;transition:.2s}
.other-btn:hover{background:rgba(200,131,10,.1);border-color:rgba(200,131,10,.25);color:var(--amber3)}

/* Back link */
.back-link{display:block;text-align:center;margin-top:18px;
  font-size:12.5px;color:var(--text3);text-decoration:none;transition:.2s}
.back-link:hover{color:var(--text2)}
.back-link span{color:var(--amber3)}

/* Info box */
.info-box{margin-top:18px;padding:14px;background:rgba(200,131,10,.06);
  border:1px solid rgba(200,131,10,.15);border-radius:10px;font-size:12px;color:var(--text3);text-align:center}
.info-box strong{color:var(--text2)}

@media(max-width:480px){.card{padding:32px 24px}.brand{font-size:22px}}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-20px)}}
</style>
</head>
<body>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<div class="wrapper">
  <div class="card">
    <!-- Header -->
    <div class="header">
      <div class="logo-ring">🍳</div>
      <div class="brand">Brewora</div>
      <div class="brand-sub">Kitchen Management System</div>
      <div class="portal-badge">🔐 Portal Dapur</div>
      <div class="steam"><div class="s"></div><div class="s"></div><div class="s"></div></div>
    </div>

    <!-- Alerts -->
    @if($errors->any())
      <div class="alert alert-error">
        <span>⚠</span>
        <div>@foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach</div>
      </div>
    @endif
    @if(session('status'))
      <div class="alert alert-success">✓ {{ session('status') }}</div>
    @endif

    <!-- Form — posts to standard Laravel login -->
    <form method="POST" action="{{ route('login') }}">
      @csrf

      <div class="form-group">
        <label class="form-label" for="email-dapur">Email</label>
        <input id="email-dapur" type="email" name="email" class="form-input"
               placeholder="dapur@brewora.com"
               value="{{ old('email') }}" required autofocus>
        @error('email')<div class="form-error">✗ {{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label class="form-label" for="password-dapur">Kata Sandi</label>
        <div class="pwd-wrap">
          <input id="password-dapur" type="password" name="password" class="form-input"
                 placeholder="••••••••" required>
          <button type="button" class="pwd-toggle"
                  onclick="togglePwd('password-dapur','eye-dapur')">
            <span id="eye-dapur">👁</span>
          </button>
        </div>
        @error('password')<div class="form-error">✗ {{ $message }}</div>@enderror
      </div>

      <button type="submit" class="btn-submit" id="login-btn">
        🍳 Masuk ke Dapur
      </button>
    </form>

    <a href="{{ route('login') }}" class="back-link">
      ← Kembali ke <span>Login Utama</span>
    </a>

    <div class="other-logins">
      <div class="other-logins-title">Login Role Lain</div>
      <a href="{{ route('login') }}" class="other-btn">👑 Admin</a>
      <a href="{{ route('login') }}" class="other-btn">👨‍💼 Kasir</a>
      <a href="{{ route('login') }}" class="other-btn">👤 Pelanggan</a>
    </div>

    <div class="info-box">
      <strong>Khusus Petugas Dapur</strong><br>
      Gunakan akun yang telah dibuat oleh Admin Brewora
    </div>
  </div>
</div>

<script>
function togglePwd(inputId, iconId) {
  const input = document.getElementById(inputId);
  const icon  = document.getElementById(iconId);
  if (input.type === 'password') {
    input.type = 'text'; icon.textContent = '🙈';
  } else {
    input.type = 'password'; icon.textContent = '👁';
  }
}
document.querySelector('form').addEventListener('submit', function() {
  const btn = document.getElementById('login-btn');
  btn.disabled = true;
  btn.textContent = '⌛ Memverifikasi...';
});
</script>
</body>
</html>
