@extends('layouts.app')

@section('title', 'Library Reports')

@section('content')

<div class="page-head">
    <div>
        <h1>Library Reports</h1>
        <p class="muted">
            Monitor library statistics and borrowing activities.
        </p>
    </div>

    <button type="button"
            class="btn no-print"
            onclick="window.print()">
        Print Report
    </button>
</div>

{{-- LIBRARY STATISTICS --}}

<div class="report-grid">

    <div class="report-stat report-blue">
        <span>📚 Total Book Titles</span>
        <h2>{{ number_format($totalBooks) }}</h2>
    </div>

    <div class="report-stat report-purple">
        <span>📖 Total Book Copies</span>
        <h2>{{ number_format($totalCopies) }}</h2>
    </div>

    <div class="report-stat report-green">
        <span>✓ Available Copies</span>
        <h2>{{ number_format($availableCopies) }}</h2>
    </div>

    <div class="report-stat report-orange">
        <span>🔄 Active Borrowings</span>
        <h2>{{ number_format($activeBorrowings) }}</h2>
    </div>

    <div class="report-stat report-red">
        <span>⏰ Overdue Books</span>
        <h2>{{ number_format($overdueBooks) }}</h2>
    </div>

    <div class="report-stat report-green">
        <span>✓ Returned Books</span>
        <h2>{{ number_format($returnedBooks) }}</h2>
    </div>

    <div class="report-stat report-blue">
        <span>👥 Total Members</span>
        <h2>{{ number_format($totalMembers) }}</h2>
    </div>

    <div class="report-stat report-purple">
        <span>Total Recorded Fines</span>
        <h2>₱{{ number_format($totalFines, 2) }}</h2>
    </div>

</div>

{{-- MONTHLY BORROWING CHART --}}

<div class="card report-chart">

    <h2>Monthly Borrowing Statistics</h2>

    <p class="muted">
        Borrowing transactions during the last six months.
    </p>

    @php
        $maxBorrowings = max(1, max($monthlyBorrowings));
    @endphp

    <div class="report-bars">

        @foreach($months as $index => $month)

            <div class="report-bar-item">

                <strong>
                    {{ $monthlyBorrowings[$index] }}
                </strong>

                <div class="report-bar-track">

                    <div class="report-bar-fill"
                         style="height: {{ ($monthlyBorrowings[$index] / $maxBorrowings) * 100 }}%;">
                    </div>

                </div>

                <span>{{ $month }}</span>

            </div>

        @endforeach

    </div>

</div>

{{-- DATE FILTER --}}

<div class="card no-print">

    <h2>Filter Borrowing Records</h2>

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="GET"
          action="{{ route('reports.index') }}">

        <div class="form-grid">

            <div class="form-group">

                <label for="start_date">Start Date</label>

                <input
                    id="start_date"
                    type="date"
                    name="start_date"
                    value="{{ request('start_date') }}"
                >

            </div>

            <div class="form-group">

                <label for="end_date">End Date</label>

                <input
                    id="end_date"
                    type="date"
                    name="end_date"
                    value="{{ request('end_date') }}"
                >

            </div>

        </div>

        <div class="form-actions">

            <button type="submit" class="btn">
                Generate Report
            </button>

            <a href="{{ route('reports.index') }}"
               class="btn btn-secondary">
                Reset Filters
            </a>

        </div>

    </form>

</div>

{{-- BORROWING RECORDS --}}

<div class="card">

    <h2>Borrowing Report</h2>

    <p class="muted">
        {{ $borrowings->total() }} matching records.
        Showing the current page.
    </p>

    <div class="table-wrap">

        <table class="data-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Book Title</th>
                    <th>Member</th>
                    <th>Borrowed Date</th>
                    <th>Due Date</th>
                    <th>Returned Date</th>
                    <th>Status</th>
                    <th>Fine</th>
                </tr>
            </thead>

            <tbody>

                @forelse($borrowings as $borrowing)

                    <tr>

                        <td>{{ $borrowing->id }}</td>

                        <td>
                            {{ $borrowing->book_title ?? 'Unavailable' }}
                        </td>

                        <td>
                            {{ $borrowing->borrower_name ?? 'Unavailable' }}
                        </td>

                        <td>
                            {{ $borrowing->borrowed_at
                                ? \Carbon\Carbon::parse($borrowing->borrowed_at)->format('M d, Y')
                                : '—' }}
                        </td>

                        <td>
                            {{ $borrowing->due_date
                                ? \Carbon\Carbon::parse($borrowing->due_date)->format('M d, Y')
                                : '—' }}
                        </td>

                        <td>
                            {{ $borrowing->returned_at
                                ? \Carbon\Carbon::parse($borrowing->returned_at)->format('M d, Y')
                                : '—' }}
                        </td>

                        <td>

                            @if($borrowing->returned_at)

                                <span class="report-status returned">
                                    Returned
                                </span>

                            @elseif($borrowing->due_date &&
                                \Carbon\Carbon::parse($borrowing->due_date)->startOfDay()->lt(today()))

                                <span class="report-status overdue">
                                    Overdue
                                </span>

                            @else

                                <span class="report-status borrowed">
                                    Borrowed
                                </span>

                            @endif

                        </td>

                        <td>
                            ₱{{ number_format($borrowing->fine ?? 0, 2) }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8">
                            No borrowing records found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="no-print">
        {{ $borrowings->links() }}
    </div>

</div>

@endsection