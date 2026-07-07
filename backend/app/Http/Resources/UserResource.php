<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'can_access_company' => UserCompanyAccessResource::collection($this->whenLoaded('user_company_accesses')),
            'personal_information' => new UserPersonalInformationResource($this->whenLoaded('user_personal_information')),
            'educations' => UserEducationsResource::collection($this->whenLoaded('user_educations')),
            'work_experiences' => UserWorkExperienceResource::collection($this->whenLoaded('user_work_experiences')),
            'employee' => new EmployeeResource($this->whenLoaded('employee')),

        ];
    }
}
