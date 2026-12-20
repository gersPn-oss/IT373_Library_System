<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    // database/factories/BookFactory.php - it starts EMPTY
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'year' => fake()->numberBetween(1900, 2026),
            'isbn' => null,
            'description' => fake()->sentence(),
            'available_copies' => 1,
            'total_copies' => 1,
            'shelf_location' => 'GEN-A1',
            'condition' => 'good',
            'borrow_count' => 0,
            'category_id' => Category::inRandomOrder()->value('id'),
        ];
    }
}
