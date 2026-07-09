@extends('layouts.public', ['title' => __('site.login_page_title')])

@section('content')

<section class="section section-alt auth-section">
    <div class="public-container split">
        <div>
            <p class="eyebrow">{{ __('site.login_eyebrow') }}</p>

            <h2>{{ __('site.login_title') }}</h2>

            <p class="lead">
                {{ __('site.login_lead') }}
            </p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="form-card auth-card">
            @csrf

            <h3>{{ __('site.login_form_title') }}</h3>

            @if (session('status'))
                <div style="background:#14532d; color:#dcfce7; padding:14px; border-radius:14px; font-weight:700;">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div style="background:#7f1d1d; color:#fee2e2; padding:14px; border-radius:14px; font-weight:700;">
                    {{ session('error') }}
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

            <input
                type="email"
                name="email"
                placeholder="{{ __('site.login_email_placeholder') }}"
                value="{{ old('email') }}"
                required
                autofocus
            >

            <input
                type="password"
                name="password"
                placeholder="{{ __('site.login_password_placeholder') }}"
                required
            >

            <div class="auth-row">
                <label style="color:#dbe4f0;">
                    <input type="checkbox" name="remember" value="1" style="width:auto;">
                    {{ __('site.login_remember') }}
                </label>
            </div>

            <button type="submit" class="btn btn-gold">
                {{ __('site.login_submit') }}
            </button>

            <p>
                {{ __('site.login_no_account') }}
                <a href="{{ route('register') }}" style="color:#f2d27a;">
                    {{ __('site.login_create_account') }}
                </a>
            </p>

            <a href="{{ route('password.request') }}" style="color:#f2d27a;">
                {{ __('site.login_forgot_password') }}
            </a>
        </form>
    </div>
</section>

@endsection