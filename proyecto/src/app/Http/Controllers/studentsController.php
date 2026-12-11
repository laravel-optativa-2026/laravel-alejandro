<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class studentsController extends Controller
{


    public function byId(){
        $students = Student::orderBy('stu_id')->get();

        return view('students.index', compact('students'));

    }
    public function byLastName(){
        $students = Student::orderBy('stu_lastname')->orderBy('stu_firstname')->get();
        return view('students.index', compact('students'));
    }
    public function startsWith(){
        $students = Student::where('stu_lastname','LIKE', 'M%')->orderBy('stu_lastname')->orderBy('stu_firstname')->get();

        return view('students.index', compact('students'));
    }

    public function inLastNames(){
        $students = Student::where('stu_lastname','=','Gil')
        ->orWhere('stu_lastname','=','Molina')
        ->orWhere('stu_lastname','=','Ortega')
        ->orderBy('stu_lastname')
        ->orderBy('stu_firstname')->get();
        return view('students.index', compact('students'));

    }
}
