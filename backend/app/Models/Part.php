<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    public function listing()
    {
        return $this->morphOne(Listing::class, 'listable');
    }

}
