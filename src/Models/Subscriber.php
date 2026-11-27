<?php

namespace SchantlDev\Newsletter\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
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

    #[Scope]
    protected function findActive(Builder $query, string $email): void
    {
        $query->where('active', true)->where('email', $email);
    }

    #[Scope]
    protected function whereActive(Builder $query): void
    {
        $query->where('active', true);
    }

    public function activateSubscriptionLink()
    {
        return route('newsletter.subscription.activate', [
            'email' => $this->email,
            'token' => $this->security_token,
        ]);
    }

    public function cancelSubscriptionLink()
    {
        return route('newsletter.subscription.cancel', [
            'email' => $this->email,
            'token' => $this->security_token,
        ]);
    }

    public function cancelSubscriptionOneClickLink()
    {
        return route('newsletter.subscription.cancel-one-click', [
            'email' => $this->email,
            'token' => $this->security_token,
        ]);
    }

    public function manageSubscriptionLink()
    {
        return route('newsletter.subscription.manage', [
            'email' => $this->email,
            'token' => $this->security_token,
        ]);
    }
}
