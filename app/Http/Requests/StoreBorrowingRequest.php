<?php

namespace App\Http\Requests;

use App\Models\Borrowing;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can(
            'create',
            Borrowing::class
        );
    }

    public function rules(): array
    {
        return [
            'book_id' => [
                'required',
                'exists:books,id',
            ],

            'borrower_id' => [
                'required',
                Rule::exists('borrowers', 'id')
                    ->where('status', 'Active'),
            ],

            'borrowed_at' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'due_date' => [
                'required',
                'date',
                'after_or_equal:borrowed_at',
            ],
        ];
    }
}
