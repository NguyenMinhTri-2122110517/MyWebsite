<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $table = 'products';
    protected $primaryKey = 'id';

    protected $fillable = [
        'proname',
        'cateid',
        'brandid',
        'slug',
        'price',
        'discount_price',
        'image',
        'description',
        'status',
    ];

    protected $appends = ['final_price', 'discount_percent'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'cateid', 'cateid');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brandid', 'id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id')
            ->orderBy('sort', 'asc');
    }
    public function getFinalPriceAttribute()
    {
        return $this->discount_price && $this->discount_price > 0
            ? $this->discount_price
            : $this->price;
    }

    public function getDiscountPercentAttribute()
    {
        if (!$this->discount_price || $this->discount_price <= 0 || $this->discount_price >= $this->price) {
            return 0;
        }

        return (int) round((($this->price - $this->discount_price) / $this->price) * 100);
    }
}
