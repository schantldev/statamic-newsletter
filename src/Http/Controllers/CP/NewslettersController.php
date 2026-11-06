<?php

namespace SchantlDev\Newsletter\Http\Controllers\CP;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use SchantlDev\Newsletter\Actions\SendNewsletter;
use SchantlDev\Newsletter\Actions\SendTestMail;
use SchantlDev\Newsletter\Actions\SendTestMails;
use SchantlDev\Newsletter\Data\Newsletter;
use SchantlDev\Newsletter\Facades\Newsletter as NewsletterFacade;
use SchantlDev\Newsletter\Models\Subscriber;
use SchantlDev\Newsletter\Resources\SubscriberResource;
use Statamic\CP\Column;
use Statamic\Http\Controllers\CP\CpController;

class NewslettersController extends CpController
{
    public function index()
    {
        $this->authorize('index', Subscriber::class);

        $newsletters = NewsletterFacade::all()->map(function ($newsletter) {
            if (auth()->user()->can('create/edit newsletter')) {
                $newsletter->edit_route = route('statamic.cp.newsletter.newsletters.edit', $newsletter->id());
            }

            if (auth()->user()->can('delete newsletter')) {
                $newsletter->delete_route = 'newsletter/newsletters'; // base route for deletion, id will be set by Vue
            }

            if ($newsletter->sent() != null) {
                $newsletter->sent_human = Carbon::parse($newsletter->sent)->format(config('statamic.system.date_format').' H:i');
            }

            return $newsletter;
        })->reverse();

        return view('newsletter::cp.newsletters.index', [
            'newsletters' => $newsletters,
            'columns' => [
                Column::make('subject')->label(__('newsletter::newsletter.subject')),
                Column::make('sent_human')->label(__('newsletter::newsletter.sent')),
                Column::make('receipients')->label(__('newsletter::newsletter.receipients')),
            ],
        ]);
    }

    public function create()
    {

    }

    public function store()
    {

    }

    public function edit(Newsletter $newsletter)
    {

    }

    public function update(Newsletter $newsletter)
    {

    }

    public function destroy(Newsletter $newsletter)
    {
        $this->authorize('delete', $newsletter);
        $newsletter->delete();
    }

    public function sendTest()
    {
        $email = request('email');
        $newsletter = NewsletterFacade::find(request('newsletter'));

        (new SendTestMail($newsletter, $email))->execute();
    }

    public function sendToTestSubscribers()
    {
        $newsletter = NewsletterFacade::find(request('newsletter'));

        (new SendTestMails($newsletter))->execute();
    }

    public function send()
    {
        $newsletter = NewsletterFacade::find(request('newsletter'));
        if (request('date') == null) {
            $newsletter->sent(now());
        } else {
            $newsletter->sent(Carbon::parse(request('date')));
        }

        $newsletter->save();
        (new SendNewsletter($newsletter))->execute();
    }
}
