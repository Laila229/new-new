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

    .green-btn {
        background-color: #41b141;
        border: none;
    }

    .green-btn:hover {
        background-color: #369c36;
    }

    .form-control:focus {
        border-color: #41b141;
        box-shadow: 0 0 0 0.2rem rgba(65, 177, 65, 0.25);
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white text-center">
                    <h4 class="green-text fw-bold mb-0">➕ Add Company</h4>
                </div>

                <div class="card-body p-4">

                    <form method="POST" action="{{ route('super_admin.companies.store') }}">
                        @csrf

                        <!-- Company Info -->
                        <h6 class="green-text mb-3">Company Information</h6>

                        <div class="mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Company name">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Owner Name</label>
                            <input type="text" name="owner_name" class="form-control" placeholder="Owner name">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="07********">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Add notes..."></textarea>
                        </div>

                        <!-- Login Info -->
                        <h6 class="green-text mb-3">Login Info (Company Admin)</h6>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="company@email.com">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Password">
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn green-btn text-white px-4">
                                💾 Save Company
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection