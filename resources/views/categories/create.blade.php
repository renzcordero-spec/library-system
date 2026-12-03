@extends('layouts.app')

@section('title', 'Add Category')

@section('content')

<div class="page-header">
    <div>
        <h1>Add Category</h1>
        <p class="muted">
            Create a new category to organize books in your library.
        </p>
    </div>

    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
        ← Back to Categories
    </a>
</div>


<div class="card category-form-card">

    {{-- VALIDATION ERRORS --}}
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


    <form method="POST" action="{{ route('categories.store') }}">

        @csrf

        {{-- CATEGORY NAME --}}
        <div class="form-group">

            <label for="name">
                Category Name
                <span class="required">*</span>
            </label>

            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="e.g. Science"
                maxlength="255"
                class="@error('name') input-error @enderror"
                required
                autofocus
            >

            @error('name')
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror

            <small class="form-help">
                Use a unique and descriptive category name.
            </small>

        </div>


        {{-- DESCRIPTION --}}
        <div class="form-group">

            <label for="description">
                Description
            </label>

            <textarea
                id="description"
                name="description"
                rows="5"
                placeholder="Describe what types of books belong to this category..."
                class="@error('description') input-error @enderror"
            >{{ old('description') }}</textarea>

            @error('description')
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror

        </div>


        {{-- ACTIONS --}}
        <div class="form-actions">

            <button
                type="submit"
                class="btn btn-success"
            >
                ✓ Save Category
            </button>

            <a
                href="{{ route('categories.index') }}"
                class="btn btn-secondary"
            >
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection