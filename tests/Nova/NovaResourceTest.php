<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerNova\Tests\Nova;

use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Foundation\Application;
use Laravel\Nova\Nova;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use R0bdiabl0\EmailTracker\Models\EmailBounce as BounceModel;
use R0bdiabl0\EmailTracker\Models\EmailComplaint as ComplaintModel;
use R0bdiabl0\EmailTracker\Models\SentEmail as SentEmailModel;
use R0bdiabl0\EmailTrackerNova\EmailTrackerNovaServiceProvider;
use R0bdiabl0\EmailTrackerNova\Nova\EmailBounce;
use R0bdiabl0\EmailTrackerNova\Nova\EmailComplaint;
use R0bdiabl0\EmailTrackerNova\Nova\SentEmail;

#[Group('nova')]
final class NovaResourceTest extends TestCase
{
    public function test_nova_constructs_bound_models_without_instantiating_resources(): void
    {
        if (! class_exists(Nova::class)) {
            self::markTestSkipped('Laravel Nova is not installed.');
        }

        $previousContainer = Container::getInstance();
        $app = new Application(dirname(__DIR__, 2));
        $customModel = new class extends SentEmailModel {};
        $app->instance('config', new Repository([
            'email-tracker' => ['models' => ['sent_email' => $customModel::class]],
        ]));

        try {
            (new EmailTrackerNovaServiceProvider($app))->boot();

            self::assertInstanceOf($customModel::class, SentEmail::newModel());
            self::assertInstanceOf(BounceModel::class, EmailBounce::newModel());
            self::assertInstanceOf(ComplaintModel::class, EmailComplaint::newModel());
        } finally {
            Container::setInstance($previousContainer);
        }
    }
}
