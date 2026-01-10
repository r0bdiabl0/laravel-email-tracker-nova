<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerNova;

use Illuminate\Support\ServiceProvider;
use Laravel\Nova\Nova;
use R0bdiabl0\EmailTrackerNova\Nova\SentEmail;
use R0bdiabl0\EmailTrackerNova\Nova\EmailBounce;
use R0bdiabl0\EmailTrackerNova\Nova\EmailComplaint;

class EmailTrackerNovaServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Nova::resources([
            SentEmail::class,
            EmailBounce::class,
            EmailComplaint::class,
        ]);

        $this->publishes([
            __DIR__ . '/../config/email-tracker-nova.php' => config_path('email-tracker-nova.php'),
        ], 'email-tracker-nova-config');
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/email-tracker-nova.php', 'email-tracker-nova');
    }
}
