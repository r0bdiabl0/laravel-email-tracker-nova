<?php

declare(strict_types=1);

namespace R0bdiabl0\EmailTrackerNova\Nova\Filters;

use Illuminate\Database\Eloquent\Builder;
use Laravel\Nova\Filters\Filter;
use Laravel\Nova\Http\Requests\NovaRequest;

class BounceTypeFilter extends Filter
{
    public $name = 'Bounce Type';

    public function apply(NovaRequest $request, $query, $value): Builder
    {
        return $query->where('type', $value);
    }

    public function options(NovaRequest $request): array
    {
        return [
            'Permanent' => 'Permanent',
            'Transient' => 'Transient',
        ];
    }
}
