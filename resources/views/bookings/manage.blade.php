<!-- Unified Booking Management View -->
<!-- File: resources/views/bookings/manage.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @hasrole('park_staff')
            Booking Management - Crusoe Safari Staff
        @else
            My Bookings - Crusoe Safari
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.875rem;
            opacity: 0.8;
        }

        .filters-section {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            color: var(--text-light);
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid rgba(132, 169, 114, 0.3);
            border-radius: 8px;
            background: rgba(18, 51, 50, 0.7);
            color: var(--text-light);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 3px rgba(132, 169, 114, 0.2);
        }

        .form-control::placeholder {
            color: rgba(232, 230, 227, 0.5);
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

        .btn-icon {
            background: none;
            border: none;
            color: var(--text-light);
            padding: 0.5rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-icon:hover {
            background: rgba(132, 169, 114, 0.2);
            color: var(--accent-orange);
        }

        .btn-icon.text-green-400:hover {
            color: #84a972;
        }

        .btn-icon.text-red-400:hover {
            color: #e74c3c;
        }

        .btn-icon.text-blue-400:hover {
            color: #3498db;
        }

        .bookings-table {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: rgba(132, 169, 114, 0.3);
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--light-cream);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table td {
            padding: 1rem;
            border-bottom: 1px solid rgba(132, 169, 114, 0.1);
            color: var(--text-light);
        }

        .table tr:hover {
            background: rgba(132, 169, 114, 0.05);
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .status-confirmed {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .status-completed {
            background: rgba(23, 162, 184, 0.2);
            color: #17a2b8;
            border: 1px solid rgba(23, 162, 184, 0.3);
        }

        .status-cancelled {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .status-paid {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .status-failed {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .status-refund_pending {
            background: rgba(255, 123, 0, 0.2);
            color: #ff7b00;
            border: 1px solid rgba(255, 123, 0, 0.3);
        }

        .mobile-booking-card {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
        }

        .mobile-booking-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }

        .mobile-booking-ref {
            font-weight: 700;
            color: var(--light-cream);
            font-size: 1.1rem;
        }

        .mobile-booking-date {
            font-size: 0.875rem;
            color: var(--text-light);
            opacity: 0.8;
        }

        .mobile-booking-details {
            display: grid;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .mobile-detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .mobile-detail-label {
            color: var(--text-light);
            opacity: 0.8;
            font-size: 0.875rem;
        }

        .mobile-detail-value {
            color: var(--light-cream);
            font-weight: 600;
        }

        .mobile-booking-actions {
            display: flex;
            gap: 0.5rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(132, 169, 114, 0.2);
        }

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

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert-success {
            background: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
            border-color: rgba(46, 204, 113, 0.3);
        }

        .alert-error {
            background: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
            border-color: rgba(231, 76, 60, 0.3);
        }

        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.8);
            z-index: 50;
            display: none;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(2px);
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            max-width: 500px;
            width: 100%;
            margin: 1rem;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            font-size: 1.25rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 1rem;
        }

        .modal-body {
            color: #666;
            margin-bottom: 2rem;
        }

        .modal-actions {
            display: flex;
            gap: 0.75rem;
            justify-content: flex-end;
        }

        .btn-modal-cancel {
            background: #6c757d;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-modal-cancel:hover {
            background: #5a6268;
        }

        .btn-modal-confirm {
            background: var(--accent-orange);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-modal-confirm:hover {
            background: #6d8a5e;
        }

        .btn-modal-danger {
            background: #e74c3c;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-modal-danger:hover {
            background: #c0392b;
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

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1rem;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .mobile-booking-actions {
                flex-direction: column;
            }

            .modal-content {
                margin: 0.5rem;
                padding: 1.5rem;
            }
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
            <a href="{{ route('customer.safari.tours') }}" class="nav-link">Tours</a>
            <a href="{{ route('packages.index') }}" class="nav-link">Packages</a>
            <a href="{{ route('bookings.manage') }}" class="nav-link active">Bookings</a>
            <a href="#" class="nav-link">Reports</a>
            <div class="user-info">
                <i class="fas fa-user-tie"></i> {{ Auth::user()->parkStaff->park_name }}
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
                        <li><a class="nav-link active" href="{{ route('bookings.manage') }}">Bookings</a></li>
                        <li><a class="nav-link" href="{{ route('customer.safari.tours') }}">Tours</a></li>
                        <li><a class="nav-link" href="#gallery">Gallery</a></li>
                        <li><a class="nav-link" href="#about">About</a></li>
                    </ul>
                    
                    <!-- Profile Dropdown -->
                    <div class="user-profile">
                        <div class="profile-avatar" onclick="toggleProfileMenu()">
                            {{ strtoupper(substr(Auth::user()->customer->name, 0, 1)) }}
                        </div>
                        
                        <div class="profile-dropdown" id="profileDropdown">
                            <div class="profile-header">
                                <div class="profile-name">{{ Auth::user()->customer->name }}</div>
                                <div class="profile-email">{{ Auth::user()->email }}</div>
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
                <h1 class="page-title">
                    @hasrole('park_staff')
                        <i class="fas fa-clipboard-list"></i> Booking Management
                    @else
                        <i class="fas fa-calendar-check"></i> My Bookings
                    @endhasrole
                </h1>
                
                <p class="page-subtitle">
                    @hasrole('park_staff')
                        Manage customer bookings for your safari packages
                    @else
                        View and manage your safari tour bookings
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

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number text-white">{{ $stats['total'] }}</div>
                    <div class="stat-label text-text-light">Total Bookings</div>
                </div>
                
                
                @hasrole('park_staff')
                <div class="stat-card">
                    <div class="stat-number text-green-400" style="font-size: 1.5rem;">Rs. {{ number_format($stats['total_revenue'], 0) }}</div>
                    <div class="stat-label text-text-light">Total Revenue</div>
                </div>
                @endhasrole
            </div>

            <!-- Filters Section -->
            <div class="filters-section">
                <form method="GET" action="{{ route('bookings.manage') }}">
                    <div class="filter-grid">
                        <div class="form-group">
                            <label>Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="Reference, name, email, package..."
                                   class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="">All Statuses</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Payment Status</label>
                            <select name="payment_status" class="form-control">
                                <option value="">All Payment Statuses</option>
                                <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="refund_pending" {{ request('payment_status') == 'refund_pending' ? 'selected' : '' }}>Refund Pending</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Date Range</label>
                            <div style="display: flex; gap: 0.5rem;">
                                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control" style="flex: 1;">
                                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" style="flex: 1;">
                            </div>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-search"></i>
                            Filter Results
                        </button>
                        <a href="{{ route('bookings.manage') }}" class="btn-secondary">
                            <i class="fas fa-times"></i>
                            Clear Filters
                        </a>
                        @hasrole('park_staff')
                        <a href="{{ route('bookings.export') }}" class="btn-secondary">
                            <i class="fas fa-download"></i>
                            Export CSV
                        </a>
                        @endhasrole
                    </div>
                </form>
            </div>

            <!-- Bookings List -->
            @if($bookings->count() > 0)
                <!-- Desktop View -->
                <div class="bookings-table hidden lg:block">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Reference</th>
                                @hasrole('park_staff')
                                <th>Customer</th>
                                @endhasrole
                                <th>Package</th>
                                <th>Date</th>
                                <th>Participants</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                            <tr>
                                <td>
                                    <div>
                                        <div class="font-semibold text-light-cream">{{ $booking->booking_reference }}</div>
                                        <div class="text-sm opacity-75">{{ $booking->created_at->format('M j, Y') }}</div>
                                    </div>
                                </td>
                                
                                @hasrole('park_staff')
                                <td>
                                    <div>
                                        <div class="font-semibold text-light-cream">{{ $booking->contact_name }}</div>
                                        <div class="text-sm opacity-75">{{ $booking->contact_email }}</div>
                                    </div>
                                </td>
                                @endhasrole
                                
                                <td>
                                    <div class="font-semibold text-light-cream">{{ $booking->package->name }}</div>
                                </td>
                                
                                <td>
                                    <div>
                                        <div class="text-light-cream">{{ $booking->formatted_booking_date }}</div>
                                        @if($booking->formatted_preferred_time)
                                        <div class="text-sm opacity-75">{{ $booking->formatted_preferred_time }}</div>
                                        @endif
                                    </div>
                                </td>
                                
                                <td>
                                    <div class="text-light-cream">{{ $booking->number_of_participants }}</div>
                                </td>
                                
                                <td>
                                    <div class="font-semibold text-accent-orange">{{ $booking->formatted_total }}</div>
                                </td>
                                
                                <td>
                                    <span class="status-badge status-{{ $booking->status }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                
                                <td>
                                    <span class="status-badge status-{{ $booking->payment_status }}">
                                        {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}
                                    </span>
                                </td>
                                
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="{{ route('bookings.show', $booking) }}" 
                                           class="btn-icon text-green-400"
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        @hasrole('customer')
                                            @if($booking->can_be_cancelled)
                                            <button onclick="confirmCancellation('{{ $booking->id }}', '{{ $booking->booking_reference }}')"
                                                    class="btn-icon text-red-400"
                                                    title="Cancel Booking">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            @endif
                                        @endhasrole
                                        
                                        @hasrole('park_staff')
                                        <button onclick="openStatusModal('{{ $booking->id }}', '{{ $booking->status }}', '{{ $booking->staff_notes ?? '' }}')"
                                                class="btn-icon text-blue-400"
                                                title="Update Status">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        @endhasrole
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile View -->
                <div class="lg:hidden">
                    @foreach($bookings as $booking)
                    <div class="mobile-booking-card">
                        <div class="mobile-booking-header">
                            <div>
                                <div class="mobile-booking-ref">{{ $booking->booking_reference }}</div>
                                <div class="mobile-booking-date">{{ $booking->created_at->format('M j, Y') }}</div>
                            </div>
                            <div style="text-align: right;">
                                <span class="status-badge status-{{ $booking->status }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="mobile-booking-details">
                            @hasrole('park_staff')
                            <div class="mobile-detail-row">
                                <span class="mobile-detail-label">Customer:</span>
                                <span class="mobile-detail-value">{{ $booking->contact_name }}</span>
                            </div>
                            @endhasrole
                            
                            <div class="mobile-detail-row">
                                <span class="mobile-detail-label">Package:</span>
                                <span class="mobile-detail-value">{{ $booking->package->name }}</span>
                            </div>
                            
                            <div class="mobile-detail-row">
                                <span class="mobile-detail-label">Park:</span>
                                <span class="mobile-detail-value">{{ $booking->package->parkStaff->park_name }}</span>
                            </div>
                            
                            <div class="mobile-detail-row">
                                <span class="mobile-detail-label">Date:</span>
                                <span class="mobile-detail-value">{{ $booking->formatted_booking_date }}</span>
                            </div>
                            
                            <div class="mobile-detail-row">
                                <span class="mobile-detail-label">Participants:</span>
                                <span class="mobile-detail-value">{{ $booking->number_of_participants }}</span>
                            </div>
                            
                            <div class="mobile-detail-row">
                                <span class="mobile-detail-label">Amount:</span>
                                <span class="mobile-detail-value text-accent-orange">{{ $booking->formatted_total }}</span>
                            </div>
                            
                            <div class="mobile-detail-row">
                                <span class="mobile-detail-label">Payment:</span>
                                <span class="status-badge status-{{ $booking->payment_status }}">
                                    {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="mobile-booking-actions">
                            <a href="{{ route('bookings.show', $booking) }}" class="btn-primary" style="flex: 1; justify-content: center;">
                                <i class="fas fa-eye"></i>
                                View Details
                            </a>
                            
                            @hasrole('customer')
                                @if($booking->can_be_cancelled)
                                <button onclick="confirmCancellation('{{ $booking->id }}', '{{ $booking->booking_reference }}')"
                                        class="btn-danger" style="flex: 1;">
                                    <i class="fas fa-times"></i>
                                    Cancel
                                </button>
                                @endif
                            @endhasrole
                            
                            @hasrole('park_staff')
                            <button onclick="openStatusModal('{{ $booking->id }}', '{{ $booking->status }}', '{{ $booking->staff_notes ?? '' }}')"
                                    class="btn-secondary" style="flex: 1; justify-content: center;">
                                <i class="fas fa-edit"></i>
                                Update
                            </button>
                            @endhasrole
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div style="background: rgba(18, 51, 50, 0.9); padding: 1.5rem; border-radius: 0 0 15px 15px; border: 1px solid rgba(132, 169, 114, 0.2); border-top: none;">
                    {{ $bookings->appends(request()->query())->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                    <h3 class="empty-title">No Bookings Found</h3>
                    <p class="empty-text">
                        @hasrole('customer')
                            You haven't made any bookings yet. Start by browsing our safari packages!
                        @else
                            No bookings match your current filters. Try adjusting your search criteria.
                        @endhasrole
                    </p>
                    @hasrole('customer')
                    <a href="{{ route('customer.safari.tours') }}" class="btn-primary">
                        <i class="fas fa-search"></i>
                        Browse Safari Tours
                    </a>
                    @endhasrole
                </div>
            @endif
        </div>
    </div>

    @hasrole('customer')
    <footer style="background-color: var(--primary-green); border-top: 1px solid rgba(132, 169, 114, 0.2);">
        <div class="container mx-auto px-4 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="footer-section">
                    <div class="mb-6">
                        <img src="{{ asset('images/logo.png') }}" alt="Crusoe Safari" class="w-40 h-20">
                    </div>
                    <p class="opacity-80 mb-6 leading-relaxed" style="color: var(--text-light);">
                        Experience the ultimate Sri Lankan wildlife adventure with Crusoe Safari. We provide authentic, sustainable wildlife experiences that connect you with nature.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="footer-social-link">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="footer-social-link">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="footer-social-link">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="footer-social-link">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3 class="footer-title">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#booking">Book Safari</a></li>
                        <li><a href="#activities">Activities</a></li>
                        <li><a href="#gallery">Gallery</a></li>
                        <li><a href="#about">About Us</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3 class="footer-title">Safari Activities</h3>
                    <ul class="footer-links">
                        <li><a href="#tours">Safari Tours</a></li>
                        <li><a href="#drives">Game Drives</a></li>
                        <li><a href="#boat">Boat Safari</a></li>
                        <li><a href="#night">Night Drives</a></li>
                        <li><a href="#camping">Safari Camping</a></li>
                        <li><a href="#photography">Wildlife Photography</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3 class="footer-title">Contact Info</h3>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>123 Safari Avenue<br>Colombo, Sri Lanka</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>+94 11 234 5678</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>info@crusoesafari.lk</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-clock"></i>
                            <span>24/7 Support Available</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="border-top: 1px solid rgba(132, 169, 114, 0.2); margin-top: 3rem; padding-top: 2rem;">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="mb-4 md:mb-0">
                        <h4 class="font-semibold text-lg mb-2" style="color: var(--light-cream);">Stay Updated</h4>
                        <p class="opacity-80" style="color: var(--text-light);">Get the latest wildlife updates and exclusive safari offers</p>
                    </div>
                    <div class="flex w-full md:w-auto">
                        <input type="email" placeholder="Enter your email" class="newsletter-input">
                        <button class="newsletter-btn">
                            Subscribe <i class="fas fa-paper-plane ml-2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div style="background-color: var(--dark-green); border-top: 1px solid rgba(132, 169, 114, 0.1); padding: 1.5rem 0;">
            <div class="container mx-auto px-4">
                <div class="flex flex-col md:flex-row items-center justify-between opacity-70" style="color: var(--text-light);">
                    <p>&copy; 2024 Crusoe Safari. All rights reserved.</p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#privacy" class="hover:text-accent-orange transition-colors">Privacy Policy</a>
                        <a href="#terms" class="hover:text-accent-orange transition-colors">Terms of Service</a>
                        <a href="#cookies" class="hover:text-accent-orange transition-colors">Cookie Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    @endhasrole

    <!-- Customer Cancellation Modal -->
    @hasrole('customer')
    <div id="cancellationModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">Cancel Booking</div>
            <div class="modal-body">
                Are you sure you want to cancel booking <span id="cancelBookingRef" style="font-weight: 600; color: #333;"></span>? This action cannot be undone.
            </div>
            <div class="modal-actions">
                <button onclick="closeCancellationModal()" class="btn-modal-cancel">
                    Keep Booking
                </button>
                <form id="cancellationForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-modal-danger">
                        Yes, Cancel Booking
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endhasrole

    <!-- Staff Status Update Modal -->
    @hasrole('park_staff')
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">Update Booking Status</div>
            
            <form id="statusForm" method="POST">
                @csrf
                @method('PATCH')
                
                <div class="modal-body">
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #333;">Status</label>
                        <select name="status" id="statusSelect" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 6px;">
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #333;">Staff Notes</label>
                        <textarea name="staff_notes" id="staffNotes" rows="3" 
                                  placeholder="Add any notes about this booking..."
                                  style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 6px; resize: vertical;"></textarea>
                    </div>
                </div>
                
                <div class="modal-actions">
                    <button type="button" onclick="closeStatusModal()" class="btn-modal-cancel">
                        Cancel
                    </button>
                    <button type="submit" class="btn-modal-confirm">
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>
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

        // Customer cancellation functions
        @hasrole('customer')
        function confirmCancellation(bookingId, bookingRef) {
            document.getElementById('cancelBookingRef').textContent = bookingRef;
            document.getElementById('cancellationForm').action = `/bookings/${bookingId}`;
            document.getElementById('cancellationModal').classList.add('active');
        }

        function closeCancellationModal() {
            document.getElementById('cancellationModal').classList.remove('active');
        }
        @endhasrole

        // Staff status update functions
        @hasrole('park_staff')
        function openStatusModal(bookingId, currentStatus, currentNotes) {
            document.getElementById('statusSelect').value = currentStatus;
            document.getElementById('staffNotes').value = currentNotes;
            document.getElementById('statusForm').action = `/bookings/${bookingId}/status`;
            document.getElementById('statusModal').classList.add('active');
        }

        function closeStatusModal() {
            document.getElementById('statusModal').classList.remove('active');
        }
        @endhasrole

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                if (event.target === modal) {
                    modal.classList.remove('active');
                }
            });
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => {
                    alert.remove();
                }, 500);
            });
        }, 5000);

        console.log('Booking management system loaded successfully!');
    </script>
</body>
</html>