@extends('layouts.app')

@section('title', 'Edit Librarian')

@section('content')

{{-- PAGE HEADER --}}

<div class="page-header">

    <div>
        <h1>Edit Librarian</h1>

        <p class="muted">
            Update librarian account information.
        </p>
    </div>

    <a href="{{ route('accounts.index') }}"
       class="btn btn-secondary">
        ← Back to Users
    </a>

</div>


{{-- VALIDATION ERRORS --}}

@if ($errors->any())

    <div class="alert alert-error">

        <strong>Please correct the following errors:</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>

@endif


{{-- ACCOUNT EDIT FORM --}}

<div class="card">

    <h2>Account Information</h2>

    <p class="muted">
        Update the librarian's personal information
        and account credentials.
    </p>

    <form
        method="POST"
        action="{{ route('accounts.update', $user) }}"
    >

        @csrf
        @method('PUT')

        <div class="form-grid">

            {{-- FULL NAME --}}

            <div class="form-group">

                <label for="name">
                    Full Name
                    <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    placeholder="Enter full name"
                    class="@error('name') input-error @enderror"
                    maxlength="255"
                    required
                    autofocus
                >

                @error('name')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror

            </div>


            {{-- EMAIL ADDRESS --}}

            <div class="form-group">

                <label for="email">
                    Email Address
                    <span class="required">*</span>
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    placeholder="Enter email address"
                    class="@error('email') input-error @enderror"
                    maxlength="255"
                    required
                >

                @error('email')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror

            </div>


            {{-- ACCOUNT ROLE --}}

            <div class="form-group">

                <label for="role">
                    Account Role
                </label>

                <input
                    type="text"
                    id="role"
                    value="{{ ucfirst($user->role) }}"
                    readonly
                >

                <small class="muted">
                    Account role cannot be changed here.
                </small>

            </div>

        </div>


        <hr style="margin: 24px 0; opacity: 0.2;">


        {{-- PASSWORD SECURITY --}}

        <h2>Change Password</h2>

        <p class="muted">
            Leave both password fields blank to retain
            the current password.
        </p>

        <div class="form-grid">

            {{-- NEW PASSWORD --}}

            <div class="form-group">

                <label for="password">
                    New Password (Optional)
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter new password"
                    autocomplete="new-password"
                    minlength="12"
                    class="@error('password') input-error @enderror"
                >

                <small class="muted">
                    Minimum of 12 characters.
                </small>

                @error('password')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror

            </div>


            {{-- CONFIRM PASSWORD --}}

            <div class="form-group">

                <label for="password_confirmation">
                    Confirm New Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Confirm new password"
                    autocomplete="new-password"
                >

                @error('password_confirmation')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror

            </div>

        </div>


        {{-- FORM ACTIONS --}}

        <div class="form-actions">

            <button
                type="submit"
                class="btn btn-success"
            >
                ✓ Save Changes
            </button>

            <a
                href="{{ route('accounts.index') }}"
                class="btn btn-secondary"
            >
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
