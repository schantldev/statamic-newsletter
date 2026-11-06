<?php

namespace SchantlDev\Newsletter\Http\Controllers\CP;

use SchantlDev\Newsletter\Models\Subscriber;
use Statamic\Http\Controllers\CP\ActionController;

class SubscribersActionController extends ActionController
{
    protected static string $key = 'subscribers';

    protected function getSelectedItems($items, $context)
    {
        return $items->map(function ($item) {
            return Subscriber::find($item);
        });
    }
}