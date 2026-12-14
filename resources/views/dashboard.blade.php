<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard - Codon Craft</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Rubik+One&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body {
      max-width: 100%;
      overflow-x: hidden;
      scroll-behavior: smooth;
    }
    body {
      min-height: 100vh;
      background-color: #070709;
      background-image: url("{{ asset('images/Texturelabs_Sky_168M 1.png') }}");
      background-size: 420px auto;
      background-position: top center;
      background-repeat: repeat;
      background-attachment: fixed;
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: #ffffff;
    }

    /* SVG 3D Rubik One Typography (Responsive) */
    .svg-text {
      overflow: visible;
      display: block;
      max-width: 100%;
      height: auto;
    }
    .rubik-nav { font-family: 'Rubik One', sans-serif; font-size: 16px; fill: #8ECBF2; filter: url(#inner-shadow-sm); }
    .rubik-header { font-family: 'Rubik One', sans-serif; font-size: 30px; fill: #8ECBF2; filter: url(#inner-shadow-md); }
    .rubik-board { font-family: 'Rubik One', sans-serif; font-size: 21px; fill: #8ECBF2; filter: url(#inner-shadow-sm); }

    /* Sticky Navbar */
    .navbar {
      width: 100%;
      position: sticky;
      top: 0;
      z-index: 50;
      background: rgba(12, 12, 15, 0.92);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .navbar-inner {
      max-width: 1120px;
      margin: 0 auto;
      padding: 13px 20px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }
    .brand-group { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .nav-brand { text-decoration: none; display: inline-flex; align-items: center; }
    .admin-pill {
      background-color: #1d3142;
      border: 1px solid #6eb5e5;
      color: #8ECBF2;
      font-size: 10.5px;
      font-weight: 800;
      letter-spacing: 0.6px;
      padding: 3px 9px;
      border-radius: 999px;
      text-transform: uppercase;
    }

    .nav-controls { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .refresh-toggle {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background-color: #1c1c20;
      border: 1px solid #38383f;
      border-radius: 10px;
      padding: 8px 12px;
      font-size: 12px;
      font-weight: 600;
      color: #e4e4e7;
      cursor: pointer;
      user-select: none;
    }
    .refresh-toggle input { accent-color: #5ce619; cursor: pointer; }
    .live-dot { width: 8px; height: 8px; border-radius: 50%; background-color: #71717a; display: inline-block; }
    .live-dot.active { background-color: #5ce619; box-shadow: 0 0 8px #5ce619; }

    .btn-nav-sky {
      background-color: #6eb5e5;
      color: #111113;
      border: none;
      border-radius: 10px;
      padding: 8px 14px;
      font-family: inherit;
      font-size: 12px;
      font-weight: 800;
      text-decoration: none;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
    }
    .btn-nav-dark {
      background-color: #1c1c20;
      color: #e4e4e7;
      border: 1px solid #3f3f46;
      border-radius: 10px;
      padding: 8px 14px;
      font-family: inherit;
      font-size: 12px;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .btn-nav-danger {
      background-color: rgba(239, 68, 68, 0.14);
      color: #f87171;
      border: 1px solid rgba(239, 68, 68, 0.35);
      border-radius: 10px;
      padding: 8px 14px;
      font-family: inherit;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
    }

    /* Main Layout */
    .dashboard-container {
      width: 100%;
      max-width: 1120px;
      margin: 0 auto;
      padding: 28px 20px 52px;
      display: flex;
      flex-direction: column;
      gap: 32px;
    }

    .alert-banner {
      background-color: #1d3142;
      border: 1px solid #6eb5e5;
      color: #e0f2fe;
      border-radius: 12px;
      padding: 12px 16px;
      font-size: 13px;
      font-weight: 600;
    }

    .page-header {
      display: flex;
      flex-direction: column;
      gap: 6px;
      min-width: 0;
    }
    .page-subtitle {
      font-size: 13px;
      color: #a1a1aa;
      font-weight: 500;
      line-height: 1.45;
    }

    /* 4 Stat Cards */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 14px;
    }
    .stat-box {
      border: 5px solid #dcdcdc;
      background-color: #19191b;
      padding: 16px 16px 14px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 10px;
      min-width: 0;
    }
    .stat-label {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.7px;
      text-transform: uppercase;
      color: #a1a1aa;
    }
    .stat-bottom {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 8px;
      flex-wrap: wrap;
    }
    .stat-value {
      font-size: 28px;
      font-weight: 800;
      line-height: 1;
      color: #ffffff;
    }
    .stat-value.sky { color: #6eb5e5; }
    .stat-value.green { color: #5ce619; }
    .stat-value.pink { color: #df8ab7; }
    .stat-tag {
      font-size: 10.5px;
      font-weight: 700;
      padding: 3px 8px;
      border-radius: 6px;
      background-color: #27272a;
      color: #d4d4d8;
    }

    /* Framed Board Containers */
    .board-wrapper {
      position: relative;
      min-width: 0;
      width: 100%;
    }
    .mascot-peek {
      position: absolute;
      top: -40px;
      left: 8px;
      width: 82px;
      height: 52px;
      z-index: 10;
      pointer-events: none;
    }
    .framed-box {
      width: 100%;
      border: 8px solid #dcdcdc;
      background-color: #19191b;
      padding: 20px 16px;
      position: relative;
      z-index: 5;
      min-width: 0;
    }
    .board-top {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 16px;
    }
    .board-title-box {
      min-width: 0;
      flex: 1 1 220px;
    }
    .board-desc {
      font-size: 12px;
      color: #9ca3af;
      margin-top: 4px;
      line-height: 1.4;
    }
    .board-badge {
      background-color: #27272a;
      border: 1px solid #3f3f46;
      color: #8ECBF2;
      font-size: 11px;
      font-weight: 700;
      padding: 5px 10px;
      border-radius: 8px;
      white-space: nowrap;
    }

    /* Two Column Main Section */
    .main-grid {
      display: grid;
      grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
      gap: 24px;
      align-items: start;
      margin-top: 14px;
    }

    /* Leaderboard Table */
    .lb-grid {
      display: grid;
      grid-template-columns: 44px minmax(0, 1fr) 112px 58px 74px;
      align-items: center;
      column-gap: 8px;
    }
    .lb-header {
      padding: 0 12px 10px;
      font-size: 11px;
      font-weight: 700;
      color: #ffffff;
    }
    .lb-list { display: flex; flex-direction: column; gap: 9px; }
    .lb-row {
      background-color: #27272a;
      border-radius: 11px;
      padding: 11px 12px;
    }
    .lb-row.rank-1 { border: 1px solid rgba(246, 198, 36, 0.45); }
    .rank-num { font-size: 13px; font-weight: 800; text-align: center; color: #ffffff; }
    .rank-1 .rank-num { color: #f6c624; }
    .rank-2 .rank-num { color: #b5b5b5; }
    .rank-3 .rank-num { color: #c94a38; }
    .lb-user {
      font-size: 13px;
      font-weight: 700;
      color: #ffffff;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      min-width: 0;
    }
    .dna-hearts {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 4px;
    }
    .dna-icon {
      width: 13px;
      height: 20px;
      object-fit: contain;
      image-rendering: pixelated;
      flex-shrink: 0;
    }
    .dna-icon.lost {
      opacity: 0.22;
      filter: grayscale(1);
    }
    .wrong-pill {
      display: inline-block;
      text-align: center;
      font-size: 11.5px;
      font-weight: 700;
      padding: 3px 8px;
      border-radius: 7px;
      background-color: #19191b;
      color: #d4d4d8;
    }
    .wrong-pill.zero { color: #5ce619; }
    .lb-time {
      font-size: 12.5px;
      font-weight: 800;
      color: #5ce619;
      text-align: right;
      white-space: nowrap;
    }

    /* Live Player Activity */
    .activity-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
      max-height: 540px;
      overflow-y: auto;
      padding-right: 2px;
    }
    .activity-card {
      background-color: #27272a;
      border-radius: 11px;
      padding: 13px 14px;
      display: flex;
      flex-direction: column;
      gap: 9px;
    }
    .act-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      flex-wrap: wrap;
    }
    .act-user-wrap { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; min-width: 0; }
    .act-username { font-size: 13px; font-weight: 700; color: #ffffff; word-break: break-word; }
    .stage-badge {
      font-size: 10px;
      font-weight: 800;
      padding: 2px 8px;
      border-radius: 6px;
      text-transform: uppercase;
    }
    .stage-clear { background-color: rgba(92, 230, 25, 0.14); color: #5ce619; border: 1px solid rgba(92, 230, 25, 0.35); }
    .stage-prog { background-color: rgba(110, 181, 229, 0.16); color: #6eb5e5; border: 1px solid rgba(110, 181, 229, 0.35); }
    .stage-new { background-color: #19191b; color: #a1a1aa; }
    .act-ago { font-size: 11px; color: #9ca3af; }

    .segments-bar {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 5px;
    }
    .segment {
      height: 6px;
      border-radius: 999px;
      background-color: #18181b;
    }
    .segment.done { background-color: #6eb5e5; }
    .segment.done.full { background-color: #5ce619; }

    .act-bottom {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      font-size: 11.5px;
      color: #a1a1aa;
    }
    .act-stage-label {
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      min-width: 0;
    }
    .act-metrics { display: flex; align-items: center; gap: 10px; font-weight: 700; color: #ffffff; flex-shrink: 0; }
    .act-health { display: inline-flex; align-items: center; gap: 4px; }

    /* Feedback CRUD Section */
    .feedback-list { display: flex; flex-direction: column; gap: 12px; }
    .fb-card {
      background-color: #27272a;
      border: 1px solid #38383f;
      border-radius: 12px;
      padding: 15px 16px;
    }
    .fb-main {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 14px;
    }
    .fb-left { flex: 1; min-width: 0; }
    .fb-user-row {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 8px;
      flex-wrap: wrap;
    }
    .fb-avatar {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background-color: #df8ab7;
      color: #18181b;
      font-size: 12.5px;
      font-weight: 800;
      display: flex;
      align-items: center;
      justify-content: center;
      text-transform: uppercase;
      flex-shrink: 0;
    }
    .fb-name { font-size: 13.5px; font-weight: 700; color: #ffffff; }
    .fb-rating { font-size: 12px; font-weight: 700; }
    .rating-seru { color: #6eb5e5; }
    .rating-biasa { color: #e4e4e7; }
    .rating-kurang { color: #f87171; }
    .fb-time { font-size: 11px; color: #9ca3af; }
    .fb-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 8px; }
    .fb-chip {
      background-color: #19191b;
      color: #d4d4d8;
      font-size: 10.5px;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 999px;
    }
    .fb-msg { font-size: 13px; color: #e4e4e7; line-height: 1.5; word-break: break-word; }

    .fb-actions { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
    .btn-mini-edit {
      background-color: #19191b;
      color: #6eb5e5;
      border: 1px solid #48484d;
      border-radius: 9px;
      padding: 7px 13px;
      font-family: inherit;
      font-size: 11.5px;
      font-weight: 700;
      cursor: pointer;
    }
    .btn-mini-del {
      background-color: rgba(239, 68, 68, 0.14);
      color: #f87171;
      border: 1px solid rgba(239, 68, 68, 0.35);
      border-radius: 9px;
      padding: 7px 13px;
      font-family: inherit;
      font-size: 11.5px;
      font-weight: 700;
      cursor: pointer;
    }

    /* Inline Edit Form */
    .edit-drawer {
      display: none;
      margin-top: 14px;
      padding-top: 14px;
      border-top: 1px dashed #48484d;
    }
    .edit-drawer.open { display: block; }
    .edit-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }
    .edit-full { grid-column: 1 / -1; }
    .field-label { display: block; font-size: 11.5px; font-weight: 700; color: #d4d4d8; margin-bottom: 6px; }
    .field-input, .field-select, .field-textarea {
      width: 100%;
      background-color: #19191b;
      border: 1px solid #48484d;
      border-radius: 10px;
      padding: 10px 12px;
      font-family: inherit;
      font-size: 12.5px;
      color: #ffffff;
      outline: none;
    }
    .field-input:focus, .field-select:focus, .field-textarea:focus { border-color: #6eb5e5; }
    .edit-footer { display: flex; justify-content: flex-end; gap: 8px; margin-top: 10px; }

    /* Curriculum 5 Stages */
    .stages-grid {
      display: grid;
      grid-template-columns: repeat(5, minmax(0, 1fr));
      gap: 12px;
    }
    .stage-card {
      background-color: #27272a;
      border-radius: 11px;
      padding: 14px;
      display: flex;
      flex-direction: column;
      gap: 6px;
      min-width: 0;
    }
    .stage-card-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 6px;
    }
    .stage-num { font-size: 11px; font-weight: 800; color: #6eb5e5; }
    .stage-zone {
      font-size: 10px;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 6px;
      background-color: #19191b;
      color: #a1a1aa;
    }
    .stage-name { font-size: 13px; font-weight: 700; color: #ffffff; line-height: 1.35; }
    .stage-desc { font-size: 11.5px; color: #a1a1aa; line-height: 1.45; }

    .empty-state {
      background-color: #27272a;
      border-radius: 11px;
      padding: 24px 16px;
      text-align: center;
      font-size: 12.5px;
      color: #9ca3af;
    }

    @media (max-width: 960px) {
      .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .main-grid { grid-template-columns: minmax(0, 1fr); }
      .stages-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 600px) {
      .navbar-inner { padding: 10px 14px; gap: 8px; }
      .nav-controls { width: 100%; justify-content: space-between; gap: 6px; }
      .refresh-toggle { padding: 7px 10px; font-size: 11px; }
      .btn-nav-sky, .btn-nav-dark, .btn-nav-danger { padding: 7px 10px; font-size: 11px; }

      .dashboard-container { padding: 20px 12px 44px; gap: 24px; }
      .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
      .stat-box { border-width: 4px; padding: 12px 12px 10px; gap: 6px; }
      .stat-label { font-size: 10px; }
      .stat-value { font-size: 22px; }

      .mascot-peek { width: 68px; height: 44px; top: -33px; left: 4px; }
      .framed-box { border-width: 5px; padding: 16px 10px; }

      /* Compact Mobile Leaderboard Table (Fits 360px+ without zoom out) */
      .lb-grid {
        grid-template-columns: 24px minmax(0, 1fr) 62px 36px 50px;
        column-gap: 4px;
      }
      .lb-header { padding: 0 8px 8px; font-size: 10px; }
      .lb-row { padding: 10px 8px; border-radius: 10px; }
      .rank-num { font-size: 12px; }
      .lb-user { font-size: 12px; }
      .dna-hearts { gap: 2px; }
      .dna-icon { width: 9px; height: 14px; }
      .wrong-pill { font-size: 10.5px; padding: 2px 5px; }
      .lb-time { font-size: 11.5px; }

      .stages-grid { grid-template-columns: minmax(0, 1fr); }
      .edit-grid { grid-template-columns: minmax(0, 1fr); }
      .fb-main { flex-direction: column; gap: 10px; }
      .fb-actions { width: 100%; justify-content: flex-end; }
    }
  </style>
</head>
<body>
  <!-- SVG Inner Shadow Filters -->
  <svg width="0" height="0" style="position: absolute;" aria-hidden="true">
    <defs>
      <filter id="inner-shadow-md" x="-10%" y="-10%" width="120%" height="120%" color-interpolation-filters="sRGB">
        <feComponentTransfer in="SourceAlpha" result="inverse"><feFuncA type="table" tableValues="1 0"/></feComponentTransfer>
        <feOffset dx="1.2" dy="3" in="inverse" result="shifted"/>
        <feGaussianBlur stdDeviation="1" in="shifted" result="blurred"/>
        <feFlood flood-color="#224B6B" flood-opacity="0.98" result="shadow-color"/>
        <feComposite operator="in" in="shadow-color" in2="blurred" result="raw-shadow"/>
        <feComposite operator="in" in="raw-shadow" in2="SourceAlpha" result="clipped-shadow"/>
        <feComposite operator="over" in="clipped-shadow" in2="SourceGraphic"/>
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

  <!-- Navbar -->
  <header class="navbar">
    <div class="navbar-inner">
      <div class="brand-group">
        <a href="{{ route('home') }}" class="nav-brand" aria-label="CODON CRAFT">
          <svg class="svg-text" width="166" height="22" viewBox="0 0 166 22"><g class="rubik-nav"><text x="0" y="17">CODON  CRAFT</text></g></svg>
        </a>
        <span class="admin-pill">Admin Monitor</span>
      </div>

      <div class="nav-controls">
        <label class="refresh-toggle">
          <input type="checkbox" id="autoRefreshToggle">
          <span>Auto-Refresh (5d)</span>
          <span id="liveDot" class="live-dot"></span>
        </label>

        <a href="{{ route('dashboard') }}" class="btn-nav-sky">Refresh</a>
        <a href="{{ route('home') }}" class="btn-nav-dark">Beranda</a>

        <form action="{{ route('admin.logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn-nav-danger">Logout</button>
        </form>
      </div>
    </div>
  </header>

  <main class="dashboard-container">
    @if(session('success'))
      <div class="alert-banner">{{ session('success') }}</div>
    @endif

    <!-- Page Title -->
    <div class="page-header">
      <svg class="svg-text" width="335" height="34" viewBox="0 0 335 34" aria-label="ADMIN DASHBOARD">
        <g class="rubik-header">
          <text x="0" y="27">ADMIN  DASHBOARD</text>
        </g>
      </svg>
      <p class="page-subtitle">Pantau live leaderboard, progres telemetry pemain, dan kelola pesan &amp; kesan.</p>
    </div>

    <!-- 4 Summary Stat Cards -->
    <section class="stats-grid">
      <div class="stat-box">
        <span class="stat-label">Total Pemain</span>
        <div class="stat-bottom">
          <span class="stat-value">{{ $stats['total_players'] }}</span>
          <span class="stat-tag">Terdaftar</span>
        </div>
      </div>

      <div class="stat-box">
        <span class="stat-label">Tamat Stage 5</span>
        <div class="stat-bottom">
          <span class="stat-value green">{{ $stats['total_finishers'] }}</span>
          <span class="stat-tag">Finishers</span>
        </div>
      </div>

      <div class="stat-box">
        <span class="stat-label">Rata-Rata Akurasi</span>
        <div class="stat-bottom">
          <span class="stat-value sky">{{ $stats['avg_accuracy'] }}%</span>
          <span class="stat-tag">Semua Stage</span>
        </div>
      </div>

      <div class="stat-box">
        <span class="stat-label">Rata-Rata Sisa Health</span>
        <div class="stat-bottom">
          <span class="stat-value pink">{{ $stats['avg_health'] }} <span style="font-size: 15px; color: #9ca3af;">/ 5</span></span>
          <span class="stat-tag">Finisher</span>
        </div>
      </div>
    </section>

    <!-- Main Grid: Leaderboard Top 20 & Live Player Progress -->
    <div class="main-grid">
      <!-- Left: Leaderboard Top 20 -->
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

        <div class="framed-box">
          <div class="board-top">
            <div class="board-title-box">
              <svg class="svg-text" width="275" height="25" viewBox="0 0 275 25" aria-label="LEADERBOARD TOP 20">
                <g class="rubik-board"><text x="0" y="19">LEADERBOARD  TOP  20</text></g>
              </svg>
              <p class="board-desc">Urutan berdasarkan sisa health terbanyak &amp; waktu tercepat</p>
            </div>
            <span class="board-badge">Stage 5 Clear</span>
          </div>

          <div class="lb-header lb-grid">
            <span style="text-align: center;">Rank</span>
            <span>Username</span>
            <span style="text-align: center;">Health</span>
            <span style="text-align: center;">Salah</span>
            <span style="text-align: right;">Waktu</span>
          </div>

          <div class="lb-list">
            @forelse ($leaderboard as $index => $row)
              @php
                $rank = $index + 1;
                $minutes = intdiv($row['total_duration'], 60);
                $seconds = $row['total_duration'] % 60;
              @endphp
              <div class="lb-row {{ $rank <= 3 ? 'rank-' . $rank : '' }} lb-grid">
                <span class="rank-num">{{ $rank }}</span>
                <span class="lb-user">{{ $row['username'] }}</span>
                <div class="dna-hearts" title="{{ $row['remaining_health'] }}/5 Health">
                  @for ($h = 1; $h <= 5; $h++)
                    <img
                      src="{{ asset('images/dna-full-3.png') }}"
                      alt="DNA"
                      class="dna-icon {{ $h > $row['remaining_health'] ? 'lost' : '' }}"
                    />
                  @endfor
                </div>
                <div style="text-align: center;">
                  <span class="wrong-pill {{ $row['total_wrong'] === 0 ? 'zero' : '' }}">
                    {{ $row['total_wrong'] }}x
                  </span>
                </div>
                <span class="lb-time">
                  {{ $minutes > 0 ? $minutes . 'm ' . $seconds . 'd' : $seconds . 'd' }}
                </span>
              </div>
            @empty
              <div class="empty-state">Belum ada pemain yang menamatkan Stage 5.</div>
            @endforelse
          </div>
        </div>
      </section>

      <!-- Right: Live Progress Pemain -->
      <section class="board-wrapper">
        <div class="framed-box">
          <div class="board-top">
            <div class="board-title-box">
              <svg class="svg-text" width="215" height="25" viewBox="0 0 215 25" aria-label="LIVE PROGRESS">
                <g class="rubik-board"><text x="0" y="19">LIVE  PROGRESS</text></g>
              </svg>
              <p class="board-desc">Status progres seluruh akun terdaftar</p>
            </div>
            <span class="board-badge">{{ $playerActivities->count() }} Akun</span>
          </div>

          <div class="activity-list">
            @forelse ($playerActivities as $act)
              <div class="activity-card">
                <div class="act-top">
                  <div class="act-user-wrap">
                    <span class="act-username">{{ '@' . $act['username'] }}</span>
                    @if ($act['highest_stage'] === 5)
                      <span class="stage-badge stage-clear">Tamat</span>
                    @elseif ($act['highest_stage'] > 0)
                      <span class="stage-badge stage-prog">Stage {{ $act['highest_stage'] }}/5</span>
                    @else
                      <span class="stage-badge stage-new">Baru Daftar</span>
                    @endif
                  </div>
                  <span class="act-ago">{{ $act['last_active']->diffForHumans() }}</span>
                </div>

                <div class="segments-bar">
                  @for ($s = 1; $s <= 5; $s++)
                    <div class="segment {{ $s <= $act['highest_stage'] ? ($act['highest_stage'] === 5 ? 'done full' : 'done') : '' }}"></div>
                  @endfor
                </div>

                <div class="act-bottom">
                  <span class="act-stage-label">
                    {{ $act['latest_stage_name'] }}
                  </span>
                  <div class="act-metrics">
                    <span class="act-health">
                      <img src="{{ asset('images/dna-full-3.png') }}" alt="DNA" class="dna-icon" style="width: 11px; height: 16px;" />
                      {{ $act['current_health'] }}/5
                    </span>
                    <span style="color: #5ce619;">{{ $act['total_duration'] }}d</span>
                  </div>
                </div>
              </div>
            @empty
              <div class="empty-state">Belum ada pemain yang mendaftar.</div>
            @endforelse
          </div>
        </div>
      </section>
    </div>

    <!-- Admin Feedback Management (CRUD khusus Admin) -->
    @php
      $feedbacks = \App\Models\Feedback::latest()->get();
    @endphp
    <section class="framed-box">
      <div class="board-top">
        <div class="board-title-box">
          <svg class="svg-text" width="315" height="25" viewBox="0 0 315 25" aria-label="KELOLA PESAN & KESAN">
            <g class="rubik-board"><text x="0" y="19">KELOLA  PESAN  &amp;  KESAN</text></g>
          </svg>
          <p class="board-desc">Edit atau hapus masukan pemain yang tampil di halaman beranda</p>
        </div>
        <span class="board-badge">{{ $feedbacks->count() }} Pesan</span>
      </div>

      <div class="feedback-list">
        @forelse ($feedbacks as $item)
          @php
            $ratingClass = $item->rating === 'Seru!' ? 'rating-seru' : ($item->rating === 'Kurang' ? 'rating-kurang' : 'rating-biasa');
          @endphp
          <article class="fb-card">
            <div class="fb-main">
              <div class="fb-left">
                <div class="fb-user-row">
                  <div class="fb-avatar">{{ mb_substr($item->name, 0, 1) }}</div>
                  <span class="fb-name">{{ $item->name }}</span>
                  <span class="fb-rating {{ $ratingClass }}">{{ $item->rating }}</span>
                  <span class="fb-time">&bull; {{ $item->created_at->diffForHumans() }}</span>
                </div>

                @if(!empty($item->liked_tags))
                  <div class="fb-tags">
                    @foreach($item->liked_tags as $tag)
                      <span class="fb-chip">{{ $tag }}</span>
                    @endforeach
                  </div>
                @endif

                <p class="fb-msg">{{ $item->message }}</p>
              </div>

              <div class="fb-actions">
                <button type="button" class="btn-mini-edit" onclick="toggleAdminEdit({{ $item->id }})">Edit</button>
                <form action="{{ route('feedback.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan dari {{ $item->name }}?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-mini-del">Hapus</button>
                </form>
              </div>
            </div>

            <!-- Inline Edit Form -->
            <div id="adminEdit-{{ $item->id }}" class="edit-drawer">
              <form action="{{ route('feedback.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="liked_tags" value="{{ implode(',', $item->liked_tags ?? []) }}">

                <div class="edit-grid">
                  <div>
                    <label class="field-label">Nama / Username</label>
                    <input type="text" name="name" value="{{ $item->name }}" maxlength="50" required class="field-input" />
                  </div>
                  <div>
                    <label class="field-label">Penilaian</label>
                    <select name="rating" class="field-select">
                      <option value="Seru!" {{ $item->rating === 'Seru!' ? 'selected' : '' }}>Seru!</option>
                      <option value="Biasa" {{ $item->rating === 'Biasa' ? 'selected' : '' }}>Biasa</option>
                      <option value="Kurang" {{ $item->rating === 'Kurang' ? 'selected' : '' }}>Kurang</option>
                    </select>
                  </div>
                  <div class="edit-full">
                    <label class="field-label">Pesan</label>
                    <textarea name="message" rows="2" maxlength="300" required class="field-textarea">{{ $item->message }}</textarea>
                  </div>
                </div>

                <div class="edit-footer">
                  <button type="button" class="btn-nav-dark" onclick="toggleAdminEdit({{ $item->id }})">Batal</button>
                  <button type="submit" class="btn-nav-sky">Simpan Perubahan</button>
                </div>
              </form>
            </div>
          </article>
        @empty
          <div class="empty-state">Belum ada pesan &amp; kesan yang masuk.</div>
        @endforelse
      </div>
    </section>

    <!-- Bottom Section: Master 5 Stages Reference -->
    <section class="framed-box">
      <div class="board-top">
        <div class="board-title-box">
          <svg class="svg-text" width="265" height="25" viewBox="0 0 265 25" aria-label="KURIKULUM 5 STAGE">
            <g class="rubik-board"><text x="0" y="19">KURIKULUM  5  STAGE</text></g>
          </svg>
          <p class="board-desc">Alur permainan Sentral Dogma Biologi Molekuler</p>
        </div>
      </div>

      <div class="stages-grid">
        @foreach ($stages as $stage)
          <div class="stage-card">
            <div class="stage-card-top">
              <span class="stage-num">STAGE {{ $stage->stage_number }}</span>
              <span class="stage-zone">{{ $stage->zone }}</span>
            </div>
            <h3 class="stage-name">{{ $stage->stage_name }}</h3>
            <p class="stage-desc">{{ $stage->description }}</p>
          </div>
        @endforeach
      </div>
    </section>
  </main>

  <script>
    const toggle = document.getElementById('autoRefreshToggle');
    const liveDot = document.getElementById('liveDot');
    const STORAGE_KEY = 'codoncraft_auto_refresh';
    let refreshTimer = null;

    function updateAutoRefresh(enabled) {
      if (refreshTimer) clearInterval(refreshTimer);

      if (enabled) {
        liveDot.classList.add('active');
        refreshTimer = setInterval(() => {
          window.location.reload();
        }, 5000);
      } else {
        liveDot.classList.remove('active');
      }
    }

    const savedState = localStorage.getItem(STORAGE_KEY) === 'true';
    toggle.checked = savedState;
    updateAutoRefresh(savedState);

    toggle.addEventListener('change', (e) => {
      localStorage.setItem(STORAGE_KEY, e.target.checked);
      updateAutoRefresh(e.target.checked);
    });

    function toggleAdminEdit(id) {
      const panel = document.getElementById('adminEdit-' + id);
      if (panel) panel.classList.toggle('open');
    }
  </script>
</body>
</html>