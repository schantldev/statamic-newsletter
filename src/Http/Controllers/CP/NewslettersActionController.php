<?php

namespace SchantlDev\Newsletter\Http\Controllers\CP;

use SchantlDev\Newsletter\Models\Newsletter;
use Statamic\Http\Controllers\CP\ActionController;

class NewslettersActionController extends ActionController
{
    protected static string $key = 'newsletters';

    protected function getSelectedItems($items, $context)
    {
        return $items->map(function ($item) {
            return Newsletter::find($item);
        });
    }
}