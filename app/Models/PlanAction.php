<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanAction extends Model
{
    use HasFactory;
    use RecordsAuditTrail;
    use SoftDeletes;

    protected $table = 'actions';

    protected $fillable = [
        'axis_id',
        'title',
        'code',
        'description',
        'start_date',
        'end_date',
        'priority',
        'status',
        'progress_rate',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'progress_rate' => 'decimal:2',
        ];
    }

    public function axis(): BelongsTo
    {
        return $this->belongsTo(StrategicAxis::class, 'axis_id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class, 'action_id');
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
