<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrower;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Overall library statistics
        $totalBooks = Book::count();

        $totalCopies = Book::sum('quantity');

        $availableCopies = Book::sum('available');

        $totalMembers = Borrower::count();

        $activeBorrowings = Borrowing::whereNull(
            'returned_at'
        )->count();

        $returnedBooks = Borrowing::whereNotNull(
            'returned_at'
        )->count();

        $overdueBooks = Borrowing::whereNull('returned_at')
            ->whereDate('due_date', '<', today())
            ->count();

        $totalFines = Borrowing::sum('fine');

        // Monthly borrowing statistics
        $months = [];
        $monthlyBorrowings = [];

        for ($i = 5; $i >= 0; $i--) {

            $date = now()->startOfMonth()->subMonths($i);

            $months[] = $date->format('M Y');

            $monthlyBorrowings[] = Borrowing::where(
                'borrowed_at',
                '>=',
                $date
            )->where(
                'borrowed_at',
                '<',
                $date->copy()->addMonth()
            )->count();
        }

        // Borrowing report with date filters
        $query = Borrowing::query()
            ->leftJoin(
                'books',
                'borrowings.book_id',
                '=',
                'books.id'
            )
            ->leftJoin(
                'borrowers',
                'borrowings.borrower_id',
                '=',
                'borrowers.id'
            )
            ->select(
                'borrowings.*',
                'books.title as book_title',
                'borrowers.name as borrower_name'
            );

        if ($request->filled('start_date')) {
            $query->whereDate(
                'borrowings.borrowed_at',
                '>=',
                $request->start_date
            );
        }

        if ($request->filled('end_date')) {
            $query->whereDate(
                'borrowings.borrowed_at',
                '<=',
                $request->end_date
            );
        }

        $borrowings = $query
            ->orderByDesc('borrowings.borrowed_at')
            ->paginate(15)
            ->withQueryString();

        return view('reports.index', compact(
            'totalBooks',
            'totalCopies',
            'availableCopies',
            'totalMembers',
            'activeBorrowings',
            'returnedBooks',
            'overdueBooks',
            'totalFines',
            'months',
            'monthlyBorrowings',
            'borrowings'
        ));
    }
}