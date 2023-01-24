<?php

namespace App\Http\Controllers;

use App\Mail\ProfessorCreatedMail;
use Illuminate\Http\Request;

use App\Models\User;
use App\Http\Requests\PostProfessorRequest;
use Illuminate\Support\Facades\Auth;
use Faker\Generator as Faker;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;#

//TODO wenn appointments akzeptiert werden: ein Timeslot darf sich nicht mit einem anderen überschneiden -> alle appointments bei diesem timeslot, die sich mit dem akzeptierten appointment überschneiden, könnten gelöscht werden, sodass die Anzeige beim Dozenten garnicht erst was weirdes anzeigt. Es sei denn, dass appointments vom Professor zeitlich angepasst werden können, dann müssen diese Appointments noch dableiben und im Front-end eine Visuelle Lösung gefunden werden.

class ProfessorsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //TODO do not send all users, rather add a "search query" parameter, where only a portion will be added
        return User::where('is_professor', true)->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PostProfessorRequest $request)
    {
        if(!Auth::user()->is_admin) return response()->json(['message' => 'Unauthorized'], 403);
        $user = new User();
        $user->fill($request->all());
        $user->is_admin = false;
        $user->is_professor = true;
        $user->is_pending = false;
        $user->email_notifications = false;
        $user->needs_password_change = true;

        $fake = \Faker\Factory::create('en');
        $password = $fake->password(8,24);
        $user->password = Hash::make($password);

        $user->markEmailAsVerified();

        $user->save();

        Mail::to($user)->send(new ProfessorCreatedMail($user, $password));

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
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'email' => 'string|email|max:255|unique:users|ends_with:@hof-university.de',
            'password' => 'string|min:8',
            'faculty' => 'string|min:1|max:64'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 400);
        }

        if(Auth::id() != $id && !Auth::user()->is_admin) return response()->json(['message' => 'Unauthorized'], 403);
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
        if(!Auth::user()->is_admin) return response()->json(['message' => 'Unauthorized'], 403);
        $user = User::whereId($id)->where('is_professor', true)->first();
        if($user == null) return response()->json(['message' => 'Not a professor'], 404);
        User::destroy($id);
        return "ok";
    }
}
