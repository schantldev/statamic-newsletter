<?php

namespace SchantlDev\Newsletter;

use Illuminate\Support\AggregateServiceProvider;
use SchantlDev\Newsletter\Providers\AddonServiceProvider;
use SchantlDev\Newsletter\Providers\RouteServiceProvider;

class NewsletterServiceProvider extends AggregateServiceProvider
{
    /**
     * The provider class names.
     *
     * @var array
     */
    protected $providers = [
        AddonServiceProvider::class,
        RouteServiceProvider::class,
    ];
}
