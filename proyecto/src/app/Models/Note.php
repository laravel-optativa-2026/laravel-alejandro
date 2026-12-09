<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Note extends Model
{
    // Especificar el nombre de la tabla
    protected $table = 'notes';

    protected $primaryKey = 'id';
    protected $fillable = ['title', 'description', 'done', 'deadline'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = ['done' => 'boolean','deadline' => 'date','fecha' => 'date'];
    protected $guarded = ['id'];

    
}
