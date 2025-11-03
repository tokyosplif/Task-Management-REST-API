<?php

namespace App\Http\Response;

use App\Constants\ApiMessages;
use App\Service\Operation\OperationResult;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class ApiResponder
{
    public static function fromOperationResult(OperationResult $result): JsonResponse
    {
        $httpCode = self::mapStatusToHttpCode($result->getStatus());

        $payload = [];

        $payload['message'] = $result->getMessage() ?? self::defaultMessageForStatus($result->getStatus());

        if ($result->getErrors() !== null) {
            $payload['errors'] = $result->getErrors();
        }

        if ($result->getData() !== null) {
            $payload['data'] = $result->getData();
        }

        return response()->json($payload, $httpCode);
    }

    private static function mapStatusToHttpCode(string $status): int
    {
        return match ($status) {
            OperationResult::STATUS_CREATED => HttpResponse::HTTP_CREATED,
            OperationResult::STATUS_VALIDATION_FAILED => HttpResponse::HTTP_UNPROCESSABLE_ENTITY,
            OperationResult::STATUS_UNAUTHORIZED => HttpResponse::HTTP_UNAUTHORIZED,
            OperationResult::STATUS_FORBIDDEN => HttpResponse::HTTP_FORBIDDEN,
            default => HttpResponse::HTTP_OK,
        };
    }

    private static function defaultMessageForStatus(string $status): string
    {
        return match ($status) {
            OperationResult::STATUS_CREATED => ApiMessages::CREATED,
            OperationResult::STATUS_VALIDATION_FAILED => ApiMessages::VALIDATION_FAILED,
            OperationResult::STATUS_UNAUTHORIZED => ApiMessages::UNAUTHORIZED,
            OperationResult::STATUS_FORBIDDEN => ApiMessages::FORBIDDEN,
            default => ApiMessages::OK,
        };
    }
}
