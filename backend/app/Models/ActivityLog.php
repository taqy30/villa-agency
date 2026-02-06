<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'description',
        'ip_address',
        'user_agent',
        'old_values',
        'new_values',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get model yang terkait dengan log ini
     */
    public function model()
    {
        if ($this->model_type && $this->model_id) {
            return $this->model_type::find($this->model_id);
        }
        return null;
    }

    /**
     * Get nama user atau 'System' jika tidak ada user
     */
    public function getUserNameAttribute(): string
    {
        return $this->user ? $this->user->name : 'System';
    }

    /**
     * Get label action dalam bahasa Indonesia
     */
    public function getActionLabelAttribute(): string
    {
        return match($this->action) {
            'created' => 'Membuat',
            'updated' => 'Memperbarui',
            'deleted' => 'Menghapus',
            default => ucfirst($this->action),
        };
    }

    /**
     * Get label model dalam bahasa Indonesia
     */
    public function getModelLabelAttribute(): string
    {
        return match($this->model_type) {
            'App\Models\Property' => 'Property',
            'App\Models\SiteSetting' => 'Pengaturan Situs',
            'App\Models\ContactSetting' => 'Pengaturan Kontak',
            'App\Models\PropertiesPageSetting' => 'Pengaturan Halaman Properties',
            'App\Models\User' => 'User',
            default => class_basename($this->model_type),
        };
    }
}



