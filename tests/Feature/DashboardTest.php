<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_statistics_and_books_from_the_database(): void
    {
        $category = Category::query()->create(['name' => 'Modern Fiction']);
        User::factory()->create(['role' => 'student']);
        User::factory()->create(['role' => 'student']);
        User::factory()->create(['role' => 'admin']);
        Book::factory()->create([
            'title' => 'A Garden of Stories',
            'category_id' => $category->id,
            'available_copies' => 3,
            'borrow_count' => 2,
        ]);
        Book::factory()->create([
            'title' => 'The Last Lantern',
            'category_id' => $category->id,
            'available_copies' => 0,
            'borrow_count' => 0,
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('stats', fn (array $stats): bool => $stats === [
                'titles' => 2,
                'availableCopies' => 3,
                'members' => 2,
                'categories' => 1,
            ])
            ->assertSee('A Garden of Stories')
            ->assertSee('Trending titles')
            ->assertSee('2 checkouts')
            ->assertSee('Modern Fiction');
    }

    public function test_book_details_show_related_titles_from_the_same_category(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'student']));

        $category = Category::query()->create(['name' => 'Poetry']);
        $book = Book::factory()->create([
            'title' => 'First Poems',
            'category_id' => $category->id,
        ]);
        Book::factory()->create([
            'title' => 'A Second Collection',
            'category_id' => $category->id,
        ]);
        Book::factory()->create([
            'title' => 'Another Shelf',
            'category_id' => null,
        ]);

        $this->get(route('books.show', $book))
            ->assertOk()
            ->assertSee('First Poems')
            ->assertSee('A Second Collection')
            ->assertDontSee('Another Shelf');
    }

    public function test_book_management_is_limited_to_admins(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('books.create'))
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('books.create'))
            ->assertOk();
    }

    public function test_self_registration_creates_a_student_account(): void
    {
        $this->post(route('register.store'), [
            'name' => 'New Reader',
            'email' => 'reader@example.test',
            'password' => 'library-password',
            'password_confirmation' => 'library-password',
        ])->assertRedirect(route('books.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'reader@example.test',
            'role' => 'student',
        ]);
    }
}
