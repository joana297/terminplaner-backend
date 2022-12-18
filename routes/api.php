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
    return $request->user();
});

Route::apiResource('professors', ProfessorsController::class);
Route::apiResource('professors.timeslots', TimeslotsController::class);
Route::apiResource('professors.timeslots.appointments', TimeslotsAppointmentsController::class);
Route::apiResource('professors.notifications', NotificationsController::class);
Route::apiResource('students', StudentsController::class);
Route::apiResource('students.appointments', AppointmentsController::class);
Route::apiResource('students.notifications', NotificationsController::class);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// TODO Invite professor to appointment
// TODO Add attendee to appointment
