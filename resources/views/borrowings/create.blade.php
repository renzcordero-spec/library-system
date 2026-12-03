@extends('layouts.app')

@section('content')

<div class="card">

    <h2>📖 Borrow a Book</h2>

    <p style="color:#777;">
        Create a new borrowing record.
    </p>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('borrowings.store') }}">

        @csrf

        <label>Book</label>

        <select name="book_id" required>
            <option value="">-- Select Book --</option>

            @foreach($books as $book)

                <option
                    value="{{ $book->id }}"
                    {{ old('book_id') == $book->id ? 'selected' : '' }}
                >
                    {{ $book->title }}
                    — {{ $book->available }} available
                </option>

            @endforeach
        </select>

        @error('book_id')
            <small style="color:red;">{{ $message }}</small>
        @enderror

        <br>

        <label>Borrower</label>

        <select name="borrower_id" required>
            <option value="">-- Select Borrower --</option>

            @foreach($borrowers as $borrower)

                <option
                    value="{{ $borrower->id }}"
                    {{ old('borrower_id') == $borrower->id ? 'selected' : '' }}
                >
                    {{ $borrower->name }}
                </option>

            @endforeach

        </select>

        @error('borrower_id')
            <small style="color:red;">{{ $message }}</small>
        @enderror

        <br>

        <label>Borrowed Date</label>

        <input
            type="date"
            name="borrowed_at"
            value="{{ old('borrowed_at', date('Y-m-d')) }}"
            required
        >

        @error('borrowed_at')
            <small style="color:red;">{{ $message }}</small>
        @enderror

        <br>

        <label>Due Date</label>

        <input
            type="date"
            name="due_date"
            value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}"
            required
        >

        @error('due_date')
            <small style="color:red;">{{ $message }}</small>
        @enderror

        <br>

        <button type="submit" class="btn btn-success">
            📖 Borrow Book
        </button>

        <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection