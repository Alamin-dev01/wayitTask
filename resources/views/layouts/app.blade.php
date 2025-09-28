<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Management Module</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
        }
        #sidebar {
            width: 220px;
            background-color: #f8f9fa;
            height: 100vh;
            padding-top: 1rem;
        }
        #content {
            flex-grow: 1;
            padding: 1rem;
        }
        .sidebar-link {
            display: block;
            padding: 0.75rem 1.25rem;
            color: #333;
            text-decoration: none;
        }
        .sidebar-link:hover {
            background-color: #e9ecef;
            text-decoration: none;
        }
        .sidebar-link.active {
            font-weight: bold;
            background-color: #d4d9df;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div id="sidebar">
        <h4 class="px-3">ERP System</h4>
        <nav class="nav flex-column">
            <a href="{{ route('home') }}" class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('sales.index') }}" class="sidebar-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">Sales</a>
            <a href="{{ route('sales.create') }}" class="sidebar-link">Add Sale</a>
            <a href="{{ route('sales.trash') }}" class="sidebar-link">Trash</a>
            <a href="{{ route('customers.index') }}" class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">Customers</a>
            <a href="{{ route('products.index') }}" class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">Products</a>
            <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">Reports</a>
            <!-- Future sections: Customers, Products, Reports -->
        </nav>
    </div>
    <div id="content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @stack('scripts')
</body>
</html>
