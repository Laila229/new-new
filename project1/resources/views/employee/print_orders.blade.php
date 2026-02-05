{{-- resources/views/employee/print_invoices.blade.php --}}
@extends('layouts.master')

@section('title', 'الفواتير للطباعة')

@php
    $sidebar = 'company_admin';
    $sidebarTitle = 'Company Panel';
@endphp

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

    .btn-green {
        background-color: #41b141;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
    }

    .btn-green:hover {
        background-color: #369c36;
        color: #fff;
    }

    .alert-error {
        background-color: #f8d7da;
        color: #842029;
        padding: 8px 12px;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
    }

    table th, table td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: center;
    }

    table th {
        background-color: #f0f0f0;
    }
</style>

<div class="container">

    <h2 class="green-text fw-bold mb-4">📄 الفواتير غير المطبوعة</h2>

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <form action="{{ route('employee.print_selected_invoices') }}" method="POST">
            @csrf

            <table>
                <thead>
                    <tr>
                        <th>اختيار</th>
                        <th>رقم الفاتورة</th>
                        <th>الهاتف</th>
                        <th>المحافظة</th>
                        <th>العنوان</th>
                        <th>المنتج</th>
                        <th>مدة الضمان</th>
                        <th>أنشأ بواسطة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td>
                                <input type="checkbox" name="invoices[]" value="{{ $invoice->id }}">
                            </td>
                            <td>{{ $invoice->id }}</td>
                            <td>{{ $invoice->phone }}</td>
                            <td>{{ $invoice->governorate }}</td>
                            <td>{{ $invoice->address }}</td>
                            <td>{{ $invoice->product }}</td>
                            <td>{{ $invoice->warranty_period }}</td>
                            <td>{{ $invoice->creator->name ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">لا توجد فواتير غير مطبوعة</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="text-center">
                <button type="submit" class="btn-green">🖨️ طباعة الفواتير المختارة</button>
            </div>
        </form>
    </div>
</div>

@endsection

