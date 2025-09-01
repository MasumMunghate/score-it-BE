<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

//Admin Side panel 
Route::prefix('auth')->group( function(){
    Route::post('/registration', [AuthController::class, 'register']);//organizer registration 
    Route::post('/general-info', [AuthController::class, 'generalInfo']);

});