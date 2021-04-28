<?php

namespace SchantlDev\Newsletter\Stache;

use Illuminate\Support\Facades\App;
use SchantlDev\Newsletter\Contracts\NewsletterRepository as RepositoryContract;
use SchantlDev\Newsletter\Data\Newsletter;
use Statamic\Data\DataCollection;
use Statamic\Stache\Stache;

class NewsletterRepository implements RepositoryContract
{
    /** @var \Statamic\Stache\Stache */
    protected $stache;

    /** @var \Statamic\Stache\Stores\Store */
    protected $store;

    public function __construct(Stache $stache)
    {
        $this->stache = $stache;
        $this->store = $this->stache->store('newsletters');
    }

    public function all(): DataCollection
    {
        return $this->query()->get();
    }

    public function find($id): ?Newsletter
    {
        return $this->query()->where('id', $id)->first();
    }

    public function findByUrl(string $url): ?Newsletter
    {
        return null;
    }

    public function save($newsletter)
    {
        if (!$newsletter->id()) {
            $newsletter->id($this->stache->generateId());
        }

        $this->store->save($newsletter);
    }

    public function delete($newsletter)
    {
        $this->store->delete($newsletter);
    }

    public function query()
    {
        return new NewsletterQueryBuilder($this->store);
    }

    public function make(): Newsletter
    {
        return new Newsletter();
    }
}
