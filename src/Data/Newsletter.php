<?php

namespace SchantlDev\Newsletter\Data;

use Statamic\Data\ExistsAsFile;
use Statamic\Data\TracksQueriedColumns;
use Statamic\Facades\Stache;
use Statamic\Support\Traits\FluentlyGetsAndSets;

class Newsletter
{
    use FluentlyGetsAndSets, ExistsAsFile, TracksQueriedColumns;

    /** @var string|int|null */
    protected $id;

    /** @var Illuminate\Support\Carbon|null */
    protected $sent;

    /** @var int|null */
    protected $receipients;

    /** @var string */
    public $subject;

    public $builder;

    public function id($id = null)
    {
        return $this->fluentlyGetOrSet('id')->args(func_get_args());
    }

    public function subject($subject = null)
    {
        return $this->fluentlyGetOrSet('subject')->args(func_get_args());
    }

    public function sent($sent = null)
    {
        return $this->fluentlyGetOrSet('sent')->args(func_get_args());
    }

    public function receipients($receipients = null)
    {
        return $this->fluentlyGetOrSet('receipients')->args(func_get_args());
    }

    public function builder($builder = null)
    {
        return $this->fluentlyGetOrSet('builder')->args(func_get_args());
    }

    public function path()
    {
        return vsprintf('%s/%s.yaml', [
            rtrim(Stache::store('newsletters')->directory(), '/'),
            $this->id(),
        ]);
    }

    public function save()
    {
        \SchantlDev\Newsletter\Facades\Newsletter::save($this);

        return true;
    }

    public function delete()
    {
        \SchantlDev\Newsletter\Facades\Newsletter::delete($this);

        return true;
    }

    public function data()
    {
        return [
            'id' => $this->id(),
            'receipients' => $this->receipients(),
            'subject' => $this->subject(),
            'sent' => $this->sent(),
            'builder' => $this->builder,
        ];
    }

    public function __call($name, $arguments)
    {
        return $this->fluentlyGetOrSet($name)->args($arguments);
    }
}
