<!DOCTYPE html>
<html lang="{{ App::currentLocale() }}" dir="{{ App::isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="GSG Classroom Management System">
    
    <title>@yield('title', __('ClassRoom')) - {{ config('app.name') }}</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-start: #f3f7ff; /* light gradient start */
            --bg-end: #eef6f1;   /* light gradient end */
            --primary-600: #586bff; /* indigo */
            --primary-400: #7c88ff;
            --accent-500: #ff6b81; /* coral */
            --muted-600: #6b7280;
            --card-bg: #ffffff;
            --surface-1: #f8fafc;
            --text-1: #0f172a;
            --text-2: #475569;
        }

        [data-theme="dark"] {
            --bg-start: #0f1724;
            --bg-end: #091926;
            --primary-600: #7c88ff;
            --primary-400: #9aa6ff;
            --accent-500: #ff90a0;
            --muted-600: #94a3b8;
            --card-bg: #071126;
            --surface-1: #051026;
            --text-1: #e6eef8;
            --text-2: #9fb0c8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-1);
        }

        body {
            display: flex;
            flex-direction: column;
            background: linear-gradient(135deg, var(--bg-start) 0%, var(--bg-end) 100%);
            min-height: 100vh;
            transition: background .3s ease, color .3s ease;
        }

        /* Navbar Styling */
        .navbar {
            background: linear-gradient(90deg, var(--primary-600) 0%, var(--primary-400) 100%) !important;
            box-shadow: 0 6px 18px rgba(21, 30, 70, 0.12);
            padding: 0.9rem 0;
        }

        .navbar-brand {
            font-size: 1.6rem !important;
            font-weight: 700;
            color: #fff !important;
            letter-spacing: 1px;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
            border-radius: 5px;
        }

        .navbar-nav .nav-link:hover {
            color: #fff !important;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .navbar-nav .nav-link.active {
            color: #fff !important;
            background-color: rgba(255, 255, 255, 0.2);
        }

        /* Main Content */
        main {
            flex: 1;
            padding: 2rem 0;
        }

        .container {
            background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(255,255,255,0.9));
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(16,24,40,0.06);
            padding: 1.75rem;
            margin-bottom: 2rem;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--light-color);
        }

        .page-header h1 {
            color: var(--dark-color);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .page-header .breadcrumb {
            background: transparent;
            padding: 0;
            margin-top: 1rem;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            background: var(--card-bg);
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
            transition: transform 0.22s ease, box-shadow 0.22s ease;
            margin-bottom: 1.5rem;
        }

        .card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
            transform: translateY(-3px);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-600) 0%, var(--primary-400) 100%);
            color: white;
            border: none;
            border-radius: 12px 12px 0 0 !important;
            padding: 1.25rem;
        }

        .card-title {
            color: white;
            font-weight: 600;
            margin: 0;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-600) 0%, var(--primary-400) 100%);
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }

        /* Forms */
        .form-control,
        .form-select {
            border: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 10px;
            padding: 0.65rem 1rem;
            transition: box-shadow .18s ease, border-color .18s ease;
            background: transparent;
            color: var(--text-1);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 10px;
            border-left: 4px solid;
            box-shadow: 0 6px 20px rgba(12, 17, 26, 0.06);
        }

        .alert-success {
            border-left-color: var(--success-color);
            background: linear-gradient(90deg, rgba(40, 167, 69, 0.1) 0%, transparent 100%);
        }

        .alert-danger {
            border-left-color: var(--danger-color);
            background: linear-gradient(90deg, rgba(220, 53, 69, 0.1) 0%, transparent 100%);
        }

        .alert-warning {
            border-left-color: var(--warning-color);
            background: linear-gradient(90deg, rgba(255, 193, 7, 0.1) 0%, transparent 100%);
        }

        .alert-info {
            border-left-color: var(--info-color);
            background: linear-gradient(90deg, rgba(23, 162, 184, 0.1) 0%, transparent 100%);
        }

        /* Tables */
        .table {
            border-collapse: collapse;
        }

        .table thead th {
            background: var(--light-color);
            color: var(--dark-color);
            font-weight: 600;
            border: none;
            padding: 1rem;
        }

        .table tbody tr {
            border-bottom: 1px solid var(--light-color);
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        /* Badges */
        .badge {
            padding: 0.5rem 0.75rem;
            border-radius: 5px;
            font-weight: 500;
        }

        /* Dropdowns */
        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            border-radius: 8px;
        }

        .dropdown-item:hover {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        /* Accordion */
        .accordion-button {
            background: transparent;
            color: var(--text-1);
            border: 1px solid rgba(15,23,42,0.04);
            border-radius: 10px;
            font-weight: 600;
            padding: .9rem 1rem;
        }

        .accordion-button:not(.collapsed) {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: none;
        }

        .accordion-body {
            background: var(--light-color);
            border-radius: 0 0 8px 8px;
        }

        /* Footer */
        footer {
            background: linear-gradient(90deg, var(--primary-600) 0%, var(--primary-400) 100%);
            color: white;
            padding: 1.75rem 0;
            text-align: center;
            margin-top: auto;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.06);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .navbar-brand {
                font-size: 1.3rem !important;
            }

            main {
                padding: 1rem 0;
            }
        }

        /* Loading Animation */
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(102, 126, 234, 0.3);
            border-top-color: #667eea;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Utility Classes */
        .shadow-sm {
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08) !important;
        }

        .shadow {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1) !important;
        }

        .rounded-lg {
            border-radius: 10px;
        }

        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>

    @stack('styles')
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('classrooms.index') }}">
                    <i class="fas fa-school"></i> {{ Str::upper(config('app.name')) }}
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarNav" aria-controls="#navbarNav" aria-expanded="false"
                        aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('classrooms.index')) active @endif"
                               href="{{ route('classrooms.index') }}">
                                <i class="fas fa-home"></i> {{ __('Home') }}
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('classrooms.trashed')) active @endif"
                               href="{{ route('classrooms.trashed') }}">
                                <i class="fas fa-trash"></i> {{ __('Deleted') }}
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('plans.index')) active @endif"
                               href="{{ route('plans.index') }}">
                                <i class="fas fa-chart-bar"></i> {{ __('Plans') }}
                            </a>
                        </li>

                        @php
                            $notifications = Auth::user()->unreadNotifications()->limit(5)->get();
                        @endphp
                        
                        <li class="nav-item">
                            <button id="themeToggle" class="btn btn-outline-light btn-sm me-2" title="Toggle theme">
                                <i class="fas fa-moon"></i>
                            </button>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="notificationDropdown"
                               role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-bell"></i>
                                @if ($notifications->count() > 0)
                                    <span class="badge bg-danger ms-1">{{ $notifications->count() }}</span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown">
                                @forelse ($notifications as $notification)
                                    <li>
                                        <a class="dropdown-item" href="{{ $notification->data['link'] }}?nid={{ $notification->id }}">
                                            <i class="fas fa-bell"></i> {{ $notification->data['body'] }}
                                            <br>
                                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                        </a>
                                    </li>
                                @empty
                                    <li><span class="dropdown-item">{{ __('No notifications') }}</span></li>
                                @endforelse
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="profileDropdown"
                               role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="fas fa-cog"></i> {{ __('Profile') }}
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt"></i> {{ __('Logout') }}
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="py-4">
        <div class="container">
            @if(session()->has('success'))
                <x-alert type="success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </x-alert>
            @endif

            @if(session()->has('error'))
                <x-alert type="error">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </x-alert>
            @endif

            @if(session()->has('warning'))
                <x-alert type="warning">
                    <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
                </x-alert>
            @endif

            @if(session()->has('dd'))
                <x-alert type="error">
                    <i class="fas fa-exclamation-circle"></i> {{ session('dd') }}
                </x-alert>
            @endif

            @if($errors->any())
                <x-alert type="error">
                    <strong><i class="fas fa-exclamation-circle"></i> {{ __('Please fix the following errors:') }}</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-alert>
            @endif

            @yield('content')
        </div>
    </main>

    <footer>
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved.') }}</p>
            <small>{{ __('Built with') }} <i class="fas fa-heart" style="color: #ff6b6b;"></i> {{ __('for education') }}</small>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        (function(){
            const body = document.documentElement;
            const toggle = document.getElementById('themeToggle');
            const current = localStorage.getItem('theme') || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            if(current === 'dark') document.documentElement.setAttribute('data-theme','dark');
            if(toggle){
                toggle.addEventListener('click', function(e){
                    const theme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-theme', theme === 'dark' ? 'dark' : '');
                    localStorage.setItem('theme', theme);
                    // update icon
                    this.querySelector('i').className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
                });
                // set initial icon
                toggle.querySelector('i').className = document.documentElement.getAttribute('data-theme') === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }
        })();
    </script>
    
    @stack('scripts')
</body>

</html>
