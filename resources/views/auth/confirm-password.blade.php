<x-guest-layout>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap');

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
    z-index: 0;
  }

  .auth-card {
    position: relative;
    width: 100%; max-width: 420px;
    background: rgba(18, 14, 10, 0.88);
    border: 0.5px solid rgba(180,117,23,0.35);
    border-radius: 24px;
    padding: 2.5rem 2.25rem;
    box-shadow: 0 0 0 1px rgba(255,255,255,0.03) inset;
    animation: cardIn 0.6s cubic-bezier(.16,1,.3,1) both;
    z-index: 1;
  }

  @keyframes cardIn {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .auth-icon {
    width: 58px; height: 58px;
    border-radius: 16px;
    background: linear-gradient(135deg, #BA7517 0%, #EF9F27 100%);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 1.25rem;
    font-size: 26px;
    box-shadow: 0 8px 24px rgba(186,117,23,0.35);
  }

  .auth-brand {
    font-family: 'Cormorant Garamond', serif;
    font-size: 26px; font-weight: 700;
    color: #EF9F27;
    text-align: center;
    letter-spacing: 0.02em;
    margin-bottom: 4px;
  }

  .auth-eyebrow {
    text-align: center;
    font-size: 10px; font-weight: 500;
    color: rgba(255,255,255,0.3);
    letter-spacing: 0.22em;
    text-transform: uppercase;
    margin-bottom: 1.5rem;
  }

  .auth-divider {
    width: 100%; height: 0.5px;
    background: linear-gradient(90deg, transparent, rgba(180,117,23,0.4), transparent);
    margin-bottom: 1.5rem;
  }

  .auth-notice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    background: rgba(180,117,23,0.07);
    border: 0.5px solid rgba(180,117,23,0.2);
    border-radius: 12px;
    padding: 12px 14px;
    margin-bottom: 1.75rem;
  }

  .auth-notice-icon { font-size: 14px; margin-top: 1px; flex-shrink: 0; }

  .auth-notice-text {
    font-size: 12.5px;
    color: rgba(255,255,255,0.4);
    line-height: 1.6;
  }

  .auth-label {
    display: block;
    font-size: 10.5px; font-weight: 500;
    color: rgba(255,255,255,0.4);
    letter-spacing: 0.14em;
    text-transform: uppercase;
    margin-bottom: 8px;
  }

  .auth-input-wrap { position: relative; margin-bottom: 1.4rem; }

  .auth-input {
    width: 100%;
    background: rgba(255,255,255,0.04);
    border: 0.5px solid rgba(255,255,255,0.1);
    border-radius: 12px;
    padding: 13px 44px 13px 16px;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    color: rgba(255,255,255,0.85);
    outline: none;
    transition: border-color 0.2s, background 0.2s;
    box-sizing: border-box;
  }

  .auth-input::placeholder { color: rgba(255,255,255,0.2); }
  .auth-input:focus {
    border-color: rgba(186,117,23,0.6);
    background: rgba(186,117,23,0.05);
  }

  .auth-eye {
    position: absolute;
    right: 14px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none;
    cursor: pointer;
    color: rgba(255,255,255,0.25);
    font-size: 14px; padding: 0;
    transition: color 0.2s;
  }
  .auth-eye:hover { color: rgba(239,159,39,0.7); }

  .auth-error {
    font-size: 12px;
    color: #F09595;
    margin-top: 6px;
  }

  .auth-btn {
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
  .auth-btn:hover { opacity: 0.9; transform: translateY(-1px); }
  .auth-btn:active { transform: scale(0.98); }

  .auth-footer {
    margin-top: 1.75rem;
    padding-top: 1.25rem;
    border-top: 0.5px solid rgba(255,255,255,0.06);
    text-align: center;
    font-size: 10px;
    color: rgba(255,255,255,0.2);
    line-height: 1.8;
  }
</style>

<div class="bg-glow"></div>

<div class="auth-card">
    <div class="auth-icon">🔐</div>
    <div class="auth-brand">Brewora Coffee</div>
    <div class="auth-eyebrow">Konfirmasi Kata Sandi</div>
    <div class="auth-divider"></div>

    <div class="auth-notice">
        <span class="auth-notice-icon">🛡️</span>
        <span class="auth-notice-text">
     <p class="text-slate-400 text-sm text-center mb-6">
        Demi keamanan, silakan masukkan kembali kata sandi Anda.
    </p>
        </span>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="auth-input-wrap">
            <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Kata Sandi</label>
            <input id="password" class="auth-input" type="password"
                   name="password" placeholder="••••••••••••"
                   required autocomplete="current-password" />
            <button type="button" class="auth-eye" onclick="togglePw()">👁</button>
            @error('password')
                <p class="auth-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="auth-btn">
            Konfirmasi →
        </button>
    </form>

    <div class="auth-footer">
        © 2026 Brewora Management System.<br>Semua hak dilindungi undang-undang.
    </div>
</div>

<script>
  function togglePw() {
    const i = document.getElementById('password');
    i.type = i.type === 'password' ? 'text' : 'password';
  }
</script>
</x-guest-layout>