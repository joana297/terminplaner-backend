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
        // TODO: add invited appointments
        if(Auth::id() != $studentID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::whereId($studentID)->where('is_professor', false)->first();
        if($user == null) return response()->json(['message' => 'Not a student'], 404);
        return $user->appointments()->get();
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

}
