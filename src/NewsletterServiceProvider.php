<?php

namespace SchantlDev\Newsletter;

use Illuminate\Support\Facades\Route;
use SchantlDev\Newsletter\Blueprints\SettingsBlueprint;
use SchantlDev\Newsletter\Contracts\NewsletterRepository as NewsletterRepositoryContract;
use SchantlDev\Newsletter\CpActions\Delete;
use SchantlDev\Newsletter\Http\Controllers\CP\NewslettersController;
use SchantlDev\Newsletter\Http\Controllers\CP\SubscribersActionController;
use SchantlDev\Newsletter\Http\Controllers\CP\SubscribersController as SubscribersCPController;
use SchantlDev\Newsletter\Http\Filters\ActiveSubscribersFilter;
use SchantlDev\Newsletter\Policies\NewsletterPolicy;
use SchantlDev\Newsletter\Policies\SubscriberPolicy;
use SchantlDev\Newsletter\Stache\NewsletterRepository;
use SchantlDev\Newsletter\Stache\NewsletterStore;
use Statamic\Facades\CP\Nav;
use Statamic\Facades\Permission;
use Statamic\Providers\AddonServiceProvider;
use Statamic\Stache\Stache;
use Statamic\Statamic;

class NewsletterServiceProvider extends AddonServiceProvider
{
    protected $vite = [
        'input' => [
            'resources/js/cp.js',
        ],
        'publicDirectory' => 'resources/dist',
        'hotFile' => __DIR__.'/../resources/dist/hot',
    ];
    protected $policies = [
        \SchantlDev\Newsletter\Data\Newsletter::class => NewsletterPolicy::class,
        \SchantlDev\Newsletter\Models\Subscriber::class => SubscriberPolicy::class,
    ];

    protected $actions = [
        Delete::class,
    ];

    public function register(): void
    {
        // Register the repository
        $this->app->singleton(NewsletterRepositoryContract::class, function () {
            return new NewsletterRepository($this->app['stache']);
        });
    }

    public function boot(): void
    {
        parent::boot();

        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'newsletter');

        $this
            ->bootPermissions()
            ->bootCpRoutes()
            ->bootNavigation();

        ActiveSubscribersFilter::register();

        if ($this->app->runningInConsole()) {
            // Resources
            $this->publishes([
                __DIR__.'/../resources/blueprints/newsletter.yaml' => resource_path('blueprints/newsletter_mask.yaml'),
            ], 'newsletter-resources');

            // Lang
            $this->publishes([
                __DIR__.'/../resources/lang' => resource_path('lang/vendor/newsletter'),
            ], 'newsletter-lang');
        }

        Statamic::booted(function () {
            // boot store
            $newsletter_store = new NewsletterStore;
            $newsletter_store->directory(base_path('content/newsletters'));
            app(Stache::class)->registerStore($newsletter_store);
        });
    }

    private function bootPermissions(): static
    {
        $this->app->booted(function () {
            Permission::group('newsletter_general', __('newsletter::permissions.general'), function () {
                Permission::register('view newsletters', function ($permission) {
                    $permission
                        ->label(__('newsletter::addon.permission_view_newsletters'))
                        ->children([
                            Permission::make('create/edit newsletter')
                                ->label(__('newsletter::addon.permission_create_edit_newsletter')),
                            Permission::make('delete newsletter')
                                ->label(__('newsletter::addon.permission_delete_newsletter')),
                        ]);
                });

                Permission::register('view subscribers', function ($permission) {
                    $permission
                        ->label(__('newsletter::addon.permission_view_subscribers'))
                        ->children([
                            Permission::make('create subscriber')
                                ->label(__('newsletter::addon.permission_create_subscriber')),
                            Permission::make('edit subscriber')
                                ->label(__('newsletter::addon.permission_edit_subscriber')),
                            Permission::make('delete subscriber')
                                ->label(__('newsletter::addon.permission_delete_subscriber')),
                        ]);
                });
            });
        });

        return $this;
    }

    private function bootCpRoutes(): static
    {
        Statamic::pushCpRoutes(function () {
            Route::resource('newsletter/subscribers', SubscribersCPController::class)->except('show', 'destroy');
            Route::get('newsletter/subscribers/json', [SubscribersCPController::class, 'json'])->name('newsletter.subscribers_endpoint');
            Route::post('newsletter/subscribers/actions', [SubscribersActionController::class, 'run'])->name('newsletter.subscriber_actions');
            Route::post('newsletter/subscribers/actions/list', [SubscribersActionController::class, 'bulkActions']);

            Route::resource('/newsletter/newsletters', NewslettersController::class);
            Route::post('newsletter/sendTest', [NewslettersController::class, 'sendTest'])->name('send_test');
            Route::post('newsletter/sendTestToTestSubscribers', [NewslettersController::class, 'sendToTestSubscribers'])->name('send_test_subscribers');
            Route::post('newsletter/send', [NewslettersController::class, 'send'])->name('send');
        });

        return $this;
    }

    public function bootAddon(): void
    {
        $this->registerSettingsBlueprint(SettingsBlueprint::make()->contents());
    }

    private function bootNavigation(): static
    {
        Nav::extend(function (\Statamic\CP\Navigation\Nav $nav) {
            $navItem = $nav->item(__('newsletter::newsletter.general'));
            $navItem->section('Tools');
            $navItem->route('subscribers.index');
            $navItem->icon('mail-inbox-content');
            $navItem->can('view newsletters');
            $navItem->children([
                $nav->item(__('newsletter::newsletter.model_name_plural'))
                    ->route('newsletters.index')
                    ->can('view newsletters'),
                $nav->item(__('newsletter::subscriber.model_name_plural'))
                    ->route('subscribers.index')
                    ->can('view subscribers'),
                $nav->item(__('Settings'))
                    ->route('addons.settings.edit', $this->getAddon()->slug())
                    ->can('edit schantldev/statamic-newsletter settings'),
            ]);
        });

        return $this;
    }

}
