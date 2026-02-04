<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyDashboardController extends Controller
{
        public function index()
    {
        $companyId = Auth::user()->company->id;

       
        $employeesCount = Employee::where('company_id', $companyId)->count();

        
        $unprintedOrders = Invoice::where('company_id', $companyId)
                                ->where('printed_count', 0)
                                ->count();

        
        $printedOrders = Invoice::where('company_id', $companyId)
                              ->where('printed_count', '>', 0)
                              ->count();

        return view('company.dashboard', compact('employeesCount','unprintedOrders','printedOrders'));
    }
}
