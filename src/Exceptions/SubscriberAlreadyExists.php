<?php

namespace SchantlDev\Newsletter\Exceptions;

use Exception;
use Throwable;

class SubscriberAlreadyExists extends Exception
{
    public function __construct($message = "Subscriber already exists", $code = 0, ?Throwable $previous = null)
    {
        parent::__construct();
    }
}
