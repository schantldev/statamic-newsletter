<?php

namespace SchantlDev\Newsletter;

use Illuminate\Support\Facades\Route;
use SchantlDev\Newsletter\Blueprints\SettingsBlueprint;
use SchantlDev\Newsletter\CpActions\Delete;
use SchantlDev\Newsletter\CpActions\Duplicate;
use SchantlDev\Newsletter\Http\Controllers\CP\NewsletterListsActionController;
use SchantlDev\Newsletter\Http\Controllers\CP\NewsletterListsController;
use SchantlDev\Newsletter\Http\Controllers\CP\NewslettersActionController;
use SchantlDev\Newsletter\Http\Controllers\CP\NewslettersController;
use SchantlDev\Newsletter\Http\Controllers\CP\SubscribersActionController;
use SchantlDev\Newsletter\Http\Controllers\CP\SubscribersController as SubscribersCPController;
use SchantlDev\Newsletter\Http\Filters\ActiveSubscribersFilter;
use SchantlDev\Newsletter\Models\Newsletter;
use SchantlDev\Newsletter\Models\Subscriber;
use SchantlDev\Newsletter\Models\NewsletterList;
use SchantlDev\Newsletter\Policies\NewsletterListPolicy;
use SchantlDev\Newsletter\Policies\NewsletterPolicy;
use SchantlDev\Newsletter\Policies\SubscriberPolicy;
use Statamic\Facades\CP\Nav;
use Statamic\Facades\Permission;
use Statamic\Providers\AddonServiceProvider;
use Statamic\Statamic;

class NewsletterServiceProvider extends AddonServiceProvider
{
    protected $viewNamespace = 'newsletter';

    protected $vite = [
        'input' => [
            'resources/js/cp.js',
        ],
        'publicDirectory' => 'resources/dist',
        'hotFile' => __DIR__.'/../resources/dist/hot',
    ];
    protected $policies = [
        Newsletter::class => NewsletterPolicy::class,
        Subscriber::class => SubscriberPolicy::class,
        NewsletterList::class => NewsletterListPolicy::class,
    ];

    protected $actions = [
        Delete::class,
        Duplicate::class,
    ];

    public function boot(): void
    {
        parent::boot();

        $this->loadTranslationsFrom(__DIR__.'/../lang', 'newsletter');

        $this
            ->bootPermissions()
            ->bootCpRoutes()
            ->bootNavigation();

        ActiveSubscribersFilter::register();

        if ($this->app->runningInConsole()) {
            $this->publishesMigrations([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'newsletter-migrations');

            $this->publishes([
                __DIR__.'/../lang' => resource_path('lang/vendor/newsletter'),
            ], 'newsletter-lang');

            $this->publishes([
                __DIR__.'/../config/config.php' => config_path('newsletter.php'),
            ], 'config');
        }

        Statamic::booted(function () {
            $this->bootFieldsets();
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

                Permission::register('view newsletter lists', function ($permission) {
                    $permission
                        ->label(__('newsletter::addon.permission_view_lists'))
                        ->children([
                            Permission::make('create/edit newsletter list')
                                ->label(__('newsletter::addon.permission_create_edit_list')),
                            Permission::make('delete newsletter list')
                                ->label(__('newsletter::addon.permission_delete_list')),
                        ]);
                });
            });
        });

        return $this;
    }

    private function bootCpRoutes(): static
    {
        Statamic::pushCpRoutes(function () {
            Route::get('newsletter/subscribers/json', [SubscribersCPController::class, 'json'])->name('newsletter.subscribers_endpoint');
            Route::post('newsletter/subscribers/actions', [SubscribersActionController::class, 'run'])->name('newsletter.subscriber_actions');
            Route::post('newsletter/subscribers/actions/list', [SubscribersActionController::class, 'bulkActions']);
            Route::resource('newsletter/subscribers', SubscribersCPController::class)->except('show', 'destroy');

            Route::get('newsletter/newsletters/json', [NewslettersController::class, 'json'])->name('newsletter.newsletters_endpoint');
            Route::post('newsletter/newsletters/actions', [NewslettersActionController::class, 'run'])->name('newsletter.newsletter_actions');
            Route::post('newsletter/newsletters/actions/list', [NewslettersActionController::class, 'bulkActions']);
            Route::resource('/newsletter/newsletters', NewslettersController::class)->except('show', 'destroy');
            Route::post('newsletter/sendTest', [NewslettersController::class, 'sendTest'])->name('send_test');
            Route::post('newsletter/sendTestToTestSubscribers', [NewslettersController::class, 'sendToTestSubscribers'])->name('send_test_subscribers');
            Route::post('newsletter/send', [NewslettersController::class, 'send'])->name('send');

            Route::get('newsletter/lists/json', [NewsletterListsController::class, 'json'])->name('newsletter.lists_endpoint');
            Route::post('newsletter/lists/actions', [NewsletterListsActionController::class, 'run'])->name('newsletter.list_actions');
            Route::post('newsletter/lists/actions/list', [NewsletterListsActionController::class, 'bulkActions']);
            Route::resource('newsletter/lists', NewsletterListsController::class)->except('show', 'destroy');

            Route::post('api/newsletter/preview/{newsletter}', [NewslettersController::class, 'sendPreview'])->name('newsletter.preview');
            Route::post('api/newsletter/preview/{newsletter}/testers', [NewslettersController::class, 'sendPreviewToTestSubscribers'])->name('newsletter.preview.testers');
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
            $navItem->route('newsletters.index');
            $navItem->icon('mail-inbox-content');
            $navItem->can('view newsletters');
            $navItem->children([
                $nav->item(__('newsletter::newsletter.model_name_plural'))
                    ->route('newsletters.index')
                    ->can('view newsletters'),
                $nav->item(__('newsletter::subscriber.model_name_plural'))
                    ->route('subscribers.index')
                    ->can('view subscribers'),
                $nav->item(__('newsletter::list.model_name_plural'))
                    ->route('lists.index')
                    ->can('view newsletter lists'),
                $nav->item(__('Settings'))
                    ->route('addons.settings.edit', $this->getAddon()->slug())
                    ->can('edit schantldev/statamic-newsletter settings'),
            ]);
        });

        return $this;
    }

}
