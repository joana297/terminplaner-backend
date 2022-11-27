<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    public function timeslot() {
        return $this->belongsTo(Timeslot::class, 'timeslot_id');
    }

    public function users() {
        return $this->belongsToMany(User::class, 'appointments_users', 'appointment_id');
    }
}
