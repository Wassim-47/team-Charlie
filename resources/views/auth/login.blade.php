@extends('layouts.app', ['title' => 'Login | Randot Travel'])

@section('content')

<section class="section section-alt">
    <div class="container split">
        <div>
            <p class="eyebrow">Secure Access</p>
            <h2>Login to Randot Travel.</h2>
            <p class="lead">
                Clients can view their request history. Admins are redirected to the admin dashboard automatically.
            </p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="form-card">
            @csrf

            <h3>Login</h3>

            <input type="email" name="email" placeholder="Email address" value="{{ old('email') }}" required>
            <input type="password" name="password" placeholder="Password" required>

            <label style="color:#dbe4f0;">
                <input type="checkbox" name="remember" value="1" style="width:auto;">
                Remember me
            </label>

            <button type="submit" class="btn btn-gold">Login</button>

            <p>
                No account yet?
                <a href="{{ route('register') }}" style="color:#f2d27a;">Create client account</a>
            </p>
        </form>
    </div>
</section>

@endsection