@extends('layouts.auth')

@section('title', 'Register Librarian - LibraFlow')

@section('content')

    <h2>Register Librarian</h2>

    <p class="subtitle">
        Create a new staff account for the library.
    </p>

    <form method="POST" action="{{ route('register.store') }}">

        @csrf

        <div class="form-group">
            <label for="name">Full Name</label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Enter full name"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter email address"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter password"
                autocomplete="new-password"
                minlength="8"
                required
            >

            <p class="help-text">
                Use at least 8 characters, including uppercase
                letters, lowercase letters and numbers.
            </p>
        </div>

        <div class="form-group">
            <label for="password_confirmation">
                Confirm Password
            </label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Confirm password"
                autocomplete="new-password"
                required
            >
        </div>

        <div class="form-group">
            <label for="role">Account Role</label>

            <input
                type="text"
                id="role"
                value="Librarian"
                readonly
            >
        </div>

        <button type="submit" class="btn-primary">
            Create Account
        </button>

    </form>

    <a href="{{ route('dashboard') }}" class="back-link">
        Back to Dashboard
    </a>

@endsection
