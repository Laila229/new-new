<div class="sidebar d-none d-md-block" id="sidebar">
    <h5 class="text-center size border-bottom">Control Panel </h5>
@if(isset($sidebar) && $sidebar === 'super_admin')
    <a href="{{ route('super_admin.dashboard') }}"
       class="{{ request()->routeIs('super_admin.dashboard') ? 'active' : '' }}">
         Dashboard
    </a>

    <a href="{{ route('super_admin.companies.index') }}"
       class="{{ request()->routeIs('super_admin.companies.index') ? 'active' : '' }}">
        All Company
    </a>

    <a href="{{ route('super_admin.companies.create') }}"
       class="{{ request()->routeIs('super_admin.companies.create') ? 'active' : '' }}">
          Add Company
    </a>
     @endif

     @if(isset($sidebar) && $sidebar === 'company_admin')

         <a href="{{ route('company.dashboard') }}"
       class="{{ request()->routeIs('company.dashboard') ? 'active' : '' }}">
         Dashboard
    </a>

    <a href="{{ route('company.employees.index') }}"
       class="{{ request()->routeIs('company.employees.index') ? 'active' : '' }}">
        All Employee
    </a>

    <a href="{{ route('company.employees.create') }}"
       class="{{ request()->routeIs('company.employees.create') ? 'active' : '' }}">
          Add Employee
    </a>
     @endif

 <!-- Logout -->
<div class="mt-auto border-top pt-3 px-3 mb-3">

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit"
                class="btn w-100 text-start d-flex align-items-center"
                style="color:#41b141; font-weight:500;">
             <span class="ms-2">Log Out</span>
        </button>
    </form>

</div>
</div>
