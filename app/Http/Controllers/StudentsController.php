<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Http\Requests\PostStudentRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;#

class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //TODO do not send all users, rather add a "search query" parameter, where only a portion will be added
        if(!Auth::user()->is_admin) return response()->json(['message' => 'Unauthorized'], 403);
        return User::where('is_professor', false)->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PostStudentRequest $request)
    {
        if(!Auth::user()->is_admin) return response()->json(['message' => 'Unauthorized'], 403);
        $user = new User();
        $user->fill($request->all());
        $user->is_admin = false;
        $user->is_pending = true;
        $user->is_professor = false;
        $user->email_notifications = false;
        $user->needs_password_change = false;
        $user->save();
        $user->sendEmailVerificationNotification();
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
        if(Auth::id() != $id && !Auth::user()->is_admin) return response()->json(['message' => 'Unauthorized'], 403);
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
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'email' => 'string|email|max:255|unique:users|ends_with:@hof-university.de',
            'password' => 'string|min:8',
            'faculty' => 'string|min:1|max:64',
            'email_notifications' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        if(Auth::id() != $id && !Auth::user()->is_admin) return response()->json(['message' => 'Unauthorized'], 403);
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
        if(Auth::id() != $id && !Auth::user()->is_admin) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::whereId($id)->where('is_professor', false)->first();
        if($user == null) return response()->json(['message' => 'Not a student']);
        User::destroy($id);
        return "ok";
    }
}
