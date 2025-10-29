<?php

namespace App\Repositories;

use App\Models\Balance;
use App\Contracts\Repositories\BalanceRepositoryInterface;
use Illuminate\Support\Facades\DB;

class BalanceRepository implements BalanceRepositoryInterface
{
    public function findOrCreateByUser(int $userId): Balance
    {
        return Balance::firstOrCreate(
            ['user_id' => $userId],
            ['amount' => 0]
        );
    }

    public function updateBalance(int $userId, float $amount): Balance
    {
        $balance = $this->findOrCreateByUser($userId);
        $balance->update(['amount' => $amount]);

        return $balance->fresh();
    }

    public function getBalance(int $userId): float
    {
        $balance = $this->findOrCreateByUser($userId);
        return (float) $balance->amount;
    }

    public function lockForUpdate(int $userId): Balance
    {
        return Balance::where('user_id', $userId)
            ->lockForUpdate()
            ->firstOr(function () use ($userId) {
                return Balance::create([
                    'user_id' => $userId,
                    'amount' => 0
                ]);
            });
    }
}
