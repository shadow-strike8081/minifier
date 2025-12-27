<?php
include 'conn.php';

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $subject = htmlspecialchars($_POST['subject']);
        $message = htmlspecialchars($_POST['message']);

        $mysqli = "INSERT INTO fill (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
        if (mysqli_query($conn, $mysqli)) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $mysqli . "<br>" . mysqli_error($conn);
        }}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CyberSec Elite - Leading cybersecurity and ethical hacking solutions. Protect your digital assets with expert penetration testing, security audits, and training.">
    <meta name="keywords" content="cybersecurity, ethical hacking, penetration testing, security audit, cyber defense">
    <meta name="author" content="CyberSec Elite">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#00ff00">
    <meta property="og:title" content="CyberSec Elite - Ethical Hacking & Cybersecurity">
    <meta property="og:description" content="Professional cybersecurity solutions and ethical hacking services to protect your digital infrastructure.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://cybersec-elite.com">
    <link rel="canonical" href="https://cybersec-elite.com">
    <title>CyberSec Elite | Ethical Hacking & Cybersecurity Solutions</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --neon-green: #00ff00;
            --dark-green: #00cc00;
            --darker-green: #009900;
            --bg-dark: #0a0a0a;
            --bg-darker: #050505;
            --text-green: #00ff41;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-dark);
            color: #fff;
            font-family: 'Courier New', monospace;
            overflow-x: hidden;
        }

        /* Matrix Rain Canvas */
        #matrix-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.15;
        }

        /* Navbar */
        .navbar {
            background: rgba(10, 10, 10, 0.95) !important;
            border-bottom: 1px solid var(--neon-green);
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            color: var(--neon-green) !important;
            font-weight: bold;
            font-size: 1.5rem;
            text-shadow: 0 0 10px var(--neon-green);
        }

        .nav-link {
            color: var(--text-green) !important;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: var(--neon-green) !important;
            text-shadow: 0 0 15px var(--neon-green);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--neon-green);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            padding-top: 80px;
        }

        .glitch-text {
            font-size: 4rem;
            font-weight: bold;
            color: var(--neon-green);
            text-shadow: 0 0 20px var(--neon-green), 0 0 40px var(--dark-green);
            animation: glitch 2s infinite;
            position: relative;
        }

        @keyframes glitch {
            0%, 90%, 100% { transform: translate(0); }
            92% { transform: translate(-2px, 2px); }
            94% { transform: translate(2px, -2px); }
            96% { transform: translate(-2px, -2px); }
            98% { transform: translate(2px, 2px); }
        }

        .typing-text {
            font-size: 1.5rem;
            color: var(--text-green);
            border-right: 3px solid var(--neon-green);
            animation: blink 0.7s infinite;
            white-space: nowrap;
            overflow: hidden;
        }

        @keyframes blink {
            0%, 100% { border-color: var(--neon-green); }
            50% { border-color: transparent; }
        }

        .btn-neon {
            background: transparent;
            border: 2px solid var(--neon-green);
            color: var(--neon-green);
            padding: 12px 30px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .btn-neon:hover {
            background: var(--neon-green);
            color: var(--bg-dark);
            box-shadow: 0 0 30px var(--neon-green), inset 0 0 30px rgba(0, 255, 0, 0.3);
            transform: translateY(-3px);
        }

        /* Terminal Box */
        .terminal-box {
            background: rgba(0, 0, 0, 0.8);
            border: 1px solid var(--dark-green);
            border-radius: 8px;
            padding: 20px;
            font-family: 'Courier New', monospace;
            box-shadow: 0 0 20px rgba(0, 255, 0, 0.2);
        }

        .terminal-header {
            display: flex;
            gap: 8px;
            margin-bottom: 15px;
        }

        .terminal-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .terminal-dot.red { background: #ff5f56; }
        .terminal-dot.yellow { background: #ffbd2e; }
        .terminal-dot.green { background: #27ca40; }

        .terminal-content {
            color: var(--text-green);
            font-size: 0.9rem;
            line-height: 1.8;
        }

        .terminal-content .prompt {
            color: var(--neon-green);
        }

        /* Services Section */
        .section-title {
            color: var(--neon-green);
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 50px;
            text-shadow: 0 0 15px var(--dark-green);
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--neon-green), transparent);
            margin: 15px auto 0;
        }

        .service-card {
            background: linear-gradient(145deg, rgba(0, 20, 0, 0.8), rgba(0, 0, 0, 0.9));
            border: 1px solid var(--darker-green);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: all 0.4s ease;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-10px);
            border-color: var(--neon-green);
            box-shadow: 0 10px 40px rgba(0, 255, 0, 0.3);
        }

        .service-icon {
            font-size: 3rem;
            color: var(--neon-green);
            margin-bottom: 20px;
            text-shadow: 0 0 20px var(--dark-green);
        }

        .service-card h3 {
            color: var(--text-green);
            margin-bottom: 15px;
        }

        .service-card p {
            color: #aaa;
        }

        /* Stats Section */
        .stats-section {
            background: linear-gradient(180deg, rgba(0, 50, 0, 0.3), transparent);
            padding: 80px 0;
        }

        .stat-item {
            text-align: center;
            padding: 30px;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: bold;
            color: var(--neon-green);
            text-shadow: 0 0 20px var(--dark-green);
        }

        .stat-label {
            color: #888;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* Features Section */
        .feature-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            border-left: 3px solid var(--neon-green);
            background: rgba(0, 255, 0, 0.05);
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            background: rgba(0, 255, 0, 0.1);
            transform: translateX(10px);
        }

        .feature-icon {
            font-size: 2rem;
            color: var(--neon-green);
        }

        /* Contact Section */
        .contact-form {
            background: rgba(0, 20, 0, 0.6);
            border: 1px solid var(--darker-green);
            border-radius: 15px;
            padding: 40px;
        }

        .form-control {
            background: rgba(0, 0, 0, 0.8);
            border: 1px solid var(--darker-green);
            color: var(--text-green);
            padding: 15px;
        }

        .form-control:focus {
            background: rgba(0, 0, 0, 0.9);
            border-color: var(--neon-green);
            color: var(--neon-green);
            box-shadow: 0 0 15px rgba(0, 255, 0, 0.3);
        }

        .form-control::placeholder {
            color: #555;
        }

        .form-label {
            color: var(--text-green);
        }

        /* Footer */
        footer {
            background: var(--bg-darker);
            border-top: 1px solid var(--darker-green);
            padding: 40px 0 20px;
        }

        footer a {
            color: var(--text-green);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        footer a:hover {
            color: var(--neon-green);
            text-shadow: 0 0 10px var(--neon-green);
        }

        .social-icons a {
            font-size: 1.5rem;
            margin: 0 10px;
        }

        /* Scroll Animation */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .glitch-text {
                font-size: 2.5rem;
            }
            .typing-text {
                font-size: 1rem;
            }
        }

        /* Skip Link for Accessibility */
        .skip-link {
            position: absolute;
            top: -40px;
            left: 0;
            background: var(--neon-green);
            color: var(--bg-dark);
            padding: 8px;
            z-index: 9999;
        }

        .skip-link:focus {
            top: 0;
        }

        /* Scanline Effect */
        .scanline {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1000;
            background: repeating-linear-gradient(
                0deg,
                rgba(0, 0, 0, 0.1),
                rgba(0, 0, 0, 0.1) 1px,
                transparent 1px,
                transparent 2px
            );
            opacity: 0.3;
        }
    </style>
</head>
<body>
    <!-- Skip Link for Accessibility -->
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <!-- Matrix Rain Background -->
    <canvas id="matrix-bg" aria-hidden="true"></canvas>

    <!-- Scanline Effect -->
    <div class="scanline" aria-hidden="true"></div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top" role="navigation" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-shield-lock-fill" aria-hidden="true"></i> CyberSec Elite
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="filter: invert(48%) sepia(79%) saturate(2476%) hue-rotate(86deg) brightness(118%) contrast(119%);"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main id="main-content">
        <!-- Hero Section -->
        <section id="home" class="hero-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h1 class="glitch-text" data-text="HACK THE">HACK THE</h1>
                        <h1 class="glitch-text mb-4" data-text="SYSTEM">SYSTEM</h1>
                        <p class="typing-text mb-4" id="typing-element"></p>
                        <p class="text-secondary mb-4">We are elite ethical hackers dedicated to protecting your digital infrastructure from cyber threats. Our team uses advanced penetration testing techniques to identify vulnerabilities before malicious actors do.</p>
                        <a href="#services" class="btn btn-neon me-3">Explore Services</a>
                        <a href="#contact" class="btn btn-neon">Get Started</a>
                    </div>
                    <div class="col-lg-6 mt-5 mt-lg-0">
                        <div class="terminal-box fade-in">
                            <div class="terminal-header">
                                <span class="terminal-dot red"></span>
                                <span class="terminal-dot yellow"></span>
                                <span class="terminal-dot green"></span>
                            </div>
                            <div class="terminal-content">
                                <p><span class="prompt">root@cybersec:~$</span> nmap -sV target.com</p>
                                <p>Starting Nmap 7.94 scan...</p>
                                <p>PORT     STATE  SERVICE</p>
                                <p>22/tcp   open   ssh</p>
                                <p>80/tcp   open   http</p>
                                <p>443/tcp  open   https</p>
                                <p><span class="prompt">root@cybersec:~$</span> ./exploit.py</p>
                                <p>[+] Vulnerability found!</p>
                                <p>[+] Generating report...</p>
                                <p><span class="prompt">root@cybersec:~$</span> <span style="animation: blink 1s infinite;">_</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="py-5">
            <div class="container py-5">
                <h2 class="section-title fade-in">Our Services</h2>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6 fade-in">
                        <article class="service-card">
                            <div class="service-icon"><i class="bi bi-bug" aria-hidden="true"></i></div>
                            <h3>Penetration Testing</h3>
                            <p>Comprehensive security assessments to identify vulnerabilities in your systems, networks, and applications before attackers do.</p>
                        </article>
                    </div>
                    <div class="col-lg-4 col-md-6 fade-in">
                        <article class="service-card">
                            <div class="service-icon"><i class="bi bi-shield-check" aria-hidden="true"></i></div>
                            <h3>Security Audits</h3>
                            <p>In-depth analysis of your security posture, policies, and procedures to ensure compliance and best practices.</p>
                        </article>
                    </div>
                    <div class="col-lg-4 col-md-6 fade-in">
                        <article class="service-card">
                            <div class="service-icon"><i class="bi bi-incognito" aria-hidden="true"></i></div>
                            <h3>Red Team Operations</h3>
                            <p>Simulated real-world attacks to test your organization's detection and response capabilities.</p>
                        </article>
                    </div>
                    <div class="col-lg-4 col-md-6 fade-in">
                        <article class="service-card">
                            <div class="service-icon"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></div>
                            <h3>Cloud Security</h3>
                            <p>Secure your cloud infrastructure with comprehensive assessments of AWS, Azure, and GCP environments.</p>
                        </article>
                    </div>
                    <div class="col-lg-4 col-md-6 fade-in">
                        <article class="service-card">
                            <div class="service-icon"><i class="bi bi-mortarboard" aria-hidden="true"></i></div>
                            <h3>Security Training</h3>
                            <p>Empower your team with cybersecurity awareness training and hands-on ethical hacking workshops.</p>
                        </article>
                    </div>
                    <div class="col-lg-4 col-md-6 fade-in">
                        <article class="service-card">
                            <div class="service-icon"><i class="bi bi-activity" aria-hidden="true"></i></div>
                            <h3>Incident Response</h3>
                            <p>24/7 rapid response team to contain, investigate, and remediate security breaches effectively.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6 fade-in">
                        <div class="stat-item">
                            <div class="stat-number" data-target="500">0</div>
                            <div class="stat-label">Projects Completed</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 fade-in">
                        <div class="stat-item">
                            <div class="stat-number" data-target="10000">0</div>
                            <div class="stat-label">Vulnerabilities Found</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 fade-in">
                        <div class="stat-item">
                            <div class="stat-number" data-target="99">0</div>
                            <div class="stat-label">Success Rate %</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 fade-in">
                        <div class="stat-item">
                            <div class="stat-number" data-target="50">0</div>
                            <div class="stat-label">Expert Hackers</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-5">
            <div class="container py-5">
                <div class="row align-items-center">
                    <div class="col-lg-6 fade-in">
                        <h2 class="section-title text-start">Why Choose Us?</h2>
                        <p class="text-secondary mb-4">With over a decade of experience in cybersecurity, our team of certified ethical hackers delivers unparalleled security solutions to protect your digital assets.</p>
                        
                        <div class="feature-item">
                            <span class="feature-icon"><i class="bi bi-patch-check" aria-hidden="true"></i></span>
                            <div>
                                <h4 style="color: var(--text-green);">Certified Professionals</h4>
                                <p class="text-secondary mb-0">OSCP, CEH, CISSP certified experts</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <span class="feature-icon"><i class="bi bi-lightning" aria-hidden="true"></i></span>
                            <div>
                                <h4 style="color: var(--text-green);">Rapid Response</h4>
                                <p class="text-secondary mb-0">24/7 security monitoring and support</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <span class="feature-icon"><i class="bi bi-file-earmark-lock" aria-hidden="true"></i></span>
                            <div>
                                <h4 style="color: var(--text-green);">Confidential Reports</h4>
                                <p class="text-secondary mb-0">Detailed findings with remediation steps</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mt-5 mt-lg-0 fade-in">
                        <div class="terminal-box">
                            <div class="terminal-header">
                                <span class="terminal-dot red"></span>
                                <span class="terminal-dot yellow"></span>
                                <span class="terminal-dot green"></span>
                            </div>
                            <div class="terminal-content">
                                <p><span class="prompt">$</span> cat certifications.txt</p>
                                <p>━━━━━━━━━━━━━━━━━━━━━━━━</p>
                                <p>✓ OSCP - Offensive Security</p>
                                <p>✓ CEH - EC-Council</p>
                                <p>✓ CISSP - ISC²</p>
                                <p>✓ CISM - ISACA</p>
                                <p>✓ GPEN - GIAC</p>
                                <p>━━━━━━━━━━━━━━━━━━━━━━━━</p>
                                <p><span class="prompt">$</span> echo "Ready to secure"</p>
                                <p>Ready to secure</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-5">
            <div class="container py-5">
                <h2 class="section-title fade-in">Get In Touch</h2>
                <div class="row justify-content-center">
                    <div class="col-lg-8 fade-in">
                        <form class="contact-form" aria-label="Contact form">
                            <div class="row g-3">
                                <div class="col-md-6">




                                /////
                                <form method="post">
                                    <label for="name" class="form-label">Your Name</label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="John Doe" required aria-required="true">
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="john@example.com" required aria-required="true">
                                </div>
                                <div class="col-12">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="subject" name="subject" placeholder="Security Assessment Request">
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" name="message" rows="5" placeholder="Describe your security needs..." required aria-required="true"></textarea>
                                </div>
                                
                                </form>
                                <div class="col-12 text-center mt-4">
                                    <button type="submit" class="btn btn-neon">
                                        <i class="bi bi-send" aria-hidden="true"></i> Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer role="contentinfo">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 style="color: var(--neon-green);"><i class="bi bi-shield-lock-fill" aria-hidden="true"></i> CyberSec Elite</h5>
                    <p class="text-secondary">Protecting the digital world, one vulnerability at a time. Your trusted partner in cybersecurity.</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5 style="color: var(--neon-green);">Quick Links</h5>
                    <nav aria-label="Footer navigation">
                        <ul class="list-unstyled">
                            <li><a href="#home">Home</a></li>
                            <li><a href="#services">Services</a></li>
                            <li><a href="#about">About Us</a></li>
                            <li><a href="#contact">Contact</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5 style="color: var(--neon-green);">Connect With Us</h5>
                    <div class="social-icons" aria-label="Social media links">
                        <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
                        <a href="#" aria-label="GitHub"><i class="bi bi-github" aria-hidden="true"></i></a>
                        <a href="#" aria-label="Discord"><i class="bi bi-discord" aria-hidden="true"></i></a>
                    </div>
                    <p class="text-secondary mt-3">
                        <i class="bi bi-envelope" aria-hidden="true"></i> contact@cybersec-elite.com<br>
                        <i class="bi bi-telephone" aria-hidden="true"></i> +1 (555) 123-4567
                    </p>
                </div>
            </div>
            <hr style="border-color: var(--darker-green);">
            <p class="text-center text-secondary mb-0">&copy; 2024 CyberSec Elite. All rights reserved. | Hack Ethically.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Matrix Rain Effect
        const canvas = document.getElementById('matrix-bg');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$%^&*()';
        const fontSize = 14;
        const columns = canvas.width / fontSize;
        const drops = Array(Math.floor(columns)).fill(1);

        function drawMatrix() {
            ctx.fillStyle = 'rgba(10, 10, 10, 0.05)';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = '#00ff00';
            ctx.font = fontSize + 'px monospace';

            for (let i = 0; i < drops.length; i++) {
                const char = chars[Math.floor(Math.random() * chars.length)];
                ctx.fillText(char, i * fontSize, drops[i] * fontSize);

                if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
                    drops[i] = 0;
                }
                drops[i]++;
            }
        }

        setInterval(drawMatrix, 50);

        // Typing Effect
        const typingTexts = [
            'Ethical Hacking Solutions',
            'Penetration Testing Experts',
            'Cybersecurity Professionals',
            'Your Digital Guardians'
        ];
        let textIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        const typingElement = document.getElementById('typing-element');

        function typeEffect() {
            const currentText = typingTexts[textIndex];
            
            if (isDeleting) {
                typingElement.textContent = currentText.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typingElement.textContent = currentText.substring(0, charIndex + 1);
                charIndex++;
            }

            if (!isDeleting && charIndex === currentText.length) {
                setTimeout(() => isDeleting = true, 2000);
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                textIndex = (textIndex + 1) % typingTexts.length;
            }

            const speed = isDeleting ? 50 : 100;
            setTimeout(typeEffect, speed);
        }

        typeEffect();

        // Counter Animation
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;

                const updateCounter = () => {
                    current += step;
                    if (current < target) {
                        counter.textContent = Math.floor(current).toLocaleString();
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target.toLocaleString();
                    }
                };

                updateCounter();
            });
        }

        // Scroll Animation
        const fadeElements = document.querySelectorAll('.fade-in');
        let countersAnimated = false;

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    
                    // Animate counters when stats section is visible
                    if (entry.target.closest('.stats-section') && !countersAnimated) {
                        countersAnimated = true;
                        animateCounters();
                    }
                }
            });
        }, observerOptions);

        fadeElements.forEach(el => observer.observe(el));

        // Smooth Scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Form Submission
        document.querySelector('.contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Message sent successfully! We will get back to you soon.');
            this.reset();
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 0 20px rgba(0, 255, 0, 0.3)';
            } else {
                navbar.style.boxShadow = 'none';
            }
        });
    </script>
</body>
</html>