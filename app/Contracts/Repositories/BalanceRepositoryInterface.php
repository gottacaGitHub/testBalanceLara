<?php

namespace App\Contracts\Repositories;

use App\Models\Balance;

interface BalanceRepositoryInterface
{
    public function findOrCreateByUser(int $userId): Balance;
    public function updateBalance(int $userId, float $amount): Balance;
    public function getBalance(int $userId): float;
    public function lockForUpdate(int $userId): Balance;
}
