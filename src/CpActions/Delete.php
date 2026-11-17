<?php

namespace SchantlDev\Newsletter\CpActions;

use Override;
use SchantlDev\Newsletter\Models\Newsletter;
use SchantlDev\Newsletter\Models\Subscriber;

class Delete extends \Statamic\Actions\Delete
{
    #[Override]
    public function visibleTo($item)
    {
        if ($item instanceof Subscriber || $item instanceof Newsletter) {
            return true;
        }

        return parent::visibleTo($item);
    }
}