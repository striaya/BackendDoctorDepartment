<?php

namespace App\Http\Resources\Department;

use App\Http\Resources\Schedule\ScheduleRelationResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'departmentID' => $this->department_id,
            'departmentName' => $this->department_name,
            'departmentDesc' => $this->department_description,
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
            'schedules' => ScheduleRelationResource::collection($this->schedules)
        ];
    }
}
