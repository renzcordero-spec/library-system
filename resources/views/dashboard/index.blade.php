@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">

    <div>
        <h1>Library Dashboard</h1>
        <p class="muted">
            Overview of your library inventory and circulation.
        </p>
    </div>

    <a
        href="{{ route('borrowings.create') }}"
        class="btn btn-success"
    >
        + New Borrowing
    </a>

</div>


{{-- STATISTICS --}}
<div class="dashboard-stats">

    {{-- TOTAL BOOKS --}}
    <div class="card dashboard-stat">

        <div class="stat-icon stat-blue">
            📚
        </div>

        <div class="stat-content">
            <span>Total Books</span>

            <strong>
                {{ number_format($stats['books']) }}
            </strong>

            <small>
                Total copies in the library
            </small>
        </div>

    </div>


    {{-- AVAILABLE --}}
    <div class="card dashboard-stat">

        <div class="stat-icon stat-green">
            ✓
        </div>

        <div class="stat-content">
            <span>Available Books</span>

            <strong>
                {{ number_format($stats['available']) }}
            </strong>

            <small>
                Ready to be borrowed
            </small>
        </div>

    </div>


    {{-- MEMBERS --}}
    <div class="card dashboard-stat">

        <div class="stat-icon stat-purple">
            👥
        </div>

        <div class="stat-content">
            <span>Members</span>

            <strong>
                {{ number_format($stats['members']) }}
            </strong>

            <small>
                Registered members
            </small>
        </div>

    </div>


    {{-- BORROWED --}}
    <div class="card dashboard-stat">

        <div class="stat-icon stat-orange">
            ↗
        </div>

        <div class="stat-content">
            <span>Borrowed</span>

            <strong>
                {{ number_format($stats['borrowed']) }}
            </strong>

            <small>
                Currently borrowed
            </small>
        </div>

    </div>


    {{-- OVERDUE --}}
    <div class="card dashboard-stat">

        <div class="stat-icon stat-red">
            !
        </div>

        <div class="stat-content">
            <span>Overdue</span>

            <strong>
                {{ number_format($stats['overdue']) }}
            </strong>

            <small>
                Past their due date
            </small>
        </div>

    </div>


    {{-- CATEGORIES --}}
    <div class="card dashboard-stat">

        <div class="stat-icon stat-cyan">
            🗂
        </div>

        <div class="stat-content">
            <span>Categories</span>

            <strong>
                {{ number_format($stats['categories']) }}
            </strong>

            <small>
                Book categories
            </small>
        </div>

    </div>

</div>


{{-- QUICK ACTIONS --}}
<div class="card quick-actions-card">

    <div class="section-header">

        <div>
            <h2>Quick Actions</h2>
            <p class="muted">
                Common library management tasks.
            </p>
        </div>

    </div>


    <div class="quick-actions">

        <a
            href="{{ route('borrowings.create') }}"
            class="quick-action"
        >
            <span class="quick-action-icon">↗</span>

            <div>
                <strong>Borrow Book</strong>
                <small>Create a new borrowing record</small>
            </div>
        </a>


        <a
            href="{{ route('books.create') }}"
            class="quick-action"
        >
            <span class="quick-action-icon">📖</span>

            <div>
                <strong>Add Book</strong>
                <small>Add a book to the collection</small>
            </div>
        </a>


        <a
            href="{{ route('borrowers.create') }}"
            class="quick-action"
        >
            <span class="quick-action-icon">👤</span>

            <div>
                <strong>Add Member</strong>
                <small>Register a library member</small>
            </div>
        </a>


        <a
            href="{{ route('categories.create') }}"
            class="quick-action"
        >
            <span class="quick-action-icon">🗂</span>

            <div>
                <strong>Add Category</strong>
                <small>Create a book category</small>
            </div>
        </a>

    </div>

</div>


{{-- RECENT BORROWINGS --}}
<div class="card">

    <div class="section-header">

        <div>
            <h2>Recent Borrowings</h2>

            <p class="muted">
                Latest borrowing activity in the library.
            </p>
        </div>

        <a
            href="{{ route('borrowings.index') }}"
            class="btn btn-secondary btn-sm"
        >
            View All
        </a>

    </div>


    <div class="table-wrap">

        <table class="data-table">

            <thead>
                <tr>
                    <th>Book</th>
                    <th>Member</th>
                    <th>Borrowed</th>
                    <th>Due Date</th>
                    <th>Status</th>
                </tr>
            </thead>


            <tbody>

                @forelse ($recent as $borrowing)

                    @php
                        $isOverdue =
                            $borrowing->status === 'Borrowed'
                            && $borrowing->due_date->isPast();
                    @endphp

                    <tr>

                        {{-- BOOK --}}
                        <td>

                            <div class="dashboard-book">

                                <span class="dashboard-book-icon">
                                    📖
                                </span>

                                <strong>
                                    {{ $borrowing->book?->title ?? 'Deleted book' }}
                                </strong>

                            </div>

                        </td>


                        {{-- MEMBER --}}
                        <td>
                            {{ $borrowing->borrower?->name ?? 'Deleted member' }}
                        </td>


                        {{-- BORROWED DATE --}}
                        <td>
                            {{ $borrowing->borrowed_at->format('M d, Y') }}
                        </td>


                        {{-- DUE DATE --}}
                        <td>

                            <span class="{{ $isOverdue ? 'overdue-date' : '' }}">

                                {{ $borrowing->due_date->format('M d, Y') }}

                            </span>

                        </td>


                        {{-- STATUS --}}
                        <td>

                            @if ($borrowing->status === 'Returned')

                                <span class="status-badge status-available">
                                    ✓ Returned
                                </span>

                            @elseif ($isOverdue)

                                <span class="status-badge status-unavailable">
                                    ! Overdue
                                </span>

                            @else

                                <span class="status-badge status-borrowed">
                                    ↗ Borrowed
                                </span>

                            @endif

                        </td>

                    </tr>


                @empty

                    <tr>

                        <td colspan="5">

                            <div class="empty-state">

                                <div class="empty-icon">
                                    📚
                                </div>

                                <h3>No borrowing records yet</h3>

                                <p>
                                    Borrowing activity will appear here.
                                </p>

                                <a
                                    href="{{ route('borrowings.create') }}"
                                    class="btn btn-success"
                                >
                                    + Create First Borrowing
                                </a>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection