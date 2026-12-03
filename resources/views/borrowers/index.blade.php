@extends('layouts.app')

@section('title', 'Members')

@section('content')

<div class="page-header">
    <div>
        <h1>Members</h1>
        <p class="muted">
            Manage registered library members and their membership status.
        </p>
    </div>

    <a href="{{ route('borrowers.create') }}" class="btn btn-success">
        + Add Member
    </a>
</div>


{{-- SUCCESS MESSAGE --}}
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


{{-- ERROR MESSAGE --}}
@if (session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif


<div class="card">

    {{-- SEARCH --}}
    <div class="members-toolbar">

        <form
            method="GET"
            action="{{ route('borrowers.index') }}"
            class="search-form"
        >
            <div class="search-input-wrap">

                <span class="search-icon">⌕</span>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search member ID, name, email or phone..."
                >

            </div>

            <button type="submit" class="btn">
                Search
            </button>

            @if (request('search'))
                <a
                    href="{{ route('borrowers.index') }}"
                    class="btn btn-secondary"
                >
                    Clear
                </a>
            @endif

        </form>


        <div class="record-count">
            {{ $borrowers->total() }}
            {{ $borrowers->total() === 1 ? 'member' : 'members' }}
        </div>

    </div>


    {{-- MEMBERS TABLE --}}
    <div class="table-wrap">

        <table class="data-table">

            <thead>
                <tr>
                    <th>Member</th>
                    <th>Member ID</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>


            <tbody>

                @forelse ($borrowers as $borrower)

                    <tr>

                        {{-- MEMBER NAME --}}
                        <td>

                            <div class="member-cell">

                                <div class="member-avatar">
                                    {{ strtoupper(substr($borrower->name, 0, 1)) }}
                                </div>

                                <div>
                                    <strong>
                                        {{ $borrower->name }}
                                    </strong>

                                    @if ($borrower->address)
                                        <small>
                                            {{ Str::limit($borrower->address, 35) }}
                                        </small>
                                    @endif
                                </div>

                            </div>

                        </td>


                        {{-- MEMBER ID --}}
                        <td>

                            <span class="member-code">
                                {{ $borrower->member_code ?: '—' }}
                            </span>

                        </td>


                        {{-- EMAIL --}}
                        <td>

                            @if ($borrower->email)

                                <a
                                    href="mailto:{{ $borrower->email }}"
                                    class="table-link"
                                >
                                    {{ $borrower->email }}
                                </a>

                            @else

                                <span class="muted">
                                    —
                                </span>

                            @endif

                        </td>


                        {{-- PHONE --}}
                        <td>
                            {{ $borrower->phone ?: '—' }}
                        </td>


                        {{-- STATUS --}}
                        <td>

                            @if ($borrower->status === 'Active')

                                <span class="status-badge status-available">
                                    ● Active
                                </span>

                            @else

                                <span class="status-badge status-unavailable">
                                    ● Inactive
                                </span>

                            @endif

                        </td>


                        {{-- ACTIONS --}}
                        <td>

                            <div class="table-actions">

                                <a
                                    href="{{ route('borrowers.edit', $borrower) }}"
                                    class="btn btn-secondary btn-sm"
                                >
                                    Edit
                                </a>


                                <form
                                    method="POST"
                                    action="{{ route('borrowers.destroy', $borrower) }}"
                                    onsubmit="return confirm(
                                        'Are you sure you want to delete this member?'
                                    );"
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

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6">

                            <div class="empty-state">

                                <div class="empty-icon">
                                    👥
                                </div>


                                @if (request('search'))

                                    <h3>No members found</h3>

                                    <p>
                                        No members match
                                        "<strong>{{ request('search') }}</strong>".
                                    </p>

                                    <a
                                        href="{{ route('borrowers.index') }}"
                                        class="btn btn-secondary"
                                    >
                                        Clear Search
                                    </a>

                                @else

                                    <h3>No members yet</h3>

                                    <p>
                                        Register your first library member
                                        to get started.
                                    </p>

                                    <a
                                        href="{{ route('borrowers.create') }}"
                                        class="btn btn-success"
                                    >
                                        + Add First Member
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
    @if ($borrowers->hasPages())

        <div class="pagination-wrapper">
            {{ $borrowers->links() }}
        </div>

    @endif

</div>

@endsection