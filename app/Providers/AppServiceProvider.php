<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Support/helpers.php');

        $this->app->singleton(\App\Services\WebsiteSettingService::class);
        $this->app->singleton(
            \App\Contracts\SlimsApiContract::class,
            \App\Services\SlimsApiService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->composer('*', function ($view) {
            static $settings = null;
            if ($settings === null) {
                try {
                    $settings = app(\App\Services\WebsiteSettingService::class)->current();
                } catch (\Throwable $e) {
                    // Fail silently during database migration/seeding or CLI commands
                }
            }
            if ($settings !== null) {
                $view->with('websiteSettings', $settings);
            }
        });

        view()->composer('components.sidebar.announcement-widget', function ($view) {
            $featuredActions = \Illuminate\Support\Facades\Cache::remember('homepage.featured-actions', 1800, function () {
                return \App\Models\FeaturedAction::active()->ordered()->limit(3)->get();
            });
            $view->with('featuredActions', $featuredActions);
        });
    }
}
