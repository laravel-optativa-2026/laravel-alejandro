<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    public function recursos()
    {
        return $this->hasMany(Recurso::class);
    }
}
