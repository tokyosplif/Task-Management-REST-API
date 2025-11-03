<?php

namespace App\Service\Auth;

use App\Models\User\Repository\UserRepository;
use App\Models\User\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    private const ROLE_USER = 'user';
    private const ROLE_ADMIN = 'admin';

    private UserRepository $users;

    public function __construct(UserRepository $users)
    {
        $this->users = $users;
    }

    public function register(array $data): User
    {
        $role = $this->determineRoleForNewUser();

        return $this->users->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $role,
        ]);
    }

    private function determineRoleForNewUser(): string
    {
        return $this->users->count() === 0 ? self::ROLE_ADMIN : self::ROLE_USER;
    }
}
