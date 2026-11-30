<?php

namespace SchantlDev\Newsletter\Actions;

use Illuminate\Support\Facades\Mail;
use SchantlDev\Newsletter\Models\Subscriber;
use SchantlDev\Newsletter\Mail\DoubleOptIn;

class SendDoubleOptIn
{
    public function __invoke(Subscriber $subscriber): void
    {
        Mail::send(new DoubleOptIn($subscriber));
    }
}
