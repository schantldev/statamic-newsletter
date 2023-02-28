<?php

namespace SchantlDev\Newsletter\Actions;

use Exception;
use SchantlDev\Newsletter\Models\Subscriber;

class UpdateSubscriber
{
    private $subscriber;
    private $data;

    public function __construct(Subscriber $subscriber, $data)
    {
        $this->subscriber = $subscriber;
        $this->data = $data;
    }

    public function execute()
    {
        $this->subscriber->fill($this->data);
        $this->subscriber->active = $this->data['active'];
        $this->subscriber->save();
    }
}
