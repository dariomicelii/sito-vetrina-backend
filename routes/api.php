<?php

use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\ContactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get("projects", [ProjectController::class, "index"]);
Route::get("projects/{project}", [ProjectController::class, "show"]);
Route::post("/contact", [ContactController::class, "send"]);