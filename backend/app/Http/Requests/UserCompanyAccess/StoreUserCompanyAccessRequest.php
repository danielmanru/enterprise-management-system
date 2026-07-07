<?php

namespace App\Http\Requests\UserCompanyAccess;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserCompanyAccessRequest extends FormRequest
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
        $userId = $this->route('user')->id;

        return [
            'company_id' => [
                'required',
                'uuid',
                'exists:companies,id',
                Rule::unique('user_company_accesses')
                    ->where(fn ($query) => $query->where('user_id', $userId)),
            ],
        ];
    }

    public function messages()
    {
        return [
            'company_id.unique' => 'User already has access to this company.',
        ];
    }
}
