@extends('layouts.app')
@section('title', 'Announcements')
@section('eyebrow', 'Library news')
@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Library news</p>
            <h1 class="page-title">Announcements & events</h1>
            <p class="page-description">Share current news and upcoming library activities.</p>
        </div>
        <a class="button button-primary" href="{{ route('announcements.create') }}">Publish announcement</a>
    </div>

    <section class="announcement-list">
        @forelse ($announcements as $announcement)
            <article class="panel announcement-card">
                <div class="panel-heading">
                    <div>
                        <h2>{{ $announcement->title }}</h2>
                        <p>Published {{ $announcement->published_at?->format('M j, Y') }}</p>
                    </div>
                    @if ($announcement->event_at)
                        <span class="meta-pill">{{ $announcement->event_at->format('M j · g:i A') }}</span>
                    @endif
                </div>
                <p class="announcement-body">{{ $announcement->body }}</p>
                <form method="POST" action="{{ route('announcements.destroy', $announcement) }}"
                    data-confirm="Remove this announcement?" data-loading-state>
                    @csrf
                    @method('DELETE')
                    <button class="button button-outline" type="submit">Remove</button>
                </form>
            </article>
        @empty
            <div class="empty-catalog">
                <p class="eyebrow">No announcements yet</p>
                <h2 class="page-title">The noticeboard is clear</h2>
                <p>Publish an update or add an upcoming event for library members.</p>
            </div>
        @endforelse
    </section>
    <div class="pagination-wrap">{{ $announcements->links('pagination::bootstrap-4') }}</div>
@endsection
