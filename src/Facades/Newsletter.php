<?php

namespace SchantlDev\Newsletter\Facades;

use Illuminate\Support\Facades\Facade;
use SchantlDev\Newsletter\Stache\NewsletterRepository;

/**
 * @method static \SchantlDev\Newsletter\Data\Newsletter make()
 * @method static \Statamic\Data\DataCollection all()
 * @method static null|\SchantlDev\Newsletter\Data\Newsletter find($id)
 * @method static null|\SchantlDev\Newsletter\Data\Newsletter findByUrl(string $url)
 * @method static void save(\SchantlDev\Newsletter\Data\Newsletter $newsletter);
 * @method static void delete(\SchantlDev\Newsletter\Data\Newsletter $newsletter);
 * @method static \SchantlDev\Newsletter\Stache\NewsletterQueryBuilder query()
 *
 * @see \SchantlDev\Newsletter\Contracts\NewsletterRepository
 */
class Newsletter extends Facade
{
    protected static function getFacadeAccessor()
    {
        return NewsletterRepository::class;
    }
}
