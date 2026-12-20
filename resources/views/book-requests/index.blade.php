@extends('layouts.app')
@section('title', $isAdmin ? 'Book suggestions' : 'Request a book')
@section('eyebrow', 'Book suggestions')
@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">{{ $isAdmin ? 'Reader suggestions' : 'Help us grow the shelves' }}</p>
            <h1 class="page-title">{{ $isAdmin ? 'Book suggestions' : 'Request a book' }}</h1>
            <p class="page-description">
                {{ $isAdmin ? 'Review requests from library members.' : 'Tell the library team which book you would love to see here.' }}
            </p>
        </div>
    </div>

    @unless ($isAdmin)
        <section class="form-panel request-form">
            <form method="POST" action="{{ route('book-requests.store') }}" data-loading-state>
                @csrf
                <label>Book title
                    <input type="text" name="title" value="{{ old('title') }}" maxlength="255" required>
                    @error('title')<small class="form-error">{{ $message }}</small>@enderror
                </label>
                <label>Author, if known
                    <input type="text" name="author" value="{{ old('author') }}" maxlength="255">
                    @error('author')<small class="form-error">{{ $message }}</small>@enderror
                </label>
                <label>Why should we add it?
                    <textarea name="reason" rows="3" maxlength="1000">{{ old('reason') }}</textarea>
                    @error('reason')<small class="form-error">{{ $message }}</small>@enderror
                </label>
                <button class="button button-primary" type="submit">Send suggestion</button>
            </form>
        </section>
    @endunless

    <section class="panel request-list-panel">
        <div class="panel-heading">
            <div>
                <h2>{{ $isAdmin ? 'All suggestions' : 'Your suggestions' }}</h2>
                <p>Status updates are saved to the library record</p>
            </div>
        </div>
        @if ($bookRequests->isEmpty())
            <div class="empty-state">There are no book suggestions here yet.</div>
        @else
            <div class="table-wrap">
                <table class="library-table">
                    <thead>
                        <tr>
                            <th>Suggested title</th>
                            @if ($isAdmin)<th>Reader</th>@endif
                            <th>Status</th>
                            <th>Submitted</th>
                            @if ($isAdmin)<th>Update</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookRequests as $bookRequest)
                            <tr>
                                <td>
                                    <strong>{{ $bookRequest->title }}</strong>
                                    <small>{{ $bookRequest->author ?: 'Author not listed' }}</small>
                                    @if ($bookRequest->reason)<small>{{ $bookRequest->reason }}</small>@endif
                                </td>
                                @if ($isAdmin)<td>{{ $bookRequest->user?->name ?? 'Former member' }}</td>@endif
                                <td><span class="status-pill status-{{ $bookRequest->status }}">{{ ucfirst($bookRequest->status) }}</span></td>
                                <td>{{ $bookRequest->created_at->format('M j, Y') }}</td>
                                @if ($isAdmin)
                                    <td>
                                        <form method="POST" action="{{ route('book-requests.update-status', $bookRequest) }}" class="inline-status-form" data-loading-state>
                                            @csrf
                                            @method('PATCH')
                                            <select class="field-control" name="status" aria-label="Update status for {{ $bookRequest->title }}">
                                                @foreach (['pending', 'approved', 'declined'] as $status)
                                                    <option value="{{ $status }}" @selected($bookRequest->status === $status)>{{ ucfirst($status) }}</option>
                                                @endforeach
                                            </select>
                                            <button class="button button-outline" type="submit">Save</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $bookRequests->links('pagination::bootstrap-4') }}</div>
        @endif
    </section>
@endsection
