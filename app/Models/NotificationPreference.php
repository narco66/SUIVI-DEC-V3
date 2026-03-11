<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    protected $fillable = [
        'user_id',
        'validation_submitted_database',
        'validation_submitted_mail',
        'validation_final_database',
        'validation_final_mail',
        'operational_alert_database',
        'operational_alert_mail',
        'decision_update_database',
        'decision_update_mail',
        'system_database',
        'system_mail',
    ];

    protected function casts(): array
    {
        return [
            'validation_submitted_database' => 'boolean',
            'validation_submitted_mail' => 'boolean',
            'validation_final_database' => 'boolean',
            'validation_final_mail' => 'boolean',
            'operational_alert_database' => 'boolean',
            'operational_alert_mail' => 'boolean',
            'decision_update_database' => 'boolean',
            'decision_update_mail' => 'boolean',
            'system_database' => 'boolean',
            'system_mail' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
