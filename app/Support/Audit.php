<?php

namespace App\Support;

use App\Models\AuditEvent;

class Audit
{
    public static function log(string $action, $entity = null, array $meta = [], $actor = null): void
    {
        $actor ??= auth()->user();
        AuditEvent::create([
            'actor_id' => $actor?->id,
            'action' => $action,
            'entity_type' => $entity ? class_basename($entity) : null,
            'entity_id' => $entity?->getKey(),
            'meta' => $meta ?: null,
            'ip' => request()?->ip(),
            'created_at' => now(),
        ]);
    }
}
