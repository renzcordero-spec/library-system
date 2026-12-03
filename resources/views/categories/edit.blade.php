@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')

<div class="page-header">
    <div>
        <h1>Edit Category</h1>
        <p class="muted">
            Update the category name and description.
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


    <form
        method="POST"
        action="{{ route('categories.update', $category) }}"
    >

        @csrf
        @method('PUT')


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
                value="{{ old('name', $category->name) }}"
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
                Category names must be unique.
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
                maxlength="1000"
                placeholder="Describe what types of books belong to this category..."
                class="@error('description') input-error @enderror"
            >{{ old('description', $category->description) }}</textarea>

            @error('description')
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror

        </div>


        {{-- CATEGORY INFORMATION --}}
        <div class="category-info">

            <div>
                <span>Category</span>
                <strong>{{ $category->name }}</strong>
            </div>

            <div>
                <span>Books in Category</span>
                <strong>{{ $category->books()->count() }}</strong>
            </div>

        </div>


        {{-- ACTION BUTTONS --}}
        <div class="form-actions">

            <button
                type="submit"
                class="btn btn-success"
            >
                ✓ Update Category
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