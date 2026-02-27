<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;

// Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('test', function () {
    return ['message' => 'This is a test route.'];
});


Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);


Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('user-get', [AuthController::class, 'getUser']);
    Route::post('user-add', [AuthController::class, 'addUser']);
    Route::put('user-update/{user}', [AuthController::class, 'updateUser']);
    Route::delete('user-delete/{user}', [AuthController::class, 'deleteUser']);
    Route::get('user-search/{name}', [AuthController::class, 'searchUser']);
});


