<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PositionResource extends JsonResource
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

            'company_name' => $this->department?->branch
                ? $this->department->branch->company?->name
                : $this->department?->company?->name,

            'branch_name' => $this->department?->branch?->name,

            'main_department_name' => $this->department?->mainDepartment?->name,

            'department_name' => $this->department?->name,
            'employees_count' => $this->employees_count,
            'department' => new DepartmentResource($this->whenLoaded('department')),
        ];
    }
}
