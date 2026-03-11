<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ValidationRequest extends Model
{
    use HasFactory;
    use RecordsAuditTrail;
    use SoftDeletes;

    protected $fillable = [
        'workflow_id',
        'validatable_type',
        'validatable_id',
        'requested_by',
        'status',
        'current_level',
        'justification',
        'submitted_at',
        'closed_at',
        'final_comment',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(ValidationWorkflow::class, 'workflow_id');
    }

    public function validatable(): MorphTo
    {
        return $this->morphTo();
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function actions(): HasMany
    {
        return $this->hasMany(ValidationAction::class, 'validation_request_id');
    }

    public function currentStep(): ?ValidationStep
    {
        if ($this->current_level === null) {
            return null;
        }

        return $this->workflow
            ?->steps
            ->firstWhere('level', (int) $this->current_level);
    }
}
