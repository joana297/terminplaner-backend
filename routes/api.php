<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfessorsController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\TimeslotsController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\TimeslotsAppointmentsController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    $user = $request->user();
    $array = $user->toArray();
    $array['is_pending'] = $user->is_pending;
    $array['needs_password_change'] = $user->needs_password_change;
    $array['has_verified_email'] = $user->hasVerifiedEmail();
    return $array;
});

//TODO notification email -> via userstories

Route::middleware(['auth:sanctum', 'pending', 'verified'])->apiResource('professors', ProfessorsController::class);
Route::middleware(['auth:sanctum', 'pending', 'verified'])->apiResource('professors.timeslots', TimeslotsController::class);
Route::middleware(['auth:sanctum', 'pending', 'verified'])->apiResource('professors.timeslots.appointments', TimeslotsAppointmentsController::class);
Route::middleware(['auth:sanctum', 'pending', 'verified'])->apiResource('professors.notifications', NotificationsController::class);
Route::middleware(['auth:sanctum', 'pending', 'verified'])->apiResource('professors.appointments', AppointmentsController::class, [
    'only' => ['index']
]);

Route::middleware(['auth:sanctum', 'pending', 'verified'])->apiResource('students', StudentsController::class);
Route::middleware(['auth:sanctum', 'pending', 'verified'])->apiResource('students.appointments', AppointmentsController::class, [
    'only' => ['index']
]);


Route::middleware(['auth:sanctum', 'pending', 'verified'])->apiResource('students.notifications', NotificationsController::class);
// public function leave($profID, $timeslotID, Request $request, $id){
Route::middleware(['auth:sanctum', 'pending', 'verified'])->post('/professors/{profID}/timeslots/{timeslotID}/appointments/{id}/leave', [TimeslotsAppointmentsController::class, 'leave']);
Route::middleware(['auth:sanctum', 'pending', 'verified'])->post('/professors/{profID}/timeslots/{timeslotID}/appointments/{id}/accept', [TimeslotsAppointmentsController::class, 'accept']);
Route::middleware(['auth:sanctum', 'pending', 'verified'])->post('/professors/{profID}/timeslots/{timeslotID}/appointments/{id}/reject', [TimeslotsAppointmentsController::class, 'reject']);
Route::middleware(['auth:sanctum', 'pending', 'verified'])->post('/professors/{profID}/timeslots/{timeslotID}/appointments/{id}/invite', [TimeslotsAppointmentsController::class, 'invite']);
Route::middleware(['auth:sanctum', 'pending', 'verified'])->post('/professors/{profID}/timeslots/{timeslotID}/appointments/{id}/add', [TimeslotsAppointmentsController::class, 'add']); //add Attendee


//Route::middleware(’auth:sanctum’)−>post(’/user’, [UserController::class, ’user’]);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware(['auth:sanctum'])->post('/password', [AuthController::class, 'changePassword']);
