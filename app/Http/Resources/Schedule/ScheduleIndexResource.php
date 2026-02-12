<?php

namespace App\Http\Resources\Schedule;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScheduleIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'scheduleID' => $this->schedule_id,
            'doctorID' => $this->doctor->doctor_id,
            'doctorName' => $this->doctor->name,
            'departmentID' => $this->department->department_id,
            'departmentName' => $this->department->department_name,
            'scheduleDate' => $this->schedule_date,
            'startTime' => $this->schedule_start,
            'endTime' => $this->schedule_end,
            'createdAt' => $this->created_at,
            'UpdatedAt' => $this->updated_at
        ];
    }
}
