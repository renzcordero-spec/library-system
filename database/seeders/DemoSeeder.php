<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use App\Models\Borrower;
use App\Models\Borrowing;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Safety Check
        |--------------------------------------------------------------------------
        */

        if (
            !app()->environment('local', 'testing')
            || !config('library.demo_enabled')
        ) {

            $this->command?->warn(
                'Demo seeding is disabled.'
            );

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Find Existing Administrator
        |--------------------------------------------------------------------------
        */

        $admin = User::where('role', 'admin')->first();

        if (!$admin) {

            $this->command?->warn(
                'An administrator account is required.'
            );

            return;
        }

        DB::transaction(function () use ($admin) {

            /*
            |--------------------------------------------------------------------------
            | Create Sample Category
            |--------------------------------------------------------------------------
            */

            $category = Category::firstOrCreate(
                [
                    'name' => 'Demo Collection',
                ],
                [
                    'description' =>
                        'Sample books for system demonstration.',
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | Generate Sample Books
            |--------------------------------------------------------------------------
            */

            $books = Book::factory()
                ->count(12)
                ->create([
                    'category_id' => $category->id,
                    'category' => $category->name,
                ]);

            /*
            |--------------------------------------------------------------------------
            | Generate Sample Members
            |--------------------------------------------------------------------------
            */

            $borrowers = Borrower::factory()
                ->count(8)
                ->create();

            /*
            |--------------------------------------------------------------------------
            | Generate Sample Borrowing Records
            |--------------------------------------------------------------------------
            */

            foreach ($borrowers as $borrower) {

                Borrowing::factory()->create([

                    'book_id' =>
                        $books->random()->id,

                    'borrower_id' =>
                        $borrower->id,

                    'user_id' =>
                        $admin->id,

                    'borrowed_at' =>
                        today()->subDays(7),

                    'due_date' =>
                        today(),

                    'returned_at' =>
                        today(),

                    'status' =>
                        'Returned',

                    'fine' => 0,

                ]);

            }

        });

        $this->command?->info(
            'Demo data generated successfully.'
        );

        $this->command?->info(
            '12 sample books created.'
        );

        $this->command?->info(
            '8 sample members created.'
        );

        $this->command?->info(
            '8 returned borrowing records created.'
        );
    }
}
