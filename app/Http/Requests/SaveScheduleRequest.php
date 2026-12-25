<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveScheduleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slots' => ['present', 'array'],
            'slots.*' => ['array:day,start_time,end_time,label'],
            ...SaveScheduleSlotRequest::activityRules('slots.*.'),
        ];
    }
}
