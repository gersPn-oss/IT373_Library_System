<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'titles' => Book::count(),
            'availableCopies' => Book::sum('available_copies'),
            'members' => User::where('role', '!=', 'admin')->count(),
            'categories' => Category::count(),
        ];

        $recentBooks = Book::with('category')
            ->latest()
            ->take(4)
            ->get();

        $featuredBook = Book::with('category')
            ->where('available_copies', '>', 0)
            ->latest()
            ->first();

        $trendingBooks = Book::where('borrow_count', '>', 0)
            ->orderByDesc('borrow_count')
            ->orderBy('title')
            ->take(4)
            ->get();

        $categoryStats = Category::withCount('books')
            ->orderByDesc('books_count')
            ->orderBy('name')
            ->take(8)
            ->get();
        $largestCategoryCount = max(1, (int) $categoryStats->max('books_count'));
        $announcements = Announcement::published()
            ->orderByRaw('event_at is null')
            ->orderBy('event_at')
            ->latest('published_at')
            ->take(3)
            ->get();

        $readingChallenge = null;
        $completedBooks = 0;
        $readingStreak = 0;
        $recentlyViewed = collect();

        if (auth()->check()) {
            $user = auth()->user();
            $readingChallenge = $user->readingChallenges()->firstOrCreate(
                ['year' => now()->year],
                ['goal' => 12],
            );
            $completedBooks = $user->readingActivities()
                ->whereBetween('activity_date', [now()->startOfYear()->toDateString(), now()->endOfYear()->toDateString()])
                ->where('completed', true)
                ->distinct('book_id')
                ->count('book_id');
            $recentlyViewed = $user->bookViews()
                ->with('book.category')
                ->latest('viewed_at')
                ->take(4)
                ->get()
                ->pluck('book')
                ->filter();
            $activityDates = $user->readingActivities()
                ->select('activity_date')
                ->distinct()
                ->orderByDesc('activity_date')
                ->limit(370)
                ->pluck('activity_date')
                ->map(static fn (string $date): string => CarbonImmutable::parse($date)->toDateString())
                ->flip();
            $currentDay = $activityDates->has(today()->toDateString())
                ? CarbonImmutable::today()
                : CarbonImmutable::today()->subDay();

            while ($activityDates->has($currentDay->toDateString())) {
                $readingStreak++;
                $currentDay = $currentDay->subDay();
            }
        }

        $quotes = [
            'A good book makes the quiet hours feel full.',
            'Every shelf is a map to somewhere new.',
            'A page a day is still a journey.',
            'Curiosity is a door; reading turns the handle.',
            'The best journeys leave room for one more chapter.',
        ];
        $dailyQuote = $quotes[now()->dayOfYear % count($quotes)];

        return view('dashboard', compact(
            'stats',
            'recentBooks',
            'featuredBook',
            'trendingBooks',
            'categoryStats',
            'largestCategoryCount',
            'announcements',
            'readingChallenge',
            'completedBooks',
            'readingStreak',
            'recentlyViewed',
            'dailyQuote',
        ));
    }
}
