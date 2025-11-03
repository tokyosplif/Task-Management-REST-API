<?php

namespace App\Http\Request\Task;

use App\Http\Request\ApiRequest;

class StoreTaskRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:40'],
            'description' => ['nullable', 'string'],
            'status' => ['prohibited'],
        ];
    }
}
