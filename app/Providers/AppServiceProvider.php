<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Chat;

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
        // Use Industrial pagination
        \Illuminate\Pagination\Paginator::defaultView('vendor.pagination.industrial');
        \Illuminate\Pagination\Paginator::defaultSimpleView('vendor.pagination.simple-tailwind');

        // Register layout aliases
        $this->app['view']->addNamespace('layouts', resource_path('views/layouts'));

        // Register component aliases
        \Illuminate\Support\Facades\Blade::component('layouts.sidebar', 'sidebar-layout');

        // Share unread chat count with layouts that need it
        View::composer('layouts.app-bootstrap', function ($view) {
            if (auth()->check()) {
                $unreadChatCount = Chat::whereJsonContains('participants', auth()->user()->email)
                    ->withCount([
                        'messages as unread_count' => function ($query) {
                            $query->where('user_email', '!=', auth()->user()->email)
                                ->where('is_read', false);
                        }
                    ])->get()->sum('unread_count');

                $view->with('unreadChatCount', $unreadChatCount);
            }
        });

        // Register Sidebar Composer for caching statistics
        View::composer('layouts.partials.tailwind-nav-items', \App\Http\ViewComposers\SidebarComposer::class);
    }
}
