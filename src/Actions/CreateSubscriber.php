<?php

namespace SchantlDev\Newsletter\Actions;

use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use SchantlDev\Newsletter\Exceptions\DuplicateEntryException;
use SchantlDev\Newsletter\Models\Subscriber;

class CreateSubscriber
{
    private array $data;
    private bool $manual;

    public function __construct($data, $manual = false)
    {
        $this->data = $data;
        $this->manual = $manual;
    }

    public function execute()
    {
        try {
            $manualActive = $this->manual ? $this->data['active'] : false;
            $subscriber = Subscriber::create(array_merge($this->data, [
                'security_token' => Str::random(12),
                'active' => ($manualActive || !config('newsletter.double_opt_in', false))
            ]));

            if (config('newsletter.double_opt_in', false) && $this->manual == false) {
                (new SendDoubleOptIn($subscriber))->execute();
            }
        } catch (QueryException $e) {
            // if the subscriber unsubscribed, just send a new confirmation mail for reactivation
            if ($subscriber = Subscriber::where('email', $this->data['email'])->first()) {
                if ($subscriber->active == false && config('newsletter.double_opt_in', false)) {
                    (new SendDoubleOptIn($subscriber))->execute();
                    return;
                } else {
                    $subscriber->active = true;
                    $subscriber->save();
                }
            }

            $errorCode = $e->errorInfo[1];
            if ($errorCode == 1062) {
                throw new DuplicateEntryException();
            }
        }
    }
}
