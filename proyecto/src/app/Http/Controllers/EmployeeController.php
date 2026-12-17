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
}
