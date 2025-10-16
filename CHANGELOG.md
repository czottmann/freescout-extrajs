# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.1.0] - 2025-10-16

### Added
- **Multiple JS Blocks Support**: Enhanced the module to support multiple JavaScript blocks with individual titles
  - **Improved UI**: Replaced single textarea with organized panel-based interface for better code organization
  - **Automatic Migration**: Seamless migration from single `custom_code` format to multiple blocks format

## [1.0.0] - Initial Release

### Added
- Basic JavaScript injection functionality
- Single textarea for custom JavaScript code
- Settings page at `/app-settings/extrajs`
- Automatic injection into all non-settings pages
- CSP nonce support for secure script execution
