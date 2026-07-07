<?php

namespace App\Http\Requests\Role;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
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
        $guard = $this->input('guard') ?? 'web';

        return [
            'name' => [
                'required',
                'string',
                'max:50',
                'unique:roles,name',
                // Rule::unique('roles', 'name')->where(function ($query) use($guard){
                //         return $query->where('guard', $guard);
                //     }),
            ],
        ];
    }
}
