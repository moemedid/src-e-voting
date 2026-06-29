<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuditService
{
    public function log($action, $modelType = null, $modelId = null, $oldValues = null, $newValues = null)
    {
        try {
            return AuditLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'model_type' => $modelType,
                'model_id' => $modelId,
                'old_values' => $oldValues ? json_encode($oldValues) : null,
                'new_values' => $newValues ? json_encode($newValues) : null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
        } catch (\Exception $e) {
            // Log the error but don't break the application
            Log::error('Failed to create audit log: ' . $e->getMessage());
            return null;
        }
    }

    public function logModelChange($model, $action, $oldValues = null, $newValues = null)
    {
        return $this->log(
            $action,
            get_class($model),
            $model->id,
            $oldValues,
            $newValues
        );
    }
}