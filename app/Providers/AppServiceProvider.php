<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function (User $user): ?bool {
            return $user->hasRole('admin') ? true : null;
        });

        View::composer(['layouts.app', 'components.navbar', 'components.footer', 'pages.*'], function ($view): void {
            if (! Schema::hasTable('settings')) {
                $view->with('publicSettings', collect());
                return;
            }

            $settings = Setting::query()
                ->whereIn('key', ['company_name', 'company_logo', 'contact_email', 'phone', 'address', 'meta_title', 'meta_description'])
                ->pluck('value', 'key')
                ->all();

            $view->with('publicSettings', $settings);
        });
    }
}
