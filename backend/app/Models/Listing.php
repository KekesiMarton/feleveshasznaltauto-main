<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    public function listable()
    {
        return $this->morphTo();
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

}
