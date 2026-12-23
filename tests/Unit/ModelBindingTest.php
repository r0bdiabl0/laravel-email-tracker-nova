<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerNova\Tests\Unit;

use Illuminate\Support\ServiceProvider;
use Laravel\Nova\Nova;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;
use R0bdiabl0\EmailTracker\Models\EmailBounce as DefaultBounce;
use R0bdiabl0\EmailTracker\Models\EmailComplaint as DefaultComplaint;
use R0bdiabl0\EmailTracker\Models\SentEmail as DefaultSentEmail;
use R0bdiabl0\EmailTrackerNova\EmailTrackerNovaServiceProvider;
use R0bdiabl0\EmailTrackerNova\Nova\EmailBounce;
use R0bdiabl0\EmailTrackerNova\Nova\EmailComplaint;
use R0bdiabl0\EmailTrackerNova\Nova\SentEmail;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class ModelBindingTest extends TestCase
{
    protected function setUp(): void
    {
        require __DIR__.'/../Fixtures/ModelBindingStubs.php';
        require_once __DIR__.'/../../src/EmailTrackerNovaServiceProvider.php';
        require_once __DIR__.'/../../src/Nova/SentEmail.php';
        require_once __DIR__.'/../../src/Nova/EmailBounce.php';
        require_once __DIR__.'/../../src/Nova/EmailComplaint.php';
    }

    public function test_configured_models_are_bound_before_nova_registers_resources(): void
    {
        ServiceProvider::$config = [
            'email-tracker.models.sent_email' => 'App\\Models\\TrackedEmail',
            'email-tracker.models.email_bounce' => 'App\\Models\\TrackedBounce',
            'email-tracker.models.email_complaint' => 'App\\Models\\TrackedComplaint',
        ];

        (new EmailTrackerNovaServiceProvider)->boot();

        self::assertSame([
            SentEmail::class => 'App\\Models\\TrackedEmail',
            EmailBounce::class => 'App\\Models\\TrackedBounce',
            EmailComplaint::class => 'App\\Models\\TrackedComplaint',
        ], Nova::$modelsAtRegistration);
    }

    public function test_missing_model_configuration_uses_defaults(): void
    {
        (new EmailTrackerNovaServiceProvider)->boot();

        self::assertSame([
            SentEmail::class => DefaultSentEmail::class,
            EmailBounce::class => DefaultBounce::class,
            EmailComplaint::class => DefaultComplaint::class,
        ], Nova::$modelsAtRegistration);
    }

    public function test_constructing_a_resource_does_not_rebind_its_model(): void
    {
        ServiceProvider::$config = [
            'email-tracker.models.sent_email' => 'App\\Models\\TrackedEmail',
            'email-tracker.models.email_bounce' => 'App\\Models\\TrackedBounce',
            'email-tracker.models.email_complaint' => 'App\\Models\\TrackedComplaint',
        ];

        foreach ([
            SentEmail::class => DefaultSentEmail::class,
            EmailBounce::class => DefaultBounce::class,
            EmailComplaint::class => DefaultComplaint::class,
        ] as $resource => $model) {
            $resource::$model = $model;
            new $resource;
            self::assertSame($model, $resource::$model);
        }
    }
}
