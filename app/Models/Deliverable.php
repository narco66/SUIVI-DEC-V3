<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuditTrail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Deliverable extends Model
{
    use RecordsAuditTrail;
    use SoftDeletes;

    protected $fillable = [
        'activity_id',
        'title',
        'description',
        'expected_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'expected_date' => 'date',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function operationalUpdates(): MorphMany
    {
        return $this->morphMany(OperationalUpdate::class, 'trackable');
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }
}
