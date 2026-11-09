<?php

namespace SchantlDev\Newsletter\Actions;

use SchantlDev\Newsletter\Models\Subscriber;

class ActivateSubscriber
{

    public function __invoke(Subscriber $subscriber): void
    {
        $subscriber->update(['active' => true]);
    }
}
