<?php

namespace App\Http\Resources\Schedule;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScheduleDepartmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->department_id,
            'departmentName' => $this->department->department_name,
            'scheduleDate' => $this->schedule_date,
            'startTime' => $this->schedule_start,
            'endTime' => $this->schedule_end,
            'created_at' => $this->created_at
        ];
    }
}
