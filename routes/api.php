<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MasterController;

//Admin Side panel 
Route::prefix('auth')->controller(AuthController::class)->group( function(){
    Route::post('/registration', [AuthController::class, 'register']);//organizer registration 
    Route::post('/general-info', [AuthController::class, 'generalInfo']);
    Route::post('/organizer-payment','organizerPayment'); //Payment
    Route::post('/webhook','webhook');
    Route::post('/verify-paymnet' , 'verifyPayment');


});

// Master API 
Route::prefix('master')->controller(MasterController::class)->group(function (){
    Route::post('/add-sport' ,'addSport');//sport
    Route::post('/sport-type' , 'sportType'); //sport Type
    Route::post('/entry-type', 'entryType'); //entry type
    Route::post('/sub-entry-type','subEntryType'); //Sub entry Type
    Route::post('/event-format','eventFormats'); //Event formats
    Route::post('/age-category' , 'ageCaterory');
    Route::post('/weight-category','weightCategory');
    Route::post('/gendar-participant','gendarParticipant');

});