<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SQLite Manager</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        :root {
            --bg-main: #F7F7F7;
            --bg-content: #FFFFFF;
            --sidebar-bg: #F0F0F0;
            --sidebar-active: #D4D4D4;
            --topbar-bg: #2E2E2E;
            --topbar-text: #FFFFFF;
            --text-primary: #333333;
            --text-secondary: #666666;
            --text-active: #000000;
            --btn-primary: #0073AA;
            --btn-secondary: #555555;
            --success: #4CAF50;
            --warning: #FF9800;
            --error: #F44336;
            --info: #2196F3;
            --table-header: #F5F5F5;
            --table-row-alt: #F9F9F9;
            --table-hover: #E6F3FF;
            --border: #CCCCCC;
            --shadow: rgba(0, 0, 0, 0.1);
            --shadow-hover: rgba(0, 0, 0, 0.15);
            --radius: 4px;
            --link-color: #0073AA;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-primary);
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: var(--topbar-bg);
            color: var(--topbar-text);
            padding: 0.5rem 1rem;
            border-bottom: 1px solid #444;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header .logo {
            font-size: 1.2rem;
            font-weight: 500;
            color: var(--topbar-text);
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .header .logo i {
            margin-right: 0.5rem;
        }

        .header .db-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header .db-info span {
            font-size: 0.9rem;
        }

        .sidebar {
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            position: fixed;
            top: 50px;
            left: 0;
            width: 240px;
            height: calc(100vh - 50px);
            padding: 1rem 0;
            overflow-y: auto;
        }

        .sidebar .nav-header {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sidebar .nav-item {
            margin: 0;
        }

        .sidebar .nav-link {
            color: var(--text-primary);
            text-decoration: none;
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            font-size: 0.9rem;
            transition: background-color 0.2s;
        }

        .sidebar .nav-link:hover {
            background-color: var(--sidebar-active);
            color: var(--text-primary);
        }

        .sidebar .nav-link i {
            margin-right: 0.5rem;
            width: 16px;
            text-align: center;
        }

        .main-content {
            margin-left: 240px;
            margin-top: 50px;
            padding: 1.5rem;
            background-color: var(--bg-content);
            min-height: calc(100vh - 50px);
        }

        .breadcrumb {
            background-color: transparent;
            padding: 0;
            margin-bottom: 1rem;
        }

        .breadcrumb-item a {
            color: var(--link-color);
        }

        .page-header {
            background-color: var(--bg-content);
            border-bottom: 1px solid var(--border);
            padding: 1rem 0;
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            margin: 0;
            font-size: 1.5rem;
            color: var(--text-primary);
        }

        .card {
            border: none;
            border-radius: var(--radius);
            box-shadow: 0 4px 6px var(--shadow);
            transition: box-shadow 0.2s ease;
        }

        .card:hover {
            box-shadow: 0 6px 12px var(--shadow-hover);
        }

        .card-header {
            background-color: var(--table-header);
            color: var(--text-active);
            border-radius: var(--radius) var(--radius) 0 0 !important;
            border: none;
            font-weight: 500;
        }

        .btn {
            border-radius: var(--radius);
            font-weight: 500;
            padding: 0.5rem 1.5rem;
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px var(--shadow);
        }

        .btn-primary {
            background-color: var(--btn-primary);
            border-color: var(--btn-primary);
        }

        .btn-secondary {
            background-color: var(--btn-secondary);
            border-color: var(--btn-secondary);
        }

        .alert {
            border-radius: var(--radius);
            border: none;
            box-shadow: 0 2px 4px var(--shadow);
        }

        .alert-success {
            background-color: var(--success);
            color: white;
        }

        .alert-danger {
            background-color: var(--error);
            color: white;
        }

        .alert-warning {
            background-color: var(--warning);
            color: black;
        }

        .table {
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 2px 4px var(--shadow);
        }

        .table thead {
            background-color: var(--table-header);
            color: var(--text-active);
        }

        .table thead th {
            border: none;
            font-weight: 500;
            padding: 1rem;
        }

        .table tbody tr {
            transition: background-color 0.2s ease;
        }

        .table tbody tr:nth-child(even) {
            background-color: var(--table-row-alt);
        }

        .table tbody tr:hover {
            background-color: var(--table-hover);
        }

        .table td, .table th {
            border-color: var(--border);
            padding: 0.75rem 1rem;
        }

        .form-control {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 0.75rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--btn-primary);
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.1);
        }

        .form-label {
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .nav-tabs {
            border: none;
            margin-bottom: 1.5rem;
        }

        .nav-tabs .nav-link {
            border: none;
            border-radius: var(--radius) var(--radius) 0 0;
            color: var(--text-secondary);
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            transition: all 0.2s ease;
        }

        .nav-tabs .nav-link.active {
            background-color: var(--sidebar-active);
            color: var(--text-active);
            box-shadow: 0 2px 4px var(--shadow);
        }

        .tab-content {
            border: 1px solid var(--border);
            border-top: none;
            border-radius: 0 0 var(--radius) var(--radius);
            padding: 2rem;
            background-color: var(--bg-main);
            box-shadow: 0 2px 4px var(--shadow);
        }

        .table-responsive {
            border-radius: var(--radius);
            box-shadow: 0 2px 4px var(--shadow);
        }

        .textarea {
            font-family: 'Roboto', monospace;
            resize: vertical;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 56px;
                left: -100%;
                width: 280px;
                height: calc(100vh - 56px);
                z-index: 1000;
                transition: left 0.3s ease;
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                padding: 1rem;
            }

            .navbar-toggler {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <a class="logo" href="{{ route('database.index') }}">
            <i class="bi bi-database-fill"></i> SQLite Manager
        </a>
        @if(Session::has('current_db'))
            <div class="db-info">
                <span><i class="bi bi-database"></i> {{ Session::get('current_db') }}</span>
                <a href="{{ route('database.disconnect') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Disconnect
                </a>
            </div>
        @endif
    </div>

    @if(Session::has('current_db'))
        <div class="sidebar">
            <div class="nav-header">Tables</div>
            <nav class="nav flex-column">
                @foreach($tables ?? [] as $table)
                    <a class="nav-link" href="{{ route('database.table', $table) }}">
                        <i class="bi bi-table"></i> {{ $table }}
                    </a>
                @endforeach
            </nav>
            <hr style="margin: 1rem 1rem; border-color: var(--border);">
            <a class="nav-link" href="{{ route('database.sql') }}" style="margin: 0 0 0 0;">
                <i class="bi bi-terminal"></i> SQL Query
            </a>
        </div>
    @endif

    <div class="main-content">
        @if(Session::has('current_db'))
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('database.tables') }}">Database</a></li>
                    <li class="breadcrumb-item active" aria-current="page">@yield('page-title', 'Dashboard')</li>
                </ol>
            </nav>
        @endif

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>