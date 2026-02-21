<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogObserver
{
    protected function logAction($model, $action)
    {
        // Don't log if no authenticated user (e.g., seeding or console cmds)
        if (!Auth::check()) {
            return;
        }

        $oldValues = null;
        $newValues = null;

        if ($action === 'updated') {
            $oldValues = json_encode($model->getOriginal());
            $newValues = json_encode($model->getChanges());
        }
        elseif ($action === 'created') {
            $newValues = json_encode($model->getAttributes());
        }
        elseif ($action === 'deleted') {
            $oldValues = json_encode($model->getAttributes());
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'aksi' => $action,
            'model' => class_basename($model) . ' (ID: ' . $model->id . ')',
            'data_lama' => $oldValues,
            'data_baru' => $newValues,
        ]);
    }

    public function created($model)
    {
        $this->logAction($model, 'created');
    }

    public function updated($model)
    {
        $this->logAction($model, 'updated');
    }

    public function deleted($model)
    {
        $this->logAction($model, 'deleted');
    }
}