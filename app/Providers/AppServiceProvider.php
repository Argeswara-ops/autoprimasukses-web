<?php

namespace App\Providers;

use App\Http\Controllers\NotificationController;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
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

                $userId = auth()->id();
                $notifState = $userId
                    ? Cache::get(NotificationController::cacheKey($userId), ['read' => [], 'dismissed' => []])
                    : ['read' => [], 'dismissed' => []];
                $readKeys = $notifState['read'] ?? [];
                $dismissedKeys = $notifState['dismissed'] ?? [];

                $notifications = collect();
                foreach ($dueSoonInvoices as $inv) {
                    $key = 'inv_'.$inv->id;
                    if (in_array($key, $dismissedKeys, true)) {
                        continue;
                    }
                    $isOverdue = $inv->due_date && $inv->due_date->lt(now()->startOfDay());
                    $notifications->push([
                        'key' => $key,
                        'group' => 'due',
                        'group_label' => 'Faktur Jatuh Tempo / H-3',
                        'title' => $inv->customer_name,
                        'subtitle' => $inv->invoice_number.' · Rp '.number_format($inv->grand_total ?: $inv->total, 0, ',', '.'),
                        'badge' => ($isOverdue ? 'Lewat ' : 'Tempo ').optional($inv->due_date)->format('d/m'),
                        'badge_class' => $isOverdue ? 'bg-red-100 text-[#D91B24]' : 'bg-amber-100 text-amber-800',
                        'url' => route('invoices.show', $inv),
                        'read' => in_array($key, $readKeys, true),
                    ]);
                }

                foreach ($recentUsers as $u) {
                    $key = 'usr_'.$u->id;
                    if (in_array($key, $dismissedKeys, true)) {
                        continue;
                    }
                    $notifications->push([
                        'key' => $key,
                        'group' => 'user',
                        'group_label' => 'Akun Baru (7 Hari Terakhir)',
                        'title' => $u->name,
                        'subtitle' => $u->email,
                        'badge' => $u->role_label ?? 'Admin',
                        'badge_class' => 'bg-slate-100 text-slate-700',
                        'url' => auth()->user()?->isSuperAdmin() ? route('admin_users.index') : '#',
                        'read' => in_array($key, $readKeys, true),
                    ]);
                }

                $view->with([
                    'adminDueInvoices' => $dueSoonInvoices,
                    'adminRecentUsers' => $recentUsers,
                    'adminNotifications' => $notifications->values()->all(),
                    'adminUnreadCount' => $notifications->where('read', false)->count(),
                    'adminNotifCount' => $notifications->count(),
                ]);
            } catch (\Throwable) {
                $view->with([
                    'adminDueInvoices' => collect(),
                    'adminRecentUsers' => collect(),
                    'adminNotifications' => [],
                    'adminUnreadCount' => 0,
                    'adminNotifCount' => 0,
                ]);
            }
        });
    }
}
