<?php

namespace App\Http\Requests;

use App\Models\Activity;
use App\Models\Deliverable;
use App\Models\PlanAction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOperationalUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('operational.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'trackable_type' => ['required', Rule::in(array_keys($this->trackableMap()))],
            'trackable_id' => ['required', 'integer', 'min:1'],
            'actor_assignment_id' => ['nullable', 'exists:actor_assignments,id'],
            'report_date' => ['required', 'date'],
            'status' => ['required', Rule::in($this->statuses())],
            'progress_rate' => ['required', 'numeric', 'between:0,100'],
            'validation_state' => ['nullable', Rule::in($this->validationStates())],
            'achievements' => ['nullable', 'string'],
            'blockers' => ['nullable', 'string'],
            'risks' => ['nullable', 'string'],
            'corrective_actions' => ['nullable', 'string'],
            'next_step' => ['nullable', 'string'],
            'next_due_date' => ['nullable', 'date', 'after_or_equal:report_date'],
            'evidence' => ['nullable', 'string'],
            'validation_comment' => ['nullable', 'string'],
        ];
    }

    public function trackableMap(): array
    {
        return [
            'action' => PlanAction::class,
            'activity' => Activity::class,
            'deliverable' => Deliverable::class,
        ];
    }

    public function statuses(): array
    {
        return ['not_started', 'in_progress', 'at_risk', 'blocked', 'completed', 'cancelled'];
    }

    public function validationStates(): array
    {
        return ['draft', 'submitted', 'approved', 'rejected'];
    }
}
