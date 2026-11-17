<?php

namespace SchantlDev\Newsletter\Actions;

use SchantlDev\Newsletter\Models\Subscriber;

class UpdateSubscriber
{

    public function __invoke(Subscriber $subscriber, array $data, ?array $newsletterLists): void
    {
        $subscriber->fill($data)->save();

        if ($newsletterLists) $subscriber->lists()->sync($newsletterLists);
    }
}
