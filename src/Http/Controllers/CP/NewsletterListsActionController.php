<?php

namespace SchantlDev\Pigeon\Http\Controllers\CP;

use SchantlDev\Pigeon\Models\NewsletterList;
use Statamic\Http\Controllers\CP\ActionController;

class NewsletterListsActionController extends ActionController
{
    protected static string $key = 'newsletter_lists';

    protected function getSelectedItems($items, $context)
    {
        return $items->map(function ($item) {
            return NewsletterList::find($item);
        });
    }
}
