<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $book = $this->route('book');

        return [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',

            'isbn' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('books', 'isbn')
                    ->ignore($book?->id),
            ],

            'publisher' => 'nullable|string|max:255',

            'publication_year' => [
                'nullable',
                'integer',
                'min:1000',
                'max:' . date('Y'),
            ],

            'quantity' => 'required|integer|min:1|max:10000',
        ];
    }
}