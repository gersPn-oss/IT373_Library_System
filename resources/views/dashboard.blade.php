@extends('layouts.app')
@section('title', 'Overview')
@section('eyebrow', 'Overview')
@section('content')
    <section class="dashboard-hero">
        <div class="hero-copy">
            <p class="eyebrow">{{ now()->format('l, F j') }}</p>
            <h1 class="hero-title">
                @auth
                    Welcome back, {{ auth()->user()->name }}.
                @else
                    A quieter place to find your next story.
                @endauth
            </h1>
            <p>Settle in, explore something new, and let a good book take you somewhere unexpected.</p>
            <div class="hero-actions">
                <a class="button hero-secondary" href="{{ route('surprise-me') }}">
                    Surprise me
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z"/><path d="m19 15 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z"/></svg>
                </a>
                <a class="button hero-button" href="{{ route('books.index') }}">
                    Explore the shelves
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
                @guest
                    <a class="button hero-secondary" href="{{ route('register') }}">Become a member</a>
                @endguest
                @auth
                    @if (auth()->user()->isAdmin())
                        <a class="button hero-secondary" href="{{ route('books.create') }}">Add a new title</a>
                    @endif
                @endauth
            </div>
        </div>
        <div class="hero-art" aria-hidden="true">
            <span class="hero-orbit"></span>
            <div class="hero-book">
                <small>A good story</small>
                <strong>is always<br>in season</strong>
            </div>
        </div>
    </section>

    @if ($featuredBook)
        <section class="featured-book panel">
            <div class="featured-art">
                @if ($featuredBook->coverUrl())
                    <img src="{{ $featuredBook->coverUrl() }}" alt="Cover of {{ $featuredBook->title }}" data-cover-image>
                    <div class="featured-placeholder placeholder-cover cover-2" hidden>
                        <span>{{ $featuredBook->category?->name ?? 'Featured book' }}</span>
                        <strong>{{ $featuredBook->title }}</strong>
                        <small>{{ $featuredBook->author }}</small>
                    </div>
                @else
                    <div class="featured-placeholder placeholder-cover cover-2">
                        <span>{{ $featuredBook->category?->name ?? 'Featured book' }}</span>
                        <strong>{{ $featuredBook->title }}</strong>
                        <small>{{ $featuredBook->author }}</small>
                    </div>
                @endif
            </div>
            <div class="featured-copy">
                <p class="eyebrow">On the shelf today</p>
                <h2>{{ $featuredBook->title }}</h2>
                <p class="featured-author">by {{ $featuredBook->author }}</p>
                <p>{{ $featuredBook->description ?: 'A title from our collection, ready to be discovered.' }}</p>
                <div class="featured-meta">
                    <span class="meta-pill">{{ $featuredBook->category?->name ?? 'From the collection' }}</span>
                    <span class="availability {{ $featuredBook->available_copies > 0 ? 'is-available' : 'is-unavailable' }}">
                        {{ $featuredBook->available_copies }} available
                    </span>
                </div>
                <a class="button button-primary" href="{{ route('books.show', $featuredBook) }}">Discover this book</a>
            </div>
        </section>
    @endif

    <section class="stats-grid" aria-label="Library statistics">
        <article class="stat-card">
            <div class="stat-top">
                <span>Titles in the collection</span>
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4.5h11.5A2.5 2.5 0 0 1 19 7v13H7a2 2 0 0 1-2-2V4.5Z"/><path d="M5 17a3 3 0 0 1 3-3h11M9 8h6"/></svg>
                </span>
            </div>
            <strong class="stat-value">{{ number_format($stats['titles']) }}</strong>
            <span class="stat-note">Distinct books in our catalog</span>
        </article>
        <article class="stat-card">
            <div class="stat-top">
                <span>Copies available</span>
                <span class="stat-icon warm">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5h16M6.5 4h11A2.5 2.5 0 0 1 20 6.5v11a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 17.5v-11A2.5 2.5 0 0 1 6.5 4Z"/><path d="m8 13 2.5 2.5L16 10"/></svg>
                </span>
            </div>
            <strong class="stat-value">{{ number_format($stats['availableCopies']) }}</strong>
            <span class="stat-note">Ready to be discovered</span>
        </article>
        <article class="stat-card">
            <div class="stat-top">
                <span>Library members</span>
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 20v-1.5a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4V20"/><circle cx="9.5" cy="7" r="3.5"/><path d="M17 11a3.5 3.5 0 0 0 0-7m4 16v-1.5a4 4 0 0 0-3-3.87"/></svg>
                </span>
            </div>
            <strong class="stat-value">{{ number_format($stats['members']) }}</strong>
            <span class="stat-note">Registered library readers</span>
        </article>
        <article class="stat-card">
            <div class="stat-top">
                <span>Ways to wander</span>
                <span class="stat-icon warm">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5v-12Z"/><path d="M4 6h13m-9 4h7m-7 4h7"/></svg>
                </span>
            </div>
            <strong class="stat-value">{{ number_format($stats['categories']) }}</strong>
            <span class="stat-note">Curated book categories</span>
        </article>
    </section>

    <div class="dashboard-columns">
        <div class="dashboard-stack">
            <section class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>Fresh on the shelves</h2>
                        <p>The latest additions to the collection</p>
                    </div>
                    <a class="text-link" href="{{ route('books.index', ['sort' => 'newest']) }}">View all <span aria-hidden="true">→</span></a>
                </div>
                @if ($recentBooks->isNotEmpty())
                    <div class="book-strip">
                        @foreach ($recentBooks as $book)
                            <a class="mini-book" href="{{ route('books.show', $book) }}">
                                @if ($book->coverUrl())
                                    <img class="mini-book-cover" src="{{ $book->coverUrl() }}" alt="Cover of {{ $book->title }}" data-cover-image>
                                    <span class="mini-book-cover cover-{{ $loop->iteration }}" hidden>
                                        <span>{{ $book->category?->name ?? 'From the library' }}</span>
                                        <strong>{{ $book->title }}</strong>
                                    </span>
                                @else
                                    <span class="mini-book-cover cover-{{ $loop->iteration }}">
                                        <span>{{ $book->category?->name ?? 'From the library' }}</span>
                                        <strong>{{ $book->title }}</strong>
                                    </span>
                                @endif
                                <span class="mini-book-title">{{ $book->title }}</span>
                                <span class="mini-book-author">{{ $book->author }}</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">The shelves are waiting for their first books.</div>
                @endif
            </section>

            <section class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>Borrowing activity</h2>
                        <p>Checkout trends and return dates</p>
                    </div>
                    <span class="meta-pill">Coming soon</span>
                </div>
                <div class="borrowing-empty">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    <div>
                        <strong>Transactions aren’t tracked yet</strong>
                        <p>Borrowing totals, due dates, and reading activity will appear here when the checkout system is added.</p>
                    </div>
                </div>
            </section>
        </div>

        <div class="dashboard-stack">
            <section class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>Explore by category</h2>
                        <p>Titles currently filed in each section</p>
                    </div>
                </div>
                @if ($categoryStats->isNotEmpty())
                    <div class="category-list">
                        @foreach ($categoryStats as $category)
                            <a class="category-row category-chart-link" href="{{ route('books.index', ['category_id' => $category->id]) }}">
                                <div class="category-meta">
                                    <strong>{{ $category->name }}</strong>
                                    <span>{{ number_format($category->books_count) }}</span>
                                </div>
                                <div class="category-track">
                                    <div class="category-fill" style="width: {{ ($category->books_count / $largestCategoryCount) * 100 }}%"></div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">Categories will appear here once they’re added.</div>
                @endif
            </section>

            <section class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>Trending titles</h2>
                        <p>Ranked from recorded checkout counts</p>
                    </div>
                </div>
                @if ($trendingBooks->isNotEmpty())
                    <div class="category-list">
                        @foreach ($trendingBooks as $book)
                            <a class="category-meta" href="{{ route('books.show', $book) }}">
                                <strong>{{ $book->title }}</strong>
                                <span>{{ number_format($book->borrow_count) }} checkouts</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">Trending titles will appear after checkout activity is recorded.</div>
                @endif
            </section>
        </div>
    </div>

    @auth
        <div class="dashboard-columns dashboard-lower">
            <section class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>Your reading challenge</h2>
                        <p>{{ $completedBooks }} of {{ $readingChallenge->goal }} books finished this year</p>
                    </div>
                    <span class="streak-chip">{{ $readingStreak }}-day streak</span>
                </div>
                <div class="challenge-track">
                    <div class="category-fill" style="width: {{ min(100, ($completedBooks / max(1, $readingChallenge->goal)) * 100) }}%"></div>
                </div>
                <a class="text-link" href="{{ route('reading.index') }}">View reading journey →</a>
            </section>
            <section class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>Recently viewed</h2>
                        <p>Your private browsing history</p>
                    </div>
                    <a class="text-link" href="{{ route('reading.index') }}">See all →</a>
                </div>
                @if ($recentlyViewed->isNotEmpty())
                    <div class="recent-view-list">
                        @foreach ($recentlyViewed as $book)
                            <a href="{{ route('books.show', $book) }}">
                                <span>{{ $book->title }}</span>
                                <small>{{ $book->author }}</small>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">Books you view will appear here, just for you.</div>
                @endif
            </section>
        </div>
    @endauth

    <div class="dashboard-columns dashboard-lower">
        <section class="panel">
            <div class="panel-heading">
                <div>
                    <h2>Library noticeboard</h2>
                    <p>Announcements and upcoming events</p>
                </div>
                @auth
                    @if (auth()->user()->isAdmin())
                        <a class="text-link" href="{{ route('announcements.create') }}">Post an update →</a>
                    @endif
                @endauth
            </div>
            @if ($announcements->isNotEmpty())
                <div class="announcement-list">
                    @foreach ($announcements as $announcement)
                        <article class="announcement-item">
                            <span class="announcement-date">{{ $announcement->event_at?->format('M j') ?? $announcement->published_at?->format('M j') }}</span>
                            <div>
                                <strong>{{ $announcement->title }}</strong>
                                <p>{{ \Illuminate\Support\Str::limit($announcement->body, 170) }}</p>
                                @if ($announcement->event_at)
                                    <small>Event · {{ $announcement->event_at->format('M j, Y · g:i A') }}</small>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state">There are no current announcements.</div>
            @endif
        </section>
        <section class="panel daily-quote">
            <p class="eyebrow">A note for today</p>
            <blockquote>“{{ $dailyQuote }}”</blockquote>
            <span>— The Reading Room</span>
        </section>
    </div>
@endsection
