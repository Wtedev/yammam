<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','slug','description','price','category_id','type',
        'calories','walking_time','preparation_time','start_date','end_date',
        'image','order_count','stock_quantity','is_available','is_featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
        'is_featured'  => 'boolean',
        'calories' => 'integer',
        'walking_time' => 'integer',
        'order_count' => 'integer',
        'stock_quantity' => 'integer',
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // Relations
    public function category() { return $this->belongsTo(Category::class); }
    public function orders()
    {
        return $this->belongsToMany(Order::class)
            ->withPivot(['quantity','unit_price','subtotal'])
            ->withTimestamps();
    }

    // Scopes
    public function scopeAvailable($q) { return $q->where('is_available', true); }
    public function scopeFeatured($q) { return $q->where('is_featured', true); }
    public function scopeByCategory($q, $category)
    {
        if (is_numeric($category)) return $q->where('category_id', $category);
        $cat = Category::where('slug',$category)->orWhere('name',$category)->first();
        return $cat ? $q->where('category_id', $cat->id) : $q->whereRaw('1=0');
    }
    public function scopeByType($q, $type) { return $q->where('type', $type); }

    // Accessors
    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset('storage/products/'.$this->image)
                            : asset('images/default-product.jpg');
    }

    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 2) . ' ريال';
    }

    public function getCalculatedWalkingTimeAttribute(): int
    {
        // 1 cal ≈ 0.25 min
        return $this->calories ? (int) round($this->calories * 0.25) : 0;
    }

    public function getIsCurrentlyAvailableAttribute(): bool
    {
        if ($this->stock_quantity <= 0) return false;
        if ($this->type === 'weekly') {
            $now = now();
            if ($this->start_date && $now->lt($this->start_date)) return false;
            if ($this->end_date   && $now->gt($this->end_date))   return false;
        }
        return (bool) $this->is_available;
    }

    public function getAvailabilityStatusAttribute(): string
    {
        if ($this->stock_quantity <= 0) return 'نفد المخزون';
        if ($this->type === 'weekly') {
            $now = now();
            if ($this->start_date && $now->lt($this->start_date)) return 'لم يبدأ بعد';
            if ($this->end_date   && $now->gt($this->end_date))   return 'انتهت المدة';
        }
        return $this->is_available ? 'متوفر' : 'غير متوفر';
    }
}
