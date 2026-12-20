<!doctype html>
<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F8FAFC">
    <title>@yield('title', 'The Reading Room') · The Reading Room</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M5 7.5c4.4-1.6 8-.9 11 1.4v17c-3-2.3-6.6-3-11-1.4v-17Z" />
                        <path d="M27 7.5c-4.4-1.6-8-.9-11 1.4v17c3-2.3 6.6-3 11-1.4v-17Z" />
                        <path d="M9 12c2-.5 3.8-.2 5.2.6M9 16c2-.5 3.8-.2 5.2.6m8-4.6c-2-.5-3.8-.2-5.2.6m5.2 3.4c-2-.5-3.8-.2-5.2.6" />
                    </svg>
                </span>
                <span class="brand-copy">
                    <strong>The Reading Room</strong>
                    <small>COMMUNITY LIBRARY</small>
                </span>
            </a>

            <div class="sidebar-label">YOUR LIBRARY</div>
            <nav class="side-nav" aria-label="Main navigation">
                <a href="{{ route('dashboard') }}" class="side-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="5" rx="1.5"/><rect x="13.5" y="11.5" width="7" height="9" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
                    <span>Overview</span>
                </a>
                <a href="{{ route('books.index') }}" class="side-link {{ request()->routeIs('books.*') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4.5h11.5A2.5 2.5 0 0 1 19 7v13H7a2 2 0 0 1-2-2V4.5Z"/><path d="M5 17a3 3 0 0 1 3-3h11M9 8h6m-6 3h6"/></svg>
                    <span>Explore books</span>
                </a>
                @auth
                    <a href="{{ route('reading.index') }}" class="side-link {{ request()->routeIs('reading.*', 'reading-challenge.*') ? 'is-active' : '' }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4.5h11.5A2.5 2.5 0 0 1 19 7v13H7a2 2 0 0 1-2-2V4.5Z"/><path d="M9 8h6m-6 4h6m-6 4h3"/></svg>
                        <span>My reading</span>
                    </a>
                    <a href="{{ route('book-requests.index') }}" class="side-link {{ request()->routeIs('book-requests.*') ? 'is-active' : '' }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h14v16l-7-4-7 4V4Z"/><path d="M9 8h6m-6 4h6"/></svg>
                        <span>{{ auth()->user()->isAdmin() ? 'Book suggestions' : 'Request a book' }}</span>
                    </a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('books.create') }}" class="side-link {{ request()->routeIs('books.create') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
                            <span>Add a book</span>
                        </a>
                        <a href="{{ route('announcements.index') }}" class="side-link {{ request()->routeIs('announcements.*') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 13V8a2 2 0 0 1 2-2h1l9-3v16l-9-3H6a2 2 0 0 1-2-2v-1Zm3 0 1.5 6H12l-2-5"/></svg>
                            <span>Announcements</span>
                        </a>
                    @endif
                @endauth
            </nav>

            <div class="sidebar-note">
                <div class="sidebar-note-icon" aria-hidden="true">✦</div>
                <strong>A little more reading</strong>
                <p>Find your next favorite in the shelves.</p>
                <a href="{{ route('books.index') }}">Browse the collection <span aria-hidden="true">→</span></a>
            </div>

            <div class="sidebar-bottom">
                <button class="theme-toggle side-link" type="button" data-theme-toggle aria-label="Switch color theme">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2.5v2m0 15v2m9.5-9.5h-2m-15 0h-2m16.2-6.7-1.4 1.4m-10.6 10.6-1.4 1.4m13.4 0-1.4-1.4M6.7 6.7 5.3 5.3"/></svg>
                    <span data-theme-label>Appearance</span>
                </button>
                @auth
                    <div class="profile-row">
                        <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="profile-copy">
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ auth()->user()->isAdmin() ? 'Library administrator' : 'Library member' }}</small>
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="icon-button" type="submit" aria-label="Sign out" title="Sign out">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="guest-actions">
                        <a href="{{ route('login') }}" class="button button-outline">Sign in</a>
                        <a href="{{ route('register') }}" class="button button-primary">Join the library</a>
                    </div>
                @endauth
            </div>
        </aside>

        <div class="sidebar-scrim" data-sidebar-close></div>
        <main class="main-panel">
            <header class="topbar">
                <button class="icon-button mobile-menu-button" type="button" data-sidebar-toggle aria-label="Open navigation">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="breadcrumb">
                    <span>The Reading Room</span>
                    <span aria-hidden="true">/</span>
                    <strong>@yield('eyebrow', 'Welcome')</strong>
                </div>
                <div class="topbar-actions">
                    <form class="global-search" method="GET" action="{{ route('books.index') }}" role="search">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search library" aria-label="Search books, authors, or categories">
                    </form>
                    <span class="today-label">{{ now()->format('D, M j') }}</span>
                    @auth
                        <span class="avatar avatar-small">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    @else
                        <a class="topbar-signin" href="{{ route('login') }}">Sign in</a>
                    @endauth
                </div>
            </header>

            <div class="page-content">
                @if (session('success'))
                    <div role="status" class="flash-message flash-success" data-toast>
                        <span>{{ session('success') }}</span>
                        <button class="toast-close" type="button" data-toast-close aria-label="Dismiss message">×</button>
                    </div>
                @endif
                @if (session('error'))
                    <div role="alert" class="flash-message flash-error" data-toast>
                        <span>{{ session('error') }}</span>
                        <button class="toast-close" type="button" data-toast-close aria-label="Dismiss message">×</button>
                    </div>
                @endif
                @if ($errors->any())
                    <div role="alert" class="flash-message flash-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </div>
            <footer class="site-footer">
                <span>Made for curious minds.</span>
                <span>The Reading Room <span aria-hidden="true">·</span> <span>{{ now()->year }}</span></span>
            </footer>
        </main>
    </div>
</body>

</html>
