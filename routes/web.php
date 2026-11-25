<?php

namespace SchantlDev\Newsletter;

use Illuminate\Support\Facades\Route;
use SchantlDev\Newsletter\Http\Controllers\SubscriptionController;

Route::get('api/newsletter/subscription/activate', [SubscriptionController::class, 'activate'])->name('newsletter.subscription.activate');
Route::get('api/newsletter/subscription/deactivate', [SubscriptionController::class, 'cancel'])->name('newsletter.subscription.cancel');
Route::get('api/newsletter/subscription/deactivate-one-click', [SubscriptionController::class, 'cancelOneClick'])->name('newsletter.subscription.cancel-one-click');
Route::get('api/newsletter/subscription/manage', [SubscriptionController::class, 'manage'])->name('newsletter.subscription.manage');
