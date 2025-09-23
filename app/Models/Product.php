<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'quantity',
        'image',
        'images',
        'category_id',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'images' => 'array',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function isInStock()
    {
        return $this->quantity > 0;
    }

  
  

// Add to app/Models/Product.php

public function getFirstImageAttribute()
{
    if ($this->image) {
        return $this->image;
    }

    if ($this->images && is_array($this->images) && count($this->images) > 0) {
        return $this->images[0];
    }

    return null;
}



}