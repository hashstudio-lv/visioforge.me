<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code }} · {{ $heading }} — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;family=Hind:wght@400;600;700&amp;display=swap">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100svh;
            display: flex;
            flex-direction: column;
            color: #170f2f;
            background: radial-gradient(ellipse at 75% 65%, #e1edff, transparent 56%), linear-gradient(120deg, #fcfaff, #f3f1ff);
            font-family: 'Inter', sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        a:focus-visible { outline: 3px solid #170f2f; outline-offset: 5px; }
        header, main { width: min(1120px, 88%); margin-inline: auto; }
        header { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-block: 24px; border-bottom: 1px solid #e6ddfa; }
        .brand { display: inline-flex; gap: 10px; align-items: center; font: 700 clamp(18px, 3vw, 26px) 'Hind', sans-serif; overflow-wrap: anywhere; }
        .contact { text-align: end; }
        .contact, .back { font-weight: 600; padding-block: 12px; }
        .contact:hover, .back:hover { text-decoration: underline; text-underline-offset: 5px; }
        main {
            flex: 1;
            padding-block: 36px clamp(56px, 10vh, 120px);
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
            align-items: center;
            column-gap: 5%;
        }
        .copy { grid-area: 1 / 1; }
        .art { min-width: 0; }
        h1 { margin: 0; font: 700 clamp(29px, 4.4vw, 68px)/1.07 'Hind', sans-serif; letter-spacing: -.035em; text-wrap: balance; overflow-wrap: anywhere; }
        p { margin-block: 20px 32px; max-width: 44ch; color: #565268; font-size: clamp(16px, 1.5vw, 19px); line-height: 1.65; text-wrap: pretty; }
        nav { display: flex; align-items: center; gap: 12px 24px; flex-wrap: wrap; }
        .home {
            display: inline-flex;
            gap: 12px;
            align-items: center;
            padding: 16px 26px;
            border-radius: 6px;
            font-weight: 700;
            color: #ffffff;
            background: #5f2ded;
            box-shadow: 0 8px 22px #5f2ded30;
            transition: transform .2s, filter .2s;
        }
        .home:hover { transform: translateY(-2px); filter: brightness(1.1); }
        .brand svg { color: #5f2ded; flex-shrink: 0; }
        .art svg { display: block; width: 100%; filter: drop-shadow(0 20px 21px #39177d20); }
        .art text { font-family: 'Hind', sans-serif; font-weight: 700; text-anchor: middle; }
        @media (max-width: 800px) {
            main { grid-template-columns: 100%; gap: 28px; align-content: center; text-align: center; }
            .copy { grid-area: auto; }
            .art { width: min(90%, 380px); margin-inline: auto; }
            p { margin-inline: auto; }
            nav { justify-content: center; }
        }
        @media (max-width: 480px) {
            header { padding-block: 12px; font-size: 14px; }
            main { padding-block: 20px 44px; }
            .brand { font-size: 16px; gap: 6px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .home { transition: none; }
            .home:hover { transform: none; }
        }
    </style>
</head>
<body>
    <header>
        <a class="brand" href="{{ route('home') }}">
            <svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">
                <path d="M4 3h10l6 6v12H4zM14 3v6h6M8 13h8m-8 4h5"/>
            </svg>
            {{ config('app.name') }}
        </a>
        <a class="contact" href="{{ route('pages.show', 'contact-us') }}">{{ __('Contact us') }} <span aria-hidden="true">↗</span></a>
    </header>
    <main>
        <div class="art">
            <svg role="img" aria-label="{{ $code }}" viewBox="0 0 540 440">
                <defs>
                    <linearGradient id="a" x2="0" y2="1"><stop offset="0" stop-color="#7040f2"/><stop offset="1" stop-color="#4e23d7"/></linearGradient>
                    <linearGradient id="b" x2="1" y2=".6"><stop offset="0" stop-color="#ccbaff"/><stop offset="1" stop-color="#916aff"/></linearGradient>
                    <linearGradient id="c" x2="0" y2="1"><stop offset="0" stop-color="#ff839f"/><stop offset="1" stop-color="#f2277e"/></linearGradient>
                </defs>

                <circle cx="266" cy="226" r="209" stroke="#dacffa" fill="none" stroke-dasharray="4 9" stroke-width="2"/>
                <path d="M75 199 246 65Q270 46 294 65L465 199V373H75Z" fill="#4321b0"/>
                <g transform="rotate(-5 270 230)">
                    <rect x="111" y="58" width="319" height="280" rx="19" fill="#ccbdf8"/>
                    <rect x="111" y="51" width="319" height="280" rx="19" fill="#fff" stroke="#e4dafc" stroke-width="2"/>
                    <path d="M143 88h82" stroke="#bca6ff" stroke-width="10" stroke-linecap="round"/>
                    <path d="M143 109h141" stroke="#e4dafc" stroke-width="8" stroke-linecap="round"/>
                    <text x="270" y="237" font-size="135" fill="url(#a)">{{ $code }}</text>
                </g>
                <path d="M75 198 263 309H277L465 198V371Q465 392 444 392H96Q75 392 75 371Z" fill="url(#b)"/>
                <path d="M75 198 267 311 87 385Q75 379 75 371Z" fill="#a28bff"/>
                <path d="M78 382 250 286Q270 276 290 286L462 382Q455 395 442 395H98Q85 395 78 382Z" fill="url(#a)"/>
                <path d="M80 381 250 286Q270 276 290 286L460 381" stroke="#eee5ff" stroke-width="3" fill="none"/>
                <g transform="translate(270 303) rotate(9)">
                    <circle r="39" fill="#481bbf"/>
                    <circle cy="-5" r="38" fill="url(#c)" stroke="#ffbad0" stroke-width="3"/>
                    <path fill="#fff" d="M0 -29q0 24 24 24-24 0-24 24 0-24-24-24 24 0 24-24z"/>
                </g>
                <g transform="translate(418 80) rotate(13)">
                    <rect x="-45" y="-35" width="90" height="70" rx="11" fill="#9cdfff" stroke="#fff" stroke-width="7"/>
                    <circle cx="16" cy="-12" r="8" fill="#fff4af"/>
                    <path d="M-41 24-14-10 5 11 15 1 41 25Q41 31 34 31H-34Q-41 31-41 24Z" fill="#6c45de"/>
                </g>
                <path fill="#f2277e" d="M60 110q0 22 22 22-22 0-22 22 0-22-22-22 22 0 22-22z M490 258q0 19 19 19-19 0-19 19 0-19-19-19 19 0 19-19z"/>
                <path fill="#7543f6" d="M89 83q0 9 9 9-9 0-9 9 0-9-9-9 9 0 9-9z M487 144q0 10 10 10-10 0-10 10 0-10-10-10 10 0 10-10z"/><path stroke="#9260ef" stroke-width="5" stroke-linecap="round" d="M56 273h.1 M508 183h.1 M122 28h.1"/>
            </svg>
        </div>
        <div class="copy">
            <h1>{{ $heading }}</h1>
            <p>{{ $description }}</p>
            <nav>
                <a class="home" href="{{ route('home') }}">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                        <path d="M3 10 12 3l9 7v11h-6v-7H9v7H3z"/>
                    </svg>
                    {{ __('Back to homepage') }}
                </a>
                @if (isset($previousUrl) && str_starts_with($previousUrl, url('/').'/'))
                    <a class="back" href="{{ $previousUrl }}">{{ __('Go back') }}</a>
                @endif
            </nav>
        </div>
    </main>
</body>
</html>
