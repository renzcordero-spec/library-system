<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Borrower;
use App\Models\Borrowing;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory
{
    protected $model = Borrowing::class;

    public function definition(): array
    {
        $borrowedAt = fake()->dateTimeBetween(
            '-3 months',
            '-15 days'
        );

        $dueDate = (clone $borrowedAt)
            ->modify('+14 days');

        $returnedAt = (clone $borrowedAt)
            ->modify('+7 days');

        return [
            'book_id' => Book::factory(),
            'borrower_id' => Borrower::factory(),
            'user_id' => null,
            'borrowed_at' => $borrowedAt,
            'due_date' => $dueDate,
            'returned_at' => $returnedAt,
            'status' => 'Returned',
            'fine' => 0,
        ];
    }
}
