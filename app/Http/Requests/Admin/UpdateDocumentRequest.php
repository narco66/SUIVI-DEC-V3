<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UpdateDocumentRequest extends StoreDocumentRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['file'] = ['nullable', 'file', 'max:20480', 'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/png,image/jpeg,text/plain'];
        $rules['classification'] = ['required', Rule::in(['public', 'internal', 'confidential', 'secret'])];

        return $rules;
    }
}
