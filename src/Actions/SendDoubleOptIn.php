<?php

namespace SchantlDev\Newsletter\Actions;

use Illuminate\Support\Facades\Mail;
use SchantlDev\Newsletter\Models\Subscriber;
use SchantlDev\Newsletter\Mail\DoubleOptIn;

class SendDoubleOptIn
{
    private $subscriber;

    public function __construct(Subscriber $subscriber)
    {
        $this->subscriber = $subscriber;
    }

    public function execute()
    {
        Mail::send(new DoubleOptIn($this->subscriber));
    }
}
