<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeTableResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $department = $this->position->department;
        $branch = $department->branch;

        return [
            'employee' => [
                'id' => $this->id,
                'user_id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ],

            'branch' => $branch ? [
                'id' => $branch->id,
                'name' => $branch->name,
            ] : null,

            'department' => [
                'id' => $department->id,
                'name' => $department->name,
            ],

            'main_department' => $department->mainDepartment ? [
                'id' => $department->mainDepartment->id,
                'name' => $department->mainDepartment->name,
            ] : null,

            'position' => [
                'id' => $this->position->id,
                'name' => $this->position->name,
            ],
        ];
    }
}
