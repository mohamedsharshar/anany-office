<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'service_type',
        'message',
        'file_path',
        'status',
        'ip_address',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    public function getTypeAttribute()
    {
        return 'quote';
    }

    public function getTypeLabelAttribute()
    {
        return app()->getLocale() == 'ar' ? 'طلب عرض سعر' : 'Quote Request';
    }
}
