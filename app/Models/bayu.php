<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class bayu extends Model
{
    public function transaction()
    {
        return $this->hasMany(Transaction::class);
    }
}
