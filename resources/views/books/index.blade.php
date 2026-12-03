@extends('layouts.app')

@section('title', 'Books')

@section('content')

<div class="page-header">
    <div>
        <h1>Books</h1>
        <p class="muted">
            Manage your library's books and available copies.
        </p>
    </div>

    <a href="{{ route('books.create') }}" class="btn btn-success">
        + Add Book
    </a>
</div>


{{-- SUCCESS MESSAGE --}}
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


{{-- ERROR MESSAGE --}}
@if (session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif


<div class="card">

    {{-- SEARCH --}}
    <div class="books-toolbar">

        <form
            method="GET"
            action="{{ route('books.index') }}"
            class="search-form"
        >
            <div class="search-input-wrap">
                <span class="search-icon">⌕</span>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search title, author, ISBN or category..."
                >
            </div>

            <button type="submit" class="btn">
                Search
            </button>

            @if (request('search'))
                <a
                    href="{{ route('books.index') }}"
                    class="btn btn-secondary"
                >
                    Clear
                </a>
            @endif
        </form>

        <div class="record-count">
            {{ $books->total() }}
            {{ Str::plural('book', $books->total()) }}
        </div>

    </div>


    {{-- TABLE --}}
    <div class="table-wrap">

        <table class="data-table">

            <thead>
                <tr>
                    <th>Book</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>ISBN</th>
                    <th>Total</th>
                    <th>Available</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($books as $book)

                    <tr>

                        {{-- BOOK --}}
                        <td>
                            <div class="book-info">

                                <div class="book-icon">
                                    📖
                                </div>

                                <div>
                                    <strong>
                                        {{ $book->title }}
                                    </strong>

                                    @if ($book->publisher)
                                        <small>
                                            {{ $book->publisher }}

                                            @if ($book->publication_year)
                                                • {{ $book->publication_year }}
                                            @endif
                                        </small>
                                    @endif
                                </div>

                            </div>
                        </td>


                        {{-- AUTHOR --}}
                        <td>
                            {{ $book->author }}
                        </td>


                        {{-- CATEGORY --}}
                        <td>
                            <span class="category-badge">
                                {{ $book->categoryRelation?->name
                                    ?? $book->category
                                    ?? 'Uncategorized' }}
                            </span>
                        </td>


                        {{-- ISBN --}}
                        <td>
                            <span class="isbn">
                                {{ $book->isbn ?: '—' }}
                            </span>
                        </td>


                        {{-- TOTAL --}}
                        <td>
                            {{ $book->quantity }}
                        </td>


                        {{-- AVAILABLE --}}
                        <td>
                            <strong>
                                {{ $book->available }}
                            </strong>
                            / {{ $book->quantity }}
                        </td>


                        {{-- STATUS --}}
                        <td>

                            @if ($book->available <= 0)

                                <span class="status-badge status-unavailable">
                                    Unavailable
                                </span>

                            @elseif ($book->available <= 2)

                                <span class="status-badge status-low">
                                    Low Stock
                                </span>

                            @else

                                <span class="status-badge status-available">
                                    Available
                                </span>

                            @endif

                        </td>


                        {{-- ACTIONS --}}
                        <td>

                            <div class="table-actions">

                                <a
                                    href="{{ route('books.edit', $book) }}"
                                    class="btn btn-secondary btn-sm"
                                >
                                    Edit
                                </a>


                                <form
                                    method="POST"
                                    action="{{ route('books.destroy', $book) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this book?');"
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

                    <tr>
                        <td colspan="8">

                            <div class="empty-state">

                                <div class="empty-icon">
                                    📚
                                </div>

                                @if (request('search'))

                                    <h3>No books found</h3>

                                    <p>
                                        No books match
                                        "<strong>{{ request('search') }}</strong>".
                                    </p>

                                    <a
                                        href="{{ route('books.index') }}"
                                        class="btn btn-secondary"
                                    >
                                        Clear Search
                                    </a>

                                @else

                                    <h3>No books yet</h3>

                                    <p>
                                        Start building your library by adding
                                        your first book.
                                    </p>

                                    <a
                                        href="{{ route('books.create') }}"
                                        class="btn btn-success"
                                    >
                                        + Add First Book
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
    @if ($books->hasPages())

        <div class="pagination-wrapper">
            {{ $books->links() }}
        </div>

    @endif

</div>

@endsection