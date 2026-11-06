<?php

namespace SchantlDev\Newsletter\Http\Controllers;

use Exception;
use SchantlDev\Newsletter\Actions\ActivateSubscriber;
use SchantlDev\Newsletter\Actions\CreateSubscriber;
use SchantlDev\Newsletter\Actions\DeactivateSubscriber;
use SchantlDev\Newsletter\Actions\DeleteSubscriber;
use SchantlDev\Newsletter\Actions\UpdateSubscriber;
use SchantlDev\Newsletter\Exceptions\DuplicateEntryException;
use SchantlDev\Newsletter\Models\Subscriber;
use Statamic\Facades\GlobalSet;
use Statamic\Fields\Value;

class SubscriptionController
{
    public function store()
    {
        try {
            (new CreateSubscriber(request()->all()))->execute();
            return response('created', 201);
        } catch (DuplicateEntryException $e) {
            return response('Email already exists in database.', 428);
        } catch (Exception $e) {
            info($e->getMessage());
            return response('failed', 428);
        }
    }

    public function update(Subscriber $subscriber)
    {
        try {
            (new UpdateSubscriber($subscriber, request()->all()))->execute();
            return response('created');
        } catch (Exception $e) {
            info($e->getMessage());
            return response('failed', 428);
        }
    }

    public function destroy(Subscriber $subscriber)
    {
        try {
            (new DeleteSubscriber($subscriber))->execute();
            return response('deleted', 202);
        } catch (Exception $e) {
            info($e->getMessage());
            return response('failed', 428);
        }
    }

    public function activate()
    {
        try {
            $subscriber = Subscriber::where('email', request('email'))->where('security_token', request('token'))->first();
            
            if ($subscriber == null) {
                return response('invalid', 404);
            }

            $translations = collect(GlobalSet::findByHandle('newsletter')->in($subscriber->site_handle)->toAugmentedArray())
            ->map(function ($value) {
                if ($value instanceof Value) {
                    return $value->value();
                }
                return $value;
            });

            (new ActivateSubscriber($subscriber))->execute();
            return redirect($translations->get('double_opt_in_activation_site'));
        } catch (Exception $e) {
            info($e->getMessage());
            return response($e->getMessage(), 428);
        }
    }

    public function deactivate()
    {
        try {
            $subscriber = Subscriber::where('email', request('email'))->where('security_token', request('token'))->first();
            
            if ($subscriber == null) {
                return response('invalid', 404);
            }

            $translations = collect(GlobalSet::findByHandle('newsletter')->in($subscriber->site_handle)->toAugmentedArray())
            ->map(function ($value) {
                if ($value instanceof Value) {
                    return $value->value();
                }
                return $value;
            });

            (new DeactivateSubscriber($subscriber))->execute();
            return redirect($translations->get('deactivation_site'));
        } catch (Exception $e) {
            info($e->getMessage());
            return response($e->getMessage(), 428);
        }
    }
}
