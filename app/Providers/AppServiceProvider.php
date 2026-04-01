<?php

namespace App\Providers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('layouts.navhead', function ($view) {
            $headerNotifications = collect();
            $unreadNotificationsCount = 0;

            if (!Auth::check() || !Auth::user()->hasAnyRole(['admin', 'obstour'])) {
                $view->with(compact('headerNotifications', 'unreadNotificationsCount'));

                return;
            }

            try {
                if (Schema::hasTable('notifications')) {
                    $headerNotifications = Notification::latest()->take(8)->get();
                    $unreadNotificationsCount = Notification::whereNull('read_at')->count();
                }
            } catch (\Throwable $exception) {
                report($exception);
            }

            $view->with(compact('headerNotifications', 'unreadNotificationsCount'));
        });
    }
}
