<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerNova\Nova\Filters;

use Illuminate\Database\Eloquent\Builder;
use Laravel\Nova\Filters\Filter;
use Laravel\Nova\Http\Requests\NovaRequest;

class DeliveredFilter extends Filter
{
    public $name = 'Delivery Status';

    public function apply(NovaRequest $request, $query, $value): Builder
    {
        return match ($value) {
            'delivered' => $query->whereNotNull('delivered_at'),
            'pending' => $query->whereNull('delivered_at'),
            default => $query,
        };
    }

    public function options(NovaRequest $request): array
    {
        return [
            'Delivered' => 'delivered',
            'Pending' => 'pending',
        ];
    }
}
