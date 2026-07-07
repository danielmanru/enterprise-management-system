<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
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
            'company_id' => $this->company_id,
            'branch_id' => $this->branch_id,
            'position_id' => $this->position_id,
            'employee_status' => $this->employee_status,
            'start_date' => $this->start_date,
            'name' => $this->user?->name,
            'email' => $this->user?->email,
            'position' => $this->position?->name,

            'company' => new CompanyResource($this->whenLoaded('company')),
            'branch' => new BranchResource($this->whenLoaded('branch')),
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'position' => new PositionsListResource($this->whenLoaded('position')),

        ];
    }
}
