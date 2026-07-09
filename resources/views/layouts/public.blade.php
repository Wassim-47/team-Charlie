<!DOCTYPE html>
@php
    $isRtl = app()->getLocale() === 'ar';
@endphp

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? __('site.page_title') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="{{ asset('images/brand/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/apple-touch-icon.png') }}">

    <meta name="description" content="{{ __('site.footer_brand_desc') }}">
    <meta property="og:title" content="{{ $title ?? __('site.page_title') }}">
    <meta property="og:description" content="{{ __('site.footer_brand_desc') }}">
    <meta property="og:image" content="{{ asset('images/brand/og-image.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? __('site.page_title') }}">
    <meta name="twitter:description" content="{{ __('site.footer_brand_desc') }}">
    <meta name="twitter:image" content="{{ asset('images/brand/og-image.jpg') }}">

    <link rel="stylesheet" href="{{ asset('css/randot-public.css') }}">
</head>
<body class="{{ $isRtl ? 'rtl' : 'ltr' }}">

<header class="public-header">
    <div class="public-container nav-wrapper">
        <a href="{{ route('home') }}#home" class="brand">
            <img src="{{ asset('images/brand/logo-light.png') }}" alt="Randot Travel Logo" class="brand-logo-img">
        </a>

        <input type="checkbox" id="menu-toggle" class="menu-toggle">
        <label for="menu-toggle" class="menu-button">Menu</label>

        <nav class="public-nav">
            <a href="{{ route('home') }}#home">{{ __('site.home') }}</a>
            <a href="{{ route('home') }}#services">{{ __('site.services') }}</a>
            <a href="{{ route('home') }}#packages">{{ __('site.packages') }}</a>
            <a href="{{ route('home') }}#expertise">{{ __('site.expertise') }}</a>
            <a href="{{ route('home') }}#reviews">{{ __('site.reviews') }}</a>
            <a href="{{ route('home') }}#tailor-made">{{ __('site.tailor_made') }}</a>
            <a href="{{ route('home') }}#vip">{{ __('site.vip') }}</a>
            <a href="{{ route('home') }}#about">{{ __('site.about') }}</a>
            <a href="{{ route('home') }}#contact">{{ __('site.contact') }}</a>

            <div class="nav-actions">
                <div class="language-tabs language-switcher">
                    <a href="{{ route('language.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                    <a href="{{ route('language.switch', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'active' : '' }}">FR</a>
                    <a href="{{ route('language.switch', 'vi') }}" class="{{ app()->getLocale() === 'vi' ? 'active' : '' }}">VI</a>
                    <a href="{{ route('language.switch', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'active' : '' }}">AR</a>
                </div>

                @auth
                    <details class="account-dropdown">
                        <summary class="account-trigger">
                            <span class="account-icon">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                            <span class="account-label">{{ __('site.my_account') }}</span>
                        </summary>

                        <div class="account-menu">
                            <div class="account-user">
                                <strong>{{ auth()->user()->name }}</strong>
                                <span>{{ auth()->user()->email }}</span>
                            </div>

                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}">{{ __('site.admin_dashboard') }}</a>
                                <a href="{{ route('admin.services.index') }}">{{ __('site.manage_services') }}</a>
                                <a href="{{ route('admin.packages.index') }}">{{ __('site.manage_packages') }}</a>
                            @else
                                <a href="{{ route('client.dashboard') }}">{{ __('site.client_dashboard') }}</a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">{{ __('site.logout') }}</button>
                            </form>
                        </div>
                    </details>
                @else
                    <a href="{{ route('login') }}" class="nav-cta">{{ __('site.login') }}</a>
                @endauth
            </div>
        </nav>
    </div>
</header>

@if (session('success'))
    <div class="public-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="public-errors"><div class="public-container">{{ session('error') }}</div></div>
@endif

@if ($errors->any())
    <div class="public-errors">
        <div class="public-container">
            <strong>{{ __('site.please_fix_errors') }}</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

@yield('content')

<a href="#home" class="back-to-top" aria-label="Back to top">↑</a>

<footer class="public-footer">
    <div class="public-container footer-grid">
        <div>
            <h3>Randot Travel</h3>
            <p>{{ __('site.footer_brand_desc') }}</p>

<div class="social-links social-icon-links">
    <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
        <img src="{{ asset('images/social/facebook.svg') }}" alt="">
        <span>Facebook</span>
    </a>

    <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
        <img src="{{ asset('images/social/instagram.svg') }}" alt="">
        <span>Instagram</span>
    </a>

    <a href="#contact" aria-label="Contact Form">
        <img src="{{ asset('images/social/contact.svg') }}" alt="">
        <span>Contact</span>
    </a>

    <a href="mailto:info@randottravel.co.uk" aria-label="Email">
        <img src="{{ asset('images/social/email.svg') }}" alt="">
        <span>Email</span>
    </a>
</div>
        </div>

        <div>
            <h4>{{ __('site.support') }}</h4>
            <p>
                {{ __('site.footer_address') }}:<br>
                Randot Travel Ltd<br>
                Britannia House<br>
                1–11 Glenthorne Road<br>
                London W6 0LH<br>
                United Kingdom
            </p>
            <p>{{ __('site.footer_email') }}:<br><a href="mailto:info@randottravel.co.uk">info@randottravel.co.uk</a></p>
            <p>{{ __('site.footer_phone') }}:<br><a href="tel:+442030049707">+44 (0)20 3004 9707</a></p>
        </div>

        <div>
            <h4>{{ __('site.quick_links') }}</h4>
            <p>
                <a href="{{ route('home') }}#packages">{{ __('site.footer_packages') }}</a><br>
                <a href="{{ route('home') }}#tailor-made">{{ __('site.footer_tailor_made') }}</a><br>
                <a href="{{ route('home') }}#vip">{{ __('site.footer_vip') }}</a><br>
                <a href="{{ route('home') }}#reviews">{{ __('site.footer_reviews') }}</a><br>
                <a href="{{ route('home') }}#contact">{{ __('site.footer_contact') }}</a>
            </p>
        </div>
    </div>

    <div class="public-container footer-bottom">
        <span>© {{ date('Y') }} Randot Travel. {{ __('site.copyright') }}</span>
        <span>{{ __('site.footer_tagline') }}</span>
    </div>
</footer>

</body>
</html>
