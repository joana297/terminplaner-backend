<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Timeslot;
use App\Models\User;
use App\Http\Requests\PostTimeslotsAppointmentRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use Illuminate\Validation\Rule;

class TimeslotsAppointmentsController extends Controller
{

    static $multipleStudentsAllowed = ['Klausurbesprechung'];
    static $multipleStudentsCount = 3;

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
        if(!Auth::user()->is_admin && Auth::user()->is_professor) return response()->json(['message' => 'Unauthorized'], 403);

        $attendee = Auth::user();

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

        $timeError = $appointment->checkAtLeast24Hours();
        if($timeError != null) {
            return response()->json(['message' => $timeError], 400);
        }

        $slot->appointments()->save($appointment);
        $attendee->appointments()->attach($appointment);

        $user->sendNotification("Termin erstellt", "Es wurde ein neuer Termin von $attendee->name erstellt");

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

        $timeError = $appointment->checkAtLeast24Hours();
        if($timeError != null) {
            return response()->json(['message' => $timeError], 400);
        }

        $appointment->save();

        if($isProf) {
            foreach($appointment->users()->get() as $attendee) {
                $attendee->sendNotification("Termin geändert", "Es wurde gab eine Änderung am Termin bei $user->name");
            }
        }else {
            $attendee = Auth::user();
            $user->sendNotification("Terminänderung angefordert", "Es wurde eine Änderung am Termin von $attendee->name beantragt");
        }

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

        $appointment->users()->whereId(Auth::id())->detach(); //fill($request->all());

        //$appointment->save();

        if($appointment->users()->count() == 0){
            Appointment::destroy($appointment->id);
            $user->sendNotification("Termin gelöscht", "Es wurde ein Termin gelöscht, da es keine Teilnehmer mehr gibt");
            return response()->json(['message' => 'Deleted'], 200);
        }

        return $appointment;
    }

    public function invite($profID, $timeslotID, Request $request, $id){
        if(Auth::id() != $profID) return response()->json(['message' => 'Unauthorized'], 403);

        $validator = Validator::make($request->all(), [
            'invitee' => [
                'required',
                Rule::exists('users', 'id'),
            ],#'required|exists:App\Models\User'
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

        $invitee = User::whereId($validated["invitee"])->where('is_professor', true)->first();
        if($invitee == null) return response()->json(['message' => 'invitee not a professor'], 400);

        $invitee->getInvitations()->save($appointment);

        $invitee->sendNotification("Einladung zum Termin", "Sie wurden von $user->name eingeladen, an einem Termin teilzunehmen");

        return $appointment;
    }

    public function add($profID, $timeslotID, Request $request, $id){
        if (Auth::user()->is_professor)
            return response()->json(['message' => 'Unauthorized'], 403);

        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $appointment = $slot->appointments()->whereId($id)->first();
        if($appointment == null) return response()->json(['message' => 'Not an appointment'], 404);

        if(!in_array($appointment->timeslot()->first()->category, TimeslotsAppointmentsController::$multipleStudentsAllowed)) {
            return response()->json(['message' => 'Multiple students not allowed'], 400);
        }

        if($appointment->users()->whereId(Auth::id())->first() != null) return response()->json(['message' => 'Already an attendee'], 400);

        if($appointment->users()->count() >= TimeslotsAppointmentsController::$multipleStudentsCount) {
            return response()->json(['message' => 'Too many attendees'], 400);
        }

        $attendee = Auth::user();
        $attendee->appointments()->attach($appointment);

        return $appointment;
    }

    public function accept($profID, $timeslotID, Request $request, $id) {
        if(Auth::id() != $profID && !Auth::user()->is_admin) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $appointment = $slot->appointments()->whereId($id)->first();
        if($appointment == null) return response()->json(['message' => 'Not an appointment'], 404);

        $checkValidReturnCode = $appointment->checkValid($slot);
        if($checkValidReturnCode != null){
            return response()->json(['message' => $checkValidReturnCode], 400);
        }

        $appointment->is_accepted = true;

        $appointment->save();

        foreach($appointment->users()->get() as $attendee) {
            $attendee->sendNotification("Termin akzeptiert", "Der Termin bei $user->name wurde akzeptiert");
        }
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

        foreach($appointment->users()->get() as $attendee) {
            $attendee->sendNotification("Termin abgelehnt", "Der Termin bei $user->name wurde abgelehnt");
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($profID, $timeslotID, $id)
    {
        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $appointment = Appointment::whereId($id)->first();

        if(Auth::id() != $profID && $appointment->users()->whereId(Auth::id())->first() == null) return response()->json(['message' => 'Unauthorized'], 403);

        if ($appointment != null) {
            $user->sendNotification("Termin gelöscht", "Ein Termin wurde gelöscht");
            foreach ($appointment->users()->get() as $attendee) {
                $attendee->sendNotification("Termin gelöscht", "Der Termin bei $user->name wurde gelöscht");
            }
        }

        $slot->appointments()->first()->destroy($id);

        return "ok";
    }
}
