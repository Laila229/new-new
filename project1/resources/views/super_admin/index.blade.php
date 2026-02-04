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
        color: #fff;
    }

    .green-btn:hover {
        background-color: #369c36;
    }

    .status-active {
        background-color: #e6f7e6;
        color: #41b141;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 500;
    }

    .status-inactive {
        background-color: #f8d7da;
        color: #842029;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 500;
    }
</style>

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="green-text fw-bold mb-0">🏢 Companies</h4>

        <a href="{{ route('super_admin.companies.create') }}" class="btn green-btn">
            ➕ Add Company
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Company Name</th>
                            <th>Owner Name</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Subscription Period</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($companies as $company)
                        <tr>
                            <td>{{ $company->name }}</td>
                            <td>{{ $company->owner_name }}</td>
                            <td>{{ $company->phone }}</td>

                            <td>
                                @if($company->is_active)
                                    <span class="status-active">Active</span>
                                @else
                                    <span class="status-inactive">Non-Active</span>
                                @endif
                            </td>

                            <td>
                                {{ $company->start_date }} → {{ $company->end_date }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('super_admin.companies.edit', $company) }}"
                                   class="btn btn-sm btn-outline-secondary me-1">
                                    ✏️ Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('super_admin.companies.toggle', $company) }}"
                                      class="d-inline">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-sm {{ $company->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                        {{ $company->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach

                        @if($companies->count() === 0)
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No companies found
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

@endsection
