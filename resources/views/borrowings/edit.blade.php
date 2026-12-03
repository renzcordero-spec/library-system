@extends('layouts.app')

@section('title', 'Edit Borrowing')

@section('content')

<div class="page-head">
    <div>
        <h1>Edit Borrowing</h1>
        <p class="muted">
            Update the borrowing schedule.
        </p>
    </div>

    <a href="{{ route('borrowings.index') }}"
       class="btn btn-secondary">
        Back
    </a>
</div>

<div class="card">

    <form method="POST"
          action="{{ route('borrowings.update', $borrowing) }}">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Book</label>

            <input type="text"
                   value="{{ $borrowing->book->title }}"
                   readonly>
        </div>

        <div class="form-group">
            <label>Member</label>

            <input type="text"
                   value="{{ $borrowing->borrower->name }}"
                   readonly>
        </div>

        <div class="form-group">
            <label for="borrowed_at">Borrowed Date</label>

            <input type="date"
                   id="borrowed_at"
                   name="borrowed_at"
                   value="{{ old('borrowed_at', $borrowing->borrowed_at->format('Y-m-d')) }}"
                   required>

            @error('borrowed_at')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-group">
            <label for="due_date">Due Date</label>

            <input type="date"
                   id="due_date"
                   name="due_date"
                   value="{{ old('due_date', $borrowing->due_date->format('Y-m-d')) }}"
                   required>

            @error('due_date')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <button type="submit" class="btn">
            Save Changes
        </button>

        <a href="{{ route('borrowings.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
