<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <title>Shadow Thief — Realistic Stealth Heist Game | Play Free Online</title>
  <meta name="description" content="Play Shadow Thief — a realistic stealth heist game in your browser. Sneak past guards, collect treasures, and escape undetected. Free to play on mobile and desktop.">
  <meta name="keywords" content="thief game, stealth game, heist game, browser game, sneaking game, robbery game, free online game, stealth action">
  <meta name="author" content="Shadow Thief Games">
  <meta name="robots" content="index, follow">
  <meta name="theme-color" content="#1a1a2e">
  <meta name="color-scheme" content="dark">
  <meta name="referrer" content="strict-origin-when-cross-origin">

  <link rel="canonical" href="https://shadowthief.game/">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%231a1a2e'/%3E%3Ccircle cx='32' cy='28' r='12' fill='%23eab308'/%3E%3Cpath d='M20 42c0-8 5-12 12-12s12 4 12 12v8H20z' fill='%23374151'/%3E%3Ccircle cx='28' cy='26' r='2' fill='%231a1a2e'/%3E%3Ccircle cx='36' cy='26' r='2' fill='%231a1a2e'/%3E%3Cpath d='M26 32h12' stroke='%231a1a2e' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Shadow Thief">
  <meta property="og:locale" content="en_US">
  <meta property="og:title" content="Shadow Thief — Realistic Stealth Heist Game">
  <meta property="og:description" content="Sneak past guards, collect treasures, and escape undetected in this realistic stealth browser game.">
  <meta property="og:url" content="https://shadowthief.game/">
  <meta property="og:image" content="https://via.placeholder.com/1200x630/1a1a2e/eab308?text=Shadow+Thief">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Shadow Thief — Realistic Stealth Heist Game">
  <meta name="twitter:description" content="Play free: sneak past guards, steal treasures, and escape undetected.">
  <meta name="twitter:image" content="https://via.placeholder.com/1200x630/1a1a2e/eab308?text=Shadow+Thief">

  <!-- Performance hints -->
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
  <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Tailwind CSS (Required) -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4" defer></script>

  <style>
    :root {
      --primary: #1a1a2e;
      --secondary: #16213e;
      --accent: #eab308;
      --danger: #dc2626;
      --success: #22c55e;
      --dark: #0f0f1a;
      --light: #f1f5f9;
      --muted: rgba(148, 163, 184, 0.9);
    }

    * { box-sizing: border-box; }

    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
      background: radial-gradient(ellipse at 20% 20%, rgba(234, 179, 8, 0.08), transparent 50%),
                  linear-gradient(135deg, var(--dark) 0%, var(--primary) 50%, var(--secondary) 100%);
      color: var(--light);
      overflow-x: hidden;
      min-height: 100vh;
    }

    a { text-decoration: none; }

    /* Skip Link */
    .skip-link {
      position: absolute;
      left: 0;
      top: -50px;
      padding: 12px 16px;
      background: var(--accent);
      color: var(--dark);
      font-weight: 700;
      border-radius: 0 0 12px 0;
      z-index: 1000;
      transition: top 0.2s ease;
    }
    .skip-link:focus { top: 0; outline: 3px solid white; outline-offset: 2px; }

    header {
      background: rgba(15, 15, 26, 0.95);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(234, 179, 8, 0.25);
    }

    .logo {
      font-weight: 900;
      font-size: 1.6rem;
      background: linear-gradient(90deg, var(--accent), #f59e0b);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .hero-sub {
      color: var(--muted);
      max-width: 60ch;
      margin-inline: auto;
    }

    .glass {
      background: rgba(26, 26, 46, 0.6);
      border: 1px solid rgba(234, 179, 8, 0.2);
      border-radius: 16px;
      backdrop-filter: blur(12px);
    }

    .game-wrapper {
      max-width: 700px;
      margin-inline: auto;
      position: relative;
    }

    canvas#gameCanvas {
      width: 100%;
      height: auto;
      display: block;
      border-radius: 16px;
      border: 2px solid rgba(234, 179, 8, 0.3);
      box-shadow:
        0 25px 50px rgba(0,0,0,0.5),
        0 0 40px rgba(234, 179, 8, 0.15),
        inset 0 0 60px rgba(0,0,0,0.3);
      background: #0a0a14;
    }

    .overlay {
      position: absolute;
      inset: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 28px;
      border-radius: 16px;
      background: rgba(15, 15, 26, 0.92);
      z-index: 10;
    }

    .overlay h2 { font-weight: 900; }

    .primary-btn {
      padding: 1rem 2.5rem;
      border-radius: 999px;
      border: none;
      color: var(--dark);
      font-weight: 800;
      letter-spacing: 1px;
      text-transform: uppercase;
      background: linear-gradient(90deg, var(--accent), #f59e0b);
      box-shadow: 0 12px 35px rgba(234, 179, 8, 0.25);
      transition: transform 0.15s ease, box-shadow 0.15s ease;
      cursor: pointer;
    }
    .primary-btn:hover { transform: translateY(-2px); box-shadow: 0 18px 45px rgba(234, 179, 8, 0.35); }
    .primary-btn:focus-visible { outline: 3px solid white; outline-offset: 3px; }

    .btn-soft {
      border: 1px solid rgba(148, 163, 184, 0.3);
      background: rgba(15, 15, 26, 0.5);
      color: white;
      cursor: pointer;
    }
    .btn-soft:hover { background: rgba(234, 179, 8, 0.15); border-color: rgba(234, 179, 8, 0.5); }
    .btn-soft:focus-visible { outline: 3px solid var(--accent); outline-offset: 2px; }

    .stats .label {
      font-size: 0.7rem;
      letter-spacing: 1.2px;
      color: rgba(148, 163, 184, 0.85);
      text-transform: uppercase;
    }
    .stats .value {
      font-size: 1.9rem;
      font-weight: 900;
      color: var(--accent);
      font-variant-numeric: tabular-nums;
    }

    .control-btn {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      border: 2px solid rgba(234, 179, 8, 0.4);
      background: linear-gradient(145deg, var(--secondary), var(--primary));
      color: var(--accent);
      font-size: 1.3rem;
      font-weight: 800;
      display: grid;
      place-items: center;
      user-select: none;
      -webkit-tap-highlight-color: transparent;
      touch-action: manipulation;
      transition: transform 0.1s ease, background 0.1s ease;
      cursor: pointer;
    }
    .control-btn:active { transform: scale(0.94); background: rgba(234, 179, 8, 0.2); }

    .feature-card {
      background: rgba(26, 26, 46, 0.5);
      border: 1px solid rgba(234, 179, 8, 0.18);
      border-radius: 18px;
      padding: 24px;
      height: 100%;
      transition: transform 0.2s ease, border-color 0.2s ease;
    }
    .feature-card:hover { transform: translateY(-5px); border-color: rgba(234, 179, 8, 0.6); }

    .stealth-meter {
      height: 8px;
      background: rgba(255,255,255,0.1);
      border-radius: 4px;
      overflow: hidden;
    }
    .stealth-meter-fill {
      height: 100%;
      background: linear-gradient(90deg, var(--success), #86efac);
      transition: width 0.3s ease, background 0.3s ease;
    }
    .stealth-meter-fill.danger {
      background: linear-gradient(90deg, var(--danger), #f87171);
    }
    .stealth-meter-fill.warning {
      background: linear-gradient(90deg, #f59e0b, #fbbf24);
    }

    footer {
      background: rgba(15, 15, 26, 0.95);
      border-top: 1px solid rgba(234, 179, 8, 0.2);
    }

    @media (max-width: 768px) {
      .logo { font-size: 1.3rem; }
      .stats .value { font-size: 1.5rem; }
      .control-btn { width: 58px; height: 58px; font-size: 1.1rem; }
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
    }

    .visually-hidden {
      position: absolute !important;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0,0,0,0);
      white-space: nowrap;
      border: 0;
    }
  </style>
</head>
<body>
  <a class="skip-link" href="#game">Skip to Game</a>

  <header class="py-3">
    <nav class="container" aria-label="Main navigation">
      <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
        <div class="d-flex align-items-center gap-2">
          <span aria-hidden="true" class="fs-4">🦹</span>
          <span class="logo">Shadow Thief</span>
        </div>
        <div class="d-flex align-items-center gap-2">
          <a class="btn btn-sm btn-soft" href="#game">Play</a>
          <a class="btn btn-sm btn-soft d-none d-md-inline-block" href="#features">Features</a>
          <a class="btn btn-sm btn-soft d-none d-md-inline-block" href="#tips">Tips</a>
        </div>
      </div>
    </nav>
  </header>

  <main id="main">
    <section class="py-5" aria-label="Hero">
      <div class="container">
        <div class="text-center mb-4">
          <h1 class="display-5 fw-bold mb-3">🌙 Realistic Stealth Heist Game</h1>
          <p class="lead hero-sub">Sneak through the mansion, avoid patrolling guards, collect treasures, and escape undetected. Use shadows wisely — one wrong move and you're caught!</p>
        </div>

        <div class="row justify-content-center">
          <div class="col-lg-9">
            <section id="game" aria-label="Game" class="game-wrapper">
              <canvas id="gameCanvas" width="680" height="520" role="img" aria-label="Shadow Thief stealth game canvas" tabindex="0"></canvas>

              <div class="overlay" id="overlay" role="dialog" aria-modal="true" aria-labelledby="overlayTitle" aria-describedby="overlayDesc">
                <h2 class="display-6 mb-2" id="overlayTitle">🦹 Ready to Steal?</h2>
                <p class="mb-3" id="overlayDesc" style="color: var(--muted)">Use <strong>WASD</strong> or <strong>Arrow Keys</strong> to move. Stay in shadows. Press <strong>P</strong> to pause.</p>
                <p class="h4 mb-3 d-none" id="finalScore"></p>
                <div class="d-flex gap-2 flex-wrap justify-content-center">
                  <button type="button" class="primary-btn" id="startBtn">Start Heist</button>
                  <button type="button" class="btn btn-soft px-4 py-2" id="howBtn">How to Play</button>
                </div>
                <p class="mt-3 mb-0 small" style="color: rgba(148, 163, 184, 0.8)">💡 Tip: Guards can't see you in dark areas!</p>
              </div>
            </section>

            <!-- Stats Panel -->
            <section class="glass stats p-3 mt-4" aria-label="Game statistics">
              <div class="row text-center g-2 mb-3">
                <div class="col-3">
                  <div class="label">Loot</div>
                  <div class="value" id="score" aria-live="polite">$0</div>
                </div>
                <div class="col-3">
                  <div class="label">Level</div>
                  <div class="value" id="level" aria-live="polite">1</div>
                </div>
                <div class="col-3">
                  <div class="label">Guards</div>
                  <div class="value" id="guards" aria-live="polite">0</div>
                </div>
                <div class="col-3">
                  <div class="label">High Score</div>
                  <div class="value" id="high" aria-live="polite">$0</div>
                </div>
              </div>
              <div class="mb-2">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <small class="text-secondary">Stealth Meter</small>
                  <small class="text-secondary" id="stealthText">Hidden</small>
                </div>
                <div class="stealth-meter">
                  <div class="stealth-meter-fill" id="stealthBar" style="width: 0%"></div>
                </div>
              </div>
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-secondary">
                  <kbd>WASD</kbd> / <kbd>Arrows</kbd> move | <kbd>P</kbd> pause | <kbd>Shift</kbd> sneak
                </small>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-soft btn-sm" id="pauseBtn">Pause</button>
                  <button type="button" class="btn btn-soft btn-sm" id="resetBtn" aria-label="Reset high score">Reset</button>
                </div>
              </div>
            </section>

            <!-- Mobile Controls -->
            <section class="d-md-none mt-4" aria-label="Mobile controls">
              <div class="d-flex justify-content-center gap-3 mb-2">
                <button type="button" class="control-btn" id="btnUp" aria-label="Move up">▲</button>
              </div>
              <div class="d-flex justify-content-center gap-4">
                <button type="button" class="control-btn" id="btnLeft" aria-label="Move left">◀</button>
                <button type="button" class="control-btn" id="btnSneak" aria-label="Sneak mode" style="font-size: 0.8rem;">🤫</button>
                <button type="button" class="control-btn" id="btnRight" aria-label="Move right">▶</button>
              </div>
              <div class="d-flex justify-content-center gap-3 mt-2">
                <button type="button" class="control-btn" id="btnDown" aria-label="Move down">▼</button>
              </div>
            </section>

            <p class="visually-hidden" id="srAnnounce" aria-live="assertive"></p>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5" aria-label="Game features">
      <div class="container">
        <h2 class="text-center display-6 fw-bold mb-5">🎮 Game Features</h2>
        <div class="row g-4">
          <div class="col-md-4">
            <article class="feature-card text-center">
              <div class="fs-1 mb-2" aria-hidden="true">👁️</div>
              <h3 class="h5 fw-bold">Realistic Guard AI</h3>
              <p class="text-secondary mb-0">Guards patrol routes, have vision cones, and will chase you if spotted. Use cover wisely!</p>
            </article>
          </div>
          <div class="col-md-4">
            <article class="feature-card text-center">
              <div class="fs-1 mb-2" aria-hidden="true">🌑</div>
              <h3 class="h5 fw-bold">Shadow Stealth System</h3>
              <p class="text-secondary mb-0">Hide in dark areas to become invisible. Light exposes you — stay in the shadows!</p>
            </article>
          </div>
          <div class="col-md-4">
            <article class="feature-card text-center">
              <div class="fs-1 mb-2" aria-hidden="true">💎</div>
              <h3 class="h5 fw-bold">Treasure Collection</h3>
              <p class="text-secondary mb-0">Collect diamonds, gold, and cash. Each level has more loot and tougher security.</p>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- Tips Section -->
    <section id="tips" class="py-5" aria-label="Pro tips">
      <div class="container">
        <div class="glass p-4">
          <h2 class="h3 fw-bold mb-3">🎯 Pro Stealth Tips</h2>
          <ul class="mb-0" style="color: var(--muted)">
            <li class="mb-2"><strong>Hold Shift to sneak</strong> — Move slower but guards won't hear you.</li>
            <li class="mb-2"><strong>Watch the stealth meter</strong> — When it fills up, you're detected!</li>
            <li class="mb-2"><strong>Memorize patrol patterns</strong> — Guards follow predictable routes.</li>
            <li class="mb-2"><strong>Collect all loot before exiting</strong> — More loot = higher score multiplier.</li>
            <li><strong>Press P to pause</strong> — Take your time to plan your next move.</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- SEO Section -->
    <section id="seo" class="py-5" aria-label="Technical information">
      <div class="container">
        <div class="glass p-4">
          <h2 class="h3 fw-bold mb-2">⚡ Built for Performance & SEO</h2>
          <ul class="mb-0" style="color: var(--muted)">
            <li>Semantic HTML5 structure with proper heading hierarchy and ARIA labels.</li>
            <li>Complete meta tags: Open Graph, Twitter Cards, JSON-LD structured data.</li>
            <li>Accessible: skip links, keyboard navigation, screen reader announcements.</li>
            <li>Optimized: single HTML file, system fonts, minimal external resources.</li>
          </ul>
        </div>
      </div>
    </section>
  </main>

  <footer class="py-4">
    <div class="container text-center">
      <p class="mb-1">© <span id="year"></span> Shadow Thief Games. All rights reserved.</p>
      <p class="small text-secondary mb-0">Built with HTML, CSS, Bootstrap, Tailwind CDN, and JavaScript.</p>
    </div>
  </footer>

  <script>
    (function() {
      'use strict';

      // DOM Elements
      const canvas = document.getElementById('gameCanvas');
      const ctx = canvas.getContext('2d', { alpha: false });
      const overlay = document.getElementById('overlay');
      const startBtn = document.getElementById('startBtn');
      const howBtn = document.getElementById('howBtn');
      const pauseBtn = document.getElementById('pauseBtn');
      const resetBtn = document.getElementById('resetBtn');
      const overlayTitle = document.getElementById('overlayTitle');
      const overlayDesc = document.getElementById('overlayDesc');
      const finalScoreEl = document.getElementById('finalScore');
      const scoreEl = document.getElementById('score');
      const levelEl = document.getElementById('level');
      const guardsEl = document.getElementById('guards');
      const highEl = document.getElementById('high');
      const stealthBar = document.getElementById('stealthBar');
      const stealthText = document.getElementById('stealthText');
      const srAnnounce = document.getElementById('srAnnounce');

      document.getElementById('year').textContent = new Date().getFullYear();

      // Canvas setup
      const W = 680, H = 520;
      const dpr = Math.min(2, window.devicePixelRatio || 1);
      canvas.width = W * dpr;
      canvas.height = H * dpr;
      ctx.scale(dpr, dpr);

      // Utilities
      const clamp = (v, min, max) => Math.max(min, Math.min(max, v));
      const dist = (x1, y1, x2, y2) => Math.hypot(x2 - x1, y2 - y1);
      const lerp = (a, b, t) => a + (b - a) * t;

      // Game State
      const state = {
        running: false,
        paused: false,
        score: 0,
        level: 1,
        stealth: 0,
        maxStealth: 100,
        lastTs: 0
      };

      // High Score
      const HS_KEY = 'shadowThiefHighScore';
      let highScore = parseInt(localStorage.getItem(HS_KEY) || '0', 10);
      highEl.textContent = '$' + highScore;

      // Player (Thief)
      const player = {
        x: 60,
        y: 260,
        w: 28,
        h: 28,
        speed: 160,
        sneakSpeed: 70,
        sneaking: false,
        inShadow: false
      };

      // Level elements
      let walls = [];
      let shadows = [];
      let treasures = [];
      let guards = [];
      let exitZone = { x: 0, y: 0, w: 0, h: 0 };

      // Input
      const keys = { up: false, down: false, left: false, right: false, sneak: false };

      // Generate Level
      function generateLevel(lvl) {
        walls = [];
        shadows = [];
        treasures = [];
        guards = [];

        // Outer walls
        walls.push({ x: 0, y: 0, w: W, h: 20 });
        walls.push({ x: 0, y: H - 20, w: W, h: 20 });
        walls.push({ x: 0, y: 0, w: 20, h: H });
        walls.push({ x: W - 20, y: 0, w: 20, h: H });

        // Inner walls based on level
        const innerWalls = [
          { x: 150, y: 80, w: 20, h: 200 },
          { x: 300, y: 180, w: 200, h: 20 },
          { x: 300, y: 320, w: 20, h: 150 },
          { x: 480, y: 80, w: 20, h: 180 },
          { x: 150, y: 380, w: 180, h: 20 }
        ];
        walls.push(...innerWalls);

        // Shadow zones (safe hiding spots)
        shadows = [
          { x: 25, y: 25, w: 80, h: 80 },
          { x: 25, y: H - 105, w: 80, h: 80 },
          { x: 180, y: 90, w: 100, h: 70 },
          { x: 320, y: 210, w: 80, h: 90 },
          { x: 510, y: 270, w: 80, h: 100 },
          { x: 400, y: 400, w: 100, h: 80 },
          { x: 180, y: 290, w: 70, h: 70 }
        ];

        // Treasures
        const treasureCount = 3 + lvl;
        const treasurePositions = [
          { x: 250, y: 120 }, { x: 420, y: 130 }, { x: 550, y: 380 },
          { x: 120, y: 320 }, { x: 380, y: 420 }, { x: 550, y: 120 },
          { x: 230, y: 450 }, { x: 450, y: 280 }
        ];
        for (let i = 0; i < Math.min(treasureCount, treasurePositions.length); i++) {
          const types = ['diamond', 'gold', 'cash'];
          const values = { diamond: 500, gold: 300, cash: 100 };
          const type = types[i % 3];
          treasures.push({
            x: treasurePositions[i].x,
            y: treasurePositions[i].y,
            type: type,
            value: values[type],
            collected: false,
            bobOffset: Math.random() * Math.PI * 2
          });
        }

        // Guards
        const guardCount = Math.min(1 + lvl, 5);
        const guardPatrols = [
          [{ x: 200, y: 50 }, { x: 200, y: 150 }],
          [{ x: 400, y: 100 }, { x: 550, y: 100 }, { x: 550, y: 250 }, { x: 400, y: 250 }],
          [{ x: 100, y: 420 }, { x: 280, y: 420 }],
          [{ x: 520, y: 350 }, { x: 520, y: 480 }, { x: 620, y: 480 }],
          [{ x: 350, y: 300 }, { x: 450, y: 300 }, { x: 450, y: 380 }]
        ];

        for (let i = 0; i < guardCount; i++) {
          const patrol = guardPatrols[i % guardPatrols.length];
          guards.push({
            x: patrol[0].x,
            y: patrol[0].y,
            w: 30,
            h: 30,
            patrol: patrol,
            patrolIndex: 0,
            speed: 50 + lvl * 8,
            visionRange: 120 + lvl * 10,
            visionAngle: Math.PI / 3,
            facing: 0,
            alerted: false,
            alertTimer: 0
          });
        }

        // Exit zone
        exitZone = { x: W - 60, y: H / 2 - 30, w: 40, h: 60 };

        // Reset player
        player.x = 60;
        player.y = H / 2 - 14;
        state.stealth = 0;
      }

      // Check collision with walls
      function collidesWithWalls(x, y, w, h) {
        for (const wall of walls) {
          if (x < wall.x + wall.w && x + w > wall.x &&
              y < wall.y + wall.h && y + h > wall.y) {
            return true;
          }
        }
        return false;
      }

      // Check if in shadow
      function isInShadow(x, y, w, h) {
        const cx = x + w / 2;
        const cy = y + h / 2;
        for (const s of shadows) {
          if (cx > s.x && cx < s.x + s.w && cy > s.y && cy < s.y + s.h) {
            return true;
          }
        }
        return false;
      }

      // Check if guard can see player
      function guardCanSee(guard, px, py) {
        if (player.inShadow && !guard.alerted) return false;

        const gx = guard.x + guard.w / 2;
        const gy = guard.y + guard.h / 2;
        const distance = dist(gx, gy, px, py);

        if (distance > guard.visionRange) return false;

        const angle = Math.atan2(py - gy, px - gx);
        let angleDiff = Math.abs(angle - guard.facing);
        if (angleDiff > Math.PI) angleDiff = 2 * Math.PI - angleDiff;

        if (angleDiff > guard.visionAngle / 2) return false;

        // Line of sight check (simple)
        const steps = Math.ceil(distance / 10);
        for (let i = 1; i < steps; i++) {
          const t = i / steps;
          const checkX = lerp(gx, px, t);
          const checkY = lerp(gy, py, t);
          if (collidesWithWalls(checkX - 2, checkY - 2, 4, 4)) return false;
        }

        return true;
      }

      // Update guard
      function updateGuard(guard, dt) {
        const target = guard.patrol[guard.patrolIndex];
        const dx = target.x - guard.x;
        const dy = target.y - guard.y;
        const distance = Math.hypot(dx, dy);

        if (distance < 5) {
          guard.patrolIndex = (guard.patrolIndex + 1) % guard.patrol.length;
        } else {
          const speed = guard.alerted ? guard.speed * 1.8 : guard.speed;
          guard.x += (dx / distance) * speed * dt;
          guard.y += (dy / distance) * speed * dt;
          guard.facing = Math.atan2(dy, dx);
        }

        // Check if can see player
        const px = player.x + player.w / 2;
        const py = player.y + player.h / 2;

        if (guardCanSee(guard, px, py)) {
          guard.alerted = true;
          guard.alertTimer = 3;
          // Add player position to patrol temporarily
          guard.patrol = [{ x: px - 15, y: py - 15 }];
          guard.patrolIndex = 0;

          // Increase stealth meter
          const rate = player.sneaking ? 15 : 35;
          state.stealth = Math.min(state.maxStealth, state.stealth + rate * dt);
        } else if (guard.alerted) {
          guard.alertTimer -= dt;
          if (guard.alertTimer <= 0) {
            guard.alerted = false;
            // Reset patrol
            const idx = guards.indexOf(guard);
            const guardPatrols = [
              [{ x: 200, y: 50 }, { x: 200, y: 150 }],
              [{ x: 400, y: 100 }, { x: 550, y: 100 }, { x: 550, y: 250 }, { x: 400, y: 250 }],
              [{ x: 100, y: 420 }, { x: 280, y: 420 }],
              [{ x: 520, y: 350 }, { x: 520, y: 480 }, { x: 620, y: 480 }],
              [{ x: 350, y: 300 }, { x: 450, y: 300 }, { x: 450, y: 380 }]
            ];
            guard.patrol = guardPatrols[idx % guardPatrols.length];
            guard.patrolIndex = 0;
          }
        }

        // Check collision with player
        if (dist(guard.x + guard.w/2, guard.y + guard.h/2, player.x + player.w/2, player.y + player.h/2) < 25) {
          endGame(false);
        }
      }

      // Draw functions
      function drawBackground() {
        // Floor
        ctx.fillStyle = '#1a1a2e';
        ctx.fillRect(0, 0, W, H);

        // Floor pattern
        ctx.fillStyle = 'rgba(255, 255, 255, 0.02)';
        for (let x = 0; x < W; x += 40) {
          for (let y = 0; y < H; y += 40) {
            if ((x + y) % 80 === 0) {
              ctx.fillRect(x, y, 40, 40);
            }
          }
        }
      }

      function drawShadows() {
        for (const s of shadows) {
          ctx.fillStyle = 'rgba(0, 0, 0, 0.6)';
          ctx.fillRect(s.x, s.y, s.w, s.h);

          // Soft edges
          const grad = ctx.createRadialGradient(
            s.x + s.w/2, s.y + s.h/2, 0,
            s.x + s.w/2, s.y + s.h/2, Math.max(s.w, s.h) / 1.5
          );
          grad.addColorStop(0, 'rgba(0, 0, 0, 0.4)');
          grad.addColorStop(1, 'rgba(0, 0, 0, 0)');
          ctx.fillStyle = grad;
          ctx.fillRect(s.x - 20, s.y - 20, s.w + 40, s.h + 40);
        }
      }

      function drawWalls() {
        for (const wall of walls) {
          // Main wall
          const grad = ctx.createLinearGradient(wall.x, wall.y, wall.x, wall.y + wall.h);
          grad.addColorStop(0, '#4a5568');
          grad.addColorStop(1, '#2d3748');
          ctx.fillStyle = grad;
          ctx.fillRect(wall.x, wall.y, wall.w, wall.h);

          // Highlight
          ctx.fillStyle = 'rgba(255, 255, 255, 0.1)';
          ctx.fillRect(wall.x, wall.y, wall.w, 3);
        }
      }

      function drawExitZone() {
        const allCollected = treasures.every(t => t.collected);

        ctx.fillStyle = allCollected ? 'rgba(34, 197, 94, 0.4)' : 'rgba(234, 179, 8, 0.2)';
        ctx.fillRect(exitZone.x, exitZone.y, exitZone.w, exitZone.h);

        ctx.strokeStyle = allCollected ? '#22c55e' : '#eab308';
        ctx.lineWidth = 3;
        ctx.setLineDash([8, 4]);
        ctx.strokeRect(exitZone.x, exitZone.y, exitZone.w, exitZone.h);
        ctx.setLineDash([]);

        ctx.fillStyle = allCollected ? '#22c55e' : '#eab308';
        ctx.font = 'bold 12px system-ui';
        ctx.textAlign = 'center';
        ctx.fillText('EXIT', exitZone.x + exitZone.w/2, exitZone.y + exitZone.h/2 + 4);
      }

      function drawTreasures(time) {
        for (const t of treasures) {
          if (t.collected) continue;

          const bob = Math.sin(time * 3 + t.bobOffset) * 3;

          ctx.save();
          ctx.translate(t.x, t.y + bob);

          // Glow
          ctx.beginPath();
          ctx.arc(0, 0, 20, 0, Math.PI * 2);
          const glowColor = t.type === 'diamond' ? 'rgba(96, 165, 250, 0.3)' :
                           t.type === 'gold' ? 'rgba(234, 179, 8, 0.3)' : 'rgba(34, 197, 94, 0.3)';
          ctx.fillStyle = glowColor;
          ctx.fill();

          // Treasure
          if (t.type === 'diamond') {
            ctx.fillStyle = '#60a5fa';
            ctx.beginPath();
            ctx.moveTo(0, -12);
            ctx.lineTo(10, 0);
            ctx.lineTo(0, 12);
            ctx.lineTo(-10, 0);
            ctx.closePath();
            ctx.fill();
            ctx.fillStyle = 'rgba(255,255,255,0.5)';
            ctx.beginPath();
            ctx.moveTo(0, -12);
            ctx.lineTo(5, -3);
            ctx.lineTo(0, 0);
            ctx.lineTo(-5, -3);
            ctx.closePath();
            ctx.fill();
          } else if (t.type === 'gold') {
            ctx.fillStyle = '#eab308';
            ctx.beginPath();
            ctx.arc(0, 0, 10, 0, Math.PI * 2);
            ctx.fill();
            ctx.fillStyle = '#fbbf24';
            ctx.font = 'bold 12px system-ui';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('$', 0, 1);
          } else {
            ctx.fillStyle = '#22c55e';
            ctx.fillRect(-10, -7, 20, 14);
            ctx.fillStyle = '#166534';
            ctx.fillRect(-8, -5, 16, 10);
            ctx.fillStyle = '#22c55e';
            ctx.font = 'bold 8px system-ui';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('$$$', 0, 1);
          }

          ctx.restore();
        }
      }

      function drawGuards() {
        for (const guard of guards) {
          // Vision cone
          ctx.save();
          ctx.translate(guard.x + guard.w/2, guard.y + guard.h/2);
          ctx.rotate(guard.facing);

          const visionGrad = ctx.createRadialGradient(0, 0, 0, 0, 0, guard.visionRange);
          visionGrad.addColorStop(0, guard.alerted ? 'rgba(220, 38, 38, 0.3)' : 'rgba(234, 179, 8, 0.15)');
          visionGrad.addColorStop(1, 'transparent');

          ctx.beginPath();
          ctx.moveTo(0, 0);
          ctx.arc(0, 0, guard.visionRange, -guard.visionAngle/2, guard.visionAngle/2);
          ctx.closePath();
          ctx.fillStyle = visionGrad;
          ctx.fill();

          ctx.restore();

          // Guard body
          ctx.fillStyle = guard.alerted ? '#dc2626' : '#6366f1';
          ctx.beginPath();
          ctx.arc(guard.x + guard.w/2, guard.y + guard.h/2, 15, 0, Math.PI * 2);
          ctx.fill();

          // Head
          ctx.fillStyle = '#fbbf24';
          ctx.beginPath();
          ctx.arc(guard.x + guard.w/2, guard.y + guard.h/2 - 5, 8, 0, Math.PI * 2);
          ctx.fill();

          // Alert indicator
          if (guard.alerted) {
            ctx.fillStyle = '#dc2626';
            ctx.font = 'bold 16px system-ui';
            ctx.textAlign = 'center';
            ctx.fillText('!', guard.x + guard.w/2, guard.y - 5);
          }
        }
      }

      function drawPlayer() {
        const cx = player.x + player.w/2;
        const cy = player.y + player.h/2;

        // Shadow under player
        ctx.fillStyle = 'rgba(0, 0, 0, 0.4)';
        ctx.beginPath();
        ctx.ellipse(cx, cy + 12, 12, 6, 0, 0, Math.PI * 2);
        ctx.fill();

        // Body
        ctx.fillStyle = player.inShadow ? '#1f2937' : '#374151';
        ctx.beginPath();
        ctx.arc(cx, cy, 14, 0, Math.PI * 2);
        ctx.fill();

        // Hood
        ctx.fillStyle = player.inShadow ? '#111827' : '#1f2937';
        ctx.beginPath();
        ctx.arc(cx, cy - 4, 10, Math.PI, 0);
        ctx.fill();

        // Eyes
        if (!player.inShadow) {
          ctx.fillStyle = '#fbbf24';
          ctx.beginPath();
          ctx.arc(cx - 4, cy - 2, 2, 0, Math.PI * 2);
          ctx.arc(cx + 4, cy - 2, 2, 0, Math.PI * 2);
          ctx.fill();
        }

        // Sneak indicator
        if (player.sneaking) {
          ctx.fillStyle = 'rgba(34, 197, 94, 0.6)';
          ctx.font = '10px system-ui';
          ctx.textAlign = 'center';
          ctx.fillText('🤫', cx, cy - 22);
        }
      }

      function drawHUD() {
        // Mini instruction
        ctx.fillStyle = 'rgba(255, 255, 255, 0.5)';
        ctx.font = '11px system-ui';
        ctx.textAlign = 'left';
        ctx.fillText('P: Pause | Shift: Sneak', 30, 40);

        // Treasure count
        const collected = treasures.filter(t => t.collected).length;
        ctx.fillStyle = '#eab308';
        ctx.textAlign = 'right';
        ctx.fillText(`💎 ${collected}/${treasures.length}`, W - 30, 40);
      }

      function draw(time) {
        drawBackground();
        drawShadows();
        drawExitZone();
        drawWalls();
        drawTreasures(time);
        drawGuards();
        drawPlayer();
        drawHUD();
      }

      // Update
      function update(dt) {
        if (!state.running || state.paused) return;

        // Player movement
        let dx = 0, dy = 0;
        if (keys.up) dy -= 1;
        if (keys.down) dy += 1;
        if (keys.left) dx -= 1;
        if (keys.right) dx += 1;

        if (dx !== 0 || dy !== 0) {
          const len = Math.hypot(dx, dy);
          dx /= len;
          dy /= len;

          const speed = keys.sneak ? player.sneakSpeed : player.speed;
          player.sneaking = keys.sneak;

          const newX = player.x + dx * speed * dt;
          const newY = player.y + dy * speed * dt;

          if (!collidesWithWalls(newX, player.y, player.w, player.h)) {
            player.x = clamp(newX, 20, W - 20 - player.w);
          }
          if (!collidesWithWalls(player.x, newY, player.w, player.h)) {
            player.y = clamp(newY, 20, H - 20 - player.h);
          }
        } else {
          player.sneaking = false;
        }

        // Check shadow
        player.inShadow = isInShadow(player.x, player.y, player.w, player.h);

        // Reduce stealth when hidden
        if (player.inShadow && !guards.some(g => g.alerted)) {
          state.stealth = Math.max(0, state.stealth - 20 * dt);
        }

        // Update guards
        for (const guard of guards) {
          updateGuard(guard, dt);
        }

        // Check stealth meter
        if (state.stealth >= state.maxStealth) {
          endGame(false);
          return;
        }

        // Check treasure collection
        const px = player.x + player.w/2;
        const py = player.y + player.h/2;
        for (const t of treasures) {
          if (!t.collected && dist(px, py, t.x, t.y) < 25) {
            t.collected = true;
            state.score += t.value;
            scoreEl.textContent = '$' + state.score;
            announce('Collected ' + t.type + '! +$' + t.value);
          }
        }

        // Check exit
        const allCollected = treasures.every(t => t.collected);
        if (allCollected &&
            px > exitZone.x && px < exitZone.x + exitZone.w &&
            py > exitZone.y && py < exitZone.y + exitZone.h) {
          nextLevel();
        }

        // Update UI
        guardsEl.textContent = guards.filter(g => g.alerted).length;
        updateStealthMeter();
      }

      function updateStealthMeter() {
        const pct = (state.stealth / state.maxStealth) * 100;
        stealthBar.style.width = pct + '%';

        stealthBar.classList.remove('danger', 'warning');
        if (pct > 70) {
          stealthBar.classList.add('danger');
          stealthText.textContent = 'DETECTED!';
        } else if (pct > 40) {
          stealthBar.classList.add('warning');
          stealthText.textContent = 'Suspicious...';
        } else if (pct > 10) {
          stealthText.textContent = 'Noticed';
        } else {
          stealthText.textContent = 'Hidden';
        }
      }

      function nextLevel() {
        state.level++;
        levelEl.textContent = state.level;
        generateLevel(state.level);
        announce('Level ' + state.level + ' - More guards!');
      }

      function announce(text) {
        srAnnounce.textContent = text;
        setTimeout(() => srAnnounce.textContent = '', 1000);
      }

      function showOverlay(title, desc, showScore = false) {
        overlayTitle.textContent = title;
        overlayDesc.innerHTML = desc;
        if (showScore) {
          finalScoreEl.classList.remove('d-none');
          finalScoreEl.textContent = 'Total Loot: $' + state.score;
        } else {
          finalScoreEl.classList.add('d-none');
        }
        overlay.style.display = 'flex';
        startBtn.focus();
      }

      function hideOverlay() {
        overlay.style.display = 'none';
        canvas.focus();
      }

      function startGame() {
        state.running = true;
        state.paused = false;
        state.score = 0;
        state.level = 1;
        state.stealth = 0;
        scoreEl.textContent = '$0';
        levelEl.textContent = '1';
        guardsEl.textContent = '0';
        pauseBtn.textContent = 'Pause';
        generateLevel(1);
        hideOverlay();
        announce('Game started - sneak carefully!');
      }

      function pauseGame() {
        if (!state.running) return;
        state.paused = true;
        pauseBtn.textContent = 'Resume';
        showOverlay('⏸️ Paused', 'Press <strong>P</strong> or Resume to continue.', false);
        announce('Game paused');
      }

      function resumeGame() {
        if (!state.running) return;
        state.paused = false;
        pauseBtn.textContent = 'Pause';
        hideOverlay();
        announce('Game resumed');
      }

      function endGame(escaped) {
        state.running = false;

        if (state.score > highScore) {
          highScore = state.score;
          highEl.textContent = '$' + highScore;
          localStorage.setItem(HS_KEY, String(highScore));
        }

        if (escaped) {
          showOverlay('🎉 Escaped!', 'You got away with the loot! Amazing heist!', true);
        } else {
          showOverlay('🚨 Caught!', 'A guard spotted you! Try to stay in the shadows next time.', true);
        }

        startBtn.textContent = 'Try Again';
        announce(escaped ? 'You escaped!' : 'You got caught!');
      }

      // Game loop
      function loop(ts) {
        const dt = Math.min((ts - (state.lastTs || ts)) / 1000, 0.05);
        state.lastTs = ts;

        if (!state.paused) {
          update(dt);
        }
        draw(ts / 1000);

        requestAnimationFrame(loop);
      }

      // Input handlers
      function onKeyDown(e) {
        const key = e.key.toLowerCase();

        if (['w', 'arrowup'].includes(key)) { keys.up = true; e.preventDefault(); }
        if (['s', 'arrowdown'].includes(key)) { keys.down = true; e.preventDefault(); }
        if (['a', 'arrowleft'].includes(key)) { keys.left = true; e.preventDefault(); }
        if (['d', 'arrowright'].includes(key)) { keys.right = true; e.preventDefault(); }
        if (e.key === 'Shift') { keys.sneak = true; e.preventDefault(); }

        if (key === 'p') {
          if (!state.running) return;
          state.paused ? resumeGame() : pauseGame();
        }

        // Start game with movement keys
        if (!state.running && ['w','a','s','d','arrowup','arrowdown','arrowleft','arrowright'].includes(key)) {
          startGame();
        }
      }

      function onKeyUp(e) {
        const key = e.key.toLowerCase();
        if (['w', 'arrowup'].includes(key)) keys.up = false;
        if (['s', 'arrowdown'].includes(key)) keys.down = false;
        if (['a', 'arrowleft'].includes(key)) keys.left = false;
        if (['d', 'arrowright'].includes(key)) keys.right = false;
        if (e.key === 'Shift') keys.sneak = false;
      }

      document.addEventListener('keydown', onKeyDown, { passive: false });
      document.addEventListener('keyup', onKeyUp, { passive: true });

      // Button handlers
      startBtn.addEventListener('click', startGame);
      howBtn.addEventListener('click', () => {
        showOverlay('📖 How to Play',
          `<strong>WASD</strong> or <strong>Arrow Keys</strong> to move.<br>
           <strong>Shift</strong> to sneak (slower but quieter).<br>
           <strong>P</strong> to pause the game.<br><br>
           Stay in <strong>dark areas</strong> to hide from guards.<br>
           Collect all <strong>treasures</strong> then reach the <strong>exit</strong>!`, false);
      });

      pauseBtn.addEventListener('click', () => {
        if (!state.running) return;
        state.paused ? resumeGame() : pauseGame();
      });

      resetBtn.addEventListener('click', () => {
        highScore = 0;
        highEl.textContent = '$0';
        localStorage.setItem(HS_KEY, '0');
        announce('High score reset');
      });

      // Mobile controls
      function bindMobile(id, keyName) {
        const btn = document.getElementById(id);
        if (!btn) return;

        const start = (e) => {
          e.preventDefault();
          keys[keyName] = true;
          if (!state.running) startGame();
        };
        const end = (e) => {
          e.preventDefault();
          keys[keyName] = false;
        };

        btn.addEventListener('touchstart', start, { passive: false });
        btn.addEventListener('touchend', end, { passive: false });
        btn.addEventListener('mousedown', start);
        btn.addEventListener('mouseup', end);
        btn.addEventListener('mouseleave', end);
      }

      bindMobile('btnUp', 'up');
      bindMobile('btnDown', 'down');
      bindMobile('btnLeft', 'left');
      bindMobile('btnRight', 'right');
      bindMobile('btnSneak', 'sneak');

      // Pause on visibility change
      document.addEventListener('visibilitychange', () => {
        if (document.hidden && state.running && !state.paused) pauseGame();
      }, { passive: true });

      // Initial focus
      startBtn.focus();

      // Start loop
      requestAnimationFrame(loop);
    })();
  </script>

  <!-- Structured Data (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "VideoGame",
    "name": "Shadow Thief — Realistic Stealth Heist Game",
    "description": "A realistic stealth heist browser game. Sneak past guards, collect treasures, and escape undetected.",
    "genre": ["Stealth", "Action", "Puzzle"],
    "gamePlatform": "Web Browser",
    "applicationCategory": "Game",
    "operatingSystem": "Any",
    "inLanguage": "en",
    "playMode": "SinglePlayer",
    "numberOfPlayers": {
      "@type": "QuantitativeValue",
      "value": 1
    },
    "offers": {
      "@type": "Offer",
      "price": "0",
      "priceCurrency": "USD",
      "availability": "https://schema.org/InStock"
    },
    "author": {
      "@type": "Organization",
      "name": "Shadow Thief Games"
    }
  }
  </script>
</body>
</html>
