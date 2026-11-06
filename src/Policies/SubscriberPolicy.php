<?php

namespace SchantlDev\Newsletter\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use SchantlDev\Newsletter\Models\Subscriber;
use Statamic\Auth\User;

class SubscriberPolicy
{
    use HandlesAuthorization;

    public function index(User $user)
    {
        return $user->hasPermission('show subscribers') || $user->isSuper();
    }

    public function create(User $user)
    {
        return $user->hasPermission('create subscriber') || $user->isSuper();
    }

    public function store(User $user)
    {
        return $user->hasPermission('create subscriber') || $user->isSuper();
    }

    public function edit(User $user, Subscriber $subscriber)
    {
        return $user->hasPermission('edit subscriber') || $user->isSuper();
    }

    public function update(User $user, Subscriber $subscriber)
    {
        return $user->hasPermission('edit subscriber') || $user->isSuper();
    }

    public function delete(User $user, Subscriber $subscriber)
    {
        return $user->hasPermission('delete subscriber') || $user->isSuper();
    }
}
