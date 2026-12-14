<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Emergency Alerts') · Emergency Alert System</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.0/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('css/emergency-alert.css') }}">

    <style>
        .app-sidebar {
            display: flex !important;
            flex-direction: column;
            background: #102b49 !important;
        }

        .sidebar-brand {
            border-bottom: 1px solid rgba(255,255,255,.12);
            min-height: 65px;
        }

        .sidebar-brand .brand-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 18px;
            color: #fff !important;
            text-decoration: none;
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #087fc0;
            color: white;
            font-size: 20px;
        }

        .brand-text {
            font-size: 16px;
            letter-spacing: .2px;
        }

        .sidebar-wrapper {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
        }

        .sidebar-menu .nav-header {
            color: #91a9c3;
            font-size: 10px;
            letter-spacing: 1px;
            padding: 16px 16px 8px;
        }

        .sidebar-menu .nav-link {
            margin: 3px 9px;
            border-radius: 8px;
            color: #d5e2f0;
            transition: .2s ease;
        }

        .sidebar-menu .nav-link:hover {
            background: rgba(255,255,255,.10);
            color: #fff;
        }

        .sidebar-menu .nav-link.active {
            background: #087fc0;
            color: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,.12);
        }

        .sidebar-logout {
            flex: 0 0 auto;
            padding: 14px 12px 18px;
            border-top: 1px solid rgba(255,255,255,.12);
            background: #102b49;
        }

        .sidebar-logout button {
            width: 100%;
            padding: 11px 14px;
            border: 0;
            border-radius: 9px;
            background: rgba(255,255,255,.10);
            color: #fff;
            text-align: left;
            font-weight: 600;
            transition: .2s ease;
        }

        .sidebar-logout button:hover {
            background: #dc3545;
            color: #fff;
        }

        .app-header {
            min-height: 55px;
        }

        .role-label {
            border: 1px solid #dce5ee;
            border-radius: 20px;
            padding: 5px 12px;
            background: #f8fafc;
            color: #29445f;
            font-size: 11px;
            font-weight: 700;
        }

        .app-footer {
            background: #fff;
        }

        @media (max-width: 575px) {
            .brand-text {
                font-size: 14px;
            }
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- TOP NAVIGATION -->
    <nav class="app-header navbar navbar-expand bg-body shadow-sm">
        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#"
                       aria-label="Toggle navigation">
                        <i class="bi bi-list fs-5"></i>
                    </a>
                </li>
            </ul>

            <div class="ms-3 small text-secondary d-none d-sm-block">
                Emergency Alert Management System
            </div>

            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <span class="role-label">
                        <i class="bi bi-shield-check me-1"></i>
                        {{ auth()->user()->role === 'authorized_sender'
                            ? 'Authorized Sender'
                            : 'Recipient' }}
                    </span>
                </li>
            </ul>

        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">

        <!-- BRAND -->
        <div class="sidebar-brand">
            <a href="{{ route('alerts.index') }}" class="brand-link">
                <span class="brand-mark">
                    <i class="bi bi-shield-fill-exclamation"></i>
                </span>

                <span class="brand-text fw-semibold">
                    Emergency Alert System
                </span>
            </a>
        </div>

        <!-- SIDEBAR NAVIGATION -->
        <div class="sidebar-wrapper">

            <nav class="mt-3">

                <ul class="nav sidebar-menu flex-column"
                    role="navigation"
                    aria-label="Main navigation">

                    <li class="nav-header">MAIN NAVIGATION</li>

                    <li class="nav-item">
                        <a href="{{ route('alerts.index') }}"
                           class="nav-link {{ request()->routeIs('alerts.index', 'alerts.show') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-grid-1x2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('alerts.index') }}"
                           class="nav-link {{ request()->routeIs('alerts.index') ? 'active' : '' }}">

                            <i class="nav-icon bi bi-megaphone"></i>
                            <p>Manage Alerts</p>
                        </a>
                    </li>

                    @if(auth()->user()->role === 'authorized_sender')
                        <li class="nav-item">
                            <a href="{{ route('alerts.create') }}"
                               class="nav-link {{ request()->routeIs('alerts.create') ? 'active' : '' }}">

                                <i class="nav-icon bi bi-plus-square"></i>
                                <p>Create Alert</p>
                            </a>
                        </li>
                    @endif

                    <li class="nav-header">ACCOUNT</li>

                    <li class="nav-item">
                        <div class="nav-link text-white-50">
                            <i class="nav-icon bi bi-person-circle"></i>
                            <p class="small">{{ auth()->user()->name }}</p>
                        </div>
                    </li>

                    <li class="nav-item">
                        <div class="nav-link text-white-50">
                            <i class="nav-icon bi bi-shield-check"></i>
                            <p class="small">
                                {{ auth()->user()->role === 'authorized_sender'
                                    ? 'Authorized Sender'
                                    : 'Recipient' }}
                            </p>
                        </div>
                    </li>

                </ul>

            </nav>

        </div>

        <!-- LOGOUT AT BOTTOM OF SIDEBAR -->
        <div class="sidebar-logout">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <div>
                        <div class="eyebrow">EMERGENCY ALERT SYSTEM</div>

                        <h1 class="h4 mb-0 fw-bold">
                            @yield('heading', 'Emergency Alerts')
                        </h1>
                    </div>

                    <div>
                        @yield('action')
                    </div>

                </div>

            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid pb-4">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('success') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Close">
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        {{ session('error') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Close">
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>Please correct the highlighted fields.</strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')

            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="app-footer small text-secondary">

        <div class="float-end d-none d-sm-inline">
            Laravel 13 · Student Project Edition
        </div>

        <strong>Emergency Alert System</strong>
        — Simulated Local Emergency Advisories

    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.10.0/dist/js/adminlte.min.js"></script>

</body>
</html>
