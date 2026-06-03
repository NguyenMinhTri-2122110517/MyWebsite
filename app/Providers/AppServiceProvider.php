<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Menu;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer([
            'client.*',
            'client.partials.header',
            'client.partials.navbar',
        ], function ($view) {
            $mainMenus = Cache::remember('navbar_main_menus', 60, function () {
                return Menu::with('children')
                    ->where('status', 1)
                    ->where('position', 'mainmenu')
                    ->whereNull('parent_id')
                    ->orderBy('sort_order', 'asc')
                    ->get();
            });

            $categories = Cache::remember('navbar_categories', 60, function () {
                return Category::select('cateid', 'catename', 'slug', 'thumbnail')
                    ->where('status', 1)
                    ->orderBy('catename', 'asc')
                    ->get();
            });

            $brands = Cache::remember('navbar_brands', 60, function () {
                return Brand::select('id', 'brandname', 'slug', 'thumbnail')
                    ->where('status', 1)
                    ->orderBy('brandname', 'asc')
                    ->get();
            });

            $view->with([
                'mainMenus' => $mainMenus,
                'categories' => $categories,
                'brands' => $brands,
            ]);
        });
    }
}