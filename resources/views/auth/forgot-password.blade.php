@extends('layouts.auth')

@section('title', 'Forgot Password - LibraFlow')

@section('content')

    <h2>Forgot Password?</h2>

    <p class="subtitle">
        Enter your registered email address to receive
        a password reset link.
    </p>

    <form method="POST" action="{{ route('password.email') }}">

        @csrf

        <div class="form-group">

            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                required
                autofocus
            >

        </div>

        <button type="submit" class="btn-primary">
            Send Reset Link
        </button>

    </form>

    <a href="{{ route('login') }}" class="back-link">
        Back to Login
    </a>

@endsection
