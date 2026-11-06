<?php

namespace SchantlDev\Newsletter;

use Illuminate\Support\Facades\Route;
use SchantlDev\Newsletter\Http\Controllers\SubscriptionController;

Route::get('api/newsletter/subscribers/activate', [SubscriptionController::class, 'activate'])->name('newsletter.subscriber_activation');
Route::get('api/newsletter/subscribers/deactivate', [SubscriptionController::class, 'deactivate'])->name('newsletter.subscriber_deactivation');
Route::resource('api/newsletter/subscribers', SubscriptionController::class)->except(['index', 'create', 'edit']);
