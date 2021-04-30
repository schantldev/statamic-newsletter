<?php

namespace SchantlDev\Newsletter\Actions;

use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use SchantlDev\Newsletter\Exceptions\DuplicateEntryException;
use SchantlDev\Newsletter\Models\Subscriber;

class CreateSubscriber
{
    private $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function execute()
    {
        try {
            $subscriber = Subscriber::create(array_merge($this->data, [
                'security_token' => Str::random(12),
                'active' => !config('newsletter.double_opt_in', false)
            ]));

            if (config('newsletter.double_opt_in', false)) {
                (new SendDoubleOptIn($subscriber))->execute();
            }
        } catch (QueryException $e) {
            $errorCode = $e->errorInfo[1];
            if ($errorCode == 1062) {
                throw new DuplicateEntryException();
            }
        }
    }
}
