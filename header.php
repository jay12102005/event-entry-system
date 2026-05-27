<?php
<<<<<<< HEAD

=======
>>>>>>> Side
require_once 'config.php';
$currentPage = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION['user_id']) && $currentPage !== 'login.php') {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Sant Entry - PHP & MySQL Web App</title>
    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome for beautiful modern icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        html, body, .glass-container {
            background: #f5f0d8 !important;
        }
    </style>
=======
    <title>Sant Seva Report</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
>>>>>>> Side
</head>
<body>

<!-- ── Bubble Burst Background Canvas ── -->
<canvas id="bubbleCanvas"></canvas>

<script>
(function () {
    'use strict';
<<<<<<< HEAD

=======
>>>>>>> Side
    const canvas = document.getElementById('bubbleCanvas');
    const ctx    = canvas.getContext('2d');

    function resize() {
        canvas.width  = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    resize();
    window.addEventListener('resize', resize);

<<<<<<< HEAD
    // Theme colours — same as CSS variables
    const COLORS = [
        { r: 74,  g: 140, b: 42  },   // --primary  #4a8c2a
        { r: 156, g: 184, b: 74  },   // --accent   #9cb84a
        { r: 212, g: 206, b: 154 },   // gold-cream #d4ce9a
        { r: 93,  g: 184, b: 58  },   // --success  #5db83a
        { r: 45,  g: 107, b: 31  },   // dark green #2d6b1f
    ];

    class Bubble {
        constructor(initial) {
            this.reset(initial === true);
        }

        reset(initial) {
            const W = canvas.width;
            const H = canvas.height;

            this.x         = Math.random() * W;
            this.y         = initial ? Math.random() * H : H + 50;

            this.maxR      = 14 + Math.random() * 36;
            this.r         = initial ? Math.random() * this.maxR : 3;
            this.growSpeed = 0.15 + Math.random() * 0.25;

            this.vy        = -(0.2 + Math.random() * 0.5);
            this.vx        = (Math.random() - 0.5) * 0.3;

            this.maxAlpha  = 0.10 + Math.random() * 0.16;
            this.alpha     = initial ? Math.random() * this.maxAlpha : 0;
            this.fadeIn    = true;

            // 'grow' → 'float' → 'burst'
            this.phase          = initial ? 'float' : 'grow';
            this.burstProgress  = 0;
            this.shards         = [];

            const c       = COLORS[Math.floor(Math.random() * COLORS.length)];
=======
    // Violet / Cyan theme colours
    const COLORS = [
        { r: 124, g: 58,  b: 237 },  // --primary  #7c3aed
        { r: 167, g: 139, b: 250 },  // --primary-light #a78bfa
        { r: 6,   g: 182, b: 212 },  // --accent   #06b6d4
        { r: 34,  g: 211, b: 238 },  // --accent-light #22d3ee
        { r: 91,  g: 33,  b: 182 },  // --primary-dark #5b21b6
    ];

    class Bubble {
        constructor(initial) { this.reset(initial === true); }

        reset(initial) {
            const W = canvas.width, H = canvas.height;
            this.x         = Math.random() * W;
            this.y         = initial ? Math.random() * H : H + 50;
            this.maxR      = 12 + Math.random() * 30;
            this.r         = initial ? Math.random() * this.maxR : 3;
            this.growSpeed = 0.12 + Math.random() * 0.22;
            this.vy        = -(0.18 + Math.random() * 0.45);
            this.vx        = (Math.random() - 0.5) * 0.28;
            this.maxAlpha  = 0.08 + Math.random() * 0.14;
            this.alpha     = initial ? Math.random() * this.maxAlpha : 0;
            this.fadeIn    = true;
            this.phase     = initial ? 'float' : 'grow';
            this.burstProgress = 0;
            this.shards    = [];
            const c = COLORS[Math.floor(Math.random() * COLORS.length)];
>>>>>>> Side
            this.cr = c.r; this.cg = c.g; this.cb = c.b;
        }

        update() {
            if (this.phase === 'grow') {
                this.r += this.growSpeed;
                if (this.alpha < this.maxAlpha) this.alpha += 0.007;
                if (this.r >= this.maxR) { this.r = this.maxR; this.phase = 'float'; }
            }
<<<<<<< HEAD

            if (this.phase === 'float') {
                this.x += this.vx;
                this.y += this.vy;
                if (this.fadeIn && this.alpha < this.maxAlpha) {
                    this.alpha += 0.004;
                } else { this.fadeIn = false; }

                const gone = this.y + this.r < -30 ||
                             this.x < -this.r - 30 ||
                             this.x > canvas.width + this.r + 30;
                if (gone) { this.reset(false); return; }

                // ~0.06% chance per frame to burst
                if (Math.random() < 0.0006) { this._initBurst(); this.phase = 'burst'; }
            }

            if (this.phase === 'burst') {
                this.burstProgress += 0.05;
                this.shards.forEach(s => {
                    s.x  += s.vx;
                    s.y  += s.vy;
                    s.vy += 0.045;
                    s.a  -= 0.030;
                    s.r  *= 0.96;
                });
                if (this.burstProgress >= 1) { this.reset(false); }
=======
            if (this.phase === 'float') {
                this.x += this.vx; this.y += this.vy;
                if (this.fadeIn && this.alpha < this.maxAlpha) this.alpha += 0.004;
                else this.fadeIn = false;
                const gone = this.y + this.r < -30 || this.x < -this.r - 30 || this.x > canvas.width + this.r + 30;
                if (gone) { this.reset(false); return; }
                if (Math.random() < 0.0005) { this._initBurst(); this.phase = 'burst'; }
            }
            if (this.phase === 'burst') {
                this.burstProgress += 0.05;
                this.shards.forEach(s => { s.x += s.vx; s.y += s.vy; s.vy += 0.04; s.a -= 0.028; s.r *= 0.96; });
                if (this.burstProgress >= 1) this.reset(false);
>>>>>>> Side
            }
        }

        _initBurst() {
            const count = 5 + Math.floor(Math.random() * 6);
            this.shards = [];
            for (let i = 0; i < count; i++) {
                const angle = (Math.PI * 2 / count) * i + Math.random() * 0.6;
<<<<<<< HEAD
                const spd   = 0.7 + Math.random() * 1.8;
                this.shards.push({
                    x: this.x, y: this.y,
                    vx: Math.cos(angle) * spd,
                    vy: Math.sin(angle) * spd - 1.0,
                    r:  this.r * (0.1 + Math.random() * 0.2),
                    a:  this.alpha,
                });
=======
                const spd   = 0.6 + Math.random() * 1.6;
                this.shards.push({ x: this.x, y: this.y, vx: Math.cos(angle)*spd, vy: Math.sin(angle)*spd - 0.9, r: this.r*(0.1+Math.random()*0.2), a: this.alpha });
>>>>>>> Side
            }
        }

        draw() {
            const { cr, cg, cb } = this;
<<<<<<< HEAD

            if (this.phase === 'grow' || this.phase === 'float') {
                // Radial gradient fill — real soap-bubble look
                const grad = ctx.createRadialGradient(
                    this.x - this.r * 0.3, this.y - this.r * 0.35, this.r * 0.04,
                    this.x, this.y, this.r
                );
                grad.addColorStop(0,   `rgba(${cr},${cg},${cb},${this.alpha})`);
                grad.addColorStop(0.55,`rgba(${cr},${cg},${cb},${this.alpha * 0.35})`);
                grad.addColorStop(1,   `rgba(${cr},${cg},${cb},0)`);

                ctx.beginPath();
                ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
                ctx.fillStyle = grad;
                ctx.fill();

                // Thin ring border
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
                ctx.strokeStyle = `rgba(${cr},${cg},${cb},${this.alpha * 1.5})`;
                ctx.lineWidth   = 1;
                ctx.stroke();

                // Shine spot — top-left
                ctx.beginPath();
                ctx.arc(
                    this.x - this.r * 0.28,
                    this.y - this.r * 0.30,
                    this.r * 0.20,
                    0, Math.PI * 2
                );
                ctx.fillStyle = `rgba(255,255,255,${this.alpha * 0.6})`;
                ctx.fill();
            }

            if (this.phase === 'burst') {
                // Expanding ring
                const bp      = this.burstProgress;
                const expandR = this.r + this.r * bp * 1.5;
                const rAlpha  = (1 - bp) * this.maxAlpha * 2;

                ctx.beginPath();
                ctx.arc(this.x, this.y, expandR, 0, Math.PI * 2);
                ctx.strokeStyle = `rgba(${cr},${cg},${cb},${rAlpha})`;
                ctx.lineWidth   = Math.max(0.3, 2.2 * (1 - bp));
                ctx.stroke();

                // Shard particles
                this.shards.forEach(s => {
                    if (s.a <= 0 || s.r <= 0) return;
                    ctx.beginPath();
                    ctx.arc(s.x, s.y, Math.max(0.4, s.r), 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(${cr},${cg},${cb},${Math.max(0, s.a)})`;
                    ctx.fill();
=======
            if (this.phase === 'grow' || this.phase === 'float') {
                const grad = ctx.createRadialGradient(this.x - this.r*0.3, this.y - this.r*0.35, this.r*0.04, this.x, this.y, this.r);
                grad.addColorStop(0,    `rgba(${cr},${cg},${cb},${this.alpha})`);
                grad.addColorStop(0.55, `rgba(${cr},${cg},${cb},${this.alpha*0.35})`);
                grad.addColorStop(1,    `rgba(${cr},${cg},${cb},0)`);
                ctx.beginPath(); ctx.arc(this.x, this.y, this.r, 0, Math.PI*2);
                ctx.fillStyle = grad; ctx.fill();
                ctx.beginPath(); ctx.arc(this.x, this.y, this.r, 0, Math.PI*2);
                ctx.strokeStyle = `rgba(${cr},${cg},${cb},${this.alpha*1.4})`; ctx.lineWidth = 0.8; ctx.stroke();
                ctx.beginPath(); ctx.arc(this.x - this.r*0.28, this.y - this.r*0.30, this.r*0.18, 0, Math.PI*2);
                ctx.fillStyle = `rgba(255,255,255,${this.alpha*0.5})`; ctx.fill();
            }
            if (this.phase === 'burst') {
                const bp = this.burstProgress, expandR = this.r + this.r*bp*1.4, rAlpha = (1-bp)*this.maxAlpha*2;
                ctx.beginPath(); ctx.arc(this.x, this.y, expandR, 0, Math.PI*2);
                ctx.strokeStyle = `rgba(${cr},${cg},${cb},${rAlpha})`; ctx.lineWidth = Math.max(0.3, 2*(1-bp)); ctx.stroke();
                this.shards.forEach(s => {
                    if (s.a <= 0 || s.r <= 0) return;
                    ctx.beginPath(); ctx.arc(s.x, s.y, Math.max(0.4, s.r), 0, Math.PI*2);
                    ctx.fillStyle = `rgba(${cr},${cg},${cb},${Math.max(0, s.a)})`; ctx.fill();
>>>>>>> Side
                });
            }
        }
    }

<<<<<<< HEAD
    // Pool of 30 bubbles
    const bubbles = Array.from({ length: 30 }, (_, i) => new Bubble(i < 20));

=======
    const bubbles = Array.from({ length: 28 }, (_, i) => new Bubble(i < 18));
>>>>>>> Side
    function loop() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        bubbles.forEach(b => { b.update(); b.draw(); });
        requestAnimationFrame(loop);
    }
    loop();
<<<<<<< HEAD

})();
</script>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="entry.php" class="nav-brand">
                <i class="fa-solid fa-database"></i> Sant Entry
            </a>
            <ul class="nav-links">
                <li>
                    <a href="create_master.php" class="<?php echo $currentPage == 'create_master.php' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-plus-circle"></i> Create New
                    </a>
                </li>
                <li>
                    <a href="entry.php" class="<?php echo $currentPage == 'entry.php' || $currentPage == '' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-pen-to-square"></i> Entry Page
                    </a>
                </li>
                <li>
                    <a href="reports.php" class="<?php echo $currentPage == 'reports.php' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-chart-line"></i> Reports Page
                    </a>
                </li>
                <li>
                    <a href="logout.php" class="btn-logout">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="glass-container">
=======
})();
</script>

<!-- ── Navbar ── -->
<nav class="navbar">
    <div class="nav-container">
        <a href="entry.php" class="nav-brand">
            <i class="fa-solid fa-database"></i>
            Sant Seva Report
        </a>
        <ul class="nav-links">
            <li>
                <a href="create_master.php" class="<?php echo $currentPage === 'create_master.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-layer-group"></i> Master Data
                </a>
            </li>
            <li>
                <a href="entry.php" class="<?php echo ($currentPage === 'entry.php' || $currentPage === '') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-pen-to-square"></i> New Entry
                </a>
            </li>
            <li>
                <a href="reports.php" class="<?php echo $currentPage === 'reports.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-chart-bar"></i> Reports
                </a>
            </li>
            <li>
                <a href="logout.php" class="btn-logout">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- ── Main Container ── -->
<div class="glass-container">
>>>>>>> Side
