<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <title>Ethical Hacking Guide - Security, Tools, and Techniques</title>
    <meta name="description" content="A comprehensive guide to Ethical Hacking. Learn about white hat hacking, cybersecurity tools, penetration testing, and how to secure digital assets.">
    <meta name="keywords" content="Ethical Hacking, Cybersecurity, Penetration Testing, White Hat, Kali Linux, Network Security, InfoSec">
    <meta name="author" content="Ethical Hacking Edu">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://example.com/">
    <meta property="og:title" content="Ethical Hacking Guide - Security, Tools, and Techniques">
    <meta property="og:description" content="Learn the fundamentals of ethical hacking, the difference between white and black hat hackers, and essential security tools.">
    <meta property="og:image" content="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://example.com/">
    <meta property="twitter:title" content="Ethical Hacking Guide">
    <meta property="twitter:description" content="Comprehensive resource for aspiring ethical hackers.">
    <meta property="twitter:image" content="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #00ff41; /* Hacker Green */
            --dark-bg: #0d1117;
            --card-bg: #161b22;
            --text-color: #c9d1d9;
        }

        body {
            background-color: var(--dark-bg);
            color: var(--text-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background-color: #161b22 !important;
            border-bottom: 1px solid #30363d;
        }

        .navbar-brand, .nav-link {
            color: #f0f6fc !important;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .hero-section {
            padding: 100px 0;
            background: linear-gradient(rgba(13, 17, 23, 0.9), rgba(13, 17, 23, 0.95)), url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            border-bottom: 1px solid #30363d;
        }

        .hacker-text {
            color: var(--primary-color);
            font-family: 'Courier New', Courier, monospace;
            font-weight: bold;
        }

        .section-title {
            border-bottom: 2px solid var(--primary-color);
            display: inline-block;
            margin-bottom: 2rem;
            padding-bottom: 10px;
            color: #f0f6fc;
        }

        .card {
            background-color: var(--card-bg);
            border: 1px solid #30363d;
            color: var(--text-color);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 255, 65, 0.1);
            border-color: var(--primary-color);
        }

        .card-title {
            color: var(--primary-color);
        }

        .btn-custom {
            background-color: transparent;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            padding: 10px 25px;
            transition: all 0.3s;
        }

        .btn-custom:hover {
            background-color: var(--primary-color);
            color: #000;
        }

        .terminal-window {
            background-color: #1e1e1e;
            border-radius: 5px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            font-family: 'Courier New', monospace;
            overflow: hidden;
            border: 1px solid #333;
        }

        .terminal-header {
            background-color: #333;
            padding: 5px 10px;
            display: flex;
            align-items: center;
        }

        .terminal-dot {
            height: 12px;
            width: 12px;
            border-radius: 50%;
            margin-right: 6px;
        }

        .red { background-color: #ff5f56; }
        .yellow { background-color: #ffbd2e; }
        .green { background-color: #27c93f; }

        .terminal-body {
            padding: 15px;
            color: #00ff41;
            height: 300px;
            overflow-y: auto;
        }

        footer {
            background-color: #161b22;
            border-top: 1px solid #30363d;
            padding: 40px 0;
            margin-top: 50px;
        }

        /* Glitch Effect */
        .glitch {
            position: relative;
            color: white;
            font-size: 4rem;
            font-weight: bold;
        }

        @keyframes blink {
            0% { opacity: 0; }
            50% { opacity: 1; }
            100% { opacity: 0; }
        }

        .cursor {
            display: inline-block;
            width: 10px;
            height: 20px;
            background-color: var(--primary-color);
            animation: blink 1s infinite;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#"><span class="hacker-text">&lt;EthicalHack/&gt;</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#types">Types</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tools">Tools</a></li>
                    <li class="nav-item"><a class="nav-link" href="#simulation">Simulation</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header id="home" class="hero-section text-center">
        <div class="container">
            <h1 class="glitch">SECURE THE <span class="hacker-text">SYSTEM</span></h1>
            <p class="lead mb-4">Master the art of Ethical Hacking and Penetration Testing.</p>
            <a href="#about" class="btn btn-custom">Start Learning</a>
        </div>
    </header>

    <!-- About Section -->
    <section id="about" class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="section-title">What is Ethical Hacking?</h2>
                <p>Ethical hacking, also known as "white hat" hacking, involves authorized attempts to gain unauthorized access to a computer system, application, or data. Unlike malicious hackers, ethical hackers use their skills to improve security by discovering vulnerabilities before bad actors can exploit them.</p>
                <p>Organizations hire ethical hackers to perform penetration testing and security assessments to ensure their digital assets are secure against cyber threats.</p>
            </div>
            <div class="col-md-6">
                <img src="Assets/1.jpg" alt="Cyber Security Concept" class="img-fluid rounded shadow-lg border border-secondary">
            </div>
        </div>
    </section>

    <!-- Types of Hackers -->
    <section id="types" class="py-5" style="background-color: #0d1117;">
        <div class="container">
            <h2 class="section-title text-center d-block">Types of Hackers</h2>
            <div class="row mt-4">
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h3 class="card-title">White Hat</h3>
                            <p class="card-text">Ethical hackers who work with permission to find vulnerabilities and improve security. They follow laws and ethical guidelines.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h3 class="card-title text-muted">Grey Hat</h3>
                            <p class="card-text">Hackers who may violate ethical standards or laws, but without malicious intent. They might expose vulnerabilities publicly without permission.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h3 class="card-title text-danger">Black Hat</h3>
                            <p class="card-text">Malicious hackers who break into systems for personal gain, damage, or theft. They operate illegally and unethically.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tools Section -->
    <section id="tools" class="container py-5">
        <h2 class="section-title">Essential Tools</h2>
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card p-3">
                    <h5>Kali Linux</h5>
                    <p class="small text-secondary">The most popular Linux distribution for advanced penetration testing and security auditing.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card p-3">
                    <h5>Metasploit</h5>
                    <p class="small text-secondary">A penetration testing framework that makes hacking simple. Essential for verifying vulnerabilities.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card p-3">
                    <h5>Wireshark</h5>
                    <p class="small text-secondary">The world's foremost network protocol analyzer. It lets you see what's happening on your network.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card p-3">
                    <h5>Nmap</h5>
                    <p class="small text-secondary">Network Mapper. A free and open-source utility for network discovery and security auditing.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Simulation Section (JS Interactive) -->
    <section id="simulation" class="py-5" style="background-color: #111;">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h2 class="section-title">Interactive Terminal</h2>
                    <p>Experience a simulated basic port scan. Type <code>help</code> to see commands.</p>
                    <div class="form-group mb-3">
                        <input type="text" id="term-input" class="form-control" style="background: #222; border: 1px solid #444; color: #00ff41;" placeholder="Enter command...">
                        <button class="btn btn-custom mt-2" onclick="executeCommand()">Execute</button>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="terminal-window">
                        <div class="terminal-header">
                            <div class="terminal-dot red"></div>
                            <div class="terminal-dot yellow"></div>
                            <div class="terminal-dot green"></div>
                            <span class="ms-2 text-muted" style="font-size: 12px;">root@kali:~</span>
                        </div>
                        <div class="terminal-body" id="terminal-output">
                            <div>Welcome to the Ethical Hacking Simulator v1.0</div>
                            <div>Type 'help' for available commands.</div>
                            <div class="mt-2"><span class="text-white">root@kali:~#</span> <span class="cursor"></span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PHP-Like Contact Form (Simulated) -->
    <section id="contact" class="container py-5">
        <h2 class="section-title">Join the Community</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-4">
                    <form id="contactForm" onsubmit="handleFormSubmit(event)">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" class="form-control bg-dark text-light border-secondary" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="interest" class="form-label">Area of Interest</label>
                            <select class="form-select bg-dark text-light border-secondary" id="interest">
                                <option>Penetration Testing</option>
                                <option>Network Defense</option>
                                <option>Cryptography</option>
                                <option>Malware Analysis</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-custom w-100">Subscribe (Simulated)</button>
                    </form>
                    <div id="form-message" class="mt-3 text-center" style="display: none;"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <p>&copy; 2023 Ethical Hacking Education. All rights reserved.</p>
            <p class="small text-secondary">Disclaimer: This website is for educational purposes only. We do not condone illegal activities.</p>
            <div>
                <a href="#" class="text-decoration-none me-3 text-secondary">Privacy Policy</a>
                <a href="#" class="text-decoration-none text-secondary">Terms of Service</a>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS for Simulation -->
    <script>
        // Terminal Simulation
        const terminalOutput = document.getElementById('terminal-output');
        const termInput = document.getElementById('term-input');

        termInput.addEventListener("keypress", function(event) {
            if (event.key === "Enter") {
                executeCommand();
            }
        });

        function executeCommand() {
            const command = termInput.value.toLowerCase().trim();
            const newLine = document.createElement('div');
            
            // Add user command to history
            newLine.innerHTML = `<span class="text-white">root@kali:~#</span> ${command}`;
            terminalOutput.insertBefore(newLine, terminalOutput.lastElementChild);
            
            // Process command
            const response = document.createElement('div');
            response.style.color = '#ccc';
            response.style.marginBottom = '10px';

            setTimeout(() => {
                switch(command) {
                    case 'help':
                        response.innerHTML = "Available commands:<br>- help: Show this menu<br>- nmap: Simulate network scan<br>- whoami: Print current user<br>- clear: Clear terminal";
                        break;
                    case 'nmap':
                        response.innerHTML = "Starting Nmap 7.92 ( https://nmap.org )<br>Scanning localhost (127.0.0.1)...<br>Discovered open port 80/tcp on 127.0.0.1<br>Discovered open port 443/tcp on 127.0.0.1<br>Discovered open port 22/tcp on 127.0.0.1<br><br>Nmap done: 1 IP address (1 host up) scanned in 1.42 seconds";
                        break;
                    case 'whoami':
                        response.innerHTML = "root";
                        break;
                    case 'clear':
                        terminalOutput.innerHTML = '<div class="mt-2"><span class="text-white">root@kali:~#</span> <span class="cursor"></span></div>';
                        termInput.value = '';
                        return;
                    case '':
                        response.innerHTML = "";
                        break;
                    default:
                        response.innerHTML = `bash: ${command}: command not found`;
                }
                
                terminalOutput.insertBefore(response, terminalOutput.lastElementChild);
                terminalOutput.scrollTop = terminalOutput.scrollHeight;
            }, 300); // Small delay for realism

            termInput.value = '';
        }

        // Form Simulation (Mimicking PHP backend processing)
        function handleFormSubmit(e) {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const messageDiv = document.getElementById('form-message');
            
            // Simulate loading
            messageDiv.style.display = 'block';
            messageDiv.style.color = '#ffbd2e';
            messageDiv.innerHTML = 'Connecting to server...';

            setTimeout(() => {
                // Simulate success
                messageDiv.style.color = '#00ff41';
                messageDiv.innerHTML = `<strong>Success!</strong> Thank you for subscribing with ${email}.<br><small>(Note: This was processed by JavaScript, no actual email sent)</small>`;
                document.getElementById('contactForm').reset();
            }, 1500);
        }
    </script>
</body>
</html>
