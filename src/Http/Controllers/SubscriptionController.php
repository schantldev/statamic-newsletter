<?php

namespace SchantlDev\Newsletter\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use SchantlDev\Newsletter\Actions\ActivateSubscriber;
use SchantlDev\Newsletter\Actions\Unsubscribe;
use SchantlDev\Newsletter\Models\Subscriber;
use SchantlDev\Newsletter\Newsletter as Addon;
use Statamic\Exceptions\NotFoundHttpException;
use Statamic\Facades\Entry;
use Statamic\Facades\Site;

class SubscriptionController
{
    public function activate()
    {
        try {
            // ignore if already active subscriber is activated again
            $subscriber = Subscriber::where('email', request('email'))->where('security_token', request('token'))->first();

            if (! $subscriber) {
                throw new NotFoundHttpException('Subscriber not found');
            }

            $successPageId = Addon::settings()->get('subscribe_success_page', null);
            $redirect = $successPageId ? Entry::find($successPageId)->url() : Site::default()->url();

            $activate = new ActivateSubscriber();
            $activate($subscriber);

            return redirect($redirect);
        } catch (Exception $e) {
            Log::error($e);
            return response($e->getMessage(), 428);
        }
    }

    public function manage()
    {
        try {
            $subscriber = Subscriber::where('active', true)
                ->where('email', request('email'))
                ->where('security_token', request('token'))
                ->first();

            if (! $subscriber) {
                throw new NotFoundHttpException('Subscriber not found');
            }

            $managePageId = Addon::settings()->get('manage_page', null);
            $redirect = $managePageId ? Entry::find($managePageId)->url() : Site::default()->url();

            return redirect()->to($redirect)->withInput([
                ...request()->only(['email', 'token']),
                'newsletter_lists' => $subscriber->lists->map->id,
            ]);
        } catch (Exception $e) {
            Log::error($e);
            return response($e->getMessage(), 428);
        }
    }

    public function deactivate()
    {
        try {
            $subscriber = Subscriber::where('email', request('email'))->where('security_token', request('token'))->first();

            if (! $subscriber) {
                throw new NotFoundHttpException('Subscriber not found');
            }

            $unsubscribeSuccessPageId = Addon::settings()->get('unsubscribe_success_page', null);
            $redirect = $unsubscribeSuccessPageId ? Entry::find($unsubscribeSuccessPageId)->url() : Site::default()->url();

            $unsubscribe = new Unsubscribe();
            $unsubscribe($subscriber);

            return redirect($redirect);
        } catch (Exception $e) {
            Log::error($e);
            return response($e->getMessage(), 428);
        }
    }

    public function deactivateOneClick()
    {
        try {
            // The one click unsub relies on the security_token (ULID) to unsubscribe. The email may not be in the URL
            $subscriber = Subscriber::where('security_token', request('token'))->first();

            if ($subscriber) {
                $unsubscribe = new Unsubscribe();
                $unsubscribe($subscriber);
            }
        } catch (Exception $e) {
            // ignore
        }

        return response('', 200);
    }
}
