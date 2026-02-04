<!DOCTYPE html>
<html lang="ar" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6f8;
        }

        .sidebar {
            width: 250px;
            background-color: #ffffff;
            min-height: 100vh;
            border-left: 1px solid #eee;
            transition: all 0.3s ease;
        }

        .sidebar a {
            text-decoration: none;
            color: #333;
            padding: 12px 20px;
            display: block;
            font-weight: 500;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #f0f0f0;
        }
        .text-center{
        background-color: #41b141;
        color: white;
        }
        .logout{
            background-color: #41b141 !important;
        }
        .size{
            padding-bottom: 1rem;
            padding-top: 1rem;
        }


        /* Mobile */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                right: -250px;
                top: 0;
                z-index: 1000;
            }
            .sidebar.show {
                right: 0;
            }
        }
    </style>
</head>
<body>
    <header>

    </header>
    
<!-- Navbar (mobile) -->
<nav class="navbar navbar-light bg-white d-md-none shadow-sm">
    <div class="container-fluid">
        <button class="btn btn-outline-secondary" onclick="toggleSidebar()">
            ☰
        </button>
        <span class="navbar-brand mb-0">Control panel</span>
    </div>
</nav>

<div class="d-flex">

    
   
    <!-- Sidebar -->
    @include('layouts.sidebar')


    <!-- Page Content -->
    <div class="flex-grow-1 p-4">
        @yield('content')
    </div>

</div>

<script>
    function toggleSidebar() {
        document.getElementById('layouts.sidebar').classList.toggle('show');
    }
</script>

</body>
</html>
