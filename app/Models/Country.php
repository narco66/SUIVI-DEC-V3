<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Country extends Model
{
    use HasFactory;
    use RecordsAuditTrail;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code_iso',
        'flag_url',
        'region',
    ];

    public function institutions(): HasMany
    {
        return $this->hasMany(Institution::class);
    }
}
