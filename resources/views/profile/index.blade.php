@extends('layouts.app')

@section('title', 'My Profile')

@section('content')

<div class="page-head">

    <div>
        <h1>My Profile</h1>

        <p class="muted">
            Manage your personal information and account security.
        </p>
    </div>

    <a href="{{ route('dashboard') }}"
       class="btn btn-secondary">
        Back to Dashboard
    </a>

</div>

{{-- PROFILE HEADER --}}

<div class="card profile-header">

    <div class="profile-avatar">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>

    <div>
        <h2>{{ $user->name }}</h2>

        <p class="muted">
            {{ $user->email }}
        </p>

        <span class="role-badge {{ $user->isAdmin() ? 'role-admin' : 'role-librarian' }}">

            {{ $user->isAdmin() ? 'Administrator' : 'Librarian' }}

        </span>
    </div>

</div>

<div class="profile-grid">

    {{-- PERSONAL INFORMATION --}}

    <div class="card">

        <h2>Personal Information</h2>

        <p class="muted">
            Update your name and email address.
        </p>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ route('profile.update') }}">

            @csrf
            @method('PUT')

            <label for="name">Full Name</label>

            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name', $user->name) }}"
                required
            >

            <label for="email">Email Address</label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                required
            >

            <label>Account Role</label>

            <input
                type="text"
                value="{{ $user->isAdmin() ? 'Administrator' : 'Librarian' }}"
                disabled
            >

            <label for="profile_current_password">
                Current Password
            </label>

            <input
                id="profile_current_password"
                type="password"
                name="current_password"
                autocomplete="current-password"
                placeholder="Confirm your current password"
                required
            >

            <div class="form-actions">

                <button type="submit" class="btn">
                    Save Profile
                </button>

            </div>

        </form>

    </div>

    {{-- CHANGE PASSWORD --}}

    <div class="card">

        <h2>Change Password</h2>

        <p class="muted">
            Keep your account safe with a strong password.
        </p>

        @if($errors->passwordChange->any())

            <div class="alert alert-error">

                @foreach($errors->passwordChange->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach

            </div>

        @endif

        <form method="POST"
              action="{{ route('profile.password') }}">

            @csrf
            @method('PUT')

            <label for="current_password">
                Current Password
            </label>

            <input
                id="current_password"
                type="password"
                name="current_password"
                autocomplete="current-password"
                placeholder="Enter current password"
                required
            >

            <label for="password">
                New Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                autocomplete="new-password"
                placeholder="Enter new password"
                minlength="8"
                required
            >

            <small class="form-help">
                Password must contain at least 8 characters.
            </small>

            <label for="password_confirmation">
                Confirm New Password
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                autocomplete="new-password"
                placeholder="Confirm new password"
                minlength="8"
                required
            >

            <div class="form-actions">

                <button type="submit" class="btn">
                    Change Password
                </button>

            </div>

        </form>

    </div>

</div>

@endsection