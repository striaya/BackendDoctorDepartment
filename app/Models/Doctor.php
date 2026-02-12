<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    public $table = "r_doctors";

    protected $fillable = [
        'doctor_id',
        'name',
        'gender',
        'phone_number',
        'address',
        'email',
        'bio',
    ];

    protected $primaryKey = 'doctor_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public function schedules() {
        return $this->hasMany(Schedule::class, 'doctor_id', 'doctor_id');
    }
}
