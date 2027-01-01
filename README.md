# Amr LMS

**Amr LMS** is a learning management system plugin for WordPress. It provides
courses, lessons, topics, quizzes, questions, certificates, groups and progress
tracking, with a modern (AL30) front-end theme.

- **Plugin slug:** `amr-lms`
- **Main file:** `amrlms-lms.php`
- **Version:** 1.0.0
- **Text domain:** `amrlms`
- **License:** GPL v2 (see [`LICENSE`](LICENSE))

## Requirements

- WordPress 6.9 or newer (tested up to 7.1.5)
- PHP 7.4 or newer

## Installation

1. Copy the `amr-lms` folder into `wp-content/plugins/`.
2. Activate **Amr - LMS** from the WordPress **Plugins** screen.

> The `vendor/` and `vendor-prefixed/` dependency folders are committed to this
> repository and must be present — there is no build step to regenerate them.

## Repository layout

| Path | Purpose |
| --- | --- |
| `amrlms-lms.php` | Plugin bootstrap / header |
| `includes/` | Core modules, admin, settings, REST, shortcodes, etc. |
| `src/` | Namespaced `AmrLms\` classes (PSR-4) + compiled assets |
| `themes/` | Front-end themes (`al30` modern, legacy) |
| `assets/` | CSS, JS, images, demo content |
| `languages/` | Translation files (`.pot`, `.po`, `.mo`) |
| `vendor/`, `vendor-prefixed/` | Bundled third-party libraries |

## License

This project is licensed under the GNU General Public License v2 or later.
See the [`LICENSE`](LICENSE) file for details.
