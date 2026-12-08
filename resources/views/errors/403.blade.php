<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Akses Ditolak — Brewora</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{min-height:100vh;background:#05050d;color:#f0ece4;display:flex;align-items:center;justify-content:center;font-family:'DM Sans',sans-serif}
body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse at 50% 30%,rgba(217,64,80,.06),transparent 60%);pointer-events:none}
.wrap{text-align:center;padding:40px}
.code{font-family:'Playfair Display',serif;font-size:100px;color:rgba(217,64,80,.3);font-weight:700;line-height:1}
.icon{font-size:64px;margin:10px 0}
h1{font-family:'Playfair Display',serif;font-size:28px;color:#f87171;margin-bottom:10px}
p{font-size:14px;color:#9e9282;margin-bottom:28px}
a{padding:11px 24px;background:rgba(200,131,10,.15);border:1px solid rgba(200,131,10,.3);border-radius:10px;color:#ffc845;text-decoration:none;font-size:13.5px;font-weight:500;transition:.2s}
a:hover{background:rgba(200,131,10,.25)}
</style>
</head>
<body>
<div class="wrap">
  <div class="code">403</div>
  <div class="icon">🔒</div>
  <h1>Akses Ditolak</h1>
  <p>Anda tidak memiliki izin untuk mengakses halaman ini.</p>
  <a href="{{ url('/dashboard') }}">← Kembali ke Dashboard</a>
</div>
</body>
</html>