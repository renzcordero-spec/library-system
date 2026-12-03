@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')

{{-- PAGE HEADER --}}

<div class="page-head">

    <div>

        <h1>Manage Users</h1>

        <p class="muted">
            Manage administrator and librarian accounts.
        </p>

    </div>

    @can('create', \App\Models\User::class)

        <a href="{{ route('register') }}" class="btn">
            + Register Librarian
        </a>

    @endcan

</div>


{{-- VALIDATION ERRORS --}}

@if($errors->any())

    <div class="alert alert-error" role="alert">

        <strong>
            Please correct the following errors:
        </strong>

        <ul>

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif


{{-- ACCOUNT STATISTICS --}}

<div class="report-grid">

    <div class="report-stat report-blue">

        <span>👥 Total Accounts</span>

        <h2>{{ $stats['total'] }}</h2>

    </div>


    <div class="report-stat report-purple">

        <span>🛡 Administrators</span>

        <h2>{{ $stats['admins'] }}</h2>

    </div>


    <div class="report-stat report-green">

        <span>📚 Librarians</span>

        <h2>{{ $stats['librarians'] }}</h2>

    </div>

</div>


{{-- USER ACCOUNT TABLE --}}

<div class="card">

    <div class="page-head">

        <div>

            <h2>User Accounts</h2>

            <p class="muted">
                View and manage registered library staff.
            </p>

        </div>

    </div>


    {{-- SEARCH FORM --}}

    <div class="books-toolbar">

        <form
            method="GET"
            action="{{ route('accounts.index') }}"
            class="search-form"
        >

            <div class="search-input-wrap">

                <span class="search-icon">⌕</span>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search name or email..."
                    aria-label="Search user accounts"
                    maxlength="255"
                >

            </div>

            <button type="submit" class="btn">
                Search
            </button>

            @if(request('search') !== null && request('search') !== '')

                <a
                    href="{{ route('accounts.index') }}"
                    class="btn btn-secondary"
                >
                    Clear
                </a>

            @endif

        </form>

        <span class="record-count">

            {{ $users->total() }} account(s)

        </span>

    </div>


    {{-- ACCOUNT TABLE --}}

    <div class="table-wrap">

        <table class="data-table">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Role</th>
                    <th>Date Registered</th>
                    <th>Actions</th>

                </tr>

            </thead>


            <tbody>

                @forelse($users as $user)

                    <tr>

                        {{-- ACCOUNT ID --}}

                        <td>{{ $user->id }}</td>


                        {{-- FULL NAME --}}

                        <td>

                            <strong>
                                {{ $user->name }}
                            </strong>

                            @if(auth()->id() == $user->id)

                                <small class="muted">
                                    (You)
                                </small>

                            @endif

                        </td>


                        {{-- EMAIL --}}

                        <td>{{ $user->email }}</td>


                        {{-- ACCOUNT ROLE --}}

                        <td>

                            @if($user->role === 'admin')

                                <span class="role-badge role-admin">

                                    Administrator

                                </span>

                            @elseif($user->role === 'librarian')

                                <span class="role-badge role-librarian">

                                    Librarian

                                </span>

                            @else

                                <span class="muted">

                                    {{ ucfirst($user->role) }}

                                </span>

                            @endif

                        </td>


                        {{-- DATE REGISTERED --}}

                        <td>

                            {{ $user->created_at?->format('M d, Y') ?? '—' }}

                        </td>


                        {{-- ACCOUNT ACTIONS --}}

                        <td>

                            @if(
                                auth()->user()->can('update', $user)
                                || auth()->user()->can('delete', $user)
                            )

                                <div class="actions" style="flex-wrap:wrap;">


                                    {{-- EDIT ACCOUNT --}}

                                    @can('update', $user)

                                        <a
                                            href="{{ route('accounts.edit', $user) }}"
                                            class="btn btn-warning btn-sm"
                                        >

                                            Edit

                                        </a>

                                    @endcan


                                    {{-- DELETE ACCOUNT --}}

                                    @can('delete', $user)

                                        <form
                                            method="POST"
                                            action="{{ route('accounts.destroy', $user) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this librarian account?');"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                            >

                                                Delete

                                            </button>

                                        </form>

                                    @endcan

                                </div>

                            @else

                                <span class="muted">

                                    Protected Account

                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6">

                            <div class="empty-state">

                                <div class="empty-icon">
                                    👥
                                </div>

                                <h3>No user accounts found</h3>

                                <p>
                                    No accounts match your search.
                                </p>

                                @if(request('search') !== null && request('search') !== '')

                                    <a
                                        href="{{ route('accounts.index') }}"
                                        class="btn btn-secondary"
                                    >

                                        Clear Search

                                    </a>

                                @endif

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- PAGINATION --}}

    @if($users->hasPages())

        <div class="pagination-wrapper">

            {{ $users->links() }}

        </div>

    @endif

</div>

@endsection
