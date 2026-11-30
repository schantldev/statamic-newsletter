<?php

namespace SchantlDev\Pigeon\Actions;

use Illuminate\Support\Facades\Mail;
use SchantlDev\Pigeon\Models\Subscriber;
use SchantlDev\Pigeon\Mail\DoubleOptIn;

class SendDoubleOptIn
{
    public function __invoke(Subscriber $subscriber): void
    {
        Mail::send(new DoubleOptIn($subscriber));
    }
}
