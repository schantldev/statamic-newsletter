<?php

namespace SchantlDev\Newsletter\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use SchantlDev\Newsletter\Blueprints\SettingsBlueprint;
use SchantlDev\Newsletter\Newsletter as Addon;
use Statamic\Contracts\Addons\Settings;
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
}