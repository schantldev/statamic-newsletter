<?php

namespace SchantlDev\Newsletter\Stache;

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

        if (!$id = array_pull($data, 'id')) {
            $idGenerated = true;
            $id = app('stache')->generateId();
        }

        $newsletter = Newsletter::make()
            ->id($id)
            ->subject(array_pull($data, 'subject'))
            ->receipients(array_pull($data, 'receipients'))
            ->sent(array_pull($data, 'sent'))
            ->builder(array_pull($data, 'builder'))
            ->initialPath($path);

        if (isset($idGenerated)) {
            $newsletter->save();
        }

        return $newsletter;
    }
}
