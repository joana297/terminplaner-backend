<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;

class Timeslot extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'from',
        'to',
        'room',
        'category'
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

    protected $with = [
        'appointments'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function appointments() {
        return $this->hasMany(Appointment::class);
    }

    public function checkValid(User $user) {
        if (Carbon::now() > $this->from) return "Timestamp is in the past";
        if (
            $this->from->second != 0 || $this->from->micro != 0
            || $this->to->second != 0 || $this->to->micro != 0
        )
            return "Timestamp too precise";

        if ($this->to->timestamp - $this->from->timestamp < 60 * 10)
            return "Timeslot must be at least 10 minutes long";

        if($this->from->minute % 5 != 0 || $this->to->minute % 5 != 0) return "From and to must be a multiple of 5 minutes";

        foreach($user->timeslots()->get() as $currentTimeslot){
            if ($currentTimeslot->id == $this->id) continue;

            #current timeslot          ########                ######              ################                   ###############           #######
            #this object                          ######     ################              ######               #########                      #######
            #                                 passes             does not pass         does not pass                passes                     does not pass

            if($currentTimeslot->to <= $this->from || $this->to <= $currentTimeslot->from){
                continue;
            }else{
                return "Timeslot is overlapping with a different timeslot";
            }
        }

        return null;
    }

}
