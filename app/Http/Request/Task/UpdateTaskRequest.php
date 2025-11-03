<?php

namespace App\Http\Request\Task;

use App\Http\Request\ApiRequest;
use App\Models\Task\Task;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:40'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'string', Rule::in(Task::STATUSES)],
        ];
    }
}
