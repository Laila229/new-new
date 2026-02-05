<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class EmployeeInvoiceController extends Controller
{
    // صفحة إنشاء الطلب
    public function create()
    {
        $user = Auth::user();

        if (!$user->can_create) {
            abort(403); // صلاحية إنشاء الطلب
        }

        $topGovs = ['عمان', 'إربد', 'الزرقاء'];

        $otherGovs = Invoice::select('governorate')
            ->distinct()
            ->whereNotIn('governorate', $topGovs)
            ->pluck('governorate');

        return view('employee.create_order', compact('topGovs', 'otherGovs', 'user'));
    }

    // حفظ الطلب
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->can_create) {
            abort(403);
        }

        $request->validate([
            'phone' => 'required',
            'governorate' => 'required',
            'address' => 'required',
            'product' => 'required',
            'warranty_period' => 'required',
        ]);

        // إنشاء الطلب وربطه بالشركة والموظف
Invoice::create([
    'company_id' => Auth::user()->company_id,
    'created_by' => Auth::id(),
    'phone' => $request->phone,
    'governorate' => $request->governorate,
    'address' => $request->address,
    'product' => $request->product,
    'warranty_period' => $request->warranty_period,
    'is_printed' => false,
    'printed_count' => 0,
]);

        return redirect()->back()->with('success', 'تم الحفظ بنجاح');
    }

    // قائمة الطلبات غير المطبوعة
    public function printList(Request $request)
    {
        $user = Auth::user();

        if (!$user->can_print) {
            abort(403);
        }

        $query = Invoice::where('company_id', $user->company_id)
                      ->where('printed', 0);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('phone', 'like', "%$search%")
                  ->orWhere('governorate', 'like', "%$search%")
                  ->orWhere('product', 'like', "%$search%")
                  ->orWhere('address', 'like', "%$search%");
            });
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $orders = $query->get();

        return view('employee.print_orders', compact('orders', 'user'));
    }

    // طباعة الطلبات المحددة
    public function printSelected(Request $request)
    {
        $user = Auth::user();

        if (!$user->can_print) {
            abort(403);
        }

        if (!$request->has('orders') || count($request->orders) == 0) {
            return redirect()->back()->with('error', 'يجب تحديد طلب واحد على الأقل للطباعة');
        }

        $orders = Invoice::whereIn('id', $request->orders)->get();

        Invoice::whereIn('id', $request->orders)
            ->update([
                'printed' => 1,
                'printed_by' => $user->id, // الموظف الذي طبّع الطلب
            ]);

        return view('employee.invoice', compact('orders', 'user'));
    }

  public function dashboard()
{
    $user = Auth::user();

    $totalInvoices = \App\Models\Invoice::where('company_id', $user->company_id)->count();

    $pendingInvoices = \App\Models\Invoice::where('company_id', $user->company_id)
                                          ->where('is_printed', false)
                                          ->count();

    $recentInvoices = \App\Models\Invoice::where('company_id', $user->company_id)
                                         ->orderBy('created_at', 'desc')
                                         ->take(5)
                                         ->get();

    return view('employee.dashboard', compact('totalInvoices', 'pendingInvoices', 'recentInvoices'));
}
}
