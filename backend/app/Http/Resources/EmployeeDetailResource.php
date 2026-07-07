<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            'user' => [
                'id' => $this->id,
                'name' => $this->name,
            ],

            'employment' => $this->whenLoaded('employee', function () {
                return [
                    'id' => $this->employee->id,
                    'company' => $this->employee->company->name,
                    'branch' => $this->employee->branch->name ?? null,
                    'main_department' => $this->employee->department->mainDepartment ? $this->employee->department->mainDepartment->name : $this->employee->department->name,
                    'sub_department' => $this->employee->department->mainDepartment
                                        ? $this->employee->department->name
                                        : null,
                    'position' => $this->employee->position->name,
                    'employee_status' => $this->employee->employee_status,
                    'start_date' => $this->employee->start_date,
                ];
            }),

            'personal' => new UserPersonalInformationResource($this->whenLoaded('user_personal_information')),
            'educations' => UserEducationsResource::collection($this->whenLoaded('user_educations')),
            'works' => UserWorkExperienceResource::collection($this->whenLoaded('user_work_experiences')),
        ];
    }
}
