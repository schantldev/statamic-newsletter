<?php

use Illuminate\Support\Facades\Route;

Route::namespace('\SchantlDev\Newsletter\Http\Controllers\CP')
    ->prefix('newsletter/')
    ->name('newsletter.')
    ->group(function () {
        Route::resource('newsletters', 'NewslettersController');
        Route::resource('subscribers', 'SubscribersController');

        Route::get('blueprint', 'BlueprintController@edit')->name('blueprint');
        Route::patch('blueprint', 'BlueprintController@update')->name('blueprint.update');

        Route::post('sendTestMail', 'NewslettersController@sendTest')->name('send_test');
        Route::post('sendTestMails', 'NewslettersController@sendTests')->name('send_tests');
        Route::post('send', 'NewslettersController@send')->name('send');
    });
