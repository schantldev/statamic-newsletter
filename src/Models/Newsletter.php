<?php

namespace SchantlDev\Newsletter\Models;

use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Unguarded]
class Newsletter extends Model
{
    use SoftDeletes;

    public function casts(): array
    {
        return [
            'newsletter_builder' => 'array',
            'sendout_settings' => 'array',
            'sent_at' => 'datetime',
        ];
    }

    public function deactivationLink()
    {
        return route('newsletter.subscriber_deactivation', [
            'email' => $this->email,
            'token' => $this->security_token,
        ]);
    }
}
