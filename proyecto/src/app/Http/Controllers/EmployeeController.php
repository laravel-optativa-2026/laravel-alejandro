<?php

namespace App\Http\Controllers;

use App\Models\employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function byId(){
        $employees = employee::orderBy('emp_id')->get();

        return view('employees.index', compact('employees'));
    }

    public function byLastName(){
        $employees = employee::orderBy('emp_lastname')->orderBy('emp_firstname')->get();

        return view('employees.index', compact('employees'));
    }

    public function lastNameStartsWith(){
        $employees = employee::where('emp_lastname','LIKE','A%')->get();

        return view('employees.index', compact('employees'));
    }

    public function bornIn(){
        $employees = employee::where('emp_birth_date','>=','1990-01-01')->where('emp_birth_date','<','1991-01-01')->get();

        return view('employees.index', compact('employees'));
    }

    
}
