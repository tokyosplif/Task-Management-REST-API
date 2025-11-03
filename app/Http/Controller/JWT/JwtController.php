<?php

namespace App\Http\Controller\JWT;

use App\Http\Controller\Controller;
use App\Http\Request\Auth\LoginRequest;
use App\Http\Response\ApiResponder;
use App\Service\JWT\JwtService;
use App\Service\Operation\OperationResult;
use Illuminate\Http\JsonResponse;

class JwtController extends Controller
{
    private JwtService $tokenService;

    public function __construct(JwtService $tokenService)
    {
        $this->tokenService = $tokenService;
    }

    public function getJwtToken(LoginRequest $request): JsonResponse
    {
        $token = $this->tokenService->fromCredentials($request->only('email', 'password'));

        if (!$token) {
            return ApiResponder::fromOperationResult(OperationResult::unauthorized('Invalid credentials'));
        }

        return ApiResponder::fromOperationResult(OperationResult::ok(['token' => $token]));
    }
}
