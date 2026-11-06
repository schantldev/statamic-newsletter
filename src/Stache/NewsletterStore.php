<?php

namespace SchantlDev\Newsletter\Stache;

use Illuminate\Support\Arr;
use SchantlDev\Newsletter\Facades\Newsletter;
use Statamic\Facades\YAML;
use Statamic\Stache\Stores\BasicStore;

class NewsletterStore extends BasicStore
{
    public function key()
    {
        return 'newsletters';
    }

    public function makeItemFromFile($path, $contents)
    {
        $data = YAML::file($path)->parse($contents);

        if (!$id = Arr::pull($data, 'id')) {
            $idGenerated = true;
            $id = app('stache')->generateId();
        }

        $newsletter = Newsletter::make()
            ->id($id)
            ->subject(Arr::pull($data, 'subject'))
            ->receipients(Arr::pull($data, 'receipients'))
            ->sent(Arr::pull($data, 'sent'))
            ->builder(Arr::pull($data, 'builder'))
            ->initialPath($path);

        if (isset($idGenerated)) {
            $newsletter->save();
        }

        return $newsletter;
    }
}
