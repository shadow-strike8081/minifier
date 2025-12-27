<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />

  <!-- SEO -->
  <title>Ethical Hacking Guide - Security, Tools, and Techniques</title>
  <meta name="description" content="A comprehensive guide to Ethical Hacking. Learn about white hat hacking, cybersecurity tools, penetration testing, and how to secure digital assets.">
  <meta name="keywords" content="Ethical Hacking, Cybersecurity, Penetration Testing, White Hat, Kali Linux, Network Security, InfoSec">
  <meta name="author" content="Ethical Hacking Edu">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://example.com/">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://example.com/">
  <meta property="og:title" content="Ethical Hacking Guide - Security, Tools, and Techniques">
  <meta property="og:description" content="Learn the fundamentals of ethical hacking, the difference between white and black hat hackers, and essential security tools.">
  <meta property="og:image" content="Assets/1.avif">

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Ethical Hacking Guide">
  <meta name="twitter:description" content="Comprehensive resource for aspiring ethical hackers.">
  <meta name="twitter:image" content="Assets/1.avif">

  <!-- Preload hero (replace URL with optimized webp in production) -->
  <link rel="preload" as="image" href="Assets/1.avif">

  <!-- Minimal CSS (kept inline to avoid extra request; in production move to .css and minify) -->
  <style>
    :root{
      --primary:#00ff41;
      --bg:#0d1117;
      --card:#161b22;
      --muted:#9da8b3;
      --text:#c9d1d9;
      --success:#00ff41;
      --accent-border: rgba(0,255,65,0.12);
      --focus: 3px rgba(0,255,65,0.15);
      --radius: 12px;
    }

    /* Reset-ish */
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      background:var(--bg);
      color:var(--text);
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      line-height:1.45;
      -webkit-tap-highlight-color: transparent;
    }

    a{color:var(--primary); text-decoration:none}
    a:focus{outline: none; box-shadow: var(--focus); border-radius:6px}
    img{max-width:100%; height:auto; display:block}

    /* Navbar */
    nav {
      background: #161b22;
      border-bottom: 1px solid #30363d;
      position: sticky;
      top:0;
      z-index:50;
    }
    .container{max-width:1100px; margin:0 auto; padding:0 16px}
    .nav-inner {display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 0}
    .brand {font-family: "Courier New", monospace; color:var(--text); font-weight:700; display:flex; align-items:center; gap:10px}
    .brand .hacker { color: var(--primary) }
    .nav-links {display:flex; gap:16px; align-items:center}
    .nav-links a{color:var(--text); padding:8px; border-radius:6px}
    .nav-links a:hover, .nav-links a:focus{color:var(--primary); box-shadow: var(--focus)}

    /* Mobile toggle */
    .nav-toggle {display:none; background:transparent; border:1px solid #2b3036; color:var(--text); padding:8px; border-radius:8px}
    @media (max-width:800px){
      .nav-links{display:none; position:absolute; right:16px; top:56px; background:#0f1418; border:1px solid #24282c; padding:12px; flex-direction:column; width:220px; border-radius:10px}
      .nav-links.show{display:flex}
      .nav-toggle{display:inline-flex}
    }

    /* Hero */
    .hero {
      padding:72px 0;
      text-align:center;
      background:
        linear-gradient(rgba(13,17,23,0.92), rgba(13,17,23,0.96)),
        url('Assets/1.avif') center/cover no-repeat;
      border-bottom: 1px solid #30363d;
    }
    .hero h1{font-size: clamp(1.8rem, 4vw, 3.6rem); margin:0 0 8px; color:#fff; letter-spacing:1px}
    .hacker-text{color:var(--primary); font-family:'Courier New', monospace; font-weight:700}
    .lead{color:var(--muted); margin:0 0 18px}

    .btn {
      display:inline-block;
      background:transparent;
      color:var(--primary);
      border:2px solid var(--primary);
      padding:10px 22px;
      border-radius:10px;
      cursor:pointer;
      font-weight:600;
      transition: transform .12s ease, background .12s ease, color .12s ease;
    }
    .btn:hover{background:var(--primary); color:#000; transform:translateY(-3px)}
    .btn:focus{outline:none; box-shadow:var(--focus)}

    /* Sections */
    section{padding:48px 0}
    .section-title{display:inline-block; color:#f0f6fc; border-bottom:2px solid var(--primary); padding-bottom:8px; margin-bottom:22px; font-size:1.25rem}
    .grid{display:grid; gap:18px}
    .cols-3{grid-template-columns:repeat(3,1fr)}
    .cols-4{grid-template-columns:repeat(4,1fr)}
    @media (max-width:900px){ .cols-4{grid-template-columns:repeat(2,1fr)} .cols-3{grid-template-columns:repeat(1,1fr)} }

    /* Card */
    .card {
      background:var(--card);
      border:1px solid #30363d;
      padding:18px;
      border-radius:10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.4);
      transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }
    .card:hover{ transform: translateY(-6px); border-color:var(--primary); box-shadow: 0 12px 24px var(--accent-border) }
    .card h3{margin:0 0 8px; color:var(--primary); font-size:1.05rem}

    /* Terminal simulation */
    .terminal {
      background:#1e1e1e;
      border-radius:10px;
      overflow:hidden;
      border:1px solid #333;
      box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    .term-header{display:flex; align-items:center; gap:8px; padding:8px 12px; background:#2b2b2b}
    .dot{width:12px;height:12px;border-radius:50%}
    .dot.red{background:#ff5f56}
    .dot.yellow{background:#ffbd2e}
    .dot.green{background:#27c93f}
    .term-body{padding:14px; color:#cfcfcf; min-height:220px; max-height:320px; overflow:auto; font-family: 'Courier New', monospace; font-size:14px; background:linear-gradient(180deg,#151515,#1b1b1b)}
    .prompt{color:#fff; display:inline-block}
    .cursor{display:inline-block; width:10px; height:18px; background:var(--primary); animation:blink 1s steps(2) infinite; vertical-align:middle; margin-left:6px}
    @keyframes blink{0%,50%{opacity:1}51%,100%{opacity:0}}

    /* Form */
    form .field{display:flex; flex-direction:column; gap:8px; margin-bottom:12px}
    input[type="email"], select, input[type="text"]{
      background:#0c0d0e;
      border:1px solid #2b3036;
      color:var(--text);
      padding:10px 12px;
      border-radius:8px;
      font-size:14px;
    }
    label{font-size:0.9rem; color:var(--text)}
    .muted{color:var(--muted); font-size:0.9rem}
    .form-message{padding:12px; border-radius:8px; margin-top:10px; display:none}

    footer{background:#161b22; border-top:1px solid #30363d; padding:36px 0; color:var(--muted); text-align:center; font-size:0.95rem}
    footer a{color:var(--muted)}
    .sr-only{position:absolute; left:-10000px; width:1px; height:1px; overflow:hidden}

    /* accessibility helpers */
    :focus{outline:none}
    @media (prefers-reduced-motion:reduce){ *{animation:none !important; transition:none !important} }
  </style>
</head>
<body>

  <!-- Navigation -->
  <nav aria-label="Main navigation">
    <div class="container nav-inner">
      <a class="brand" href="#home">
        <span class="hacker">&lt; Mr. Optimizer</span>
      </a>

      <button class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="primaryNav" aria-label="Toggle navigation">Menu</button>

      <div id="primaryNav" class="nav-links" role="menubar">
        <a role="menuitem" href="#home">Home</a>
        <a role="menuitem" href="#about">About</a>
        <a role="menuitem" href="#types">Types</a>
        <a role="menuitem" href="#tools">Tools</a>
        <a role="menuitem" href="#simulation">Simulation</a>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <header id="home" class="hero" role="banner">
    <div class="container">
      <h1>Secure the <span class="hacker-text">System</span></h1>
      <p class="lead">Master the art of ethical hacking and penetration testing.</p>
      <a class="btn" href="#about">Start Learning</a>
    </div>
  </header>

  <!-- ABOUT -->
  <main>
    <section id="about" class="container" aria-labelledby="aboutHeading">
      <h2 id="aboutHeading" class="section-title">What is Ethical Hacking?</h2>
      <div class="grid cols-3" style="align-items:center;">
        <div>
          <p>Ethical hacking, also known as <strong>white hat</strong> hacking, involves authorized attempts to gain unauthorized access to a computer system, application, or data. Ethical hackers use their skills to improve security by discovering vulnerabilities before bad actors can exploit them.</p>
          <p>Organizations hire ethical hackers to perform penetration testing and security assessments to ensure their digital assets are secure against cyber threats.</p>
        </div>
        <figure>
          <!-- Use an optimized image (webp) in production. width/height set to reduce layout shift -->
          <img src="Assets/1.avif" alt="Illustration of cybersecurity and hacking concepts" width="900" height="600" loading="lazy">
          <figcaption class="muted" style="margin-top:8px">Cyber security concept illustration</figcaption>
        </figure>
        <div>
          <p class="muted"><strong>Remember:</strong> Always have written authorization before testing any systems that are not yours. Unauthorized access is illegal.</p>
        </div>
      </div>
    </section>

    <!-- Types -->
    <section id="types" aria-labelledby="typesHeading" style="background:#0d1117">
      <div class="container">
        <h2 id="typesHeading" class="section-title">Types of Hackers</h2>
        <div class="grid cols-3" style="margin-top:18px">
          <article class="card" aria-labelledby="whiteHat">
            <h3 id="whiteHat">White Hat</h3>
            <p class="muted">Ethical hackers working with permission to find vulnerabilities and improve security. They follow laws and ethical guidelines.</p>
          </article>

          <article class="card" aria-labelledby="greyHat">
            <h3 id="greyHat" style="color:#d8d8d8">Grey Hat</h3>
            <p class="muted">May violate ethical standards or laws without malicious intent. Could disclose vulnerabilities publicly without permission.</p>
          </article>

          <article class="card" aria-labelledby="blackHat">
            <h3 id="blackHat" style="color:#ff6b6b">Black Hat</h3>
            <p class="muted">Malicious hackers who exploit systems for personal gain or damage. Their actions are illegal and unethical.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Tools -->
    <section id="tools" class="container" aria-labelledby="toolsHeading">
  <h2 id="toolsHeading" class="section-title">Essential Tools</h2>

  <!-- Parent list wrapper -->
  <div class="grid cols-4" style="margin-top:18px" role="list">
    
    <div class="card" role="listitem">
      <h3>Kali Linux</h3>
      <p class="muted">The most popular distribution for penetration testing and security auditing.</p>
    </div>

    <div class="card" role="listitem">
      <h3>Metasploit</h3>
      <p class="muted">A framework for developing and executing exploit code against remote targets.</p>
    </div>

    <div class="card" role="listitem">
      <h3>Wireshark</h3>
      <p class="muted">A powerful packet analyzer to inspect network traffic and diagnose issues.</p>
    </div>

    <div class="card" role="listitem">
      <h3>Nmap</h3>
      <p class="muted">Network Mapper for discovery and security auditing of networks and hosts.</p>
    </div>

  </div>
</section>

    <!-- Simulation -->
    <section id="simulation" style="background:#111;" aria-labelledby="simHeading">
      <div class="container">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px; align-items:start">
          <div>
            <h2 id="simHeading" class="section-title">Interactive Terminal</h2>
            <p class="muted">A safe simulated terminal. Type <code>help</code> to see commands.</p>

            <label for="term-input" class="sr-only">Terminal command input</label>
            <div style="display:flex; gap:8px; margin-top:8px;">
              <input aria-label="Terminal command" id="term-input" type="text" placeholder="Enter command..." style="flex:1; background:#0c0d0e; border:1px solid #2b3036; color:var(--success); padding:10px 12px; border-radius:8px; font-family: 'Courier New', monospace;">
              <button class="btn" id="execBtn" aria-controls="terminal-output">Execute</button>
            </div>

            <p class="muted" style="margin-top:12px"><strong>Commands:</strong> <code>help</code>, <code>nmap</code>, <code>whoami</code>, <code>clear</code></p>
          </div>

          <div>
            <div class="terminal" aria-live="polite" aria-atomic="false">
              <div class="term-header" aria-hidden="true">
                <span class="dot red" aria-hidden="true"></span>
                <span class="dot yellow" aria-hidden="true"></span>
                <span class="dot green" aria-hidden="true"></span>
                <span style="margin-left:8px; color:#9aa6b2; font-size:13px">root@kali:~</span>
              </div>

              <div id="terminal-output" class="term-body" role="log">
                <div>Welcome to the Ethical Hacking Simulator v1.0</div>
                <div>Type <code>help</code> for available commands.</div>
                <div class="mt-2"><span class="prompt">root@kali:~#</span> <span class="cursor" aria-hidden="true"></span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact (Simulated) -->
    <section id="contact" class="container" aria-labelledby="contactHeading">
      <h2 id="contactHeading" class="section-title">Join the Community</h2>

      <div style="max-width:760px; margin:0 auto;">
        <div class="card">
          <form id="contactForm" novalidate>
            <div class="field">
              <label for="email">Email address</label>
              <input id="email" name="email" type="email" inputmode="email" autocomplete="email" required aria-required="true" placeholder="you@example.com">
            </div>

            <div class="field">
              <label for="interest">Area of Interest</label>
              <select id="interest" name="interest" aria-label="Area of interest">
                <option>Penetration Testing</option>
                <option>Network Defense</option>
                <option>Cryptography</option>
                <option>Malware Analysis</option>
              </select>
            </div>

            <button class="btn" type="submit" aria-live="polite">Subscribe (Simulated)</button>

            <div id="form-message" class="form-message" role="status" aria-live="polite"></div>
          </form>
        </div>
      </div>

    </section>
  </main>

  <!-- Footer -->
  <footer>
    <div class="container">
      <p>&copy; <span id="year"></span> Ethical Hacking Education. All rights reserved.</p>
      <p class="muted">Disclaimer: This website is for educational purposes only. We do not condone illegal activities.</p>
      <div style="margin-top:10px">
        <a href="#" style="margin-right:12px">Privacy Policy</a>
        <a href="#">Terms of Service</a>
      </div>
    </div>
  </footer>

  <!-- Minimal JS: deferred to avoid blocking -->
  <script>
    // Small helpers and event wiring. No external libs.
    (function () {
      'use strict';

      // Set year in footer
      document.getElementById('year').textContent = new Date().getFullYear();

      // Mobile nav toggle
      var navToggle = document.getElementById('navToggle');
      var primaryNav = document.getElementById('primaryNav');
      navToggle.addEventListener('click', function () {
        var expanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', !expanded);
        primaryNav.classList.toggle('show');
        primaryNav.setAttribute('aria-hidden', expanded);
      });

      // Terminal simulation
      var terminalOutput = document.getElementById('terminal-output');
      var termInput = document.getElementById('term-input');
      var execBtn = document.getElementById('execBtn');

      function appendLine(html, className) {
        var el = document.createElement('div');
        if (className) el.className = className;
        el.innerHTML = html;
        // insert before the last prompt row if present (keeps cursor at end)
        terminalOutput.insertBefore(el, terminalOutput.lastElementChild);
        terminalOutput.scrollTop = terminalOutput.scrollHeight;
      }

      function printPrompt(cmd) {
        appendLine('<span class="prompt">root@kali:~#</span> ' + escapeHtml(cmd));
      }

      function escapeHtml(str){
        if (!str) return '';
        return String(str).replace(/[&<>"]/g, function(s){
          return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[s];
        });
      }

      function processCommand(command) {
        command = (command || '').trim().toLowerCase();

        if (command === '') {
          appendLine(''); return;
        }

        printPrompt(command);

        // Simulated responses (instant; kept small delay to mimic real terminal)
        setTimeout(function () {
          switch (command) {
            case 'help':
              appendLine('Available commands:<br>- help: Show this menu<br>- nmap: Simulate network scan<br>- whoami: Print current user<br>- clear: Clear terminal');
              break;
            case 'nmap':
              appendLine('Starting Nmap 7.92 ( https://nmap.org )<br>Scanning localhost (127.0.0.1)...<br>Discovered open port 80/tcp on 127.0.0.1<br>Discovered open port 443/tcp on 127.0.0.1<br>Discovered open port 22/tcp on 127.0.0.1<br><br>Nmap done: 1 IP address (1 host up) scanned in 1.42 seconds');
              break;
            case 'whoami':
              appendLine('root');
              break;
            case 'clear':
              // restore initial prompt line
              terminalOutput.innerHTML = '<div>Welcome to the Ethical Hacking Simulator v1.0</div><div>Type <code>help</code> for available commands.</div><div class="mt-2"><span class="prompt">root@kali:~#</span> <span class="cursor" aria-hidden="true"></span></div>';
              break;
            default:
              appendLine('bash: ' + escapeHtml(command) + ': command not found');
          }
        }, 250);
      }

      // Execute handlers
      execBtn.addEventListener('click', function () {
        var cmd = termInput.value;
        processCommand(cmd);
        termInput.value = '';
        termInput.focus();
      });

      termInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          var cmd = termInput.value;
          processCommand(cmd);
          termInput.value = '';
        }
      });

      // Contact form simulation
      var contactForm = document.getElementById('contactForm');
      var formMessage = document.getElementById('form-message');

      contactForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var email = document.getElementById('email').value;
        if (!email) {
          formMessage.style.display = 'block';
          formMessage.style.background = '#3a2a2a';
          formMessage.style.color = '#ffbd2e';
          formMessage.textContent = 'Please enter a valid email address.';
          return;
        }

        formMessage.style.display = 'block';
        formMessage.style.background = '#3a2a2a';
        formMessage.style.color = '#ffbd2e';
        formMessage.textContent = 'Connecting to server...';

        setTimeout(function () {
          formMessage.style.background = '#08190f';
          formMessage.style.color = '#00ff41';
          formMessage.innerHTML = '<strong>Success!</strong> Thank you for subscribing with ' + escapeHtml(email) + '.<br><small>(Note: This was processed by JavaScript; no email was sent)</small>';
          contactForm.reset();
        }, 1100);
      });

      // Keyboard accessibility: focus management for nav
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          primaryNav.classList.remove('show');
          primaryNav.setAttribute('aria-hidden', 'true');
          navToggle.setAttribute('aria-expanded', 'false');
        }
      });

    })();
  </script>
</body>
</html>
