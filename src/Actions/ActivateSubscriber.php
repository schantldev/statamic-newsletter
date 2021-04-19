<?php

namespace SchantlDev\Newsletter\Actions;

use Exception;
use SchantlDev\Newsletter\Models\Subscriber;

class ActivateSubscriber
{
    private $subscriber;

    public function __construct(Subscriber $subscriber)
    {
        $this->subscriber = $subscriber;
    }

    public function execute()
    {
        $this->subscriber->active = true;
        $this->subscriber->save();
    }
}
