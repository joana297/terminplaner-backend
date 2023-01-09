<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Notification;
use App\Models\Appointment;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'email_notifications',
        'is_professor',
        'needs_password_change',
        'is_pending',
        'faculty',
        'is_admin'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_notifications',
        'is_professor',
        'needs_password_change',
        'is_pending',
        'email_verified_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function timeslots() {
        return $this->hasMany(Timeslot::class, 'creator_id');
    }

    public function appointments() {
        return $this->belongsToMany(Appointment::class, 'appointments_users', 'attendee_id');
    }

    public function notifications() {
        return $this->hasMany(Notification::class);
    }

    public function getInvitations(){
        return $this->hasMany(Appointment::class, 'appointments', 'invitee_id');
    }
}
