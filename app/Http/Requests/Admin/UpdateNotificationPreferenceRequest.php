<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationPreferenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('notification.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'validation_submitted_database' => ['nullable', 'boolean'],
            'validation_submitted_mail' => ['nullable', 'boolean'],
            'validation_final_database' => ['nullable', 'boolean'],
            'validation_final_mail' => ['nullable', 'boolean'],
            'operational_alert_database' => ['nullable', 'boolean'],
            'operational_alert_mail' => ['nullable', 'boolean'],
            'decision_update_database' => ['nullable', 'boolean'],
            'decision_update_mail' => ['nullable', 'boolean'],
            'system_database' => ['nullable', 'boolean'],
            'system_mail' => ['nullable', 'boolean'],
        ];
    }
}
