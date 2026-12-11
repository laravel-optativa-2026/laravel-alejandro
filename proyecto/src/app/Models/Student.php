<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';

     protected $primaryKey = 'stu_id';

     protected $fillable = ['stu_firstname'
                            ,'stu_lastname'
                            ,'stu_birth_date'
                            ,'stu_enrollment_date'
                            ,'average_grade'];
}
