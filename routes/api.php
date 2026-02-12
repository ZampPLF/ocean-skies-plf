<?php

use App\Http\Controllers\CrewMemberController;
use App\Http\Controllers\PayrollController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());

    Route::get('/crew', [CrewMemberController::class, 'index']);
    Route::post('/crew', [CrewMemberController::class, 'store']);

    Route::post('/payroll/run', [PayrollController::class, 'run']);
    Route::get('/payroll/{month}', [PayrollController::class, 'show']);
});
