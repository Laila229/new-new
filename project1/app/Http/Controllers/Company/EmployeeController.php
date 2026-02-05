<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index()
    {
            $employees = User::where('role', 'employee')
        ->where('is_active', true)
        ->get();
        return view('company.index', compact('employees'));
    }

    public function create()
    {
        return view('company.create');
    }

public function store(Request $request)
{

    // $request->validate([
    //     'name'       => 'required|string|max:255',
    //     'email'      => 'required|email|unique:employees,email',
    //     'password'   => 'required|string|min:6',
    //     'phone'      => 'nullable|string|max:20',
    //     'can_create' => 'nullable|boolean',
    //     'can_print'  => 'nullable|boolean',
    // ]);

    // try {
    //     DB::transaction(function () use ($request) {


            // $companyId = Auth::user()->company_id;

// $employee = \App\Models\Employee::create([
//     'company_id' => 1,
//     'name'       => $request->name,
//     'email'      => $request->email,
//     'password'   => Hash::make($request->password),
//     'phone'      => $request->phone,
//     'can_create' => $request->has('can_create'),
//     'can_print'  => $request->has('can_print'),
//     'is_active'  => true,
// ]);

       $employee= User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'employee',
                'can_create' => $request->has('can_create'),
                'can_print' => $request->has('can_print'),
                'is_active' => true,
                'phone' => $request->phone,
            ]);
            dd($employee);
        // });

        // return redirect()
        //     ->route('company.index')
        //     ->with('success', 'Employee created successfully');

    // } catch (\Exception $e) {
        // return redirect()
        //     ->back()
        //     ->withInput()
        //     ->with('error', $e->getMessage());
    // }

}

public function dashboard()
{
    $user = Auth::user();

    if (!$user->is_active) {
        Auth::logout();
        return redirect()->route('login')->with('error', 'Your account is inactive.');
    }

    return view('employee.dashboard', compact('user'));
}
}