<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ComposerServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer(['backend.layouts.layout'], 'App\Http\ViewComposers\Backend\CssComposer');
        View::composer(['backend.layouts.layout'], 'App\Http\ViewComposers\Backend\JsComposer');

        View::composer('*', 'App\Http\ViewComposers\CommonComposer');

        View::composer(['layouts.app'], 'App\Http\ViewComposers\Login\CssComposer');
        View::composer(['layouts.app'], 'App\Http\ViewComposers\Login\JsComposer');

        View::composer(['client.layouts.layout'], 'App\Http\ViewComposers\Client\CssComposer');
        View::composer(['client.layouts.layout'], 'App\Http\ViewComposers\Client\JsComposer');


    }
}
