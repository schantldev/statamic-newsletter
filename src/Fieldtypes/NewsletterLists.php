<?php

namespace SchantlDev\Newsletter\Fieldtypes;

use SchantlDev\Newsletter\Models\NewsletterList;
use Statamic\Fieldtypes\Checkboxes;

class NewsletterLists extends Checkboxes
{
    protected $icon = 'fieldtype-list';
    protected $selectable = false;

    protected function getOptions(): array
    {
        return NewsletterList::query()
            ->orderBy('name')
            ->get()
            ->map(fn (NewsletterList $list) => [
                'key' => $list->id,
                'value' => $list->name,
            ])
            ->all();
    }
}
