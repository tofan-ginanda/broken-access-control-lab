<?php

namespace App\Providers;

use App\Contracts\Authorization\AccessStrategy;
use App\Contracts\Authorization\AdminAuthorizationStrategy;
use App\Contracts\Authorization\ProfileAuthorizationStrategy;
use App\Contracts\Authorization\TicketAuthorizationStrategy;
use App\Services\Authorization\Secure\SecureAccessStrategy;
use App\Services\Authorization\Secure\SecureAdminAuthorizationStrategy;
use App\Services\Authorization\Secure\SecureProfileAuthorizationStrategy;
use App\Services\Authorization\Secure\SecureTicketAuthorizationStrategy;
use App\Services\Authorization\Vulnerable\VulnerableAccessStrategy;
use App\Services\Authorization\Vulnerable\VulnerableAdminAuthorizationStrategy;
use App\Services\Authorization\Vulnerable\VulnerableProfileAuthorizationStrategy;
use App\Services\Authorization\Vulnerable\VulnerableTicketAuthorizationStrategy;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class LabServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TicketAuthorizationStrategy::class, function (): TicketAuthorizationStrategy {
            return config('lab.mode') === 'vulnerable'
                ? new VulnerableTicketAuthorizationStrategy
                : new SecureTicketAuthorizationStrategy;
        });

        $this->app->bind(ProfileAuthorizationStrategy::class, function (): ProfileAuthorizationStrategy {
            return config('lab.mode') === 'vulnerable'
                ? new VulnerableProfileAuthorizationStrategy
                : new SecureProfileAuthorizationStrategy;
        });

        $this->app->bind(AdminAuthorizationStrategy::class, function (): AdminAuthorizationStrategy {
            return config('lab.mode') === 'vulnerable'
                ? new VulnerableAdminAuthorizationStrategy
                : new SecureAdminAuthorizationStrategy;
        });

        $this->app->bind(AccessStrategy::class, function (): AccessStrategy {
            return config('lab.mode') === 'vulnerable'
                ? new VulnerableAccessStrategy(app(TicketAuthorizationStrategy::class), app(ProfileAuthorizationStrategy::class), app(AdminAuthorizationStrategy::class))
                : new SecureAccessStrategy(app(TicketAuthorizationStrategy::class), app(ProfileAuthorizationStrategy::class), app(AdminAuthorizationStrategy::class));
        });
    }

    public function boot(): void
    {
        if (app()->environment('production') && config('lab.mode') === 'vulnerable') {
            throw new RuntimeException('LAB_MODE=vulnerable tidak boleh dijalankan pada APP_ENV=production.');
        }
    }
}
