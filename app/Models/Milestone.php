<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuditTrail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Milestone extends Model
{
    use RecordsAuditTrail;
    use SoftDeletes;

    protected $fillable = [
        'activity_id',
        'title',
        'expected_date',
        'achieved_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'expected_date' => 'date',
            'achieved_date' => 'date',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
