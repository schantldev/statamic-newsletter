<?php

namespace SchantlDev\Newsletter\Http\Controllers\CP;

use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use SchantlDev\Newsletter\Actions\SendNewsletter;
use SchantlDev\Newsletter\Actions\SendTestMail;
use SchantlDev\Newsletter\Actions\SendTestMails;
use SchantlDev\Newsletter\Blueprints\NewsletterBlueprint;
use SchantlDev\Newsletter\Models\Newsletter;
use SchantlDev\Newsletter\Resources\NewslettersCollection;
use Statamic\Facades\CP\Toast;
use Statamic\Facades\Scope;
use Statamic\Http\Controllers\CP\CpController;
use Statamic\Http\Requests\FilteredRequest;

class NewslettersController extends CpController
{
    public string $defaultSortColumn = 'id';
    public string $defaultSortDirection = 'desc';

    public function index()
    {
        $this->authorize('view newsletters', Newsletter::class);

        $columns = NewsletterBlueprint::make()
            ->columns()
            ->setPreferred('newsletter.newsletters.columns')
            ->rejectUnlisted()
            ->values();

        return Inertia::render('newsletter::Newsletters/Index', [
            'endpoint' => cp_route('newsletter.newsletters_endpoint'),
            'actionUrl' => cp_route('newsletter.newsletter_actions'),
            'createUrl' => cp_route('newsletters.create'),
            'filters' => Scope::filters('newsletters'),
            'columns' => $columns,
            'sortColumn' => $this->defaultSortColumn,
            'sortDirection' => $this->defaultSortDirection,
        ]);
    }

    public function json(FilteredRequest $request)
    {
        $query = Newsletter::query();

        if ($search = $request->input('search')) {
            $query->where('subject', 'like', "%{$search}%");
        }

        $query->orderBy(
            $request->input('sort', $this->defaultSortColumn), // column
            $request->input('order', $this->defaultSortDirection) // direction
        );

        return new NewslettersCollection($query->paginate($request->input('perPage')))
            ->columnPreferenceKey('newsletter.subscribers.columns');
    }

    public function create()
    {
        $this->authorize('create/edit newsletter', Newsletter::class);

        $blueprint = NewsletterBlueprint::make();
        $fields = $blueprint->fields()->preProcess();

        return Inertia::render('newsletter::Newsletters/Publish', [
            'blueprint' => $blueprint->toPublishArray(),
            'initialValues' => $fields->values(),
            'initialMeta' => $fields->meta(),
            'isCreating' => true,
            'submitUrl' => cp_route('newsletters.store'),
        ]);
    }

    public function store()
    {
        $this->authorize('create/edit newsletter', Newsletter::class);

        $blueprint = NewsletterBlueprint::make();
        $fields = $blueprint->fields()->addValues(request()->all());
        $fields->validate();
        $values = $fields->process()->values()->toArray();

        try {
            Newsletter::create($values);
            Toast::success(__('Saved'));

            return [
                'redirect' => cp_route('newsletter.subscribers.index'),
            ];
        } catch (\Exception $e) {
            return response([
                'message' => 'Something went wrong',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function edit(Newsletter $newsletter)
    {
        $this->authorize('create/edit newsletter', $newsletter);

        $values = $newsletter->toArray();

        $blueprint = NewsletterBlueprint::make();
        $fields = $blueprint->fields()->addValues($values)->preProcess();

        return Inertia::render('newsletter::Newsletters/Publish', [
            'blueprint' => $blueprint->toPublishArray(),
            'initialValues' => $fields->values(),
            'initialMeta' => $fields->meta(),
            'submitUrl' => cp_route('newsletters.update', $newsletter->id)
        ]);
    }

    public function update(Newsletter $newsletter)
    {
        $this->authorize('create/edit newsletter', $newsletter);

        $blueprint = NewsletterBlueprint::make();
        $fields = $blueprint->fields()->addValues(request()->all());
        $fields->validate();
        $values = $fields->process()->values()->toArray();

        try {
            $newsletter->update($values);

            return response([
                'message' => __('Saved')
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response([
                'message' => __('Something went wrong')
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function sendTest(Newsletter $newsletter)
    {
        $email = request('email');

        (new SendTestMail($newsletter, $email))->execute();
    }

    public function sendToTestSubscribers(Newsletter $newsletter)
    {
        (new SendTestMails($newsletter))->execute();
    }

    public function send(Newsletter $newsletter)
    {
        if (request('date') == null) {
            $newsletter->sent(now());
        } else {
            $newsletter->sent(Carbon::parse(request('date')));
        }

        $newsletter->save();
        (new SendNewsletter($newsletter))->execute();
    }
}
