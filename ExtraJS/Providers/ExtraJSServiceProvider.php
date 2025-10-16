<?php

namespace Modules\ExtraJS\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;

define("EXTRAJS_MODULE", "extrajs");

class ExtraJSServiceProvider extends ServiceProvider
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
            EXTRAJS_MODULE,
        );
    }

    /**
     * Register views.
     *
     * @return void
     */
    public function registerViews()
    {
        $viewPath = resource_path("views/modules/" . EXTRAJS_MODULE);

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
                    return $path . "/modules/" . EXTRAJS_MODULE;
                }, \Config::get("view.paths")),
                [$sourcePath],
            ),
            EXTRAJS_MODULE,
        );
    }

    /**
     * Register module hooks.
     */
    public function hooks()
    {
        // Add settings sidebar section
        \Eventy::addFilter(
            "settings.sections",
            function ($sections) {
                $sections[EXTRAJS_MODULE] = [
                    "title" => __("Extra JS"),
                    "icon" => "console",
                    "order" => 400,
                ];
                return $sections;
            },
            20,
        );

        // Add settings values
        \Eventy::addFilter(
            "settings.section_settings",
            function ($settings, $section) {
                if ($section == EXTRAJS_MODULE) {
                    $js_blocks_data = \Option::get("extrajs.js_blocks");
                    
                    // Migrate from old custom_code if js_blocks doesn't exist
                    if ($js_blocks_data === null) {
                        $custom_code = \Option::get("extrajs.custom_code", "");
                        if (!empty($custom_code)) {
                            $js_blocks = [[
                                'title' => 'Legacy Code',
                                'code' => $custom_code
                            ]];
                        } else {
                            $js_blocks = [];
                        }
                        // Save the new format and clean up old option
                        $json_data = json_encode($js_blocks, JSON_THROW_ON_ERROR);
                        \Option::set("extrajs.js_blocks", $json_data);
                        \Option::remove("extrajs.custom_code");
                    } else {
                        // Handle both string and array cases
                        if (is_array($js_blocks_data)) {
                            $js_blocks = $js_blocks_data;
                        } else {
                            $js_blocks = json_decode($js_blocks_data, true) ?: [];
                        }
                    }
                    
                    $settings["extrajs.js_blocks"] = $js_blocks;
                }
                return $settings;
            },
            20,
            2,
        );

        // Add settings view
        \Eventy::addFilter(
            "settings.view",
            function ($view, $section) {
                if ($section == EXTRAJS_MODULE) {
                    $view = "extrajs::settings";
                }
                return $view;
            },
            20,
            2,
        );

        // Save settings
        \Eventy::addFilter(
            "settings.before_save",
            function ($request, $section, $settings) {
                if ($section != EXTRAJS_MODULE) {
                    return $request;
                }

                $js_blocks = $request->input("settings.extrajs.js_blocks", []);
                
                // Validate and clean the data
                $clean_blocks = [];
                if (is_array($js_blocks)) {
                    foreach ($js_blocks as $block) {
                        if (is_array($block) && isset($block['code'])) {
                            $clean_blocks[] = [
                                'title' => $block['title'] ?? '',
                                'code' => $block['code'] ?? ''
                            ];
                        }
                    }
                }
                
                // Store as JSON string, not array
                $json_data = json_encode($clean_blocks, JSON_THROW_ON_ERROR);
                \Option::set("extrajs.js_blocks", $json_data);

                return $request;
            },
            20,
            4,
        );

        // Inject custom JavaScript into pages (excluding settings pages)
        \Eventy::addAction(
            "layout.body_bottom",
            function () {
                // Don't inject on settings pages
                if (strpos(request()->path(), "app-settings") === false && strpos(request()->path(), "modules/list") === false) {
                    // Check for migration first
                    $js_blocks_data = \Option::get("extrajs.js_blocks");
                    
                    if ($js_blocks_data === null) {
                        // Migrate from old format on-the-fly for injection
                        $custom_code = \Option::get("extrajs.custom_code", "");
                        if (!empty($custom_code)) {
                            $js_blocks = [[
                                'title' => 'Legacy Code',
                                'code' => $custom_code
                            ]];
                            // Save new format and clean up
                            $json_data = json_encode($js_blocks, JSON_THROW_ON_ERROR);
                            \Option::set("extrajs.js_blocks", $json_data);
                            \Option::remove("extrajs.custom_code");
                        } else {
                            $js_blocks = [];
                        }
                    } else {
                        // Handle both string and array cases
                        if (is_array($js_blocks_data)) {
                            $js_blocks = $js_blocks_data;
                        } else {
                            $js_blocks = json_decode($js_blocks_data, true) ?: [];
                        }
                    }

                    $all_code = "";
                    foreach ($js_blocks as $block) {
                        if (!empty($block['code'])) {
                            $title = !empty($block['title']) ? $block['title'] : 'Untitled Block';
                            $all_code .= "/* " . $title . " */\n";
                            $all_code .= $block['code'] . "\n\n";
                        }
                    }

                    if (!empty(trim($all_code))) {
                        $nonce = \Helper::cspNonce();
                        echo '<script type="text/javascript" nonce="' .
                            $nonce .
                            '">' .
                            "\n";
                        echo $all_code;
                        echo "</script>";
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
