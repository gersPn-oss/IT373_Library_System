<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookRequest;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_seeder_adds_twenty_five_books_without_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('books', 25);
        $this->assertDatabaseCount('categories', 8);
        $this->assertDatabaseHas('books', [
            'isbn' => '9780132350884',
            'title' => 'Clean Code',
            'total_copies' => 3,
            'available_copies' => 3,
        ]);
        $this->assertDatabaseHas('books', [
            'isbn' => '9780735619678',
            'title' => 'Code Complete',
        ]);
    }

    public function test_student_book_request_is_saved_and_only_visible_to_its_owner(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $otherStudent = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)
            ->post(route('book-requests.store'), [
                'title' => 'A Requested Title',
                'author' => 'A Known Author',
                'reason' => 'Readers in our group asked for it.',
            ])
            ->assertRedirect(route('book-requests.index'));

        $request = BookRequest::query()->firstOrFail();
        $this->assertDatabaseHas('book_requests', [
            'id' => $request->id,
            'user_id' => $student->id,
            'status' => 'pending',
        ]);

        $this->actingAs($otherStudent)
            ->get(route('book-requests.index'))
            ->assertOk()
            ->assertDontSee('A Requested Title');

        $this->actingAs($student)
            ->get(route('book-requests.index'))
            ->assertOk()
            ->assertSee('A Requested Title');
    }

    public function test_admin_announcement_is_published_on_the_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('announcements.store'), [
                'title' => 'Library Reading Night',
                'body' => 'Join us for an evening of shared reading.',
                'event_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('announcements.index'));

        $this->assertDatabaseHas('announcements', [
            'title' => 'Library Reading Night',
            'user_id' => $admin->id,
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Library Reading Night')
            ->assertSee('shared reading');
    }

    public function test_reading_activity_updates_pages_completed_books_and_streak(): void
    {
        $this->travelTo(now()->startOfDay());
        $student = User::factory()->create(['role' => 'student']);
        $book = Book::factory()->create();

        $this->actingAs($student)
            ->post(route('reading-activities.store', $book), ['pages_read' => 15])
            ->assertRedirect();
        $this->post(route('reading-activities.store', $book), [
            'pages_read' => 0,
            'completed' => 1,
        ])->assertRedirect();

        $this->assertDatabaseCount('reading_activities', 1);
        $this->assertDatabaseHas('reading_activities', [
            'user_id' => $student->id,
            'book_id' => $book->id,
            'pages_read' => 15,
            'completed' => true,
        ]);

        $this->get(route('reading.index'))
            ->assertOk()
            ->assertSee('1 of 12 books finished')
            ->assertSeeText('1 day');
    }

    public function test_surprise_me_recommends_an_available_book(): void
    {
        $availableBook = Book::factory()->create(['available_copies' => 1]);
        Book::factory()->create(['available_copies' => 0]);

        $this->get(route('surprise-me'))
            ->assertRedirect(route('books.show', $availableBook));
    }

    public function test_surprise_me_explains_when_no_books_are_available(): void
    {
        Book::factory()->create(['available_copies' => 0]);

        $this->get(route('surprise-me'))
            ->assertRedirect(route('books.index'))
            ->assertSessionHas('error', 'There are no available books to recommend right now.');
    }

    public function test_book_views_are_saved_once_per_user_and_book(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $book = Book::factory()->create();

        $this->actingAs($student)->get(route('books.show', $book))->assertOk();
        $this->get(route('books.show', $book))->assertOk();

        $this->assertDatabaseCount('book_views', 1);
        $this->assertDatabaseHas('book_views', [
            'user_id' => $student->id,
            'book_id' => $book->id,
        ]);
    }
}
