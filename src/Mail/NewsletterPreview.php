<?php

namespace SchantlDev\Newsletter\Mail;

use SchantlDev\Newsletter\Models\Newsletter;
use SchantlDev\Newsletter\Models\Subscriber;

class NewsletterPreview extends NewsletterMailable
{
    public string $newsletterType = 'newsletter_preview';

    public ?Subscriber $subscriber = null;

    public function __construct(public readonly Newsletter $newsletter, private readonly string $sendToEmail, bool $resolveSubscriber = true)
    {
        parent::__construct();

        $this->fillNewsletterData($this->newsletter->newsletter_builder);

        if ($resolveSubscriber) {
            $this->subscriber = Subscriber::findActive($this->sendToEmail)->first();
            $this->subscriber && $this->newsletterType = 'newsletter';
        }
    }

    public function build(): static
    {
        return $this->view('newsletter::newsletter')
            ->subject($this->newsletter->subject)
            ->to($this->sendToEmail);
    }
}
