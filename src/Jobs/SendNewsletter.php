<?php

namespace SchantlDev\Newsletter\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use SchantlDev\Newsletter\Mail\Newsletter as NewsletterMailable;
use SchantlDev\Newsletter\Models\Newsletter;
use SchantlDev\Newsletter\Models\Subscriber;

class SendNewsletter implements ShouldQueue
{
    use Queueable, Dispatchable;

    private ?Collection $subscribers = null;

    public function __construct(
        private Newsletter $newsletter,
        private readonly ?Collection $lists,
        private readonly Carbon $sendoutTime
    )
    {
        // ignore
    }

    public function handle(): void
    {
        if ($this->lists->isNotEmpty()) {
            $this->subscribers = Subscriber::whereAttachedTo($this->lists, 'lists')->get();
        } else {
            $this->subscribers = Subscriber::whereActive()->get();
        }

        $this->newsletter->sendout_count = $this->subscribers->count();
        $this->newsletter->sent_at = $this->sendoutTime;
        $this->newsletter->save();

        $this->subscribers->each(fn (Subscriber $s) => Mail::later($this->sendoutTime, new NewsletterMailable($this->newsletter, $s)));
    }
}
