<?php

namespace App\Http\Requests\Employee;

use App\Enums\EducationDegree;
use App\Enums\EmployeeStatus;
use App\Enums\MaritalStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Rules\Password;

class StoreEmployeeRequest extends FormRequest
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
            // user
            'user.name' => 'required|string|max:255',
            'user.email' => 'required|string|email|max:255|unique:users,email',
            'user.password' => [
                'required',
                'string',
                // 'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(),
            ],

            // employment
            'employment.company_id' => 'required|uuid',
            'employment.branch_id' => 'nullable|uuid',
            'employment.department_id' => 'required|uuid',
            'employment.main_department_id' => 'required|uuid',
            'employment.sub_department_id' => 'nullable|uuid',
            'employment.position_id' => 'required|uuid',
            'employment.id' => 'required|string|min:8',
            'employment.employee_status' => ['required', new Enum(EmployeeStatus::class)],
            'employment.start_date' => 'required|date',

            // // personal_information
            // 'personal.date_of_birth' => 'required|date|before:today',
            // 'personal.id_card_number' => 'required|string|max:16',
            // 'personal.marital_status' => ['required', new Enum(MaritalStatus::class)],
            // 'personal.address' => 'required|string|max:500',
            // 'personal.phone_number' => [
            //     'required',
            //     'regex:/^08[0-9]{8,11}$/',
            //     'unique:user_personal_information,phone_number',
            // ],
            // 'personal.emergency_contact' => [
            //     'required',
            //     'regex:/^08[0-9]{8,11}$/',
            //     'unique:user_personal_information,emergency_contact',
            // ],
            // 'personal.imageFile' => 'required|image|mimes:jpg,jpeg,png|max:1024',

            // // education
            // 'educations' => 'required|array|min:1',
            // 'educations.*.school' => 'required|string|max:255',
            // 'educations.*.degree' => ['required', new Enum(EducationDegree::class)],
            // 'educations.*.field_of_study' => 'required|string|max:255',
            // 'educations.*.start_month' => [
            //     'required',
            //     Rule::in([
            //         'january', 'february', 'march', 'april',
            //         'may', 'june', 'july', 'august',
            //         'september', 'october', 'november', 'december',
            //     ]),
            // ],
            // 'educations.*.start_year' => [
            //     'required',
            //     'integer',
            //     'max:'.date('Y'),
            // ],
            // 'educations.*.end_month' => [
            //     'required',
            //     Rule::in([
            //         'january', 'february', 'march', 'april',
            //         'may', 'june', 'july', 'august',
            //         'september', 'october', 'november', 'december',
            //     ]),
            // ],
            // 'educations.*.end_year' => [
            //     'required',
            //     'integer',
            //     'max:'.date('Y'),
            // ],
            // 'educations.*.grade' => ['required', 'decimal:0,2', 'between:1,100'],
            // 'educations.*.docFile' => 'required|file|mimes:pdf|max:1024',

            // // work experience
            // 'works' => 'required|array|min:1',
            // 'works.*.position' => 'required|string|max:255',
            // 'works.*.company' => 'required|string|max:255',
            // 'works.*.start_month' => [
            //     'required',
            //     Rule::in([
            //         'january', 'february', 'march', 'april',
            //         'may', 'june', 'july', 'august',
            //         'september', 'october', 'november', 'december',
            //     ]),
            // ],
            // 'works.*.start_year' => [
            //     'required',
            //     'integer',
            //     'max:'.date('Y'),
            // ],
            // 'works.*.end_month' => [
            //     'required',
            //     Rule::in([
            //         'january', 'february', 'march', 'april',
            //         'may', 'june', 'july', 'august',
            //         'september', 'october', 'november', 'december',
            //     ]),
            // ],
            // 'works.*.end_year' => [
            //     'required',
            //     'integer',
            //     'max:'.date('Y'),
            // ],
            // 'works.*.docFile' => 'required|file|mimes:pdf|max:1024',
        ];
    }

    public function attributes(): array
    {
        return [
            // user
            'user.name' => 'name',
            'user.email' => 'email address',
            'user.password' => 'password',

            // employment
            'employment.company_id' => 'company',
            'employment.branch_id' => 'branch',
            'employment.department_id' => 'department',
            'employment.main_department_id' => 'main department',
            'employment.sub_department_id' => 'sub department',
            'employment.position_id' => 'position',
            'employment.id' => 'Employee ID',
            'employment.employee_status' => 'employee status',
            'employment.start_date' => 'employment start date',

            // // personal information
            // 'personal.date_of_birth' => 'date of birth',
            // 'personal.id_card_number' => 'ID card number',
            // 'personal.marital_status' => 'marital status',
            // 'personal.address' => 'address',
            // 'personal.phone_number' => 'phone number',
            // 'personal.emergency_contact' => 'emergency contact',
            // 'personal.imageFile' => 'profile image',

            // // educations
            // 'educations' => 'education records',
            // 'educations.*.school' => 'school name',
            // 'educations.*.degree' => 'degree',
            // 'educations.*.field_of_study' => 'field of study',
            // 'educations.*.start_month' => 'education start month',
            // 'educations.*.start_year' => 'education start year',
            // 'educations.*.end_month' => 'education end month',
            // 'educations.*.end_year' => 'education end year',
            // 'educations.*.grade' => 'grade',
            // 'educations.*.docFile' => 'education document',

            // // works
            // 'works' => 'work experience records',
            // 'works.*.position' => 'position',
            // 'works.*.company' => 'company',
            // 'works.*.start_month' => 'work start month',
            // 'works.*.start_year' => 'work start year',
            // 'works.*.end_month' => 'work end month',
            // 'works.*.end_year' => 'work end year',
            // 'works.*.docFile' => 'work document',
        ];
    }
}
