<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Notification;
use App\Http\Requests\PostNotificationRequest;
use Illuminate\Support\Facades\Auth;

class NotificationsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($userID)
    {
        if(Auth::id() != $userID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::find($userID);
        if($user == null) return response()->json(['message' => 'Not a user'], 404);
        return $user->notifications()->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($userID, PostNotificationRequest $request)
    {
        if(Auth::id() != $userID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::find($userID);
        if($user == null) return response()->json(['message' => 'Not a user'], 404);

        $not = new Notification();
        $not->fill($request->all());
        $not->is_read = false;
        $user->notifications()->save($not);
        return $not;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($userID, $id)
    {
        if(Auth::id() != $userID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::find($userID);
        if($user == null) return response()->json(['message' => 'Not a user'], 404);
        return $user->notifications()->whereId($id)->first();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($userID, Request $request, $id)
    {
        if(Auth::id() != $userID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::find($userID);
        if($user == null) return response()->json(['message' => 'Not a user'], 404);
        $not = $user->notifications()->whereId($id)->first();
        if($not == null) return response()->json(['message' => 'Not a notification']);
        $not->update($request->all());
        return $not;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($userID, $id)
    {
        if(Auth::id() != $userID) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::find($userID);
        if($user == null) return response()->json(['message' => 'Not a user'], 404);

        $not = $user->notifications()->whereId($id)->first();
        if($not == null) return "ok";

        Notification::destroy($not->id);
        return "ok";
    }
}
