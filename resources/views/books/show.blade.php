@extends('layouts.app')
@section('title', $book->title)
@section('eyebrow', 'Book details')
@section('content')
    <p class="eyebrow"><a href="{{ route('books.index') }}">← Back to the collection</a></p>

    <article class="book-detail">
        <div>
            @if ($book->coverUrl())
                <img class="book-detail-cover" src="{{ $book->coverUrl() }}" alt="Cover of {{ $book->title }}" data-cover-image>
                <div class="book-detail-cover placeholder-cover cover-{{ (($book->id % 5) + 1) }}" hidden>
                    <span>{{ $book->category?->name ?? 'The Reading Room' }}</span>
                    <strong>{{ $book->title }}</strong>
                    <small>{{ $book->author }}</small>
                </div>
            @else
                <div class="book-detail-cover placeholder-cover cover-{{ (($book->id % 5) + 1) }}">
                    <span>{{ $book->category?->name ?? 'The Reading Room' }}</span>
                    <strong>{{ $book->title }}</strong>
                    <small>{{ $book->author }}</small>
                </div>
            @endif
        </div>

        <div class="detail-copy">
            <p class="eyebrow">{{ $book->category?->name ?? 'From the collection' }}</p>
            <h1 class="detail-title">{{ $book->title }}</h1>
            <p class="detail-author">by {{ $book->author }}</p>

            <div class="detail-meta">
                @if ($book->year)
                    <span class="meta-pill">Published {{ $book->year }}</span>
                @endif
                @if ($book->isbn)
                    <span class="meta-pill">ISBN {{ $book->isbn }}</span>
                @endif
                <span class="meta-pill">{{ $book->available_copies }} of {{ $book->total_copies }} copies available</span>
                <span class="meta-pill">Condition: {{ ucfirst($book->condition) }}</span>
                @if ($book->shelf_location)
                    <span class="meta-pill">Shelf {{ $book->shelf_location }}</span>
                @endif
            </div>

            <hr class="detail-rule">
            <p class="detail-description">{{ $book->description ?: 'A title from our library collection.' }}</p>

            <div class="detail-actions">
                <a class="button button-outline" href="{{ route('books.index') }}">Continue exploring</a>
                @auth
                    @if (auth()->user()->isAdmin())
                        <a class="button button-primary" href="{{ route('books.edit', $book) }}">Edit book details</a>
                    @endif
                @endauth
            </div>

            @auth
                @if (!auth()->user()->isAdmin())
                    <form class="reading-log-form" method="POST" action="{{ route('reading-activities.store', $book) }}" data-loading-state>
                        @csrf
                        <h2>Log a reading session</h2>
                        <label class="field-label">Pages read today
                            <input class="field-control" type="number" name="pages_read" min="0" max="2000" value="0">
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="completed" value="1">
                            I finished this book
                        </label>
                        @error('pages_read')
                            <small class="form-error">{{ $message }}</small>
                        @enderror
                        <button class="button button-primary" type="submit">Save reading activity</button>
                    </form>
                @endif
            @endauth
        </div>
    </article>

    @if ($relatedBooks->isNotEmpty())
        <section class="panel" style="margin-top: 24px">
            <div class="panel-heading">
                <div>
                    <h2>More from {{ $book->category->name }}</h2>
                    <p>A few more titles you might enjoy</p>
                </div>
                <a class="text-link" href="{{ route('books.index', ['category_id' => $book->category_id]) }}">Explore category →</a>
            </div>
            <div class="book-strip">
                @foreach ($relatedBooks as $relatedBook)
                    <a class="mini-book" href="{{ route('books.show', $relatedBook) }}">
                        @if ($relatedBook->coverUrl())
                            <img class="mini-book-cover" src="{{ $relatedBook->coverUrl() }}" alt="Cover of {{ $relatedBook->title }}" data-cover-image>
                            <span class="mini-book-cover cover-{{ $loop->iteration }}" hidden>
                                <span>{{ $relatedBook->category?->name ?? 'From the library' }}</span>
                                <strong>{{ $relatedBook->title }}</strong>
                            </span>
                        @else
                            <span class="mini-book-cover cover-{{ $loop->iteration }}">
                                <span>{{ $relatedBook->category?->name ?? 'From the library' }}</span>
                                <strong>{{ $relatedBook->title }}</strong>
                            </span>
                        @endif
                        <span class="mini-book-title">{{ $relatedBook->title }}</span>
                        <span class="mini-book-author">{{ $relatedBook->author }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
