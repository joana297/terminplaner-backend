<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Timeslot;
use App\Http\Requests\PostTimeslotRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TimeslotsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($profID)
    {
        $user = User::find($profID);
        if($user == null || !$user->is_professor) return response()->json(['message' => 'Not a professor'], 404);
        return $user->timeslots()->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($profID, PostTimeslotRequest $request)
    {
        if(Auth::id() != $profID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::find($profID);
        if($user == null || !$user->is_professor) return response()->json(['message' => 'Not a professor'], 404);

        $slot = new Timeslot();
        $slot->fill($request->all());

        $slotError = $slot->checkValid($user);
        if($slotError != null){
            return response()->json(['message' => $slotError], 400);
        }

        #if($slot->from->getTimestamp() > $slot->to->getTimestamp()) {
        #    return response()->json(['message' => 'To is before from'], 400);
        #}

        $user->timeslots()->save($slot);
        return $slot;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($profID, $id)
    {
        $user = User::find($profID);
        if($user == null || !$user->is_professor) return response()->json(['message' => 'Not a professor'], 404);
        $slot = $user->timeslots()->whereId($id)->first();
        if($slot == null) return response()->json(['message' => 'Not a slot'], 404);
        return $slot;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($profID, Request $request, $id)
    {
        if(Auth::id() != $profID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::find($profID);
        if($user == null || !$user->is_professor) return response()->json(['message' => 'Not a professor'], 404);
        $slot = $user->timeslots()->whereId($id)->first();
        if(!$slot) return response()->json(['message' => 'Not a slot']);

        $slot->fill($request->all());

        $slotError = $slot->checkValid($user);
        if($slotError != null){
            return response()->json(['message' => $slotError], 400);
        }

        #if($slot->from->getTimestamp() > $slot->to->getTimestamp()) {
        #    return response()->json(['message' => 'To is before from'], 400);
        #}

        $slot->save();
        return $slot;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($profID, Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string|min:1|max:1024',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        $validated = $validator->validated();

        if(Auth::id() != $profID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::find($profID);
        if($user == null || !$user->is_professor) return response()->json(['message' => 'Not a professor'], 404);
        $slot = $user->timeslots()->whereId($id)->first();
        if($slot == null) response()->json(['message' => 'Already deleted']);

        foreach($slot->appointments()->get() as $appointment) {
            $appointment->notifyRejection($validated['rejection_reason']);
        }

        Timeslot::destroy($slot->id);
        return response()->json(['message' => 'Deleted']);
    }
}
