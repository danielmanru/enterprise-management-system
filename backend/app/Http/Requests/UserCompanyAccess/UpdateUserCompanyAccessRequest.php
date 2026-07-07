<?php

namespace App\Http\Requests\UserCompanyAccess;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserCompanyAccessRequest extends FormRequest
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
            'company_id' => 'required|uuid|exists:companies,id',
            'role_id' => 'required|uuid|exists:companies,id',
        ];
    }
}
