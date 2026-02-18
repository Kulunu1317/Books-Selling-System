<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'author',
        'country',
        'isbn',
        'price',
        'image_path',
        'stock_count'
    ];

    /**
     * Relationship: A book can be in many order items.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}