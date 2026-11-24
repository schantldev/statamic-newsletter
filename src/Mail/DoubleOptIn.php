<?php

namespace SchantlDev\Newsletter\Mail;

use SchantlDev\Newsletter\Models\Subscriber;
use SchantlDev\Newsletter\Newsletter as Addon;
use Statamic\Facades\Fieldset;
use Statamic\Fields\Value;
use Statamic\Support\Arr;

class DoubleOptIn extends NewsletterMailable
{
    public string $activationLink;

    public Value $newsletterBuilder;

    public string $newsletterType = 'double_opt_in';

    public function __construct(public readonly Subscriber $subscriber)
    {
        parent::__construct();

        $content = ['newsletter_builder' => Arr::get(Addon::settings()->raw(), 'double_opt_in_content.newsletter_builder', [])];
        $fieldsetValues = Fieldset::find('newsletter::newsletter_builder')->fields()->addValues($content)->augment()->values();
        $this->newsletterBuilder = $fieldsetValues->get('newsletter_builder');

        $this->activationLink = route('newsletter.subscriber_activation', [
            'email' => $this->subscriber->email,
            'token' => $this->subscriber->security_token
        ]);
    }

    public function build(): static
    {
        return $this->view('newsletter::newsletter')
            ->subject($this->settings->get('double_opt_in_subject'))
            ->to($this->subscriber->email);
    }
}
