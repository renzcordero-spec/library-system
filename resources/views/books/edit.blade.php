@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')

<div class="page-header">
    <div>
        <h1>Edit Book</h1>
        <p class="muted">
            Update the book information and inventory quantity.
        </p>
    </div>

    <a href="{{ route('books.index') }}" class="btn btn-secondary">
        ← Back to Books
    </a>
</div>


<div class="card">

    {{-- VALIDATION SUMMARY --}}
    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Please fix the following errors:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form method="POST" action="{{ route('books.update', $book) }}">

        @csrf
        @method('PUT')

        <div class="form-grid">

            {{-- TITLE --}}
            <div class="form-group">
                <label for="title">
                    Book Title <span class="required">*</span>
                </label>

                <input
                    id="title"
                    type="text"
                    name="title"
                    value="{{ old('title', $book->title) }}"
                    placeholder="Enter book title"
                    class="@error('title') input-error @enderror"
                    required
                    autofocus
                >

                @error('title')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror
            </div>


            {{-- AUTHOR --}}
            <div class="form-group">
                <label for="author">
                    Author <span class="required">*</span>
                </label>

                <input
                    id="author"
                    type="text"
                    name="author"
                    value="{{ old('author', $book->author) }}"
                    placeholder="Enter author name"
                    class="@error('author') input-error @enderror"
                    required
                >

                @error('author')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror
            </div>


            {{-- CATEGORY --}}
            <div class="form-group">
                <label for="category_id">
                    Category <span class="required">*</span>
                </label>

                <select
                    id="category_id"
                    name="category_id"
                    class="@error('category_id') input-error @enderror"
                    required
                >
                    <option value="">
                        Select category
                    </option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(
                                old('category_id', $book->category_id)
                                == $category->id
                            )
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror
            </div>


            {{-- ISBN --}}
            <div class="form-group">
                <label for="isbn">
                    ISBN
                </label>

                <input
                    id="isbn"
                    type="text"
                    name="isbn"
                    value="{{ old('isbn', $book->isbn) }}"
                    placeholder="e.g. 978-0132350884"
                    class="@error('isbn') input-error @enderror"
                >

                @error('isbn')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror
            </div>


            {{-- PUBLISHER --}}
            <div class="form-group">
                <label for="publisher">
                    Publisher
                </label>

                <input
                    id="publisher"
                    type="text"
                    name="publisher"
                    value="{{ old('publisher', $book->publisher) }}"
                    placeholder="Enter publisher"
                    class="@error('publisher') input-error @enderror"
                >

                @error('publisher')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror
            </div>


            {{-- PUBLICATION YEAR --}}
            <div class="form-group">
                <label for="publication_year">
                    Publication Year
                </label>

                <input
                    id="publication_year"
                    type="number"
                    name="publication_year"
                    value="{{ old('publication_year', $book->publication_year) }}"
                    min="1000"
                    max="{{ date('Y') }}"
                    placeholder="{{ date('Y') }}"
                    class="@error('publication_year') input-error @enderror"
                >

                @error('publication_year')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror
            </div>


            {{-- QUANTITY --}}
            <div class="form-group">
                <label for="quantity">
                    Quantity <span class="required">*</span>
                </label>

                <input
                    id="quantity"
                    type="number"
                    name="quantity"
                    value="{{ old('quantity', $book->quantity) }}"
                    min="1"
                    max="10000"
                    class="@error('quantity') input-error @enderror"
                    required
                >

                @error('quantity')
                    <small class="field-error">
                        {{ $message }}
                    </small>
                @enderror

                <small class="form-help">
                    Currently available: {{ $book->available }}
                    of {{ $book->quantity }} copies
                </small>
            </div>

        </div>


        {{-- BOOK INVENTORY INFORMATION --}}
        <div class="inventory-info">

            <div>
                <span>Total Copies</span>
                <strong>{{ $book->quantity }}</strong>
            </div>

            <div>
                <span>Available</span>
                <strong>{{ $book->available }}</strong>
            </div>

            <div>
                <span>Currently Borrowed</span>
                <strong>
                    {{ max(0, $book->quantity - $book->available) }}
                </strong>
            </div>

        </div>


        {{-- ACTIONS --}}
        <div class="form-actions">

            <button
                type="submit"
                class="btn btn-success"
            >
                ✓ Update Book
            </button>

            <a
                href="{{ route('books.index') }}"
                class="btn btn-secondary"
            >
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection