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
        return $user->hasPermission('show subscribers');
    }

    public function create(User $user)
    {
        return $user->hasPermission('create subscriber');
    }

    public function store(User $user)
    {
        return $user->hasPermission('create subscriber');
    }

    public function edit(User $user, Subscriber $subscriber)
    {
        return $user->hasPermission('edit subscriber');
    }

    public function update(User $user, Subscriber $subscriber)
    {
        return $user->hasPermission('edit subscriber');
    }

    public function delete(User $user, Subscriber $subscriber)
    {
        return $user->hasPermission('delete subscriber');
    }
}
