I want to create a minimal "module" for FreeScout, i.e. a custom plugin for that system.

## Scope

The plugin is called "Custom JS", and its purpose is to allow the FreeScout instance admin to define a block of custom JS which will be injected into the page in a `<script>` tag at the end of the HTML page.

It should add a new settings page under `/app-settings`, which should show a text area for entering the JS and a "Save" button.

The new `<script>` tag should then be added to the HTML on any page whose path doesn't start with `/app-settings`.

The resulting code should be the bare minimum

## Development Docs

FreeScout Modules Development Guide: https://docs.google.com/document/d/e/2PACX-1vSLbWqFvwlTvr_akQ9hu52-TfRJ9J-0HhpMuuvxHq5ch9qkI6HoGat8Y2mDxyMTasFX2ijSybNFCkBx/pub

FreeScout Modules are developed using Laravel-Modules v2 package: https://laravelmodules.com/docs/12/getting-started/introduction

See @docs/dropkickjs-example.txt for a bare-bones module that adds a block of JS to all pages.

Use pure PHP.

## Requirements

 - FreeScout 1.8
 - PHP 8.3
