<?php

namespace SchantlDev\Newsletter\Mail;

use SchantlDev\Newsletter\Models\Newsletter as NewsletterModel;
use SchantlDev\Newsletter\Models\Subscriber;

class Newsletter extends NewsletterMailable
{
    public function __construct(public readonly NewsletterModel $newsletter, public readonly Subscriber $subscriber)
    {
        parent::__construct();

        $this->fillNewsletterData($this->newsletter->newsletter_builder);
        $this->initSubscriptionLinks($this->subscriber);
        $this->initTracking($this->newsletter);
    }

    public function build(): static
    {
        return $this->view('newsletter::newsletter')
            ->subject($this->newsletter->subject)
            ->to($this->subscriber->email);
    }
}
