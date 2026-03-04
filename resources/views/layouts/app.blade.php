<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-blue: #0d3b66;
            --sidebar-width: 260px;
            --text-muted: #64748b;
            --sidebar-hover: rgba(255, 255, 255, 0.08);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #0d3b66 0%, #061a2d 100%);
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 24px;
            font-size: 1.25rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .sidebar-nav {
            flex: 1;
            padding: 15px 0;
            overflow-y: auto;
        }

        .nav-group-title {
            padding: 15px 24px 8px;
            font-size: 0.75rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.4);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-item {
            padding: 10px 24px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: flex;
            align-items: center;
            font-weight: 500;
            transition: all 0.2s;
            font-size: 0.9rem;
        }

        .nav-item:hover {
            color: white;
            background-color: var(--sidebar-hover);
        }

        .nav-item.active {
            color: white;
            background-color: #2563eb;
        }

        .nav-sub-item {
            padding: 8px 24px 8px 45px;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            display: block;
            font-size: 0.85rem;
            transition: all 0.2s;
        }

        .nav-sub-item:hover {
            color: white;
            padding-left: 50px;
        }

        .nav-sub-item.active {
            color: white;
            font-weight: 600;
        }

        /* Main Content Styling */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .top-navbar {
            height: 70px;
            background: white;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-details {
            text-align: right;
        }

        .user-name {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
            color: #1e293b;
        }

        .user-email {
            display: block;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .logout-link {
            color: #ef4444;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            margin-left: 20px;
        }

        .logout-link:hover {
            text-decoration: underline;
        }

        .content-area {
            padding: 40px;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 30px;
        }

        .card {
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-radius: 12px;
        }

        .form-label {
            font-weight: 500;
            font-size: 0.9rem;
            color: #64748b;
        }

        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            border-color: #2563eb;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            Inventory Management
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}"
                class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>

            <div class="nav-group-title">Employee Module</div>
            <a href="{{ route('employees.index') }}"
                class="nav-item {{ request()->routeIs('employees.*') && !request()->routeIs('employees.activity-logs') ? 'active' : '' }}">Manage
                Employees</a>
            <a href="{{ route('employees.activity-logs') }}"
                class="nav-sub-item {{ request()->routeIs('employees.activity-logs') ? 'active' : '' }}">View Activity
                Logs</a>

            <div class="nav-group-title">Equipment Management</div>
            <a href="{{ route('equipment.index') }}"
                class="nav-item {{ request()->routeIs('equipment.*') && !request()->routeIs('equipment.archive') ? 'active' : '' }}">View
                Equipment</a>
            <a href="{{ route('equipment.archive') }}"
                class="nav-sub-item {{ request()->routeIs('equipment.archive') ? 'active' : '' }}">Archive Equipment</a>

            <div class="nav-group-title">System</div>
            <a href="{{ route('admin.index') }}"
                class="nav-item {{ request()->routeIs('admin.index') ? 'active' : '' }}">User Role Management</a>
        </nav>
    </div>

    <!-- Main Content Wrapper -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <div class="user-profile">
                <div class="user-details">
                    <span class="user-name">{{ Auth::user() ? Auth::user()->name : 'Guest' }}</span>
                    <span class="user-email">{{ Auth::user() ? Auth::user()->email : '' }}</span>
                </div>
                <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                <a href="#" class="logout-link"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            </div>
        </header>

        <!-- Dynamic Content -->
        <main class="content-area">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>