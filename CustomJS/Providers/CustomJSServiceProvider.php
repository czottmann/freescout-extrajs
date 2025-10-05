<?php

namespace Modules\CustomJS\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;

define("CUSTOMJS_MODULE", "customjs");

class CustomJSServiceProvider extends ServiceProvider
{
    /**
     * Boot the application events.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerConfig();
        $this->registerViews();
        $this->hooks();
    }

    /**
     * Register config.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->mergeConfigFrom(
            __DIR__ . "/../Config/config.php",
            CUSTOMJS_MODULE,
        );
    }

    /**
     * Register views.
     *
     * @return void
     */
    public function registerViews()
    {
        $viewPath = resource_path("views/modules/" . CUSTOMJS_MODULE);

        $sourcePath = __DIR__ . "/../Resources/views";

        $this->publishes(
            [
                $sourcePath => $viewPath,
            ],
            "views",
        );

        $this->loadViewsFrom(
            array_merge(
                array_map(function ($path) {
                    return $path . "/modules/" . CUSTOMJS_MODULE;
                }, \Config::get("view.paths")),
                [$sourcePath],
            ),
            CUSTOMJS_MODULE,
        );
    }

    /**
     * Register module hooks.
     */
    public function hooks()
    {
        // Add settings sidebar section
        \Eventy::addFilter('settings.sections', function($sections) {
            $sections[CUSTOMJS_MODULE] = ['title' => __('Custom JS'), 'icon' => 'code', 'order' => 400];
            return $sections;
        }, 20);

        // Add settings values
        \Eventy::addFilter('settings.section_settings', function($settings, $section) {
            if ($section == CUSTOMJS_MODULE) {
                $settings['customjs.custom_code'] = \Option::get('customjs.custom_code', '');
            }
            return $settings;
        }, 20, 2);

        // Add settings view
        \Eventy::addFilter('settings.view', function($view, $section) {
            if ($section == CUSTOMJS_MODULE) {
                $view = 'customjs::settings';
            }
            return $view;
        }, 20, 2);

        // Save settings
        \Eventy::addFilter('settings.before_save', function($request, $section, $settings) {
            if ($section != CUSTOMJS_MODULE) {
                return $request;
            }

            \Option::set('customjs.custom_code', $request->input('settings.customjs.custom_code', ''));

            return $request;
        }, 20, 4);

        // Inject custom JavaScript into pages (excluding settings pages)
        \Eventy::addAction(
            "layout.body_bottom",
            function () {
                // Don't inject on settings pages
                if (strpos(request()->path(), "app-settings") === false) {
                    $custom_code = \Option::get("customjs.custom_code", "");

                    if (!empty($custom_code)) {
                        echo '<script type="text/javascript">' . "\n";
                        echo $custom_code . "\n";
                        echo '</script>';
                    }
                }
            },
            20,
            1,
        );
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }
}
