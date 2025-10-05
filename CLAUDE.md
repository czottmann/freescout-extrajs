# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with
code in this repository.

## Project Overview

This is a FreeScout module called "ExtraJS" that allows admins to inject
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

- Module folder name: Singular, unique (e.g., `ExtraJS`)
- Module alias in `module.json`: Lowercase folder name, unique (e.g.,
  `extrajs`)
- Always define module constant: `define('EXTRAJS_MODULE', 'extrajs');` in
  service provider
- Use `\Module::findByAlias('extrajs')` to locate modules (never by name)

### Configuration

- Module settings stored via `\Option::get('extrajs.setting_name')` and
  `\Option::set('extrajs.setting_name', $value)`
- Always prefix options with module alias + dot
- Default settings defined in `Config/config.php` under
  `'options' => ['setting_name' => ['default' => value]]`

### Routes

- Defined in `Http/routes.php`
- Must include prefix: `'prefix' => \Helper::getSubdirectory()`
- Use module namespace: `'namespace' => 'Modules\ExtraJS\Http\Controllers'`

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
    $styles[] = \Module::getPublicPath(EXTRAJS_MODULE).'/css/module.css';
    return $styles;
});

\Eventy::addFilter('javascripts', function($javascripts) {
    $javascripts[] = \Module::getPublicPath(EXTRAJS_MODULE).'/js/module.js';
    return $javascripts;
});
```

## Development Workflow

### Creating a Module

```bash
# In FreeScout root directory:
php artisan module:make ExtraJS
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

Based on the DropkickJS example, the ExtraJS module should:

1. Add a settings page route under `/app-settings`
2. Store custom JS code in module options:
   `\Option::get('extrajs.custom_code')`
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
cd /Modules/ExtraJS
composer update
```

Commit the vendor directory with the module. Include autoload in service
provider:

```php
require_once __DIR__.'/../vendor/autoload.php';
```
