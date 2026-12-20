<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookCatalogSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_matches_title_author_and_isbn(): void
    {
        $this->actingAs(User::factory()->create());
        Book::factory()->create(['title' => 'The Hidden Garden', 'isbn' => 'ISBN-GARDEN']);
        Book::factory()->create(['title' => 'Quiet Pages', 'author' => 'Mina Reader']);
        Book::factory()->create(['title' => 'Blue Horizon', 'isbn' => 'ISBN-HORIZON']);

        $this->get(route('books.index', ['search' => 'Hidden']))
            ->assertOk()
            ->assertSee('The Hidden Garden')
            ->assertDontSee('Quiet Pages');

        $this->get(route('books.index', ['search' => 'Mina Reader']))
            ->assertOk()
            ->assertSee('Quiet Pages')
            ->assertDontSee('Blue Horizon');

        $this->get(route('books.index', ['search' => 'ISBN-HORIZON']))
            ->assertOk()
            ->assertSee('Blue Horizon')
            ->assertDontSee('The Hidden Garden');
    }

    public function test_category_availability_and_sort_filters_are_applied(): void
    {
        $this->actingAs(User::factory()->create());
        $category = Category::factory()->create(['name' => 'Reference']);

        Book::factory()->create([
            'title' => 'Zebra Guide',
            'category_id' => $category->id,
            'available_copies' => 3,
            'borrow_count' => 1,
        ]);
        Book::factory()->create([
            'title' => 'Alpha Manual',
            'category_id' => $category->id,
            'available_copies' => 3,
            'borrow_count' => 8,
        ]);
        Book::factory()->create([
            'title' => 'Out of Stock Book',
            'category_id' => $category->id,
            'available_copies' => 0,
            'borrow_count' => 12,
        ]);
        Book::factory()->create([
            'title' => 'Outside Category',
            'category_id' => null,
            'available_copies' => 3,
            'borrow_count' => 20,
        ]);

        $this->get(route('books.index', [
            'category_id' => $category->id,
            'availability' => 'available',
            'sort' => 'title',
        ]))
            ->assertOk()
            ->assertSeeInOrder(['Alpha Manual', 'Zebra Guide'])
            ->assertDontSee('Outside Category');

        $this->get(route('books.index', ['sort' => 'most_borrowed']))
            ->assertOk()
            ->assertSeeInOrder(['Outside Category', 'Out of Stock Book', 'Alpha Manual', 'Zebra Guide']);
    }

    public function test_invalid_filter_values_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('books.index', ['sort' => 'title;drop table books']))
            ->assertSessionHasErrors('sort');
    }

    public function test_search_matches_category_names(): void
    {
        $category = Category::factory()->create(['name' => 'Digital Humanities']);
        Book::factory()->create([
            'title' => 'A New Reading',
            'category_id' => $category->id,
        ]);

        $this->get(route('books.index', ['search' => 'Humanities']))
            ->assertOk()
            ->assertSee('A New Reading');
    }

    public function test_book_copies_cannot_exceed_the_total_inventory(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->post(route('books.store'), [
                'title' => 'Invalid Inventory',
                'author' => 'Test Author',
                'total_copies' => 2,
                'available_copies' => 3,
                'condition' => 'good',
            ])
            ->assertSessionHasErrors('available_copies');

        $this->assertDatabaseMissing('books', ['title' => 'Invalid Inventory']);
    }
}
