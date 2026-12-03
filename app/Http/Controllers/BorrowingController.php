<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrower;
use App\Models\Borrowing;
use App\Http\Requests\StoreBorrowingRequest;
use App\Http\Requests\UpdateBorrowingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Borrowing::class);

        $search = $request->validate([
            'search' => 'nullable|string|max:255',
        ])['search'] ?? null;

        $borrowings = Borrowing::with([
                'book',
                'borrower',
                'user',
            ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('book', function ($book) use ($search) {
                        $book->where('title', 'like', "%{$search}%");
                    })
                    ->orWhereHas('borrower', function ($member) use ($search) {
                        $member->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        Gate::authorize('create', Borrowing::class);

        $books = Book::available()
            ->orderBy('title')
            ->get();

        $borrowers = Borrower::where('status', 'Active')
            ->orderBy('name')
            ->get();

        return view(
            'borrowings.create',
            compact('books', 'borrowers')
        );
    }

    public function store(StoreBorrowingRequest $request)
    {
        Gate::authorize('create', Borrowing::class);

        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request) {

            $book = Book::lockForUpdate()
                ->findOrFail($validated['book_id']);

            $borrower = Borrower::lockForUpdate()
                ->findOrFail($validated['borrower_id']);

            if ($borrower->status !== 'Active') {
                throw ValidationException::withMessages([
                    'borrower_id' => 'This member is inactive.',
                ]);
            }

            if ($book->available <= 0) {
                throw ValidationException::withMessages([
                    'book_id' => 'This book is unavailable.',
                ]);
            }

            $duplicate = Borrowing::where('book_id', $book->id)
                ->where('borrower_id', $borrower->id)
                ->where('status', 'Borrowed')
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'book_id' => 'This member already borrowed this book.',
                ]);
            }

            Borrowing::create([
                'book_id' => $book->id,
                'borrower_id' => $borrower->id,
                'user_id' => $request->user()->id,
                'borrowed_at' => $validated['borrowed_at'],
                'due_date' => $validated['due_date'],
                'status' => 'Borrowed',
                'fine' => 0,
            ]);

            $book->decrement('available');

        }, 3);

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book borrowed successfully!');
    }

    public function show(Borrowing $borrowing)
    {
        Gate::authorize('view', $borrowing);

        $borrowing->load(['book', 'borrower', 'user']);

        return view('borrowings.show', compact('borrowing'));
    }

    public function edit(Borrowing $borrowing)
    {
        Gate::authorize('update', $borrowing);

        if ($borrowing->status === 'Returned') {
            return redirect()
                ->route('borrowings.index')
                ->with('error', 'Returned records cannot be edited.');
        }

        $borrowing->load(['book', 'borrower']);

        return view('borrowings.edit', compact('borrowing'));
    }

    public function update(
        UpdateBorrowingRequest $request,
        Borrowing $borrowing
    ) {
        Gate::authorize('update', $borrowing);

        DB::transaction(function () use ($request, $borrowing) {

            $record = Borrowing::lockForUpdate()
                ->findOrFail($borrowing->id);

            if ($record->status === 'Returned') {
                throw ValidationException::withMessages([
                    'due_date' => 'Returned records cannot be edited.',
                ]);
            }

            $record->update($request->validated());

        }, 3);

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Borrowing updated successfully!');
    }

    public function returnBook(Borrowing $borrowing)
    {
        Gate::authorize('update', $borrowing);

        $fine = DB::transaction(function () use ($borrowing) {

            $book = Book::lockForUpdate()
                ->findOrFail($borrowing->book_id);

            $record = Borrowing::lockForUpdate()
                ->findOrFail($borrowing->id);

            if ($record->status === 'Returned') {
                throw ValidationException::withMessages([
                    'return' => 'This book has already been returned.',
                ]);
            }

            if ($book->available >= $book->quantity) {
                throw ValidationException::withMessages([
                    'return' => 'Inventory mismatch. Check the book quantity first.',
                ]);
            }

            $today = Carbon::today();

            $daysLate = max(
                0,
                (int) $record->due_date->diffInDays($today, false)
            );

            $fine = $daysLate * 10;

            $record->update([
                'returned_at' => $today,
                'status' => 'Returned',
                'fine' => $fine,
            ]);

            $book->increment('available');

            return $fine;

        }, 3);

        return redirect()
            ->route('borrowings.index')
            ->with(
                'success',
                'Book returned successfully! Fine: ₱'
                    . number_format($fine, 2)
            );
    }

    public function destroy(Borrowing $borrowing)
    {
        Gate::authorize('delete', $borrowing);

        DB::transaction(function () use ($borrowing) {

            $book = Book::lockForUpdate()
                ->findOrFail($borrowing->book_id);

            $record = Borrowing::lockForUpdate()
                ->findOrFail($borrowing->id);

            if ($record->status === 'Borrowed') {

                if ($book->available >= $book->quantity) {
                    throw ValidationException::withMessages([
                        'book_id' => 'Inventory mismatch. Check the book quantity first.',
                    ]);
                }

                $book->increment('available');
            }

            $record->delete();

        }, 3);

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Borrowing record deleted successfully!');
    }
}
