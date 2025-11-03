<?php

namespace App\Service\Operation;

class OperationResult
{
    public const STATUS_OK = 'ok';
    public const STATUS_CREATED = 'created';
    public const STATUS_VALIDATION_FAILED = 'validation failed';
    public const STATUS_UNAUTHORIZED = 'unauthorized';
    public const STATUS_FORBIDDEN = 'forbidden';

    public function __construct(
        private readonly string $status,
        private readonly mixed $data = null,
        private readonly mixed $errors = null,
        private readonly ?string $message = null,
    ) {
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getData(): mixed
    {
        return $this->data;
    }

    public function getErrors(): mixed
    {
        return $this->errors;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public static function ok(mixed $data = null, ?string $message = null): self
    {
        return new self(self::STATUS_OK, $data, null, $message);
    }

    public static function created(mixed $data = null, ?string $message = null): self
    {
        return new self(self::STATUS_CREATED, $data, null, $message);
    }

    public static function validationFailed(mixed $errors, ?string $message = null): self
    {
        return new self(self::STATUS_VALIDATION_FAILED, null, $errors, $message);
    }

    public static function unauthorized(?string $message = null): self
    {
        return new self(self::STATUS_UNAUTHORIZED, null, null, $message);
    }

    public static function forbidden(?string $message = null): self
    {
        return new self(self::STATUS_FORBIDDEN, null, null, $message);
    }
}

