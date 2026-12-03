@extends('layouts.app')

@section('title', 'Edit Member')

@section('content')

<div class="page-header">
    <div>
        <h1>Edit Member</h1>
        <p class="muted">
            Update the member's personal information and membership status.
        </p>
    </div>

    <a href="{{ route('borrowers.index') }}" class="btn btn-secondary">
        ← Back to Members
    </a>
</div>


<div class="card">

    {{-- VALIDATION SUMMARY --}}
    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Please fix the following errors:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form
        method="POST"
        action="{{ route('borrowers.update', $borrower) }}"
    >

        @csrf
        @method('PUT')

        <div class="form-grid">

            {{-- MEMBER ID --}}
            <div class="form-group">

                <label for="member_code">
                    Member ID <span class="required">*</span>
                </label>

                <input
                    id="member_code"
                    type="text"
                    name="member_code"
                    value="{{ old('member_code', $borrower->member_code) }}"
                    placeholder="e.g. LIB-2026-001"
                    maxlength="50"
                    class="@error('member_code') input-error @enderror"
                    required
                    autofocus
                >

                @error('member_code')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror

                <small class="form-help">
                    Member ID must be unique.
                </small>

            </div>


            {{-- NAME --}}
            <div class="form-group">

                <label for="name">
                    Full Name <span class="required">*</span>
                </label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $borrower->name) }}"
                    placeholder="Enter member's full name"
                    maxlength="255"
                    class="@error('name') input-error @enderror"
                    required
                >

                @error('name')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror

            </div>


            {{-- EMAIL --}}
            <div class="form-group">

                <label for="email">
                    Email Address
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $borrower->email) }}"
                    placeholder="member@example.com"
                    maxlength="255"
                    class="@error('email') input-error @enderror"
                >

                @error('email')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror

            </div>


            {{-- PHONE --}}
            <div class="form-group">

                <label for="phone">
                    Phone Number
                </label>

                <input
                    id="phone"
                    type="text"
                    name="phone"
                    value="{{ old('phone', $borrower->phone) }}"
                    placeholder="e.g. 0912 345 6789"
                    maxlength="50"
                    class="@error('phone') input-error @enderror"
                >

                @error('phone')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror

            </div>


            {{-- STATUS --}}
            <div class="form-group">

                <label for="status">
                    Membership Status <span class="required">*</span>
                </label>

                <select
                    id="status"
                    name="status"
                    class="@error('status') input-error @enderror"
                    required
                >

                    <option
                        value="Active"
                        @selected(
                            old('status', $borrower->status) === 'Active'
                        )
                    >
                        Active
                    </option>

                    <option
                        value="Inactive"
                        @selected(
                            old('status', $borrower->status) === 'Inactive'
                        )
                    >
                        Inactive
                    </option>

                </select>

                @error('status')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror

                <small class="form-help">
                    Inactive members should not be allowed to borrow books.
                </small>

            </div>


            {{-- ADDRESS --}}
            <div class="form-group">

                <label for="address">
                    Address
                </label>

                <textarea
                    id="address"
                    name="address"
                    rows="4"
                    maxlength="500"
                    placeholder="Enter complete address"
                    class="@error('address') input-error @enderror"
                >{{ old('address', $borrower->address) }}</textarea>

                @error('address')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror

            </div>

        </div>


        {{-- MEMBER INFORMATION --}}
        <div class="member-info">

            <div>
                <span>Member ID</span>
                <strong>{{ $borrower->member_code }}</strong>
            </div>

            <div>
                <span>Current Status</span>

                @if ($borrower->status === 'Active')
                    <strong class="text-success">
                        Active
                    </strong>
                @else
                    <strong class="text-danger">
                        Inactive
                    </strong>
                @endif
            </div>

            <div>
                <span>Active Borrowings</span>
                <strong>
                    {{ $borrower->borrowings()
                        ->where('status', 'Borrowed')
                        ->count() }}
                </strong>
            </div>

        </div>


        {{-- ACTION BUTTONS --}}
        <div class="form-actions">

            <button
                type="submit"
                class="btn btn-success"
            >
                ✓ Update Member
            </button>

            <a
                href="{{ route('borrowers.index') }}"
                class="btn btn-secondary"
            >
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection