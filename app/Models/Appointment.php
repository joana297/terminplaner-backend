<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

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

    protected $appends = [
        'professor_id',
        'user_count'
    ];

    public function timeslot() {
        return $this->belongsTo(Timeslot::class);
    }

    public function users() {
        return $this->belongsToMany(User::class, 'appointments_users', 'appointment_id', 'attendee_id');
    }

    public function getProfessorIdAttribute(){
        return $this->timeslot()->first()->creator_id;
    }

    public function getUserCountAttribute(){
        return $this->users()->count();
    }

    public function checkValid(Timeslot $slot) {
        if (Carbon::now() > $this->from) return "Timestamp is in the past";
        if($this->from < $slot->from || $this->to > $slot->to) return "Outside of timeslot";
        if (
            $this->from->second != 0 || $this->from->micro != 0
            || $this->to->second != 0 || $this->to->micro != 0
        )
            return "Timestamp too precise";

        if ($this->to->timestamp - $this->from->timestamp < 60 * 10)
            return "Appointment must be at least 10 minutes long";

        if($this->from->minute % 5 != 0 || $this->to->minute % 5 != 0) return "From and to must be a multiple of 5 minutes";

        foreach($slot->appointments()->get() as $currentAppointment){
            if ($currentAppointment->id == $this->id) continue;
            if (!$currentAppointment->is_accepted) continue;

            #current appointment          ########                ######              ################                   ###############           #######
            #this object                          ######     ################              ######               #########                      #######
            #                                 passes             does not pass         does not pass                passes                     does not pass

            if($currentAppointment->to <= $this->from || $this->to <= $currentAppointment->from){
                continue;
            }else{
                return "Appointment is overlapping with a different appointment";
            }
        }

        return null;
    }

    public function checkAtLeast24Hours() {
        if(Carbon::now() > $this->from->subDays(1)) {
            return "Appointment is not at least 24 hours in the future";
        }

        return null;
    }

    public function notifyRejection($rejectionReason) {
        $professor = $this->timeslot()->first()->user()->first();
        foreach($this->users()->get() as $attendee) {
            $attendee->sendNotification("Termin abgelehnt", "Der Termin bei $professor->name wurde abgelehnt:\n". $rejectionReason);
        }
    }

}
