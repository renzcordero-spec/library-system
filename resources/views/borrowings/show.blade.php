@extends('layouts.app')

@section('content')

<div class="card">

    <h2>📖 Borrowing Details</h2>

    <table>

        <tr>
            <th>Book</th>
            <td>{{ $borrowing->book->title }}</td>
        </tr>

        <tr>
            <th>Author</th>
            <td>{{ $borrowing->book->author }}</td>
        </tr>

        <tr>
            <th>Borrower</th>
            <td>{{ $borrowing->borrower->name }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $borrowing->borrower->email ?? '—' }}</td>
        </tr>

        <tr>
            <th>Phone</th>
            <td>{{ $borrowing->borrower->phone ?? '—' }}</td>
        </tr>

        <tr>
            <th>Borrowed Date</th>
            <td>{{ $borrowing->borrowed_at->format('F d, Y') }}</td>
        </tr>

        <tr>
            <th>Due Date</th>
            <td>{{ $borrowing->due_date->format('F d, Y') }}</td>
        </tr>

        <tr>
            <th>Returned Date</th>
            <td>
                @if($borrowing->returned_at)
                    {{ $borrowing->returned_at->format('F d, Y') }}
                @else
                    Not returned yet
                @endif
            </td>
        </tr>

        <tr>
            <th>Status</th>
            <td>{{ $borrowing->status }}</td>
        </tr>

        <tr>
            <th>Overdue Fine</th>
            <td>
                ₱{{ number_format($borrowing->fine ?? 0, 2) }}
            </td>
        </tr>

    </table>

    <br>

    @if($borrowing->status === 'Borrowed')

        <form
            action="{{ route('borrowings.return', $borrowing) }}"
            method="POST"
            style="display:inline;"
        >

            @csrf
            @method('PATCH')

            <button
                type="submit"
                class="btn btn-success"
                onclick="return confirm('Mark this book as returned?')"
            >
                ✓ Return Book
            </button>

        </form>

    @endif

    <a
        href="{{ route('borrowings.index') }}"
        class="btn btn-secondary"
    >
        Back
    </a>

</div>

@endsection