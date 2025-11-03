<?php

namespace App\Service\JWT;

use App\Models\User\User;
use Tymon\JWTAuth\Facades\JWTAuth;

class JwtService
{
    public function generateForUser(User $user): string
    {
        /** @phpstan-ignore-next-line */
        return JWTAuth::fromUser($user);
    }

    public function fromCredentials(array $credentials): ?string
    {
        try {
            /** @phpstan-ignore-next-line */
            if (!$token = auth('api')->attempt($credentials)) {
                return null;
            }

            return $token;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getUserFromToken(string $token): ?User
    {
        try {
            /** @phpstan-ignore-next-line */
            return JWTAuth::setToken($token)->authenticate();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function invalidateToken(string $token): void
    {
        try {
            /** @phpstan-ignore-next-line */
            JWTAuth::setToken($token)->invalidate();
        } catch (\Throwable $e) {
            // swallow
        }
    }
}
