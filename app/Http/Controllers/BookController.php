<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\BookView;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:100',
            'category_id' => 'nullable|integer|exists:categories,id',
            'availability' => 'nullable|in:available,unavailable',
            'sort' => 'nullable|in:newest,title,most_borrowed',
        ]);
        $search = trim($filters['search'] ?? '');

        $query = Book::with('category')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $searchQuery) use ($search): void {
                    $searchQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%");
                    $searchQuery->orWhereHas('category', function (Builder $categoryQuery) use ($search): void {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->when(
                isset($filters['category_id']),
                fn (Builder $query): Builder => $query->where('category_id', $filters['category_id'])
            )
            ->when(
                ($filters['availability'] ?? null) === 'available',
                fn (Builder $query): Builder => $query->where('available_copies', '>', 0)
            )
            ->when(
                ($filters['availability'] ?? null) === 'unavailable',
                fn (Builder $query): Builder => $query->where('available_copies', '=', 0)
            );

        $query = match ($filters['sort'] ?? 'newest') {
            'title' => $query->orderBy('title')->orderBy('id'),
            'most_borrowed' => $query->orderByDesc('borrow_count')->orderBy('title'),
            default => $query->orderByDesc('created_at')->orderByDesc('id'),
        };

        $books = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'categories'));
    }

    public function surprise(): RedirectResponse
    {
        $book = Book::where('available_copies', '>', 0)->inRandomOrder()->first();

        if (! $book) {
            return redirect()->route('books.index')
                ->with('error', 'There are no available books to recommend right now.');
        }

        return redirect()->route('books.show', $book);
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        Book::create($data);

        // Book::create($request->validated());
        return redirect()->route('books.index')
            ->with('success', 'Book added.');
    }

    public function show(Book $book)
    {
        $book->load('category');
        if (auth()->check()) {
            BookView::updateOrCreate(
                ['user_id' => auth()->id(), 'book_id' => $book->id],
                ['viewed_at' => now()],
            );
        }

        $relatedBooks = $book->category
            ? Book::with('category')
                ->where('category_id', $book->category_id)
                ->where('id', '!=', $book->id)
                ->latest()
                ->take(4)
                ->get()
            : collect();

        return view('books.show', compact('book', 'relatedBooks'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);    // no new photo: keep the old one
        }
        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted.');
    }
}
