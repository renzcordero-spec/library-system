@extends('layouts.app')

@section('title', 'Borrowings')

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <h1>Borrowings</h1>
        <p class="muted">
            Manage borrowed books, due dates, returns, and fines.
        </p>
    </div>

    <a href="{{ route('borrowings.create') }}"
       class="btn btn-success">
        + Borrow Book
    </a>
</div>

{{-- MAIN CARD --}}
<div class="card">

    {{-- SEARCH TOOLBAR --}}
    <div class="books-toolbar">

        <form method="GET"
              action="{{ route('borrowings.index') }}"
              class="search-form">

            <div class="search-input-wrap">
                <span class="search-icon">⌕</span>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search book or member..."
                >
            </div>

            <button type="submit" class="btn">
                Search
            </button>

            @if(request('search'))
                <a href="{{ route('borrowings.index') }}"
                   class="btn btn-secondary">
                    Clear
                </a>
            @endif

        </form>

        {{-- RECORD COUNT --}}
        <div class="record-count">
            {{ $borrowings->total() }}
            {{ $borrowings->total() === 1 ? 'record' : 'records' }}
        </div>

    </div>

    {{-- BORROWINGS TABLE --}}
    <div class="table-wrap">

        <table class="data-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Book</th>
                    <th>Member</th>
                    <th>Borrowed</th>
                    <th>Due Date</th>
                    <th>Returned</th>
                    <th>Status</th>
                    <th>Fine</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($borrowings as $borrowing)

                    @php
                        $isOverdue =
                            $borrowing->status === 'Borrowed'
                            && $borrowing->due_date
                            && now()->startOfDay()->gt(
                                $borrowing->due_date->copy()->startOfDay()
                            );
                    @endphp

                    <tr>

                        {{-- ID --}}
                        <td>
                            #{{ $borrowing->id }}
                        </td>

                        {{-- BOOK --}}
                        <td>
                            <div class="book-info">

                                <div class="book-icon">
                                    📖
                                </div>

                                <div>
                                    <strong>
                                        {{ $borrowing->book?->title ?? 'Deleted Book' }}
                                    </strong>

                                    @if($borrowing->book?->author)
                                        <small>
                                            {{ $borrowing->book->author }}
                                        </small>
                                    @endif
                                </div>

                            </div>
                        </td>

                        {{-- MEMBER --}}
                        <td>
                            <div class="member-cell">

                                <div class="member-avatar">
                                    {{ strtoupper(substr(
                                        $borrowing->borrower?->name ?? '?',
                                        0,
                                        1
                                    )) }}
                                </div>

                                <div>
                                    <strong>
                                        {{ $borrowing->borrower?->name ?? 'Deleted Member' }}
                                    </strong>

                                    @if($borrowing->borrower?->member_code)
                                        <small>
                                            {{ $borrowing->borrower->member_code }}
                                        </small>
                                    @endif
                                </div>

                            </div>
                        </td>

                        {{-- BORROWED DATE --}}
                        <td>
                            {{ $borrowing->borrowed_at?->format('M d, Y') ?? '—' }}
                        </td>

                        {{-- DUE DATE --}}
                        <td>

                            @if($borrowing->due_date)

                                <span class="{{ $isOverdue ? 'overdue-date' : '' }}">
                                    {{ $borrowing->due_date->format('M d, Y') }}
                                </span>

                                @if($isOverdue)
                                    <div class="overdue-label">
                                        ⚠ Overdue
                                    </div>
                                @endif

                            @else
                                <span class="muted">—</span>
                            @endif

                        </td>

                        {{-- RETURNED DATE --}}
                        <td>

                            @if($borrowing->returned_at)
                                {{ $borrowing->returned_at->format('M d, Y') }}
                            @else
                                <span class="muted">—</span>
                            @endif

                        </td>

                        {{-- STATUS --}}
                        <td>

                            @if($borrowing->status === 'Returned')

                                <span class="status-badge status-available">
                                    ✓ Returned
                                </span>

                            @elseif($isOverdue)

                                <span class="status-badge status-unavailable">
                                    ⚠ Overdue
                                </span>

                            @else

                                <span class="status-badge status-borrowed">
                                    ↗ Borrowed
                                </span>

                            @endif

                        </td>

                        {{-- FINE --}}
                        <td>

                            @if(($borrowing->fine ?? 0) > 0)

                                <strong class="fine-amount">
                                    ₱{{ number_format($borrowing->fine, 2) }}
                                </strong>

                            @else

                                <span class="muted">
                                    ₱0.00
                                </span>

                            @endif

                        </td>

                        {{-- ACTIONS --}}
                        <td>
                            <div class="table-actions">

                                @if($borrowing->status === 'Borrowed')

                                    {{-- RETURN BUTTON --}}
                                    <form
                                        action="{{ route('borrowings.return', $borrowing) }}"
                                        method="POST"
                                        onsubmit="return confirm('Mark this book as returned?');"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn btn-success btn-sm"
                                        >
                                            Return
                                        </button>
                                    </form>

                                    {{-- EDIT BUTTON --}}
                                    @can('update', $borrowing)

                                        <a href="{{ route('borrowings.edit', $borrowing) }}"
                                           class="btn btn-secondary btn-sm">
                                            Edit
                                        </a>

                                    @endcan

                                @endif

                                {{-- DELETE BUTTON --}}
                                <form
                                    action="{{ route('borrowings.destroy', $borrowing) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this borrowing record?');"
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

                    {{-- EMPTY STATE --}}
                    <tr>
                        <td colspan="9">

                            <div class="empty-state">

                                <div class="empty-icon">
                                    📭
                                </div>

                                @if(request('search'))

                                    <h3>No borrowing records found</h3>

                                    <p>
                                        No borrowing records match
                                        "<strong>{{ request('search') }}</strong>".
                                    </p>

                                    <a href="{{ route('borrowings.index') }}"
                                       class="btn btn-secondary">
                                        Clear Search
                                    </a>

                                @else

                                    <h3>No borrowing records yet</h3>

                                    <p>
                                        Borrow a book to create your first
                                        borrowing record.
                                    </p>

                                    <a href="{{ route('borrowings.create') }}"
                                       class="btn btn-success">
                                        + Borrow First Book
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
    @if($borrowings->hasPages())

        <div class="pagination-wrapper">
            {{ $borrowings->withQueryString()->links() }}
        </div>

    @endif

</div>

{{-- PAGE STYLES --}}
<style>
    .overdue-label {
        margin-top: 4px;
        color: #dc2626;
        font-size: 10px;
        font-weight: 700;
    }

    .overdue-date {
        color: #dc2626;
        font-weight: 600;
    }

    .fine-amount {
        color: #dc2626;
        font-weight: 600;
    }

    .table-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 6px;
    }

    .table-actions form {
        margin: 0;
    }

    .table-actions .btn {
        white-space: nowrap;
    }
</style>

@endsection
