
@extends('layouts.master')

@section('title', 'الموظفين')

@php
    $sidebar = 'company_admin';
    $sidebarTitle = 'Company Panel';
@endphp

@section('content')

<style>
    .green-text {
        color: #41b141;
    }

    .action-btn {
        background-color: #41b141;
        color: #fff;
        border-radius: 8px;
    }

    .action-btn:hover {
        background-color: #369c36;
        color: #fff;
    }

    .table thead {
        background-color: #f0f0f0;
    }

    .permission-badge {
        background-color: #e6f7e6;
        color: #41b141;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 13px;
        margin-right: 3px;
    }
</style>

<div class="container">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="green-text fw-bold mb-0">👥 الموظفين</h3>
        <a href="{{ route('company.employees.create') }}" class="btn action-btn">
            ➕ إضافة موظف
        </a>
    </div>

    <!-- Employees Table -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>البريد</th>
                            <th>الهاتف</th>
                            <th>صلاحيات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $emp)
                        <tr>
                            <td>{{ $emp->name }}</td>
                            <td>{{ $emp->email }}</td>
                            <td>{{ $emp->phone }}</td>
                            <td>
                                @if($emp->can_create)
                                    <span class="permission-badge">إدخال</span>
                                @endif
                                @if($emp->can_print)
                                    <span class="permission-badge">طباعة</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                لا يوجد موظفين
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection
