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

    public function deactivationLink()
    {
        return route('newsletter.subscriber_deactivation', [
            'email' => $this->email,
            'token' => $this->security_token,
        ]);
    }
}
