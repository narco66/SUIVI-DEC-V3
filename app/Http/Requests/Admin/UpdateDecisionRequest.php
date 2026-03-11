<?php

namespace App\Http\Requests\Admin;

use App\Models\Decision;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDecisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('decision.manage') ?? false;
    }

    public function rules(): array
    {
        /** @var Decision $decision */
        $decision = $this->route('decision');

        return [
            'session_id' => ['required', 'exists:sessions,id'],
            'code' => ['required', 'string', 'max:50', 'unique:decisions,code,'.$decision->id],
            'title' => ['required', 'string', 'max:500'],
            'summary' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'legal_basis' => ['nullable', 'string', 'max:255'],
            'type_id' => ['required', 'exists:decision_types,id'],
            'category_id' => ['nullable', 'exists:decision_categories,id'],
            'priority' => ['required', 'integer', 'between:1,4'],
            'domain_id' => ['nullable', 'exists:domains,id'],
            'status' => ['required', Rule::in(['draft', 'active', 'in_progress', 'validated', 'closed', 'cancelled'])],
            'date_adoption' => ['nullable', 'date'],
            'date_echeance' => ['nullable', 'date'],
            'institution_id' => ['nullable', 'exists:institutions,id'],
            'progress_rate' => ['nullable', 'numeric', 'between:0,100'],
            'scanned_document' => ['nullable', 'file', 'max:20480', 'mimes:pdf,jpg,jpeg,png,tif,tiff'],
        ];
    }
}
