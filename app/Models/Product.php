<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'sku',
        'user_id',
        'name',
        'description',
        'price',
        'stock',
        'image'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactionDetails()
    {
        return $this->hasMany(TrTransactionDetail::class, 'product_id');
    }
}
