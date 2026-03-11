<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCommunitySessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('session.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'organ_id' => ['required', 'exists:organs,id'],
            'code' => ['required', 'string', 'max:50', 'unique:sessions,code'],
            'type' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:255'],
            'date_start' => ['required', 'date'],
            'date_end' => ['nullable', 'date', 'after_or_equal:date_start'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'planned', 'held', 'closed', 'cancelled'])],
            'agenda' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
