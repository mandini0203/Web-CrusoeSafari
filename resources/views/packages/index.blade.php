<!-- Unified Package View -->
<!-- File: resources/views/packages/index.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @hasrole('park_staff')
            Package Management - Crusoe Safari Staff
        @else
            Safari Packages - Crusoe Safari
        @endhasrole
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quattrocento:wght@400;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-green': '#123332',
                        'dark-green': '#12271c',
                        'accent-orange': '#84a972',
                        'light-cream': '#f0f5f0',
                        'text-light': '#E8E6E3',
                    },
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        :root {
            --primary-green: #123332;
            --dark-green: #12271c;
            --accent-orange: #84a972;
            --light-cream: #f0f5f0;
            --text-light: #E8E6E3;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "Quattrocento", serif;
            background: 
                @hasrole('park_staff')
                    linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
                @else
                    linear-gradient(110deg, rgba(21, 39, 30, 0.95), rgba(18, 39, 28, 0.9)), url('{{ asset("images/bg10.png") }}');
                    background-size: cover;
                    background-attachment: fixed;
                @endhasrole
            color: var(--text-light);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Staff Dashboard Navigation */
        @hasrole('park_staff')
        .navbar {
            background: rgba(18, 51, 50, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(132, 169, 114, 0.2);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent-orange);
        }

        .navbar-nav {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-link {
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--accent-orange);
        }

        .user-info {
            background: rgba(132, 169, 114, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        @endhasrole

        /* Customer Navigation */
        @hasrole('customer')
        .navbar {
            background: transparent;
            backdrop-filter: blur(20px) !important;
            border-bottom: 1px solid rgba(132, 169, 114, 0.2);
            padding: 0.5rem 0;
            transition: all 0.3s ease;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--text-light) !important;
        }
        
        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 0;
        }
        
        .navbar-nav .nav-link {
            color: var(--text-light) !important;
            font-weight: 500;
            margin: 0 2rem;
            padding: 0.5rem 0;
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            align-items: center;
            height: 40px;
            text-decoration: none;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--accent-orange) !important;
        }
        
        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background-color: var(--accent-orange);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .navbar-nav .nav-link:hover::after {
            width: 100%;
        }

        .navbar-nav .nav-link.active {
            color: var(--accent-orange) !important;
        }

        .navbar-nav .nav-link.active::after {
            width: 100%;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-left: 2rem;
            position: relative;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--accent-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(132, 169, 114, 0.3);
        }

        .profile-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: rgba(18, 51, 50, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(132, 169, 114, 0.3);
            border-radius: 12px;
            padding: 1rem;
            min-width: 250px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }

        .profile-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .profile-header {
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(132, 169, 114, 0.2);
            margin-bottom: 1rem;
        }

        .profile-name {
            font-weight: 600;
            color: var(--light-cream);
            margin-bottom: 0.25rem;
        }

        .profile-email {
            font-size: 0.85rem;
            color: var(--text-light);
            opacity: 0.7;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            color: var(--text-light);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
            font-family: inherit;
        }

        .dropdown-item:hover {
            background: rgba(132, 169, 114, 0.2);
            color: var(--accent-orange);
        }

        .dropdown-item i {
            width: 16px;
            color: var(--accent-orange);
        }
        @endhasrole

        /* Common Styles */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .dashboard-container {
            padding: 2rem;
            @hasrole('customer')
            margin-top: 80px;
            @endhasrole
        }

        .page-header {
            @hasrole('park_staff')
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            border: 1px solid rgba(132, 169, 114, 0.2);
            @else
            background: linear-gradient(135deg, rgba(48, 43, 44, 0.556), rgba(18, 39, 28, 0.9)), url('{{ asset("images/bg3.jpg") }}');
            background-size: cover;
            background-position: center;
            @endhasrole
            padding: 
            @hasrole('park_staff')
                2rem;
            @else
                4rem 2rem;
            @endhasrole
            margin-bottom: 2rem;
            @hasrole('customer')
            text-align: center;
            @endhasrole
        }

        .page-title {
            font-size: 
            @hasrole('park_staff')
                2.5rem;
            @else
                3.5rem;
            @endhasrole
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 0.5rem;
            @hasrole('customer')
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
            @endhasrole
        }

        .page-subtitle {
            color: var(--accent-orange);
            font-size: 1.2rem;
            opacity: 0.9;
            @hasrole('customer')
            max-width: 800px;
            margin: 0 auto;
            @endhasrole
        }

        .back-button {
            background: rgba(132, 169, 114, 0.2);
            color: var(--accent-orange);
            border: 2px solid var(--accent-orange);
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .back-button:hover {
            background: var(--accent-orange);
            color: white;
            transform: translateX(-3px);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-orange) 0%, #6d8a5e 100%);
            color: var(--light-cream);
            padding: 0.8rem 2rem;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(132, 169, 114, 0.4);
        }

        .btn-secondary {
            background: rgba(132, 169, 114, 0.2);
            color: var(--accent-orange);
            border: 2px solid var(--accent-orange);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-secondary:hover {
            background: var(--accent-orange);
            color: white;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.3);
        }

        .alert-error {
            background: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.3);
        }

        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(
                @hasrole('park_staff')
                    350px
                @else
                    300px
                @endhasrole
                , 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .package-card {
            background: rgba(18, 51, 50, 0.
                @hasrole('park_staff')
                    9
                @else
                    95
                @endhasrole
            );
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.4s ease;
            border: 
            @hasrole('park_staff')
                1px solid rgba(132, 169, 114, 0.2);
            @else
                2px solid rgba(132, 169, 114, 0.2);
            @endhasrole
            backdrop-filter: blur(10px);
            position: relative;
        }

        .package-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            border-color: var(--accent-orange);
        }

        @hasrole('park_staff')
        .package-header {
            padding: 2rem;
            border-bottom: 1px solid rgba(132, 169, 114, 0.1);
        }

        .package-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 0.5rem;
        }

        .package-meta {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .meta-item {
            background: rgba(132, 169, 114, 0.2);
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--accent-orange);
        }

        .package-content {
            padding: 2rem;
        }

        .package-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-active {
            background: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
        }

        .status-inactive {
            background: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
        }
        @endhasrole

        @hasrole('customer')
        .package-header {
            background: linear-gradient(135deg, var(--accent-orange), #6d8a5e);
            padding: 2rem;
            text-align: center;
            color: white;
        }

        .package-name {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .package-duration {
            font-size: 1rem;
            opacity: 0.9;
        }

        .package-content {
            padding: 2rem;
        }

        .package-price {
            text-align: center;
            margin-bottom: 2rem;
        }

        .price-amount {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--accent-orange);
        }

        .price-currency {
            font-size: 1.2rem;
            color: var(--text-light);
            opacity: 0.7;
        }

        .package-features {
            list-style: none;
            margin-bottom: 2rem;
        }

        .package-features li {
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(132, 169, 114, 0.1);
            display: flex;
            align-items: center;
            gap: 0.8rem;
            color: var(--text-light);
        }

        .package-features li:last-child {
            border-bottom: none;
        }

        .feature-icon {
            color: var(--accent-orange);
            width: 16px;
        }

        .btn-book {
            width: 100%;
            background: var(--accent-orange);
            color: white;
            padding: 1rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border: none;
            cursor: pointer;
        }

        .btn-book:hover {
            background: #6d8a5e;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(132, 169, 114, 0.3);
        }

        .popular-badge {
            position: absolute;
            top: -10px;
            right: 20px;
            background: #e74c3c;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 10;
        }
        @endhasrole

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            border: 1px solid rgba(132, 169, 114, 0.2);
        }

        .empty-icon {
            font-size: 4rem;
            color: var(--accent-orange);
            opacity: 0.7;
            margin-bottom: 2rem;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 1rem;
        }

        .empty-text {
            color: var(--text-light);
            opacity: 0.8;
            margin-bottom: 2rem;
        }

        /* Footer for Customer View */
        @hasrole('customer')
        .footer {
            background: rgba(18, 51, 50, 0.95);
            color: var(--text-light);
            padding: 3rem 0 2rem;
            margin-top: 4rem;
            border-top: 1px solid rgba(132, 169, 114, 0.2);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            color: var(--accent-orange);
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .footer-section p, .footer-section a {
            color: var(--text-light);
            opacity: 0.8;
            text-decoration: none;
            line-height: 1.6;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: var(--accent-orange);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(132, 169, 114, 0.2);
            opacity: 0.7;
        }
        @endhasrole

        .loading {
            text-align: center;
            padding: 2rem;
            color: var(--accent-orange);
        }

        .loading i {
            font-size: 2rem;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    @hasrole('park_staff')
    <!-- Staff Navigation -->
    <nav class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-tree"></i> Crusoe Safari Staff
        </div>
        <div class="navbar-nav">
            <a href="{{ route('staff.dashboard') }}" class="nav-link">Dashboard</a>
            <a href="#" class="nav-link">Tours</a>
            <a href="{{ route('packages.index') }}" class="nav-link active">Packages</a>
            <a href="#" class="nav-link">Bookings</a>
            <a href="#" class="nav-link">Reports</a>
            <div class="user-info">
                <i class="fas fa-user-tie"></i> {{ $staff->park_name }}
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="nav-link" style="background: none; border: none; cursor: pointer;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>
    @endhasrole

    @hasrole('customer')
    <!-- Customer Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="flex items-center justify-between">
                <a class="navbar-brand" href="{{ route('customer.dashboard') }}">
                    <img src="{{ asset('images/logo.png') }}" class="w-44 h-20" alt="Crusoe Safari">
                </a>
                
                <button class="lg:hidden text-text-light" onclick="toggleMobileMenu()">
                    <span class="block w-6 h-0.5 bg-current mb-1"></span>
                    <span class="block w-6 h-0.5 bg-current mb-1"></span>
                    <span class="block w-6 h-0.5 bg-current"></span>
                </button>
                
                <div class="hidden lg:flex items-center">
                    <ul class="navbar-nav">
                        <li><a class="nav-link" href="{{ route('customer.dashboard') }}">Home</a></li>
                        <li><a class="nav-link" href="{{ route('bookings.manage') }}">Bookings</a></li>
                        <li><a class="nav-link active" href="{{ route('customer.safari.tours') }}">Tours</a></li>
                        <li><a class="nav-link" href="#gallery">Gallery</a></li>
                        <li><a class="nav-link" href="#about">About</a></li>
                    </ul>
                    
                    <!-- Profile Dropdown -->
                    <div class="user-profile">
                        <div class="profile-avatar" onclick="toggleProfileMenu()">
                            {{ strtoupper(substr($customer->name, 0, 1)) }}
                        </div>
                        
                        <div class="profile-dropdown" id="profileDropdown">
                            <div class="profile-header">
                                <div class="profile-name">{{ $customer->name }}</div>
                                <div class="profile-email">{{ $user->email }}</div>
                            </div>
                            
                            <a href="{{ route('customer.profile.edit') }}" class="dropdown-item">
                                <i class="fas fa-user-edit"></i>
                                Profile Settings
                            </a>
                            
                            <form method="POST" action="{{ route('logout') }}" style="display: inline; width: 100%;">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    @endhasrole

    <!-- Main Content -->
    <div class="dashboard-container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="container">
                @hasrole('customer')
                <!-- Back Button for Customer -->
                <a href="{{ route('customer.safari.tours') }}" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                    Back to Safari Tours
                </a>
                @endhasrole

                <h1 class="page-title">
                    @hasrole('park_staff')
                        <i class="fas fa-box"></i> Package Management
                    @else
                        Safari Packages
                    @endhasrole
                </h1>
                
                <p class="page-subtitle">
                    @hasrole('park_staff')
                        Create and manage safari tour packages for {{ $staff->park_name }}
                    @else
                        Choose your perfect safari adventure at {{ $selectedPark->parkStaff->park_name }}
                    @endhasrole
                </p>
            </div>
        </div>

        <div class="container">
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    @foreach($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            @endif

            <!-- Staff Actions -->
            @hasrole('park_staff')
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-xl font-semibold text-light-cream">Your Packages ({{ $packages->count() }})</h2>
                    <p class="text-text-light opacity-75">Manage your safari tour packages</p>
                </div>
                <a href="{{ route('packages.create') }}" class="btn-primary">
                    <i class="fas fa-plus"></i>
                    Add New Package
                </a>
            </div>
            @endhasrole

            <!-- Packages Display -->
            @if($packages->count() > 0)
                <div class="packages-grid">
                    @foreach($packages as $index => $package)
                        <div class="package-card animate-fadeInUp" style="animation-delay: {{ $index * 0.1 }}s">
                            
                            @hasrole('park_staff')
                            <!-- Staff Package Card -->
                            <div class="package-header">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="package-title">{{ $package->name }}</h3>
                                        <div class="package-meta">
                                            <span class="meta-item">
                                                <i class="fas fa-clock"></i>
                                                {{ $package->formatted_duration }}
                                            </span>
                                            <span class="meta-item">
                                                <i class="fas fa-users"></i>
                                                Max {{ $package->max_participants }}
                                            </span>
                                            <span class="meta-item">
                                                <i class="fas fa-signal"></i>
                                                {{ $package->difficulty_level }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-2xl font-bold text-accent-orange">{{ $package->formatted_price }}</div>
                                        <span class="status-badge {{ $package->is_active ? 'status-active' : 'status-inactive' }}">
                                            {{ $package->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="package-content">
                                <p class="text-text-light opacity-90 mb-4">{{ Str::limit($package->description, 120) }}</p>
                                
                                @if($package->features)
                                    <div class="mb-4">
                                        <h4 class="font-semibold text-light-cream mb-2">Features:</h4>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($package->features as $feature)
                                                <span class="meta-item">{{ $feature }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if($package->start_time && $package->end_time)
                                    <div class="mb-4">
                                        <span class="meta-item">
                                            <i class="fas fa-clock"></i>
                                            {{ \Carbon\Carbon::parse($package->start_time)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($package->end_time)->format('H:i') }}
                                        </span>
                                    </div>
                                @endif

                                <div class="package-actions">
                                    <a href="{{ route('packages.edit', $package) }}" class="btn-secondary">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('packages.destroy', $package) }}" 
                                          style="display: inline;" 
                                          onsubmit="return confirm('Are you sure you want to delete this package?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">
                                            <i class="fas fa-trash"></i>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endhasrole

                            @hasrole('customer')
                            <!-- Customer Package Card -->
                            @if($loop->index < 3 && $package->price > 5000)
                                <div class="popular-badge">Popular</div>
                            @endif
                            
                            <div class="package-header">
                                <h3 class="package-name">{{ $package->name }}</h3>
                                <div class="package-duration">{{ $package->formatted_duration }}</div>
                            </div>

                            <div class="package-content">
                                <div class="package-price">
                                    <span class="price-amount">{{ number_format($package->price, 0) }}</span>
                                    <span class="price-currency">LKR</span>
                                </div>

                                <p class="text-text-light opacity-90 mb-6">{{ $package->description }}</p>

                                <ul class="package-features">
                                    <li>
                                        <i class="fas fa-users feature-icon"></i>
                                        Up to {{ $package->max_participants }} participants
                                    </li>
                                    <li>
                                        <i class="fas fa-signal feature-icon"></i>
                                        {{ $package->difficulty_level }} difficulty level
                                    </li>
                                    @if($package->start_time && $package->end_time)
                                    <li>
                                        <i class="fas fa-clock feature-icon"></i>
                                        {{ \Carbon\Carbon::parse($package->start_time)->format('H:i') }} - 
                                        {{ \Carbon\Carbon::parse($package->end_time)->format('H:i') }}
                                    </li>
                                    @endif
                                    @if($package->includes)
                                        @foreach(array_slice($package->includes, 0, 3) as $include)
                                        <li>
                                            <i class="fas fa-check feature-icon"></i>
                                            {{ $include }}
                                        </li>
                                        @endforeach
                                    @endif
                                </ul>

                                <button class="btn-book" onclick="bookPackage({{ $package->id }})">
                                    <i class="fas fa-calendar-plus"></i>
                                    Book This Package
                                </button>
                            </div>
                            @endhasrole
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h3 class="empty-title">
                        @hasrole('park_staff')
                            No Packages Created Yet
                        @else
                            No Packages Available
                        @endhasrole
                    </h3>
                    <p class="empty-text">
                        @hasrole('park_staff')
                            Start creating safari tour packages for your visitors. Click the button below to add your first package.
                        @else
                            This park doesn't have any packages available at the moment. Please check back later or contact the park directly.
                        @endhasrole
                    </p>
                    @hasrole('park_staff')
                    <a href="{{ route('packages.create') }}" class="btn-primary">
                        <i class="fas fa-plus"></i>
                        Create Your First Package
                    </a>
                    @endhasrole
                </div>
            @endif
        </div>
    </div>

    @hasrole('customer')
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Crusoe Safari</h3>
                    <p>Experience the wild beauty of Sri Lanka's forests with expert guides and unforgettable adventures.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <p><a href="{{ route('customer.dashboard') }}">Home</a></p>
                    <p><a href="{{ route('customer.safari.tours') }}">Safari Tours</a></p>
                    <p><a href="#about">About Us</a></p>
                    <p><a href="#contact">Contact</a></p>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-phone"></i> +94 77 123 4567</p>
                    <p><i class="fas fa-envelope"></i> info@crusoesafari.lk</p>
                    <p><i class="fas fa-map-marker-alt"></i> Colombo, Sri Lanka</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Crusoe Safari. All rights reserved.</p>
            </div>
        </div>
    </footer>
    @endhasrole

    <script>
        @hasrole('customer')
        // Profile dropdown functionality
        function toggleProfileMenu() {
            const dropdown = document.getElementById('profileDropdown');
            dropdown.classList.toggle('active');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const profileDropdown = document.getElementById('profileDropdown');
            const profileAvatar = document.querySelector('.profile-avatar');
            
            if (profileDropdown && profileAvatar && 
                !profileDropdown.contains(event.target) && 
                !profileAvatar.contains(event.target)) {
                profileDropdown.classList.remove('active');
            }
        });

        // Mobile menu toggle
        function toggleMobileMenu() {
            const navbar = document.getElementById('navbarNav');
            if (navbar) {
                navbar.classList.toggle('hidden');
            }
        }

        // Book package functionality
        function bookPackage(packageId) {
            window.location.href = `/book/${packageId}`;
        }


        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(18, 39, 28, 0.98)';
            } else {
                navbar.style.background = 'rgba(18, 39, 28, 0.95)';
            }
        });
        @endhasrole

        // Package card animations
        window.addEventListener('load', function() {
            const packageCards = document.querySelectorAll('.package-card');
            packageCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(30px)';
                    card.style.transition = 'all 0.6s ease-out';
                    
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 150);
            });
        });

        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.remove();
                }, 500);
            });
        }, 5000);

        console.log('Package management system loaded successfully!');
    </script>
</body>
</html>