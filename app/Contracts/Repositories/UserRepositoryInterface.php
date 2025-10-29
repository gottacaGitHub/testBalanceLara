<?php

namespace App\Contracts\Repositories;

use App\Models\User;

interface UserRepositoryInterface
{
    public function findOrFail(int $userId): User;
    public function exists(int $userId): bool;
}
