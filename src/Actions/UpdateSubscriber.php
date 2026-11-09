<?php

namespace SchantlDev\Newsletter\Actions;

use SchantlDev\Newsletter\Models\Subscriber;

class UpdateSubscriber
{

    public function __invoke(Subscriber $subscriber, array $data): void
    {
        $subscriber->fill($data);
        $subscriber->save();
    }
}
