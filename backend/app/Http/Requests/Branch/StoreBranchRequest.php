<?php

namespace App\Http\Requests\Branch;

use Illuminate\Foundation\Http\FormRequest;

class StoreBranchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    // public function authorize(): bool
    // {
    //     return false;
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:branches',
            'address' => 'required|string|max:255',
            'phone' => [
                'required',
                'regex:/^\+628[0-9]{8,13}$/',
                'unique:branches,phone',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Phone number must start with +62 and have 8 - 13 digits. ',
        ];
    }
}
