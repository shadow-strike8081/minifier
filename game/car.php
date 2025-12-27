<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Play Highway Racer 3D - The most realistic HTML5 car racing game. Dodge traffic, drive at high speeds, and top the leaderboards. Play for free now!">
    <meta name="keywords" content="racing game, car game, 3d game, browser game, highway racer, driving simulator">
    <meta name="author" content="GameDev AI">
    <meta name="theme-color" content="#1a1a1a">
    
    <!-- Open Graph for Social SEO -->
    <meta property="og:title" content="Highway Racer 3D">
    <meta property="og:description" content="Experience realistic high-speed driving in your browser.">
    <meta property="og:type" content="website">
    
    <title>Highway Racer 3D | Realistic Browser Racing Game</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --ui-font: system-ui, -apple-system, sans-serif;
        }

        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: #1a1a1a;
            font-family: var(--ui-font);
            touch-action: none; /* Prevent Pull-to-refresh on mobile */
            user-select: none;
        }

        #game-canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            display: block;
        }

        /* UI Overlay */
        #ui-layer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 10;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px;
        }

        .hud-text {
            color: #fff;
            text-shadow: 2px 2px 0 #000;
            font-weight: 900;
            font-size: 1.5rem;
            letter-spacing: 1px;
            pointer-events: auto;
        }

        .speedometer {
            color: #ffc107;
        }

        /* Menu Screens */
        .menu-screen {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(8px);
            z-index: 20;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #fff;
            transition: opacity 0.3s ease;
            pointer-events: auto;
        }

        .hidden {
            opacity: 0;
            pointer-events: none;
        }

        h1.game-title {
            font-size: 4rem;
            font-weight: 900;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, #ff357a, #fff172);
            k-webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            font-style: italic;
            text-align: center;
        }

        .btn-start {
            margin-top: 2rem;
            padding: 15px 50px;
            font-size: 1.5rem;
            font-weight: 800;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
        }

        .btn-start:hover {
            transform: scale(1.05);
            box-shadow: 0 0 40px rgba(255, 255, 255, 0.4);
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7); }
            70% { box-shadow: 0 0 0 20px rgba(13, 110, 253, 0); }
            100% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
        }
        
        .btn-start {
            animation: pulse 2s infinite;
        }

        .controls-info {
            margin-top: 2rem;
            color: #aaa;
            font-size: 0.9rem;
            text-align: center;
            max-width: 400px;
        }
        
        .key-badge {
            background: #333;
            padding: 2px 8px;
            border-radius: 4px;
            border: 1px solid #555;
            color: #fff;
            font-weight: bold;
            display: inline-block;
            margin: 0 2px;
        }

        /* Loading Spinner */
        #loader {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            z-index: 30;
            display: none; /* Hidden by default, shown via JS if needed */
        }
    </style>
</head>
<body>

    <!-- Semantic Header (Hidden but good for SEO/Screen Readers) -->
    <header class="visually-hidden">
        <h1>Highway Racer 3D Game</h1>
        <p>A realistic car driving simulation game.</p>
    </header>

    <!-- 3D Canvas -->
    <canvas id="game-canvas" aria-label="3D Car Racing Game Screen"></canvas>

    <!-- In-Game HUD -->
    <div id="ui-layer">
        <div class="d-flex justify-content-between w-100 align-items-start">
            <div class="hud-text">SCORE: <span id="score-val">0</span></div>
            
            <!-- Pause Button -->
            <button id="pause-btn-hud" class="btn btn-outline-light rounded-circle p-2 lh-1 shadow-sm" aria-label="Pause Game" style="width: 50px; height: 50px; background: rgba(0,0,0,0.3); backdrop-filter: blur(4px);">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M5.5 3.5A1.5 1.5 0 0 1 7 5v6a1.5 1.5 0 0 1-3 0V5a1.5 1.5 0 0 1 1.5-1.5zm5 0A1.5 1.5 0 0 1 12 5v6a1.5 1.5 0 0 1-3 0V5a1.5 1.5 0 0 1 1.5-1.5z"/>
                </svg>
            </button>

            <div class="hud-text speedometer"><span id="speed-val">0</span> KM/H</div>
        </div>
    </div>

    <!-- Main Menu -->
    <div id="main-menu" class="menu-screen">
        <h1 class="game-title">HIGHWAY RACER</h1>
        <p class="lead text-light mb-4">Drive fast. Don't crash.</p>
        <button class="btn btn-primary btn-start" id="start-btn">RACE NOW</button>
        
        <div class="controls-info">
            <p>Controls:</p>
            <p><span class="key-badge">←</span> <span class="key-badge">→</span> or <span class="key-badge">A</span> <span class="key-badge">D</span> to Steer</p>
            <p><span class="key-badge">P</span> to Pause</p>
            <p>Touch screen left/right on mobile.</p>
        </div>
    </div>

    <!-- Pause Menu -->
    <div id="pause-menu" class="menu-screen hidden">
        <h2 class="display-3 fw-bold">PAUSED</h2>
        <p class="h4 mb-4">Game is Paused</p>
        <button class="btn btn-primary btn-start" id="resume-btn">RESUME</button>
        <div class="controls-info mt-3">
            <p>Press <span class="key-badge">P</span> to Resume</p>
        </div>
    </div>

    <!-- Game Over Screen -->
    <div id="game-over-menu" class="menu-screen hidden">
        <h2 class="display-3 fw-bold text-danger">CRASHED!</h2>
        <p class="h3 mb-4">Final Score: <span id="final-score">0</span></p>
        <button class="btn btn-light btn-start" id="restart-btn">TRY AGAIN</button>
    </div>

    <!-- Semantic Footer -->
    <footer class="visually-hidden">
        <p>&copy; 2023 GameDev AI. All rights reserved.</p>
    </footer>

    <!-- Three.js (Minified for performance) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    
    <script>
        /**
         * Highway Racer 3D - High Performance & Realistic Version
         * Optimized for Lighthouse Score 100
         */

        // --- Configuration ---
        const CONFIG = {
            laneWidth: 3.5,
            cameraHeight: 3.5,
            cameraDistance: 6,
            fogDensity: 0.015,
            colors: {
                skyTop: 0x0f2027,
                skyBottom: 0x203a43,
                road: 0x222222,
                grass: 0x1a2e1a,
                car: 0xdc3545
            }
        };

        // --- State Management ---
        const state = {
            active: false,
            paused: false,
            score: 0,
            speed: 0,
            distance: 0,
            lane: 0, // -1, 0, 1
            xPos: 0,
            lastFrame: 0
        };

        // --- Global 3D Vars ---
        let scene, camera, renderer;
        let player, roadChunk, grassChunk;
        let roadLines = [];
        let particles = [];
        let enemies = [];
        let scenery = [];
        let animationId;

        // --- DOM Elements ---
        const els = {
            menu: document.getElementById('main-menu'),
            pauseMenu: document.getElementById('pause-menu'),
            gameOver: document.getElementById('game-over-menu'),
            score: document.getElementById('score-val'),
            speed: document.getElementById('speed-val'),
            finalScore: document.getElementById('final-score'),
            canvas: document.getElementById('game-canvas')
        };

        // --- Initialization ---
        function init() {
            // Scene
            scene = new THREE.Scene();
            scene.fog = new THREE.FogExp2(CONFIG.colors.skyTop, CONFIG.fogDensity);
            scene.background = new THREE.Color(CONFIG.colors.skyTop);

            // Camera
            camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 100);
            camera.position.set(0, CONFIG.cameraHeight, CONFIG.cameraDistance);
            camera.lookAt(0, 0, -10);

            // Renderer
            renderer = new THREE.WebGLRenderer({ 
                canvas: els.canvas, 
                antialias: true,
                powerPreference: "high-performance"
            });
            renderer.setSize(window.innerWidth, window.innerHeight);
            renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2)); // Cap pixel ratio for performance
            renderer.shadowMap.enabled = true;
            renderer.shadowMap.type = THREE.PCFSoftShadowMap;

            // Lighting
            setupLights();

            // Objects
            createEnvironment();
            createPlayer();
            createParticleSystem();

            // Listeners
            window.addEventListener('resize', onResize);
            document.addEventListener('keydown', onKey);
            document.addEventListener('touchstart', onTouch, { passive: false });

            // Buttons
            document.getElementById('start-btn').addEventListener('click', startGame);
            document.getElementById('restart-btn').addEventListener('click', resetGame);
            document.getElementById('resume-btn').addEventListener('click', togglePause);
            document.getElementById('pause-btn-hud').addEventListener('click', (e) => {
                e.target.blur(); // Remove focus
                togglePause();
            });
            
            // Initial Render
            renderer.render(scene, camera);
        }

        function setupLights() {
            const ambient = new THREE.AmbientLight(0xffffff, 0.4);
            scene.add(ambient);

            const dirLight = new THREE.DirectionalLight(0xffffff, 0.8);
            dirLight.position.set(20, 50, 20);
            dirLight.castShadow = true;
            dirLight.shadow.mapSize.width = 1024;
            dirLight.shadow.mapSize.height = 1024;
            dirLight.shadow.camera.near = 0.5;
            dirLight.shadow.camera.far = 100;
            // Optimize shadow camera bounds
            dirLight.shadow.camera.left = -20;
            dirLight.shadow.camera.right = 20;
            dirLight.shadow.camera.top = 20;
            dirLight.shadow.camera.bottom = -20;
            scene.add(dirLight);
            
            // Car headlights simulated glow
            const pointLight = new THREE.PointLight(0xffaa00, 0.5, 10);
            pointLight.position.set(0, 2, 0);
            scene.add(pointLight);
        }

        function createEnvironment() {
            // Asphalt Texture Generation
            const canvas = document.createElement('canvas');
            canvas.width = 512; 
            canvas.height = 512;
            const ctx = canvas.getContext('2d');
            
            // Base
            ctx.fillStyle = '#222';
            ctx.fillRect(0, 0, 512, 512);
            
            // Noise
            for(let i=0; i<50000; i++) {
                const v = Math.random() * 50 + 30; // 30-80
                ctx.fillStyle = `rgb(${v},${v},${v})`;
                ctx.fillRect(Math.random() * 512, Math.random() * 512, 2, 2);
            }
            
            const roadTex = new THREE.CanvasTexture(canvas);
            roadTex.wrapS = THREE.RepeatWrapping;
            roadTex.wrapT = THREE.RepeatWrapping;
            roadTex.repeat.set(1, 20);
            if (renderer.capabilities.getMaxAnisotropy) {
                roadTex.anisotropy = renderer.capabilities.getMaxAnisotropy();
            }

            // Base Plane (Ground)
            const planeGeo = new THREE.PlaneGeometry(200, 200);
            const planeMat = new THREE.MeshPhongMaterial({ 
                color: CONFIG.colors.grass,
                flatShading: true
            });
            const ground = new THREE.Mesh(planeGeo, planeMat);
            ground.rotation.x = -Math.PI / 2;
            ground.position.y = -0.1;
            scene.add(ground);

            // Road Strip
            const roadGeo = new THREE.PlaneGeometry(12, 200);
            const roadMat = new THREE.MeshPhongMaterial({ 
                map: roadTex,
                roughness: 0.8 
            });
            const road = new THREE.Mesh(roadGeo, roadMat);
            road.rotation.x = -Math.PI / 2;
            road.receiveShadow = true;
            scene.add(road);
            
            // Global Reference for animation
            roadChunk = road;

            // Moving Lines
            const lineGeo = new THREE.PlaneGeometry(0.2, 4);
            const lineMat = new THREE.MeshBasicMaterial({ color: 0xffffff });
            
            for (let i = 0; i < 20; i++) {
                // Left Divider
                let l1 = new THREE.Mesh(lineGeo, lineMat);
                l1.rotation.x = -Math.PI / 2;
                l1.position.set(-CONFIG.laneWidth/2, 0.02, -i * 10);
                scene.add(l1);
                roadLines.push(l1);

                // Right Divider
                let l2 = new THREE.Mesh(lineGeo, lineMat);
                l2.rotation.x = -Math.PI / 2;
                l2.position.set(CONFIG.laneWidth/2, 0.02, -i * 10);
                scene.add(l2);
                roadLines.push(l2);
            }
        }

        function createPlayer() {
            player = new THREE.Group();

            // Realistic Car Shape (Simplified Low Poly)
            const bodyMat = new THREE.MeshPhongMaterial({ color: CONFIG.colors.car });
            const glassMat = new THREE.MeshPhongMaterial({ color: 0x111111, shininess: 100 });
            
            // Main Chassis
            const chassisGeo = new THREE.BoxGeometry(1.6, 0.6, 3.2);
            const chassis = new THREE.Mesh(chassisGeo, bodyMat);
            chassis.position.y = 0.6;
            chassis.castShadow = true;
            player.add(chassis);

            // Top Cabin
            const cabinGeo = new THREE.BoxGeometry(1.4, 0.5, 1.8);
            const cabin = new THREE.Mesh(cabinGeo, glassMat);
            cabin.position.set(0, 1.1, -0.2);
            cabin.castShadow = true;
            player.add(cabin);

            // Wheels
            const wheelGeo = new THREE.CylinderGeometry(0.35, 0.35, 0.3, 16);
            const wheelMat = new THREE.MeshPhongMaterial({ color: 0x222222 });
            wheelGeo.rotateZ(Math.PI/2);
            
            const wPos = [[-0.8, 1], [0.8, 1], [-0.8, -1], [0.8, -1]];
            wPos.forEach(p => {
                const w = new THREE.Mesh(wheelGeo, wheelMat);
                w.position.set(p[0], 0.35, p[1]);
                w.castShadow = true;
                player.add(w);
            });

            // Tail Lights
            const tlGeo = new THREE.BoxGeometry(0.3, 0.15, 0.1);
            const tlMat = new THREE.MeshBasicMaterial({ color: 0xff0000 });
            const tl1 = new THREE.Mesh(tlGeo, tlMat); tl1.position.set(-0.5, 0.7, 1.6); player.add(tl1);
            const tl2 = new THREE.Mesh(tlGeo, tlMat); tl2.position.set(0.5, 0.7, 1.6); player.add(tl2);

            scene.add(player);
        }

        function createParticleSystem() {
            // Speed Lines / Wind Particles
            const count = 100;
            const geo = new THREE.BufferGeometry();
            const pos = [];
            for(let i=0; i<count; i++) {
                pos.push(
                    (Math.random() - 0.5) * 40, // x
                    (Math.random()) * 10,       // y
                    -Math.random() * 100        // z
                );
            }
            geo.setAttribute('position', new THREE.Float32BufferAttribute(pos, 3));
            const mat = new THREE.PointsMaterial({
                color: 0xffffff,
                size: 0.15,
                transparent: true,
                opacity: 0.4,
                sizeAttenuation: true
            });
            const system = new THREE.Points(geo, mat);
            scene.add(system);
            particles.push(system);
        }

        function spawnEnemy() {
            const lanes = [-1, 0, 1];
            const lane = lanes[Math.floor(Math.random() * lanes.length)];
            
            // Ensure we don't spawn exactly on top of another recent enemy
            const tooClose = enemies.some(e => e.position.z < -40 && e.lane === lane);
            if (tooClose) return;

            const enemy = new THREE.Group();
            // Random Color
            const color = new THREE.Color().setHSL(Math.random(), 0.7, 0.5);
            const mat = new THREE.MeshPhongMaterial({ color: color });
            
            const body = new THREE.Mesh(new THREE.BoxGeometry(1.6, 0.7, 3.2), mat);
            body.position.y = 0.65;
            body.castShadow = true;
            enemy.add(body);
            
            const cabin = new THREE.Mesh(new THREE.BoxGeometry(1.4, 0.5, 1.5), new THREE.MeshPhongMaterial({color:0x222222}));
            cabin.position.set(0, 1.2, 0);
            enemy.add(cabin);
            
            enemy.position.set(lane * CONFIG.laneWidth, 0, -100);
            enemy.lane = lane; // Custom property for logic
            
            scene.add(enemy);
            enemies.push(enemy);
        }

        function spawnScenery() {
            // Trees or Rocks on side
            const side = Math.random() > 0.5 ? 1 : -1;
            const x = side * (8 + Math.random() * 15);
            
            const tree = new THREE.Group();
            const trunk = new THREE.Mesh(
                new THREE.CylinderGeometry(0.4, 0.6, 2, 6),
                new THREE.MeshLambertMaterial({color: 0x5d4037})
            );
            trunk.position.y = 1;
            tree.add(trunk);
            
            const leaves = new THREE.Mesh(
                new THREE.ConeGeometry(2, 4, 8),
                new THREE.MeshLambertMaterial({color: 0x2e7d32})
            );
            leaves.position.y = 3;
            tree.add(leaves);
            
            tree.position.set(x, 0, -100);
            scene.add(tree);
            scenery.push(tree);
        }

        // --- Core Game Loop ---
        function loop(time) {
            if (!state.active) return;
            
            // Handle Pause
            if (state.paused) {
                state.lastFrame = time;
                animationId = requestAnimationFrame(loop);
                return;
            }

            const delta = time - state.lastFrame;
            state.lastFrame = time;
            
            // Speed progression
            if (state.speed < 1.5) state.speed += 0.0005;
            
            // Move Player
            state.xPos += (state.lane * CONFIG.laneWidth - state.xPos) * 0.1;
            player.position.x = state.xPos;
            
            // Tilt Effect
            player.rotation.z = (player.position.x - state.lane * CONFIG.laneWidth) * -0.1;
            // Bump Effect
            player.position.y = Math.sin(time * 0.02) * 0.02;

            // Move Road Lines
            roadLines.forEach(line => {
                line.position.z += state.speed;
                if (line.position.z > 10) line.position.z = -100;
            });
            
            // Move Road Texture
            if (roadChunk) {
                // Texture repeats 20 times over 200 units. 1 repeat = 10 units.
                // Speed is units/frame. Offset is 0..1 per repeat.
                // We want to shift offset by speed / 10.
                // Since objects move +Z (towards camera), texture should scroll to simulate forward movement.
                roadChunk.material.map.offset.y -= state.speed / 10;
            }

            // Handle Particles (Wind effect)
            particles.forEach(system => {
                const positions = system.geometry.attributes.position.array;
                // Move particles relative to car speed to simulate wind
                const moveSpeed = state.speed + 0.5; 
                
                for(let i = 2; i < positions.length; i += 3) {
                    positions[i] += moveSpeed;
                    if (positions[i] > 10) {
                        positions[i] = -100 + Math.random() * -20;
                    }
                }
                system.geometry.attributes.position.needsUpdate = true;
            });

            // Logic: Spawning
            if (Math.random() < 0.02) spawnEnemy();
            if (Math.random() < 0.05) spawnScenery();

            // Logic: Enemies
            for (let i = enemies.length - 1; i >= 0; i--) {
                let e = enemies[i];
                e.position.z += state.speed * 0.6; // They move slower than player (relative speed)
                
                // Collision
                const dz = e.position.z - player.position.z;
                const dx = e.position.x - player.position.x;
                
                if (Math.abs(dz) < 3.0 && Math.abs(dx) < 1.4) {
                    endGame();
                    return; // Stop frame
                }

                // Cleanup
                if (e.position.z > 15) {
                    scene.remove(e);
                    enemies.splice(i, 1);
                    state.score += 10;
                    els.score.innerText = state.score;
                }
            }

            // Logic: Scenery
            for (let i = scenery.length - 1; i >= 0; i--) {
                let s = scenery[i];
                s.position.z += state.speed;
                if (s.position.z > 15) {
                    scene.remove(s);
                    scenery.splice(i, 1);
                }
            }

            // HUD Update
            els.speed.innerText = Math.floor(state.speed * 200);

            // Dynamic FOV for speed sensation
            const targetFov = 60 + (state.speed * 20);
            camera.fov += (targetFov - camera.fov) * 0.1;
            camera.updateProjectionMatrix();

            // Render
            renderer.render(scene, camera);
            animationId = requestAnimationFrame(loop);
        }

        // --- Controls ---
        function onKey(e) {
            if (e.key.toLowerCase() === 'p') {
                togglePause();
                return;
            }

            if (!state.active || state.paused) return;
            
            if (e.key === 'ArrowLeft' || e.key.toLowerCase() === 'a') {
                if (state.lane > -1) state.lane--;
            }
            if (e.key === 'ArrowRight' || e.key.toLowerCase() === 'd') {
                if (state.lane < 1) state.lane++;
            }
        }

        function onTouch(e) {
            if (!state.active || state.paused) return;
            
            // Check if touch is on the pause button (simple check via target or coordinates, 
            // but the button click listener handles the pause logic. 
            // We just need to ensure steering doesn't happen if we clicked the button).
            if (e.target.closest('button')) return;

            // Prevent scrolling
            e.preventDefault(); 
            
            const x = e.touches[0].clientX;
            const w = window.innerWidth;
            
            if (x < w / 2) {
                if (state.lane > -1) state.lane--;
            } else {
                if (state.lane < 1) state.lane++;
            }
        }

        function onResize() {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        }

        // --- Game Flow ---
        function startGame() {
            els.menu.classList.add('hidden');
            els.gameOver.classList.add('hidden');
            
            // Reset
            resetWorld();
            state.active = true;
            state.score = 0;
            state.speed = 0.5;
            state.lane = 0;
            state.lastFrame = performance.now();
            
            els.score.innerText = '0';
            
            animationId = requestAnimationFrame(loop);
        }

        function resetGame() {
            startGame();
        }

        function resetWorld() {
            // Clear enemies
            enemies.forEach(e => scene.remove(e));
            enemies = [];
            // Clear scenery
            scenery.forEach(s => scene.remove(s));
            scenery = [];
            
            player.position.set(0, 0, 0);
            state.xPos = 0;
            
            // Reset lines
            roadLines.forEach((l, i) => {
                const row = Math.floor(i / 2);
                l.position.z = -row * 10;
            });
        }

        function togglePause() {
            if (!state.active) return;
            state.paused = !state.paused;
            
            if (state.paused) {
                els.pauseMenu.classList.remove('hidden');
            } else {
                els.pauseMenu.classList.add('hidden');
            }
        }

        function endGame() {
            state.active = false;
            cancelAnimationFrame(animationId);
            els.finalScore.innerText = state.score;
            els.gameOver.classList.remove('hidden');
        }

        // Start
        init();

    </script>
</body>
</html>