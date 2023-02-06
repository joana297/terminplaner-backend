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
    public function index($userID)
    {
        if(Auth::id() != $userID) return response()->json(['message' => 'Unauthorized'], 403);

        $user = Auth::user();

        if($user->is_professor){
            $appointments = [];
            array_merge($appointments, $user->getInvitations()->get()->toArray());
            foreach($user->timeslots()->get() as $timeslot){
                array_merge($appointments, $timeslot->appointments()->get()->toArray());
            }
            return $appointments;
            //return $user->getInvitations()->get();
        }else{
            return $user->appointments()->get();
        }
    }
}
