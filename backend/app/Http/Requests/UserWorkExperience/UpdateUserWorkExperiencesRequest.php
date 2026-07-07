<?php

namespace App\Http\Requests\UserWorkExperience;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserWorkExperiencesRequest extends FormRequest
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
            'position' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'start_month' => [
                'required',
                Rule::in([
                    'january', 'february', 'march', 'april',
                    'may', 'june', 'july', 'august',
                    'september', 'october', 'november', 'december',
                ]),
            ],
            'start_year' => [
                'required',
                'integer',
                'max:'.date('Y'),
            ],
            'end_month' => [
                'required',
                Rule::in([
                    'january', 'february', 'march', 'april',
                    'may', 'june', 'july', 'august',
                    'september', 'october', 'november', 'december',
                ]),
            ],
            'end_year' => [
                'required',
                'integer',
                'max:'.date('Y'),
            ],
            'docFile' => 'nullable|file|mimes:pdf|max:1024',
        ];
    }
}
