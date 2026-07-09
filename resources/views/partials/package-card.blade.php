<article class="package-card">
    <div
        class="package-image"
        style="--card-image: url('{{ $package->image ? asset($package->image) : asset('images/packages/default-package.jpg') }}');"
    ></div>

    <div class="package-body">
        <span>{{ $package->service?->translated('name') ?? __('site.packages') }}</span>

        <h3>{{ $package->translated('title') }}</h3>

        <p>{{ $package->translated('description') }}</p>

        @if ($package->translated('long_description'))
            <p>{{ $package->translated('long_description') }}</p>
        @endif

        <div class="package-meta">
            @if ($package->duration_days)
                <span class="pill">{{ $package->duration_days }} {{ __('site.days') }}</span>
            @endif

            @if ($package->translated('destination'))
                <span class="pill">{{ $package->translated('destination') }}</span>
            @endif

            @if ($package->price_range)
                <span class="pill">{{ $package->price_range }}</span>
            @endif
        </div>

        @php
            $publicHighlights = collect($package->translatedList('highlights'))->take(3);
            $publicItinerary = collect($package->translatedList('itinerary'))->take(3);
        @endphp

        @if ($publicHighlights->count() > 0)
            <div class="detail-box">
                <strong>{{ __('site.highlights') }}</strong>
                <ul>
                    @foreach ($publicHighlights as $highlight)
                        <li>{{ $highlight }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($publicItinerary->count() > 0)
            <div class="detail-box">
                <strong>{{ __('site.itinerary_sample') }}</strong>
                <ul>
                    @foreach ($publicItinerary as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="hero-actions">
            <a href="#package-request" class="btn btn-gold" onclick="selectPackageForRequest(event, '{{ $package->id }}')">
                {{ __('site.request_package') }}
            </a>
        </div>
    </div>
</article>
