<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    /**
     * Boot trait untuk mendaftarkan event listeners
     */
    public static function bootLogsActivity(): void
    {
        // Event created
        static::created(function ($model) {
            $model->logActivity('created');
        });

        // Event updated
        static::updated(function ($model) {
            $model->logActivity('updated');
        });

        // Event deleted
        static::deleted(function ($model) {
            $model->logActivity('deleted');
        });
    }

    /**
     * Log aktivitas untuk model
     */
    protected function logActivity(string $action): void
    {
        try {
            $user = Auth::user();
            
            $description = $this->getActivityDescription($action);
            
            $oldValues = null;
            $newValues = null;
            
            // Untuk update, simpan old dan new values
            if ($action === 'updated') {
                $oldValues = $this->getOriginal();
                $newValues = $this->getAttributes();
                
                // Hapus timestamps dan password dari old values
                unset($oldValues['updated_at'], $oldValues['password']);
                unset($newValues['updated_at'], $newValues['password']);
                
                // Hanya simpan field yang benar-benar berubah
                $changed = [];
                foreach ($newValues as $key => $value) {
                    if (isset($oldValues[$key]) && $oldValues[$key] != $value) {
                        $changed[$key] = $value;
                    }
                }
                if (!empty($changed)) {
                    $newValues = $changed;
                    // Filter old values juga hanya untuk field yang berubah
                    $oldValues = array_intersect_key($oldValues, $changed);
                } else {
                    // Tidak ada perubahan yang signifikan, skip logging
                    return;
                }
            } elseif ($action === 'created') {
                $newValues = $this->getAttributes();
                unset($newValues['created_at'], $newValues['updated_at'], $newValues['password']);
            } elseif ($action === 'deleted') {
                // Untuk deleted, simpan identifier sebelum dihapus
                $modelId = $this->getKey();
                $identifier = $this->getActivityIdentifier();
                $newValues = [
                    'id' => $modelId,
                    'identifier' => $identifier,
                ];
            }

            // Untuk deleted, pastikan kita punya model_id
            $modelId = $this->getKey();
            if ($action === 'deleted' && !$modelId) {
                // Jika sudah dihapus, coba ambil dari original atau dari new_values
                $modelId = $this->getOriginal('id') ?? ($newValues['id'] ?? null);
            }

            ActivityLog::create([
                'user_id' => $user?->id,
                'action' => $action,
                'model_type' => get_class($this),
                'model_id' => $modelId,
                'description' => $description,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
                'old_values' => $oldValues,
                'new_values' => $newValues,
            ]);
        } catch (\Exception $e) {
            // Jangan biarkan error logging mengganggu operasi utama
            \Log::error('Failed to log activity: ' . $e->getMessage());
        }
    }

    /**
     * Generate deskripsi aktivitas
     */
    protected function getActivityDescription(string $action): string
    {
        $modelName = $this->getModelLabel();
        $identifier = $this->getActivityIdentifier();
        
        return match($action) {
            'created' => "Membuat {$modelName}: {$identifier}",
            'updated' => "Memperbarui {$modelName}: {$identifier}",
            'deleted' => "Menghapus {$modelName}: {$identifier}",
            default => "{$action} {$modelName}: {$identifier}",
        };
    }

    /**
     * Get label model untuk log
     */
    protected function getModelLabel(): string
    {
        return match(get_class($this)) {
            'App\Models\Property' => 'Property',
            'App\Models\SiteSetting' => 'Pengaturan Situs',
            'App\Models\ContactSetting' => 'Pengaturan Kontak',
            'App\Models\PropertiesPageSetting' => 'Pengaturan Halaman Properties',
            'App\Models\User' => 'User',
            default => class_basename($this),
        };
    }

    /**
     * Get identifier untuk model (untuk ditampilkan di log)
     */
    protected function getActivityIdentifier(): string
    {
        // Coba gunakan field yang paling deskriptif
        if (isset($this->title)) {
            return $this->title;
        }
        
        if (isset($this->name)) {
            return $this->name;
        }
        
        if (isset($this->email)) {
            return $this->email;
        }
        
        if (isset($this->slug)) {
            return $this->slug;
        }
        
        // Fallback ke ID
        return "ID: {$this->getKey()}";
    }
}

