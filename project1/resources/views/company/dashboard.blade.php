
@extends('layouts.master')

@section('title', 'Company Dashboard')

@php
    $sidebar = 'company_admin';
    $sidebarTitle = 'Company Panel';
@endphp

@section('content')

<style>
    .green-text {
        color: #41b141;
    }

    .stat-card {
        border: 0;
        border-radius: 12px;
        transition: 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
    }

    .stat-number {
        font-size: 28px;
        font-weight: bold;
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
</style>

<div class="container">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold green-text mb-0">🏢 Company Dashboard</h3>
            <p class="text-muted mb-0">Overview of your company activity</p>
        </div>

        <a href="{{ route('company.employees.create') }}" class="btn action-btn">
            ➕ إضافة موظف
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4">

        <!-- Employees -->
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">عدد الموظفين</p>
                    <div class="stat-number">{{ $employeesCount }}</div>
                </div>
            </div>
        </div>

        <!-- Unprinted Orders -->
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">الفواتير غير المطبوعة</p>
                    <div class="stat-number text-warning">{{ $unprintedOrders }}</div>
                </div>
            </div>
        </div>

        <!-- Printed Orders -->
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">الفواتير المطبوعة</p>
                    <div class="stat-number green-text">{{ $printedOrders }}</div>
                </div>
            </div>
        </div>

    </div>

    <!-- Quick Links -->
    <div class="mt-5">
        <h5 class="fw-bold mb-3">Quick Actions</h5>

        <a href="{{ route('company.employees.index') }}"
           class="btn btn-outline-secondary me-2">
            👥 الموظفين
        </a>

        {{-- <a href="{{ route('company.orders.index') }}"
           class="btn btn-outline-secondary">
            🧾 الفواتير
        </a> --}}
    </div>

</div>

@endsection
