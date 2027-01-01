<?php

namespace LaveroAdmin\Admin\Helpers;

use Illuminate\Support\ServiceProvider;

class HelpersServiceProvider extends ServiceProvider
{
    /**
     * {@inheritdoc}
     */
    public function boot()
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'lavero-admin-helpers');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'lavero-admin-helpers');

        $this->registerPublishing();

        Helpers::boot();
    }

    /**
     * Register publishable resources for safe customization.
     *
     * @return void
     */
    protected function registerPublishing()
    {
        $langPath = function_exists('lang_path')
            ? lang_path('vendor/lavero-admin-helpers')
            : resource_path('lang/vendor/lavero-admin-helpers');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/lavero-admin-helpers'),
        ], 'lavero-admin-helpers-views');

        $this->publishes([
            __DIR__.'/../resources/lang' => $langPath,
        ], 'lavero-admin-helpers-lang');
    }
}
