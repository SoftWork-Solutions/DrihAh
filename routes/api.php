<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/security/csp-report', function (Request $request) {
    Log::warning('CSP violation report', [
        'report' => $request->all(),
        'ip' => $request->ip(),
        'user_agent' => $request->userAgent(),
    ]);

    return response()->json(['status' => 'ok']);
})->middleware('throttle:60,1');
