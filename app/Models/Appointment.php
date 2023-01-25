<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// TODO: add attendee count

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
        return $this->belongsTo(Timeslot::class, 'timeslot_id');
    }

    public function users() {
        /*
        function belongsToMany(
    string $related,
    null|string $table = null,
    null|string $foreignPivotKey = null,
    null|string $relatedPivotKey = null,
    null|string $parentKey = null,
    null|string $relatedKey = null,
    null|string $relation = null
): \Illuminate\Database\Eloquent\Rela
*/
        return $this->belongsToMany(User::class, 'appointments_users', 'appointment_id', 'attendee_id');
    }

    public function getProfessorIdAttribute(){
        return $this->timeslot()->first()->creator_id;
    }

    public function getUserCountAttribute(){
        return $this->users()->count();
    }

    public function checkValid(Timeslot $slot) {
        if($this->from < $slot->from || $this->to > $slot->to) return "Outside of timeslot";
        if (
            $this->from->second != 0 || $this->from->micro != 0
            || $this->to->second != 0 || $this->to->micro != 0
        )
            return "Timestamp too precise";

        if ($this->to->timestamp - $this->from->timestamp < 60 * 10)
            return "Appointment must be at least 10 minutes long";

        if($this->from->minute % 5 != 0 || $this->to->minute % 5 != 0) return "From and to must be a multiple of 5 minutes";

        return null;
    }

}
