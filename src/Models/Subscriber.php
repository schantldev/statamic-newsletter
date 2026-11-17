<?php

namespace SchantlDev\Newsletter\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['email', 'security_token', 'site_handle', 'tester', 'active', 'merge'])]
class Subscriber extends Model
{
    use SoftDeletes;

    public function lists(): BelongsToMany
    {
        return $this->belongsToMany(NewsletterList::class);
    }

    public function deactivationLink()
    {
        return route('newsletter.subscriber_deactivation', [
            'email' => $this->email,
            'token' => $this->security_token,
        ]);
    }
}
