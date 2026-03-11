<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OperationalUpdate extends Model
{
    use HasFactory;
    use RecordsAuditTrail;
    use SoftDeletes;

    protected $fillable = [
        'trackable_type',
        'trackable_id',
        'actor_assignment_id',
        'reported_by',
        'report_date',
        'status',
        'progress_rate',
        'validation_state',
        'achievements',
        'blockers',
        'risks',
        'corrective_actions',
        'next_step',
        'next_due_date',
        'evidence',
        'validated_by',
        'validated_at',
        'validation_comment',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'progress_rate' => 'decimal:2',
            'next_due_date' => 'date',
            'validated_at' => 'datetime',
        ];
    }

    public function trackable(): MorphTo
    {
        return $this->morphTo();
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(ActorAssignment::class, 'actor_assignment_id');
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function validationRequests(): MorphMany
    {
        return $this->morphMany(ValidationRequest::class, 'validatable');
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }
}
