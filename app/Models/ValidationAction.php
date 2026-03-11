<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuditTrail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ValidationAction extends Model
{
    use RecordsAuditTrail;

    protected $fillable = [
        'validation_request_id',
        'validation_step_id',
        'acted_by',
        'action',
        'comment',
        'acted_at',
    ];

    protected function casts(): array
    {
        return [
            'acted_at' => 'datetime',
        ];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(ValidationRequest::class, 'validation_request_id');
    }

    public function step(): BelongsTo
    {
        return $this->belongsTo(ValidationStep::class, 'validation_step_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acted_by');
    }
}
