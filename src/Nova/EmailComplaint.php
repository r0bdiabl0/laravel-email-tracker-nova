<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerNova\Nova;

use Laravel\Nova\Fields\Badge;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Resource;
use R0bdiabl0\EmailTracker\ModelResolver;

class EmailComplaint extends Resource
{
    public static $model;

    public static $title = 'email';

    public static $search = ['email'];

    public static $group = 'Email Tracker';

    public static function label(): string
    {
        return 'Complaints';
    }

    public static function singularLabel(): string
    {
        return 'Complaint';
    }

    public function __construct($resource = null)
    {
        static::$model = ModelResolver::get('email_complaint');
        parent::__construct($resource);
    }

    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            Text::make('Email')
                ->sortable()
                ->copyable(),

            Badge::make('Type')
                ->map([
                    'spam' => 'danger',
                    'abuse' => 'danger',
                ])
                ->sortable(),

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

            DateTime::make('Complained At', 'complained_at')
                ->sortable(),

            BelongsTo::make('Sent Email', 'sentEmail', SentEmail::class)
                ->nullable(),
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
