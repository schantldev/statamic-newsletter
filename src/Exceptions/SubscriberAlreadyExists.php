<?php

namespace SchantlDev\Newsletter\Exceptions;

use Exception;
use Throwable;

class SubscriberAlreadyExists extends Exception
{
    public function __construct($message = 'newsletter::subscriber.already_exists', $code = 0, ?Throwable $previous = null)
    {
        parent::__construct(__($message), $code, $previous);
    }
}
