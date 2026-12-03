<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display All Books
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Book::class);

        $search = $request->input('search');

        $books = Book::with('categoryRelation')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%")
                        ->orWhereHas(
                            'categoryRelation',
                            function ($categoryQuery) use ($search) {
                                $categoryQuery->where(
                                    'name',
                                    'like',
                                    "%{$search}%"
                                );
                            }
                        );
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('books.index', compact('books'));
    }


    /*
    |--------------------------------------------------------------------------
    | Show Create Book Form
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        Gate::authorize('create', Book::class);

        $categories = Category::orderBy('name')->get();

        return view(
            'books.create',
            compact('categories')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Store New Book
    |--------------------------------------------------------------------------
    */

    public function store(StoreBookRequest $request)
    {
        Gate::authorize('create', Book::class);

        $validated = $request->validated();

        // Set available copies
        $validated['available'] = $validated['quantity'];

        // Get category name
        $validated['category'] = Category::find(
            $validated['category_id']
        )?->name;

        // Create new book
        Book::create($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Book added successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | Show Edit Book Form
    |--------------------------------------------------------------------------
    */

    public function edit(Book $book)
    {
        Gate::authorize('update', $book);

        $categories = Category::orderBy('name')->get();

        return view(
            'books.edit',
            compact('book', 'categories')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Update Existing Book
    |--------------------------------------------------------------------------
    */

    public function update(UpdateBookRequest $request, Book $book)
    {
        Gate::authorize('update', $book);

        $validated = $request->validated();

        DB::transaction(function () use ($book, $validated) {

            // Lock the current book record
            $currentBook = Book::lockForUpdate()
                ->findOrFail($book->id);

            // Count currently borrowed copies
            $borrowed = $currentBook->borrowings()
                ->where('status', 'Borrowed')
                ->count();

            // Prevent invalid book quantity
            if ($validated['quantity'] < $borrowed) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        'Quantity cannot be less than currently borrowed copies.',
                ]);
            }

            // Calculate remaining available copies
            $validated['available'] =
                $validated['quantity'] - $borrowed;

            // Update category name
            $validated['category'] = Category::find(
                $validated['category_id']
            )?->name;

            // Update book information
            $currentBook->update($validated);

        }, 3);

        return redirect()
            ->route('books.index')
            ->with('success', 'Book updated successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Book
    |--------------------------------------------------------------------------
    */

    public function destroy(Book $book)
    {
        Gate::authorize('delete', $book);

        DB::transaction(function () use ($book) {

            // Lock the current book record
            $currentBook = Book::lockForUpdate()
                ->findOrFail($book->id);

            // Protect existing borrowing history
            if ($currentBook->borrowings()->exists()) {
                throw ValidationException::withMessages([
                    'book' =>
                        'Cannot delete a book with borrowing history.',
                ]);
            }

            // Delete the book
            $currentBook->delete();

        }, 3);

        return redirect()
            ->route('books.index')
            ->with('success', 'Book deleted successfully.');
    }
}
