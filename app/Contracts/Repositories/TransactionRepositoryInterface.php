<?php

namespace App\Contracts\Repositories;

use App\Models\Transaction;
use Illuminate\Support\Collection;

interface TransactionRepositoryInterface
{
    public function create(array $data): Transaction;
    public function findByUserId(int $userId): Collection;
}
