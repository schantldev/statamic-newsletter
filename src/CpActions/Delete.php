<?php

namespace SchantlDev\Newsletter\CpActions;

use Override;
use SchantlDev\Newsletter\Models\Subscriber;

class Delete extends \Statamic\Actions\Delete
{
    #[Override]
    public function visibleTo($item)
    {
        if ($item instanceof Subscriber) {
            return true;
        }

        return parent::visibleTo($item);
    }
}