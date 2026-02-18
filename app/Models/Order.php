<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'recipient_name',
        'address',
        'postal_code',
        'total_price',
        'status'
    ];

    /**
     * Relationship: An order belongs to one User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: An order has many Order Items.
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}