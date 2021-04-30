<?php

namespace SchantlDev\Newsletter\Actions;

use Illuminate\Support\Facades\Mail;
use SchantlDev\Newsletter\Data\Newsletter;
use SchantlDev\Newsletter\Mail\Newsletter as NewsletterMailable;
use SchantlDev\Newsletter\Mail\TestMail;
use SchantlDev\Newsletter\Models\Subscriber;

class SendTestMail
{
    private $newsletter;
    private $email;
 
    public function __construct(Newsletter $newsletter, $email)
    {
        $this->newsletter = $newsletter;
        $this->email = $email;
    }

    public function execute()
    {
        $subscriber = Subscriber::where('email', $this->email)->where('active', true)->first();

        if ($subscriber === null) {
            Mail::send(new TestMail($this->newsletter, $this->email));
        } else {
            Mail::send(new NewsletterMailable($this->newsletter, $subscriber));
        }
    }
}
