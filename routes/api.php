<?php

use App\Http\Controllers\Api\v1\ContactMessageController;
use App\Http\Controllers\Api\v1\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->controller(PortfolioController::class)->group(function () {
    Route::get('projects', 'projects');
    Route::get('tags', 'tags');
    Route::get('attributes', 'attributes');
    Route::get('skills', 'skills');
    Route::get('partners', 'partners');
    Route::get('hobbies', 'hobbies');
});

Route::post('v1/contact_messages', [ContactMessageController::class, 'store'])
    ->middleware('throttle:5,1');
