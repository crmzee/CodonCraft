<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Leaderboard - Codon Craft</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Rubik+One&display=swap" rel="stylesheet">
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
    .rubik-3d-sm { font-family: 'Rubik One', sans-serif; font-size: 20px; fill: #8ECBF2; filter: url(#inner-shadow-sm); }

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

    .phone-screen { width: 100%; max-width: 420px; position: relative; padding: 34px 20px 44px; display: flex; flex-direction: column; align-items: center; }
    .title-wrapper { display: flex; flex-direction: column; align-items: center; margin-bottom: 48px; user-select: none; }
    .svg-title-line { overflow: visible; display: block; }
    .board-wrapper { width: 100%; position: relative; }
    .mascot { position: absolute; top: -42px; left: 4px; width: 84px; height: 54px; z-index: 10; pointer-events: none; }
    .board-frame { width: 100%; border: 9px solid #dcdcdc; background-color: #19191b; padding: 18px 14px 20px; position: relative; z-index: 5; }
    .board-inner-title { margin-bottom: 16px; display: flex; align-items: center; }
    .leaderboard-grid { display: grid; grid-template-columns: 32px 1fr 46px 62px 66px; align-items: center; column-gap: 4px; }
    .table-header { padding: 0 12px 8px; font-size: 10px; font-weight: 700; color: #ffffff; white-space: nowrap; }
    .col-rank { text-align: center; } .col-user { text-align: left; padding-left: 4px; } .col-health { text-align: center; } .col-skor { text-align: center; } .col-waktu { text-align: right; }
    .rank-list { display: flex; flex-direction: column; gap: 10px; }
    .rank-item { background-color: #27272a; border-radius: 12px; padding: 12px; }
    .rank-num { font-size: 13px; font-weight: 800; color: #ffffff; text-align: center; }
    .rank-1 .rank-num { color: #f6c624; } .rank-2 .rank-num { color: #b5b5b5; } .rank-3 .rank-num { color: #b83b2e; }
    .username { font-size: 13px; font-weight: 600; color: #ffffff; padding-left: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .health-cell { display: flex; align-items: center; justify-content: center; gap: 3px; }
    .health-num { font-size: 13px; font-weight: 700; color: #ffffff; }
    .health-icon { width: 14px; height: 21px; object-fit: contain; image-rendering: pixelated; display: block; }
    .score { font-size: 15px; font-weight: 800; color: #ffffff; text-align: center; }
    .total-time { font-size: 13px; font-weight: 800; color: #5ce619; text-align: right; white-space: nowrap; }
    .rank-current { margin-top: 18px; background-color: #2ca0f5; border-radius: 14px; padding: 13px 12px; }
    .rank-current .total-time { color: #0b192c; }
    .btn-sky { margin-top: 16px; width: 100%; background-color: #6eb5e5; border: none; border-radius: 12px; padding: 14px; font-family: inherit; font-size: 14px; font-weight: 800; color: #18181b; text-align: center; text-decoration: none; display: block; }
    .btn-secondary { margin-top: 10px; width: 100%; background-color: #27272a; border: 1px solid #3f3f46; border-radius: 12px; padding: 13px; font-family: inherit; font-size: 13px; font-weight: 700; color: #e4e4e7; text-align: center; text-decoration: none; display: block; }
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

  <nav class="navbar">
    <div class="navbar-inner">
      <a href="{{ route('home') }}" class="nav-brand" aria-label="CODON CRAFT">
        <svg class="svg-text" width="166" height="22" viewBox="0 0 166 22"><g class="rubik-nav"><text x="0" y="17">CODON  CRAFT</text></g></svg>
      </a>
      <button type="button" id="menuToggle" class="hamburger-btn" aria-label="Buka Menu"><span></span><span></span><span></span></button>
      <div id="mobileMenu" class="mobile-menu">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('leaderboard') }}" class="active">Leaderboard</a>
        <a href="{{ route('feedback.form') }}">Pesan &amp; Kesan</a>
      </div>
    </div>
  </nav>

  <main class="phone-screen">
    <header class="title-wrapper" aria-label="LEADER BOARD">
      <svg class="svg-title-line" width="268" height="52" viewBox="0 0 268 52">
        <g class="rubik-3d-lg">
          <text x="18" y="42" text-anchor="middle" transform="rotate(-5 18 28)">L</text>
          <text x="61" y="40" text-anchor="middle" transform="rotate(2 61 28)">E</text>
          <text x="108" y="42" text-anchor="middle" transform="rotate(-3 108 28)">A</text>
          <text x="157" y="41" text-anchor="middle" transform="rotate(3 157 28)">D</text>
          <text x="204" y="42" text-anchor="middle" transform="rotate(-4 204 28)">E</text>
          <text x="249" y="41" text-anchor="middle" transform="rotate(4 249 28)">R</text>
        </g>
      </svg>
      <svg class="svg-title-line" width="234" height="52" viewBox="0 0 234 52">
        <g class="rubik-3d-lg">
          <text x="22" y="40" text-anchor="middle" transform="rotate(2 22 28)">B</text>
          <text x="70" y="42" text-anchor="middle" transform="rotate(-4 70 28)">O</text>
          <text x="120" y="41" text-anchor="middle" transform="rotate(-4 120 28)">A</text>
          <text x="169" y="41" text-anchor="middle" transform="rotate(3 169 28)">R</text>
          <text x="215" y="41" text-anchor="middle" transform="rotate(-3 215 28)">D</text>
        </g>
      </svg>
    </header>

    <section class="board-wrapper">
      <svg class="mascot" viewBox="0 0 100 64" fill="none" xmlns="http://www.w3.org/2000/svg">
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
        <div class="board-inner-title" aria-label="LEADERBOARD">
          <svg class="svg-title-line" width="228" height="26" viewBox="0 0 228 26">
            <g class="rubik-3d-sm">
              <text x="9" y="20" text-anchor="middle" transform="rotate(-5 9 14)">L</text>
              <text x="28" y="19" text-anchor="middle" transform="rotate(2 28 14)">E</text>
              <text x="49" y="20" text-anchor="middle" transform="rotate(-3 49 14)">A</text>
              <text x="71" y="19.5" text-anchor="middle" transform="rotate(3 71 14)">D</text>
              <text x="92" y="20" text-anchor="middle" transform="rotate(-4 92 14)">E</text>
              <text x="112" y="19.5" text-anchor="middle" transform="rotate(4 112 14)">R</text>
              <text x="133" y="19" text-anchor="middle" transform="rotate(2 133 14)">B</text>
              <text x="155" y="20" text-anchor="middle" transform="rotate(-4 155 14)">O</text>
              <text x="177" y="19.5" text-anchor="middle" transform="rotate(-4 177 14)">A</text>
              <text x="199" y="19.5" text-anchor="middle" transform="rotate(3 199 14)">R</text>
              <text x="219" y="19.5" text-anchor="middle" transform="rotate(-3 219 14)">D</text>
            </g>
          </svg>
        </div>

        <div class="table-header leaderboard-grid">
          <span class="col-rank">Rank</span><span class="col-user">Username</span><span class="col-health">Health</span><span class="col-skor">Skor</span><span class="col-waktu">Total waktu</span>
        </div>

        <div class="rank-list">
          @forelse($allRanks as $player)
            <div class="rank-item {{ $player['rank'] <= 3 ? 'rank-' . $player['rank'] : '' }} leaderboard-grid">
              <span class="rank-num">{{ $player['rank'] }}</span>
              <span class="username">{{ $player['username'] }}</span>
              <div class="health-cell">
                <span class="health-num">{{ $player['health'] }}</span>
                <img src="{{ asset('images/dna-full-3.png') }}" alt="Health DNA" class="health-icon" />
              </div>
              <span class="score">{{ number_format($player['score'], 0, ',', '.') }}</span>
              <span class="total-time">{{ $player['formatted_time'] }}</span>
            </div>
          @empty
            <div class="rank-item" style="text-align: center; font-size: 12px; color: #a1a1aa;">Belum ada pemain yang menyelesaikan 5 stage.</div>
          @endforelse
        </div>

        @if($highlightedPlayer)
          <div class="rank-current leaderboard-grid">
            <span class="rank-num">{{ $highlightedPlayer['rank'] }}</span>
            <span class="username">{{ $highlightedPlayer['username'] }}</span>
            <div class="health-cell">
              <span class="health-num">{{ $highlightedPlayer['health'] }}</span>
              <img src="{{ asset('images/dna-full-3.png') }}" alt="Health DNA" class="health-icon" />
            </div>
            <span class="score">{{ number_format($highlightedPlayer['score'], 0, ',', '.') }}</span>
            <span class="total-time">{{ $highlightedPlayer['formatted_time'] }}</span>
          </div>
        @endif

        <a href="{{ route('feedback.form') }}" class="btn-sky">Beri Pesan &amp; Kesan</a>
        <a href="{{ route('home') }}" class="btn-secondary">Kembali ke Beranda</a>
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