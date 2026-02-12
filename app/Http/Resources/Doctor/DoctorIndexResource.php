<?php

namespace App\Http\Resources\Doctor;

use App\Http\Resources\Schedule\ScheduleDepartmentResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "doctorID" => $this->doctor_id,
            'doctorName' => $this->name,
            'gender' => $this->gender,
            'phone' => $this->phone_number,
            'address' => $this->address,
            'email' => $this->email,
            'bio' => $this->bio,
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
            'schedules' => ScheduleDepartmentResource::collection($this->schedules)
        ];
    }
}
