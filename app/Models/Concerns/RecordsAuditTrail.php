<?php

namespace App\Models\Concerns;

use App\Enums\AuditAction;
use App\Services\Audit\AuditLogger;
use Illuminate\Database\Eloquent\Model;

trait RecordsAuditTrail
{
    public static function bootRecordsAuditTrail(): void
    {
        static::created(function (Model $model): void {
            app(AuditLogger::class)->log(
                AuditAction::CREATED,
                $model,
                null,
                $model->auditNewValues()
            );
        });

        static::updated(function (Model $model): void {
            $oldValues = [];
            foreach (array_keys($model->getChanges()) as $attribute) {
                $oldValues[$attribute] = $model->getOriginal($attribute);
            }

            app(AuditLogger::class)->log(
                AuditAction::UPDATED,
                $model,
                $model->auditFilterPayload($oldValues),
                $model->auditNewValues()
            );
        });

        static::deleted(function (Model $model): void {
            app(AuditLogger::class)->log(
                AuditAction::DELETED,
                $model,
                $model->auditNewValues(),
                null
            );
        });
    }

    private function auditNewValues(): array
    {
        return $this->auditFilterPayload($this->getAttributes());
    }

    private function auditFilterPayload(array $payload): array
    {
        $excluded = method_exists($this, 'auditExcludedAttributes')
            ? $this->auditExcludedAttributes()
            : ['password', 'remember_token'];

        return collect($payload)
            ->except($excluded)
            ->toArray();
    }
}
