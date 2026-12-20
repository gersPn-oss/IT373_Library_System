<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ReadingActivity;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ReadingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $year = now()->year;
        $challenge = $user->readingChallenges()->firstOrCreate(
            ['year' => $year],
            ['goal' => 12],
        );
        $completedBooks = $user->readingActivities()
            ->whereBetween('activity_date', [now()->startOfYear()->toDateString(), now()->endOfYear()->toDateString()])
            ->where('completed', true)
            ->distinct('book_id')
            ->count('book_id');
        $recentViews = $user->bookViews()
            ->with('book.category')
            ->latest('viewed_at')
            ->take(8)
            ->get();
        $activityDates = $user->readingActivities()
            ->select('activity_date')
            ->distinct()
            ->orderByDesc('activity_date')
            ->limit(370)
            ->pluck('activity_date')
            ->map(static fn (string $date): string => CarbonImmutable::parse($date)->toDateString());
        $readingStreak = $this->calculateStreak($activityDates, CarbonImmutable::today());

        return view('reading.index', compact('challenge', 'completedBooks', 'recentViews', 'readingStreak', 'year'));
    }

    public function saveGoal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'goal' => ['required', 'integer', 'min:1', 'max:365'],
        ]);
        $request->user()->readingChallenges()->updateOrCreate(
            ['year' => now()->year],
            ['goal' => $validated['goal']],
        );

        return redirect()->route('reading.index')->with('success', 'Your reading goal has been updated.');
    }

    public function storeActivity(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'pages_read' => ['nullable', 'integer', 'min:0', 'max:2000'],
            'completed' => ['sometimes', 'boolean'],
        ]);
        $pagesRead = (int) ($validated['pages_read'] ?? 0);
        $completed = (bool) ($validated['completed'] ?? false);

        if ($pagesRead === 0 && ! $completed) {
            return back()->withErrors(['pages_read' => 'Record pages read or mark this book finished.']);
        }

        $activityDate = today()->toDateString();
        $activity = ReadingActivity::query()
            ->where('user_id', $request->user()->id)
            ->where('book_id', $book->id)
            ->whereDate('activity_date', $activityDate)
            ->first();

        if (! $activity) {
            $activity = new ReadingActivity([
                'user_id' => $request->user()->id,
                'book_id' => $book->id,
                'activity_date' => $activityDate,
            ]);
        }

        $activity->pages_read = min(2000, $activity->pages_read + $pagesRead);
        $activity->completed = $activity->completed || $completed;
        $activity->save();

        return back()->with('success', 'Your reading activity has been saved.');
    }

    /**
     * @param  Collection<int, string>  $activityDates
     */
    private function calculateStreak(Collection $activityDates, CarbonImmutable $today): int
    {
        $dates = $activityDates->flip();
        $currentDay = $dates->has($today->toDateString())
            ? $today
            : $today->subDay();

        if (! $dates->has($currentDay->toDateString())) {
            return 0;
        }

        $streak = 0;
        while ($dates->has($currentDay->toDateString())) {
            $streak++;
            $currentDay = $currentDay->subDay();
        }

        return $streak;
    }
}
