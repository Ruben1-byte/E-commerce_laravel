<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    graphite: '#1B1E23',
                    paper: '#F3F4F1',
                    copper: '#B8622E',
                    'copper-dark': '#8F4A21',
                    circuit: '#3F6D5D',
                    steel: '#5B6470',
                    alert: '#B23B2E',
                    ink: '#14161A',
                },
                fontFamily: {
                    display: ['"Space Grotesk"', 'sans-serif'],
                    sans: ['Inter', 'sans-serif'],
                    mono: ['"JetBrains Mono"', 'monospace'],
                },
            },
        },
    };
</script>

<style>
    body { background-color: #F3F4F1; color: #14161A; font-family: Inter, sans-serif; }

    .tv-divider { display: flex; align-items: center; gap: 0.75rem; margin: 2.5rem 0; }
    .tv-divider::before, .tv-divider::after { content: ""; flex: 1; height: 1px; background: #D8DAD3; }
    .tv-divider__node { width: 7px; height: 7px; border-radius: 9999px; background: #B8622E; flex-shrink: 0; }

    .tv-card { background: #FFFFFF; border: 1px solid #D8DAD3; position: relative; transition: border-color .15s ease; }
    .tv-card:hover { border-color: #B8622E; }

    .tv-ticket {
        position: absolute; top: 0; right: 0;
        font-family: "JetBrains Mono", monospace; font-size: .65rem; letter-spacing: .03em;
        padding: .2rem .55rem .2rem .8rem; color: #F3F4F1; background: #1B1E23;
        clip-path: polygon(100% 0, 100% 100%, 0 100%, 18% 0);
    }
    .tv-ticket--out { background: #B23B2E; }

    .tv-price { font-family: "JetBrains Mono", monospace; font-weight: 600; letter-spacing: -0.01em; }
    .tv-mono { font-family: "JetBrains Mono", monospace; }

    .tv-btn { font-weight: 600; letter-spacing: .01em; transition: background-color .15s ease, transform .1s ease; }
    .tv-btn:active { transform: scale(.98); }
    .tv-btn-primary { background: #B8622E; color: #FFFFFF; }
    .tv-btn-primary:hover { background: #8F4A21; }
    .tv-btn-dark { background: #1B1E23; color: #F3F4F1; }
    .tv-btn-dark:hover { background: #14161A; }

    .tv-logo { font-family: "Space Grotesk", sans-serif; font-weight: 700; letter-spacing: -0.02em; }
    .tv-logo__mark { color: #B8622E; }
    .tv-eyebrow { font-family: "JetBrains Mono", monospace; font-size: .68rem; letter-spacing: .12em; text-transform: uppercase; color: #5B6470; }

    :focus-visible { outline: 2px solid #B8622E; outline-offset: 2px; }
</style>