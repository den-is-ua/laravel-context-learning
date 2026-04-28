<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AddContext;
use App\Jobs\HandleHomePage;
use Illuminate\Support\Facades\Context;

Route::get('/', function () {
    Log::info('HomePage');
    
    Context::add('page', 'HomePage');
    HandleHomePage::dispatch();
    return view('welcome');
})->middleware(AddContext::class);
