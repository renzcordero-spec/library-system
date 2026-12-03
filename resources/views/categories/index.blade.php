@extends('layouts.app')

@section('title', 'Categories')

@section('content')

<div class="page-header">
    <div>
        <h1>Categories</h1>
        <p class="muted">
            Organize your library collection into categories.
        </p>
    </div>

    <a href="{{ route('categories.create') }}" class="btn btn-success">
        + Add Category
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
    <div class="categories-toolbar">

        <form
            method="GET"
            action="{{ route('categories.index') }}"
            class="search-form"
        >

            <div class="search-input-wrap">

                <span class="search-icon">⌕</span>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search category name or description..."
                >

            </div>

            <button type="submit" class="btn">
                Search
            </button>

            @if (request('search'))
                <a
                    href="{{ route('categories.index') }}"
                    class="btn btn-secondary"
                >
                    Clear
                </a>
            @endif

        </form>


        <div class="record-count">
            {{ $categories->total() }}
            {{ $categories->total() === 1 ? 'category' : 'categories' }}
        </div>

    </div>


    {{-- CATEGORY TABLE --}}
    <div class="table-wrap">

        <table class="data-table">

            <thead>
                <tr>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Books</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>


            <tbody>

                @forelse ($categories as $category)

                    <tr>

                        {{-- CATEGORY --}}
                        <td>

                            <div class="category-cell">

                                <div class="category-icon">
                                    📚
                                </div>

                                <div>
                                    <strong>
                                        {{ $category->name }}
                                    </strong>

                                    <small>
                                        Book Category
                                    </small>
                                </div>

                            </div>

                        </td>


                        {{-- DESCRIPTION --}}
                        <td>

                            @if ($category->description)

                                <span class="category-description">
                                    {{ Str::limit($category->description, 80) }}
                                </span>

                            @else

                                <span class="muted">
                                    No description
                                </span>

                            @endif

                        </td>


                        {{-- BOOK COUNT --}}
                        <td>

                            <span class="book-count-badge">

                                {{ $category->books_count }}

                                {{ $category->books_count === 1
                                    ? 'book'
                                    : 'books' }}

                            </span>

                        </td>


                        {{-- ACTIONS --}}
                        <td>

                            <div class="table-actions">

                                <a
                                    href="{{ route('categories.edit', $category) }}"
                                    class="btn btn-secondary btn-sm"
                                >
                                    Edit
                                </a>


                                <form
                                    method="POST"
                                    action="{{ route('categories.destroy', $category) }}"
                                    onsubmit="return confirm(
                                        'Are you sure you want to delete this category?'
                                    );"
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

                        <td colspan="4">

                            <div class="empty-state">

                                <div class="empty-icon">
                                    🗂️
                                </div>


                                @if (request('search'))

                                    <h3>No categories found</h3>

                                    <p>
                                        No categories match
                                        "<strong>{{ request('search') }}</strong>".
                                    </p>

                                    <a
                                        href="{{ route('categories.index') }}"
                                        class="btn btn-secondary"
                                    >
                                        Clear Search
                                    </a>

                                @else

                                    <h3>No categories yet</h3>

                                    <p>
                                        Create categories to organize
                                        your library books.
                                    </p>

                                    <a
                                        href="{{ route('categories.create') }}"
                                        class="btn btn-success"
                                    >
                                        + Add First Category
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
    @if ($categories->hasPages())

        <div class="pagination-wrapper">
            {{ $categories->links() }}
        </div>

    @endif

</div>

@endsection