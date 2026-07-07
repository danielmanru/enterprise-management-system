<?php

namespace App\Http\Requests\UserPersonalInformation;

use App\Enums\MaritalStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreUserPersonalInformationRequest extends FormRequest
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
            'date_of_birth' => 'required|date|before:today',
            'id_card_number' => 'required|string|max:16',
            'marital_status' => ['required', new Enum(MaritalStatus::class)],
            'address' => 'required|string|max:500',
            'phone_number' => [
                'required',
                'regex:/^\08[0-9]{8,13}$/',
                'unique:user_personal_information',
            ],
            'emergency_contact' => [
                'required',
                'regex:/^\08[0-9]{8,13}$/',
                'unique:user_personal_information',
            ],
            // 'profile_picture_public_id' => 'required|string'
        ];
    }
}
