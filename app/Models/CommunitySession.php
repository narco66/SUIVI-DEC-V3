<?php

namespace App\Models;

use App\Enums\SessionStatus;
use App\Models\Concerns\RecordsAuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommunitySession extends Model
{
    use HasFactory;
    use RecordsAuditTrail;
    use SoftDeletes;

    protected $table = 'sessions';

    protected $fillable = [
        'organ_id',
        'code',
        'type',
        'title',
        'date_start',
        'date_end',
        'location',
        'status',
        'agenda',
        'notes',
        'minutes_document_path',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_start' => 'date',
            'date_end' => 'date',
            'status' => SessionStatus::class,
        ];
    }

    public function organ(): BelongsTo
    {
        return $this->belongsTo(Organ::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function decisions(): HasMany
    {
        return $this->hasMany(Decision::class, 'session_id');
    }

    public function assignments(): MorphMany
    {
        return $this->morphMany(ActorAssignment::class, 'assignable');
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }
}
