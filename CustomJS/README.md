# FreeScout Custom JS Module

A minimal FreeScout module that allows administrators to inject custom
JavaScript code into all FreeScout pages.

## Features

- Settings page to enter custom JavaScript code
- Automatic injection of custom JS into all non-settings pages
- Simple textarea interface for code management
- No external dependencies

## Requirements

- FreeScout 1.8+
- PHP 8.3+

## Installation

1. **Copy the module to FreeScout**

   Copy the `CustomJS` directory into your FreeScout installation's `Modules`
   directory:

   ```bash
   cp -r CustomJS /path/to/freescout/Modules/
   ```

   Or via SFTP:

   ```bash
   scp -r CustomJS root@your-server:/path/to/freescout/Modules/
   ```

2. **Set permissions**

   Ensure the module has the correct ownership:

   ```bash
   chown -R www-data:www-data /path/to/freescout/Modules/CustomJS/
   ```

3. **Activate the module**

   - Log in to FreeScout as an administrator
   - Navigate to **Manage** > **Modules**
   - Find **Custom JS** in the list
   - Click **Activate**

## Usage

1. Navigate to the settings page at `/app-settings/customjs`
2. Enter your custom JavaScript code in the textarea
3. Click **Save**

The JavaScript code will be automatically injected into all pages except
settings pages.

### Example Usage

```javascript
// Add a custom notification
console.log("Custom JS module is active");

// Modify page elements with jQuery
$(document).ready(function () {
  $('[title="Reply"]').css("background-color", "yellow");
});

// Add warnings to UI elements
$('[title="New Conversation"]').attr(
  "title",
  "New Conversation - Note: Custom warning here",
);
```

## How It Works

The module uses FreeScout's Eventy action/filter system to inject JavaScript:

1. Custom JS code is stored in the options table via
   `\Option::set('customjs.custom_code', $code)`
2. The ServiceProvider hooks into the `javascript` action
3. On page load, the hook checks if the current path is not a settings page
4. If valid, it outputs the stored custom JS code
5. FreeScout wraps the output in a `<script>` tag automatically

## File Structure

```
CustomJS/
├── Config/
│   └── config.php              # Module configuration
├── Http/
│   ├── Controllers/
│   │   └── CustomJSController.php  # Settings controller
│   └── routes.php              # Route definitions
├── Providers/
│   └── CustomJSServiceProvider.php # Main service provider
├── Resources/
│   └── views/
│       └── settings.blade.php  # Settings page template
├── composer.json               # Composer autoload configuration
├── module.json                 # Module metadata
└── README.md                   # This file
```

## Troubleshooting

1. **Module not appearing**: Clear FreeScout cache and ensure proper file
   permissions
2. **Settings page not accessible**: Verify you're logged in as an admin
3. **JS not injecting**: Check that the module is activated and the code is
   saved
4. **Permission errors**: Run
   `chown -R www-data:www-data /path/to/freescout/Modules/CustomJS/`

## Security Considerations

- Only administrators can access the settings page
- Be cautious with the JavaScript code you inject
- Test thoroughly before using in production
- Consider using Content Security Policy (CSP) headers if needed

## License

MIT
