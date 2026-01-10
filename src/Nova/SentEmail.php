<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerNova\Nova;

use Laravel\Nova\Fields\Badge;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use R0bdiabl0\EmailTracker\ModelResolver;

class SentEmail extends Resource
{
    public static $model;

    public static $title = 'email';

    public static $search = ['email', 'message_id'];

    public static $group = 'Email Tracker';

    public static function label(): string
    {
        return 'Sent Emails';
    }

    public static function singularLabel(): string
    {
        return 'Sent Email';
    }

    public function __construct($resource = null)
    {
        static::$model = ModelResolver::get('sent_email');
        parent::__construct($resource);
    }

    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            Text::make('Recipient', 'email')
                ->sortable()
                ->copyable(),

            Badge::make('Provider')
                ->map([
                    'ses' => 'info',
                    'resend' => 'info',
                    'mailgun' => 'info',
                    'sendgrid' => 'info',
                    'postmark' => 'info',
                    'postal' => 'info',
                ])
                ->sortable(),

            Text::make('Message ID', 'message_id')
                ->hideFromIndex()
                ->copyable(),

            DateTime::make('Sent At', 'sent_at')
                ->sortable(),

            DateTime::make('Delivered At', 'delivered_at')
                ->sortable()
                ->nullable(),

            Badge::make('Delivered', function () {
                return $this->resource->delivered_at !== null ? 'Yes' : 'No';
            })
                ->map([
                    'Yes' => 'success',
                    'No' => 'warning',
                ])
                ->onlyOnIndex(),

            Badge::make('Bounced', function () {
                return $this->resource->emailBounce()->exists() ? 'Yes' : 'No';
            })
                ->map([
                    'Yes' => 'danger',
                    'No' => 'success',
                ])
                ->onlyOnIndex(),

            Badge::make('Complained', function () {
                return $this->resource->emailComplaint()->exists() ? 'Yes' : 'No';
            })
                ->map([
                    'Yes' => 'danger',
                    'No' => 'success',
                ])
                ->onlyOnIndex(),

            Boolean::make('Bounce Tracking', 'bounce_tracking')
                ->hideFromIndex(),

            Boolean::make('Complaint Tracking', 'complaint_tracking')
                ->hideFromIndex(),

            Boolean::make('Delivery Tracking', 'delivery_tracking')
                ->hideFromIndex(),
        ];
    }

    public function cards(NovaRequest $request): array
    {
        return [];
    }

    public function filters(NovaRequest $request): array
    {
        return [
            new Filters\ProviderFilter,
            new Filters\DeliveredFilter,
        ];
    }

    public function lenses(NovaRequest $request): array
    {
        return [];
    }

    public function actions(NovaRequest $request): array
    {
        return [];
    }

    public static function authorizedToCreate(NovaRequest $request): bool
    {
        return false;
    }

    public function authorizedToUpdate(NovaRequest $request): bool
    {
        return false;
    }

    public function authorizedToDelete(NovaRequest $request): bool
    {
        return false;
    }
}
