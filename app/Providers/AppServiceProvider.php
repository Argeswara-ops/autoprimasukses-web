<?php

namespace App\Providers;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.admin', function ($view) {
            try {
                $dueSoonInvoices = Invoice::query()
                    ->where('status', '!=', 'Lunas')
                    ->whereNotNull('due_date')
                    ->whereDate('due_date', '<=', now()->addDays(3)->toDateString())
                    ->orderBy('due_date')
                    ->take(8)
                    ->get();

                $recentUsers = User::query()
                    ->where('created_at', '>=', now()->subDays(7))
                    ->latest('created_at')
                    ->take(5)
                    ->get();

                $view->with([
                    'adminDueInvoices' => $dueSoonInvoices,
                    'adminRecentUsers' => $recentUsers,
                    'adminNotifCount' => $dueSoonInvoices->count() + $recentUsers->count(),
                ]);
            } catch (\Throwable) {
                $view->with([
                    'adminDueInvoices' => collect(),
                    'adminRecentUsers' => collect(),
                    'adminNotifCount' => 0,
                ]);
            }
        });
    }
}
