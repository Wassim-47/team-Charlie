@extends('layouts.public', ['title' => __('site.verify_page_title')])

@section('content')

<section class="section section-alt auth-section">
    <div class="public-container split">
        <div>
            <p class="eyebrow">{{ __('site.verify_eyebrow') }}</p>

            <h2>{{ __('site.verify_title') }}</h2>

            <p class="lead">
                {{ __('site.verify_lead') }}
            </p>
        </div>

        <div class="form-card auth-card">
            <h3>{{ __('site.verify_form_title') }}</h3>

            @if (session('status') === 'verification-link-sent')
                <div style="background:#14532d; color:#dcfce7; padding:14px; border-radius:14px; font-weight:700;">
                    {{ __('site.verify_link_sent') }}
                </div>
            @endif

            <p style="color:#dbe4f0;">
                {{ __('site.verify_text') }}
            </p>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <button type="submit" class="btn btn-gold">
                    {{ __('site.verify_resend') }}
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" style="margin-top:16px;">
                @csrf

                <button type="submit" class="btn btn-outline">
                    {{ __('site.verify_logout') }}
                </button>
            </form>
        </div>
    </div>
</section>

@endsection