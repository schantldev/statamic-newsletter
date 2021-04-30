<?php

namespace SchantlDev\Newsletter\Providers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;
use SchantlDev\Newsletter\Contracts\NewsletterRepository as NewsletterRepositoryContract;
use SchantlDev\Newsletter\Newsletter;
use SchantlDev\Newsletter\Policies\NewsletterPolicy;
use SchantlDev\Newsletter\Policies\SubscriberPolicy;
use SchantlDev\Newsletter\Stache\NewsletterRepository;
use SchantlDev\Newsletter\Stache\NewsletterStore;
use Statamic\Facades\CP\Nav;
use Statamic\Facades\Permission;
use Statamic\Providers\AddonServiceProvider as ServiceProvider;
use Statamic\Stache\Stache;
use Statamic\Statamic;

class AddonServiceProvider extends ServiceProvider
{
    protected $routes = [
        'cp' => __DIR__ . '/../../routes/cp.php'
    ];

    protected $scripts = [
        __DIR__ . '/../../public/js/newsletter.js',
    ];

    protected $policies = [
        \SchantlDev\Newsletter\Data\Newsletter::class => NewsletterPolicy::class,
        \SchantlDev\Newsletter\Models\Subscriber::class => SubscriberPolicy::class,
    ];

    /**
     * Blueprint Provider
     *
     * @var BlueprintProvider
     */
    private $blueprint_provider;

    public function register(): void
    {
        // Automatically apply the package configuration
        $this->mergeConfigFrom(__DIR__ . '/../../config/config.php', 'newsletter');

        // Register the main class to use with the facade
        $this->app->singleton('statamic-newsletter', function () {
            return new Newsletter;
        });

        // Register the repository
        $this->app->singleton(NewsletterRepositoryContract::class, function () {
            return new NewsletterRepository($this->app['stache']);
        });
    }

    public function boot(): void
    {
        parent::boot();

        $this->blueprint_provider = App::make(BlueprintProvider::class);
        $this->blueprint_provider->ensureExists();

        $this->enableForeignKeyConstraints();

        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'newsletter');
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');

        $this->bootPermissions();
        $this->createNavigation();

        if ($this->app->runningInConsole()) {
            // Config
            $this->publishes([
                __DIR__ . '/../../config/config.php' => config_path('newsletter.php'),
            ], 'newsletter-config');
            
            // Resources
            $this->publishes([
                __DIR__ . '/../../resources/blueprints/newsletter.yaml' => resource_path('blueprints/newsletter_mask.yaml'),
            ], 'newsletter-resources');
            

            // $this->publishes([
            //     __DIR__ . '/../../public/js' => public_path('vendor/newsletter/js'),
            // ], 'newsletter-resources');

            // Lang
            $this->publishes([
                __DIR__ . '/../../resources/lang' => resource_path('lang/vendor/newsletter'),
            ], 'newsletter-lang');
        }

        Statamic::booted(function () {
            // boot store
            $newsletter_store = new NewsletterStore();
            $newsletter_store->directory(base_path('content/newsletters'));
            app(Stache::class)->registerStore($newsletter_store);
        });
    }

    protected function bootPermissions(): void
    {
        $this->app->booted(function () {
            Permission::group('newsletter_general', __('newsletter::permissions.general'), function () {
                Permission::register('show newsletters', function ($permission) {
                    $permission
                        ->label(__('newsletter::permissions.show_newsletters'))
                        ->children([
                            Permission::make('create/edit newsletter')
                                ->label(__('newsletter::permissions.create_edit_newsletter')),
                            Permission::make('delete newsletter')
                                ->label(__('newsletter::permissions.delete_newsletter')),
                        ]);
                });

                Permission::register('show subscribers', function ($permission) {
                    $permission
                        ->label(__('newsletter::permissions.show_subscribers'))
                        ->children([
                            Permission::make('create subscriber')
                                ->label(__('newsletter::permissions.create_subscriber')),
                            Permission::make('edit subscriber')
                                ->label(__('newsletter::permissions.edit_subscriber')),
                            Permission::make('delete subscriber')
                                ->label(__('newsletter::permissions.delete_subscriber')),
                        ]);
                });
            });
        });
    }

    private function createNavigation()
    {
        Nav::extend(function ($nav) {
            $nav->create(__('newsletter::newsletter.general'))
                ->section(__('newsletter::newsletter.general'))
                ->can(auth()->user()->can('show newsletters'))
                ->route('newsletter.newsletters.index')
                ->icon('drawer-file');

            $nav->create(__('newsletter::subscriber.general'))
                ->section(__('newsletter::newsletter.general'))
                ->can(auth()->user()->can('show subscribers'))
                ->route('newsletter.subscribers.index')
                ->icon('users-multiple');
        });
    }

    private function enableForeignKeyConstraints(): void
    {
        Schema::enableForeignKeyConstraints();
    }
}
