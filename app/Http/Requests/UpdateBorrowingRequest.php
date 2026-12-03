<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can(
            'update',
            $this->route('borrowing')
        );
    }

    public function rules(): array
    {
        return [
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
