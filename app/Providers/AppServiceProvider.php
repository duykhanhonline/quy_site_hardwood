<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Contracts\View\View;
use App\Models\FullTextModel;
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
        //

        view()->composer('layouts.main',function(View $view){

            $footer = FullTextModel::find(2);
            $footer2 = FullTextModel::find(3);
            $footer3 = FullTextModel::find(4);
            $footer5 = FullTextModel::find(5);
            $view->with('footer1',$footer);
            $view->with('footer2',$footer2);
            $view->with('footer3',$footer3);
            $view->with('footer5',$footer5);
          

        });
    }
}
