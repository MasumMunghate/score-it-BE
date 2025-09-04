<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MasterController;

//Admin Side panel 
Route::prefix('auth')->group( function(){
    Route::post('/registration', [AuthController::class, 'register']);//organizer registration 
    Route::post('/general-info', [AuthController::class, 'generalInfo']);


});

// Master API 
Route::prefix('master')->group(function (){
    Route::post('/add-sport' ,[MasterController::class, 'addSport']);
});