@extends('layouts.app')

@section('content')

<div class="card">

    <h1>✏️ Edit Book</h1>

    <br>

    @if($errors->any())
        <div class="alert" style="background:#f8d7da;color:#721c24;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('books.update', $book) }}">

        @csrf
        @method('PUT')

        <label>Book Title</label>

        <input
            type="text"
            name="title"
            value="{{ old('title', $book->title) }}"
            required
        >

        <label>Author</label>

        <input
            type="text"
            name="author"
            value="{{ old('author', $book->author) }}"
            required
        >

        <label>Category</label>

        <input
            type="text"
            name="category"
            value="{{ old('category', $book->category) }}"
        >

        <label>ISBN</label>

        <input
            type="text"
            name="isbn"
            value="{{ old('isbn', $book->isbn) }}"
        >

        <label>Quantity</label>

        <input
            type="number"
            name="quantity"
            value="{{ old('quantity', $book->quantity) }}"
            min="1"
            required
        >

        <button class="btn">
            Update Book
        </button>

        <a href="{{ route('books.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection