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
        $employees = employee::orderBy('emp_firstname')->orderBy('emp_lastname')->get();

        return view('employees.index', compact('employees'));
    }

    public function lastNameStartsWith(){
        $employees = employee::where('emp_lastname','LIKE','A%')->get();

        return view('employees.index', compact('employees'));
    }

    
}
