<?php

namespace App\Http\Requests\RoleHasPermission;

use Illuminate\Foundation\Http\FormRequest;

class RoleHasPermissionRequest extends FormRequest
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
            'permissions_ids' => ['required', 'array'],
            'permissions_ids.*' => ['required', 'uuid'],
        ];
    }
}
