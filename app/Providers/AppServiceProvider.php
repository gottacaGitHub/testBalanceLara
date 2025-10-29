<?php

namespace App\Providers;

use App\Contracts\Services\TransactionServiceInterface;
use App\Services\TransactionService;
use Illuminate\Support\ServiceProvider;
use App\Contracts\Repositories\UserRepositoryInterface;
use App\Contracts\Repositories\BalanceRepositoryInterface;
use App\Contracts\Repositories\TransactionRepositoryInterface;
use App\Contracts\Services\BalanceServiceInterface;
use App\Repositories\UserRepository;
use App\Repositories\BalanceRepository;
use App\Repositories\TransactionRepository;
use App\Services\BalanceService;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Repositories
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(BalanceRepositoryInterface::class, BalanceRepository::class);
        $this->app->bind(TransactionRepositoryInterface::class, TransactionRepository::class);

        // Services
        $this->app->bind(BalanceServiceInterface::class, BalanceService::class);
        $this->app->bind(TransactionServiceInterface::class, TransactionService::class);
    }

    public function boot(): void
    {
        //
    }
}
