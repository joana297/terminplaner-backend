<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Timeslot;
use App\Models\Appointment;
use App\Http\Requests\PostAppointmentRequest;
use Illuminate\Support\Facades\Auth;

class AppointmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($studentID)
    {
        if(Auth::id() != $studentID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::whereId($studentID)->where('is_professor', false)->first();
        if($user == null) return response()->json(['message' => 'Not a student'], 404);
        return $user->appointments()->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($studentID, PostAppointmentRequest $request)
    {
        // TODO: maybe remove?
        if(Auth::id() != $studentID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::whereId($studentID)->where('is_professor', false)->first();
        if($user == null) return response()->json(['message' => 'Not a student'], 404);

        $timeslot = Timeslot::find($request->timeslot_id);
        if($timeslot == null) return response()->json(['message' => 'Not a timeslot'], 404);

        $appointment = new Appointment();
        $appointment->fill($request->all());
        $appointment->is_accepted = false;
        $appointment->rejection_reason = null;

        $appointmentError = $appointment->checkValid($timeslot);
        if($appointmentError != null){
            return response()->json(['message' => $appointmentError], 400);
        }

        $timeslot->appointments()->save($appointment);
        $user->appointments()->attach($appointment);

        $timeslot->user()->first()->sendNotification("Termin erstellt", "Es wurde ein neuer Termin von $user->name erstellt");

        return $appointment;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($studentID, $id)
    {
        if(Auth::id() != $studentID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::whereId($studentID)->where('is_professor', false)->first();
        if($user == null) return response()->json(['message' => 'Not a student'], 404);

        $appointment = $user->appointments()->find($id);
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
    public function update($studentID, Request $request, $id)
    {
        // TODO: maybe remove?
        if(Auth::id() != $studentID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::whereId($studentID)->where('is_professor', false)->first();
        if($user == null) return response()->json(['message' => 'Not a student'], 404);

        $appointment = $user->appointments()->find($id);
        if($appointment == null) return response()->json(['message' => 'Not an appointment'], 404);

        $appointment->fill($request->all());

        $appointmentError = $appointment->checkValid($appointment->timeslot()->first());
        if($appointmentError != null){
            return response()->json(['message' => $appointmentError], 400);
        }

        $appointment->save();
        return $appointment;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($studentID, $id)
    {
        // TODO: maybe remove?
        if(Auth::id() != $studentID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::whereId($studentID)->where('is_professor', false)->first();
        if($user == null) return response()->json(['message' => 'Not a student'], 404);

        $appointment = $user->appointments()->whereId($id)->first();
        if($appointment == null) return "ok";

        $user->appointments()->destroy($id);
        return "ok";
    }
}
