<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Book;
use App\Models\Borrower;
use App\Models\Borrowing;

class LibraryReport extends Command
{
    protected $signature = 'library:report';

    protected $description = 'Generate library report';

    public function handle(): int
    {
        $this->info('LIBRARY MANAGEMENT SYSTEM REPORT');

        $this->table(
            ['Description', 'Total'],
            [
                ['Book Titles', Book::count()],
                ['Total Copies', Book::sum('quantity')],
                ['Available Copies', Book::sum('available')],
                ['Total Members', Borrower::count()],
                ['Borrowing Records', Borrowing::count()],
                ['Active Borrowings', Borrowing::where(
                    'status', 'Borrowed'
                )->count()],
                ['Returned Books', Borrowing::where(
                    'status', 'Returned'
                )->count()],
                ['Overdue Books', Borrowing::where(
                    'status', 'Borrowed'
                )->whereDate(
                    'due_date', '<', today()
                )->count()],
                ['Total Assessed Fines', Borrowing::sum('fine')],
            ]
        );

        $this->info('Report generated successfully.');

        return self::SUCCESS;
    }
}
