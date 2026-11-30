<?php

namespace SchantlDev\Newsletter\Fieldtypes;

use Override;
use Statamic\Fields\Fieldtype;

class SendUtility extends Fieldtype
{
    protected $icon = 'mail-send-email-attachment-document';

    protected $selectable = false;

    #[Override]
    public function preProcess($value)
    {
        return null;
    }

    #[Override]
    public function process($value)
    {
        return null;
    }
}
