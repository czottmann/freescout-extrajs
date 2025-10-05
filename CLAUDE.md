# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with
code in this repository.

## Project Overview

This is a FreeScout module called "Custom JS" that allows admins to inject
custom JavaScript into FreeScout pages. It's a minimal Laravel-Modules-based
plugin that adds a settings page for entering JavaScript code and injects it
into all non-settings pages.

## Requirements

- FreeScout 1.8
- PHP 8.3
- Pure PHP only (no NodeJS, VueJS)

## Module Architecture

FreeScout modules use the
[Laravel-Modules v2](https://laravelmodules.com/docs/12/getting-started/introduction)
package. Key architectural points:

### Module Structure

- Modules live in `/Modules/{ModuleName}/` in the FreeScout installation
- Service providers handle module initialization and hook into FreeScout via
  actions/filters
- Use the [Eventy](https://github.com/tormjens/eventy) package for actions and
  filters (similar to WordPress hooks)

### Module Naming Conventions

- Module folder name: Singular, unique (e.g., `CustomJS`)
- Module alias in `module.json`: Lowercase folder name, unique (e.g.,
  `customjs`)
- Always define module constant: `define('CUSTOMJS_MODULE', 'customjs');` in
  service provider
- Use `\Module::findByAlias('customjs')` to locate modules (never by name)

### Configuration

- Module settings stored via `\Option::get('customjs.setting_name')` and
  `\Option::set('customjs.setting_name', $value)`
- Always prefix options with module alias + dot
- Default settings defined in `Config/config.php` under
  `'options' => ['setting_name' => ['default' => value]]`

### Routes

- Defined in `Http/routes.php`
- Must include prefix: `'prefix' => \Helper::getSubdirectory()`
- Use module namespace: `'namespace' => 'Modules\CustomJS\Http\Controllers'`

### JavaScript Injection

The primary mechanism for adding JS to pages:

```php
// In service provider boot():
\Eventy::addAction('javascript', function() {
    echo <<<JS
// Your JavaScript code here
JS;
}, -1, 3);
```

Priority: Lower numbers execute earlier (default is 20)

### Public Assets

Add CSS/JS files via filters:

```php
\Eventy::addFilter('stylesheets', function($styles) {
    $styles[] = \Module::getPublicPath(CUSTOMJS_MODULE).'/css/module.css';
    return $styles;
});

\Eventy::addFilter('javascripts', function($javascripts) {
    $javascripts[] = \Module::getPublicPath(CUSTOMJS_MODULE).'/js/module.js';
    return $javascripts;
});
```

## Development Workflow

### Creating a Module

```bash
# In FreeScout root directory:
php artisan module:make CustomJS
```

### Module Activation

Modules are activated via Manage > Modules in FreeScout admin interface

### Module Structure Files

- `module.json` - Module metadata (name, description, version, alias)
- `Providers/{ModuleName}ServiceProvider.php` - Main service provider
- `Http/routes.php` - Route definitions
- `Http/Controllers/` - Controllers
- `Resources/views/` - Blade templates
- `Config/config.php` - Module configuration
- `composer.json` - Module dependencies (if any)

## Implementation Pattern for This Module

Based on the DropkickJS example, the Custom JS module should:

1. Add a settings page route under `/app-settings`
2. Store custom JS code in module options:
   `\Option::get('customjs.custom_code')`
3. Use `\Eventy::addAction('javascript', ...)` to inject code on non-settings
   pages
4. Check current path before injection to exclude `/app-settings` pages

## Key FreeScout Hooks

- `javascript` - Add inline JS to page footer
- `javascripts` - Add JS file references
- `stylesheets` - Add CSS file references
- `settings.section_params` - Add validation rules for settings

## Composer Dependencies

Module may have its own `composer.json` and `vendor/` directory. If adding
dependencies:

```bash
cd /Modules/CustomJS
composer update
```

Commit the vendor directory with the module. Include autoload in service
provider:

```php
require_once __DIR__.'/../vendor/autoload.php';
```
