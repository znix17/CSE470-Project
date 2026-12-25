<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveScheduleSlotRequest extends FormRequest
{
    public function rules(): array
    {
        return self::activityRules();
    }

    public static function activityRules(string $prefix = ''): array
    {
        return [
            $prefix.'day' => ['required', 'in:Sunday,Monday,Tuesday,Wednesday,Thursday,Friday,Saturday'],
            $prefix.'start_time' => ['required', 'date_format:g:i A'],
            $prefix.'end_time' => ['required', 'date_format:g:i A', 'after:'.$prefix.'start_time'],
            $prefix.'label' => ['required', 'string', 'max:255'],
        ];
    }
}
