<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Play Master Thief 3D - The ultimate HTML5 stealth runner game. Evade security drones, collect loot, and escape across the rooftops. Play for free now!">
    <meta name="keywords" content="thief game, stealth game, 3d game, browser game, endless runner, heist simulator">
    <meta name="author" content="GameDev AI">
    <meta name="theme-color" content="#000000">
    
    <!-- Open Graph for Social SEO -->
    <meta property="og:title" content="Master Thief 3D">
    <meta property="og:description" content="Evade security and steal the loot in this realistic 3D browser game.">
    <meta property="og:type" content="website">
    
    <title>Master Thief 3D | Realistic Stealth Runner Game</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --ui-font: 'Courier New', Courier, monospace;
            --accent-color: #00ff41; /* Hacker Green */
            --danger-color: #ff0000;
        }

        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: white !important;
            font-family: var(--ui-font);
            touch-action: none;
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
            color: white;
            background-color: white !important;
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
            color: var(--accent-color);
            text-shadow: 0 0 10px var(--accent-color);
            font-weight: 900;
            font-size: 1.5rem;
            letter-spacing: 2px;
            pointer-events: auto;
            background: rgba(0, 0, 0, 0.6);
            padding: 5px 15px;
            border: 1px solid var(--accent-color);
        }

        /* Menu Screens */
        .menu-screen {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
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
            color: white;
            text-shadow: 4px 4px 0 #000;
            text-transform: uppercase;
            letter-spacing: 5px;
            text-align: center;
        }
        
        h1.game-title span {
            color: var(--accent-color);
        }

        .btn-start {
            margin-top: 2rem;
            padding: 15px 50px;
            font-size: 1.5rem;
            font-weight: 800;
            background-color: transparent;
            color: var(--accent-color);
            border: 2px solid var(--accent-color);
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.2s;
            box-shadow: 0 0 15px var(--accent-color);
        }

        .btn-start:hover {
            background-color: var(--accent-color);
            color: #000;
            box-shadow: 0 0 30px var(--accent-color);
            transform: scale(1.05);
        }
        
        .controls-info {
            margin-top: 2rem;
            color: #ccc;
            font-size: 0.9rem;
            text-align: center;
            max-width: 400px;
            font-family: sans-serif;
        }
        
        .key-badge {
            background: #222;
            padding: 2px 8px;
            border-radius: 4px;
            border: 1px solid #444;
            color: #fff;
            font-weight: bold;
            display: inline-block;
            margin: 0 2px;
        }
        
        #pause-btn-hud {
            color: var(--accent-color);
            border-color: var(--accent-color);
            background: rgba(0,0,0,0.8);
        }
        
        #pause-btn-hud:hover {
            background: var(--accent-color);
            color: #000;
        }
    </style>
</head>
<body>

    <!-- Semantic Header -->
    <header class="visually-hidden">
        <h1>Master Thief 3D Game</h1>
        <p>A realistic stealth heist game.</p>
    </header>

    <!-- 3D Canvas -->
    <canvas id="game-canvas" aria-label="3D Stealth Game Screen"></canvas>

    <!-- In-Game HUD -->
    <div id="ui-layer">
        <div class="d-flex justify-content-between w-100 align-items-start">
            <div class="hud-text">LOOT: $<span id="score-val">0</span></div>
            
            <!-- Pause Button -->
            <button id="pause-btn-hud" class="btn rounded-0 p-2 lh-1 shadow-sm" aria-label="Pause Game" style="width: 50px; height: 50px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M5.5 3.5A1.5 1.5 0 0 1 7 5v6a1.5 1.5 0 0 1-3 0V5a1.5 1.5 0 0 1 1.5-1.5zm5 0A1.5 1.5 0 0 1 12 5v6a1.5 1.5 0 0 1-3 0V5a1.5 1.5 0 0 1 1.5-1.5z"/>
                </svg>
            </button>

            <div class="hud-text" style="color: #ff4444; border-color: #ff4444;">DANGER</div>
        </div>
    </div>

    <!-- Main Menu -->
    <div id="main-menu" class="menu-screen">
        <h1 class="game-title">MASTER <span>THIEF</span></h1>
        <p class="lead text-light mb-4" style="font-family: sans-serif;">Escape the rooftops. Don't get caught.</p>
        <button class="btn btn-start" id="start-btn">START HEIST</button>
        
        <div class="controls-info">
            <p>Controls:</p>
            <p><span class="key-badge">←</span> <span class="key-badge">→</span> or <span class="key-badge">A</span> <span class="key-badge">D</span> to Dodge</p>
            <p><span class="key-badge">P</span> to Pause</p>
        </div>
    </div>

    <!-- Pause Menu -->
    <div id="pause-menu" class="menu-screen hidden">
        <h2 class="display-3 fw-bold text-white">PAUSED</h2>
        <p class="h4 mb-4 text-white">Planning next move...</p>
        <button class="btn btn-start" id="resume-btn">RESUME</button>
        <div class="controls-info mt-3">
            <p>Press <span class="key-badge">P</span> to Resume</p>
        </div>
    </div>

    <!-- Game Over Screen -->
    <div id="game-over-menu" class="menu-screen hidden">
        <h2 class="display-3 fw-bold text-danger">BUSTED!</h2>
        <p class="h3 mb-4 text-white">Loot Secured: $<span id="final-score">0</span></p>
        <button class="btn btn-start" id="restart-btn">TRY AGAIN</button>
    </div>

    <!-- Semantic Footer -->
    <footer class="visually-hidden">
        <p>&copy; 2023 GameDev AI. All rights reserved.</p>
    </footer>

    <!-- Three.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    
    <script>
        /**
         * Master Thief 3D - Stealth Runner
         */

        // --- Configuration ---
        const CONFIG = {
            laneWidth: 2.5,
            cameraHeight: 4,
            cameraDistance: 7,
            fogDensity: 0.02,
            colors: {
                sky: 0x050505,
                ground: 0x111111,
                building: 0x222222,
                accent: 0x00ff41, // Green
                danger: 0xff0000  // Red
            }
        };

        // --- State ---
        const state = {
            active: false,
            paused: false,
            score: 0,
            speed: 0,
            lane: 0, // -1, 0, 1
            xPos: 0,
            lastFrame: 0,
            bobble: 0
        };

        // --- Globals ---
        let scene, camera, renderer;
        let player, playerModel;
        let floorChunk;
        let obstacles = [];
        let loot = [];
        let scenery = [];
        let animationId;

        // --- DOM ---
        const els = {
            menu: document.getElementById('main-menu'),
            pauseMenu: document.getElementById('pause-menu'),
            gameOver: document.getElementById('game-over-menu'),
            score: document.getElementById('score-val'),
            finalScore: document.getElementById('final-score'),
            canvas: document.getElementById('game-canvas')
        };

        // --- Init ---
        function init() {
            scene = new THREE.Scene();
            scene.fog = new THREE.FogExp2(CONFIG.colors.sky, CONFIG.fogDensity);
            scene.background = new THREE.Color(CONFIG.colors.sky);

            camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 100);
            camera.position.set(0, CONFIG.cameraHeight, CONFIG.cameraDistance);
            camera.lookAt(0, 0, -5);

            renderer = new THREE.WebGLRenderer({ 
                canvas: els.canvas, 
                antialias: true,
                powerPreference: "high-performance"
            });
            renderer.setSize(window.innerWidth, window.innerHeight);
            renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
            renderer.shadowMap.enabled = true;
            renderer.shadowMap.type = THREE.PCFSoftShadowMap;

            setupLights();
            createEnvironment();
            createPlayer();

            window.addEventListener('resize', onResize);
            document.addEventListener('keydown', onKey);
            document.addEventListener('touchstart', onTouch, { passive: false });

            document.getElementById('start-btn').addEventListener('click', startGame);
            document.getElementById('restart-btn').addEventListener('click', resetGame);
            document.getElementById('resume-btn').addEventListener('click', togglePause);
            document.getElementById('pause-btn-hud').addEventListener('click', (e) => {
                e.target.blur();
                togglePause();
            });
            
            renderer.render(scene, camera);
        }

        function setupLights() {
            const ambient = new THREE.AmbientLight(0xffffff, 0.2);
            scene.add(ambient);

            // Moon/City Light
            const dirLight = new THREE.DirectionalLight(0xaaccff, 0.5);
            dirLight.position.set(20, 50, -20);
            dirLight.castShadow = true;
            dirLight.shadow.mapSize.width = 1024;
            dirLight.shadow.mapSize.height = 1024;
            scene.add(dirLight);
            
            // Player Flashlight/Aura
            const pointLight = new THREE.PointLight(CONFIG.colors.accent, 0.3, 10);
            pointLight.position.set(0, 2, 2);
            scene.add(pointLight);
        }

        function createEnvironment() {
            // Rooftop Floor
            const planeGeo = new THREE.PlaneGeometry(20, 200);
            const planeMat = new THREE.MeshPhongMaterial({ 
                color: CONFIG.colors.ground,
                shininess: 10
            });
            const ground = new THREE.Mesh(planeGeo, planeMat);
            ground.rotation.x = -Math.PI / 2;
            ground.position.z = -50;
            ground.receiveShadow = true;
            scene.add(ground);
            floorChunk = ground;

            // Cityscape (Distant Buildings)
            for(let i=0; i<20; i++) {
                spawnCityBuilding();
            }
        }
        
        function spawnCityBuilding() {
            const h = 10 + Math.random() * 40;
            const w = 5 + Math.random() * 10;
            const d = 5 + Math.random() * 10;
            const geo = new THREE.BoxGeometry(w, h, d);
            const mat = new THREE.MeshLambertMaterial({ color: 0x0a0a0a });
            const mesh = new THREE.Mesh(geo, mat);
            
            const side = Math.random() > 0.5 ? 1 : -1;
            const x = side * (15 + Math.random() * 30);
            const z = -10 - Math.random() * 100;
            
            mesh.position.set(x, h/2 - 20, z); // Sunk down
            scene.add(mesh);
            scenery.push(mesh);
        }

        function createPlayer() {
            player = new THREE.Group();

            // Simple Humanoid Shape
            const mat = new THREE.MeshPhongMaterial({ color: 0x111111 }); // Black suit
            
            // Body
            const bodyGeo = new THREE.BoxGeometry(0.6, 1.2, 0.4);
            const body = new THREE.Mesh(bodyGeo, mat);
            body.position.y = 0.6;
            body.castShadow = true;
            player.add(body);
            
            // Head
            const headGeo = new THREE.BoxGeometry(0.4, 0.4, 0.4);
            const head = new THREE.Mesh(headGeo, mat);
            head.position.y = 1.4;
            head.castShadow = true;
            player.add(head);

            // Backpack (Loot Bag)
            const bagGeo = new THREE.BoxGeometry(0.5, 0.7, 0.3);
            const bagMat = new THREE.MeshPhongMaterial({ color: 0x333333 });
            const bag = new THREE.Mesh(bagGeo, bagMat);
            bag.position.set(0, 0.8, -0.3);
            player.add(bag);
            
            // Night Vision Goggles (Green Eyes)
            const eyeGeo = new THREE.BoxGeometry(0.3, 0.05, 0.05);
            const eyeMat = new THREE.MeshBasicMaterial({ color: CONFIG.colors.accent });
            const eye = new THREE.Mesh(eyeGeo, eyeMat);
            eye.position.set(0, 1.45, 0.21);
            player.add(eye);

            playerModel = player;
            scene.add(player);
        }

        function spawnObstacle() {
            const lane = Math.floor(Math.random() * 3) - 1;
            const type = Math.random();
            
            let mesh;
            
            if (type < 0.6) {
                // Static Obstacle: Chimney / AC Unit
                const geo = new THREE.BoxGeometry(1.5, 1.5, 1.5);
                const mat = new THREE.MeshPhongMaterial({ color: 0x444444 });
                mesh = new THREE.Mesh(geo, mat);
                mesh.position.y = 0.75;
                mesh.name = 'obstacle';
            } else {
                // Moving Obstacle: Security Drone
                const group = new THREE.Group();
                const body = new THREE.Mesh(new THREE.SphereGeometry(0.5), new THREE.MeshPhongMaterial({color: 0x222}));
                group.add(body);
                
                // Red Eye
                const eye = new THREE.Mesh(new THREE.SphereGeometry(0.15), new THREE.MeshBasicMaterial({color: CONFIG.colors.danger}));
                eye.position.z = 0.4;
                group.add(eye);
                
                // Light Cone
                const cone = new THREE.Mesh(new THREE.ConeGeometry(0.5, 2, 8, 1, true), new THREE.MeshBasicMaterial({color: CONFIG.colors.danger, transparent: true, opacity: 0.2}));
                cone.rotation.x = -Math.PI/2;
                cone.position.z = 1.5;
                group.add(cone);

                mesh = group;
                mesh.position.y = 2; // Flying
                mesh.name = 'drone';
            }

            mesh.position.x = lane * CONFIG.laneWidth;
            mesh.position.z = -100;
            mesh.lane = lane;
            mesh.castShadow = true;
            
            scene.add(mesh);
            obstacles.push(mesh);
        }

        function spawnLoot() {
            const lane = Math.floor(Math.random() * 3) - 1;
            // Check if occupied by obstacle
            const occupied = obstacles.some(o => o.lane === lane && o.position.z < -90);
            if(occupied) return;

            const geo = new THREE.OctahedronGeometry(0.4);
            const mat = new THREE.MeshPhongMaterial({ 
                color: CONFIG.colors.accent,
                emissive: 0x004400,
                shininess: 100
            });
            const mesh = new THREE.Mesh(geo, mat);
            
            mesh.position.set(lane * CONFIG.laneWidth, 1, -100);
            mesh.rotation.y = Math.random() * Math.PI;
            
            // Glow
            const pointLight = new THREE.PointLight(CONFIG.colors.accent, 0.5, 3);
            mesh.add(pointLight);

            scene.add(mesh);
            loot.push(mesh);
        }

        // --- Loop ---
        function loop(time) {
            if (!state.active) return;
            if (state.paused) {
                state.lastFrame = time;
                animationId = requestAnimationFrame(loop);
                return;
            }

            const delta = time - state.lastFrame;
            state.lastFrame = time;
            
            // Speed
            if (state.speed < 0.6) state.speed += 0.0001;

            // Player Movement (Lerp)
            state.xPos += (state.lane * CONFIG.laneWidth - state.xPos) * 0.15;
            player.position.x = state.xPos;
            
            // Running Bobble
            state.bobble += state.speed * 0.8;
            player.position.y = Math.sin(state.bobble) * 0.1;
            player.rotation.x = Math.sin(state.bobble) * 0.05 + 0.1; // Lean forward
            
            // Ground Scroll
            floorChunk.material.map && (floorChunk.material.map.offset.y -= state.speed / 10);

            // Spawning
            if (Math.random() < 0.02) spawnObstacle();
            if (Math.random() < 0.03) spawnLoot();
            if (Math.random() < 0.05) spawnCityBuilding();

            // Obstacles Logic
            for (let i = obstacles.length - 1; i >= 0; i--) {
                let o = obstacles[i];
                o.position.z += state.speed;
                
                if (o.name === 'drone') {
                    o.position.x += Math.sin(time * 0.005 + i) * 0.02; // Hover sway
                }

                // Collision
                if (o.position.z > -1 && o.position.z < 1) {
                    if (Math.abs(o.position.x - player.position.x) < 0.8) {
                        endGame();
                        return;
                    }
                }

                if (o.position.z > 10) {
                    scene.remove(o);
                    obstacles.splice(i, 1);
                }
            }

            // Loot Logic
            for (let i = loot.length - 1; i >= 0; i--) {
                let l = loot[i];
                l.position.z += state.speed;
                l.rotation.y += 0.05;

                // Collect
                if (l.position.z > -1 && l.position.z < 1) {
                    if (Math.abs(l.position.x - player.position.x) < 0.8) {
                        // Collected!
                        scene.remove(l);
                        loot.splice(i, 1);
                        state.score += 100;
                        els.score.innerText = state.score;
                        continue;
                    }
                }

                if (l.position.z > 10) {
                    scene.remove(l);
                    loot.splice(i, 1);
                }
            }
            
            // Scenery Logic
            for (let i = scenery.length - 1; i >= 0; i--) {
                let s = scenery[i];
                s.position.z += state.speed;
                if(s.position.z > 20) {
                    scene.remove(s);
                    scenery.splice(i, 1);
                }
            }

            renderer.render(scene, camera);
            animationId = requestAnimationFrame(loop);
        }

        // --- Input ---
        function onKey(e) {
            if (e.key.toLowerCase() === 'p') {
                togglePause();
                return;
            }
            if (!state.active || state.paused) return;
            
            if ((e.key === 'ArrowLeft' || e.key.toLowerCase() === 'a') && state.lane > -1) state.lane--;
            if ((e.key === 'ArrowRight' || e.key.toLowerCase() === 'd') && state.lane < 1) state.lane++;
        }

        function onTouch(e) {
            if (!state.active || state.paused) return;
            if (e.target.closest('button')) return;
            e.preventDefault();
            const x = e.touches[0].clientX;
            if (x < window.innerWidth / 2) {
                if(state.lane > -1) state.lane--;
            } else {
                if(state.lane < 1) state.lane++;
            }
        }

        function onResize() {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        }

        // --- Flow ---
        function startGame() {
            els.menu.classList.add('hidden');
            els.gameOver.classList.add('hidden');
            resetWorld();
            state.active = true;
            state.score = 0;
            state.speed = 0.3;
            state.lane = 0;
            state.lastFrame = performance.now();
            els.score.innerText = '0';
            animationId = requestAnimationFrame(loop);
        }

        function resetGame() {
            startGame();
        }

        function resetWorld() {
            obstacles.forEach(o => scene.remove(o));
            loot.forEach(l => scene.remove(l));
            scenery.forEach(s => scene.remove(s));
            obstacles = [];
            loot = [];
            scenery = [];
            player.position.set(0, 0, 0);
            state.xPos = 0;
        }

        function togglePause() {
            if (!state.active) return;
            state.paused = !state.paused;
            els.pauseMenu.classList.toggle('hidden', !state.paused);
        }

        function endGame() {
            state.active = false;
            cancelAnimationFrame(animationId);
            els.finalScore.innerText = state.score;
            els.gameOver.classList.remove('hidden');
        }

        init();
    </script>
</body>
</html>
