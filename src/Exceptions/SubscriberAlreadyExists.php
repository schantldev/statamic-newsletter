<?php

namespace SchantlDev\Pigeon\Exceptions;

use Exception;
use Throwable;

class SubscriberAlreadyExists extends Exception
{
    public function __construct($message = 'pigeon::subscriber.already_exists', $code = 0, ?Throwable $previous = null)
    {
        parent::__construct(__($message), $code, $previous);
    }
}
