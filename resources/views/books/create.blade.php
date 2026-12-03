@extends('layouts.app')

@section('title', 'Add Book')

@section('content')

<div class="page-header">
    <div>
        <h1>Add New Book</h1>

        <p class="muted">
            Add a new book to your library collection.
        </p>
    </div>

    <a href="{{ route('books.index') }}"
       class="btn btn-secondary">
        ← Back to Books
    </a>
</div>

<div class="card">

    {{-- VALIDATION SUMMARY --}}

    @if ($errors->any())

        <div class="alert alert-error">

            <strong>
                Please fix the following errors:
            </strong>

            <ul>
                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach
            </ul>

        </div>

    @endif


    <form method="POST"
          action="{{ route('books.store') }}">

        @csrf

        <div class="form-grid">

            {{-- TITLE --}}

            <div class="form-group">

                <label for="title">
                    Book Title
                    <span class="required">*</span>
                </label>

                <input
                    id="title"
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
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
                    Author
                    <span class="required">*</span>
                </label>

                <input
                    id="author"
                    type="text"
                    name="author"
                    value="{{ old('author') }}"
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
                    Category
                    <span class="required">*</span>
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
                            @selected(old('category_id') == $category->id)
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


            {{-- ISBN AND OPEN LIBRARY API --}}

            <div class="form-group">

                <label for="isbn">
                    ISBN
                </label>

                <input
                    id="isbn"
                    type="text"
                    name="isbn"
                    value="{{ old('isbn') }}"
                    placeholder="e.g. 9780132350884"
                    class="@error('isbn') input-error @enderror"
                    maxlength="30"
                >

                <button
                    type="button"
                    id="isbnLookup"
                    class="btn btn-secondary"
                    data-url="{{ route('books.lookup') }}"
                    style="margin-top: 8px;"
                >
                    🔍 Find Book by ISBN
                </button>

                <small
                    id="isbnMessage"
                    role="status"
                    aria-live="polite"
                    style="display: block; margin-top: 8px;"
                ></small>

                <small class="muted">
                    Powered by Open Library API
                </small>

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
                    value="{{ old('publisher') }}"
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
                    value="{{ old('publication_year') }}"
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
                    Quantity
                    <span class="required">*</span>
                </label>

                <input
                    id="quantity"
                    type="number"
                    name="quantity"
                    value="{{ old('quantity', 1) }}"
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

            </div>

        </div>


        {{-- FORM ACTIONS --}}

        <div class="form-actions">

            <button
                type="submit"
                class="btn btn-success"
            >
                ✓ Save Book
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


{{-- OPEN LIBRARY API JAVASCRIPT --}}

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const lookupButton =
        document.getElementById('isbnLookup');

    const isbnInput =
        document.getElementById('isbn');

    const message =
        document.getElementById('isbnMessage');


    function showMessage(text, color) {

        message.textContent = text;
        message.style.color = color;

    }


    lookupButton.addEventListener('click', async function () {

        const isbn = isbnInput.value
            .replace(/[\s-]/g, '')
            .toUpperCase();


        // Check empty ISBN

        if (!isbn) {

            showMessage(
                'Please enter an ISBN first.',
                '#dc2626'
            );

            isbnInput.focus();

            return;

        }


        // Validate ISBN format

        if (!/^(?:[0-9]{9}[0-9X]|[0-9]{13})$/.test(isbn)) {

            showMessage(
                'Please enter a valid ISBN-10 or ISBN-13 format.',
                '#dc2626'
            );

            return;

        }


        // Loading state

        lookupButton.disabled = true;
        lookupButton.textContent = 'Searching...';

        showMessage(
            'Searching Open Library...',
            '#2563eb'
        );


        const controller = new AbortController();

        const timeout = setTimeout(function () {

            controller.abort();

        }, 15000);


        try {

            const url = new URL(
                lookupButton.dataset.url,
                window.location.origin
            );

            url.searchParams.set('isbn', isbn);


            const response = await fetch(url, {

                method: 'GET',

                headers: {
                    'Accept': 'application/json'
                },

                signal: controller.signal

            });


            const data = await response.json();


            if (!response.ok) {

                throw new Error(
                    data.message ||
                    'Unable to retrieve book information.'
                );

            }


            // Prevent stale lookup results

            const currentIsbn = isbnInput.value
                .replace(/[\s-]/g, '')
                .toUpperCase();

            if (currentIsbn !== isbn) {

                showMessage(
                    'ISBN changed. Please search again.',
                    '#d97706'
                );

                return;

            }


            // Automatically fill book details

            if (data.title) {

                document.getElementById('title').value =
                    data.title;

            }


            if (data.author) {

                document.getElementById('author').value =
                    data.author;

            }


            if (data.publisher) {

                document.getElementById('publisher').value =
                    data.publisher;

            }


            if (data.publication_year) {

                document.getElementById('publication_year').value =
                    data.publication_year;

            }


            isbnInput.value = isbn;


            showMessage(
                '✓ Book found! Review the details before saving.',
                '#16a34a'
            );


        } catch (error) {

            if (error.name === 'AbortError') {

                showMessage(
                    'Request timed out. Please try again.',
                    '#dc2626'
                );

            } else {

                showMessage(
                    error.message ||
                    'Book lookup failed. Enter details manually.',
                    '#dc2626'
                );

            }

        } finally {

            clearTimeout(timeout);

            lookupButton.disabled = false;

            lookupButton.textContent =
                '🔍 Find Book by ISBN';

        }

    });

});

</script>

@endpush
