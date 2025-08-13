<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suggestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','name','suggestion','type','status','anonymous',
        'admin_response','responded_at','first_viewed_at','first_viewed_by',
    ];

    protected $casts = [
        'first_viewed_at' => 'datetime',
        'responded_at'    => 'datetime',
        'anonymous'       => 'boolean',
    ];

    // Relations
    public function user() { return $this->belongsTo(User::class); }
    public function firstViewer() { return $this->belongsTo(User::class, 'first_viewed_by'); }

    // Scopes
    public function scopeByType($q, $type)   { return $q->where('type', $type); }
    public function scopeByStatus($q, $status){ return $q->where('status', $status); }
    public function scopeNew($q)             { return $q->where('status', 'new'); }
    public function scopeUnviewed($q)        { return $q->whereNull('first_viewed_at'); }

    // Accessors
    public function getTypeTextAttribute(): string
    {
        return [
            'suggestion' => 'اقتراح',
            'complaint'  => 'شكوى',
            'compliment' => 'إطراء',
        ][$this->type] ?? 'غير معروف';
    }

    public function getStatusTextAttribute(): string
    {
        return [
            'new'         => 'جديد',
            'reviewing'   => 'قيد المراجعة',
            'approved'    => 'مقبول',
            'rejected'    => 'مرفوض',
            'implemented' => 'تم التنفيذ',
        ][$this->status] ?? 'غير معروف';
    }

    public function getIsNewViewAttribute(): bool
    {
        return is_null($this->first_viewed_at);
    }
}
