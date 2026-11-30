<?php

namespace SchantlDev\Pigeon\Mail;

use SchantlDev\Pigeon\Models\Subscriber;
use SchantlDev\Pigeon\Newsletter as Addon;
use Statamic\Support\Arr;

class DoubleOptIn extends NewsletterMailable
{
    public string $activationLink;

    public string $newsletterType = 'double_opt_in';

    public function __construct(public readonly Subscriber $subscriber)
    {
        parent::__construct();

        $content = Arr::get(Addon::settings()->raw(), 'double_opt_in_content.newsletter_builder', []);

        $this->fillNewsletterData($content);
        $this->initSubscriptionLinks($this->subscriber);
    }

    public function build(): static
    {
        return $this->view('newsletter::newsletter')
            ->subject($this->settings->get('double_opt_in_subject'))
            ->to($this->subscriber->email);
    }
}
