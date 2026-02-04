@extends('layouts.master')

@section('title', 'إضافة موظف')

@php
    $sidebar = 'company_admin';
    $sidebarTitle = 'Company Panel';
@endphp

@section('content')

<style>
    .green-text {
        color: #41b141;
        text-align: center !important;
    }

    .form-card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .form-card input[type="text"],
    .form-card input[type="email"],
    .form-card input[type="password"] {
        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 8px 12px;
        width: 100%;
        margin-bottom: 12px;
    }

    .form-card input:focus {
        border-color: #41b141;
        box-shadow: 0 0 0 0.2rem rgba(65,177,65,0.2);
    }

    .form-card label {
        font-weight: 500;
    }

    .form-card .checkbox-group {
        margin-bottom: 12px;
    }

    .btn-green {
        background-color: #41b141;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 20px;
    }

    .btn-green:hover {
        background-color: #369c36;
        color: #fff;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="card form-card p-4">
                <h4 class="green-text fw-bold mb-4 ">➕ إضافة موظف</h4>

                <form method="POST" action="{{ route('company.employees.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label>name</label>
                        <input type="text" name="name" required placeholder="Add the employee name">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" required placeholder="example@email.com">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="Password">
                    </div>

                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" placeholder="07********">
                    </div>

                    <div class="mb-3 checkbox-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="can_create" id="can_create">
                            <label class="form-check-label" for="can_create">Add</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="can_print" id="can_print">
                            <label class="form-check-label" for="can_print">Print</label>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-green">💾 Save </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
