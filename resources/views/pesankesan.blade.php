<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pesan & Kesan - Codon Craft</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Rubik+One&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      min-height: 100vh; display: flex; flex-direction: column; align-items: center; background-color: #070709;
      background-image: url("{{ asset('images/Texturelabs_Sky_168M 1.png') }}");
      background-size: 420px auto; background-position: top center; background-repeat: repeat; background-attachment: fixed;
      font-family: 'Plus Jakarta Sans', sans-serif; color: #ffffff;
    }
    .svg-text { overflow: visible; display: block; }
    .rubik-nav { font-family: 'Rubik One', sans-serif; font-size: 16px; fill: #8ECBF2; filter: url(#inner-shadow-sm); }
    .rubik-3d-lg { font-family: 'Rubik One', sans-serif; font-size: 44px; fill: #8ECBF2; filter: url(#inner-shadow-lg); }
    .rubik-3d-amp { font-family: 'Rubik One', sans-serif; font-size: 26px; fill: #8ECBF2; filter: url(#inner-shadow-sm); }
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
    .alert-banner { width: 100%; background-color: #1d3142; border: 1px solid #6eb5e5; color: #e0f2fe; border-radius: 12px; padding: 12px 14px; font-size: 12.5px; font-weight: 600; margin-bottom: 18px; }
    .title-wrapper { display: flex; flex-direction: column; align-items: center; margin-bottom: 42px; user-select: none; }
    .svg-title-line { overflow: visible; display: block; }
    .board-wrapper { width: 100%; position: relative; margin-bottom: 34px; }
    .mascot { position: absolute; top: -42px; left: 4px; width: 84px; height: 54px; z-index: 10; pointer-events: none; }
    .board-frame { width: 100%; border: 9px solid #dcdcdc; background-color: #19191b; padding: 18px 16px 20px; position: relative; z-index: 5; }
    .board-inner-title { margin-bottom: 14px; display: flex; align-items: center; }
    .section-label { display: block; font-size: 13px; font-weight: 700; color: #ffffff; margin-bottom: 10px; }
    .text-input-box { width: 100%; background-color: #27272a; border: 1px solid #48484d; border-radius: 11px; padding: 11px 12px; margin-bottom: 14px; font-family: inherit; font-size: 12.5px; color: #ffffff; outline: none; }
    .text-input-box:focus { border-color: #6eb5e5; }
    .rating-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 8px; }
    .rating-card {
      background-color: #27272a; border: 1.5px solid transparent; border-radius: 12px; padding: 14px 8px 11px;
      display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; cursor: pointer; font-family: inherit;
    }
    .rating-icon { width: 44px; height: 44px; object-fit: contain; display: block; }
    .rating-text { font-size: 12px; font-weight: 700; color: #ffffff; }
    .rating-card.active { background-color: #1d3142; border-color: #6eb5e5; }
    .rating-card.active .rating-text { color: #6eb5e5; }
    .rating-warning { display: none; font-size: 11.5px; font-weight: 600; color: #f87171; margin-bottom: 10px; }
    .rating-warning.show { display: block; }
    .tags-group { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; margin-bottom: 16px; }
    .tag-pill {
      background-color: #27272a; border: 1px solid #48484d; border-radius: 999px; padding: 8px 17px;
      font-family: inherit; font-size: 12px; font-weight: 600; color: #e4e4e7; cursor: pointer;
    }
    .tag-pill.active { background-color: #6eb5e5; border-color: #6eb5e5; color: #18181b; font-weight: 700; }
    .textarea-box { position: relative; background-color: #27272a; border: 1px solid #48484d; border-radius: 12px; padding: 12px 14px 26px; margin-bottom: 16px; }
    .feedback-input { width: 100%; height: 76px; background: transparent; border: none; outline: none; resize: none; font-family: inherit; font-size: 12.5px; font-weight: 500; color: #ffffff; line-height: 1.45; }
    .char-counter { position: absolute; right: 12px; bottom: 8px; font-size: 11px; font-weight: 600; color: #8e8e93; }
    .btn-submit { width: 100%; background-color: #6eb5e5; border: none; border-radius: 12px; padding: 14px; font-family: inherit; font-size: 14px; font-weight: 800; color: #18181b; cursor: pointer; }
    .btn-skip { display: block; margin: 14px auto 0; text-align: center; text-decoration: none; font-size: 12.5px; font-weight: 600; color: #d4d4d8; }

    /* Ulasan Pemain List */
    .reviews-section { width: 100%; }
    .reviews-heading { margin-bottom: 14px; }
    .reviews-sub { font-size: 12px; color: #9ca3af; margin-top: 3px; }
    .testimonials-list { display: flex; flex-direction: column; gap: 12px; }
    .testi-card { background-color: rgba(31, 31, 35, 0.94); border: 1px solid #323238; border-radius: 14px; padding: 15px 16px; }
    .testi-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
    .testi-user { display: flex; align-items: center; gap: 10px; }
    .testi-avatar { width: 32px; height: 32px; border-radius: 50%; background-color: #df8ab7; color: #18181b; font-size: 13px; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0; text-transform: uppercase; }
    .testi-name { font-size: 13.5px; font-weight: 700; color: #ffffff; }
    .testi-badge { font-size: 12px; font-weight: 700; }
    .badge-seru { color: #6eb5e5; } .badge-biasa { color: #e4e4e7; } .badge-kurang { color: #f87171; }
    .testi-tags { display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 8px; }
    .testi-tag-chip { background-color: #27272a; color: #a1a1aa; font-size: 10px; font-weight: 600; padding: 3px 9px; border-radius: 999px; }
    .testi-body { font-size: 12.5px; font-weight: 400; color: #d4d4d8; line-height: 1.5; }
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
        <a href="{{ route('leaderboard') }}">Leaderboard</a>
        <a href="{{ route('feedback.form') }}" class="active">Pesan &amp; Kesan</a>
      </div>
    </div>
  </nav>

  <main class="phone-screen">
    @if(session('success'))
      <div class="alert-banner">{{ session('success') }}</div>
    @endif

    <header class="title-wrapper" aria-label="PESAN & KESAN">
      <svg class="svg-title-line" width="234" height="44" viewBox="0 0 234 44">
        <g class="rubik-3d-lg">
          <text x="22" y="38" text-anchor="middle" transform="rotate(-4 22 24)">P</text>
          <text x="69" y="37" text-anchor="middle" transform="rotate(2 69 24)">E</text>
          <text x="116" y="38" text-anchor="middle" transform="rotate(-3 116 24)">S</text>
          <text x="164" y="38" text-anchor="middle" transform="rotate(3 164 24)">A</text>
          <text x="213" y="37" text-anchor="middle" transform="rotate(-3 213 24)">N</text>
        </g>
      </svg>
      <svg class="svg-title-line" width="40" height="26" viewBox="0 0 40 26"><g class="rubik-3d-amp"><text x="20" y="22" text-anchor="middle" transform="rotate(-3 20 14)">&amp;</text></g></svg>
      <svg class="svg-title-line" width="238" height="46" viewBox="0 0 238 46">
        <g class="rubik-3d-lg">
          <text x="22" y="38" text-anchor="middle" transform="rotate(2 22 24)">K</text>
          <text x="70" y="39" text-anchor="middle" transform="rotate(-3 70 24)">E</text>
          <text x="117" y="38" text-anchor="middle" transform="rotate(3 117 24)">S</text>
          <text x="166" y="39" text-anchor="middle" transform="rotate(-3 166 24)">A</text>
          <text x="215" y="38" text-anchor="middle" transform="rotate(3 215 24)">N</text>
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
        <div class="board-inner-title" aria-label="BERI KESANMU">
          <svg class="svg-title-line" width="248" height="24" viewBox="0 0 248 24">
            <g class="rubik-3d-sm">
              <text x="9" y="19" text-anchor="middle">B</text><text x="29" y="19" text-anchor="middle">E</text><text x="49" y="19" text-anchor="middle">R</text><text x="66" y="19" text-anchor="middle">I</text>
              <text x="97" y="19" text-anchor="middle">K</text><text x="118" y="19" text-anchor="middle">E</text><text x="138" y="19" text-anchor="middle">S</text><text x="159" y="19" text-anchor="middle">A</text><text x="181" y="19" text-anchor="middle">N</text><text x="206" y="19" text-anchor="middle">M</text><text x="230" y="19" text-anchor="middle">U</text>
            </g>
          </svg>
        </div>

        <form action="{{ route('feedback.store') }}" method="POST" id="feedbackForm">
          @csrf
          <input type="hidden" name="rating" id="ratingInput" value="">
          <input type="hidden" name="liked_tags" id="likedTagsInput" value="">
          <input type="hidden" name="redirect_to" value="thankyou">

          <label for="senderName" class="section-label">Nama / Username</label>
          <input type="text" id="senderName" name="name" class="text-input-box" maxlength="50" required placeholder="Masukkan namamu..." />

          <label class="section-label">Gimana permainannya?</label>
          <div class="rating-grid" role="radiogroup">
            <button type="button" class="rating-card" data-rating="Kurang">
              <img src="{{ asset('images/Group.png') }}" alt="Kurang" class="rating-icon" />
              <span class="rating-text">Kurang</span>
            </button>
            <button type="button" class="rating-card" data-rating="Biasa">
              <img src="{{ asset('images/Group (1).png') }}" alt="Biasa" class="rating-icon" />
              <span class="rating-text">Biasa</span>
            </button>
            <button type="button" class="rating-card" data-rating="Seru!">
              <img src="{{ asset('images/Group (2).png') }}" alt="Seru!" class="rating-icon" />
              <span class="rating-text">Seru!</span>
            </button>
          </div>
          <p id="ratingWarning" class="rating-warning">Pilih salah satu ekspresi di atas dulu ya!</p>

          <label class="section-label" style="margin-top: 8px;">Apa yang kamu suka?</label>
          <div class="tags-group" role="group">
            <button type="button" class="tag-pill" data-tag="Cerita">Cerita</button>
            <button type="button" class="tag-pill" data-tag="Visual">Visual</button>
            <button type="button" class="tag-pill" data-tag="Musik">Musik</button>
            <button type="button" class="tag-pill" data-tag="Gameplay">Gameplay</button>
            <button type="button" class="tag-pill" data-tag="Tingkat kesulitan">Tingkat kesulitan</button>
          </div>

          <label for="devMessage" class="section-label">Pesan untuk developer</label>
          <div class="textarea-box">
            <textarea id="devMessage" name="message" class="feedback-input" maxlength="300" required placeholder="Tulis pesan atau saranmu di sini..."></textarea>
            <span id="charCounter" class="char-counter">0/300</span>
          </div>

          <button type="submit" class="btn-submit">Kirim Pesan</button>
          <a href="{{ route('leaderboard') }}" class="btn-skip">Lewati ke Leaderboard</a>
        </form>
      </div>
    </section>

    <section id="testimonialsList" class="reviews-section" aria-label="Ulasan Pemain">
      <div class="reviews-heading">
        <svg class="svg-title-line" width="235" height="24" viewBox="0 0 235 24">
          <g class="rubik-3d-sm"><text x="0" y="19">ULASAN  PEMAIN</text></g>
        </svg>
        <p class="reviews-sub">Kata mereka yang sudah mencoba Codon Craft</p>
      </div>

      <div class="testimonials-list">
        @forelse($feedbacks as $item)
          @php $badgeClass = $item->rating === 'Seru!' ? 'badge-seru' : ($item->rating === 'Kurang' ? 'badge-kurang' : 'badge-biasa'); @endphp
          <article class="testi-card">
            <div class="testi-header">
              <div class="testi-user">
                <div class="testi-avatar">{{ mb_substr($item->name, 0, 1) }}</div>
                <span class="testi-name">{{ $item->name }}</span>
              </div>
              <span class="testi-badge {{ $badgeClass }}">{{ $item->rating }}</span>
            </div>
            @if(!empty($item->liked_tags))
              <div class="testi-tags">
                @foreach($item->liked_tags as $tag)
                  <span class="testi-tag-chip">{{ $tag }}</span>
                @endforeach
              </div>
            @endif
            <p class="testi-body">{{ $item->message }}</p>
          </article>
        @empty
          <article class="testi-card" style="text-align: center; color: #9ca3af; font-size: 12.5px;">Belum ada pesan &amp; kesan. Jadilah yang pertama mengirim masukan di atas!</article>
        @endforelse
      </div>
    </section>
  </main>

  <script>
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    menuToggle.addEventListener('click', (e) => { e.stopPropagation(); mobileMenu.classList.toggle('open'); });
    document.addEventListener('click', (e) => { if (!mobileMenu.contains(e.target) && !menuToggle.contains(e.target)) mobileMenu.classList.remove('open'); });

    const ratingCards = document.querySelectorAll('.rating-card');
    const ratingInput = document.getElementById('ratingInput');
    const ratingWarning = document.getElementById('ratingWarning');
    ratingCards.forEach(card => {
      card.addEventListener('click', () => {
        ratingCards.forEach(c => c.classList.remove('active'));
        card.classList.add('active');
        ratingInput.value = card.dataset.rating;
        ratingWarning.classList.remove('show');
      });
    });

    const tagPills = document.querySelectorAll('.tag-pill');
    const likedTagsInput = document.getElementById('likedTagsInput');
    tagPills.forEach(pill => {
      pill.addEventListener('click', () => {
        pill.classList.toggle('active');
        likedTagsInput.value = Array.from(document.querySelectorAll('.tag-pill.active')).map(el => el.dataset.tag).join(',');
      });
    });

    const devMessage = document.getElementById('devMessage');
    const charCounter = document.getElementById('charCounter');
    devMessage.addEventListener('input', () => { charCounter.textContent = `${devMessage.value.length}/300`; });

    document.getElementById('feedbackForm').addEventListener('submit', (e) => {
      if (!ratingInput.value) { e.preventDefault(); ratingWarning.classList.add('show'); }
    });
  </script>
</body>
</html>