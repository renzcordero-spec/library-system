<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 20);

        return [
            'title' => fake()->sentence(4),

            'author' => fake()->name(),

            'category_id' => Category::factory(),

            'category' => function (array $attributes) {
                return Category::find(
                    $attributes['category_id']
                )?->name;
            },

            'isbn' => fake()->unique()->isbn13(),

            'publisher' => fake()->company(),

            'publication_year' => fake()->numberBetween(
                1990,
                (int) date('Y')
            ),

            'quantity' => $quantity,

            'available' => $quantity,
        ];
    }
}