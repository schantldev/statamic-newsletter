<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

namespace SchantlDev\Newsletter;

use Illuminate\Support\Facades\Route;

Route::get('api/newsletter/subscribers/activate', 'SubscribersController@activate')->name('newsletter.subscriber_activation');
Route::get('api/newsletter/subscribers/deactivate', 'SubscribersController@deactivate')->name('newsletter.subscriber_deactivation');
Route::resource('api/newsletter/subscribers', 'SubscribersController')->except(['index', 'create', 'edit']);
