<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrower;
use App\Models\Borrowing;
use App\Models\Category;

class DashboardController extends Controller
{
    /**
     * Display the library dashboard.
     */
    public function index()
    {
        $stats = [
            // Total number of book copies
            'books' => Book::sum('quantity'),

            // Total available copies
            'available' => Book::sum('available'),

            // Total registered members
            'members' => Borrower::count(),

            // Currently borrowed books
            'borrowed' => Borrowing::where('status', 'Borrowed')->count(),

            // Borrowed books past their due date
            'overdue' => Borrowing::where('status', 'Borrowed')
                ->whereDate('due_date', '<', today())
                ->count(),

            // Total categories
            'categories' => Category::count(),
        ];

        // Get the 6 most recent borrowing transactions
        $recent = Borrowing::with(['book', 'borrower'])
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard.index', compact('stats', 'recent'));
    }
}