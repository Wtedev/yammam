<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','office_number','status','total_price','order_time','delivery_time',
        'payment_method','payment_image_url','first_viewed_at','first_viewed_by',
    ];

    protected $casts = [
        'total_price'    => 'decimal:2',
        'order_time'     => 'datetime',
        'delivery_time'  => 'datetime',
        'first_viewed_at'=> 'datetime',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    // Relations
    public function user() { return $this->belongsTo(User::class); }
    public function products()
    {
        return $this->belongsToMany(Product::class)
            ->withPivot(['quantity','unit_price','subtotal'])
            ->withTimestamps();
    }
    public function firstViewer() { return $this->belongsTo(User::class, 'first_viewed_by'); }

    // Scopes
    public function scopeByStatus($q, $status) { return $q->where('status', $status); }
    public function scopeToday($q)      { return $q->whereDate('order_time', today()); }
    public function scopeThisWeek($q)   { return $q->whereBetween('order_time', [now()->startOfWeek(), now()->endOfWeek()]); }
    public function scopeThisMonth($q)  { return $q->whereMonth('order_time', now()->month); }
    public function scopeNew($q)        { return $q->whereNull('first_viewed_at'); }

    // Accessors
    public function getStatusTextAttribute(): string
    {
        return [
            'pending'   => 'في الانتظار',
            'processed' => 'قيد المعالجة',
            'delivered' => 'تم التسليم',
            'cancelled' => 'ملغى',
        ][$this->status] ?? 'غير معروف';
    }

    public function getFormattedTotalAttribute(): string
    {
        return number_format($this->total_price, 2) . ' ريال';
    }

    public function getIsNewAttribute(): bool
    {
        return is_null($this->first_viewed_at);
    }
}
