<?php

namespace App\Http\Request;

use App\Constants\ApiMessages;
use App\Http\Response\ApiResponder;
use App\Service\Operation\OperationResult;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class ApiRequest extends FormRequest
{
    protected function failedValidation(Validator $validator): void
    {
        $result = OperationResult::validationFailed($validator->errors(), ApiMessages::VALIDATION_FAILED);
        $response = ApiResponder::fromOperationResult($result);

        throw new HttpResponseException($response);
    }

    protected function failedAuthorization(): void
    {
        $result = OperationResult::forbidden(ApiMessages::UNAUTHORIZED);
        $response = ApiResponder::fromOperationResult($result);

        throw new HttpResponseException($response);
    }
}
