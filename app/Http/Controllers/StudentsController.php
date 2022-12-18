<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return User::where('is_professor', false)->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PostUserRequest $request)
    {
        $user = new User();
        $user->fill($request->all());
        $user->is_pending = true;
        $user->is_professor = false;
        $user->email_notifications = false;
        $user->needs_password_change = false;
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
        $user = User::whereId($id)->where('is_professor', false)->first();
        if($user == null) return response()->json(['message' => 'Not a student'], 404);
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
        $user = User::whereId($id)->where('is_professor', false)->first();
        if($user == null) return response()->json(['message' => 'Not a student'], 404);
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
        $user = User::whereId($id)->where('is_professor', false)->first();
        if($user == null) return response()->json(['message' => 'Not a student']);
        User::destroy($id);
        return "ok";
    }
}
