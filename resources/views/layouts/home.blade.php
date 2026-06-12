@extends('layouts.public', ['title' => 'Randot Travel | Luxury B2B Tourism'])

@section('content')

<section id="home" class="hero">
    <div class="public-container hero-inner">

        <div class="hero-grid">
            <div class="hero-copy fade-up">
                <p class="eyebrow">Luxury B2B Tourism Portfolio</p>

                <h1>Corporate travel, VIP journeys, and tailor-made tours.</h1>

                <p class="lead">
                    Premium travel solutions for companies, business groups, private families,
                    and VIP clients who expect comfort, discretion, and professional coordination.
                </p>

                <div class="hero-actions">
                    <a href="#packages" class="btn btn-gold">View Packages</a>
                    <a href="#contact" class="btn btn-outline">Request Consultation</a>
                </div>
            </div>

            <div class="signature-card fade-up">
                <p class="eyebrow">Signature Offers</p>

                <h3>Designed for premium clients</h3>

                <ul>
                    <li>EU Tour 10 / 13 / 15 Days</li>
                    <li>Scandinavian Tour 10 / 14 Days</li>
                    <li>UK Tour 10 / 14 Days</li>
                    <li>Tailor-Made Corporate Programs</li>
                    <li>VIP Luxury Private Travel</li>
                </ul>

                <div class="stats-row">
                    <div class="stat-box">
                        <strong>B2B</strong>
                        <span>Corporate focus</span>
                    </div>

                    <div class="stat-box">
                        <strong>VIP</strong>
                        <span>Private luxury</span>
                    </div>

                    <div class="stat-box">
                        <strong>24h</strong>
                        <span>Request review</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="catalogue-strip" aria-label="Moving package catalogue">
            <div class="catalogue-track">
                @foreach ($featuredPackages as $package)
                    <a href="#packages" class="catalogue-item">
                        <strong>{{ $package->title }}</strong>
                        <span>{{ $package->duration_days }} Days · {{ $package->destination }}</span>
                    </a>
                @endforeach

                {{-- Duplicate for smooth endless animation --}}
                @foreach ($featuredPackages as $package)
                    <a href="#packages" class="catalogue-item">
                        <strong>{{ $package->title }}</strong>
                        <span>{{ $package->duration_days }} Days · {{ $package->destination }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="ad-spots">
            <article
                class="ad-card ad-float"
                style="--ad-image: url('{{ asset('images/ads/premium-suite.jpg') }}');"
            >
                <div class="ad-content">
                    <span>Premium Stay</span>
                    <h3>Luxury hotel coordination</h3>
                    <p>Placeholder advertisement spot for premium accommodation offers.</p>
                </div>
            </article>

            <article
                class="ad-card ad-float"
                style="--ad-image: url('{{ asset('images/ads/private-car.jpg') }}');"
            >
                <div class="ad-content">
                    <span>Private Mobility</span>
                    <h3>Executive transport</h3>
                    <p>Placeholder advertisement spot for private cars and transfers.</p>
                </div>
            </article>

            <article
                class="ad-card ad-float"
                style="--ad-image: url('{{ asset('images/ads/business-travel.jpg') }}');"
            >
                <div class="ad-content">
                    <span>Corporate Travel</span>
                    <h3>Business group planning</h3>
                    <p>Placeholder advertisement spot for corporate programs.</p>
                </div>
            </article>
        </div>

    </div>
</section>

<section id="services" class="section section-alt">
    <div class="public-container">
        <div class="section-head">
            <p class="eyebrow">Services</p>
            <h2>Travel services built to sell trust, comfort, and control.</h2>
            <p class="lead">
                Randot Travel supports business clients and premium travelers with structured packages,
                flexible customization, and luxury-level coordination.
            </p>
        </div>

        <div class="grid grid-2">
            @foreach ($services as $service)
                <article class="service-premium-card">
                    @if ($service->marketing_badge)
                        <span class="service-badge">{{ $service->marketing_badge }}</span>
                    @endif

                    <p class="eyebrow">{{ $service->subtitle }}</p>
                    <h3>{{ $service->name }}</h3>

                    <p>{{ $service->description }}</p>

                    @if ($service->detailed_description)
                        <p>{{ $service->detailed_description }}</p>
                    @endif

                    @if ($service->packages->count() > 0)
                        <ul>
                            @foreach ($service->packages as $package)
                                <li>{{ $package->title }}</li>
                            @endforeach
                        </ul>

                        <a href="#packages" class="service-link">Explore related packages →</a>
                    @elseif ($service->name === 'Tailor-Made Corporate Tour')
                        <a href="#tailor-made" class="service-link">Build a company tour →</a>
                    @else
                        <a href="#vip" class="service-link">Request VIP experience →</a>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="packages" class="section">
    <div class="public-container">
        <div class="section-head">
            <p class="eyebrow">Catalogue</p>
            <h2>Ready-made tour packages.</h2>
            <p class="lead">
                These packages are the starting catalogue. Clients can request them directly
                or use them as a base for a tailor-made corporate program.
            </p>
        </div>

        <div class="grid grid-3">
            @forelse ($packages as $package)
                <article class="package-card">
                    <div
                        class="package-image"
                        style="--card-image: url('{{ asset($package->image ?? 'images/packages/default-package.jpg') }}');"
                    ></div>

                    {{-- PACKAGE IMAGE:
                        Current path comes from database.
                        Put images inside:
                        public/images/packages/
                    --}}

                    <div class="package-body">
                        <span>{{ $package->service->name }}</span>
                        <h3>{{ $package->title }}</h3>

                        <p>{{ $package->description }}</p>

                        @if ($package->long_description)
                            <p>{{ $package->long_description }}</p>
                        @endif

                        <div class="package-meta">
                            @if ($package->duration_days)
                                <span class="pill">{{ $package->duration_days }} Days</span>
                            @endif

                            @if ($package->destination)
                                <span class="pill">{{ $package->destination }}</span>
                            @endif

                            @if ($package->price_range)
                                <span class="pill">{{ $package->price_range }}</span>
                            @endif
                        </div>

                        @if (count($package->highlightsList()) > 0)
                            <div class="detail-box">
                                <strong>Highlights</strong>
                                <ul>
                                    @foreach ($package->highlightsList() as $highlight)
                                        <li>{{ $highlight }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (count($package->itineraryList()) > 0)
                            <div class="detail-box">
                                <strong>Itinerary sample</strong>
                                <ul>
                                    @foreach ($package->itineraryList() as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="hero-actions">
                            <a href="#package-request" class="btn btn-gold">Request Package</a>
                        </div>
                    </div>
                </article>
            @empty
                <p>No packages are available yet.</p>
            @endforelse
        </div>
    </div>
</section>

<section id="package-request" class="section section-alt">
    <div class="public-container split">
        <div>
            <p class="eyebrow">Package Request</p>
            <h2>Request a ready-made package.</h2>
            <p class="lead">
                Use this form when the client wants one of the existing packages without heavy customization.
            </p>
        </div>

        <form action="{{ route('tour-request.store') }}" method="POST" class="form-card">
            @csrf

            <input type="hidden" name="type" value="normal_package">

            <h3>Package request</h3>

            <div class="form-row">
                <input type="text" name="name" placeholder="Full name" value="{{ old('name') }}" required>
                <input type="email" name="email" placeholder="Email address" value="{{ old('email') }}" required>
            </div>

            <div class="form-row">
                <input type="text" name="phone" placeholder="Phone number" value="{{ old('phone') }}">
                <input type="text" name="company_name" placeholder="Company name" value="{{ old('company_name') }}">
            </div>

            <select name="tour_package_id">
                <option value="">Select package</option>
                @foreach ($packages as $package)
                    <option value="{{ $package->id }}" @selected(old('tour_package_id') == $package->id)>
                        {{ $package->title }}
                    </option>
                @endforeach
            </select>

            <div class="form-row">
                <input type="number" name="travelers_count" placeholder="Number of travelers" value="{{ old('travelers_count') }}">
                <input type="text" name="preferred_dates" placeholder="Preferred dates" value="{{ old('preferred_dates') }}">
            </div>

            <textarea name="message" placeholder="Additional notes">{{ old('message') }}</textarea>

            <button type="submit" class="btn btn-gold">Send Package Request</button>
        </form>
    </div>
</section>

<section id="expertise" class="section section-light">
    <div class="public-container">
        <div class="section-head">
            <p class="eyebrow">Expertise</p>
            <h2>Premium coordination from request to arrival.</h2>
            <p class="section-text">
                The website should communicate trust, quality, and the ability to handle
                both business travel and luxury private arrangements.
            </p>
        </div>

        <div class="grid grid-3">
            <article class="expertise-card">
                <span class="expertise-number">01</span>
                <h3>Corporate Journey Design</h3>
                <p>
                    Structured travel programs for companies, teams, business delegations,
                    professional meetings, and incentive trips.
                </p>
            </article>

            <article class="expertise-card">
                <span class="expertise-number">02</span>
                <h3>Flexible Tour Engineering</h3>
                <p>
                    Packages can be expanded with more days, added destinations,
                    upgraded hotels, private transport, and special activities.
                </p>
            </article>

            <article class="expertise-card">
                <span class="expertise-number">03</span>
                <h3>Private Luxury Handling</h3>
                <p>
                    VIP clients can request privacy, luxury accommodation, executive cars,
                    personal assistance, security, or other custom arrangements.
                </p>
            </article>
        </div>
    </div>
</section>

<section id="tailor-made" class="section section-alt">
    <div class="public-container split">
        <div>
            <p class="eyebrow">Tailor-Made Corporate Tour</p>

            <h2>Custom travel programs for companies.</h2>

            <p class="lead">
                Tailor-Made Corporate Tour is for companies that want to modify a normal package
                or request a complete custom business travel program.
            </p>

            <p>
                Customization can include adding more days, adding destinations, changing hotels,
                arranging private transport, adding business meetings, special dinners,
                event support, or team activities.
            </p>
        </div>

        <form action="{{ route('tour-request.store') }}" method="POST" class="form-card">
            @csrf

            <input type="hidden" name="type" value="tailor_made">

            <h3>Tailor-made request</h3>

            <div class="form-row">
                <input type="text" name="name" placeholder="Contact person name" value="{{ old('name') }}" required>
                <input type="email" name="email" placeholder="Email address" value="{{ old('email') }}" required>
            </div>

            <div class="form-row">
                <input type="text" name="phone" placeholder="Phone number" value="{{ old('phone') }}">
                <input type="text" name="company_name" placeholder="Company name" value="{{ old('company_name') }}">
            </div>

            <select name="tour_package_id">
                <option value="">Base package, if any</option>
                @foreach ($packages as $package)
                    <option value="{{ $package->id }}" @selected(old('tour_package_id') == $package->id)>
                        {{ $package->title }}
                    </option>
                @endforeach
            </select>

            <div class="form-row">
                <input type="text" name="destination" placeholder="Destination" value="{{ old('destination') }}">
                <input type="number" name="travelers_count" placeholder="Number of travelers" value="{{ old('travelers_count') }}">
            </div>

            <div class="form-row">
                <input type="text" name="preferred_dates" placeholder="Preferred dates" value="{{ old('preferred_dates') }}">
                <input type="text" name="budget_range" placeholder="Budget range" value="{{ old('budget_range') }}">
            </div>

            <textarea
                name="message"
                placeholder="Tell us the modifications: more days, extra destinations, hotel upgrades, transport, business meetings, dinners, activities..."
            >{{ old('message') }}</textarea>

            <button type="submit" class="btn btn-gold">Send Tailor-Made Request</button>
        </form>
    </div>
</section>

<section id="vip" class="section">
    <div class="public-container split">
        <div>
            <p class="eyebrow">VIP Tour</p>

            <h2>Private luxury travel with premium support.</h2>

            <p class="lead">
                VIP Tour is for individuals and families with high budgets who need privacy,
                comfort, discretion, and a fully personalized travel experience.
            </p>

            <p>
                Instead of fixed checkboxes, the client can freely describe what they desire:
                private cars, security, maids, personal staff, private jet, special hotels,
                exclusive activities, or anything else.
            </p>
        </div>

        <form action="{{ route('tour-request.store') }}" method="POST" class="form-card">
            @csrf

            <input type="hidden" name="type" value="vip">

            <h3>VIP request</h3>

            <div class="form-row">
                <input type="text" name="name" placeholder="Full name" value="{{ old('name') }}" required>
                <input type="email" name="email" placeholder="Email address" value="{{ old('email') }}" required>
            </div>

            <div class="form-row">
                <input type="text" name="phone" placeholder="Phone number" value="{{ old('phone') }}">
                <input type="number" name="travelers_count" placeholder="Number of travelers" value="{{ old('travelers_count') }}">
            </div>

            <div class="form-row">
                <input type="text" name="destination" placeholder="Destination" value="{{ old('destination') }}">
                <input type="text" name="preferred_dates" placeholder="Preferred dates" value="{{ old('preferred_dates') }}">
            </div>

            <input type="text" name="budget_range" placeholder="Budget range" value="{{ old('budget_range') }}">

            <textarea
                name="vip_desires"
                placeholder="Describe everything the VIP client desires: private cars, security, maids/staff, luxury hotels, private jet, private guides, special requests..."
            >{{ old('vip_desires') }}</textarea>

            <textarea name="message" placeholder="Additional notes">{{ old('message') }}</textarea>

            <button type="submit" class="btn btn-gold">Send VIP Request</button>
        </form>
    </div>
</section>

<section id="contact" class="section section-alt">
    <div class="public-container split">
        <div>
            <p class="eyebrow">Contact</p>

            <h2>Speak with Randot Travel.</h2>

            <p class="lead">
                Send a message for partnerships, corporate packages, VIP tours,
                or tailor-made company requests.
            </p>

            <p>
                Support email: info@randottravel.co.uk<br>
                Support number: +44 20 8129 4233
            </p>
        </div>

        <form action="{{ route('contact.store') }}" method="POST" class="form-card">
            @csrf

            <h3>Contact message</h3>

            <div class="form-row">
                <input type="text" name="name" placeholder="Your name" value="{{ old('name') }}" required>
                <input type="email" name="email" placeholder="Your email" value="{{ old('email') }}" required>
            </div>

            <div class="form-row">
                <input type="text" name="phone" placeholder="Phone number" value="{{ old('phone') }}">
                <input type="text" name="company_name" placeholder="Company name" value="{{ old('company_name') }}">
            </div>

            <select name="service">
                <option value="">Select service</option>
                @foreach ($services as $service)
                    <option value="{{ $service->name }}" @selected(old('service') === $service->name)>
                        {{ $service->name }}
                    </option>
                @endforeach
            </select>

            <textarea name="message" placeholder="Write your message" required>{{ old('message') }}</textarea>

            <button type="submit" class="btn btn-gold">Send Message</button>
        </form>
    </div>
</section>

@endsection