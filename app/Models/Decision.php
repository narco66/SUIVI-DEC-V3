<?php

namespace App\Models;

use App\Enums\DecisionStatus;
use App\Models\Concerns\RecordsAuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Decision extends Model
{
    use HasFactory;
    use RecordsAuditTrail;
    use SoftDeletes;

    protected $fillable = [
        'session_id',
        'code',
        'title',
        'summary',
        'description',
        'legal_basis',
        'type_id',
        'category_id',
        'priority',
        'domain_id',
        'status',
        'date_adoption',
        'date_echeance',
        'institution_id',
        'progress_rate',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => DecisionStatus::class,
            'date_adoption' => 'date',
            'date_echeance' => 'date',
            'progress_rate' => 'decimal:2',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(CommunitySession::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(DecisionType::class, 'type_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DecisionCategory::class, 'category_id');
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function actionPlan(): HasOne
    {
        return $this->hasOne(ActionPlan::class);
    }

    public function assignments(): MorphMany
    {
        return $this->morphMany(ActorAssignment::class, 'assignable');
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
