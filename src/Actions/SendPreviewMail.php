<?php

namespace SchantlDev\Newsletter\Actions;

use Illuminate\Support\Facades\Mail;
use SchantlDev\Newsletter\Mail\Newsletter as NewsletterMailable;
use SchantlDev\Newsletter\Mail\NewsletterPreview;
use SchantlDev\Newsletter\Models\Newsletter;
use SchantlDev\Newsletter\Models\Subscriber;

class SendPreviewMail
{
    public function __construct(private Newsletter $newsletter, private string $to)
    {
        // ignore
    }

    public function __invoke()
    {
        $previewMail = new NewsletterPreview($this->newsletter, $this->to);
        Mail::send($previewMail);
    }
}
