# Custom JS Module for FreeScout

A minimal FreeScout module that allows administrators to inject custom
JavaScript code into all pages.

## Scope

The plugin is called "Custom JS", and its purpose is to allow the FreeScout
instance admin to define a block of custom JS which will be injected into the
page in a `<script>` tag at the end of the HTML page.

It should add a new settings page under `/app-settings`, which should show a
text area for entering the JS and a "Save" button.

The new `<script>` tag should then be added to the HTML on any page whose path
doesn't start with `/app-settings`.

The resulting code should be the bare minimum.

## Requirements

- FreeScout 1.8+
- PHP 8.3+

## Implementation Status

✅ **COMPLETED**

### Implemented Features

1. **Settings Sidebar Integration**
   - Added "Custom JS" entry to Settings sidebar using `settings.sections`
     filter
   - Icon: code (Glyphicon)
   - Order: 400

2. **Settings Page**
   - Simple form with textarea for JavaScript code input
   - Integrated with FreeScout's built-in SettingsController
   - Uses `settings.section_settings` filter for loading values
   - Uses `settings.view` filter to specify view template
   - Uses `settings.before_save` filter for saving

3. **JavaScript Injection**
   - Hooks into `javascript` action
   - Injects stored code on all pages except `/app-settings/*`
   - Code stored in options table as `customjs.custom_code`

4. **Module Structure**
   - `CustomJS/Providers/CustomJSServiceProvider.php` - Main service provider
     with Eventy hooks
   - `CustomJS/Resources/views/settings.blade.php` - Settings form view
   - `CustomJS/Config/config.php` - Default configuration
   - `CustomJS/module.json` - Module metadata
   - `CustomJS/composer.json` - Autoload configuration
   - `CustomJS/README.md` - Installation and usage documentation

### Key Implementation Details

- Uses FreeScout's Eventy hook system for all integrations
- No custom routes or controllers needed (uses built-in SettingsController)
- Drag-and-drop installation (no composer commands needed)
- Module activation/deactivation through FreeScout admin interface

## Development Docs

FreeScout Modules Development Guide:
https://docs.google.com/document/d/e/2PACX-1vSLbWqFvwlTvr_akQ9hu52-TfRJ9J-0HhpMuuvxHq5ch9qkI6HoGat8Y2mDxyMTasFX2ijSybNFCkBx/pub

FreeScout Modules are developed using Laravel-Modules v2 package:
https://laravelmodules.com/docs/12/getting-started/introduction

Reference implementations:

- @docs/dropkickjs-example.txt - Bare-bones module that adds JS to all pages
- @docs/freescout-sample-module.txt - Official sample module
- Themes Module: https://github.com/avenjamin/freescout-Themes-Module
