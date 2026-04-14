<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'tr_members';

    protected $fillable = [
        'telephone',
        'name',
        'points'
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'member_id');
    }
}
