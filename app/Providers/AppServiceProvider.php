<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('*', function ($view) {
            $category_product = DB::table('tbl_category_product')
                ->where('category_status', 0)
                ->orderBy('category_id', 'desc')
                ->get();
    
                $brand_product = DB::table('tbl_brand_product')
                ->where('brand_status', 0)
                ->orderBy('brand_id', 'desc')
                ->get();
        
            View::share('brand_product', $brand_product);
    
            $view->with('category_product', $category_product)
                 ->with('brand_product', $brand_product);
        }); 
    }
}
