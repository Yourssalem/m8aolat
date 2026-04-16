<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    const STATUS_NEW       = 'new';
    const STATUS_READ      = 'read';
    const STATUS_COMPLETED = 'completed';

    protected $fillable = ['name', 'email', 'phone', 'message', 'status', 'is_read'];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    // Keep is_read for backward compat; status is the primary field
    public function scopeUnread($query)
    {
        return $query->where('status', self::STATUS_NEW);
    }

    public function scopeNew($query)
    {
        return $query->where('status', self::STATUS_NEW);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            self::STATUS_NEW       => 'جديدة',
            self::STATUS_READ      => 'مقروءة',
            self::STATUS_COMPLETED => 'مكتملة',
            default                => 'جديدة',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            self::STATUS_NEW       => 'badge-warning',
            self::STATUS_READ      => 'badge-info',
            self::STATUS_COMPLETED => 'badge-success',
            default                => 'badge-warning',
        };
    }
}
