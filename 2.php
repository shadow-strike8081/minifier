<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="code minifier, css minifier, javascript minifier, php minifier, html minifier, bootstrap minifier, online minifier, free minifier">
    <meta name="description" content="A web-based tool to minify CSS, JavaScript, PHP, and HTML/Bootstrap code quickly and easily.">
    <meta name="theme-color" content="#2563eb">
    <title>Code Minifier - Minify CSS, JavaScript, PHP & HTML Online</title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: bold;
        }
        .tag {
            color: black;
            font-size: 1rem;
            font-weight: 500;
        }
        .code-font {
            font-family: 'Courier New', Courier, monospace;
        }
        /* Ensure sufficient color contrast */
        .text-gray-500 {
            color: #4b5563 !important;
        }
        .text-gray-400 {
            color: #6b7280 !important;
        }
        /* Skip link for accessibility */
        .skip-link {
            position: absolute;
            top: -40px;
            left: 0;
            background: #2563eb;
            color: white;
            padding: 8px 16px;
            z-index: 100;
            text-decoration: none;
        }
        .skip-link:focus {
            top: 0;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen text-gray-800 font-sans selection:bg-blue-200">
    <a href="#main-content" class="skip-link">Skip to main content</a>
    
    <div class="max-w-6xl mx-auto px-4 py-8">
        <!-- Header -->
        <header class="text-center mb-8">
            <h1 class="text-4xl font-extrabold text-blue-600 mb-2 tracking-tight">Multi-Language Minifier</h1>
            <p class="tag">Minify CSS, JavaScript, PHP, and HTML/Bootstrap code instantly.</p>
        </header>

        <!-- Main Content -->
        <main id="main-content" class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden" role="main">
            
            <!-- Toolbar -->
            <div class="bg-gray-50 border-b border-gray-200 p-4 flex flex-col sm:flex-row justify-between items-center gap-4">
                
                <!-- Language Selector -->
                <fieldset class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto pb-2 sm:pb-0">
                    <legend class="font-semibold text-gray-700 mr-2 float-left">Language:</legend>
                    <div class="flex bg-gray-200 rounded-lg p-1 gap-1" role="group" aria-label="Select programming language">
                        <button type="button" onclick="setLanguage('css')" id="btn-css" class="lang-btn px-4 py-1.5 rounded-md text-sm font-medium transition-colors bg-white text-blue-600 shadow-sm" aria-pressed="true">CSS</button>
                        <button type="button" onclick="setLanguage('js')" id="btn-js" class="lang-btn px-4 py-1.5 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 transition-colors" aria-pressed="false">JavaScript</button>
                        <button type="button" onclick="setLanguage('html')" id="btn-html" class="lang-btn px-4 py-1.5 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 transition-colors" aria-pressed="false">HTML / Bootstrap</button>
                        <button type="button" onclick="setLanguage('php')" id="btn-php" class="lang-btn px-4 py-1.5 rounded-md text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 transition-colors" aria-pressed="false">PHP</button>
                    </div>
                </fieldset>

                <!-- Actions -->
                <div class="flex gap-2 w-full sm:w-auto">
                    <button type="button" onclick="clearAll()" class="flex-1 sm:flex-none px-4 py-2 text-sm font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded-lg transition-colors">Clear</button>
                    <button type="button" id="minify-btn" onclick="minify()" class="flex-1 sm:flex-none px-6 py-2 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-md hover:shadow-lg transition-all transform active:scale-95">Minify</button>
                </div>
            </div>

            <!-- Editors Container -->
            <div class="grid grid-cols-1 md:grid-cols-2 h-[600px] divide-y md:divide-y-0 md:divide-x divide-gray-200">
                
                <!-- Input Section -->
                <div class="flex flex-col h-full">
                    <div class="flex justify-between items-center px-4 py-2 bg-gray-50 text-xs font-semibold text-gray-600 uppercase tracking-wider border-b border-gray-100">
                        <label for="input-code" class="cursor-pointer">Input Code</label>
                        <span id="input-stats" aria-live="polite">0 chars</span>
                    </div>
                    <textarea id="input-code" spellcheck="false" class="flex-1 w-full p-4 resize-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-inset code-font text-sm leading-relaxed" placeholder="Paste your code here..." aria-describedby="input-stats"></textarea>
                </div>

                <!-- Output Section -->
                <div class="flex flex-col h-full bg-gray-50/30">
                    <div class="flex justify-between items-center px-4 py-2 bg-gray-50 text-xs font-semibold text-gray-600 uppercase tracking-wider border-b border-gray-100">
                        <label for="output-code" class="cursor-pointer">Minified Output</label>
                        <div class="flex items-center gap-3">
                            <span id="output-stats" aria-live="polite">0 chars</span>
                            <button type="button" onclick="copyOutput()" class="text-blue-600 hover:text-blue-800 transition-colors p-1" title="Copy to clipboard" aria-label="Copy minified code to clipboard">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <textarea id="output-code" spellcheck="false" readonly class="flex-1 w-full p-4 resize-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-inset code-font text-sm leading-relaxed bg-gray-50 text-gray-700" placeholder="Minified result will appear here..." aria-describedby="output-stats" aria-label="Minified output code"></textarea>
                </div>

            </div>
            
            <!-- Statistics Dashboard -->
            <section class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 bg-gray-50 border-t border-gray-200" aria-label="Compression statistics">
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-200 flex flex-col items-center justify-center text-center">
                    <p class="text-xs text-gray-600 uppercase font-bold tracking-wider mb-1">Original Size</p>
                    <p class="text-lg font-mono font-bold text-gray-700" id="stat-original" aria-live="polite">0 B</p>
                </div>
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-200 flex flex-col items-center justify-center text-center">
                    <p class="text-xs text-gray-600 uppercase font-bold tracking-wider mb-1">Minified Size</p>
                    <p class="text-lg font-mono font-bold text-blue-600" id="stat-minified" aria-live="polite">0 B</p>
                </div>
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-200 flex flex-col items-center justify-center text-center">
                    <p class="text-xs text-gray-600 uppercase font-bold tracking-wider mb-1">Bytes Saved</p>
                    <p class="text-lg font-mono font-bold text-green-700" id="stat-saved" aria-live="polite">0 B</p>
                </div>
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-200 flex flex-col items-center justify-center text-center">
                    <p class="text-xs text-gray-600 uppercase font-bold tracking-wider mb-1">Compression</p>
                    <p class="text-lg font-mono font-bold text-purple-700" id="stat-compression" aria-live="polite">0%</p>
                </div>
            </section>
            
            <!-- Status Bar -->
            <div class="bg-gray-100 px-4 py-2 border-t border-gray-200 flex justify-between items-center text-xs text-gray-600">
                <span id="status-msg" role="status" aria-live="polite">Ready</span>
                <span class="text-gray-500">v1.0.0</span>
            </div>
        </main>
        
        <footer class="text-center mt-8 text-sm text-gray-600">
            <p>Note: JavaScript and PHP minification uses safe regex-based removal. For production environments, use specialized build tools.</p>
        </footer>
    </div>

    <!-- Notification Toast -->
    <div id="toast" class="fixed bottom-4 right-4 bg-gray-800 text-white px-4 py-2 rounded shadow-lg transform translate-y-20 opacity-0 transition-all duration-300" role="alert" aria-live="assertive">
        Action completed
    </div>

    <script>
        let currentLang = 'css';

        // UI Logic
        function setLanguage(lang) {
            currentLang = lang;
            
            // Update buttons
            document.querySelectorAll('.lang-btn').forEach(btn => {
                btn.classList.remove('bg-white', 'text-blue-600', 'shadow-sm');
                btn.classList.add('text-gray-700', 'hover:text-gray-900', 'hover:bg-gray-100');
                btn.setAttribute('aria-pressed', 'false');
            });
            
            const activeBtn = document.getElementById(`btn-${lang}`);
            activeBtn.classList.remove('text-gray-700', 'hover:text-gray-900', 'hover:bg-gray-100');
            activeBtn.classList.add('bg-white', 'text-blue-600', 'shadow-sm');
            activeBtn.setAttribute('aria-pressed', 'true');
            
            // Update placeholder
            const placeholders = {
                css: '.class {\n    color: red;\n    background: #fff;\n}',
                js: 'function hello() {\n    // Say hello\n    console.log("Hello World");\n}',
                html: '<div class="container">\n    <!-- Content here -->\n    <h1>Hello</h1>\n</div>',
                php: '<?php // Config\n$var = "value";\necho $var;\n?>'
            };
            document.getElementById('input-code').placeholder = placeholders[lang];
            
            showStatus(`Switched to ${lang.toUpperCase()}`);
        }

        function clearAll() {
            document.getElementById('input-code').value = '';
            document.getElementById('output-code').value = '';
            updateStats();
            showStatus('Cleared');
        }

        function copyOutput() {
            const output = document.getElementById('output-code');
            if (!output.value) return;
            
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(output.value).then(() => {
                    showToast('Copied to clipboard!');
                }).catch(() => {
                    fallbackCopy(output);
                });
            } else {
                fallbackCopy(output);
            }
        }

        function fallbackCopy(textarea) {
            textarea.select();
            document.execCommand('copy');
            showToast('Copied to clipboard!');
        }

        function showStatus(msg) {
            document.getElementById('status-msg').textContent = msg;
        }

        function showToast(msg) {
            const toast = document.getElementById('toast');
            toast.textContent = msg;
            toast.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        }

        function formatBytes(bytes, decimals = 2) {
            if (bytes === 0) return '0 B';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['B', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        }

        function getByteSize(str) {
            return new Blob([str]).size;
        }

        function updateStats() {
            const inputValue = document.getElementById('input-code').value;
            const outputValue = document.getElementById('output-code').value;
            
            const inputChars = inputValue.length;
            const outputChars = outputValue.length;
            
            // Update header simple stats
            document.getElementById('input-stats').textContent = `${inputChars} chars`;
            document.getElementById('output-stats').textContent = `${outputChars} chars`;
            
            // Calculate Bytes
            const inputBytes = getByteSize(inputValue);
            const outputBytes = getByteSize(outputValue);
            
            // Update Dashboard
            document.getElementById('stat-original').textContent = formatBytes(inputBytes);
            
            if (outputBytes > 0) {
                document.getElementById('stat-minified').textContent = formatBytes(outputBytes);
                
                const savedBytes = inputBytes - outputBytes;
                const savedPercent = inputBytes > 0 ? ((savedBytes / inputBytes) * 100).toFixed(2) : 0;
                
                document.getElementById('stat-saved').textContent = formatBytes(savedBytes);
                document.getElementById('stat-compression').textContent = `${savedPercent}%`;
            } else {
                document.getElementById('stat-minified').textContent = '0 B';
                document.getElementById('stat-saved').textContent = '0 B';
                document.getElementById('stat-compression').textContent = '0%';
            }
        }

        document.getElementById('input-code').addEventListener('input', updateStats);

        // Minification Logic

        async function minify() {
            const input = document.getElementById('input-code').value;
            if (!input.trim()) {
                showToast('Please enter some code first');
                return;
            }
            
            const btn = document.getElementById('minify-btn');
            const originalText = btn.textContent;
            btn.textContent = 'Minifying...';
            btn.disabled = true;

            let output = '';
            
            try {
                switch(currentLang) {
                    case 'css':
                        output = minifyCSS(input);
                        break;
                    case 'js':
                        output = await minifyJS(input);
                        break;
                    case 'html':
                        output = minifyHTML(input);
                        break;
                    case 'php':
                        output = minifyPHP(input);
                        break;
                }
                
                document.getElementById('output-code').value = output;
                updateStats();
                showStatus('Minification complete');
                showToast('Minified successfully!');
            } catch (e) {
                showStatus('Error during minification');
                console.error(e);
                showToast('Error: ' + (e.message || 'Minification failed'));
            } finally {
                btn.textContent = originalText;
                btn.disabled = false;
            }
        }

        function minifyCSS(css) {
            return css
                .replace(/\/\*[\s\S]*?\*\//g, "")
                .replace(/\s*([\{\}\:\;\,])\s*/g, "$1")
                .replace(/;\}/g, "}")
                .replace(/\s+/g, " ")
                .replace(/\n/g, "")
                .trim();
        }

        async function minifyJS(js) {
            if (typeof Terser !== 'undefined') {
                try {
                    const result = await Terser.minify(js, {
                        mangle: true,
                        compress: true
                    });
                    if (result.error) throw result.error;
                    return result.code;
                } catch (e) {
                    console.warn("Terser failed, falling back to basic regex. Error:", e);
                    throw e; 
                }
            } else {
                console.warn("Terser not loaded, using basic regex.");
                return regexMinifyJS(js);
            }
        }

        function regexMinifyJS(js) {
            return js
                .replace(/\/\*[\s\S]*?\*\//g, "")
                .replace(/([^:]|^)\/\/.*/g, "$1")
                .replace(/\s+/g, " ")
                .replace(/\s*([=+\-\*\/\{\}\(\)\[\]<>;,])\s*/g, "$1")
                .trim();
        }

        function minifyHTML(html) {
            return html
                .replace(/<!--[\s\S]*?-->/g, "")
                .replace(/>\s+</g, "><")
                .replace(/\s{2,}/g, " ")
                .trim();
        }

        function minifyPHP(php) {
            return php
                .replace(/\/\*[\s\S]*?\*\//g, "")
                .replace(/(^|[\s;\}])#.*/g, "$1")
                .replace(/(^|[\s;\}])\/\/.*/g, "$1")
                .replace(/\s+/g, " ")
                .replace(/\s*([=+\-\*\/\{\}\(\)\[\]<>;,.])\s*/g, "$1")
                .trim();
        }

        // Initialize
        setLanguage('css');
    </script>
</body>
</html>
