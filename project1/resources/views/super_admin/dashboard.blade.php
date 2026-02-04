@extends('layouts.master')

@section('title', 'Company Dashboard')

@php
    $sidebar = 'super_admin';
    $sidebarTitle = 'super_admin Panel';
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

    .stat-icon {
        font-size: 32px;
        color: #41b141;
    }

    .stat-number {
        font-size: 28px;
        font-weight: bold;
    }
</style>

<div class="container">

    <!-- Page Title -->
    <div class="mb-4">
        <h3 class="fw-bold green-text">📊 Super Admin Dashboard</h3>
        <p class="text-muted mb-0">Overview of companies status</p>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4">

        <!-- All Companies -->
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">All Companies</p>
                        <div class="stat-number">{{ $companiesCount }}</div>
                    </div>
                    <div class="stat-icon">🏢</div>
                </div>
            </div>
        </div>

        <!-- Active Companies -->
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Active Companies</p>
                        <div class="stat-number green-text">{{ $activeCompanies }}</div>
                    </div>
                    <div class="stat-icon">✅</div>
                </div>
            </div>
        </div>

        <!-- Expired Companies -->
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Expired Companies</p>
                        <div class="stat-number text-danger">{{ $expiredCompanies }}</div>
                    </div>
                    <div class="stat-icon">⏰</div>
                </div>
            </div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="mt-5">
        <h5 class="fw-bold mb-3">Quick Actions</h5>

        <a href="{{ route('super_admin.companies.index') }}" class="btn btn-outline-secondary me-2">
            View Companies
        </a>

        <a href="{{ route('super_admin.companies.create') }}"
           class="btn text-white"
           style="background-color:#41b141">
            ➕ Add Company
        </a>
    </div>

</div>

@endsection
