<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    public $table = "t_schedules";

    protected $fillable = [
        'schedule_id',
        'doctor_id',
        'department_id',
        'schedule_date',
        'schedule_start',
        'schedule_end',
    ];

    public $primaryKey = 'schedule_id';

    public function doctor() {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function department() {
        return $this->belongsTo(Departement::class, 'department_id');
    }
}
