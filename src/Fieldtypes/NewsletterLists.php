<?php

namespace SchantlDev\Newsletter\Fieldtypes;

use Override;
use SchantlDev\Newsletter\Models\NewsletterList;
use Statamic\Fieldtypes\Checkboxes;

class NewsletterLists extends Checkboxes
{
    protected $icon = 'fieldtype-list';
    protected $selectable = false;

    protected $selectableInForms = true;

    #[Override]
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

    #[Override]
    protected function configFieldItems(): array
    {
        return [];
    }

    #[Override]
    public function extraRenderableFieldData(): array
    {
        return [
            'options' => collect($this->getOptions())
                ->mapWithKeys(fn ($option) => [$option['key'] => [
                        ...NewsletterList::find($option['key'])->only(['name', 'description']),
                    ]])
                ->all(),
        ];
    }
}
