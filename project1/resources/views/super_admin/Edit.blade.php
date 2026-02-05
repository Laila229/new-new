@extends('layouts.master')

@section('title', 'تعديل شركة')

@php
    $sidebar = 'super_admin';
    $sidebarTitle = 'Super Admin Panel';
@endphp

@section('content')

<style>
    .green-text {
        color: #41b141;
        text-align: center;
    }

    .form-card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .form-card input[type="text"],
    .form-card input[type="date"],
    .form-card textarea {
        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 8px 12px;
        width: 100%;
        margin-bottom: 12px;
    }

    .form-card input:focus,
    .form-card textarea:focus {
        border-color: #41b141;
        box-shadow: 0 0 0 0.2rem rgba(65,177,65,0.2);
    }

    .form-card label {
        font-weight: 500;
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
                <h4 class="green-text fw-bold mb-4">✏️ تعديل شركة</h4>

                <form method="POST" action="{{ route('super_admin.companies.update', $company->id) }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label>Company Name</label>
                        <input type="text" name="name" value="{{ $company->name }}" placeholder="Company name" required>
                    </div>

                    <div class="mb-3">
                        <label>Owner Name</label>
                        <input type="text" name="owner_name" value="{{ $company->owner_name }}" placeholder="Owner name" required>
                    </div>

                    <div class="mb-3">
                        <label>Phone Number</label>
                        <input type="text" name="phone" value="{{ $company->phone }}" placeholder="07******">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Start Date</label>
                            <input type="date" name="start_date" value="{{ $company->start_date }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>End Date</label>
                            <input type="date" name="end_date" value="{{ $company->end_date }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Note</label>
                        <textarea name="notes" placeholder="Add notes" rows="3">{{ $company->notes }}</textarea>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-green">💾 حفظ التعديلات</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
