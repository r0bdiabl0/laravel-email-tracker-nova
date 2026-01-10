<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerNova;

use Illuminate\Support\ServiceProvider;
use Laravel\Nova\Nova;
use R0bdiabl0\EmailTrackerNova\Nova\EmailBounce;
use R0bdiabl0\EmailTrackerNova\Nova\EmailComplaint;
use R0bdiabl0\EmailTrackerNova\Nova\SentEmail;

class EmailTrackerNovaServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerResources();

        $this->publishes([
            __DIR__.'/../config/email-tracker-nova.php' => config_path('email-tracker-nova.php'),
        ], 'email-tracker-nova-config');
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/email-tracker-nova.php', 'email-tracker-nova');
    }

    protected function registerResources(): void
    {
        $resources = [];

        if (config('email-tracker-nova.resources.sent_emails', true)) {
            $resources[] = SentEmail::class;
        }

        if (config('email-tracker-nova.resources.bounces', true)) {
            $resources[] = EmailBounce::class;
        }

        if (config('email-tracker-nova.resources.complaints', true)) {
            $resources[] = EmailComplaint::class;
        }

        if (! empty($resources)) {
            Nova::resources($resources);
        }
    }
}
