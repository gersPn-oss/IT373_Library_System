@extends('layouts.app')
@section('title', 'Explore books')
@section('eyebrow', 'The collection')
@section('content')
    <div class="page-heading catalog-heading">
        <div>
            <p class="eyebrow">A world between the covers</p>
            <h1 class="page-title">Explore the shelves</h1>
            <p class="page-description">Find a familiar favorite or follow a new curiosity.</p>
        </div>
        @auth
            @if (auth()->user()->isAdmin())
                <a class="button button-primary" href="{{ route('books.create') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
                    Add a title
                </a>
            @endif
        @endauth
    </div>

    <form method="GET" action="{{ route('books.index') }}" class="catalog-toolbar">
        <label class="field-label search-field">
            Search the collection
            <span class="search-control-wrap">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                <input class="field-control" type="search" name="search" value="{{ request('search') }}"
                    placeholder="Title, author, category, or ISBN" maxlength="100">
            </span>
        </label>

        <label class="field-label">
            Category
            <select class="field-control" name="category_id">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="field-label">
            Availability
            <select class="field-control" name="availability">
                <option value="">All books</option>
                <option value="available" @selected(request('availability') === 'available')>Available</option>
                <option value="unavailable" @selected(request('availability') === 'unavailable')>Unavailable</option>
            </select>
        </label>

        <label class="field-label">
            Sort by
            <select class="field-control" name="sort">
                <option value="newest" @selected(request('sort', 'newest') === 'newest')>Recently added</option>
                <option value="title" @selected(request('sort') === 'title')>Title A–Z</option>
                <option value="most_borrowed" @selected(request('sort') === 'most_borrowed')>Most borrowed</option>
            </select>
        </label>

        <button class="button button-primary" type="submit">Find books</button>
    </form>

    <div class="catalog-summary">
        <span>{{ number_format($books->total()) }} {{ \Illuminate\Support\Str::plural('title', $books->total()) }} in this view</span>
        <div class="view-switch" role="group" aria-label="Catalog layout">
            <button type="button" data-catalog-view="grid" aria-label="Grid view" aria-pressed="true">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/></svg>
            </button>
            <button type="button" data-catalog-view="list" aria-label="List view" aria-pressed="false">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r=".7"/><circle cx="4.5" cy="12" r=".7"/><circle cx="4.5" cy="18" r=".7"/></svg>
            </button>
        </div>
    </div>

    @if ($books->isEmpty())
        <div class="empty-catalog">
            <p class="eyebrow">Nothing on this shelf</p>
            <h2 class="page-title">No books match those filters</h2>
            <p>Try a different title, author, category, or availability.</p>
            <a class="button button-outline" href="{{ route('books.index') }}">Clear filters</a>
        </div>
    @else
        <div class="book-grid" data-book-grid>
            @foreach ($books as $book)
                <article class="catalog-card">
                    <a class="catalog-cover-link" href="{{ route('books.show', $book) }}" aria-label="View {{ $book->title }}">
                        @if ($book->coverUrl())
                            <img class="catalog-cover" src="{{ $book->coverUrl() }}" alt="Cover of {{ $book->title }}" data-cover-image>
                            <span class="placeholder-cover cover-{{ (($loop->index % 5) + 1) }}" hidden>
                                <span>{{ $book->category?->name ?? 'The Reading Room' }}</span>
                                <strong>{{ $book->title }}</strong>
                                <small>{{ $book->author }}</small>
                            </span>
                        @else
                            <span class="placeholder-cover cover-{{ (($loop->index % 5) + 1) }}">
                                <span>{{ $book->category?->name ?? 'The Reading Room' }}</span>
                                <strong>{{ $book->title }}</strong>
                                <small>{{ $book->author }}</small>
                            </span>
                        @endif
                    </a>

                    <div class="catalog-card-content">
                        <span class="catalog-category">{{ $book->category?->name ?? 'Uncategorized' }}</span>
                        <h2 class="catalog-title"><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h2>
                        <p class="catalog-author">by {{ $book->author }}{{ $book->year ? ' · ' . $book->year : '' }}</p>
                        @if ($book->shelf_location)
                            <p class="catalog-author">Shelf {{ $book->shelf_location }}</p>
                        @endif
                        <span class="status-pill status-condition">Condition · {{ ucfirst($book->condition) }}</span>
                        <div class="catalog-card-bottom">
                            <span class="availability {{ $book->available_copies > 0 ? 'is-available' : 'is-unavailable' }}">
                                {{ $book->available_copies > 0 ? $book->available_copies . ' available' : 'Currently unavailable' }}
                            </span>
                            <a class="card-arrow" href="{{ route('books.show', $book) }}" aria-label="View book details">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </a>
                        </div>
                        <button class="text-link preview-trigger" type="button" data-book-preview
                            data-title="{{ $book->title }}"
                            data-author="{{ $book->author }}"
                            data-description="{{ $book->description }}"
                            data-meta="{{ $book->category?->name ?? 'Uncategorized' }} · {{ $book->year ?? 'Year not listed' }} · {{ $book->available_copies }} of {{ $book->total_copies }} copies available"
                            data-url="{{ route('books.show', $book) }}">
                            Quick preview
                        </button>
                        @auth
                            @if (auth()->user()->isAdmin())
                                <a class="text-link" href="{{ route('books.edit', $book) }}">Edit title</a>
                                <form method="POST" action="{{ route('books.destroy', $book) }}"
                                    data-confirm="Remove {{ $book->title }} from the catalog?" data-loading-state>
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-link delete-link" type="submit">Remove title</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <div class="pagination-wrap">{{ $books->links('pagination::bootstrap-4') }}</div>

    <dialog class="preview-dialog" data-preview-dialog aria-labelledby="preview-title">
        <div class="preview-dialog-head">
            <span class="eyebrow">Quick preview</span>
            <button class="icon-button" type="button" data-preview-close aria-label="Close preview">×</button>
        </div>
        <h2 class="page-title" id="preview-title" data-preview-title></h2>
        <p class="detail-author" data-preview-author></p>
        <p class="preview-meta" data-preview-meta></p>
        <p data-preview-description></p>
        <a class="button button-primary" href="#" data-preview-full-link>Open book details</a>
    </dialog>
@endsection
