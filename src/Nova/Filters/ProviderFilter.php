<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerNova\Nova\Filters;

use Illuminate\Database\Eloquent\Builder;
use Laravel\Nova\Filters\Filter;
use Laravel\Nova\Http\Requests\NovaRequest;

class ProviderFilter extends Filter
{
    public $name = 'Provider';

    public function apply(NovaRequest $request, $query, $value): Builder
    {
        return $query->where('provider', $value);
    }

    public function options(NovaRequest $request): array
    {
        return [
            'AWS SES' => 'ses',
            'Resend' => 'resend',
            'Mailgun' => 'mailgun',
            'SendGrid' => 'sendgrid',
            'Postmark' => 'postmark',
            'Postal' => 'postal',
        ];
    }
}
