<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'phone' => $this->phone,
            'is_active' => $this->is_active,
            'branches' => BranchResource::collection($this->whenLoaded('branches')),
            'departments' => DepartmentResource::collection($this->whenLoaded('departments')),
            'branches_paginated' => $this->when(isset($this->branches_paginated), function () {
                $data = BranchResource::collection($this->branches_paginated->items());

                return [
                    'branches' => $data,
                    'branches_pagination' => [
                        'current_page' => $this->branches_paginated->currentPage(),
                        'last_page' => $this->branches_paginated->lastPage(),
                        'per_page' => $this->branches_paginated->perPage(),
                        'total' => $this->branches_paginated->total(),
                    ],
                ];
            }),
            'departments_paginated' => $this->when(isset($this->departments_paginated), function () {
                $data = DepartmentResource::collection($this->departments_paginated->items());

                return [
                    'departments' => $data,
                    'departments_pagination' => [
                        'current_page' => $this->departments_paginated->currentPage(),
                        'last_page' => $this->departments_paginated->lastPage(),
                        'per_page' => $this->departments_paginated->perPage(),
                        'total' => $this->departments_paginated->total(),
                    ],
                ];
            }),
            'positions_paginated' => $this->when(isset($this->positions_paginated), function () {
                $data = PositionsListResource::collection($this->positions_paginated->items());

                return [
                    'positions' => $data,
                    'positions_pagination' => [
                        'current_page' => $this->positions_paginated->currentPage(),
                        'last_page' => $this->positions_paginated->lastPage(),
                        'per_page' => $this->positions_paginated->perPage(),
                        'total' => $this->positions_paginated->total(),
                    ],
                ];
            }),
            'users' => UserResource::collection($this->whenLoaded('users')),
        ];

        if ($this->relationLoaded('user_company_accesses')) {
            $userCompanyAccess = $this->user_company_accesses->first();
            $data['is_default'] = $userCompanyAccess->is_default;
            $data['roles'] = RoleResource::collection($userCompanyAccess->roles);
        }

        return $data;
    }
}
