<?php

namespace SchantlDev\Newsletter\Actions;

use Exception;
use SchantlDev\Newsletter\Models\Subscriber;

class Unsubscribe
{
    public function __invoke(Subscriber $subscriber): void
    {
        $subscriber->update(['active' => false]);
    }
}
