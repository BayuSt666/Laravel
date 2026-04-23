<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'users_id',
        'total',
        'status',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
