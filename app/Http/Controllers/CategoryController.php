<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Category::class);

        $search = $request->validate([
            'search' => 'nullable|string|max:100',
        ])['search'] ?? null;

        $categories = Category::withCount('books')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view(
            'categories.index',
            compact('categories')
        );
    }

    public function create()
    {
        Gate::authorize('create', Category::class);

        return view('categories.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Category::class);

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:500',
        ]);

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category added successfully.');
    }

    public function edit(Category $category)
    {
        Gate::authorize('update', $category);

        return view(
            'categories.edit',
            compact('category')
        );
    }

    public function update(
        Request $request,
        Category $category
    ) {
        Gate::authorize('update', $category);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')
                    ->ignore($category->id),
            ],

            'description' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($category, $validated) {

            $category->update($validated);

            $category->books()->update([
                'category' => $category->name,
            ]);

        });

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        Gate::authorize('delete', $category);

        if ($category->books()->exists()) {
            return back()->with(
                'error',
                'Cannot delete a category that still contains books.'
            );
        }

        $category->delete();

        return back()->with(
            'success',
            'Category deleted successfully.'
        );
    }
}
