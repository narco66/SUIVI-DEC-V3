<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuditTrail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DecisionCategory extends Model
{
    use RecordsAuditTrail;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
    ];

    public function decisions(): HasMany
    {
        return $this->hasMany(Decision::class, 'category_id');
    }
}
