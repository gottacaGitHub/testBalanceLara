<?php

namespace App\Repositories;

use App\Models\Transaction;
use App\Contracts\Repositories\TransactionRepositoryInterface;
use Illuminate\Support\Collection;

class TransactionRepository implements TransactionRepositoryInterface
{
    public function create(array $data): Transaction
    {
        return Transaction::create($data);
    }

    public function findByUserId(int $userId): Collection
    {
        return Transaction::where('user_id', $userId)->get();
    }
}
