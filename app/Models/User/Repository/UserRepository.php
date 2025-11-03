<?php

namespace App\Models\User\Repository;

use App\Models\User\User;

class UserRepository
{
    public function create(array $data): User
    {
        /** @var User */
        return User::create($data);
    }

    public function count(): int
    {
        return User::count();
    }
}
