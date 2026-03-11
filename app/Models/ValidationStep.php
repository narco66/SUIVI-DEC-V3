<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ValidationStep extends Model
{
    use HasFactory;
    use RecordsAuditTrail;
    use SoftDeletes;

    protected $fillable = [
        'workflow_id',
        'level',
        'name',
        'role_name',
        'min_approvals',
        'is_mandatory',
    ];

    protected function casts(): array
    {
        return [
            'is_mandatory' => 'boolean',
        ];
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(ValidationWorkflow::class, 'workflow_id');
    }
}
