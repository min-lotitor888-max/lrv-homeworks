<?php

use App\Http\Controllers\GroupController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('groups', GroupController::class)
    ->only(['index', 'create', 'store', 'show']);

Route::resource('groups.students', StudentController::class)
    ->only(['create', 'store', 'show'])
    ->scoped();
