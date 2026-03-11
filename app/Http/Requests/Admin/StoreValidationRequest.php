<?php

namespace App\Http\Requests\Admin;

use App\Models\Decision;
use App\Models\OperationalUpdate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreValidationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('validation.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'workflow_id' => ['required', 'exists:validation_workflows,id'],
            'validatable_type' => ['required', Rule::in(array_keys($this->validatableMap()))],
            'validatable_id' => ['required', 'integer', 'min:1'],
            'justification' => ['nullable', 'string'],
        ];
    }

    public function validatableMap(): array
    {
        return [
            'decision' => Decision::class,
            'operational_update' => OperationalUpdate::class,
        ];
    }
}
