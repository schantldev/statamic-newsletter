<?php

namespace SchantlDev\Newsletter\Http\Controllers\CP;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use SchantlDev\Newsletter\Actions\SendNewsletter;
use SchantlDev\Newsletter\Actions\SendTestMail;
use SchantlDev\Newsletter\Actions\SendTestMails;
use SchantlDev\Newsletter\Data\Newsletter;
use SchantlDev\Newsletter\Facades\Newsletter as NewsletterFacade;
use SchantlDev\Newsletter\Models\Subscriber;
use SchantlDev\Newsletter\Providers\BlueprintProvider;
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
        });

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
        $this->authorize('create', Newsletter::class);

        $blueprint_provider = App::make(BlueprintProvider::class);
        $blueprint = $blueprint_provider->getBlueprint();
        $fields    = $blueprint->fields()->preProcess();

        return view('newsletter::cp.newsletters.create', [
            'blueprint' => $blueprint->toPublishArray(),
            'values'    => $fields->values(),
            'meta'      => $fields->meta(),
        ]);
    }

    public function store()
    {
        $this->authorize('store', Newsletter::class);

        $blueprint_provider = App::make(BlueprintProvider::class);
        $blueprint = $blueprint_provider->getBlueprint();
        $fields = $blueprint->fields()->addValues(request()->all());
        $fields->validate();
        $values = collect($fields->process()->values());

        $newsletter = new Newsletter();
        $values->each(function ($value, $key) use (&$newsletter) {
            $newsletter->$key = $value;
        });

        $newsletter->save();
    }

    public function edit($newsletter)
    {
        $newsletter = NewsletterFacade::find($newsletter);
        $this->authorize('edit', $newsletter);

        $values = $newsletter->data();
        $blueprint_provider = App::make(BlueprintProvider::class);
        $blueprint = $blueprint_provider->getBlueprint();
        $fields = $blueprint->fields()->addValues($values)->preProcess();

        return view('newsletter::cp.newsletters.edit', [
            'newsletter'    => $newsletter,
            'blueprint'     => $blueprint->toPublishArray(),
            'values'        => $fields->values(),
            'meta'          => $fields->meta(),
        ]);
    }

    public function update($newsletter)
    {
        $newsletter = NewsletterFacade::find($newsletter);
        $this->authorize('update', $newsletter);

        $blueprint_provider = App::make(BlueprintProvider::class);
        $blueprint = $blueprint_provider->getBlueprint();
        $fields = $blueprint->fields()->addValues(request()->all());
        $fields->validate();
        $values = collect($fields->process()->values());

        $values->each(function ($value, $key) use ($newsletter) {
            $newsletter->$key($value);
        });

        $newsletter->save();
    }

    public function destroy($id)
    {
        $newsletter = NewsletterFacade::find($id);
        $this->authorize('delete', $newsletter);
        $newsletter->delete();
    }

    public function sendTest()
    {
        $email = request('email');
        $newsletter = NewsletterFacade::find(request('newsletter'));

        (new SendTestMail($newsletter, $email))->execute();
    }

    public function sendTests()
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
