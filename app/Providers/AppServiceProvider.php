<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Menu;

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
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                // Join privileges to get allowed menus
                $menus = Menu::join('privileges', 'menu.id_menu', '=', 'privileges.id_menu')
                            ->select('menu.*')
                            ->where('privileges.id_level', $user->level)
                            ->orderBy('menu.id_menu')
                            ->get();
                $view->with('sidebarMenus', $menus);
            }
        });
    }
}
