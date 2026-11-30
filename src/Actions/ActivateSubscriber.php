<?php

namespace SchantlDev\Pigeon\Actions;

use SchantlDev\Pigeon\Models\Subscriber;

class ActivateSubscriber
{

    public function __invoke(Subscriber $subscriber): void
    {
        $subscriber->update(['active' => true]);
    }
}
