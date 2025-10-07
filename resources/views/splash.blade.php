<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Splash | Sidomulyo Project</title>
    <style>
        /* === Base Styling === */
        body {
            margin: 0;
            padding: 0;
            overflow: hidden;
            height: 100vh;
            background: #000;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            font-family: 'Poppins', sans-serif;
            color: white;
        }

        canvas {
            position: absolute;
            top: 0;
            left: 0;
        }

        /* === Logo animation === */
        .logo {
            width: 120px;
            opacity: 0;
            animation: growLogo 2s ease-out forwards;
            z-index: 3;
        }

        @keyframes growLogo {
            0% { transform: scale(0.1); opacity: 0; }
            50% { transform: scale(1); opacity: 1; }
            100% { transform: scale(2); opacity: 1; }
        }

        /* === Text Typing Effect === */
        .typing {
            position: relative;
            margin-top: 40px;
            font-size: 1.8rem;
            font-weight: 600;
            color: #ffffff;
            text-shadow:
                0 0 10px #00f6ff,
                0 0 20px #00f6ff,
                0 0 40px #0099ff,
                0 0 80px #0099ff;
            white-space: nowrap;
            border-right: 3px solid rgba(255,255,255,0.85);
            width: 0;
            overflow: hidden;
            z-index: 3;
            animation: typing 3s steps(17, end) 1s forwards, blink 0.7s step-end infinite;
        }

        @keyframes typing {
            from { width: 0; }
            to { width: 330px; } /* Lebar pas untuk "SIDOMULYO PROJECT" tanpa terpotong */
        }

        @keyframes blink {
            50% { border-color: transparent; }
        }

        /* === Fade Out === */
        .fade-out {
            animation: fadeOut 1s ease-in forwards;
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }

        /* === Responsive === */
        @media (max-width: 600px) {
            .logo { width: 100px; }
            .typing { font-size: 1.3rem; }
        }
    </style>
</head>
<body>
    <!-- Background Canvas -->
    <canvas id="universe"></canvas>
    <!-- Dust Explosion Canvas -->
    <canvas id="dustCanvas"></canvas>

    <!-- Logo -->
    <img src="{{ asset('images/logo SM.svg') }}" alt="Logo SM" id="logo" class="logo">

    <!-- Typing Text -->
    <div class="typing" id="typingText" style="display:none;">SIDOMULYO PROJECT</div>

    <script>
        /* ====================================
           BACKGROUND: Quantum Blockchain Effect
        ==================================== */
        const bgCanvas = document.getElementById('universe');
        const bgCtx = bgCanvas.getContext('2d');
        bgCanvas.width = innerWidth;
        bgCanvas.height = innerHeight;

        class QuantumParticle {
            constructor(x, y, size, speedX, speedY, color) {
                this.x = x;
                this.y = y;
                this.size = size;
                this.speedX = speedX;
                this.speedY = speedY;
                this.color = color;
            }
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                if (this.x < 0 || this.x > bgCanvas.width) this.speedX *= -1;
                if (this.y < 0 || this.y > bgCanvas.height) this.speedY *= -1;
            }
            draw() {
                bgCtx.beginPath();
                bgCtx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                bgCtx.fillStyle = this.color;
                bgCtx.shadowBlur = 20;
                bgCtx.shadowColor = this.color;
                bgCtx.fill();
            }
        }

        const bgParticles = [];
        function initBackground() {
            const colors = ['#00f6ff', '#0ff', '#0099ff', '#66ffff'];
            for (let i = 0; i < 80; i++) {
                const x = Math.random() * bgCanvas.width;
                const y = Math.random() * bgCanvas.height;
                const size = Math.random() * 2 + 1;
                const speedX = (Math.random() - 0.5) * 1.5;
                const speedY = (Math.random() - 0.5) * 1.5;
                const color = colors[Math.floor(Math.random() * colors.length)];
                bgParticles.push(new QuantumParticle(x, y, size, speedX, speedY, color));
            }
        }

        function connectParticles() {
            for (let a = 0; a < bgParticles.length; a++) {
                for (let b = a; b < bgParticles.length; b++) {
                    const dx = bgParticles[a].x - bgParticles[b].x;
                    const dy = bgParticles[a].y - bgParticles[b].y;
                    const distance = Math.sqrt(dx * dx + dy * dy);
                    if (distance < 100) {
                        bgCtx.strokeStyle = 'rgba(0,255,255,' + (1 - distance / 100) + ')';
                        bgCtx.lineWidth = 0.5;
                        bgCtx.beginPath();
                        bgCtx.moveTo(bgParticles[a].x, bgParticles[a].y);
                        bgCtx.lineTo(bgParticles[b].x, bgParticles[b].y);
                        bgCtx.stroke();
                    }
                }
            }
        }

        function animateBackground() {
            bgCtx.clearRect(0, 0, bgCanvas.width, bgCanvas.height);
            bgParticles.forEach(p => { p.update(); p.draw(); });
            connectParticles();
            requestAnimationFrame(animateBackground);
        }

        initBackground();
        animateBackground();

        /* ====================================
           LOGO: EXPLODE TO DUST & METEOR
        ==================================== */
        const dustCanvas = document.getElementById('dustCanvas');
        const dCtx = dustCanvas.getContext('2d');
        dustCanvas.width = innerWidth;
        dustCanvas.height = innerHeight;

        const logo = document.getElementById('logo');
        const particles = [];
        const colors = ['#00f6ff', '#00aaff', '#33ffff', '#66ffff'];

        function explodeLogo() {
            const tempCanvas = document.createElement('canvas');
            const tCtx = tempCanvas.getContext('2d');
            tempCanvas.width = logo.width;
            tempCanvas.height = logo.height;
            tCtx.drawImage(logo, 0, 0, logo.width, logo.height);
            const data = tCtx.getImageData(0, 0, logo.width, logo.height).data;

            const logoRect = logo.getBoundingClientRect();
            const centerX = logoRect.left + logoRect.width / 2;
            const centerY = logoRect.top + logoRect.height / 2;

            for (let y = 0; y < logo.height; y += 3) {
                for (let x = 0; x < logo.width; x += 3) {
                    const index = (y * logo.width + x) * 4;
                    const alpha = data[index + 3];
                    if (alpha > 128) {
                        const px = centerX + x - logo.width / 2;
                        const py = centerY + y - logo.height / 2;
                        const color = colors[Math.floor(Math.random() * colors.length)];
                        particles.push({
                            x: px,
                            y: py,
                            size: Math.random() * 2 + 1,
                            color: color,
                            speedX: (Math.random() - 0.5) * 8,
                            speedY: (Math.random() - 0.5) * 8,
                            life: Math.random() * 80 + 60
                        });
                    }
                }
            }

            logo.style.display = 'none';
            drawDust();
        }

        function drawDust() {
            dCtx.clearRect(0, 0, dustCanvas.width, dustCanvas.height);
            particles.forEach((p, i) => {
                p.x += p.speedX;
                p.y += p.speedY;
                p.life -= 2;

                dCtx.beginPath();
                dCtx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                dCtx.fillStyle = p.color;
                dCtx.shadowBlur = 20;
                dCtx.shadowColor = p.color;
                dCtx.fill();

                if (Math.random() < 0.02) {
                    dCtx.beginPath();
                    dCtx.moveTo(p.x, p.y);
                    dCtx.lineTo(p.x - p.speedX * 5, p.y - p.speedY * 5);
                    dCtx.strokeStyle = p.color;
                    dCtx.lineWidth = 1;
                    dCtx.stroke();
                }

                if (p.life <= 0) particles.splice(i, 1);
            });
            requestAnimationFrame(drawDust);
        }

        /* === Animation Sequence === */
        setTimeout(() => explodeLogo(), 2500); // logo pecah
        setTimeout(() => {
            document.getElementById('typingText').style.display = 'block';
        }, 4000); // teks muncul setelah logo pecah
        setTimeout(() => {
            document.body.classList.add('fade-out');
            setTimeout(() => {
                window.location.href = "{{ route('login') }}";
            }, 1000);
        }, 8500);
    </script>
</body>
</html>
