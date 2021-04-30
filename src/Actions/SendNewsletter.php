<?php

namespace SchantlDev\Newsletter\Actions;

use SchantlDev\Newsletter\Data\Newsletter;
use SchantlDev\Newsletter\Jobs\DispatchNewsletters;
use SchantlDev\Newsletter\Models\Subscriber;

class SendNewsletter
{
    private $newsletter;
    private $subscribers;
 
    public function __construct(Newsletter $newsletter)
    {
        $this->newsletter = $newsletter;
        $this->subscribers = Subscriber::where('active', true)->get();
    }

    public function execute()
    {
        $this->newsletter->receipients($this->subscribers->count());
        $this->newsletter->save();

        dispatch(new DispatchNewsletters($this->newsletter, $this->subscribers));
    }
}
