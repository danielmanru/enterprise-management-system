<?php

namespace App\Http\Requests\Company;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    // public function authorize(): bool
    // {
    //     return true;
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:companies',
            'address' => 'required|string|max:255',
            'phone' => [
                'required',
                'regex:/^08[0-9]{8,13}$/',
                'unique:branches,phone',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Phone number must start with +62',
        ];
    }
}
