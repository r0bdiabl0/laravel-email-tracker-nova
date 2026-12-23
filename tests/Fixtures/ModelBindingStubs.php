<?php

declare(strict_types=1);

namespace Illuminate\Support {
    class ServiceProvider
    {
        public static array $config = [];

        protected function publishes(array $paths, ?string $group = null): void {}
    }
}

namespace Laravel\Nova {
    class Resource
    {
        public function __construct(public mixed $resource) {}
    }

    class Nova
    {
        public static array $modelsAtRegistration = [];

        public static function resources(array $resources): void
        {
            foreach ($resources as $resource) {
                self::$modelsAtRegistration[$resource] = $resource::$model;
            }
        }
    }
}

namespace R0bdiabl0\EmailTrackerNova {
    function config(string $key, mixed $default = null): mixed
    {
        return \Illuminate\Support\ServiceProvider::$config[$key] ?? $default;
    }

    function config_path(string $file): string
    {
        return 'config/'.$file;
    }
}

namespace R0bdiabl0\EmailTracker {
    class ModelResolver
    {
        public static function get(string $key): string
        {
            return \R0bdiabl0\EmailTrackerNova\config('email-tracker.models.'.$key)
                ?? throw new \InvalidArgumentException('Unknown model '.$key);
        }
    }
}
