<?php

namespace App\Http\Requests\Admin;

use App\Models\ActionPlan;
use App\Models\CommunitySession;
use App\Models\Decision;
use App\Models\OperationalUpdate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('document.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'documentable_type' => ['required', Rule::in(array_keys($this->documentableMap()))],
            'documentable_id' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:120'],
            'classification' => ['required', Rule::in(['public', 'internal', 'confidential', 'secret'])],
            'status' => ['required', Rule::in(['draft', 'active', 'archived', 'rejected'])],
            'version' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'max:20480', 'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/png,image/jpeg,text/plain'],
        ];
    }

    public function documentableMap(): array
    {
        return [
            'decision' => Decision::class,
            'operational_update' => OperationalUpdate::class,
            'session' => CommunitySession::class,
            'action_plan' => ActionPlan::class,
        ];
    }
}
