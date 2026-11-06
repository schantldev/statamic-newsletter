<?php

namespace SchantlDev\Newsletter\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use StatamicRadPack\Runway\Traits\HasRunwayResource;

class Subscriber extends Model
{
    use SoftDeletes;

    public $fillable = [
        'email',
        'security_token',
        'site_handle',
        'tester',
        'active'
    ];

    protected $appends = [
        'active_human_readable',
        'tester_human_readable',
        'edit_route',
        'delete_route',
    ];

    public function getEditRouteAttribute()
    {
        if (auth()->user()) {
            if (auth()->user()->can('edit subscriber')) {
                return route('statamic.cp.newsletter.subscribers.edit', $this->id);
            }
        }

        return null;
    }

    public function getDeleteRouteAttribute()
    {
        if (auth()->user()) {
            if (auth()->user()->can('delete subscriber')) {
                return 'newsletter/subscribers'; // base delete row, Vue will complete the route with the id
            }
        }

        return null;
    }

    public function getActiveHumanReadableAttribute()
    {
        return $this->active ? __('newsletter::misc.yes') : __('newsletter::misc.no');
    }

    public function getTesterHumanReadableAttribute()
    {
        return $this->tester ? __('newsletter::misc.yes') : __('newsletter::misc.no');
    }

    public function deactivationLink()
    {
        return route('newsletter.subscriber_deactivation', [
            'email' => $this->email,
            'token' => $this->security_token,
        ]);
    }
}
