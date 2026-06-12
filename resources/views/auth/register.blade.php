@extends('layouts.app', ['title' => 'Register | Randot Travel'])

@section('content')

<section class="section section-alt">
    <div class="container split">
        <div>
            <p class="eyebrow">Client Account</p>
            <h2>Create your Randot Travel account.</h2>
            <p class="lead">
                Your account lets you view your past tour requests, request status, and reviews later.
            </p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="form-card">
            @csrf

            <h3>Register</h3>

            <input type="text" name="name" placeholder="Full name" value="{{ old('name') }}" required>
            <input type="email" name="email" placeholder="Email address" value="{{ old('email') }}" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="password_confirmation" placeholder="Confirm password" required>

            <button type="submit" class="btn btn-gold">Create Account</button>

            <p>
                Already have an account?
                <a href="{{ route('login') }}" style="color:#f2d27a;">Login</a>
            </p>
        </form>
    </div>
</section>

@endsection