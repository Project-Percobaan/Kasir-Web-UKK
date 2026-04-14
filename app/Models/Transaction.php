<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'tr_transactions';

    protected $fillable = [
        'invoice',
        'user_id',
        'is_member',
        'member_id',
        'telephone',
        'customer_name',
        'payment_amount',
        'change_amount',
        'subtotal',
        'is_point',
        'point',
        'total'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function details()
    {
        return $this->hasMany(TransactionDetail::class, 'transaction_id');
    }
}