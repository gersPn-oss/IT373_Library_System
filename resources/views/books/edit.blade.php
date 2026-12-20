@extends('layouts.app')
@section('title', 'Edit ' . $book->title)
@section('eyebrow', 'Catalog management')
@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Catalog management</p>
            <h1 class="page-title">Edit a title</h1>
            <p class="page-description">Update the details for {{ $book->title }}.</p>
        </div>
    </div>
    <section class="form-panel">
    <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data" data-loading-state>
        @csrf

        @if ($book->coverUrl())
            <img class="form-cover-preview" src="{{ $book->coverUrl() }}" alt="{{ $book->title }}" data-cover-image>
        @endif

        <label>New cover photo - leave it empty to keep this one
            <input type="file" name="cover" accept="image/*" data-cover-input>
        </label>
        <img class="form-cover-preview" data-cover-preview alt="Selected cover preview" hidden>
        @error('cover')
            <small class="form-error">{{ $message }}</small>
        @enderror


        @method('PUT')
        <label>Title
            <input type="text" name="title" value="{{ old('title', $book->title) }}"
                @error('title') aria-invalid="true" @enderror>
        </label>
        @error('title')
            <small class="form-error">{{ $message }}</small>
        @enderror
        <label>Author
            <input type="text" name="author" value="{{ old('author', $book->author) }}"
                @error('author') aria-invalid="true" @enderror>
        </label>
        @error('author')
            <small class="form-error">{{ $message }}</small>
        @enderror

        <label>ISBN
            <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" maxlength="32"
                @error('isbn') aria-invalid="true" @enderror>
        </label>
        @error('isbn')
            <small class="form-error">{{ $message }}</small>
        @enderror

        <label>Description
            <textarea name="description" rows="4" maxlength="4000"
                @error('description') aria-invalid="true" @enderror>{{ old('description', $book->description) }}</textarea>
        </label>
        @error('description')
            <small class="form-error">{{ $message }}</small>
        @enderror

        <label>Total copies
            <input type="number" name="total_copies" value="{{ old('total_copies', $book->total_copies) }}"
                min="1" max="10000" @error('total_copies') aria-invalid="true" @enderror>
        </label>
        @error('total_copies')
            <small class="form-error">{{ $message }}</small>
        @enderror

        <label>Available copies
            <input type="number" name="available_copies"
                value="{{ old('available_copies', $book->available_copies) }}" min="0" max="10000"
                @error('available_copies') aria-invalid="true" @enderror>
        </label>
        @error('available_copies')
            <small class="form-error">{{ $message }}</small>
        @enderror

        <label>Year
            <input type="text" name="year" value="{{ old('year', $book->year) }}"
                @error('year') aria-invalid="true" @enderror>
        </label>
        @error('year')
            <small class="form-error">{{ $message }}</small>
        @enderror

        <label>Category
            <select name="category_id">
                <option value="">-- Choose a category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', isset($book) ? $book->category_id : null) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>
        @error('category_id')
            <small class="form-error">{{ $message }}</small>
        @enderror

        <label>Shelf location
            <input type="text" name="shelf_location" value="{{ old('shelf_location', $book->shelf_location) }}"
                maxlength="32" placeholder="e.g. IT-A01" @error('shelf_location') aria-invalid="true" @enderror>
        </label>
        @error('shelf_location')
            <small class="form-error">{{ $message }}</small>
        @enderror

        <label>Book condition
            <select name="condition" @error('condition') aria-invalid="true" @enderror>
                @foreach (['new' => 'New', 'good' => 'Good', 'damaged' => 'Damaged', 'lost' => 'Lost'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('condition', $book->condition) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        @error('condition')
            <small class="form-error">{{ $message }}</small>
        @enderror


        <button class="button button-primary" type="submit">Save changes</button>
    </form>
    </section>
@endsection
