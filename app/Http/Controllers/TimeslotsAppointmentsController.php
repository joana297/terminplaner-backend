<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Timeslot;
use App\Models\User;
use App\Http\Requests\PostTimeslotsAppointmentRequest;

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
        $user = User::whereId($profID)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);

        $slot = $user->timeslots()->whereId($timeslotID)->first();
        if($slot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $appointment = new Appointment();
        $appointment->fill($request->all());
        $appointment->is_accepted = false;
        $appointment->rejection_reason = null;
        $timeslot->appointments()->save($appointment);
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

        $appointment->fill($request->all());

        // TODO: checks

        $appointment->save();
        return $appointment;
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

        $slot->appointments()->destroy($id);
        return "ok";
    }
}
