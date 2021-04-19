<?php

namespace SchantlDev\Newsletter\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscriber extends Model
{
    use SoftDeletes;

    public $fillable  = [
        'email',
        'security_token',
        'site_handle',
        'tester'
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
                return '/newsletter/subscribers';
            }
        }

        return null;
    }
}
