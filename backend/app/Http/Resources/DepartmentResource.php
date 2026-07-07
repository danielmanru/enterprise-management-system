<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $positionsLoaded = $this->relationLoaded('positions');
        $employeesLoaded = $positionsLoaded
        && $this->positions->every(fn ($pos) => $pos->relationLoaded('employees'));

        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'is_active' => $this->is_active,
            'main_department' => new self($this->whenLoaded('mainDepartment')),
            'positions_count' => $this->when(
                isset($this->positions_count),
                $this->positions_count
            ),

            'employees_count' => $this->when(
                isset($this->employees_count),
                $this->employees_count
            ),
            'company' => new CompanyResource($this->whenLoaded('company')),
            'branch' => new BranchResource($this->whenLoaded('branch')),
        ];

        if ($employeesLoaded) {
            $data['employees'] = EmployeeResource::collection(
                $this->positions->flatMap->employees);
        }

        if (! $employeesLoaded && $positionsLoaded) {
            $data['positions'] = PositionsListResource::collection($this->positions);
        }

        return $data;
    }
}
