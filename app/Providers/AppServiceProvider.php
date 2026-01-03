<?php

namespace App\Providers;

use App\Models\Cart;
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
        // To count the total product in cart (used in layout file cart icon)
        View::composer('*', function ($view) {
            $cartCount = Cart::where('user_id', auth()->id())->sum('quantity');
            $view->with('cartCount', $cartCount);
        });
    }
}
