<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',           // TAMBAHKAN INI
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_address',
        'table_number',
        'total_amount',
        'status',
        'payment_method',
        'payment_proof',
        'payment_status',
        'notes'
    ];
    
    // Relasi ke User (Many to One)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($order) {
            $order->order_number = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
        });
    }
}