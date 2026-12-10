<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Coming Soon · Almond-Blossoms Events</title>
    <meta name="description" content="Almond-Blossoms Events — luxury weddings, celebrations and crèche services across Essex and the U.K. Our new website is blossoming soon.">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lavishly+Yours&family=Tangerine:wght@400;700&display=swap" rel="stylesheet">

    {{-- Self-contained styles: this page is pre-rendered by `php artisan down`
         and must not depend on Vite, the database or any app service. --}}
    <style>
        :root {
            --blush: #FDFAFB;
            --petal: #F7EAEF;
            --light: #D3C1C8;
            --rose: #BC95A4;
            --mauve: #976473;
            --wine: #590A2F;
            --dark: #3A061E;
            --heading: #9E3A58;
            --magenta: #AB1A5D;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body { height: 100%; }

        body {
            font-family: Georgia, "Times New Roman", serif;
            background: var(--blush);
            color: var(--wine);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        ::selection { background: var(--rose); color: #fff; }

        .page {
            display: grid;
            grid-template-columns: 1fr;
            min-height: 100vh;
            min-height: 100dvh;
        }

        @media (min-width: 960px) {
            .page { grid-template-columns: 5fr 6fr; }
        }

        /* ---------- Photo panel ---------- */
        .visual {
            position: relative;
            min-height: 38vh;
            overflow: hidden;
            background: var(--dark);
        }

        .visual img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 50% 60%;
            transform: scale(1.08);
            animation: slowZoom 24s ease-out forwards;
        }

        .visual::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, rgba(58, 6, 30, .15) 0%, rgba(58, 6, 30, .55) 100%),
                linear-gradient(90deg, rgba(89, 10, 47, .25), rgba(89, 10, 47, 0));
        }

        .visual-caption {
            position: absolute;
            z-index: 2;
            left: 0; right: 0; bottom: 0;
            padding: 2rem 2.5rem;
            color: var(--petal);
            font-family: "Tangerine", Georgia, serif;
            font-size: clamp(1.9rem, 3vw, 2.6rem);
            line-height: 1.1;
            text-shadow: 0 2px 18px rgba(58, 6, 30, .5);
            opacity: 0;
            animation: fadeUp 1.6s ease 1.4s forwards;
        }

        .visual-caption small {
            display: block;
            margin-top: .4rem;
            font-family: Georgia, serif;
            font-size: .7rem;
            letter-spacing: .3em;
            text-transform: uppercase;
            color: var(--light);
            text-shadow: none;
        }

        /* ---------- Content panel ---------- */
        .content {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3.5rem 1.75rem 2.5rem;
            text-align: center;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 50% 0%, var(--petal) 0%, rgba(247, 234, 239, 0) 60%),
                var(--blush);
        }

        /* Fine inset frame */
        .content::before {
            content: "";
            position: absolute;
            inset: 1.25rem;
            border: 1px solid rgba(188, 149, 164, .35);
            pointer-events: none;
        }

        .inner {
            position: relative;
            z-index: 2;
            max-width: 34rem;
            width: 100%;
        }

        .logo {
            width: clamp(120px, 18vw, 170px);
            height: auto;
            margin: 0 auto 1.75rem;
            display: block;
            opacity: 0;
            animation: bloom 1.8s cubic-bezier(.2, .7, .2, 1) .2s forwards;
        }

        .eyebrow {
            font-size: .72rem;
            letter-spacing: .38em;
            text-transform: uppercase;
            color: var(--mauve);
            opacity: 0;
            animation: fadeUp 1.2s ease .7s forwards;
        }

        h1 {
            font-family: "Lavishly Yours", Georgia, serif;
            font-weight: 400;
            font-size: clamp(4rem, 9vw, 6.5rem);
            line-height: 1;
            color: var(--heading);
            margin: .6rem 0 .2rem;
            opacity: 0;
            animation: fadeUp 1.4s ease .9s forwards;
        }

        .divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .9rem;
            margin: 1.1rem auto 1.5rem;
            color: var(--rose);
            opacity: 0;
            animation: fadeUp 1.2s ease 1.1s forwards;
        }

        .divider span {
            display: block;
            height: 1px;
            width: 4.5rem;
            background: linear-gradient(90deg, transparent, var(--rose));
        }

        .divider span:last-child { background: linear-gradient(90deg, var(--rose), transparent); }

        .lead {
            font-family: "Tangerine", Georgia, serif;
            font-size: clamp(1.9rem, 3.4vw, 2.4rem);
            font-weight: 700;
            line-height: 1.15;
            color: var(--magenta);
            margin-bottom: 1rem;
            opacity: 0;
            animation: fadeUp 1.2s ease 1.25s forwards;
        }

        .body {
            font-size: 1rem;
            line-height: 1.85;
            color: var(--mauve);
            max-width: 30rem;
            margin: 0 auto;
            opacity: 0;
            animation: fadeUp 1.2s ease 1.4s forwards;
        }

        .contact {
            margin-top: 2.25rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.1rem;
            opacity: 0;
            animation: fadeUp 1.2s ease 1.6s forwards;
        }

        .btn {
            display: inline-block;
            padding: 1.05rem 2.6rem;
            background: var(--magenta);
            color: #fff;
            text-decoration: none;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .2em;
            text-transform: uppercase;
            border-radius: 2px;
            box-shadow: 0 10px 30px -12px rgba(171, 26, 93, .6);
            transition: background .4s ease, transform .4s ease, box-shadow .4s ease;
        }

        .btn:hover, .btn:focus-visible {
            background: var(--wine);
            transform: translateY(-2px);
            box-shadow: 0 16px 34px -14px rgba(89, 10, 47, .7);
        }

        .details {
            font-size: .85rem;
            color: var(--mauve);
            letter-spacing: .04em;
        }

        .details a {
            color: var(--wine);
            text-decoration: none;
            border-bottom: 1px solid rgba(188, 149, 164, .5);
            transition: color .3s, border-color .3s;
        }

        .details a:hover { color: var(--magenta); border-color: var(--magenta); }

        .details .sep { margin: 0 .6rem; color: var(--rose); }

        .social {
            display: flex;
            gap: 1.4rem;
            justify-content: center;
            margin-top: .25rem;
        }

        .social a {
            color: rgba(89, 10, 47, .7);
            transition: color .3s, transform .3s;
            display: inline-flex;
        }

        .social a:hover { color: var(--magenta); transform: translateY(-3px); }

        .social svg { width: 20px; height: 20px; }

        footer {
            position: relative;
            z-index: 2;
            margin-top: 3rem;
            font-size: .68rem;
            letter-spacing: .25em;
            text-transform: uppercase;
            color: var(--rose);
            opacity: 0;
            animation: fadeUp 1.2s ease 1.9s forwards;
        }

        /* ---------- Drifting petals ---------- */
        .petals { position: absolute; inset: 0; pointer-events: none; z-index: 1; }

        .petal {
            position: absolute;
            top: -8%;
            width: var(--size);
            height: calc(var(--size) * .8);
            background: radial-gradient(ellipse at 30% 30%, #fff 0%, var(--petal) 35%, var(--light) 100%);
            border-radius: 150% 0 150% 0;
            opacity: 0;
            animation: drift var(--dur) linear var(--delay) infinite;
        }

        .petal:nth-child(1) { left: 8%;  --size: 14px; --dur: 17s; --delay: 0s;  --sway: 60px; }
        .petal:nth-child(2) { left: 22%; --size: 10px; --dur: 21s; --delay: 4s;  --sway: -40px; }
        .petal:nth-child(3) { left: 38%; --size: 16px; --dur: 19s; --delay: 9s;  --sway: 70px; }
        .petal:nth-child(4) { left: 55%; --size: 11px; --dur: 23s; --delay: 2s;  --sway: -60px; }
        .petal:nth-child(5) { left: 70%; --size: 13px; --dur: 18s; --delay: 11s; --sway: 50px; }
        .petal:nth-child(6) { left: 84%; --size: 9px;  --dur: 25s; --delay: 6s;  --sway: -30px; }
        .petal:nth-child(7) { left: 94%; --size: 12px; --dur: 20s; --delay: 14s; --sway: -70px; }

        /* ---------- Keyframes ---------- */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes bloom {
            from { opacity: 0; transform: scale(.92); filter: blur(4px); }
            to   { opacity: 1; transform: scale(1); filter: blur(0); }
        }

        @keyframes slowZoom {
            to { transform: scale(1); }
        }

        @keyframes drift {
            0%   { opacity: 0; transform: translate3d(0, 0, 0) rotate(0deg); }
            10%  { opacity: .85; }
            50%  { transform: translate3d(var(--sway), 55vh, 0) rotate(180deg); }
            90%  { opacity: .6; }
            100% { opacity: 0; transform: translate3d(0, 112vh, 0) rotate(360deg); }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; animation-delay: 0s !important; animation-iteration-count: 1 !important; }
            .petals { display: none; }
            .visual img { transform: none; }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="visual" aria-hidden="true">
            <img src="/images/home/hero.jpg" alt="">
            <p class="visual-caption">
                Timeless celebrations, beautifully curated
                <small>Weddings · Celebrations · Crèche</small>
            </p>
        </section>

        <section class="content">
            <div class="petals" aria-hidden="true">
                <i class="petal"></i><i class="petal"></i><i class="petal"></i><i class="petal"></i>
                <i class="petal"></i><i class="petal"></i><i class="petal"></i>
            </div>

            <div class="inner">
                <img class="logo" src="/images/logo/logo-full.svg" alt="Almond-Blossoms Events">

                <p class="eyebrow">Something beautiful is blossoming</p>

                <h1>Coming Soon</h1>

                <div class="divider" aria-hidden="true">
                    <span></span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c1.6 3.2 1.6 6.4 0 9.6C10.4 8.4 10.4 5.2 12 2zm0 20c-1.6-3.2-1.6-6.4 0-9.6 1.6 3.2 1.6 6.4 0 9.6zM2 12c3.2-1.6 6.4-1.6 9.6 0-3.2 1.6-6.4 1.6-9.6 0zm20 0c-3.2 1.6-6.4 1.6-9.6 0 3.2-1.6 6.4-1.6 9.6 0z"/></svg>
                    <span></span>
                </div>

                <p class="lead">Our new home is almost ready to bloom</p>

                <p class="body">
                    We're putting the finishing touches to a brand-new website for
                    luxury weddings, celebrations and crèche services across Essex
                    and the U.K. In the meantime, we'd love to hear about your day.
                </p>

                <div class="contact">
                    <a class="btn" href="mailto:hello@almond-blossoms.com">Get in Touch</a>

                    <p class="details">
                        <a href="tel:07851296121">07851 296 121</a>
                        <span class="sep">◆</span>
                        <a href="mailto:hello@almond-blossoms.com">hello@almond-blossoms.com</a>
                    </p>

                    <nav class="social" aria-label="Social media">
                        <a href="https://www.instagram.com/almond_blossomsevents" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        </a>
                        <a href="https://www.facebook.com/AlmondBlossomss" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        </a>
                        <a href="https://www.pinterest.com/almond_blossomsevents/" target="_blank" rel="noopener noreferrer" aria-label="Pinterest">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M8 20l4-9"/><path d="M10.7 14c.437 1.263 1.43 2 2.55 2 2.071 0 3.75-1.554 3.75-4a5 5 0 1 0-9.7 1.7"/><circle cx="12" cy="12" r="9"/></svg>
                        </a>
                    </nav>
                </div>
            </div>

            <footer>Essex &amp; Across the U.K. · &copy; {{ date('Y') }} Almond-Blossoms Events</footer>
        </section>
    </main>
</body>
</html>
