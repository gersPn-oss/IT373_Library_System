@extends('layouts.app')
@section('title', 'My reading')
@section('eyebrow', 'Reading journey')
@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Your reading journey</p>
            <h1 class="page-title">A little progress, every day.</h1>
            <p class="page-description">Books you’ve explored, finished, and made time for.</p>
        </div>
    </div>

    <div class="reading-overview">
        <section class="panel challenge-panel">
            <div class="panel-heading">
                <div>
                    <p class="eyebrow">{{ $year }} reading challenge</p>
                    <h2>{{ $completedBooks }} of {{ $challenge->goal }} books finished</h2>
                </div>
                <span class="stat-icon warm" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 3 14.8 9l6.2.7-4.6 4.2 1.3 6.1L12 17l-5.7 3 1.3-6.1L3 9.7 9.2 9 12 3Z"/></svg>
                </span>
            </div>
            <div class="challenge-track">
                <div class="category-fill" style="width: {{ min(100, ($completedBooks / max(1, $challenge->goal)) * 100) }}%"></div>
            </div>
            <p class="page-description">{{ min(100, (int) round(($completedBooks / max(1, $challenge->goal)) * 100)) }}% of your annual goal</p>
            <form class="goal-form" method="POST" action="{{ route('reading-challenge.update') }}" data-loading-state>
                @csrf
                @method('PUT')
                <label class="field-label">Set your goal
                    <input class="field-control" type="number" name="goal" value="{{ old('goal', $challenge->goal) }}" min="1" max="365" required>
                </label>
                <button class="button button-primary" type="submit">Save goal</button>
            </form>
        </section>

        <section class="panel streak-panel">
            <p class="eyebrow">Your reading streak</p>
            <strong class="streak-value">{{ $readingStreak }} <span>{{ \Illuminate\Support\Str::plural('day', $readingStreak) }}</span></strong>
            <p class="page-description">Consecutive days with a reading log. Read a little today to keep it going.</p>
            <a class="text-link" href="{{ route('books.index') }}">Find something to read →</a>
        </section>
    </div>

    <section class="panel reading-history">
        <div class="panel-heading">
            <div>
                <h2>Recently viewed</h2>
                <p>Pick up where your curiosity last took you</p>
            </div>
            <a class="text-link" href="{{ route('books.index') }}">Browse all books →</a>
        </div>
        @if ($recentViews->isNotEmpty())
            <div class="book-strip">
                @foreach ($recentViews as $view)
                    @if ($view->book)
                        <a class="mini-book" href="{{ route('books.show', $view->book) }}">
                            @if ($view->book->coverUrl())
                                <img class="mini-book-cover" src="{{ $view->book->coverUrl() }}" alt="Cover of {{ $view->book->title }}" data-cover-image>
                                <span class="mini-book-cover cover-{{ $loop->iteration }}" hidden>
                                    <span>{{ $view->book->category?->name ?? 'From the library' }}</span>
                                    <strong>{{ $view->book->title }}</strong>
                                </span>
                            @else
                                <span class="mini-book-cover cover-{{ $loop->iteration }}">
                                    <span>{{ $view->book->category?->name ?? 'From the library' }}</span>
                                    <strong>{{ $view->book->title }}</strong>
                                </span>
                            @endif
                            <span class="mini-book-title">{{ $view->book->title }}</span>
                            <span class="mini-book-author">{{ $view->viewed_at->diffForHumans() }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
        @else
            <div class="empty-state">Books you open will appear here, just for you.</div>
        @endif
    </section>
@endsection
