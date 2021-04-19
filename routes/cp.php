<?php

use Illuminate\Support\Facades\Route;

Route::namespace('\SchantlDev\Newsletters\Http\Controllers\CP')
    ->prefix('newsletter/')
    ->name('newsletter.')
    ->group(function () {
        Route::resource('/newsletters', 'NewslettersController');
        Route::resource('/subscribers', 'SubscribersController');
    });
