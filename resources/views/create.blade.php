@extends('layouts.app')

@section('content')

<div class="card">

    <h1>➕ Add Book</h1>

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

    <form method="POST" action="{{ route('books.store') }}">

        @csrf

        <label>Book Title</label>
        <input
            type="text"
            name="title"
            value="{{ old('title') }}"
            required
        >

        <label>Author</label>
        <input
            type="text"
            name="author"
            value="{{ old('author') }}"
            required
        >

        <label>Category</label>
        <input
            type="text"
            name="category"
            value="{{ old('category') }}"
        >

        <label>ISBN</label>
        <input
            type="text"
            name="isbn"
            value="{{ old('isbn') }}"
        >

        <label>Quantity</label>
        <input
            type="number"
            name="quantity"
            value="{{ old('quantity', 1) }}"
            min="1"
            required
        >

        <button class="btn btn-success">
            Save Book
        </button>

        <a href="{{ route('books.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection