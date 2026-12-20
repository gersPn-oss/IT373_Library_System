<?php

namespace App\Http\Controllers;

use App\Models\BookRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = BookRequest::with('user', 'reviewer')->latest();

        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        return view('book-requests.index', [
            'bookRequests' => $query->paginate(10),
            'isAdmin' => $request->user()->isAdmin(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $request->user()->bookRequests()->create($validated);

        return redirect()->route('book-requests.index')->with('success', 'Your book suggestion has been sent to the library team.');
    }

    public function updateStatus(Request $request, BookRequest $bookRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,declined'],
        ]);

        $bookRequest->update([
            'status' => $validated['status'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'The book suggestion status has been updated.');
    }
}
