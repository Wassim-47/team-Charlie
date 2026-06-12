<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" id="top">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Randot Travel' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- PUBLIC WEBSITE CSS ONLY --}}
    <link rel="stylesheet" href="{{ asset('css/randot-public.css') }}">
</head>
<body>

<header class="public-header">
    <div class="public-container nav-wrapper">

        <a href="{{ route('home') }}#top" class="brand">
            {{-- LOGO CHANGE:
                Put your logo here:
                public/images/logo.png

                Then replace this temporary logo box with:
                <img src="{{ asset('images/logo.png') }}" alt="Randot Travel Logo" class="brand-logo-img">
            --}}
            <span class="brand-logo">RT</span>

            <span class="brand-name">
                <strong>Randot Travel</strong>
                <small>Luxury B2B Tourism</small>
            </span>
        </a>

        <input type="checkbox" id="menu-toggle" class="menu-toggle">
        <label for="menu-toggle" class="menu-button">Menu</label>

        <nav class="public-nav">
<a href="{{ route('home') }}#top">{{ __('site.home') }}</a>
<a href="{{ route('home') }}#services">{{ __('site.services') }}</a>
<a href="{{ route('home') }}#packages">{{ __('site.packages') }}</a>
<a href="{{ route('home') }}#expertise">{{ __('site.expertise') }}</a>
<a href="{{ route('home') }}#tailor-made">{{ __('site.tailor_made') }}</a>
<a href="{{ route('home') }}#vip">{{ __('site.vip') }}</a>
<a href="{{ route('home') }}#contact">{{ __('site.contact') }}</a>

            {{-- LANGUAGE TAB:
                For now these are visual links.
                Later we can make them truly translate the website with Laravel localization.
            --}}
<div class="language-tabs">
    <a href="{{ route('language.switch', 'fr') }}">FR</a>
    <a href="{{ route('language.switch', 'fil') }}">FIL</a>
    <a href="{{ route('language.switch', 'ar') }}">AR</a>
    <a href="{{ route('language.switch', 'en') }}">EN</a>
</div>

            @auth
                @if (auth()->user()->isAdmin())
<a href="{{ route('admin.dashboard') }}" class="nav-cta">{{ __('site.admin') }}</a>
                @else
<a href="{{ route('client.dashboard') }}" class="nav-cta">{{ __('site.my_account') }}</a>
                @endif
            @else
<a href="{{ route('login') }}" class="nav-cta">{{ __('site.login') }}</a>
            @endauth
        </nav>
    </div>
</header>

@if (session('success'))
    <div class="public-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="public-errors">
        <div class="public-container">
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

<a href="#top" class="back-to-top" aria-label="Back to top">
    ↑
</a>

<footer class="public-footer">
    <div class="public-container footer-grid">
        <div>
            <h3>Randot Travel</h3>
            <p>
                Luxury B2B tourism company offering corporate travel packages,
                tailor-made company tours, and VIP private experiences.
            </p>

            {{-- SOCIAL MEDIA LINKS:
                Replace # with real links later.
                Example WhatsApp:
                https://wa.me/442081294233
            --}}
            <div class="social-links">
                <a href="#" aria-label="WhatsApp">WA</a>
                <a href="#" aria-label="Instagram">IG</a>
                <a href="#" aria-label="Facebook">FB</a>
                <a href="#" aria-label="LinkedIn">IN</a>
                <a href="mailto:info@randottravel.co.uk" aria-label="Email">@</a>
            </div>
        </div>

        <div>
            <h4>{{ __('site.support') }}</h4>
            <p>
                Email:<br>
                <a href="mailto:info@randottravel.co.uk">info@randottravel.co.uk</a>
            </p>
            <p>
                Phone:<br>
                <a href="tel:+442081294233">+44 20 8129 4233</a>
            </p>
        </div>

        <div>
            <h4>{{ __('site.quick_links') }}</h4>
            <p>
                <a href="{{ route('home') }}#packages">Packages</a><br>
                <a href="{{ route('home') }}#tailor-made">Tailor-Made Corporate</a><br>
                <a href="{{ route('home') }}#vip">VIP Tour</a><br>
                <a href="{{ route('home') }}#contact">Contact</a>
            </p>
        </div>
    </div>

    <div class="public-container footer-bottom">
        <span>© {{ date('Y') }} Randot Travel. {{ __('site.copyright') }}</span>
        <span>Luxury Corporate Travel & Private Experiences</span>
    </div>
</footer>

</body>
</html>