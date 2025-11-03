<?php

namespace App\Http\Request\Task;

use App\Http\Request\ApiRequest;
use App\Models\Task\Task;
use Illuminate\Validation\Rule;

class IndexTaskRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:15'],
            'status' => ['sometimes', 'string', Rule::in(Task::STATUSES)],
        ];
    }
}
