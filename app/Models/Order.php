<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'user_id',
        'total_amount',
        'status',
        'shipping_address',
        'notes',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'shipping_address' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRouteKeyName()
    {
        return 'order_code';
    }

    public function isPending()
    {
        return $this->status === 'PENDING';
    }

    public function isPaid()
    {
        return $this->status === 'PAID';
    }

    public function isCompleted()
    {
        return $this->status === 'COMPLETED';
    }

    public function isCancelled()
    {
        return $this->status === 'CANCELLED';
    }
    


public function belongsToUser($userId): bool
{
    return $this->user_id === $userId;
}

protected function casts(): array
{
    return [
        'shipping_address' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}

}