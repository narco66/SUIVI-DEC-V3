<?php

namespace App\Services\Audit;

use App\Enums\AuditAction;
use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    public function log(
        AuditAction|string $action,
        ?Model $auditable = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        array $metadata = []
    ): AuditLog {
        $actionValue = $action instanceof AuditAction ? $action->value : $action;
        $request = request();

        return AuditLog::query()->create([
            'user_id' => Auth::id(),
            'action' => $actionValue,
            'auditable_type' => $auditable?->getMorphClass(),
            'auditable_id' => $auditable?->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'metadata' => $metadata,
            'ip_address' => $this->resolveIpAddress($request),
            'user_agent' => $request?->userAgent(),
            'url' => $request?->fullUrl(),
            'method' => $request?->method(),
            'request_id' => $request?->attributes->get('request_id'),
        ]);
    }

    private function resolveIpAddress(?Request $request): ?string
    {
        if (! $request) {
            return null;
        }

        return $request->ip();
    }
}
