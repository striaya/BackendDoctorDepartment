<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    public $table = "r_departments";

    public $timestamps = false;

    protected $fillable = [
        'department_id',
        'department_name',
        'department_description',
    ];

    protected $primaryKey = 'department_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public function schedules() {
        return $this->hasMany(Schedule::class, "doctor_id", "doctor_id");
    }
}
