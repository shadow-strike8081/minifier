<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="theme-color" content="#0b1220" />
  <meta name="color-scheme" content="light" />

  <title>SH Designing — Website Design & UI/UX Studio</title>
  <meta name="description" content="SH Designing is a modern website design studio crafting fast, accessible, SEO-ready websites. UI/UX, responsive design, landing pages, and performance optimization." />
  <meta name="robots" content="index,follow,max-image-preview:large" />
  <meta name="author" content="SH Designing" />

  <link rel="canonical" href="https://shdesigning.com/" />

  <!-- Open Graph / Twitter -->
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="SH Designing" />
  <meta property="og:title" content="SH Designing — Website Design & UI/UX Studio" />
  <meta property="og:description" content="Fast, accessible, SEO-ready websites with modern UI/UX." />
  <meta property="og:url" content="https://shdesigning.com/" />
  <meta property="og:image" content="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1200' height='630'%3E%3Crect width='1200' height='630' fill='%230b1220'/%3E%3Ctext x='60' y='180' font-size='86' fill='%23ffffff' font-family='Arial, Helvetica, sans-serif'%3ESH Designing%3C/text%3E%3Ctext x='60' y='270' font-size='42' fill='%23a8b3cf' font-family='Arial, Helvetica, sans-serif'%3EWebsite Design %26 UI/UX Studio%3C/text%3E%3Cpath d='M60 330h1080' stroke='%2322c55e' stroke-width='8'/%3E%3Ctext x='60' y='410' font-size='34' fill='%23c7d2fe' font-family='Arial, Helvetica, sans-serif'%3EFast. Accessible. SEO-ready.%3C/text%3E%3C/svg%3E" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="SH Designing — Website Design & UI/UX Studio" />
  <meta name="twitter:description" content="Fast, accessible, SEO-ready websites with modern UI/UX." />
  <meta name="twitter:image" content="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1200' height='630'%3E%3Crect width='1200' height='630' fill='%230b1220'/%3E%3Ctext x='60' y='180' font-size='86' fill='%23ffffff' font-family='Arial, Helvetica, sans-serif'%3ESH Designing%3C/text%3E%3Ctext x='60' y='270' font-size='42' fill='%23a8b3cf' font-family='Arial, Helvetica, sans-serif'%3EWebsite Design %26 UI/UX Studio%3C/text%3E%3Cpath d='M60 330h1080' stroke='%2322c55e' stroke-width='8'/%3E%3Ctext x='60' y='410' font-size='34' fill='%23c7d2fe' font-family='Arial, Helvetica, sans-serif'%3EFast. Accessible. SEO-ready.%3C/text%3E%3C/svg%3E" />

  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230b1220'/%3E%3Cpath d='M18 40c0-10 8-18 18-18h10' fill='none' stroke='%2322c55e' stroke-width='6' stroke-linecap='round'/%3E%3Cpath d='M18 42h28' stroke='%23c7d2fe' stroke-width='6' stroke-linecap='round'/%3E%3C/svg%3E" />

  <style>
    /* Tiny accessibility + performance-friendly additions */
    :focus-visible { outline: 3px solid #22c55e; outline-offset: 3px; }
    .skip-link { position: absolute; left: -9999px; top: 0; }
    .skip-link:focus { left: 0; top: 0; z-index: 50; }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto !important; }
      * { transition: none !important; animation: none !important; }
    }
  </style>

  <!-- Structured data (SEO) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "SH Designing",
    "url": "https://shdesigning.com/",
    "logo": "https://shdesigning.com/#logo",
    "description": "Website design & UI/UX studio building fast, accessible, SEO-ready sites.",
    "sameAs": [],
    "contactPoint": [{
      "@type": "ContactPoint",
      "contactType": "customer support",
      "email": "hello@shdesigning.com",
      "availableLanguage": ["en"]
    }]
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "SH Designing",
    "url": "https://shdesigning.com/",
    "potentialAction": {
      "@type": "SearchAction",
      "target": "https://shdesigning.com/?q={search_term_string}",
      "query-input": "required name=search_term_string"
    }
  }
  </script>

  <!-- Tailwind CSS (required) -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-950 text-slate-100 antialiased">
  <a href="#main" class="skip-link bg-slate-900 text-slate-50 px-4 py-3 rounded-br-xl shadow">Skip to content</a>

  <header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/80 backdrop-blur supports-[backdrop-filter]:bg-slate-950/60">
    <div class="mx-auto max-w-6xl px-4">
      <div class="flex h-16 items-center justify-between">
        <a id="logo" href="#top" class="flex items-center gap-3 font-semibold tracking-tight" aria-label="SH Designing home">
          <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-500/15 ring-1 ring-emerald-400/30">
            <svg viewBox="0 0 24 24" class="h-6 w-6" role="img" aria-label="SH Designing mark">
              <path d="M4 15c0-6 5-11 11-11h5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" />
              <path d="M4 17h16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" opacity="0.9" />
            </svg>
          </span>
          <span class="text-base sm:text-lg">SH Designing</span>
          <span class="hidden md:inline text-sm font-medium text-slate-300">Website Design • UI/UX</span>
        </a>

        <nav class="hidden md:block" aria-label="Primary">
          <ul class="flex items-center gap-6 text-sm text-slate-200">
            <li><a class="hover:text-white focus-visible:text-white" href="#services">Services</a></li>
            <li><a class="hover:text-white focus-visible:text-white" href="#process">Process</a></li>
            <li><a class="hover:text-white focus-visible:text-white" href="#work">Work</a></li>
            <li><a class="hover:text-white focus-visible:text-white" href="#pricing">Pricing</a></li>
            <li><a class="hover:text-white focus-visible:text-white" href="#contact">Contact</a></li>
          </ul>
        </nav>

        <div class="flex items-center gap-3">
          <a href="#contact" class="hidden sm:inline-flex items-center justify-center rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-100 focus-visible:outline">Get a Quote</a>
          <button id="menuBtn" class="md:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl ring-1 ring-white/15 hover:bg-white/5" aria-label="Open menu" aria-controls="mobileMenu" aria-expanded="false">
            <svg viewBox="0 0 24 24" class="h-5 w-5" aria-hidden="true">
              <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div id="mobileMenu" class="md:hidden hidden border-t border-white/10">
      <nav class="mx-auto max-w-6xl px-4 py-4" aria-label="Mobile">
        <ul class="grid gap-2 text-sm text-slate-200">
          <li><a class="block rounded-xl px-3 py-2 hover:bg-white/5" href="#services">Services</a></li>
          <li><a class="block rounded-xl px-3 py-2 hover:bg-white/5" href="#process">Process</a></li>
          <li><a class="block rounded-xl px-3 py-2 hover:bg-white/5" href="#work">Work</a></li>
          <li><a class="block rounded-xl px-3 py-2 hover:bg-white/5" href="#pricing">Pricing</a></li>
          <li><a class="block rounded-xl px-3 py-2 hover:bg-white/5" href="#contact">Contact</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main id="main">
    <section id="top" class="relative">
      <div class="absolute inset-0 -z-10">
        <div class="absolute inset-0 bg-[radial-gradient(900px_420px_at_20%_10%,rgba(34,197,94,0.18),transparent_60%),radial-gradient(900px_420px_at_85%_20%,rgba(99,102,241,0.18),transparent_60%),radial-gradient(900px_420px_at_50%_90%,rgba(14,165,233,0.10),transparent_60%)]"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-slate-950 via-slate-950/90 to-slate-950"></div>
      </div>

      <div class="mx-auto max-w-6xl px-4 pt-14 pb-10 sm:pt-20 sm:pb-14">
        <div class="grid items-center gap-10 lg:grid-cols-12">
          <div class="lg:col-span-7">
            <p class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1 text-xs font-medium text-slate-200 ring-1 ring-white/10">
              <span class="inline-block h-2 w-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
              Website Designing for performance, accessibility & SEO
            </p>
            <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-white sm:text-5xl">
              SH Designing builds modern websites that load fast and rank well.
            </h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-200">
              We design clean, responsive interfaces and ship production-ready pages with best-practice SEO, accessibility, and performance tuning.
            </p>
            <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
              <a href="#pricing" class="inline-flex items-center justify-center rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-slate-950 hover:bg-emerald-400">
                View Packages
              </a>
              <a href="#work" class="inline-flex items-center justify-center rounded-xl bg-white/5 px-5 py-3 text-sm font-semibold text-white ring-1 ring-white/10 hover:bg-white/10">
                See Recent Work
              </a>
              <a href="#contact" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold text-slate-200 hover:text-white">
                Talk to a Designer
              </a>
            </div>

            <dl class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-4" aria-label="Highlights">
              <div class="rounded-2xl bg-white/5 p-4 ring-1 ring-white/10">
                <dt class="text-xs text-slate-300">Performance</dt>
                <dd class="mt-1 text-xl font-bold text-white">100</dd>
                <dd class="text-xs text-slate-300">Lighthouse-first builds</dd>
              </div>
              <div class="rounded-2xl bg-white/5 p-4 ring-1 ring-white/10">
                <dt class="text-xs text-slate-300">Responsive</dt>
                <dd class="mt-1 text-xl font-bold text-white">Mobile+</dd>
                <dd class="text-xs text-slate-300">All devices supported</dd>
              </div>
              <div class="rounded-2xl bg-white/5 p-4 ring-1 ring-white/10">
                <dt class="text-xs text-slate-300">Accessibility</dt>
                <dd class="mt-1 text-xl font-bold text-white">WCAG</dd>
                <dd class="text-xs text-slate-300">Keyboard & ARIA</dd>
              </div>
              <div class="rounded-2xl bg-white/5 p-4 ring-1 ring-white/10">
                <dt class="text-xs text-slate-300">SEO</dt>
                <dd class="mt-1 text-xl font-bold text-white">On-page</dd>
                <dd class="text-xs text-slate-300">Schema + metadata</dd>
              </div>
            </dl>
          </div>

          <div class="lg:col-span-5">
            <div class="rounded-3xl bg-white/5 p-5 ring-1 ring-white/10">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-semibold text-white">Design Preview</p>
                  <p class="text-xs text-slate-300">Component-based, reusable sections</p>
                </div>
                <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-200 ring-1 ring-emerald-400/20">Live</span>
              </div>

              <div class="mt-5 overflow-hidden rounded-2xl bg-slate-950 ring-1 ring-white/10">
                <div class="flex items-center gap-2 border-b border-white/10 bg-slate-950 px-4 py-3">
                  <span class="h-2.5 w-2.5 rounded-full bg-red-400/80" aria-hidden="true"></span>
                  <span class="h-2.5 w-2.5 rounded-full bg-amber-300/80" aria-hidden="true"></span>
                  <span class="h-2.5 w-2.5 rounded-full bg-emerald-300/80" aria-hidden="true"></span>
                  <span class="ml-3 text-xs text-slate-300">shdesigning.com</span>
                </div>
                <div class="p-4">
                  <div class="grid gap-3">
                    <div class="h-8 w-2/3 rounded-xl bg-white/10" aria-hidden="true"></div>
                    <div class="h-3 w-full rounded bg-white/10" aria-hidden="true"></div>
                    <div class="h-3 w-11/12 rounded bg-white/10" aria-hidden="true"></div>
                    <div class="mt-2 grid grid-cols-3 gap-3">
                      <div class="h-20 rounded-2xl bg-white/10" aria-hidden="true"></div>
                      <div class="h-20 rounded-2xl bg-white/10" aria-hidden="true"></div>
                      <div class="h-20 rounded-2xl bg-white/10" aria-hidden="true"></div>
                    </div>
                    <div class="mt-2 flex items-center gap-3">
                      <div class="h-10 w-28 rounded-xl bg-emerald-500/80" aria-hidden="true"></div>
                      <div class="h-10 w-28 rounded-xl bg-white/10" aria-hidden="true"></div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <div class="rounded-2xl bg-white/5 p-4 ring-1 ring-white/10">
                  <p class="text-sm font-semibold text-white">SEO-ready</p>
                  <p class="mt-1 text-xs leading-relaxed text-slate-300">Semantic structure, metadata, and schema built in.</p>
                </div>
                <div class="rounded-2xl bg-white/5 p-4 ring-1 ring-white/10">
                  <p class="text-sm font-semibold text-white">Conversion-focused</p>
                  <p class="mt-1 text-xs leading-relaxed text-slate-300">Clear CTAs, trust sections, and streamlined forms.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="services" class="border-t border-white/10">
      <div class="mx-auto max-w-6xl px-4 py-14">
        <div class="max-w-2xl">
          <h2 class="text-2xl font-bold text-white">Website Designing services</h2>
          <p class="mt-2 text-sm leading-relaxed text-slate-200">Everything you need for a professional presence — from visual design to technical delivery.</p>
        </div>

        <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
          <article class="rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <h3 class="text-base font-semibold text-white">UI/UX Design</h3>
            <p class="mt-2 text-sm text-slate-200">Wireframes, design systems, and polished interfaces that feel effortless.</p>
            <ul class="mt-4 space-y-2 text-sm text-slate-300 list-disc pl-5">
              <li>Information architecture</li>
              <li>High-contrast, readable layouts</li>
              <li>Reusable components</li>
            </ul>
          </article>

          <article class="rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <h3 class="text-base font-semibold text-white">Responsive Development</h3>
            <p class="mt-2 text-sm text-slate-200">Mobile-first pages built to work on every screen size and input method.</p>
            <ul class="mt-4 space-y-2 text-sm text-slate-300 list-disc pl-5">
              <li>Fast-loading sections</li>
              <li>Touch-friendly UI</li>
              <li>Accessible navigation</li>
            </ul>
          </article>

          <article class="rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <h3 class="text-base font-semibold text-white">SEO & Performance</h3>
            <p class="mt-2 text-sm text-slate-200">On-page SEO, structured data, and Lighthouse-first improvements.</p>
            <ul class="mt-4 space-y-2 text-sm text-slate-300 list-disc pl-5">
              <li>Metadata + canonical</li>
              <li>Schema.org JSON-LD</li>
              <li>Core Web Vitals mindset</li>
            </ul>
          </article>

          <article class="rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <h3 class="text-base font-semibold text-white">Landing Pages</h3>
            <p class="mt-2 text-sm text-slate-200">High-converting pages for ads, products, and launches.</p>
            <ul class="mt-4 space-y-2 text-sm text-slate-300 list-disc pl-5">
              <li>Clear value proposition</li>
              <li>Conversion tracking readiness</li>
              <li>Clean, minimal UI</li>
            </ul>
          </article>

          <article class="rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <h3 class="text-base font-semibold text-white">Branding Support</h3>
            <p class="mt-2 text-sm text-slate-200">Typography, color palettes, and style direction aligned with your audience.</p>
            <ul class="mt-4 space-y-2 text-sm text-slate-300 list-disc pl-5">
              <li>Logo placement & usage</li>
              <li>Consistency guidelines</li>
              <li>Micro-interactions</li>
            </ul>
          </article>

          <article class="rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <h3 class="text-base font-semibold text-white">Maintenance</h3>
            <p class="mt-2 text-sm text-slate-200">We keep your site updated, healthy, and improving over time.</p>
            <ul class="mt-4 space-y-2 text-sm text-slate-300 list-disc pl-5">
              <li>Content updates</li>
              <li>Accessibility checks</li>
              <li>Performance reviews</li>
            </ul>
          </article>
        </div>
      </div>
    </section>

    <section id="process" class="border-t border-white/10">
      <div class="mx-auto max-w-6xl px-4 py-14">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
          <div class="max-w-2xl">
            <h2 class="text-2xl font-bold text-white">A simple, transparent process</h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-200">You’ll always know what’s happening, what’s next, and what you’ll receive.</p>
          </div>
          <div class="text-sm text-slate-300">
            <p><span class="font-semibold text-white">Typical timeline:</span> 5–14 days</p>
          </div>
        </div>

        <ol class="mt-8 grid gap-4 lg:grid-cols-4" aria-label="Design process">
          <li class="rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <p class="text-xs font-semibold text-emerald-200">Step 1</p>
            <h3 class="mt-2 text-base font-semibold text-white">Discovery</h3>
            <p class="mt-2 text-sm text-slate-200">Goals, audience, content, and competitor notes.</p>
          </li>
          <li class="rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <p class="text-xs font-semibold text-emerald-200">Step 2</p>
            <h3 class="mt-2 text-base font-semibold text-white">Wireframe + UI</h3>
            <p class="mt-2 text-sm text-slate-200">Layout, hierarchy, and visual direction.</p>
          </li>
          <li class="rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <p class="text-xs font-semibold text-emerald-200">Step 3</p>
            <h3 class="mt-2 text-base font-semibold text-white">Build</h3>
            <p class="mt-2 text-sm text-slate-200">Responsive, accessible sections with SEO basics.</p>
          </li>
          <li class="rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <p class="text-xs font-semibold text-emerald-200">Step 4</p>
            <h3 class="mt-2 text-base font-semibold text-white">Launch</h3>
            <p class="mt-2 text-sm text-slate-200">Final QA, performance pass, and handover.</p>
          </li>
        </ol>
      </div>
    </section>

    <section id="work" class="border-t border-white/10">
      <div class="mx-auto max-w-6xl px-4 py-14">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
          <div>
            <h2 class="text-2xl font-bold text-white">Selected work</h2>
            <p class="mt-2 text-sm text-slate-200">A few example layouts (mock projects) to show style options.</p>
          </div>
          <div class="flex flex-wrap items-center gap-2" aria-label="Work filters">
            <button class="filterBtn rounded-xl bg-white/5 px-3 py-2 text-sm font-semibold text-slate-200 ring-1 ring-white/10 hover:bg-white/10" data-filter="all" aria-pressed="true">All</button>
            <button class="filterBtn rounded-xl bg-white/5 px-3 py-2 text-sm font-semibold text-slate-200 ring-1 ring-white/10 hover:bg-white/10" data-filter="landing" aria-pressed="false">Landing</button>
            <button class="filterBtn rounded-xl bg-white/5 px-3 py-2 text-sm font-semibold text-slate-200 ring-1 ring-white/10 hover:bg-white/10" data-filter="business" aria-pressed="false">Business</button>
            <button class="filterBtn rounded-xl bg-white/5 px-3 py-2 text-sm font-semibold text-slate-200 ring-1 ring-white/10 hover:bg-white/10" data-filter="portfolio" aria-pressed="false">Portfolio</button>
          </div>
        </div>

        <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3" id="workGrid">
          <article class="workCard rounded-3xl bg-white/5 p-5 ring-1 ring-white/10" data-tags="landing">
            <h3 class="text-base font-semibold text-white">Greenline SaaS</h3>
            <p class="mt-1 text-sm text-slate-200">Hero-led landing page with strong CTA and social proof.</p>
            <p class="mt-3 text-xs font-semibold text-emerald-200">Tags: Landing</p>
          </article>
          <article class="workCard rounded-3xl bg-white/5 p-5 ring-1 ring-white/10" data-tags="business">
            <h3 class="text-base font-semibold text-white">City Dental</h3>
            <p class="mt-1 text-sm text-slate-200">Local business layout with appointment-focused sections.</p>
            <p class="mt-3 text-xs font-semibold text-emerald-200">Tags: Business</p>
          </article>
          <article class="workCard rounded-3xl bg-white/5 p-5 ring-1 ring-white/10" data-tags="portfolio">
            <h3 class="text-base font-semibold text-white">Creator Portfolio</h3>
            <p class="mt-1 text-sm text-slate-200">Minimal, typography-led personal website with projects.</p>
            <p class="mt-3 text-xs font-semibold text-emerald-200">Tags: Portfolio</p>
          </article>
          <article class="workCard rounded-3xl bg-white/5 p-5 ring-1 ring-white/10" data-tags="landing,business">
            <h3 class="text-base font-semibold text-white">Fitness Studio</h3>
            <p class="mt-1 text-sm text-slate-200">Class schedule preview and lead capture form placement.</p>
            <p class="mt-3 text-xs font-semibold text-emerald-200">Tags: Landing, Business</p>
          </article>
          <article class="workCard rounded-3xl bg-white/5 p-5 ring-1 ring-white/10" data-tags="business">
            <h3 class="text-base font-semibold text-white">Smart Consultancy</h3>
            <p class="mt-1 text-sm text-slate-200">Trust-first layout with services, case studies, and CTA.</p>
            <p class="mt-3 text-xs font-semibold text-emerald-200">Tags: Business</p>
          </article>
          <article class="workCard rounded-3xl bg-white/5 p-5 ring-1 ring-white/10" data-tags="portfolio,landing">
            <h3 class="text-base font-semibold text-white">Photographer One-Page</h3>
            <p class="mt-1 text-sm text-slate-200">Gallery-focused single-page with clear booking CTA.</p>
            <p class="mt-3 text-xs font-semibold text-emerald-200">Tags: Portfolio, Landing</p>
          </article>
        </div>

        <div class="mt-10 rounded-3xl bg-gradient-to-r from-emerald-500/15 via-indigo-500/10 to-sky-500/10 p-6 ring-1 ring-white/10">
          <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
              <h3 class="text-lg font-bold text-white">Want this style for your brand?</h3>
              <p class="mt-1 text-sm text-slate-200">Send your requirements and we’ll suggest the best layout + package.</p>
            </div>
            <a href="#contact" class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-semibold text-slate-900 hover:bg-slate-100">Start a Project</a>
          </div>
        </div>
      </div>
    </section>

    <section id="pricing" class="border-t border-white/10">
      <div class="mx-auto max-w-6xl px-4 py-14">
        <div class="max-w-2xl">
          <h2 class="text-2xl font-bold text-white">Pricing packages</h2>
          <p class="mt-2 text-sm text-slate-200">Simple packages for common needs. Custom quotes available.</p>
        </div>

        <div class="mt-8 grid gap-4 lg:grid-cols-3">
          <article class="rounded-3xl bg-white/5 p-7 ring-1 ring-white/10">
            <h3 class="text-base font-semibold text-white">Starter</h3>
            <p class="mt-2 text-sm text-slate-200">Perfect for a clean online presence.</p>
            <p class="mt-4 text-3xl font-extrabold text-white">$199</p>
            <ul class="mt-5 space-y-2 text-sm text-slate-300 list-disc pl-5">
              <li>Single-page design</li>
              <li>Responsive layout</li>
              <li>Basic SEO metadata</li>
            </ul>
            <a href="#contact" class="mt-6 inline-flex w-full items-center justify-center rounded-xl bg-white/5 px-4 py-3 text-sm font-semibold text-white ring-1 ring-white/10 hover:bg-white/10">Choose Starter</a>
          </article>

          <article class="rounded-3xl bg-emerald-500/10 p-7 ring-1 ring-emerald-400/25">
            <div class="flex items-center justify-between">
              <h3 class="text-base font-semibold text-white">Pro</h3>
              <span class="rounded-full bg-emerald-500 px-3 py-1 text-xs font-semibold text-slate-950">Popular</span>
            </div>
            <p class="mt-2 text-sm text-slate-200">Great for businesses that want to rank and convert.</p>
            <p class="mt-4 text-3xl font-extrabold text-white">$399</p>
            <ul class="mt-5 space-y-2 text-sm text-slate-200 list-disc pl-5">
              <li>Up to 5 sections + CTA strategy</li>
              <li>Schema + Open Graph</li>
              <li>Performance and accessibility checklist</li>
            </ul>
            <a href="#contact" class="mt-6 inline-flex w-full items-center justify-center rounded-xl bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 hover:bg-emerald-400">Choose Pro</a>
          </article>

          <article class="rounded-3xl bg-white/5 p-7 ring-1 ring-white/10">
            <h3 class="text-base font-semibold text-white">Premium</h3>
            <p class="mt-2 text-sm text-slate-200">For brands needing more content and iterations.</p>
            <p class="mt-4 text-3xl font-extrabold text-white">$699</p>
            <ul class="mt-5 space-y-2 text-sm text-slate-300 list-disc pl-5">
              <li>Multi-section single page + custom components</li>
              <li>Copy polish (light)</li>
              <li>Launch QA + support</li>
            </ul>
            <a href="#contact" class="mt-6 inline-flex w-full items-center justify-center rounded-xl bg-white/5 px-4 py-3 text-sm font-semibold text-white ring-1 ring-white/10 hover:bg-white/10">Choose Premium</a>
          </article>
        </div>

        <div class="mt-8 rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
          <h3 class="text-base font-semibold text-white">What you get (every package)</h3>
          <div class="mt-4 grid gap-3 md:grid-cols-3 text-sm text-slate-200">
            <p class="rounded-2xl bg-slate-950/40 p-4 ring-1 ring-white/10">Semantic HTML structure (SEO-friendly)</p>
            <p class="rounded-2xl bg-slate-950/40 p-4 ring-1 ring-white/10">Accessible components (labels, focus states)</p>
            <p class="rounded-2xl bg-slate-950/40 p-4 ring-1 ring-white/10">Performance-first assets (no heavy images)</p>
          </div>
        </div>
      </div>
    </section>

    <section aria-labelledby="faqTitle" class="border-t border-white/10">
      <div class="mx-auto max-w-6xl px-4 py-14">
        <h2 id="faqTitle" class="text-2xl font-bold text-white">FAQ</h2>
        <div class="mt-6 grid gap-4 lg:grid-cols-2">
          <details class="group rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <summary class="cursor-pointer list-none font-semibold text-white">Do you provide SEO?</summary>
            <p class="mt-3 text-sm text-slate-200">Yes. This page includes on-page SEO basics: title/description, Open Graph, canonical URL, and structured data. We also structure headings and content for clarity.</p>
          </details>
          <details class="group rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <summary class="cursor-pointer list-none font-semibold text-white">Can you make Lighthouse score 100%?</summary>
            <p class="mt-3 text-sm text-slate-200">We design for it: minimal assets, good contrast, labels, and no unnecessary scripts. Final scores can vary by hosting and third-party embeds, but our builds aim for top metrics.</p>
          </details>
          <details class="group rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <summary class="cursor-pointer list-none font-semibold text-white">Do you only build single-page sites?</summary>
            <p class="mt-3 text-sm text-slate-200">We can build multi-page websites too. This demo is a single-page layout because it’s fast to launch and ideal for many small businesses.</p>
          </details>
          <details class="group rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
            <summary class="cursor-pointer list-none font-semibold text-white">What do you need to start?</summary>
            <p class="mt-3 text-sm text-slate-200">Your business name, what you offer, preferred colors (optional), and any reference sites you like. If you don’t have content yet, we can start with placeholders.</p>
          </details>
        </div>
      </div>
    </section>

    <section id="contact" class="border-t border-white/10">
      <div class="mx-auto max-w-6xl px-4 py-14">
        <div class="grid gap-10 lg:grid-cols-12">
          <div class="lg:col-span-5">
            <h2 class="text-2xl font-bold text-white">Contact SH Designing</h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-200">Tell us what you want to build. We’ll respond with next steps and a clear estimate.</p>

            <div class="mt-6 space-y-3 text-sm">
              <p class="text-slate-200"><span class="font-semibold text-white">Email:</span> <a class="underline decoration-white/20 hover:decoration-white" href="mailto:hello@shdesigning.com">hello@shdesigning.com</a></p>
              <p class="text-slate-200"><span class="font-semibold text-white">Hours:</span> Mon–Sat, 10:00–18:00</p>
              <p class="text-slate-300">Tip: include your goal, deadline, and example links.</p>
            </div>

            <div class="mt-8 rounded-3xl bg-white/5 p-6 ring-1 ring-white/10">
              <h3 class="text-base font-semibold text-white">SEO checklist (included)</h3>
              <ul class="mt-3 space-y-2 text-sm text-slate-200 list-disc pl-5">
                <li>One clear H1 and structured H2/H3 headings</li>
                <li>Descriptive title + meta description</li>
                <li>Open Graph and Twitter cards</li>
                <li>Schema.org JSON-LD</li>
              </ul>
            </div>
          </div>

          <div class="lg:col-span-7">
            <form id="contactForm" class="rounded-3xl bg-white/5 p-6 ring-1 ring-white/10" novalidate>
              <fieldset>
                <legend class="text-base font-semibold text-white">Project inquiry</legend>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                  <div>
                    <label for="name" class="text-sm font-medium text-slate-200">Full name</label>
                    <input id="name" name="name" autocomplete="name" required class="mt-2 w-full rounded-xl bg-slate-950 px-4 py-3 text-sm text-white ring-1 ring-white/10 placeholder:text-slate-500" placeholder="Your name" />
                    <p id="nameErr" class="mt-2 hidden text-xs text-rose-200">Please enter your name.</p>
                  </div>
                  <div>
                    <label for="email" class="text-sm font-medium text-slate-200">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required class="mt-2 w-full rounded-xl bg-slate-950 px-4 py-3 text-sm text-white ring-1 ring-white/10 placeholder:text-slate-500" placeholder="you@domain.com" />
                    <p id="emailErr" class="mt-2 hidden text-xs text-rose-200">Please enter a valid email address.</p>
                  </div>
                </div>

                <div class="mt-4">
                  <label for="type" class="text-sm font-medium text-slate-200">Website type</label>
                  <select id="type" name="type" class="mt-2 w-full rounded-xl bg-slate-950 px-4 py-3 text-sm text-white ring-1 ring-white/10">
                    <option>Landing page</option>
                    <option>Business website</option>
                    <option>Portfolio</option>
                    <option>Redesign</option>
                  </select>
                </div>

                <div class="mt-4">
                  <label for="message" class="text-sm font-medium text-slate-200">Project details</label>
                  <textarea id="message" name="message" rows="5" required class="mt-2 w-full rounded-xl bg-slate-950 px-4 py-3 text-sm text-white ring-1 ring-white/10 placeholder:text-slate-500" placeholder="What do you need? (pages/sections, colors, deadline, examples)"></textarea>
                  <p id="msgErr" class="mt-2 hidden text-xs text-rose-200">Please add a short message (10+ characters).</p>
                </div>

                <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                  <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-slate-950 hover:bg-emerald-400">Send Inquiry</button>
                  <p class="text-xs text-slate-300">This form opens your email app (no server needed).</p>
                </div>

                <p id="formNote" class="mt-4 hidden rounded-2xl bg-emerald-500/10 p-4 text-sm text-emerald-100 ring-1 ring-emerald-400/20" role="status"></p>
              </fieldset>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="border-t border-white/10">
    <div class="mx-auto max-w-6xl px-4 py-10">
      <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <p class="text-sm font-semibold text-white">SH Designing</p>
          <p class="mt-1 text-xs text-slate-300">Website Designing • UI/UX • SEO-ready builds</p>
        </div>
        <nav aria-label="Footer" class="text-sm">
          <ul class="flex flex-wrap gap-4 text-slate-300">
            <li><a href="#services" class="hover:text-white">Services</a></li>
            <li><a href="#pricing" class="hover:text-white">Pricing</a></li>
            <li><a href="#contact" class="hover:text-white">Contact</a></li>
            <li><a href="#top" class="hover:text-white">Back to top</a></li>
          </ul>
        </nav>
      </div>
      <p class="mt-8 text-xs text-slate-400">© <span id="year"></span> SH Designing. All rights reserved.</p>
    </div>
  </footer>

  <script>
    (function () {
      const $ = (sel, root = document) => root.querySelector(sel);
      const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

      // Footer year
      const yearEl = $('#year');
      if (yearEl) yearEl.textContent = String(new Date().getFullYear());

      // Mobile menu
      const menuBtn = $('#menuBtn');
      const mobileMenu = $('#mobileMenu');
      function setMenu(open) {
        if (!menuBtn || !mobileMenu) return;
        mobileMenu.classList.toggle('hidden', !open);
        menuBtn.setAttribute('aria-expanded', String(open));
        menuBtn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      }
      if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
          const isOpen = menuBtn.getAttribute('aria-expanded') === 'true';
          setMenu(!isOpen);
        });
        // Close menu when clicking a link
        $$('#mobileMenu a').forEach(a => a.addEventListener('click', () => setMenu(false)));
        // Close on escape
        document.addEventListener('keydown', (e) => {
          if (e.key === 'Escape') setMenu(false);
        });
      }

      // Work filter
      const filterBtns = $$('.filterBtn');
      const workCards = $$('.workCard');
      function applyFilter(tag) {
        workCards.forEach(card => {
          const tags = (card.getAttribute('data-tags') || '').split(',').map(s => s.trim());
          const show = tag === 'all' || tags.includes(tag);
          card.classList.toggle('hidden', !show);
        });
        filterBtns.forEach(btn => btn.setAttribute('aria-pressed', String(btn.dataset.filter === tag)));
      }
      filterBtns.forEach(btn => btn.addEventListener('click', () => applyFilter(btn.dataset.filter || 'all')));

      // Contact form -> mailto (client-only)
      const form = $('#contactForm');
      const nameEl = $('#name');
      const emailEl = $('#email');
      const typeEl = $('#type');
      const msgEl = $('#message');
      const noteEl = $('#formNote');
      const nameErr = $('#nameErr');
      const emailErr = $('#emailErr');
      const msgErr = $('#msgErr');

      function show(el, on) {
        if (!el) return;
        el.classList.toggle('hidden', !on);
      }

      function isValidEmail(v) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(v || '').trim());
      }

      if (form && nameEl && emailEl && typeEl && msgEl) {
        form.addEventListener('submit', (e) => {
          e.preventDefault();
          const name = nameEl.value.trim();
          const email = emailEl.value.trim();
          const type = typeEl.value.trim();
          const message = msgEl.value.trim();

          const okName = name.length >= 2;
          const okEmail = isValidEmail(email);
          const okMsg = message.length >= 10;

          show(nameErr, !okName);
          show(emailErr, !okEmail);
          show(msgErr, !okMsg);

          if (!(okName && okEmail && okMsg)) {
            (okName ? (okEmail ? msgEl : emailEl) : nameEl).focus();
            return;
          }

          const subject = encodeURIComponent(`Website design inquiry — ${type}`);
          const body = encodeURIComponent(
            `Name: ${name}\nEmail: ${email}\nWebsite type: ${type}\n\nDetails:\n${message}\n\n---\nSent from SH Designing website.`
          );
          const mailto = `mailto:hello@shdesigning.com?subject=${subject}&body=${body}`;

          // Provide an accessible status message before navigation
          if (noteEl) {
            noteEl.textContent = 'Opening your email app with the inquiry details…';
            show(noteEl, true);
          }

          window.location.href = mailto;
        });
      }

      // Improve in-page anchor focus for keyboard users
      window.addEventListener('hashchange', () => {
        const id = (location.hash || '').slice(1);
        if (!id) return;
        const target = document.getElementById(id);
        if (target) {
          target.setAttribute('tabindex', '-1');
          target.focus({ preventScroll: true });
          // Clean up tabindex after focus
          setTimeout(() => target.removeAttribute('tabindex'), 300);
        }
      });
    })();
  </script>
</body>
</html>
