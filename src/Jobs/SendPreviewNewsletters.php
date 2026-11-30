<?php

namespace SchantlDev\Newsletter\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use SchantlDev\Newsletter\Mail\NewsletterPreview;
use SchantlDev\Newsletter\Models\Newsletter;
use SchantlDev\Newsletter\Models\Subscriber;

class SendPreviewNewsletters implements ShouldQueue
{
    use Queueable, Dispatchable;

    public function __construct(private readonly Newsletter $newsletter, private ?Collection $subscriberEmails = null)
    {
        // ignore
    }

    public function handle(): void
    {
        if (! $this->subscriberEmails) {
            $this->subscriberEmails = Subscriber::where('active', true)->where('tester', true)->pluck('email');
        }

        $this->subscriberEmails->each(fn (string $email) => Mail::later(now(), new NewsletterPreview($this->newsletter, $email)));
    }
}
