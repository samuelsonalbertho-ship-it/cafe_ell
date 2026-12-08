<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Brewora Coffee — Sistem Manajemen Kopi Premium</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{
  --espresso:#1a0a00;
  --dark-roast:#0d0500;
  --coffee:#3b1a08;
  --mocha:#6b3a1f;
  --caramel:#c8830a;
  --caramel2:#e8a020;
  --cream:#f5e6d0;
  --latte:#d4a96a;
  --milk:#f0ece4;
  --foam:#fef9f0;
  font-family:'DM Sans',sans-serif;
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{min-height:100vh;background:var(--dark-roast);color:var(--milk);overflow-x:hidden}

/* COFFEE TEXTURE OVERLAY */
body::before{
  content:'';position:fixed;inset:0;
  background:
    radial-gradient(ellipse at 15% 10%, rgba(107,58,31,.35) 0%, transparent 45%),
    radial-gradient(ellipse at 85% 90%, rgba(59,26,8,.5) 0%, transparent 45%),
    radial-gradient(ellipse at 50% 50%, rgba(200,131,10,.04) 0%, transparent 70%);
  pointer-events:none;z-index:0;
}

/* COFFEE BEANS FLOATING */
.beans-bg{position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden}
.bean{
  position:absolute;width:12px;height:18px;border-radius:50% 50% 50% 50% / 60% 60% 40% 40%;
  background:radial-gradient(circle at 30% 30%, var(--mocha), var(--coffee));
  opacity:0.06;animation:floatBean linear infinite;
}
.bean::after{content:'';position:absolute;top:50%;left:50%;width:1px;height:70%;background:rgba(0,0,0,.4);transform:translate(-50%,-50%) rotate(10deg);border-radius:1px;}
@keyframes floatBean{0%{transform:translateY(110vh) rotate(0deg)}100%{transform:translateY(-10vh) rotate(360deg)}}

/* STEAM ANIMATION */
.steam-wrap{display:flex;gap:8px;justify-content:center;margin-bottom:32px}
.steam{width:4px;border-radius:4px;background:linear-gradient(to top,transparent,rgba(245,230,208,.5),transparent);animation:steam 2.5s ease-in-out infinite;filter:blur(1.5px)}
.steam:nth-child(2){animation-delay:.4s;height:40px}
.steam:nth-child(3){animation-delay:.8s;height:50px}
.steam:nth-child(1){height:35px}
.steam:nth-child(4){animation-delay:1.2s;height:30px}
@keyframes steam{0%,100%{transform:translateY(0) scaleX(1);opacity:0}20%{opacity:.8}80%{opacity:.3}50%{transform:translateY(-20px) scaleX(1.5) rotate(5deg)}}

/* NAV */
nav{
  padding:18px 60px;display:flex;justify-content:space-between;align-items:center;
  border-bottom:1px solid rgba(200,131,10,.12);
  backdrop-filter:blur(20px);position:sticky;top:0;z-index:100;
  background:rgba(13,5,0,.8);
}
.logo{font-family:'Playfair Display',serif;font-size:22px;color:var(--latte);font-weight:700;display:flex;align-items:center;gap:8px}
.logo-icon{width:34px;height:34px;background:linear-gradient(135deg,var(--caramel),var(--mocha));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px}
.nav-links{display:flex;gap:10px}
.nav-link{padding:9px 20px;border-radius:10px;font-size:13.5px;text-decoration:none;font-weight:500;transition:.25s}
.nav-login{color:var(--latte);border:1px solid rgba(200,131,10,.2);background:transparent}
.nav-login:hover{border-color:var(--caramel);color:var(--cream);background:rgba(200,131,10,.08)}
.nav-register{background:linear-gradient(135deg,var(--caramel),var(--caramel2));color:#000;font-weight:700;box-shadow:0 4px 16px rgba(200,131,10,.3)}
.nav-register:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(200,131,10,.4)}

/* HERO */
.hero{
  min-height:92vh;display:flex;align-items:center;justify-content:center;
  text-align:center;padding:80px 20px 60px;position:relative;z-index:1;
}
.hero-inner{max-width:720px}

.cup-icon{
  width:80px;height:80px;margin:0 auto 8px;
  background:linear-gradient(135deg,var(--mocha),var(--coffee));
  border-radius:50%;display:flex;align-items:center;justify-content:center;
  font-size:38px;box-shadow:0 0 40px rgba(107,58,31,.5),0 0 80px rgba(200,131,10,.15);
  animation:cupGlow 3s ease-in-out infinite;
}
@keyframes cupGlow{0%,100%{box-shadow:0 0 40px rgba(107,58,31,.5),0 0 80px rgba(200,131,10,.15)}50%{box-shadow:0 0 60px rgba(107,58,31,.7),0 0 120px rgba(200,131,10,.25)}}

.hero-badge{
  display:inline-flex;align-items:center;gap:8px;
  padding:7px 20px;background:rgba(107,58,31,.3);
  border:1px solid rgba(200,131,10,.3);border-radius:30px;
  font-size:11.5px;color:var(--latte);letter-spacing:1.2px;
  text-transform:uppercase;margin-bottom:28px;font-weight:600;
  backdrop-filter:blur(10px);
}
.badge-dot{width:6px;height:6px;border-radius:50%;background:var(--caramel2);animation:blink 1.5s ease-in-out infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}

.hero h1{
  font-family:'Playfair Display',serif;
  font-size:68px;font-weight:700;line-height:1.05;margin-bottom:24px;
}
.hero h1 .white{color:var(--cream)}
.hero h1 .gold{
  background:linear-gradient(135deg,var(--caramel),var(--caramel2),var(--latte));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.hero h1 .italic{font-style:italic}

.hero-sub{
  font-size:17px;color:var(--latte);max-width:500px;margin:0 auto 40px;
  line-height:1.75;opacity:.85;
}

.hero-btns{display:flex;gap:14px;justify-content:center;flex-wrap:wrap}
.btn-primary{
  padding:15px 32px;
  background:linear-gradient(135deg,var(--caramel),var(--caramel2));
  border-radius:12px;color:#000;font-size:15px;font-weight:700;
  text-decoration:none;transition:.25s;
  box-shadow:0 6px 24px rgba(200,131,10,.35);
  display:inline-flex;align-items:center;gap:8px;
}
.btn-primary:hover{transform:translateY(-3px);box-shadow:0 12px 36px rgba(200,131,10,.45)}
.btn-secondary{
  padding:15px 32px;
  border:1px solid rgba(200,131,10,.25);border-radius:12px;
  color:var(--cream);font-size:15px;font-weight:500;
  text-decoration:none;background:rgba(107,58,31,.15);
  transition:.25s;backdrop-filter:blur(10px);
  display:inline-flex;align-items:center;gap:8px;
}
.btn-secondary:hover{border-color:var(--caramel);background:rgba(107,58,31,.3);transform:translateY(-2px)}

/* DIVIDER */
.coffee-divider{
  position:relative;z-index:1;
  display:flex;align-items:center;gap:16px;padding:0 60px;margin:0 auto;max-width:1100px;
}
.coffee-divider::before,.coffee-divider::after{
  content:'';flex:1;height:1px;
  background:linear-gradient(90deg,transparent,rgba(200,131,10,.3),transparent);
}
.divider-icon{font-size:20px;opacity:.5}

/* STATS BAR */
.stats-bar{
  position:relative;z-index:1;
  display:flex;justify-content:center;gap:0;
  max-width:700px;margin:50px auto;
  background:rgba(107,58,31,.12);border:1px solid rgba(200,131,10,.15);
  border-radius:20px;backdrop-filter:blur(10px);overflow:hidden;
}
.stat-item{
  flex:1;text-align:center;padding:22px 16px;
  border-right:1px solid rgba(200,131,10,.1);
}
.stat-item:last-child{border-right:none}
.stat-num{font-family:'Playfair Display',serif;font-size:28px;color:var(--caramel2);font-weight:700}
.stat-label{font-size:11.5px;color:var(--latte);margin-top:4px;letter-spacing:.5px;opacity:.8}

/* FEATURES */
.section{padding:80px 60px;position:relative;z-index:1}
.section-label{
  text-align:center;font-size:11px;letter-spacing:2px;text-transform:uppercase;
  color:var(--caramel);font-weight:600;margin-bottom:14px;
}
.section-title{
  font-family:'Playfair Display',serif;font-size:40px;text-align:center;
  margin-bottom:10px;color:var(--cream);
}
.section-sub{text-align:center;color:var(--latte);font-size:14px;margin-bottom:52px;opacity:.8}

.features-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;max-width:1060px;margin:0 auto}
.feature-card{
  background:linear-gradient(135deg,rgba(59,26,8,.6),rgba(26,10,0,.8));
  border:1px solid rgba(200,131,10,.1);border-radius:20px;padding:30px 24px;
  text-align:center;transition:.35s;backdrop-filter:blur(10px);position:relative;overflow:hidden;
}
.feature-card::before{
  content:'';position:absolute;top:0;left:0;right:0;height:2px;
  background:linear-gradient(90deg,transparent,rgba(200,131,10,.4),transparent);
  transform:scaleX(0);transition:.35s;
}
.feature-card:hover{
  border-color:rgba(200,131,10,.3);transform:translateY(-6px);
  box-shadow:0 20px 60px rgba(0,0,0,.4),0 0 30px rgba(107,58,31,.2);
}
.feature-card:hover::before{transform:scaleX(1)}
.feature-icon{
  width:60px;height:60px;border-radius:18px;display:flex;align-items:center;
  justify-content:center;font-size:26px;margin:0 auto 18px;
  box-shadow:0 8px 24px rgba(0,0,0,.3);
}
.feature-title{font-size:15.5px;font-weight:600;margin-bottom:10px;color:var(--cream)}
.feature-desc{font-size:13px;color:var(--latte);line-height:1.7;opacity:.85}

/* ROLES */
.roles-section{
  background:linear-gradient(180deg,rgba(59,26,8,.15),rgba(26,10,0,.5));
  border-top:1px solid rgba(200,131,10,.08);border-bottom:1px solid rgba(200,131,10,.08);
}
.roles-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;max-width:960px;margin:0 auto}
.role-card{border-radius:22px;padding:34px 28px;text-align:left;transition:.35s;position:relative;overflow:hidden}
.role-card:hover{transform:translateY(-6px)}
.role-card::after{content:'';position:absolute;top:-40px;right:-40px;width:120px;height:120px;border-radius:50%;opacity:.05}
.role-admin{background:linear-gradient(135deg,rgba(200,131,10,.18),rgba(107,58,31,.1));border:1px solid rgba(200,131,10,.25)}
.role-admin::after{background:var(--caramel)}
.role-kasir{background:linear-gradient(135deg,rgba(31,168,110,.12),rgba(16,100,65,.06));border:1px solid rgba(31,168,110,.2)}
.role-kasir::after{background:#1fa86e}
.role-pelanggan{background:linear-gradient(135deg,rgba(212,169,106,.1),rgba(107,58,31,.06));border:1px solid rgba(212,169,106,.2)}
.role-pelanggan::after{background:var(--latte)}
.role-icon{font-size:36px;margin-bottom:16px}
.role-title{font-family:'Playfair Display',serif;font-size:21px;margin-bottom:14px}
.role-list{list-style:none;font-size:13px;color:var(--latte);line-height:2.4}
.role-list li{display:flex;align-items:center;gap:8px}
.role-list li::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--caramel);flex-shrink:0}

/* COFFEE QUOTE */
.quote-section{
  position:relative;z-index:1;text-align:center;padding:70px 40px;
  background:linear-gradient(135deg,rgba(107,58,31,.2),rgba(59,26,8,.3));
  border-top:1px solid rgba(200,131,10,.1);border-bottom:1px solid rgba(200,131,10,.1);
}
.quote-text{
  font-family:'Playfair Display',serif;font-size:28px;font-style:italic;
  color:var(--cream);max-width:600px;margin:0 auto 16px;line-height:1.6;
}
.quote-by{font-size:13px;color:var(--latte);opacity:.7;letter-spacing:1px}

/* CTA */
.cta-section{
  position:relative;z-index:1;text-align:center;padding:90px 40px;
  background:radial-gradient(ellipse at center,rgba(107,58,31,.25) 0%,transparent 70%);
}
.cta-title{font-family:'Playfair Display',serif;font-size:46px;margin-bottom:16px;color:var(--cream)}
.cta-sub{font-size:16px;color:var(--latte);margin-bottom:40px;opacity:.8}

/* FOOTER */
footer{
  padding:30px 60px;border-top:1px solid rgba(200,131,10,.1);
  display:flex;justify-content:space-between;align-items:center;
  position:relative;z-index:1;
  background:rgba(13,5,0,.6);
}
.footer-logo{font-family:'Playfair Display',serif;font-size:18px;color:var(--latte);display:flex;align-items:center;gap:8px}
.footer-copy{font-size:12px;color:rgba(212,169,106,.4)}
.footer-links{display:flex;gap:16px}
.footer-links a{font-size:13px;color:rgba(212,169,106,.6);text-decoration:none;transition:.2s}
.footer-links a:hover{color:var(--caramel2)}

@media(max-width:768px){
  nav{padding:16px 20px}
  .hero h1{font-size:40px}
  .features-grid,.roles-grid{grid-template-columns:1fr}
  .section{padding:60px 20px}
  footer{flex-direction:column;gap:16px;text-align:center}
  .stats-bar{flex-direction:column}
  .stat-item{border-right:none;border-bottom:1px solid rgba(200,131,10,.1)}
  .stat-item:last-child{border-bottom:none}
}
</style>
</head>
<body>

<!-- FLOATING BEANS BACKGROUND -->
<div class="beans-bg" id="beansBg"></div>

<nav>
  <div class="logo">
    <div class="logo-icon">☕</div>
    Brewora
  </div>
  <div class="nav-links">
    @auth
      <a href="{{ route('dashboard') }}" class="nav-link nav-register">Dashboard →</a>
    @else
      <a href="{{ route('login') }}" class="nav-link nav-login">Masuk</a>
      <a href="{{ route('register') }}" class="nav-link nav-register">Mulai Gratis</a>
    @endauth
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-inner">
    <div class="cup-icon">☕</div>

    <!-- Steam -->
    <div class="steam-wrap">
      <div class="steam"></div>
      <div class="steam"></div>
      <div class="steam"></div>
      <div class="steam"></div>
    </div>

    <div class="hero-badge">
      <span class="badge-dot"></span>
      Sistem Manajemen Kopi Premium
    </div>

    <h1>
      <span class="white">Brewora</span>
      <span class="gold"> Coffee</span><br>
      <span class="italic white">Management </span>
      <span class="gold">System</span>
    </h1>

    <p class="hero-sub">
      Dari biji kopi ke cangkir — kelola setiap aspek bisnis kopi Anda
      dengan sistem yang elegan, cepat, dan terintegrasi penuh.
    </p>

    <div class="hero-btns">
      @auth
        <a href="{{ route('dashboard') }}" class="btn-primary">☕ Buka Dashboard</a>
      @else
        <a href="{{ route('register') }}" class="btn-primary">☕ Mulai Sekarang — Gratis</a>
        <a href="{{ route('login') }}" class="btn-secondary">🔑 Sudah Punya Akun</a>
      @endauth
    </div>
  </div>
</section>

<!-- STATS -->
<div class="stats-bar">
  <div class="stat-item">
    <div class="stat-num">44+</div>
    <div class="stat-label">Menu Kopi</div>
  </div>
  <div class="stat-item">
    <div class="stat-num">3</div>
    <div class="stat-label">Role Pengguna</div>
  </div>
  <div class="stat-item">
    <div class="stat-num">Real-time</div>
    <div class="stat-label">Laporan & Analitik</div>
  </div>
  <div class="stat-item">
    <div class="stat-num">3</div>
    <div class="stat-label">Metode Pembayaran</div>
  </div>
</div>

<!-- FEATURES -->
<section class="section">
  <div class="section-label">☕ Fitur Unggulan</div>
  <div class="section-title">Semua Ada di Satu Cangkir</div>
  <div class="section-sub">Setiap fitur dirancang khusus untuk bisnis kopi Anda</div>

  <div class="features-grid">
    @foreach([
      ['background:linear-gradient(135deg,rgba(200,131,10,.25),rgba(107,58,31,.2))','☕','Manajemen Menu','Kelola 44+ menu kopi dengan foto, kategori, deskripsi rasa, dan stok real-time.'],
      ['background:linear-gradient(135deg,rgba(212,169,106,.2),rgba(107,58,31,.15))','🛒','Kasir POS Modern','Input pesanan cepat dengan dukungan Cash, QRIS, dan Kartu Debit.'],
      ['background:linear-gradient(135deg,rgba(31,168,110,.2),rgba(16,100,65,.1))','📊','Analitik Penjualan','Grafik pendapatan harian & bulanan, top menu, dan performa bisnis.'],
      ['background:linear-gradient(135deg,rgba(200,131,10,.2),rgba(59,26,8,.2))','📱','QRIS Pembayaran','QR Code pembayaran terintegrasi dengan GoPay, OVO, DANA, ShopeePay.'],
      ['background:linear-gradient(135deg,rgba(212,169,106,.15),rgba(107,58,31,.1))','⭐','Rating & Review','Pelanggan beri bintang & ulasan — bangun reputasi kopi terbaik Anda.'],
      ['background:linear-gradient(135deg,rgba(124,58,237,.2),rgba(59,26,8,.1))','🔔','Pesanan Live','Notifikasi pesanan masuk secara real-time ke dasbor kasir.'],
    ] as [$bg,$ic,$t,$d])
      <div class="feature-card">
        <div class="feature-icon" style="{{ $bg }}">{{ $ic }}</div>
        <div class="feature-title">{{ $t }}</div>
        <div class="feature-desc">{{ $d }}</div>
      </div>
    @endforeach
  </div>
</section>

<!-- QUOTE -->
<div class="quote-section">
  <div class="quote-text">"Kopi yang baik dimulai dari sistem yang baik."</div>
  <div class="quote-by">— Brewora Coffee Philosophy</div>
</div>

<!-- ROLES -->
<section class="section roles-section">
  <div class="section-label">👥 Pengguna Sistem</div>
  <div class="section-title">3 Peran, 1 Ekosistem</div>
  <div class="section-sub">Setiap aktor memiliki dasbor dan fitur yang tepat sesuai tugasnya</div>

  <div class="roles-grid">
    <div class="role-card role-admin">
      <div class="role-icon">👑</div>
      <div class="role-title" style="color:var(--caramel2)">Admin</div>
      <ul class="role-list">
        <li>Kelola menu & kategori kopi</li>
        <li>Manajemen kasir & user</li>
        <li>Laporan penjualan lengkap</li>
        <li>Atur metode pembayaran</li>
        <li>Toggle akses fitur per role</li>
      </ul>
    </div>
    <div class="role-card role-kasir">
      <div class="role-icon">🧑‍💼</div>
      <div class="role-title" style="color:#4ade80">Kasir</div>
      <ul class="role-list">
        <li>Input pesanan via POS</li>
        <li>Proses Cash, QRIS & Debit</li>
        <li>Cetak struk transaksi</li>
        <li>Lihat pesanan masuk live</li>
        <li>Riwayat transaksi harian</li>
      </ul>
    </div>
    <div class="role-card role-pelanggan">
      <div class="role-icon">🧑‍🍳</div>
      <div class="role-title" style="color:var(--latte)">Pelanggan</div>
      <ul class="role-list">
        <li>Lihat & pilih menu kopi</li>
        <li>Pesan dari smartphone</li>
        <li>Tracking status pesanan</li>
        <li>Riwayat & total belanja</li>
        <li>Beri rating & ulasan menu</li>
      </ul>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="cup-icon" style="margin-bottom:24px">☕</div>
  <div class="steam-wrap" style="margin-bottom:28px">
    <div class="steam"></div><div class="steam"></div><div class="steam"></div>
  </div>
  <div class="cta-title">Siap Menyeduh Bisnis<br>Kopi Terbaik Anda?</div>
  <div class="cta-sub">Bergabung sekarang dan rasakan kemudahan mengelola cafe dalam satu sistem.</div>
  <div class="hero-btns">
    @auth
      <a href="{{ route('dashboard') }}" class="btn-primary">☕ Buka Dashboard Saya</a>
    @else
      <a href="{{ route('register') }}" class="btn-primary">☕ Daftar Gratis Sekarang</a>
      <a href="{{ route('login') }}" class="btn-secondary">🔑 Masuk ke Akun</a>
    @endauth
  </div>
</section>

<footer>
  <div class="footer-logo">☕ Brewora</div>
  <div class="footer-copy">© {{ now()->year }} Brewora Coffee Management System. All rights reserved.</div>
  <div class="footer-links">
    <a href="{{ route('login') }}">Masuk</a>
    <a href="{{ route('register') }}">Daftar</a>
  </div>
</footer>

<script>
// Generate floating coffee beans
const bg = document.getElementById('beansBg');
for(let i = 0; i < 18; i++){
  const b = document.createElement('div');
  b.className = 'bean';
  b.style.cssText = `
    left:${Math.random()*100}%;
    top:${Math.random()*100}%;
    width:${8+Math.random()*10}px;
    height:${12+Math.random()*14}px;
    animation-duration:${14+Math.random()*20}s;
    animation-delay:${-Math.random()*20}s;
    opacity:${0.03+Math.random()*0.07};
  `;
  bg.appendChild(b);
}
</script>
</body>
</html>