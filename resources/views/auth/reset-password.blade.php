@extends('layouts.public', ['title' => 'Reset Password | Randot Travel'])

@section('content')

<section class="section section-alt">
    <div class="public-container split">
        <div>
            <p class="eyebrow">New Password</p>
            <h2>Create a new password.</h2>
            <p class="lead">
                Choose a strong password to secure your Randot Travel account.
            </p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="form-card">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <h3>Reset password</h3>

            <input
                type="email"
                name="email"
                placeholder="Email address"
                value="{{ old('email', $request->email) }}"
                required
                autofocus
            >

            <input
                type="password"
                name="password"
                placeholder="New password"
                required
            >

            <p style="color:#dbe4f0; font-size: 13px; line-height: 1.6;">
                Password must contain at least 8 characters, one uppercase letter,
                one lowercase letter, one number, and one symbol.
            </p>

            <input
                type="password"
                name="password_confirmation"
                placeholder="Confirm new password"
                required
            >

            <button type="submit" class="btn btn-gold">
                Reset Password
            </button>
        </form>
    </div>
</section>

@endsection