<?php

namespace SchantlDev\Newsletter\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use SchantlDev\Newsletter\Models\Subscriber;
use Statamic\Facades\GlobalSet;
use Statamic\Fields\Value;

class DoubleOptIn extends Mailable
{
    use Queueable, SerializesModels;

    private $subscriber;
    private $translations;
    private $activation_link;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Subscriber $subscriber)
    {
        $this->subscriber = $subscriber;
        $this->translations = collect(GlobalSet::findByHandle('newsletter')->in($this->subscriber->site_handle)->toAugmentedArray())
            ->map(function ($value) {
                if ($value instanceof Value) {
                    return $value->value();
                }
                return $value;
            });

        $this->activation_link = route('newsletter::subscriber_activation', [
            'email' => $this->subscriber->email,
            'token' => $this->subscriber->security_token
        ]);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view(
            'mail.double_opt_in',
            [
                'subscriber' => $this->subscriber,
                'translations' => $this->translations,
                'link' => $this->activation_link
            ]
        )->subject($this->translations->get('subject'))
        ->to($this->subscriber->email);
    }
}
