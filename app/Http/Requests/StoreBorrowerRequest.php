<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBorrowerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'member_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('borrowers', 'member_code'),
            ],

            'name' => 'required|string|max:255',

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('borrowers', 'email'),
            ],

            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'status' => 'required|in:Active,Inactive',
        ];
    }
}