<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use App\Http\Requests\StoreBorrowerRequest;
use App\Http\Requests\UpdateBorrowerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BorrowerController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Borrower::class);

        $search = $request->validate([
            'search' => 'nullable|string|max:255',
        ])['search'] ?? null;

        $borrowers = Borrower::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('member_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('borrowers.index', compact('borrowers'));
    }

    public function create()
    {
        Gate::authorize('create', Borrower::class);

        return view('borrowers.create');
    }

    public function store(StoreBorrowerRequest $request)
    {
        Gate::authorize('create', Borrower::class);

        Borrower::create($request->validated());

        return redirect()
            ->route('borrowers.index')
            ->with('success', 'Member added successfully!');
    }

    public function edit(Borrower $borrower)
    {
        Gate::authorize('update', $borrower);

        return view('borrowers.edit', compact('borrower'));
    }

    public function update(
        UpdateBorrowerRequest $request,
        Borrower $borrower
    ) {
        Gate::authorize('update', $borrower);

        $borrower->update($request->validated());

        return redirect()
            ->route('borrowers.index')
            ->with('success', 'Member updated successfully!');
    }

    public function destroy(Borrower $borrower)
    {
        Gate::authorize('delete', $borrower);

        if ($borrower->borrowings()->exists()) {
            return back()->with(
                'error',
                'Cannot delete a member with borrowing history. Set the member to Inactive instead.'
            );
        }

        $borrower->delete();

        return back()->with(
            'success',
            'Member deleted successfully!'
        );
    }
}
