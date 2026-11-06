<?php

namespace SchantlDev\Newsletter\Http\Controllers\CP;

use Inertia\Inertia;
use SchantlDev\Newsletter\Actions\CreateSubscriber;
use SchantlDev\Newsletter\Actions\DeleteSubscriber;
use SchantlDev\Newsletter\Actions\UpdateSubscriber;
use SchantlDev\Newsletter\Blueprints\SubscriberBlueprint;
use SchantlDev\Newsletter\Models\Subscriber;
use SchantlDev\Newsletter\Resources\SubscribersCollection;
use Statamic\Facades\Scope;
use Statamic\Http\Controllers\CP\CpController;
use Statamic\Http\Requests\FilteredRequest;
use Statamic\Query\Scopes\Filters\Concerns\QueriesFilters;

class SubscribersController extends CpController
{
    use QueriesFilters;

    public function index()
    {
        $this->authorize('index', Subscriber::class);

        $columns = SubscriberBlueprint::make()
            ->columns()
            ->setPreferred('newsletter.subscribers.columns')
            ->rejectUnlisted()
            ->values();

        return Inertia::render('newsletter::Subscribers/Index', [
            'endpoint' => cp_route('newsletter.subscribers_endpoint'),
            'actionUrl' => cp_route('newsletter.subscriber_actions'),
            'createUrl' => cp_route('subscribers.create'),
            'filters' => Scope::filters('subscribers'),
            'columns' => $columns,
        ]);
    }

    public function json(FilteredRequest $request)
    {
        $query = Subscriber::query();
        $activeFilterBadges = $this->queryFilters($query, $request->filters);

        if ($search = $request->input('search')) {
            $query->where('email', 'like', "%{$search}%");
        }

        $query->orderBy(
            $request->input('sort', 'email'), // column
            $request->input('order', 'asc') // direction
        );

        return new SubscribersCollection($query->paginate($request->input('perPage')))
            ->columnPreferenceKey('newsletter.subscribers.columns')
            ->additional(['meta' => [
                'activeFilterBadges' => $activeFilterBadges,
            ]]);
    }

    public function create()
    {
        $this->authorize('create', Subscriber::class);

        $blueprint = SubscriberBlueprint::make();
        $fields = $blueprint->fields()->preProcess();

        return view('newsletter::cp.subscribers.create', [
            'blueprint' => $blueprint->toPublishArray(),
            'values'    => $fields->values(),
            'meta'      => $fields->meta(),
        ]);
    }

    public function store()
    {
        $this->authorize('store', Subscriber::class);

        $blueprint = SubscriberBlueprint::make();
        $fields = $blueprint->fields()->addValues(request()->all());
        $fields->validate();
        $values = $fields->process()->values();

        (new CreateSubscriber($values->toArray(), manual: true))->execute();

        return redirect(cp_route('newsletter.subscribers.index'));
    }

    public function edit(Subscriber $subscriber)
    {
        $this->authorize('edit', $subscriber);

        $values    = $subscriber->toArray();
        $blueprint = SubscriberBlueprint::make();
        $fields    = $blueprint->fields()->addValues($values)->preProcess();

        return view('newsletter::cp.subscribers.edit', [
            'subscriber'    => $subscriber,
            'blueprint'     => $blueprint->toPublishArray(),
            'values'        => $fields->values(),
            'meta'          => $fields->meta(),
        ]);
    }

    public function update(Subscriber $subscriber)
    {
        $this->authorize('update', $subscriber);

        $blueprint = SubscriberBlueprint::make();
        $fields    = $blueprint->fields()->addValues(request()->all());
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
