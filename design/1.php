<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SH Designing | Professional Web Design & SEO Services</title>
    <meta name="description" content="SH Designing offers top-tier website design, UI/UX, and SEO services. Boost your online presence with our high-performance, accessible, and stunning websites.">
    <meta name="keywords" content="web design, SEO, UI/UX, website development, SH Designing, responsive design, fast websites">
    <meta name="author" content="SH Designing">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="SH Designing | Professional Web Design">
    <meta property="og:description" content="Transform your digital presence with SH Designing. Fast, beautiful, and SEO-optimized websites.">
    <meta property="og:type" content="website">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <style>
        /* Custom Utilities for high performance animations */
        .fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-gray-50">

    <!-- Header -->
    <header class="fixed w-full bg-white/95 backdrop-blur-sm shadow-sm z-50 transition-all duration-300" id="header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="#" class="text-2xl font-bold text-indigo-600 tracking-tighter hover:text-indigo-700 transition-colors" aria-label="SH Designing Home">
                        SH<span class="text-gray-900">Designing</span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <a href="#services" class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">Services</a>
                    <a href="#about" class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">About</a>
                    <a href="#portfolio" class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">Portfolio</a>
                    <a href="#contact" class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">Contact</a>
                </nav>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-gray-600 hover:text-indigo-600 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500 p-2 rounded-md" aria-label="Open main menu">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="#services" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-gray-50">Services</a>
                <a href="#about" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-gray-50">About</a>
                <a href="#portfolio" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-gray-50">Portfolio</a>
                <a href="#contact" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-gray-50">Contact</a>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center max-w-3xl mx-auto">
                    <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl fade-in-up">
                        <span class="block">Crafting Digital</span>
                        <span class="block text-indigo-600">Masterpieces</span>
                    </h1>
                    <p class="mt-4 text-xl text-gray-500 fade-in-up delay-100 max-w-2xl mx-auto">
                        Professional web design that blends aesthetics with performance. We build SEO-optimized, lightning-fast websites to grow your business.
                    </p>
                    <div class="mt-8 flex justify-center gap-4 fade-in-up delay-200">
                        <a href="#contact" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:text-lg transition-transform hover:scale-105 shadow-lg">
                            Get Started
                        </a>
                        <a href="#portfolio" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 md:text-lg transition-transform hover:scale-105">
                            View Work
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Background Decorative Blob -->
            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-full h-full z-0 opacity-30 pointer-events-none" aria-hidden="true">
                <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="absolute w-full h-full text-indigo-100 fill-current">
                    <path d="M0 0 L100 0 L100 100 L0 100 Z" fill="white"/> 
                    <circle cx="50" cy="50" r="40" fill="url(#grad1)" />
                    <defs>
                        <radialGradient id="grad1" cx="50%" cy="50%" r="50%" fx="50%" fy="50%">
                            <stop offset="0%" style="stop-color:rgb(79, 70, 229);stop-opacity:0.2" />
                            <stop offset="100%" style="stop-color:white;stop-opacity:0" />
                        </radialGradient>
                    </defs>
                </svg>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-base text-indigo-600 font-semibold tracking-wide uppercase">What We Do</h2>
                    <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                        Full-Service Digital Solutions
                    </p>
                    <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                        Everything you need to establish and grow your online presence.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Service 1 -->
                    <div class="p-8 bg-gray-50 rounded-xl hover:shadow-xl transition-shadow duration-300 border border-gray-100 group">
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-6 group-hover:bg-indigo-600 transition-colors">
                            <svg class="w-6 h-6 text-indigo-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Web Design</h3>
                        <p class="text-gray-600">Custom, responsive designs tailored to your brand identity. We prioritize user experience and mobile compatibility.</p>
                    </div>

                    <!-- Service 2 -->
                    <div class="p-8 bg-gray-50 rounded-xl hover:shadow-xl transition-shadow duration-300 border border-gray-100 group">
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-6 group-hover:bg-indigo-600 transition-colors">
                            <svg class="w-6 h-6 text-indigo-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">SEO Optimization</h3>
                        <p class="text-gray-600">Boost your rankings with technical SEO, keyword research, and performance optimization for 100% Lighthouse scores.</p>
                    </div>

                    <!-- Service 3 -->
                    <div class="p-8 bg-gray-50 rounded-xl hover:shadow-xl transition-shadow duration-300 border border-gray-100 group">
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-6 group-hover:bg-indigo-600 transition-colors">
                            <svg class="w-6 h-6 text-indigo-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Content Strategy</h3>
                        <p class="text-gray-600">Compelling copy that converts. We help define your voice and structure your content for maximum impact.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- About / Stats Section -->
        <section id="about" class="py-20 bg-indigo-900 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="text-3xl font-extrabold sm:text-4xl mb-6">Why Choose SH Designing?</h2>
                        <p class="text-indigo-200 text-lg mb-6">
                            We don't just build websites; we build business tools. Our focus on performance metrics ensures your site loads instantly, ranking better on Google and keeping visitors engaged.
                        </p>
                        <ul class="space-y-4">
                            <li class="flex items-center">
                                <svg class="h-6 w-6 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>100% Lighthouse Performance Score</span>
                            </li>
                            <li class="flex items-center">
                                <svg class="h-6 w-6 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>Fully Responsive & Mobile First</span>
                            </li>
                            <li class="flex items-center">
                                <svg class="h-6 w-6 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>WCAG 2.1 Accessible Designs</span>
                            </li>
                        </ul>
                    </div>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-indigo-800 p-6 rounded-lg text-center transform hover:scale-105 transition-transform">
                            <div class="text-4xl font-bold text-white mb-2">50+</div>
                            <div class="text-indigo-200 text-sm">Projects Completed</div>
                        </div>
                        <div class="bg-indigo-800 p-6 rounded-lg text-center transform hover:scale-105 transition-transform">
                            <div class="text-4xl font-bold text-white mb-2">99%</div>
                            <div class="text-indigo-200 text-sm">Client Satisfaction</div>
                        </div>
                        <div class="bg-indigo-800 p-6 rounded-lg text-center transform hover:scale-105 transition-transform">
                            <div class="text-4xl font-bold text-white mb-2">10x</div>
                            <div class="text-indigo-200 text-sm">ROI Improvement</div>
                        </div>
                        <div class="bg-indigo-800 p-6 rounded-lg text-center transform hover:scale-105 transition-transform">
                            <div class="text-4xl font-bold text-white mb-2">24/7</div>
                            <div class="text-indigo-200 text-sm">Support</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Portfolio Section -->
        <section id="portfolio" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-base text-indigo-600 font-semibold tracking-wide uppercase">Portfolio</h2>
                    <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                        Recent Works
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Project 1 -->
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <div class="h-48 bg-gray-200 flex items-center justify-center">
                            <!-- Placeholder for image -->
                            <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="p-6">
                            <div class="uppercase tracking-wide text-sm text-indigo-500 font-semibold">E-Commerce</div>
                            <a href="#" class="block mt-1 text-lg leading-tight font-medium text-black hover:underline">Modern Shop UI</a>
                            <p class="mt-2 text-gray-500">A clean, high-conversion e-commerce interface designed for a fashion retailer.</p>
                        </div>
                    </div>

                    <!-- Project 2 -->
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <div class="h-48 bg-gray-200 flex items-center justify-center">
                            <!-- Placeholder for image -->
                            <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="p-6">
                            <div class="uppercase tracking-wide text-sm text-indigo-500 font-semibold">Corporate</div>
                            <a href="#" class="block mt-1 text-lg leading-tight font-medium text-black hover:underline">TechFirm Portal</a>
                            <p class="mt-2 text-gray-500">A professional corporate website featuring complex data visualization and secure login.</p>
                        </div>
                    </div>

                    <!-- Project 3 -->
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <div class="h-48 bg-gray-200 flex items-center justify-center">
                            <!-- Placeholder for image -->
                            <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <div class="p-6">
                            <div class="uppercase tracking-wide text-sm text-indigo-500 font-semibold">Portfolio</div>
                            <a href="#" class="block mt-1 text-lg leading-tight font-medium text-black hover:underline">Artist Gallery</a>
                            <p class="mt-2 text-gray-500">Minimalist portfolio site maximizing visual impact with lazy-loading imagery.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-20 bg-white">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-base text-indigo-600 font-semibold tracking-wide uppercase">Get in Touch</h2>
                    <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                        Start Your Project
                    </p>
                    <p class="mt-4 text-xl text-gray-500">
                        Ready to elevate your online presence? Fill out the form below.
                    </p>
                </div>

                <div class="bg-gray-50 rounded-2xl p-8 shadow-sm border border-gray-100">
                    <form id="contact-form" class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" name="name" id="name" required class="mt-1 block w-full px-4 py-3 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border" placeholder="John Doe">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input type="email" name="email" id="email" required class="mt-1 block w-full px-4 py-3 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border" placeholder="john@example.com">
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                            <textarea id="message" name="message" rows="4" required class="mt-1 block w-full px-4 py-3 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border" placeholder="Tell us about your project..."></textarea>
                        </div>

                        <div>
                            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                Send Message
                            </button>
                        </div>
                        <p id="form-status" class="hidden text-center text-sm font-medium text-green-600 mt-2">Message sent successfully!</p>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-2">
                <span class="text-2xl font-bold text-white tracking-tighter">SH<span class="text-indigo-400">Designing</span></span>
                <p class="mt-4 text-sm text-gray-400 max-w-xs">
                    Creating exceptional digital experiences with a focus on performance, accessibility, and SEO.
                </p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-400 tracking-wider uppercase">Services</h3>
                <ul class="mt-4 space-y-4">
                    <li><a href="#" class="text-base hover:text-white">Web Design</a></li>
                    <li><a href="#" class="text-base hover:text-white">SEO Optimization</a></li>
                    <li><a href="#" class="text-base hover:text-white">UI/UX Design</a></li>
                    <li><a href="#" class="text-base hover:text-white">Maintenance</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-400 tracking-wider uppercase">Legal</h3>
                <ul class="mt-4 space-y-4">
                    <li><a href="#" class="text-base hover:text-white">Privacy Policy</a></li>
                    <li><a href="#" class="text-base hover:text-white">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-base text-gray-400">&copy; 2023 SH Designing. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="text-gray-400 hover:text-white" aria-label="Twitter">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" /></svg>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white" aria-label="LinkedIn">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" clip-rule="evenodd" /></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript for Interactivity -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile Menu Toggle
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');

            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });

            // Smooth Scrolling for Anchors (Polyfill for Safari usually, but CSS scroll-behavior helps too)
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    menu.classList.add('hidden'); // Close mobile menu on click
                    
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });

            // Form Handling
            const form = document.getElementById('contact-form');
            const status = document.getElementById('form-status');

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                // Simulate form submission
                const btn = form.querySelector('button');
                const originalText = btn.innerText;
                btn.innerText = 'Sending...';
                btn.disabled = true;

                setTimeout(() => {
                    btn.innerText = originalText;
                    btn.disabled = false;
                    form.reset();
                    status.classList.remove('hidden');
                    
                    setTimeout(() => {
                        status.classList.add('hidden');
                    }, 5000);
                }, 1500);
            });

            // Sticky Header Scroll Effect
            const header = document.getElementById('header');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 10) {
                    header.classList.add('shadow-md');
                } else {
                    header.classList.remove('shadow-md');
                }
            });
        });
    </script>
</body>
</html>
