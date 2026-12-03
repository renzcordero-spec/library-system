@extends('layouts.app')

@section('title', 'Library Login')

@section('content')

<div class="login-page">

    {{-- LEFT SIDE --}}
    <section class="login-visual">

        <div class="login-visual-content">

            <div class="big-icon">
                📚
            </div>

            <h1>
                Manage your library<br>
                with clarity.
            </h1>

            <p>
                Keep books, members, borrowings, and returns
                organized in one simple workspace.
            </p>

            <div class="login-features">

                <div class="login-feature">
                    <span>✓</span>
                    Manage books and categories
                </div>

                <div class="login-feature">
                    <span>✓</span>
                    Track library members
                </div>

                <div class="login-feature">
                    <span>✓</span>
                    Monitor borrowings and returns
                </div>

            </div>

        </div>

    </section>

    {{-- RIGHT SIDE --}}
    <section class="login-panel">

        <div class="login-card">

            <div class="login-logo">
                <span>📖</span>

                <div>
                    <strong>Library System</strong>
                    <small>Library Management</small>
                </div>
            </div>

            <span class="badge">
                LIBRARY STAFF
            </span>

            <h1>
                Welcome back
            </h1>

            <p class="muted login-description">
                Sign in to continue to your dashboard.
            </p>

            {{-- SUCCESS MESSAGE --}}
            @if (session('status'))

                <div style="
                    background: #dcfce7;
                    color: #166534;
                    padding: 12px;
                    border: 1px solid #bbf7d0;
                    border-radius: 10px;
                    margin-bottom: 16px;
                    font-size: 13px;
                ">
                    {{ session('status') }}
                </div>

            @endif

            {{-- ERROR MESSAGE --}}
            @if ($errors->any())

                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>

            @endif

            {{-- LOGIN FORM --}}
            <form
                method="POST"
                action="{{ route('login.attempt') }}"
                class="login-form"
            >
                @csrf

                {{-- EMAIL --}}
                <div class="form-group">

                    <label for="email">
                        Email address
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        autocomplete="email"
                        required
                        autofocus
                    >

                </div>

                {{-- PASSWORD --}}
                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                </div>

                {{-- REMEMBER AND FORGOT PASSWORD --}}
                <div style="
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    flex-wrap: wrap;
                    gap: 10px;
                    margin-bottom: 18px;
                ">

                    <label class="remember-me">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                        >

                        <span>
                            Remember me
                        </span>

                    </label>

                    {{-- FORGOT PASSWORD --}}
                    <a
                        href="{{ route('password.request') }}"
                        style="
                            color: #647bb6;
                            font-size: 13px;
                            font-weight: 600;
                            text-decoration: none;
                        "
                    >
                        Forgot Password?
                    </a>

                </div>

                {{-- SUBMIT --}}
                <button
                    type="submit"
                    class="btn login-button"
                >
                    Sign In
                    <span>→</span>
                </button>

            </form>

            <div class="login-footer">
                Library Management System
            </div>

        </div>

    </section>

</div>

@endsection
