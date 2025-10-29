<?php

namespace App\Repositories;

use App\Models\User;
use App\Contracts\Repositories\UserRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserRepository implements UserRepositoryInterface
{
    public function findOrFail(int $userId): User
    {
        $user = User::find($userId);

        if (!$user) {
            throw new ModelNotFoundException("Пользователь с ID {$userId} не найден.");
        }

        return $user;
    }

    public function exists(int $userId): bool
    {
        return User::where('id', $userId)->exists();
    }
}
