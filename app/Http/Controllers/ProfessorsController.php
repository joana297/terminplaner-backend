<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Http\Requests\PostUserRequest;

class ProfessorsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return User::where('is_professor', true)->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PostUserRequest $request)
    {
        //TODO admin only
        $user = new User();
        $user->fill($request->all());
        $user->is_professor = false;
        $user->is_pending = false;
        $user->email_notifications = false;
        $user->needs_password_change = true;
        // TODO: send verification email
        return $user;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::whereId($id)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);
        return $user;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //TODO only Professor and only admin
        if(Auth::id() != $id) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::whereId($id)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);
        $user->update($request->all());
        return $user;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //TODO admin only
        $user = User::whereId($id)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);
        User::destroy($id);
        return "ok";
    }
}
