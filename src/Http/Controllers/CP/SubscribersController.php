<?php

namespace SchantlDev\Newsletter\Http\Controllers\CP;

use SchantlDev\Newsletter\Actions\CreateSubscriber;
use SchantlDev\Newsletter\Actions\DeleteSubscriber;
use SchantlDev\Newsletter\Actions\UpdateSubscriber;
use SchantlDev\Newsletter\Blueprints\SubscriberBlueprint;
use SchantlDev\Newsletter\Models\Subscriber;
use Statamic\CP\Column;
use Statamic\Http\Controllers\CP\CpController;

class SubscribersController extends CpController
{
    public function index()
    {
        $this->authorize('index', Subscriber::class);

        if (request('s')) {
            $subscribers = Subscriber::orderBy('email')
                ->where('email', 'LIKE', '%' . request('s') . '%')
                ->paginate(50);
        } else {
            $subscribers = Subscriber::orderBy('email')->paginate(50);
        }

        return view('newsletter::cp.subscribers.index', [
            'subscribers' => $subscribers,
            'columns' => [
                Column::make('email')->label(__('newsletter::subscriber.email')),
                Column::make('site_handle')->label(__('newsletter::subscriber.site_handle')),
                Column::make('tester_human_readable')->label(__('newsletter::subscriber.tester')),
                Column::make('active_human_readable')->label(__('newsletter::subscriber.active')),
            ],
        ]);
    }

    public function create()
    {
        $this->authorize('create', Subscriber::class);

        $blueprint = new SubscriberBlueprint();
        $fields    = $blueprint()->fields()->preProcess();

        return view('newsletter::cp.subscribers.create', [
            'blueprint' => $blueprint()->toPublishArray(),
            'values'    => $fields->values(),
            'meta'      => $fields->meta(),
        ]);
    }

    public function store()
    {
        $this->authorize('store', Subscriber::class);

        $blueprint = new SubscriberBlueprint();
        $fields = $blueprint()->fields()->addValues(request()->all());
        $fields->validate();
        $values = $fields->process()->values();

        (new CreateSubscriber($values->toArray(), manual: true))->execute();

        return redirect(cp_route('newsletter.subscribers.index'));
    }

    public function edit(Subscriber $subscriber)
    {
        $this->authorize('edit', $subscriber);

        $values    = $subscriber->toArray();
        $blueprint = new SubscriberBlueprint();
        $fields    = $blueprint()->fields()->addValues($values)->preProcess();

        return view('newsletter::cp.subscribers.edit', [
            'subscriber'    => $subscriber,
            'blueprint'     => $blueprint()->toPublishArray(),
            'values'        => $fields->values(),
            'meta'          => $fields->meta(),
        ]);
    }

    public function update(Subscriber $subscriber)
    {
        $this->authorize('update', $subscriber);

        $blueprint = new SubscriberBlueprint();
        $fields    = $blueprint()->fields()->addValues(request()->all());
        $fields->validate();
        $values = $fields->process()->values();

        (new UpdateSubscriber($subscriber, $values->toArray()))->execute();
    }

    public function destroy(Subscriber $subscriber)
    {
        $this->authorize('delete', $subscriber);

        (new DeleteSubscriber($subscriber))->execute();
    }
}
