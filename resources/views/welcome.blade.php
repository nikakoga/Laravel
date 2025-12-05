<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nikusia's Magical Page</title>

    {{-- Bootstrap + JS/CSS through Vite --}}
    @vite(['resources/js/app.js'])

    {{-- Cute Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: "Baloo 2", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #ffe4f7 0%, #ffe8d6 40%, #e0f4ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .magic-card {
            background: #ffffffee;
            border-radius: 24px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            padding: 3rem 2.5rem;
            max-width: 700px;
            width: 100%;
        }

        .magic-heading {
            font-size: 2.6rem;
            font-weight: 700;
            color: #ff6fb5;
        }

        .magic-subtitle {
            font-size: 1.2rem;
            color: #555;
        }

        .stars {
            font-size: 2rem;
        }

        .pill-badge {
            display: inline-block;
            padding: 0.35rem 0.9rem;
            border-radius: 999px;
            background: #ffe0f0;
            color: #c94694;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .btn-magic {
            font-size: 1.05rem;
            padding: 0.7rem 1.6rem;
            border-radius: 999px;
        }

        .icon-big {
            font-size: 3rem;
        }

        /* MAGIC OVERLAY */

        .magic-overlay {
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at top, rgba(255,255,255,0.9), rgba(255,192,203,0.85));
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s ease;
            z-index: 9999;
            overflow: hidden;
        }

        .magic-overlay.show {
            opacity: 1;
            pointer-events: auto;
        }

        .magic-message {
            text-align: center;
        }

        .magic-message h2 {
            font-size: 2.2rem;
            color: #ff4fa3;
            margin-bottom: 0.5rem;
        }

        .magic-message p {
            font-size: 1.1rem;
            color: #7b3f61;
        }

        .magic-emoji {
            position: absolute;
            font-size: 2.4rem;
            animation: fall 4s linear infinite;
            opacity: 0.9;
        }

        @keyframes fall {
            0% {
                transform: translateY(-110vh) rotate(0deg);
            }
            100% {
                transform: translateY(110vh) rotate(360deg);
            }
        }
    </style>
</head>
<body>
    <div class="container px-3 px-md-0">
        <div class="magic-card text-center">
            <div class="stars mb-2">✨ 🌈 ✨</div>

            <div class="pill-badge">
                Welcome to a tiny piece of magic
            </div>

            <h1 class="magic-heading mb-3">
                Welcome to Nikusia's Page! 💖
            </h1>

            <p class="magic-subtitle mb-4">
                Today, Nikusia is dreaming about going home,
                wrapping herself in a cozy blanket and eating something yummy. 🍰
            </p>

            <div class="row align-items-center mt-4">
                <div class="col-md-6 mb-4 mb-md-0">
                    <div class="icon-big mb-2">🦄</div>
                    <p class="mb-1"><strong>Unicorn mode:</strong> ON</p>
                    <p class="mb-0">Sparkles, rainbows and lots of fun are waiting here!</p>
                </div>
                <div class="col-md-6">
                    <p class="mb-3">
                        Press the magic button if you believe
                        that every girl deserves a happy, cozy evening.
                    </p>
                    {{-- magic button --}}
                    <button id="magicButton" class="btn btn-primary btn-magic shadow-sm">
                        ✨ I believe in magic! ✨
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MAGIC SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const button = document.getElementById('magicButton');

            button.addEventListener('click', () => {
                // create overlay
                const overlay = document.createElement('div');
                overlay.className = 'magic-overlay';

                const message = document.createElement('div');
                message.className = 'magic-message';

                message.innerHTML = `
                    <h2>Magic activated! ✨</h2>
                    <p>May your evening be full of smiles, cuddles and sweet treats. 🍭</p>
                `;

                overlay.appendChild(message);
                document.body.appendChild(overlay);

                // create falling emojis
                const emojis = ['💖', '🌸', '⭐', '🦄', '🫧', '🍭', '🌈'];
                for (let i = 0; i < 18; i++) {
                    const span = document.createElement('span');
                    span.className = 'magic-emoji';
                    span.textContent = emojis[Math.floor(Math.random() * emojis.length)];
                    span.style.left = Math.random() * 100 + 'vw';
                    span.style.animationDelay = (Math.random() * 1.5) + 's';
                    span.style.animationDuration = (3 + Math.random() * 2) + 's';
                    overlay.appendChild(span);
                }

                // show overlay
                requestAnimationFrame(() => {
                    overlay.classList.add('show');
                });

                // hide after 4 seconds
                setTimeout(() => {
                    overlay.classList.remove('show');
                    setTimeout(() => overlay.remove(), 600);
                }, 4000);
            });
        });
    </script>
</body>
</html>
