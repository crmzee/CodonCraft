<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Codon Craft - Decode. Craft. Dominate.</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Rubik+One&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      min-height: 100vh; background-color: #070709;
      background-image: url("{{ asset('images/Texturelabs_Sky_168M 1.png') }}");
      background-size: 420px auto; background-position: top center; background-repeat: repeat; background-attachment: fixed;
      font-family: 'Plus Jakarta Sans', sans-serif; color: #ffffff;
      display: flex; flex-direction: column; align-items: center; justify-content: space-between;
    }
    .svg-text { overflow: visible; display: block; }
    .rubik-nav { font-family: 'Rubik One', sans-serif; font-size: 16px; fill: #8ECBF2; filter: url(#inner-shadow-sm); }
    .rubik-hero { font-family: 'Rubik One', sans-serif; font-size: 50px; fill: #8ECBF2; filter: url(#inner-shadow-hero); }

    .navbar {
      width: 100%; position: sticky; top: 0; z-index: 50;
      background: rgba(12, 12, 15, 0.88); backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.06); display: flex; justify-content: center;
    }
    .navbar-inner { width: 100%; max-width: 440px; padding: 12px 18px; display: flex; align-items: center; justify-content: space-between; position: relative; }
    .nav-brand { text-decoration: none; display: inline-flex; align-items: center; }
    .hamburger-btn {
      width: 38px; height: 38px; background-color: #1c1c20; border: 1px solid #38383f; border-radius: 9px;
      display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4.5px; cursor: pointer;
    }
    .hamburger-btn span { width: 18px; height: 2px; background-color: #ffffff; border-radius: 2px; display: block; }
    .mobile-menu {
      display: none; position: absolute; top: 60px; right: 18px; width: 200px; background-color: #19191d;
      border: 1px solid #38383f; border-radius: 12px; padding: 8px; box-shadow: 0 14px 32px rgba(0, 0, 0, 0.65);
      flex-direction: column; gap: 4px; z-index: 60;
    }
    .mobile-menu.open { display: flex; }
    .mobile-menu a { text-decoration: none; color: #e4e4e7; font-size: 13px; font-weight: 600; padding: 10px 12px; border-radius: 8px; }
    .mobile-menu a:hover, .mobile-menu a.active { background-color: #27272d; color: #6eb5e5; }

    .page-container {
      width: 100%; max-width: 440px; padding: 36px 18px 28px;
      flex: 1; display: flex; flex-direction: column; justify-content: center;
    }

    .hero-section { display: flex; flex-direction: column; align-items: center; text-align: center; }
    .welcome-kicker { font-size: 10.5px; font-weight: 700; letter-spacing: 1.4px; color: #9ca3af; text-transform: uppercase; margin-bottom: 14px; }
    .hero-emblem { position: relative; width: 270px; height: 248px; display: flex; flex-direction: column; align-items: center; margin-bottom: 20px; user-select: none; }
    .hero-logo-svg { position: relative; z-index: 4; overflow: visible; }
    .hero-circle-badge {
      position: absolute; bottom: 4px; left: 50%; transform: translateX(-50%); width: 196px; height: 196px; border-radius: 50%;
      background: radial-gradient(circle at 50% 42%, #24262c 0%, #17181c 75%); border: 1.5px solid rgba(255, 255, 255, 0.12);
      box-shadow: 0 0 0 8px rgba(255, 255, 255, 0.03), 0 18px 36px rgba(0, 0, 0, 0.65);
      display: flex; align-items: flex-end; justify-content: center; overflow: hidden; z-index: 2;
    }
    .hero-mascot-svg { width: 174px; height: auto; margin-bottom: -4px; display: block; }
    .hero-desc { font-size: 13px; font-weight: 500; color: #d4d4d8; line-height: 1.6; max-width: 300px; margin-bottom: 26px; }
    .hero-actions { width: 100%; display: flex; flex-direction: column; gap: 11px; }
    .btn-white { width: 100%; background-color: #ffffff; color: #111113; border: none; border-radius: 12px; padding: 14px; font-family: inherit; font-size: 14px; font-weight: 800; text-decoration: none; text-align: center; display: block; }
    .btn-outline-dark { width: 100%; background-color: rgba(25, 25, 28, 0.92); color: #e4e4e7; border: 1px solid #3f3f46; border-radius: 12px; padding: 13.5px; font-family: inherit; font-size: 13.5px; font-weight: 700; text-decoration: none; text-align: center; display: block; }

    .site-footer { width: 100%; max-width: 440px; border-top: 1px solid rgba(255, 255, 255, 0.08); padding: 22px 18px 30px; }
    .footer-tagline { font-size: 12px; font-weight: 500; color: #9ca3af; margin-top: 5px; margin-bottom: 16px; }
    .footer-links { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 16px; }
    .footer-links a { text-decoration: none; font-size: 12.5px; font-weight: 600; color: #d4d4d8; }
    .footer-links a:hover { color: #6eb5e5; }
    .footer-copy { font-size: 11px; color: #71717a; }
  </style>
</head>
<body>
  <svg width="0" height="0" style="position: absolute;" aria-hidden="true">
    <defs>
      <filter id="inner-shadow-hero" x="-15%" y="-15%" width="130%" height="130%" color-interpolation-filters="sRGB">
        <feComponentTransfer in="SourceAlpha" result="inverse"><feFuncA type="table" tableValues="1 0"/></feComponentTransfer>
        <feOffset dx="1.5" dy="4.2" in="inverse" result="shifted"/>
        <feGaussianBlur stdDeviation="1.3" in="shifted" result="blurred"/>
        <feFlood flood-color="#224B6B" flood-opacity="0.98" result="shadow-color"/>
        <feComposite operator="in" in="shadow-color" in2="blurred" result="raw-shadow"/>
        <feComposite operator="in" in="raw-shadow" in2="SourceAlpha" result="clipped-shadow"/>
        <feComposite operator="over" in="clipped-shadow" in2="SourceGraphic" result="inner-text"/>
        <feDropShadow dx="0" dy="3" stdDeviation="2.5" flood-color="#070709" flood-opacity="0.85"/>
      </filter>
      <filter id="inner-shadow-sm" x="-10%" y="-10%" width="120%" height="120%" color-interpolation-filters="sRGB">
        <feComponentTransfer in="SourceAlpha" result="inverse"><feFuncA type="table" tableValues="1 0"/></feComponentTransfer>
        <feOffset dx="0.8" dy="2" in="inverse" result="shifted"/>
        <feGaussianBlur stdDeviation="0.6" in="shifted" result="blurred"/>
        <feFlood flood-color="#224B6B" flood-opacity="0.98" result="shadow-color"/>
        <feComposite operator="in" in="shadow-color" in2="blurred" result="raw-shadow"/>
        <feComposite operator="in" in="raw-shadow" in2="SourceAlpha" result="clipped-shadow"/>
        <feComposite operator="over" in="clipped-shadow" in2="SourceGraphic"/>
      </filter>
    </defs>
  </svg>

  <nav class="navbar">
    <div class="navbar-inner">
      <a href="{{ route('home') }}" class="nav-brand" aria-label="CODON CRAFT">
        <svg class="svg-text" width="166" height="22" viewBox="0 0 166 22"><g class="rubik-nav"><text x="0" y="17">CODON  CRAFT</text></g></svg>
      </a>
      <button type="button" id="menuToggle" class="hamburger-btn" aria-label="Buka Menu"><span></span><span></span><span></span></button>
      <div id="mobileMenu" class="mobile-menu">
        <a href="{{ route('home') }}" class="active">Beranda</a>
        <a href="{{ route('leaderboard') }}">Leaderboard</a>
        <a href="{{ route('feedback.form') }}">Pesan &amp; Kesan</a>
      </div>
    </div>
  </nav>

  <main class="page-container">
    <section class="hero-section">
      <span class="welcome-kicker">SELAMAT DATANG DI</span>
      <div class="hero-emblem">
        <svg class="hero-logo-svg" width="272" height="98" viewBox="0 0 272 98" aria-label="CODON CRAFT">
          <g class="rubik-hero">
            <text x="34" y="46" text-anchor="middle" transform="rotate(-7 34 32)">C</text>
            <text x="85" y="42" text-anchor="middle" transform="rotate(-3 85 30)">O</text>
            <text x="137" y="41" text-anchor="middle" transform="rotate(0 137 30)">D</text>
            <text x="189" y="42" text-anchor="middle" transform="rotate(3 189 30)">O</text>
            <text x="239" y="46" text-anchor="middle" transform="rotate(7 239 32)">N</text>
          </g>
          <g class="rubik-hero">
            <text x="36" y="88" text-anchor="middle" transform="rotate(-5 36 74)">C</text>
            <text x="87" y="85" text-anchor="middle" transform="rotate(-2 87 72)">R</text>
            <text x="138" y="84" text-anchor="middle" transform="rotate(1 138 72)">A</text>
            <text x="187" y="85" text-anchor="middle" transform="rotate(3 187 72)">F</text>
            <text x="234" y="88" text-anchor="middle" transform="rotate(6 234 74)">T</text>
          </g>
        </svg>
        <div class="hero-circle-badge">
          <svg class="hero-mascot-svg" viewBox="0 0 180 146" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 16L20.5 23.5L28 26L20.5 28.5L18 36L15.5 28.5L8 26L15.5 23.5L18 16Z" fill="#F6C624"/>
            <path d="M163 62L164.8 67.2L170 69L164.8 70.8L163 76L161.2 70.8L156 69L161.2 67.2L163 62Z" fill="#F6C624"/>
            <ellipse cx="90" cy="88" rx="68" ry="54" fill="#DF8AB7"/>
            <path d="M62 39C62 24 74 16 90 16C106 16 118 24 118 39H62Z" fill="#F0B341"/>
            <rect x="59" y="35" width="62" height="9" rx="4.5" fill="#B2331E"/>
            <path d="M63 67C67 57 77 57 81 67" stroke="#1E1818" stroke-width="6.5" stroke-linecap="round"/>
            <path d="M99 67C103 57 113 57 117 67" stroke="#1E1818" stroke-width="6.5" stroke-linecap="round"/>
            <ellipse cx="56" cy="79" rx="8.5" ry="4.5" fill="#D46E9F"/>
            <ellipse cx="124" cy="79" rx="8.5" ry="4.5" fill="#D46E9F"/>
            <path d="M73 77H107C105 93 98 99 90 99C82 99 75 93 73 77Z" fill="#7C2927"/>
            <ellipse cx="90" cy="92" rx="7.5" ry="4.5" fill="#E8749A"/>
            <circle cx="32" cy="98" r="21" fill="#E695C0"/>
            <circle cx="148" cy="98" r="21" fill="#E695C0"/>
          </svg>
        </div>
      </div>
      <p class="hero-desc">Petualangan seru di dunia DNA, dari kodon sampai protein.<br />Jaga health-mu, kejar skor, dan jadi yang tercepat.</p>
      <div class="hero-actions">
        <a href="https://github.com/crmzee/CodonCraft/releases/download/v1.0.0/CodonCraft.apk" download="CodonCraft.apk" class="btn-white">Main Sekarang</a>
        <a href="{{ route('feedback.form') }}" class="btn-outline-dark">Pesan &amp; Kesan</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <svg class="svg-text" width="175" height="22" viewBox="0 0 175 22" aria-label="CODON CRAFT"><g class="rubik-nav"><text x="0" y="17">CODON  CRAFT</text></g></svg>
    <p class="footer-tagline">Decode. Craft. Dominate.</p>
    <div class="footer-links">
      <a href="{{ route('home') }}">Beranda</a>
      <a href="{{ route('leaderboard') }}">Leaderboard</a>
      <a href="{{ route('feedback.form') }}">Pesan &amp; Kesan</a>
    </div>
    <p class="footer-copy">&copy; 2026 Codon Craft Studio. Semua hak dilindungi.</p>
  </footer>

  <script>
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    menuToggle.addEventListener('click', (e) => { e.stopPropagation(); mobileMenu.classList.toggle('open'); });
    document.addEventListener('click', (e) => { if (!mobileMenu.contains(e.target) && !menuToggle.contains(e.target)) mobileMenu.classList.remove('open'); });
  </script>
</body>
</html>