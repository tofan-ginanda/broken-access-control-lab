<?php

namespace App\Providers;

use App\Contracts\Authorization\AccessStrategy;
use App\Services\Authorization\Secure\SecureAccessStrategy;
use App\Services\Authorization\Vulnerable\VulnerableAccessStrategy;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class LabServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AccessStrategy::class, function (): AccessStrategy {
            return config('lab.mode') === 'vulnerable'
                ? new VulnerableAccessStrategy()
                : new SecureAccessStrategy();
        });
    }

    public function boot(): void
    {
        if (app()->environment('production') && config('lab.mode') === 'vulnerable') {
            throw new RuntimeException('LAB_MODE=vulnerable tidak boleh dijalankan pada APP_ENV=production.');
        }
    }
}
