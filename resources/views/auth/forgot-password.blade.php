@extends('layouts.public', ['title' => __('site.forgot_page_title')])

@section('content')

<section class="section section-alt auth-section">
    <div class="public-container split">
        <div>
            <p class="eyebrow">{{ __('site.forgot_eyebrow') }}</p>

            <h2>{{ __('site.forgot_title') }}</h2>

            <p class="lead">
                {{ __('site.forgot_lead') }}
            </p>
        </div>

        <form action="{{ route('password.email') }}" method="POST" class="form-card auth-card">
            @csrf

            <h3>{{ __('site.forgot_form_title') }}</h3>

            @if (session('status'))
                <div style="background:#14532d; color:#dcfce7; padding:14px; border-radius:14px; font-weight:700;">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="background:#7f1d1d; color:#fee2e2; padding:14px; border-radius:14px;">
                    <strong>{{ __('site.please_fix_errors') }}</strong>

                    <ul style="margin:8px 0 0; padding-left:20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <p style="color:#dbe4f0;">
                {{ __('site.forgot_text') }}
            </p>

            <input
                type="email"
                name="email"
                placeholder="{{ __('site.forgot_email_placeholder') }}"
                value="{{ old('email') }}"
                required
                autofocus
            >

            <button type="submit" class="btn btn-gold">
                {{ __('site.forgot_submit') }}
            </button>

            <p>
                {{ __('site.forgot_remembered') }}
                <a href="{{ route('login') }}" style="color:#f2d27a;">
                    {{ __('site.forgot_back_login') }}
                </a>
            </p>
        </form>
    </div>
</section>

@endsection