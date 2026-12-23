# Laravel Email Tracker - Nova Plugin

[![Latest Version on Packagist](https://img.shields.io/packagist/v/r0bdiabl0/laravel-email-tracker-nova.svg?style=flat-square)](https://packagist.org/packages/r0bdiabl0/laravel-email-tracker-nova)
[![License](https://img.shields.io/packagist/l/r0bdiabl0/laravel-email-tracker-nova.svg?style=flat-square)](https://packagist.org/packages/r0bdiabl0/laravel-email-tracker-nova)

A **Laravel Nova v4/v5 admin panel plugin** for [Laravel Email Tracker](https://github.com/r0bdiabl0/laravel-email-tracker). Provides resources for managing your email tracking data.

## Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Resources](#resources)
- [Configuration](#configuration)
- [Custom Tracker Models](#custom-tracker-models)
- [Customizing Resources](#customizing-resources)
- [Related Packages](#related-packages)
- [Contributing](#contributing)
- [Credits](#credits)
- [License](#license)

## Features

- **Sent Emails Resource** - Browse, search, and filter sent emails
- **Bounces Resource** - View bounce records with type badges
- **Complaints Resource** - Track spam complaints
- **Provider Filtering** - Filter by email provider
- **Read-Only** - Safe viewing without accidental modifications
- **Nova v4 & v5 Compatible**

## Requirements

- PHP 8.2+
- Laravel 12 or 13 (tested in CI). Laravel 11 is end of life, and Composer blocks it because of its security advisories.
- Laravel Nova 4.0+ or 5.0+
- [r0bdiabl0/laravel-email-tracker](https://github.com/r0bdiabl0/laravel-email-tracker) `^1.7`

Laravel 13 requires PHP 8.3+ and a Nova version that supports Laravel 13.

## Installation

If Nova is new to your application, add its Composer repository to the application's `composer.json`. Nova requires a license. Configure Composer authentication privately using the [official Nova installation guide](https://nova.laravel.com/docs/v5/installation#installing-nova-via-composer).

```bash
composer config repositories.nova '{"type":"composer","url":"https://nova.laravel.com"}'
```

First, install the main email tracker package if you haven't:

```bash
composer require r0bdiabl0/laravel-email-tracker
php artisan email-tracker:install
```

Then install the Nova plugin:

```bash
composer require r0bdiabl0/laravel-email-tracker-nova
```

The resources are auto-registered via the service provider.

Optionally publish the config:

```bash
php artisan vendor:publish --tag=email-tracker-nova-config
```

## Resources

### Sent Emails

Browse all tracked emails with:
- Search by recipient email or message ID
- Filter by provider (SES, Resend, Mailgun, etc.)
- Filter by delivery status
- View delivery, bounce, and complaint status

### Bounces

View bounce records with:
- Permanent vs Transient type badges
- Provider filtering
- Link to original sent email

### Complaints

View spam complaints with:
- Type badge (spam, abuse)
- Provider filtering
- Link to original sent email

## Configuration

```php
// config/email-tracker-nova.php

return [
    'navigation' => [
        'group' => 'Email Tracker',
    ],

    'resources' => [
        'sent_emails' => true,
        'bounces' => true,
        'complaints' => true,
    ],

    'default_days' => 30,
];
```

## Custom Tracker Models

Configure custom tracker models in `config/email-tracker.php` under `models.sent_email`, `models.email_bounce`, and `models.email_complaint`. Entries you leave unset use the default model classes. Resource lookup resolves the configured models before Nova instantiates their resources.

## Customizing Resources

If you need to customize the resources, you can extend them:

```php
namespace App\Nova;

use R0bdiabl0\EmailTrackerNova\Nova\SentEmail as BaseSentEmail;

class SentEmail extends BaseSentEmail
{
    public function fields(NovaRequest $request): array
    {
        return array_merge(parent::fields($request), [
            // Add your custom fields
        ]);
    }
}
```

Then register your custom resource instead in `NovaServiceProvider`:

```php
public function resources()
{
    Nova::resources([
        \App\Nova\SentEmail::class,
        // ...
    ]);
}
```

## Related Packages

- [laravel-email-tracker](https://github.com/r0bdiabl0/laravel-email-tracker) - Main email tracking package (required)
- [laravel-email-tracker-filament](https://github.com/r0bdiabl0/laravel-email-tracker-filament) - Filament admin panel plugin

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create a feature branch
3. Make your changes with tests
4. Run `composer test` and `composer format`
5. Submit a pull request

For bugs and feature requests, please [open an issue](https://github.com/r0bdiabl0/laravel-email-tracker-nova/issues).

## Credits

- [Robert Pettique](https://github.com/r0bdiabl0) - Author and maintainer

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
