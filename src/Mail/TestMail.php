<?php

namespace SchantlDev\Newsletter\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use SchantlDev\Newsletter\Data\Newsletter;
use Statamic\Facades\GlobalSet;
use Statamic\Facades\Site;
use Statamic\Fields\Value;

class TestMail extends Mailable
{
    use Queueable, SerializesModels;

    private $newsletter;
    private $email;
    private $translations;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Newsletter $newsletter, $email)
    {
        $this->newsletter = $newsletter;
        $this->email = $email;

        $this->translations = collect(GlobalSet::findByHandle('newsletter')->in(Site::default()->handle())->toAugmentedArray())
            ->map(function ($value) {
                if ($value instanceof Value) {
                    return $value->value();
                }
                return $value;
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
                'translations' => $this->translations
            ]
        )->subject($this->newsletter->subject())
        ->to($this->email);
    }
}
