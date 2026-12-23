<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerNova;

use Illuminate\Support\ServiceProvider;
use Laravel\Nova\Nova;
use R0bdiabl0\EmailTracker\ModelResolver;
use R0bdiabl0\EmailTracker\Models\EmailBounce as EmailBounceModel;
use R0bdiabl0\EmailTracker\Models\EmailComplaint as EmailComplaintModel;
use R0bdiabl0\EmailTracker\Models\SentEmail as SentEmailModel;
use R0bdiabl0\EmailTrackerNova\Nova\EmailBounce;
use R0bdiabl0\EmailTrackerNova\Nova\EmailComplaint;
use R0bdiabl0\EmailTrackerNova\Nova\SentEmail;

class EmailTrackerNovaServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        SentEmail::$model = $this->resolveModel('sent_email', SentEmailModel::class);
        EmailBounce::$model = $this->resolveModel('email_bounce', EmailBounceModel::class);
        EmailComplaint::$model = $this->resolveModel('email_complaint', EmailComplaintModel::class);

        $this->registerResources();

        $this->publishes([
            __DIR__.'/../config/email-tracker-nova.php' => config_path('email-tracker-nova.php'),
        ], 'email-tracker-nova-config');
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/email-tracker-nova.php', 'email-tracker-nova');
    }

    private function resolveModel(string $key, string $default): string
    {
        return config('email-tracker.models.'.$key) === null
            ? $default
            : ModelResolver::get($key);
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
