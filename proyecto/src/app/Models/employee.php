<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class employee extends Model
{
    protected $table = 'employees';

    protected $primaryKey = 'emp_id';

    protected $fillable = ['emp_firstname',
    'emp_lastname','emp_birth_date','emp_hire_date',
    'salary'];
}
