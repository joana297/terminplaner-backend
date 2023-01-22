<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Timeslot;
use App\Models\User;
use App\Http\Requests\PostTimeslotsAppointmentRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;

class TimeslotsAppointmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($profID, $timeslotID)
    {
        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        return $slot->appointments()->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($profID, $timeslotID, PostTimeslotsAppointmentRequest $request)
    {
        if(!Auth::user->is_admin && Auth::user()->is_professor) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $appointment = new Appointment();
        $appointment->fill($request->all());
        $appointment->is_accepted = false;
        $appointment->rejection_reason = null;

        $error = $appointment->checkValid($slot);
        if ($error != null) {
            return response()->json(['message' => $error], 400);
        }

        $slot->appointments()->save($appointment);
        return $appointment;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($profID, $timeslotID, $id)
    {
        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $appointment = $slot->appointments()->whereId($id)->first();
        if($appointment == null) return response()->json(['message' => 'Not an appointment'], 404);
        return $appointment;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($profID, $timeslotID, Request $request, $id)
    {
        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $appointment = $slot->appointments()->whereId($id)->first();
        if($appointment == null) return response()->json(['message' => 'Not an appointment'], 404);

        $isProf = Auth::id() == $profID;
        if(!$isProf && $appointment->users()->whereId(Auth::id())->first() == null) return response()->json(['message' => 'Unauthorized'], 403);

        $appointment->fill($request->all());
        if(!$isProf) $appointment->is_accepted = false;

        $error = $appointment->checkValid($slot);
        if($error != null) {
            return response()->json(['message' => $error], 400);
        }

        $appointment->save();
        return $appointment;
    }

    public function leave($profID, $timeslotID, Request $request, $id){
        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $appointment = $slot->appointments()->whereId($id)->first();
        if($appointment == null) return response()->json(['message' => 'Not an appointment'], 404);

        if($appointment->users()->whereId(Auth::id())->first() == null) return response()->json(['message' => 'Unauthorized'], 403);

        $appointment->users()->whereId(Auth::id())->delete(); //fill($request->all());

        //$appointment->save();

        if($appointment->users()->count() == 0){
            Appointment::destroy($appointment->id);
            return response()->json(['message' => 'Deleted'], 200);
        }

        return $appointment;
    }

    public function invite($profID, $timeslotID, Request $request, $id){
        if(Auth::id() != $profID) return response()->json(['message' => 'Unauthorized'], 403);
        $validator = Validator::make($request->all(), [
            'invitee' => 'required|exists:users'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        $validated = $validator->validated();


        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $appointment = $slot->appointments()->whereId($id)->first();
        if($appointment == null) return response()->json(['message' => 'Not an appointment'], 404);

        $invitee = User::whereId($validated->invitee)->where('is_professor', true);
        if($invitee == null) return response()->json(['message' => 'invitee not a professor'], 400);

        $invitee->getInvitations()->attach($appointment);

        //$appointment->save();

        return $appointment;
    }

    public function add($profID, $timeslotID, Request $request, $id){
        $validator = Validator::make($request->all(), [
            'attendee' => 'required|exists:users'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        $validated = $validator->validated();

        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $appointment = $slot->appointments()->whereId($id)->first();
        if($appointment == null) return response()->json(['message' => 'Not an appointment'], 404);

        if($appointment->users()->whereId(Auth::id())->first() == null) return response()->json(['message' => 'Unauthorized'], 403);

        $attendee = User::whereId($validated->attendee)->where('is_professor', false);
        if($attendee == null) return response()->json(['message' => 'attendee is not a student'], 400);

        $attendee->appointments()->attach($appointment);

        return $appointment;
    }

    public function accept($profID, $timeslotID, Request $request, $id) {
        // TODO
        if(Auth::id() != $profID && !Auth::user()->is_admin) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $appointment = $slot->appointments()->whereId($id)->first();
        if($appointment == null) return response()->json(['message' => 'Not an appointment'], 404);

        $appointment->is_accepted = true;

        $appointment->save();
    }

    public function reject($profID, $timeslotID, Request $request, $id) {
        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string|min:1|max:1024',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        $validated = $validator->validated();


        if(Auth::id() != $profID && !Auth::user()->is_admin) return response()->json(['message' => 'Unauthorized'], 403);

        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $appointment = $slot->appointments()->whereId($id)->first();
        if($appointment == null) return response()->json(['message' => 'Not an appointment'], 404);
        
        $appointment->is_accepted = false;
        $appointment->rejection_reason = $validated["rejection_reason"];

        $appointment->save();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($profID, $timeslotID, $id)
    {
        if(Auth::id() != $profID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $slot->appointments()->destroy($id);
        return "ok";
    }
}
