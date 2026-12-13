<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Terima Kasih - Codon Craft</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Rubik+One&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      min-height: 100vh; display: flex; flex-direction: column; align-items: center; background-color: #070709;
      background-image: url("{{ asset('images/Texturelabs_Sky_168M 1.png') }}");
      background-size: 420px auto; background-position: top center; background-repeat: repeat; background-attachment: fixed;
      font-family: 'Plus Jakarta Sans', sans-serif; color: #ffffff;
    }
    .svg-text { overflow: visible; display: block; }
    .rubik-nav { font-family: 'Rubik One', sans-serif; font-size: 16px; fill: #8ECBF2; filter: url(#inner-shadow-sm); }
    .rubik-3d-lg { font-family: 'Rubik One', sans-serif; font-size: 44px; fill: #8ECBF2; filter: url(#inner-shadow-lg); }
    .rubik-3d-sm { font-family: 'Rubik One', sans-serif; font-size: 19px; fill: #8ECBF2; filter: url(#inner-shadow-sm); }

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
    .mobile-menu a:hover { background-color: #27272d; color: #6eb5e5; }

    .phone-screen { width: 100%; max-width: 400px; position: relative; padding: 34px 20px 36px; display: flex; flex-direction: column; align-items: center; }
    .title-wrapper { display: flex; flex-direction: column; align-items: center; margin-bottom: 46px; user-select: none; }
    .svg-title-line { overflow: visible; display: block; }
    .board-wrapper { width: 100%; position: relative; }
    .mascot-peek { position: absolute; top: -42px; left: 4px; width: 84px; height: 54px; z-index: 10; pointer-events: none; }
    .board-frame { width: 100%; border: 9px solid #dcdcdc; background-color: #19191b; padding: 18px 16px 20px; position: relative; z-index: 5; }
    .board-inner-title { margin-bottom: 14px; display: flex; align-items: center; }
    .status-hero { display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 18px; }
    .mascot-happy-img { width: 138px; height: auto; object-fit: contain; margin-bottom: 12px; display: block; }
    .status-heading { font-size: 18.5px; font-weight: 800; color: #ffffff; margin-bottom: 8px; }
    .status-subtitle { font-size: 12.5px; font-weight: 500; color: #b4b4bb; line-height: 1.5; max-width: 265px; }
    .summary-card { background-color: #27272a; border-radius: 12px; padding: 14px 16px; margin-bottom: 18px; }
    .summary-label { display: block; font-size: 11.5px; font-weight: 500; color: #9ca3af; margin-bottom: 9px; }
    .summary-rating-row { display: flex; align-items: center; gap: 11px; }
    .summary-rating-icon { width: 28px; height: 28px; object-fit: contain; display: block; }
    .summary-rating-text { font-size: 14px; font-weight: 700; color: #6eb5e5; }
    .summary-divider { height: 1px; background-color: #38383d; margin: 13px 0; }
    .summary-tags { display: flex; flex-wrap: wrap; gap: 8px; }
    .summary-pill { background-color: #6eb5e5; color: #18181b; border-radius: 999px; padding: 5px 15px; font-size: 11.5px; font-weight: 700; }
    .btn-primary { width: 100%; background-color: #6eb5e5; border: none; border-radius: 12px; padding: 14px; font-family: inherit; font-size: 14px; font-weight: 800; color: #18181b; text-align: center; text-decoration: none; display: block; }
    .btn-secondary { width: 100%; margin-top: 10px; background-color: #27272a; border: 1px solid #3f3f46; border-radius: 12px; padding: 13px; font-family: inherit; font-size: 13px; font-weight: 700; color: #e4e4e7; text-align: center; text-decoration: none; display: block; }
  </style>
</head>
<body>
  <svg width="0" height="0" style="position: absolute;" aria-hidden="true">
    <defs>
      <filter id="inner-shadow-lg" x="-10%" y="-10%" width="120%" height="120%" color-interpolation-filters="sRGB">
        <feComponentTransfer in="SourceAlpha" result="inverse"><feFuncA type="table" tableValues="1 0"/></feComponentTransfer>
        <feOffset dx="1.5" dy="4" in="inverse" result="shifted"/>
        <feGaussianBlur stdDeviation="1.3" in="shifted" result="blurred"/>
        <feFlood flood-color="#224B6B" flood-opacity="0.98" result="shadow-color"/>
        <feComposite operator="in" in="shadow-color" in2="blurred" result="raw-shadow"/>
        <feComposite operator="in" in="raw-shadow" in2="SourceAlpha" result="clipped-shadow"/>
        <feComposite operator="over" in="clipped-shadow" in2="SourceGraphic"/>
      </filter>
      <filter id="inner-shadow-sm" x="-10%" y="-10%" width="120%" height="120%" color-interpolation-filters="sRGB">
        <feComponentTransfer in="SourceAlpha" result="inverse"><feFuncA type="table" tableValues="1 0"/></feComponentTransfer>
        <feOffset dx="1" dy="2.5" in="inverse" result="shifted"/>
        <feGaussianBlur stdDeviation="0.8" in="shifted" result="blurred"/>
        <feFlood flood-color="#224B6B" flood-opacity="0.98" result="shadow-color"/>
        <feComposite operator="in" in="shadow-color" in2="blurred" result="raw-shadow"/>
        <feComposite operator="in" in="raw-shadow" in2="SourceAlpha" result="clipped-shadow"/>
        <feComposite operator="over" in="clipped-shadow" in2="SourceGraphic"/>
      </filter>
    </defs>
  </svg>

  @php $iconFile = $feedback->rating === 'Kurang' ? 'Group.png' : ($feedback->rating === 'Biasa' ? 'Group (1).png' : 'Group (2).png'); @endphp

  <nav class="navbar">
    <div class="navbar-inner">
      <a href="{{ route('home') }}" class="nav-brand" aria-label="CODON CRAFT">
        <svg class="svg-text" width="166" height="22" viewBox="0 0 166 22"><g class="rubik-nav"><text x="0" y="17">CODON  CRAFT</text></g></svg>
      </a>
      <button type="button" id="menuToggle" class="hamburger-btn" aria-label="Buka Menu"><span></span><span></span><span></span></button>
      <div id="mobileMenu" class="mobile-menu">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('leaderboard') }}">Leaderboard</a>
        <a href="{{ route('feedback.form') }}">Pesan &amp; Kesan</a>
      </div>
    </div>
  </nav>

  <main class="phone-screen">
    <header class="title-wrapper" aria-label="TERIMA KASIH">
      <svg class="svg-title-line" width="270" height="48" viewBox="0 0 270 48">
        <g class="rubik-3d-lg">
          <text x="22" y="40" text-anchor="middle" transform="rotate(-4 22 26)">T</text>
          <text x="66" y="39" text-anchor="middle" transform="rotate(2 66 26)">E</text>
          <text x="112" y="40" text-anchor="middle" transform="rotate(-2 112 26)">R</text>
          <text x="150" y="39" text-anchor="middle" transform="rotate(2 150 26)">I</text>
          <text x="194" y="40" text-anchor="middle" transform="rotate(-3 194 26)">M</text>
          <text x="246" y="39" text-anchor="middle" transform="rotate(3 246 26)">A</text>
        </g>
      </svg>
      <svg class="svg-title-line" width="226" height="48" viewBox="0 0 226 48">
        <g class="rubik-3d-lg">
          <text x="24" y="40" text-anchor="middle" transform="rotate(2 24 26)">K</text>
          <text x="74" y="39" text-anchor="middle" transform="rotate(-3 74 26)">A</text>
          <text x="122" y="40" text-anchor="middle" transform="rotate(3 122 26)">S</text>
          <text x="160" y="39" text-anchor="middle" transform="rotate(-2 160 26)">I</text>
          <text x="200" y="40" text-anchor="middle" transform="rotate(2 200 26)">H</text>
        </g>
      </svg>
    </header>

    <section class="board-wrapper">
      <svg class="mascot-peek" viewBox="0 0 100 64" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 52C12 31 28 18 50 18C72 18 88 31 88 52H12Z" fill="#DF8AB7"/>
        <path d="M14 48C22 52 78 52 86 48V52H14V48Z" fill="#C9709F"/>
        <path d="M35 19C35 12 42 8 50 8C58 8 65 12 65 19H35Z" fill="#F0B341"/>
        <rect x="33" y="17" width="34" height="4.5" rx="2.25" fill="#8C3829"/>
        <circle cx="42" cy="32" r="5.5" fill="#FFFFFF"/><circle cx="43" cy="32.5" r="2.7" fill="#1E1E1E"/>
        <circle cx="58" cy="32" r="5.5" fill="#FFFFFF"/><circle cx="59" cy="32.5" r="2.7" fill="#1E1E1E"/>
        <path d="M43 41C45 45.5 55 45.5 57 41H43Z" fill="#7C2927"/>
        <ellipse cx="18" cy="51" rx="9.5" ry="6.5" fill="#E695C0"/><ellipse cx="82" cy="51" rx="9.5" ry="6.5" fill="#E695C0"/>
      </svg>

      <div class="board-frame">
        <div class="board-inner-title" aria-label="PESAN TERKIRIM">
          <svg class="svg-title-line" width="252" height="24" viewBox="0 0 252 24">
            <g class="rubik-3d-sm">
              <text x="9" y="19" text-anchor="middle">P</text><text x="27" y="19" text-anchor="middle">E</text><text x="45" y="19" text-anchor="middle">S</text><text x="64" y="19" text-anchor="middle">A</text><text x="84" y="19" text-anchor="middle">N</text>
              <text x="115" y="19" text-anchor="middle">T</text><text x="133" y="19" text-anchor="middle">E</text><text x="152" y="19" text-anchor="middle">R</text><text x="171" y="19" text-anchor="middle">K</text><text x="186" y="19" text-anchor="middle">I</text><text x="202" y="19" text-anchor="middle">R</text><text x="217" y="19" text-anchor="middle">I</text><text x="237" y="19" text-anchor="middle">M</text>
            </g>
          </svg>
        </div>

        <div class="status-hero">
          <img src="{{ asset('images/mascot-senang.png') }}" alt="Pesan Terkirim" class="mascot-happy-img" />
          <h2 class="status-heading">Pesanmu sudah sampai, {{ $feedback->name }}!</h2>
          <p class="status-subtitle">Terima kasih sudah bermain Codon Craft. Masukanmu sangat membantu kami.</p>
        </div>

        <div class="summary-card">
          <span class="summary-label">Kesanmu</span>
          <div class="summary-rating-row">
            <img src="{{ asset('images/' . $iconFile) }}" alt="{{ $feedback->rating }}" class="summary-rating-icon" />
            <span class="summary-rating-text">{{ $feedback->rating }}</span>
          </div>
          <div class="summary-divider"></div>
          <span class="summary-label">Yang kamu suka</span>
          <div class="summary-tags">
            @if(!empty($feedback->liked_tags))
              @foreach($feedback->liked_tags as $tag)
                <span class="summary-pill">{{ $tag }}</span>
              @endforeach
            @else
              <span class="summary-pill">Pengalaman Bermain</span>
            @endif
          </div>
        </div>

        <a href="{{ route('leaderboard') }}" class="btn-primary">Lihat Leaderboard</a>
        <a href="{{ route('feedback.form') }}#testimonialsList" class="btn-secondary">Lihat Ulasan Pemain</a>
      </div>
    </section>
  </main>

  <script>
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    menuToggle.addEventListener('click', (e) => { e.stopPropagation(); mobileMenu.classList.toggle('open'); });
    document.addEventListener('click', (e) => { if (!mobileMenu.contains(e.target) && !menuToggle.contains(e.target)) mobileMenu.classList.remove('open'); });
  </script>
</body>
</html>