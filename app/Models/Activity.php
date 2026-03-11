<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activity extends Model
{
    use HasFactory;
    use RecordsAuditTrail;
    use SoftDeletes;

    protected $fillable = [
        'action_id',
        'title',
        'code',
        'description',
        'start_date',
        'end_date',
        'budget',
        'status',
        'progress_rate',
        'direction_id',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'budget' => 'decimal:2',
            'progress_rate' => 'decimal:2',
        ];
    }

    public function action(): BelongsTo
    {
        return $this->belongsTo(PlanAction::class, 'action_id');
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class);
    }

    public function deliverables(): HasMany
    {
        return $this->hasMany(Deliverable::class);
    }

    public function assignments(): MorphMany
    {
        return $this->morphMany(ActorAssignment::class, 'assignable');
    }

    public function operationalUpdates(): MorphMany
    {
        return $this->morphMany(OperationalUpdate::class, 'trackable');
    }
}
