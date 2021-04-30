<?php

namespace SchantlDev\Newsletter\Actions;

use SchantlDev\Newsletter\Data\Newsletter;
use SchantlDev\Newsletter\Jobs\DispatchNewsletters;
use SchantlDev\Newsletter\Models\Subscriber;

class SendTestMails
{
    private $newsletter;
    private $test_subscribers;
 
    public function __construct(Newsletter $newsletter)
    {
        $this->newsletter = $newsletter;
        $this->test_subscribers = Subscriber::where('active', true)->where('tester', true)->get();
    }

    public function execute()
    {
        dispatch(new DispatchNewsletters($this->newsletter, $this->test_subscribers));
    }
}
