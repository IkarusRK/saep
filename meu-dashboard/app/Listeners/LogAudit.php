<?php

namespace App\Listeners;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class LogAudit
{
    /**
     * Handle model created event
     */
    public function onCreated(Model $model): void
    {
        $this->log($model, 'created', [], $model->getAttributes());
    }

    /**
     * Handle model updated event
     */
    public function onUpdated(Model $model): void
    {
        $changes = $model->getChanges();
        $oldValues = [];
        
        foreach ($changes as $key => $value) {
            $oldValues[$key] = $model->getOriginal($key);
        }

        $this->log($model, 'updated', $oldValues, $changes);
    }

    /**
     * Handle model deleted event
     */
    public function onDeleted(Model $model): void
    {
        $this->log($model, 'deleted', $model->getAttributes(), []);
    }

    /**
     * Registrar a auditoria
     */
    private function log(Model $model, string $action, array $oldValues, array $newValues): void
    {
        $user = Auth::user();

        if (!$user) {
            return;
        }

        AuditLog::create([
            'user_id' => $user->id,
            'model' => class_basename($model),
            'model_id' => $model->getKey(),
            'action' => $action,
            'old_values' => $oldValues ?: null,
            'new_values' => $newValues ?: null,
        ]);
    }
}