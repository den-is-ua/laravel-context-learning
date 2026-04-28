<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AddContext;

Route::get('/', function () {
    Log::info('HomePage');
    return view('welcome');
})->middleware(AddContext::class);
