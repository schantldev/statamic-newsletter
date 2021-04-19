<?php

namespace SchantlDev\Newsletter\Exceptions;

use Exception;
use Throwable;

class DuplicateEntryException extends Exception
{
    public function __construct($message = "", $code = 0, ?Throwable $previous = null)
    {
        parent::__construct('duplicate entry found');
    }
}
