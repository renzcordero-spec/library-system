@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')

<div class="recovery-page">

    <div class="recovery-card">

        <div class="recovery-icon">🔒</div>

        <h1>Reset Password</h1>

        <p class="muted">
            Create a new password for your library account.
        </p>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ route('password.update') }}">

            @csrf

            <input type="hidden"
                   name="token"
                   value="{{ $token }}">

            <label for="email">Email Address</label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $email ?? '') }}"
                autocomplete="email"
                required
            >

            <label for="password">New Password</label>

            <input
                id="password"
                type="password"
                name="password"
                placeholder="Enter new password"
                autocomplete="new-password"
                minlength="8"
                required
            >

            <small class="form-help">
                Password must contain at least 8 characters.
            </small>

            <label for="password_confirmation">
                Confirm Password
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                placeholder="Confirm your new password"
                autocomplete="new-password"
                minlength="8"
                required
            >

            <button type="submit"
                    class="btn recovery-button">

                Reset Password

            </button>

        </form>

        <div class="recovery-footer">

            <a href="{{ route('login') }}">
                ← Back to Login
            </a>

        </div>

    </div>

</div>

@endsection