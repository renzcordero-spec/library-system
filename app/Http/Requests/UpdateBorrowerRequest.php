<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBorrowerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $borrower = $this->route('borrower');

        return [
            'member_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('borrowers', 'member_code')
                    ->ignore($borrower?->id),
            ],

            'name' => 'required|string|max:255',

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('borrowers', 'email')
                    ->ignore($borrower?->id),
            ],

            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'status' => 'required|in:Active,Inactive',
        ];
    }
}