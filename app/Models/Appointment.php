<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'from',
        'to'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'from' => 'datetime',
        'to' => 'datetime'
    ];

    protected $appends = ['professor_id'];

    public function timeslot() {
        return $this->belongsTo(Timeslot::class, 'timeslot_id');
    }

    public function users() {
        return $this->belongsToMany(User::class, 'appointments_users', 'appointment_id');
    }

    public function getProfessorIdAttribute(){
        return $this->timeslot()->first()->creator_id;
    }
}
