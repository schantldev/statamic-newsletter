<?php

namespace SchantlDev\Newsletter\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use SchantlDev\Newsletter\Models\NewsletterList;
use Statamic\Auth\User;

class NewsletterListPolicy
{
    use HandlesAuthorization;

    public function index(User $user)
    {
        return $user->hasPermission('view newsletter lists') || $user->isSuper();
    }

    public function create(User $user)
    {
        return $user->hasPermission('create/edit newsletter list') || $user->isSuper();
    }

    public function store(User $user)
    {
        return $user->hasPermission('create/edit newsletter list') || $user->isSuper();
    }

    public function edit(User $user, NewsletterList $list)
    {
        return $user->hasPermission('create/edit newsletter list') || $user->isSuper();
    }

    public function update(User $user, NewsletterList $list)
    {
        return $user->hasPermission('create/edit newsletter list') || $user->isSuper();
    }

    public function delete(User $user, NewsletterList $list)
    {
        return $user->hasPermission('delete newsletter list') || $user->isSuper();
    }
}
