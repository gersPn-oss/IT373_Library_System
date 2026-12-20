@extends('layouts.app')
@section('title', 'Publish announcement')
@section('eyebrow', 'Library news')
@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Library news</p>
            <h1 class="page-title">Publish an announcement</h1>
            <p class="page-description">Share an update or let readers know about an upcoming event.</p>
        </div>
    </div>
    <section class="form-panel">
        <form method="POST" action="{{ route('announcements.store') }}" data-loading-state>
            @csrf
            <label>Title
                <input type="text" name="title" value="{{ old('title') }}" maxlength="255" required>
                @error('title')<small class="form-error">{{ $message }}</small>@enderror
            </label>
            <label>Announcement
                <textarea name="body" rows="6" maxlength="5000" required>{{ old('body') }}</textarea>
                @error('body')<small class="form-error">{{ $message }}</small>@enderror
            </label>
            <label>Event date and time (optional)
                <input type="datetime-local" name="event_at" value="{{ old('event_at') }}">
                @error('event_at')<small class="form-error">{{ $message }}</small>@enderror
            </label>
            <button class="button button-primary" type="submit">Publish now</button>
        </form>
    </section>
@endsection
