<?php

namespace SchantlDev\Newsletter\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use SchantlDev\Newsletter\Data\Newsletter;
use Statamic\Auth\User;

class NewsletterPolicy
{
    use HandlesAuthorization;

    public function index(User $user)
    {
        return $user->hasPermission('show newsletters');
    }

    public function create(User $user)
    {
        return $user->hasPermission('create/edit newsletter');
    }

    public function store(User $user)
    {
        return $user->hasPermission('create/edit newsletter');
    }

    public function edit(User $user, Newsletter $newsletter)
    {
        return $user->hasPermission('create/edit newsletter');
    }

    public function update(User $user, Newsletter $newsletter)
    {
        return $user->hasPermission('create/edit newsletter');
    }

    public function delete(User $user, Newsletter $newsletter)
    {
        return $user->hasPermission('delete newsletter');
    }
}
