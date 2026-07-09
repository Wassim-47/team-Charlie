@extends('layouts.public', ['title' => __('site.register_page_title')])

@section('content')

<section class="section section-alt auth-section">
    <div class="public-container split">
        <div>
            <p class="eyebrow">{{ __('site.register_eyebrow') }}</p>

            <h2>{{ __('site.register_title') }}</h2>

            <p class="lead">
                {{ __('site.register_lead') }}
            </p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="form-card auth-card">
            @csrf

            <h3>{{ __('site.register_form_title') }}</h3>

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

            <input
                type="text"
                name="name"
                placeholder="{{ __('site.register_name_placeholder') }}"
                value="{{ old('name') }}"
                required
                autofocus
            >

            <input
                type="email"
                name="email"
                placeholder="{{ __('site.register_email_placeholder') }}"
                value="{{ old('email') }}"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="{{ __('site.register_password_placeholder') }}"
                required
            >

            <input
                type="password"
                name="password_confirmation"
                placeholder="{{ __('site.register_confirm_password_placeholder') }}"
                required
            >

            <p class="text-sm" style="color:#dbe4f0;">
                {{ __('site.register_password_help') }}
            </p>

            <button type="submit" class="btn btn-gold">
                {{ __('site.register_submit') }}
            </button>

            <p>
                {{ __('site.register_have_account') }}
                <a href="{{ route('login') }}" style="color:#f2d27a;">
                    {{ __('site.register_login_link') }}
                </a>
            </p>
        </form>
    </div>
</section>

@endsection