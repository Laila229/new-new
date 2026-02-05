{{-- resources/views/employee/dashboard.blade.php --}}
@extends('layouts.master')

@section('title', 'لوحة التحكم للموظف')



@section('content')

<style>
    .green-text {
        color: #41b141;
    }

    .card {
        background-color: #fff;
        border-radius: 12px;
        padding: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        margin-bottom: 16px;
    }

    .card-header {
        font-weight: bold;
        margin-bottom: 12px;
        font-size: 16px;
    }

    .btn-green {
        background-color: #41b141;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-green:hover {
        background-color: #369c36;
        color: #fff;
    }

    .btn-yellow {
        background-color: #fbbf24;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 6px 12px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-yellow:hover {
        background-color: #eab308;
        color: #fff;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 12px;
    }

    table th, table td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: center;
    }

    table th {
        background-color: #f0f0f0;
    }

    .text-success {
        color: #41b141;
        font-weight: bold;
    }

    .text-danger {
        color: #d9534f;
        font-weight: bold;
    }
</style>

<div class="container">

    <h2 class="green-text fw-bold mb-4">مرحباً، {{ Auth::user()->name }}</h2>

    <div class="row">

        {{-- إجمالي الفواتير --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">إجمالي الفواتير</div>
                <div style="font-size: 24px; font-weight: bold;">{{ $totalInvoices ?? 0 }}</div>
            </div>
        </div>

        {{-- الفواتير غير المطبوعة --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">الفواتير غير المطبوعة</div>
                <div style="font-size: 24px; font-weight: bold;">{{ $pendingInvoices ?? 0 }}</div>
                @if(Auth::user()->can_print)
                    <a href="{{ route('employee.print_invoices') }}" class="btn-yellow mt-2">الذهاب للطباعة</a>
                @endif
            </div>
        </div>

        {{-- إنشاء فاتورة جديدة --}}
        @if(Auth::user()->can_create)
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">إنشاء فاتورة جديدة</div>
                    <a href="{{ route('employee.create_invoice') }}" class="btn-green">إنشاء فاتورة</a>
                </div>
            </div>
        @endif

    </div>

    {{-- جدول آخر 5 فواتير --}}
    <div class="card mt-4">
        <div class="card-header">آخر الفواتير</div>

        @if($recentInvoices->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>رقم الفاتورة</th>
                        <th>الهاتف</th>
                        <th>المنتج</th>
                        <th>مدة الضمان</th>
                        <th>الحالة</th>
                        <th>أنشأ بواسطة</th>
                        <th>تاريخ الإنشاء</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentInvoices as $invoice)
                        <tr>
                            <td>{{ $invoice->id }}</td>
                            <td>{{ $invoice->phone }}</td>
                            <td>{{ $invoice->product }}</td>
                            <td>{{ $invoice->warranty_period }}</td>
                            <td>
                                @if($invoice->printed)
                                    <span class="text-success">تمت الطباعة</span>
                                @else
                                    <span class="text-danger">غير مطبوعة</span>
                                @endif
                            </td>
                            <td>{{ $invoice->creator->name ?? 'N/A' }}</td>
                            <td>{{ $invoice->created_at->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>لا توجد فواتير حتى الآن.</p>
        @endif
    </div>

</div>

@endsection
