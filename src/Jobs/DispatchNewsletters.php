<?php

namespace SchantlDev\Newsletter\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use SchantlDev\Newsletter\Data\Newsletter;
use SchantlDev\Newsletter\Mail\Newsletter as NewsletterMailable;

class DispatchNewsletters implements ShouldQueue
{
    private $newsletter;
    private $subscribers;

    public function __construct(Newsletter $newsletter, $subscribers)
    {
        $this->newsletter = $newsletter;
        $this->subscribers = $subscribers;
    }

    public function handle()
    {
        $time = $this->newsletter->sent() ? Carbon::parse($this->newsletter->sent()) : now();

        foreach ($this->subscribers as $subscriber) {
            Mail::later($time, new NewsletterMailable($this->newsletter, $subscriber));
        }
    }
}
