<?php

namespace SchantlDev\Newsletter\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use SchantlDev\Newsletter\Data\Newsletter as NewsletterData;
use SchantlDev\Newsletter\Models\Subscriber;
use Statamic\Facades\GlobalSet;
use Statamic\Fields\Value;

class Newsletter extends Mailable
{
    use Queueable, SerializesModels;

    private $newsletter;
    private $subscriber;
    private $translations;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(NewsletterData $newsletter, Subscriber $subscriber)
    {
        $this->newsletter = $newsletter;
        $this->subscriber = $subscriber;

        $this->translations = collect(GlobalSet::findByHandle('newsletter')->in($this->subscriber->site_handle)->toAugmentedArray())
            ->map(function ($value) {
                if ($value instanceof Value) {
                    $value = $value->value();
                }

                $retVal = Str::of($value)
                    ->replace('DEACTIVATION_LINK', $this->subscriber->deactivationLink())
                    ->replace('USER_EMAIL', $this->subscriber->email);

                return $retVal;
            });
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view(
            'mail.newsletter',
            [
                'newsletter' => $this->newsletter,
                'subscriber' => $this->subscriber,
                'translations' => $this->translations
            ]
        )->subject($this->newsletter->subject())
        ->to($this->subscriber->email);
    }
}
