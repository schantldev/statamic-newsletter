<?php

namespace SchantlDev\Newsletter\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use SchantlDev\Newsletter\Blueprints\SettingsBlueprint;
use SchantlDev\Newsletter\Models\Newsletter as NewsletterModel;
use SchantlDev\Newsletter\Models\Subscriber;
use SchantlDev\Newsletter\Newsletter as Addon;
use Statamic\Contracts\Addons\Settings;
use Statamic\Facades\Fieldset;
use Statamic\Facades\GlobalSet;
use Statamic\Fields\Value;
use Statamic\Support\Arr;

abstract class NewsletterMailable extends Mailable
{
    use Queueable, SerializesModels;

    protected Settings $settings;

    public $viewData = [];

    public $subject;

    public ?string $fromName;

    public string $newsletterType = 'newsletter';

    public Value $newsletterBuilder;

    public ?string $activateSubscription = null;

    public ?string $cancelSubscription = null;

    public ?string $cancelSubscriptionOneClick = null;

    public ?string $manageSubscription = null;

    public array $trackingParameters = [];

    public function __construct()
    {
        $this->settings = Addon::settings();

        $this->fromName = Arr::get($this->settings->raw(), 'send_from_name', '');

        $settingsBlueprint = SettingsBlueprint::make();
        $settingsValues = $settingsBlueprint->fields()->addValues($this->settings->raw())->augment()->values();
        $layout = $settingsValues->get('layout')->value();

        $globals = GlobalSet::all()->mapWithKeys(fn ($global) => [$global->handle() => $global->inDefaultSite()])->filter();

        $this->viewData = [
            ...config('newsletter.theme', []),
            ...$layout->toArray(),
            ...$globals->all(),
        ];
    }

    protected function fillNewsletterData(array $content): void
    {
        $fieldsetValues = Fieldset::find('newsletter::newsletter_builder')->fields()->addValues(['newsletter_builder' => $content])->augment()->values();
        $this->newsletterBuilder = $fieldsetValues->get('newsletter_builder');
    }

    protected function initSubscriptionLinks(Subscriber $subscriber): void
    {
        $this->activateSubscription = $subscriber->activateSubscriptionLink();
        $this->cancelSubscription = $subscriber->cancelSubscriptionLink();
        $this->cancelSubscriptionOneClick = $subscriber->cancelSubscriptionOneClickLink();
        $this->manageSubscription = $subscriber->manageSubscriptionLink();
    }

    protected function initTracking(NewsletterModel $newsletter): void
    {
        $sendoutSettings = $newsletter->sendout_settings;

        if (isset($sendoutSettings['use_tracking_links']) && $sendoutSettings['use_tracking_links']) {
            $this->trackingParameters = collect([
                'utm_medium' => 'email',
                'utm_source' => $sendoutSettings['utm_source'] ?? null,
                'utm_campaign' => $sendoutSettings['utm_campaign'] ?? null,
            ])->filter()->toArray();
        }
    }
}