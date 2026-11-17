<?php

namespace SchantlDev\Newsletter\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use SchantlDev\Newsletter\Models\Newsletter;
use Statamic\Auth\User;

class NewsletterPolicy
{
    use HandlesAuthorization;

    public function index(User $user)
    {
        return $user->hasPermission('view newsletters') || $user->isSuper();
    }

    public function create(User $user)
    {
        return $user->hasPermission('create/edit newsletter') || $user->isSuper();
    }

    public function store(User $user)
    {
        return $user->hasPermission('create/edit newsletter') || $user->isSuper();
    }

    public function edit(User $user, Newsletter $newsletter)
    {
        return $user->hasPermission('create/edit newsletter') || $user->isSuper();
    }

    public function update(User $user, Newsletter $newsletter)
    {
        return $user->hasPermission('create/edit newsletter') || $user->isSuper();
    }

    public function duplicate(User $user, Newsletter $newsletter)
    {
        return $user->hasPermission('create/edit newsletter') || $user->isSuper();
    }

    public function delete(User $user, Newsletter $newsletter)
    {
        return $user->hasPermission('delete newsletter') || $user->isSuper();
    }
}
