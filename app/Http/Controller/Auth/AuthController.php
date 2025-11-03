<?php

namespace App\Http\Controller\Auth;

use App\Http\Controller\Controller;
use App\Http\Response\ApiResponder;
use App\Http\Request\Auth\RegisterRequest;
use App\Http\Request\Auth\LoginRequest;
use App\Service\Auth\AuthService;
use App\Service\JWT\JwtService;
use App\Service\Operation\OperationResult;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    private const USER_SUCCESSFULLY_REGISTERED = 'User successfully registered';
    private const LOGIN_SUCCESSFUL = 'Login successful';
    private const INVALID_CREDENTIALS = 'Invalid credentials';
    private const SUCCESSFULLY_LOGGED_OUT = 'Successfully logged out';

    private AuthService $authService;
    private JwtService $tokenService;

    public function __construct(AuthService $authService, JwtService $tokenService)
    {
        $this->authService = $authService;
        $this->tokenService = $tokenService;
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->authService->register($request->only('name', 'email', 'password'));

        $token = $this->tokenService->generateForUser($user);

        return ApiResponder::fromOperationResult(OperationResult::created(['token' => $token, 'user' => $user], self::USER_SUCCESSFULLY_REGISTERED));
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $token = $this->tokenService->fromCredentials($request->only('email', 'password'));

        if (!$token) {
            return ApiResponder::fromOperationResult(OperationResult::unauthorized(self::INVALID_CREDENTIALS));
        }

        return ApiResponder::fromOperationResult(OperationResult::ok(['token' => $token], self::LOGIN_SUCCESSFUL));
    }

    public function me(Request $request): JsonResponse
    {
        return ApiResponder::fromOperationResult(OperationResult::ok(['user' => $request->user()]));
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->bearerToken();
        $this->tokenService->invalidateToken($token);

        return ApiResponder::fromOperationResult(OperationResult::ok(null, self::SUCCESSFULLY_LOGGED_OUT));
    }
}
