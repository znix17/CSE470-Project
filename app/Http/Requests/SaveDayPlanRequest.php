<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveDayPlanRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'date' => ['required', 'date_format:Y-m-d'],
            'notes' => ['sometimes', 'nullable', 'string'],
            'tasks' => ['sometimes', 'array'],
            'tasks.*.text' => ['required', 'string'],
            'tasks.*.done' => ['sometimes', 'boolean'],
            'meetings' => ['sometimes', 'array'],
            'meetings.*' => ['array:id,title,start,end,url,done'],
            'meetings.*.done' => ['sometimes', 'boolean'],
            'meetings.*.id' => ['required', 'uuid', 'distinct'],
            'meetings.*.title' => ['required', 'string', 'max:200'],
            'meetings.*.start' => ['required', 'date_format:H:i'],
            'meetings.*.end' => ['required', 'date_format:H:i', 'after:meetings.*.start'],
            'meetings.*.url' => ['nullable', 'url:https', 'max:2048'],
            'previous' => ['sometimes', 'array:notes,tasks,meetings'],
        ];
    }
}
