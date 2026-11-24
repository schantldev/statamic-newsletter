<?php

namespace SchantlDev\Newsletter;

use Illuminate\Support\Facades\Route;
use SchantlDev\Newsletter\Http\Controllers\SubscriptionController;

Route::get('api/newsletter/subscribers/activate', [SubscriptionController::class, 'activate'])->name('newsletter.subscriber_activation');
Route::get('api/newsletter/subscribers/deactivate', [SubscriptionController::class, 'deactivate'])->name('newsletter.subscriber_deactivation');
Route::get('api/newsletter/subscribers/deactivate-one-click', [SubscriptionController::class, 'deactivateOneClick'])->name('newsletter.subscriber_deactivation_one_click');
Route::get('api/newsletter/subscribers/manage', [SubscriptionController::class, 'manage'])->name('newsletter.subscriber_manage');
