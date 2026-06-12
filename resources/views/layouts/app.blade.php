<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Aurelia Voyages' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        :root {
            --navy: #061426;
            --navy-2: #0b1f3a;
            --navy-3: #102b4e;
            --gold: #d4af37;
            --gold-2: #f2d27a;
            --cream: #f8f1df;
            --white: #ffffff;
            --muted: #aab6c7;
            --text: #e8edf5;
            --dark-text: #111827;
            --border-gold: rgba(212, 175, 55, 0.35);
            --shadow: 0 24px 70px rgba(0, 0, 0, 0.32);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--navy);
            color: var(--text);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .container {
            width: min(1180px, 92%);
            margin: 0 auto;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(6, 20, 38, 0.92);
            border-bottom: 1px solid rgba(212, 175, 55, 0.22);
            backdrop-filter: blur(14px);
        }

        .nav-wrap {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 900;
            letter-spacing: 0.5px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: var(--navy);
            background: linear-gradient(135deg, var(--gold), var(--gold-2));
            box-shadow: 0 0 24px rgba(212, 175, 55, 0.35);
            font-weight: 900;
        }

        .brand-text {
            display: grid;
            line-height: 1.1;
        }

        .brand-text strong {
            color: var(--white);
            font-size: 18px;
        }

        .brand-text span {
            color: var(--gold-2);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.8px;
        }

        /*
            LOGO CHANGE:
            Put your real logo here:
            public/images/logo.png

            Then in the header below, replace the .brand-mark text logo with:
            <img src="{{ asset('images/logo.png') }}" alt="Company logo" class="real-logo">
        */
        .real-logo {
            width: 52px;
            height: auto;
        }

        .nav-toggle {
            display: none;
        }

        .nav-button {
            display: none;
            border: 1px solid var(--border-gold);
            color: var(--gold-2);
            padding: 10px 14px;
            border-radius: 999px;
            cursor: pointer;
            font-weight: 800;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 18px;
            flex-wrap: wrap;
            color: #dbe4f0;
            font-size: 14px;
            font-weight: 700;
        }

        .nav-links a {
            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            color: var(--gold-2);
        }

        .login-link {
            color: var(--navy) !important;
            background: linear-gradient(135deg, var(--gold), var(--gold-2));
            padding: 10px 16px;
            border-radius: 999px;
            box-shadow: 0 10px 24px rgba(212, 175, 55, 0.18);
        }

        .alert-success {
            background: linear-gradient(135deg, #0f766e, #115e59);
            color: white;
            text-align: center;
            padding: 15px;
            font-weight: 800;
        }

        .alert-errors {
            background: #7f1d1d;
            color: white;
            padding: 18px 0;
        }

        .hero {
            position: relative;
            min-height: 720px;
            display: flex;
            align-items: center;
            overflow: hidden;
            background:
                radial-gradient(circle at top right, rgba(212, 175, 55, 0.17), transparent 32%),
                linear-gradient(135deg, rgba(6, 20, 38, 0.92), rgba(11, 31, 58, 0.96)),
                var(--navy);
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(rgba(6, 20, 38, 0.65), rgba(6, 20, 38, 0.85)),
                url("{{ asset('images/hero-luxury-travel.jpg') }}");
            background-size: cover;
            background-position: center;
            opacity: 0.28;
        }

        /*
            HERO IMAGE CHANGE:
            Add your hero image here:
            public/images/hero-luxury-travel.jpg

            If the image is missing, the dark blue/gold gradient still works.
        */

        .hero-content {
            position: relative;
            z-index: 2;
            width: 100%;
            padding: 90px 0;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 48px;
            align-items: center;
        }

        .eyebrow {
            margin: 0 0 14px;
            color: var(--gold-2);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2.4px;
            font-size: 12px;
        }

        h1,
        h2,
        h3 {
            margin-top: 0;
            font-family: Georgia, "Times New Roman", serif;
        }

        h1 {
            max-width: 780px;
            font-size: clamp(44px, 7vw, 84px);
            line-height: 0.95;
            margin-bottom: 24px;
            color: var(--white);
        }

        h2 {
            font-size: clamp(32px, 4.5vw, 56px);
            line-height: 1.05;
            color: var(--white);
            margin-bottom: 18px;
        }

        h3 {
            color: var(--white);
            font-size: 26px;
            margin-bottom: 14px;
        }

        p {
            line-height: 1.75;
        }

        .lead {
            max-width: 680px;
            color: #d7dfec;
            font-size: 18px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 32px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            cursor: pointer;
            padding: 14px 22px;
            border-radius: 999px;
            font-weight: 900;
            font-size: 14px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-gold {
            color: var(--navy);
            background: linear-gradient(135deg, var(--gold), var(--gold-2));
            box-shadow: 0 18px 36px rgba(212, 175, 55, 0.18);
        }

        .btn-outline {
            color: var(--gold-2);
            border: 1px solid var(--border-gold);
            background: rgba(255, 255, 255, 0.04);
        }

        .lux-card {
            border: 1px solid var(--border-gold);
            background: linear-gradient(145deg, rgba(16, 43, 78, 0.82), rgba(6, 20, 38, 0.92));
            border-radius: 28px;
            padding: 30px;
            box-shadow: var(--shadow);
        }

        .lux-card ul {
            margin: 0;
            padding-left: 20px;
            color: #dbe4f0;
            line-height: 2;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-top: 22px;
        }

        .stat {
            border: 1px solid rgba(212, 175, 55, 0.22);
            border-radius: 18px;
            padding: 16px;
            background: rgba(255, 255, 255, 0.04);
        }

        .stat strong {
            display: block;
            color: var(--gold-2);
            font-size: 24px;
            font-family: Georgia, "Times New Roman", serif;
        }

        .stat span {
            color: var(--muted);
            font-size: 13px;
        }

        .section {
            padding: 100px 0;
            background: var(--navy);
        }

        .section-alt {
            background: linear-gradient(180deg, var(--navy-2), var(--navy));
        }

        .section-light {
            background: var(--cream);
            color: var(--dark-text);
        }

        .section-light h2,
        .section-light h3 {
            color: var(--navy);
        }

        .section-light .eyebrow {
            color: #8a6a0a;
        }

        .section-head {
            max-width: 760px;
            margin-bottom: 38px;
        }

        .section-head p {
            color: var(--muted);
        }

        .section-light .section-head p {
            color: #475467;
        }

        .grid {
            display: grid;
            gap: 24px;
        }

        .grid-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .grid-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .service-card,
        .package-card,
        .form-card,
        .info-panel {
            border: 1px solid rgba(212, 175, 55, 0.24);
            background: linear-gradient(145deg, rgba(16, 43, 78, 0.86), rgba(6, 20, 38, 0.95));
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 16px 50px rgba(0, 0, 0, 0.20);
        }

        .service-card,
        .info-panel,
        .form-card {
            padding: 28px;
        }

        .service-card p,
        .info-panel p {
            color: #cbd5e1;
        }

        .service-card ul {
            color: #dbe4f0;
            line-height: 1.9;
            padding-left: 20px;
        }

        .package-image {
            min-height: 230px;
            background-image:
                linear-gradient(180deg, rgba(6, 20, 38, 0.12), rgba(6, 20, 38, 0.82)),
                var(--card-image),
                linear-gradient(135deg, #102b4e, #061426);
            background-size: cover;
            background-position: center;
        }

        .package-body {
            padding: 24px;
        }

        .package-body span {
            color: var(--gold-2);
            font-weight: 900;
            font-size: 12px;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .package-body p {
            color: #cbd5e1;
        }

        .package-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 18px 0;
        }

        .pill {
            display: inline-flex;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(212, 175, 55, 0.10);
            color: var(--gold-2);
            font-size: 13px;
            font-weight: 800;
            border: 1px solid rgba(212, 175, 55, 0.18);
        }

        .highlight-list {
            margin: 18px 0 0;
            padding-left: 18px;
            color: #dbe4f0;
            line-height: 1.8;
        }

        .catalogue-strip {
            margin-top: 46px;
            overflow: hidden;
            border-top: 1px solid rgba(212, 175, 55, 0.18);
            border-bottom: 1px solid rgba(212, 175, 55, 0.18);
            padding: 18px 0;
            position: relative;
        }

        .catalogue-strip::before,
        .catalogue-strip::after {
            content: "";
            position: absolute;
            top: 0;
            width: 90px;
            height: 100%;
            z-index: 2;
            pointer-events: none;
        }

        .catalogue-strip::before {
            left: 0;
            background: linear-gradient(90deg, var(--navy), transparent);
        }

        .catalogue-strip::after {
            right: 0;
            background: linear-gradient(270deg, var(--navy), transparent);
        }

        .catalogue-track {
            display: flex;
            gap: 18px;
            width: max-content;
            animation: catalogueMove 28s linear infinite;
        }

        .catalogue-strip:hover .catalogue-track {
            animation-play-state: paused;
        }

        @keyframes catalogueMove {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        .catalogue-item {
            width: 260px;
            border: 1px solid rgba(212, 175, 55, 0.24);
            border-radius: 20px;
            padding: 18px;
            background: rgba(255, 255, 255, 0.04);
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .catalogue-item:hover {
            transform: translateY(-4px);
            background: rgba(212, 175, 55, 0.10);
        }

        .catalogue-item strong {
            display: block;
            color: var(--white);
            font-family: Georgia, "Times New Roman", serif;
            font-size: 19px;
            margin-bottom: 6px;
        }

        .catalogue-item span {
            color: var(--gold-2);
            font-weight: 800;
            font-size: 13px;
        }

        .split {
            display: grid;
            grid-template-columns: 1fr 0.95fr;
            gap: 44px;
            align-items: start;
        }

        .form-card {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .form-card h3 {
            margin-bottom: 4px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid rgba(212, 175, 55, 0.25);
            background: rgba(255, 255, 255, 0.08);
            color: var(--white);
            border-radius: 16px;
            padding: 14px 16px;
            font-size: 15px;
            font-family: Arial, Helvetica, sans-serif;
            outline: none;
        }

        input::placeholder,
        textarea::placeholder {
            color: #aab6c7;
        }

        select option {
            color: var(--dark-text);
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .checkbox-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            color: #dbe4f0;
        }

        .checkbox-grid label {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-grid input {
            width: auto;
        }

        .footer {
            background: #030b15;
            border-top: 1px solid rgba(212, 175, 55, 0.22);
            padding: 64px 0 26px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr 0.8fr;
            gap: 30px;
            margin-bottom: 36px;
        }

        .footer h3,
        .footer h4 {
            color: var(--white);
            margin-bottom: 14px;
        }

        .footer p,
        .footer a {
            color: #b8c3d4;
            line-height: 1.8;
        }

        .footer a:hover {
            color: var(--gold-2);
        }

        .socials {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
        }

        .socials a {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(212, 175, 55, 0.28);
            border-radius: 50%;
            color: var(--gold-2);
            font-weight: 900;
        }

        .footer-bottom {
            border-top: 1px solid rgba(212, 175, 55, 0.16);
            padding-top: 22px;
            color: #8fa0b8;
            font-size: 14px;
            display: flex;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .fade-up {
            animation: fadeUp 0.9s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            .catalogue-track,
            .fade-up {
                animation: none;
            }
        }

        @media (max-width: 980px) {
            .hero-grid,
            .split,
            .grid-2,
            .grid-3,
            .footer-grid {
                grid-template-columns: 1fr;
            }

            .nav-button {
                display: inline-flex;
            }

            .nav-links {
                display: none;
                width: 100%;
                padding: 18px 0 8px;
                justify-content: flex-start;
            }

            .nav-toggle:checked ~ .nav-links {
                display: flex;
            }

            .nav-wrap {
                flex-wrap: wrap;
            }

            .stats-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .form-row,
            .checkbox-grid {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 76px 0;
            }

            .hero {
                min-height: auto;
            }
        }
    </style>
</head>
<body>

<header class="site-header">
    <div class="container nav-wrap">
        <a href="{{ route('home') }}#home" class="brand">
            <span class="brand-mark">AV</span>

            {{-- LOGO REPLACE:
                If you want image logo instead of AV circle:
                1. Put logo in: public/images/logo.png
                2. Replace <span class="brand-mark">AV</span> with:
                   <img src="{{ asset('images/logo.png') }}" alt="Company logo" class="real-logo">
            --}}

            <span class="brand-text">
                <strong>Aurelia Voyages</strong>
                <span>B2B Tourism</span>
            </span>
        </a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle">
        <label for="nav-toggle" class="nav-button">Menu</label>

        <nav class="nav-links">
            <a href="{{ route('home') }}#home">Home</a>
            <a href="{{ route('home') }}#services">Services</a>
            <a href="{{ route('home') }}#packages">Packages</a>
            <a href="{{ route('home') }}#expertise">Expertise</a>
            <a href="{{ route('home') }}#tailor-made">Tailor-Made</a>
            <a href="{{ route('home') }}#vip">VIP</a>
            <a href="{{ route('home') }}#contact">Contact</a>

            {{-- LOGIN LATER:
                In Part 2, replace # with route('login') after installing auth.
            --}}
            <a href="#" class="login-link">Login</a>
        </nav>
    </div>
</header>

@if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert-errors">
        <div class="container">
            <strong>Please fix these errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

@yield('content')

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h3>Aurelia Voyages</h3>
                <p>
                    Premium B2B tourism portfolio offering corporate packages,
                    tailor-made company tours, and VIP private travel experiences.
                </p>

                {{-- SOCIAL MEDIA LINKS:
                    Replace # with real links later.
                    Example WhatsApp link:
                    https://wa.me/212600000000
                --}}
                <div class="socials">
                    <a href="#" aria-label="WhatsApp">W</a>
                    <a href="#" aria-label="Instagram">IG</a>
                    <a href="#" aria-label="Facebook">FB</a>
                    <a href="#" aria-label="LinkedIn">IN</a>
                    <a href="mailto:support@aureliavoyages.com" aria-label="Email">@</a>
                </div>
            </div>

            <div>
                <h4>Support</h4>
                <p>
                    Email: <a href="mailto:support@aureliavoyages.com">support@aureliavoyages.com</a><br>
                    Phone: <a href="tel:+212600000000">+212 600 000 000</a><br>
                    Hours: Monday - Friday, 09:00 - 18:00
                </p>
            </div>

            <div>
                <h4>Quick Links</h4>
                <p>
                    <a href="{{ route('home') }}#packages">Packages</a><br>
                    <a href="{{ route('home') }}#tailor-made">Tailor-Made Corporate</a><br>
                    <a href="{{ route('home') }}#vip">VIP Tour</a><br>
                    <a href="{{ route('home') }}#contact">Contact</a>
                </p>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© {{ date('Y') }} Aurelia Voyages. All rights reserved.</span>
            <span>Luxury Corporate Travel & Private Experiences</span>
        </div>
    </div>
</footer>

</body>
</html>