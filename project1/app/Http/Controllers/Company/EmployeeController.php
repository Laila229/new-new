<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Auth::user()->company->employees;
        return view('company.index', compact('employees'));
    }

    public function create()
    {
        return view('company.create');
    }

    public function store(Request $request)
    {
        try {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees,email',
            'password' => 'required|string|min:6',
            'phone'=>'nullable',
            'can_create'=>'nullable|boolean',
            'can_print'=>'nullable|boolean',
        ]);
 
        $company = Auth::user()->company;

        $employee = $company->employees()->create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'can_create' => $request->has('can_create'),
            'can_print' => $request->has('can_print'),
            'is_active' => true,
        ]);

        
        \App\Models\User::create([
            'name' => $employee->name,
            'email' => $employee->email,
            'password' => $employee->password,
            'role' => 'employee',
        ]);

        return redirect()->route('company.index')->with('success','Employee created successfully');
          } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
    }
    }
}
