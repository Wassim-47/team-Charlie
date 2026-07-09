@extends('layouts.public', ['title' => __('site.page_title')])

@section('content')

<section id="home" class="hero">
    <div class="public-container hero-inner">
        <div class="hero-grid">
            <div class="hero-copy fade-up">
                <p class="eyebrow">{{ __('site.hero_eyebrow') }}</p>

                <h1>{{ __('site.hero_title') }}</h1>

                <p class="lead">{{ __('site.hero_lead') }}</p>

                <div class="hero-actions">
                    <a href="#packages" class="btn btn-gold">{{ __('site.hero_view_tours') }}</a>
                    <a href="#contact" class="btn btn-outline">{{ __('site.hero_plan_tour') }}</a>
                </div>
            </div>

            <div class="signature-card fade-up">
                <p class="eyebrow">{{ __('site.signature_eyebrow') }}</p>

                <h3>{{ __('site.signature_title') }}</h3>

                <ul>
                    <li>{{ __('site.signature_route_1') }}</li>
                    <li>{{ __('site.signature_route_2') }}</li>
                    <li>{{ __('site.signature_route_3') }}</li>
                    <li>{{ __('site.signature_route_4') }}</li>
                    <li>{{ __('site.signature_route_5') }}</li>
                </ul>

                <div class="stats-row">
                    <div class="stat-box">
                        <strong>16–40</strong>
                        <span>{{ __('site.stat_group_size') }}</span>
                    </div>

                    <div class="stat-box">
                        <strong>3–6</strong>
                        <span>{{ __('site.stat_country_routes') }}</span>
                    </div>

                    <div class="stat-box">
                        <strong>UK</strong>
                        <span>{{ __('site.stat_inbound_operator') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="catalogue-strip" aria-label="{{ __('site.catalogue_aria') }}">
            <div class="catalogue-track">
                @foreach ($featuredPackages as $package)
                    <a href="#packages" class="catalogue-item">
                        <strong>{{ $package->translated('title') }}</strong>
                        <span>{{ $package->duration_days }} {{ __('site.days') }} · {{ $package->translated('destination') }}</span>
                    </a>
                @endforeach

                @foreach ($featuredPackages as $package)
                    <a href="#packages" class="catalogue-item">
                        <strong>{{ $package->translated('title') }}</strong>
                        <span>{{ $package->duration_days }} {{ __('site.days') }} · {{ $package->translated('destination') }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="ad-spots">
            <article class="ad-card ad-float" style="--ad-image: url('{{ asset('images/ads/Hotel coordination.png') }}');">
                <div class="ad-content">
                    <span>{{ __('site.ad_premium_label') }}</span>
                    <h3>{{ __('site.ad_premium_title') }}</h3>
                    <p>{{ __('site.ad_premium_text') }}</p>
                </div>
            </article>

            <article class="ad-card ad-float" style="--ad-image: url('{{ asset('images/ads/Coach and transfer support.png') }}');">
                <div class="ad-content">
                    <span>{{ __('site.ad_transport_label') }}</span>
                    <h3>{{ __('site.ad_transport_title') }}</h3>
                    <p>{{ __('site.ad_transport_text') }}</p>
                </div>
            </article>

            <article class="ad-card ad-float" style="--ad-image: url('{{ asset('images/ads/Business group planning.png') }}');">
                <div class="ad-content">
                    <span>{{ __('site.ad_corporate_label') }}</span>
                    <h3>{{ __('site.ad_corporate_title') }}</h3>
                    <p>{{ __('site.ad_corporate_text') }}</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section id="services" class="section section-alt">
    <div class="public-container">
        <div class="section-head">
            <p class="eyebrow">{{ __('site.services_eyebrow') }}</p>
            <h2>{{ __('site.services_title') }}</h2>
            <p class="lead">{{ __('site.services_lead') }}</p>
        </div>

        <div class="grid grid-2">
            @foreach ($services as $service)
                <article class="service-premium-card">
                    @if ($service->translated('marketing_badge'))
                        <span class="service-badge">{{ $service->translated('marketing_badge') }}</span>
                    @endif

                    <p class="eyebrow">{{ $service->translated('subtitle') }}</p>
                    <h3>{{ $service->translated('name') }}</h3>

                    <p>{{ $service->translated('description') }}</p>

                    @if ($service->translated('detailed_description'))
                        <p>{{ $service->translated('detailed_description') }}</p>
                    @endif

                    @if ($service->packages->count() > 0)
                        <ul>
                            @foreach ($service->packages as $package)
                                <li>{{ $package->translated('title') }}</li>
                            @endforeach
                        </ul>

                        <a href="#packages" class="service-link">{{ __('site.service_explore_related') }}</a>
                    @elseif (($service->slug ?? '') === 'tailor-made-corporate-tour')
                        <a href="#tailor-made" class="service-link">{{ __('site.service_build_company_tour') }}</a>
                    @else
                        <a href="#vip" class="service-link">{{ __('site.service_request_vip') }}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section section-light" id="why-randot">
    <div class="public-container">
        <div class="section-head">
            <p class="eyebrow">{{ __('site.why_randot_eyebrow') }}</p>
            <h2>{{ __('site.why_randot_title') }}</h2>
            <p class="lead">{{ __('site.why_randot_lead') }}</p>
        </div>

        <div class="why-grid">
            @for ($i = 1; $i <= 4; $i++)
                <article class="why-card">
                    <span>{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>{{ __('site.why_' . $i . '_title') }}</h3>
                    <p>{{ __('site.why_' . $i . '_text') }}</p>
                </article>
            @endfor
        </div>
    </div>
</section>

<section id="packages" class="section">
    <div class="public-container">
        <div class="section-head">
            <p class="eyebrow">{{ __('site.packages_eyebrow') }}</p>
            <h2>{{ __('site.packages_title') }}</h2>
            <p class="lead">{{ __('site.packages_lead') }}</p>
        </div>

        @if ($packages->count() > 0)
            <div class="grid grid-3">
                @foreach ($packages as $package)
                    @include('partials.package-card', ['package' => $package])
                @endforeach
            </div>
        @else
            <p>{{ __('site.no_packages') }}</p>
        @endif
    </div>
</section>

<section id="package-request" class="section section-alt">
    <div class="public-container split">
        <div>
            <p class="eyebrow">{{ __('site.package_request_eyebrow') }}</p>
            <h2>{{ __('site.package_request_title') }}</h2>
            <p class="lead">{{ __('site.package_request_lead') }}</p>
        </div>

        <form action="{{ route('tour-request.store') }}" method="POST" class="form-card">
            @csrf
            <div class="honeypot-field" aria-hidden="true">
                <label>Website</label>
                <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
            </div>
            <input type="hidden" name="type" value="normal_package">

            <h3>{{ __('site.package_request_form_title') }}</h3>

            <div class="form-row">
                <input type="text" name="name" placeholder="{{ __('site.form_full_name') }}" value="{{ old('name') }}" required>
                <input type="email" name="email" placeholder="{{ __('site.form_email') }}" value="{{ old('email') }}" required>
            </div>

            <div class="form-row">
                <select name="phone_country_code">
                    <option value="">{{ __('site.form_code') }}</option>
                    @foreach (__('site.phone_countries') as $code => $label)
                        <option value="{{ $code }}" @selected(old('phone_country_code') === $code)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="text" name="phone_number" placeholder="{{ __('site.form_phone_number') }}" value="{{ old('phone_number') }}">
            </div>

            <input type="text" name="company_name" placeholder="{{ __('site.form_company_name') }}" value="{{ old('company_name') }}">
              
            <label for="tour_package_id">
    {{ __('site.request_selected_package') }}
</label>

            <select name="tour_package_id" id="tour_package_id">
                <option value="">{{ __('site.select_package') }}</option>
                @foreach ($packages as $package)
                    <option value="{{ $package->id }}" @selected(old('tour_package_id') == $package->id)>
                        {{ $package->translated('title') }}
                    </option>
                @endforeach
            </select>

            <div class="form-row">
                <input type="number" name="travelers_count" placeholder="{{ __('site.form_travelers_count') }}" value="{{ old('travelers_count') }}">
                <input type="date" name="preferred_date" value="{{ old('preferred_date') }}" aria-label="{{ __('site.form_preferred_date') }}">
            </div>

            <textarea name="message" placeholder="{{ __('site.form_additional_notes') }}">{{ old('message') }}</textarea>
            <button type="submit" class="btn btn-gold">{{ __('site.request_submit') }}</button>
        </form>
    </div>
</section>

<section id="expertise" class="section section-light">
    <div class="public-container">
        <div class="section-head">
            <p class="eyebrow">{{ __('site.expertise_eyebrow') }}</p>
            <h2>{{ __('site.expertise_title') }}</h2>
            <p class="section-text">{{ __('site.expertise_lead') }}</p>
        </div>

        <div class="grid grid-3">
            @for ($i = 1; $i <= 3; $i++)
                <article class="expertise-card">
                    <span class="expertise-number">{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>{{ __('site.expertise_' . $i . '_title') }}</h3>
                    <p>{{ __('site.expertise_' . $i . '_text') }}</p>
                </article>
            @endfor
        </div>
    </div>
</section>

<section id="tailor-made" class="section section-alt">
    <div class="public-container split">
        <div>
            <p class="eyebrow">{{ __('site.tailor_eyebrow') }}</p>
            <h2>{{ __('site.tailor_title') }}</h2>
            <p class="lead">{{ __('site.tailor_lead') }}</p>
            <p>{{ __('site.tailor_text') }}</p>
        </div>

        <form action="{{ route('tour-request.store') }}" method="POST" class="form-card">
            @csrf
            <div class="honeypot-field" aria-hidden="true">
                <label>Website</label>
                <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
            </div>
            <input type="hidden" name="type" value="tailor_made">

            <h3>{{ __('site.tailor_form_title') }}</h3>

            <div class="form-row">
                <input type="text" name="name" placeholder="{{ __('site.form_contact_person') }}" value="{{ old('name') }}" required>
                <input type="email" name="email" placeholder="{{ __('site.form_email') }}" value="{{ old('email') }}" required>
            </div>

            <div class="form-row">
                <select name="phone_country_code">
                    <option value="">{{ __('site.form_code') }}</option>
                    @foreach (__('site.phone_countries') as $code => $label)
                        <option value="{{ $code }}" @selected(old('phone_country_code') === $code)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="text" name="phone_number" placeholder="{{ __('site.form_phone_number') }}" value="{{ old('phone_number') }}">
            </div>

            <input type="text" name="company_name" placeholder="{{ __('site.form_company_name') }}" value="{{ old('company_name') }}">

            <select name="tour_package_id">
                <option value="">{{ __('site.base_package_if_any') }}</option>
                @foreach ($packages as $package)
                    <option value="{{ $package->id }}" @selected(old('tour_package_id') == $package->id)>
                        {{ $package->translated('title') }}
                    </option>
                @endforeach
            </select>

            <div class="form-row">
                <input type="text" name="destination" placeholder="{{ __('site.form_destination') }}" value="{{ old('destination') }}">
                <input type="number" name="travelers_count" placeholder="{{ __('site.form_travelers_count') }}" value="{{ old('travelers_count') }}">
            </div>

            <div class="form-row">
                <input type="date" name="preferred_date" value="{{ old('preferred_date') }}" aria-label="{{ __('site.form_preferred_date') }}">
                <select name="currency">
                    <option value="$" @selected(old('currency') === '$')>USD $</option>
                    <option value="€" @selected(old('currency') === '€')>EUR €</option>
                    <option value="£" @selected(old('currency') === '£')>GBP £</option>
                    <option value="MAD " @selected(old('currency') === 'MAD ')>MAD</option>
                    <option value="VND " @selected(old('currency') === 'VND ')>VND ₫</option>
                    <option value="AED " @selected(old('currency') === 'AED ')>AED</option>
                    <option value="SAR " @selected(old('currency') === 'SAR ')>SAR</option>
                </select>
            </div>

            <div class="form-row">
                <input type="number" name="budget_min" placeholder="{{ __('site.form_budget_min') }}" value="{{ old('budget_min') }}" min="0">
                <input type="number" name="budget_max" placeholder="{{ __('site.form_budget_max') }}" value="{{ old('budget_max') }}" min="0">
            </div>

            <textarea name="message" placeholder="{{ __('site.tailor_message_placeholder') }}">{{ old('message') }}</textarea>
            <button type="submit" class="btn btn-gold">{{ __('site.send_tailor_request') }}</button>
        </form>
    </div>
</section>

<section id="vip" class="section">
    <div class="public-container split">
        <div>
            <p class="eyebrow">{{ __('site.vip_eyebrow') }}</p>
            <h2>{{ __('site.vip_title') }}</h2>
            <p class="lead">{{ __('site.vip_lead') }}</p>
            <p>{{ __('site.vip_text') }}</p>
        </div>

        <form action="{{ route('tour-request.store') }}" method="POST" class="form-card">
            @csrf
            <div class="honeypot-field" aria-hidden="true">
                <label>Website</label>
                <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
            </div>
            <input type="hidden" name="type" value="vip">

            <h3>{{ __('site.vip_form_title') }}</h3>

            <div class="form-row">
                <input type="text" name="name" placeholder="{{ __('site.form_full_name') }}" value="{{ old('name') }}" required>
                <input type="email" name="email" placeholder="{{ __('site.form_email') }}" value="{{ old('email') }}" required>
            </div>

            <div class="form-row">
                <select name="phone_country_code">
                    <option value="">{{ __('site.form_code') }}</option>
                    @foreach (__('site.phone_countries') as $code => $label)
                        <option value="{{ $code }}" @selected(old('phone_country_code') === $code)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="text" name="phone_number" placeholder="{{ __('site.form_phone_number') }}" value="{{ old('phone_number') }}">
            </div>

            <div class="form-row">
                <input type="number" name="travelers_count" placeholder="{{ __('site.form_travelers_count') }}" value="{{ old('travelers_count') }}">
                <input type="text" name="destination" placeholder="{{ __('site.form_destination') }}" value="{{ old('destination') }}">
            </div>

            <div class="form-row">
                <input type="date" name="preferred_date" value="{{ old('preferred_date') }}" aria-label="{{ __('site.form_preferred_date') }}">
                <select name="currency">
                    <option value="$" @selected(old('currency') === '$')>USD $</option>
                    <option value="€" @selected(old('currency') === '€')>EUR €</option>
                    <option value="£" @selected(old('currency') === '£')>GBP £</option>
                    <option value="MAD " @selected(old('currency') === 'MAD ')>MAD</option>
                    <option value="VND " @selected(old('currency') === 'VND ')>VND ₫</option>
                    <option value="AED " @selected(old('currency') === 'AED ')>AED</option>
                    <option value="SAR " @selected(old('currency') === 'SAR ')>SAR</option>
                </select>
            </div>

            <div class="form-row">
                <input type="number" name="budget_min" placeholder="{{ __('site.form_budget_min') }}" value="{{ old('budget_min') }}" min="0">
                <input type="number" name="budget_max" placeholder="{{ __('site.form_budget_max') }}" value="{{ old('budget_max') }}" min="0">
            </div>

            <textarea name="vip_desires" placeholder="{{ __('site.vip_desires_placeholder') }}">{{ old('vip_desires') }}</textarea>
            <textarea name="message" placeholder="{{ __('site.form_additional_notes') }}">{{ old('message') }}</textarea>
            <button type="submit" class="btn btn-gold">{{ __('site.send_vip_request') }}</button>
        </form>
    </div>
</section>

<section id="reviews" class="section section-light">
    <div class="public-container">
        <div class="section-head">
            <p class="eyebrow">{{ __('site.reviews_eyebrow') }}</p>
            <h2>{{ __('site.reviews_title') }}</h2>
            <p class="lead">{{ __('site.reviews_lead') }}</p>
        </div>

        @if ($reviews->count() > 0)
            <div class="reviews-carousel-wrap">
                <div class="reviews-controls">
                    <button type="button" class="review-nav" onclick="scrollReviews(-1)">
                        ← {{ __('site.previous') }}
                    </button>

                    <button type="button" class="review-nav" onclick="scrollReviews(1)">
                        {{ __('site.next') }} →
                    </button>
                </div>

                <div class="reviews-carousel" id="reviewsCarousel">
                    @foreach ($reviews as $review)
                        @php
                            $reviewPhoto = $review->client_photo ? ltrim($review->client_photo, '/') : null;
                            $packagePhoto = $review->package?->image ? ltrim($review->package->image, '/') : null;

                            $displayPhoto = $reviewPhoto ?: $packagePhoto;
                            $isPackagePhoto = ! $reviewPhoto && $packagePhoto;
                        @endphp

                        <article class="review-slide-card">
                            @if ($displayPhoto)
                                <div class="review-photo {{ $isPackagePhoto ? 'review-photo-package' : '' }}">
                                    <img src="{{ asset($displayPhoto) }}"
                                         alt="{{ $reviewPhoto ? __('site.review_client_photo') : __('site.review_package_image') }}"
                                         loading="lazy">
                                </div>
                            @else
                                <div class="review-no-photo">
                                    <span>{{ strtoupper(substr($review->user?->name ?? 'R', 0, 1)) }}</span>
                                </div>
                            @endif

                            <p class="review-date">
                                {{ __('site.review_written') }} {{ $review->created_at->format('M d, Y') }}
                            </p>

                            <h3>{{ $review->title ?? __('site.review_fallback_title') }}</h3>

                            <div class="review-stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= ($review->rating ?? 5))
                                        ★
                                    @else
                                        ☆
                                    @endif
                                @endfor
                            </div>

                            <p class="review-text">
                                “{{ \Illuminate\Support\Str::limit($review->comment, 120) }}”
                            </p>

                            <div class="review-author">
                                <strong>{{ $review->user?->name ?? __('site.review_client_fallback') }}</strong>

                                @if ($review->package)
                                    <span>{{ $review->package->translated('title') }}</span>
                                @else
                                    <span>{{ __('site.review_package_fallback') }}</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @else
            <div class="review-empty">
                <h3>{{ __('site.no_reviews_title') }}</h3>
                <p>{{ __('site.no_reviews_text') }}</p>
            </div>
        @endif
    </div>
</section>

<script>
    function scrollReviews(direction) {
        const carousel = document.getElementById('reviewsCarousel');
        if (!carousel) return;
        const cardWidth = carousel.querySelector('.review-slide-card')?.offsetWidth || 320;
        carousel.scrollBy({ left: direction * (cardWidth + 28), behavior: 'smooth' });
    }

    function selectPackageForRequest(event, packageId) {
        if (event) event.preventDefault();
        const packageSelect = document.getElementById('tour_package_id') || document.querySelector('[name="tour_package_id"]');
        if (packageSelect) {
            packageSelect.value = packageId;
            packageSelect.dispatchEvent(new Event('change'));
        }
        const requestSection = document.getElementById('package-request');
        if (requestSection) requestSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
</script>

<section id="about" class="section section-light about-randot">
    <div class="public-container split">
        <div>
            <p class="eyebrow">{{ __('site.about_eyebrow') }}</p>

            <h2>{{ __('site.about_title') }}</h2>

            <p class="lead">
                {{ __('site.about_lead') }}
            </p>

            <p>
                {{ __('site.about_text') }}
            </p>
        </div>

        <div class="about-panel">
            <h3>{{ __('site.about_panel_title') }}</h3>

            <ul>
                <li>{{ __('site.about_point_1') }}</li>
                <li>{{ __('site.about_point_2') }}</li>
                <li>{{ __('site.about_point_3') }}</li>
                <li>{{ __('site.about_point_4') }}</li>
                <li>{{ __('site.about_point_5') }}</li>
            </ul>
        </div>
    </div>
</section>

<section id="contact" class="section section-alt">
    <div class="public-container split">
        <div>
           <p class="eyebrow">{{ __('site.request_eyebrow') }}</p>

<h2>{{ __('site.request_title') }}</h2>

<p class="lead">
    {{ __('site.request_lead') }}
</p>


        </div>

        <form action="{{ route('contact.store') }}" method="POST" class="form-card">
            @csrf
            <div class="honeypot-field" aria-hidden="true">
                <label>Website</label>
                <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
            </div>
            <h3>{{ __('site.contact_form_title') }}</h3>

            <div class="form-row">
                <input type="text" name="name" placeholder="{{ __('site.form_your_name') }}" value="{{ old('name') }}" required>
                <input type="email" name="email" placeholder="{{ __('site.form_your_email') }}" value="{{ old('email') }}" required>
            </div>

            <div class="form-row">
                <select name="phone_country_code">
                    <option value="">{{ __('site.form_code') }}</option>
                    @foreach (__('site.phone_countries') as $code => $label)
                        <option value="{{ $code }}" @selected(old('phone_country_code') === $code)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="text" name="phone_number" placeholder="{{ __('site.form_phone_number') }}" value="{{ old('phone_number') }}">
            </div>

            <input type="text" name="company_name" placeholder="{{ __('site.form_company_name') }}" value="{{ old('company_name') }}">

            <select name="service">
                <option value="">{{ __('site.select_service') }}</option>
                @foreach ($services as $service)
                    <option value="{{ $service->name }}" @selected(old('service') === $service->name)>
                        {{ $service->translated('name') }}
                    </option>
                @endforeach
            </select>

            <textarea name="message" placeholder="{{ __('site.write_message') }}" required>{{ old('message') }}</textarea>
            <button type="submit" class="btn btn-gold">{{ __('site.send_message') }}</button>
        </form>
    </div>
</section>

@endsection
