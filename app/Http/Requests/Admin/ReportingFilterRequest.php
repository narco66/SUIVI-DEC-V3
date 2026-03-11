<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportingFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canAny(['report.generate', 'report.export']);
    }

    public function rules(): array
    {
        return [
            'report' => ['nullable', Rule::in(['plan-progress', 'axis', 'responsible', 'delays', 'deliverables', 'decision', 'session', 'pending-validations', 'period-comparison', 'update-compliance', 'audit-modifications', 'executive-performance'])],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'plan_id' => ['nullable', 'integer', 'exists:action_plans,id'],
            'axis_id' => ['nullable', 'integer', 'exists:strategic_axes,id'],
            'action_id' => ['nullable', 'integer', 'exists:actions,id'],
            'activity_id' => ['nullable', 'integer', 'exists:activities,id'],
            'milestone_id' => ['nullable', 'integer', 'exists:milestones,id'],
            'deliverable_id' => ['nullable', 'integer', 'exists:deliverables,id'],
            'responsible_id' => ['nullable', 'integer', 'exists:users,id'],
            'institution_id' => ['nullable', 'integer', 'exists:institutions,id'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'direction_id' => ['nullable', 'integer', 'exists:directions,id'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'status' => ['nullable', 'string', 'max:50'],
            'validation_state' => ['nullable', Rule::in(['draft', 'submitted', 'approved', 'rejected'])],
            'criticality' => ['nullable', Rule::in(['low', 'medium', 'high'])],
            'audit_action' => ['nullable', 'string', 'max:100'],
            'q' => ['nullable', 'string', 'max:120'],
            'progress_min' => ['nullable', 'numeric', 'between:0,100'],
            'progress_max' => ['nullable', 'numeric', 'between:0,100', 'gte:progress_min'],
            'per_page' => ['nullable', 'integer', 'min:10', 'max:200'],
        ];
    }

    public function validatedFilters(): array
    {
        $validated = $this->safe()->toArray();

        return [
            'report' => $validated['report'] ?? 'plan-progress',
            'from' => $validated['from'] ?? now()->subMonths(3)->toDateString(),
            'to' => $validated['to'] ?? now()->toDateString(),
            'plan_id' => $validated['plan_id'] ?? null,
            'axis_id' => $validated['axis_id'] ?? null,
            'action_id' => $validated['action_id'] ?? null,
            'activity_id' => $validated['activity_id'] ?? null,
            'milestone_id' => $validated['milestone_id'] ?? null,
            'deliverable_id' => $validated['deliverable_id'] ?? null,
            'responsible_id' => $validated['responsible_id'] ?? null,
            'institution_id' => $validated['institution_id'] ?? null,
            'department_id' => $validated['department_id'] ?? null,
            'direction_id' => $validated['direction_id'] ?? null,
            'country_id' => $validated['country_id'] ?? null,
            'status' => $validated['status'] ?? null,
            'validation_state' => $validated['validation_state'] ?? null,
            'criticality' => $validated['criticality'] ?? null,
            'audit_action' => $validated['audit_action'] ?? null,
            'q' => $validated['q'] ?? null,
            'progress_min' => $validated['progress_min'] ?? null,
            'progress_max' => $validated['progress_max'] ?? null,
            'per_page' => $validated['per_page'] ?? 50,
        ];
    }
}
