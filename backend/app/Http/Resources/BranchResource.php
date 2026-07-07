<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BranchResource extends JsonResource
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
            'address' => $this->address,
            'phone' => $this->phone,
            'is_active' => $this->is_active,
            'departments' => DepartmentResource::collection($this->whenLoaded('departments')),
            'positions' => PositionResource::collection($this->whenLoaded('positions')),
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
                $data = PositionResource::collection($this->positions_paginated->items());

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
            'company' => new CompanyResource($this->whenLoaded('company')),
        ];
    }
}
