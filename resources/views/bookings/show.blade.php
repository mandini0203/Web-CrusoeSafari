<!-- Booking Details View -->
<!-- File: resources/views/bookings/show.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details - {{ $booking->booking_reference }} - Crusoe Safari</title>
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

        .content-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 1024px) {
            .content-grid {
                grid-template-columns: 2fr 1fr;
            }
        }

        .detail-card {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            border: 1px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
            overflow: hidden;
        }

        .card-header {
            background: rgba(132, 169, 114, 0.3);
            padding: 1.5rem;
            border-bottom: 1px solid rgba(132, 169, 114, 0.2);
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--light-cream);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-title i {
            color: var(--accent-orange);
        }

        .card-content {
            padding: 2rem;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .detail-section {
            margin-bottom: 2rem;
        }

        .detail-section:last-child {
            margin-bottom: 0;
        }

        .detail-label {
            font-weight: 600;
            color: var(--text-light);
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            opacity: 0.8;
        }

        .detail-value {
            color: var(--light-cream);
            font-weight: 600;
        }

        .detail-value.secondary {
            font-size: 0.875rem;
            opacity: 0.8;
            font-weight: 400;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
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

        .services-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .service-item {
            background: rgba(132, 169, 114, 0.1);
            border: 1px solid rgba(132, 169, 114, 0.2);
            border-radius: 8px;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .service-name {
            color: var(--light-cream);
            font-weight: 600;
        }

        .service-price {
            color: var(--accent-orange);
            font-weight: 700;
        }

        .payment-summary {
            background: rgba(132, 169, 114, 0.1);
            border: 1px solid rgba(132, 169, 114, 0.3);
            border-radius: 12px;
            padding: 1.5rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
        }

        .summary-row:last-child {
            margin-bottom: 0;
        }

        .summary-row.total {
            border-top: 2px solid var(--accent-orange);
            padding-top: 1rem;
            margin-top: 1rem;
            font-weight: 700;
        }

        .summary-label {
            color: var(--text-light);
        }

        .summary-value {
            color: var(--light-cream);
            font-weight: 600;
        }

        .summary-value.highlight {
            color: var(--accent-orange);
            font-size: 1.25rem;
        }

        .transaction-item {
            background: rgba(132, 169, 114, 0.1);
            border: 1px solid rgba(132, 169, 114, 0.2);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .transaction-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 0.5rem;
        }

        .transaction-status {
            font-weight: 600;
            color: var(--light-cream);
        }

        .transaction-date {
            font-size: 0.875rem;
            color: var(--text-light);
            opacity: 0.8;
        }

        .transaction-amount {
            color: var(--accent-orange);
            font-weight: 700;
            font-size: 1.1rem;
        }

        .transaction-id {
            font-size: 0.75rem;
            color: var(--text-light);
            opacity: 0.6;
            font-family: monospace;
        }

        .notes-display {
            background: rgba(132, 169, 114, 0.1);
            border: 1px solid rgba(132, 169, 114, 0.2);
            border-radius: 8px;
            padding: 1rem;
            color: var(--light-cream);
            line-height: 1.6;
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
            justify-content: center;
            width: 100%;
            margin-bottom: 0.75rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(132, 169, 114, 0.4);
        }

        .btn-secondary {
            background: rgba(132, 169, 114, 0.2);
            color: var(--accent-orange);
            border: 2px solid var(--accent-orange);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: center;
            width: 100%;
            margin-bottom: 0.75rem;
        }

        .btn-secondary:hover {
            background: var(--accent-orange);
            color: white;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: center;
            width: 100%;
            margin-bottom: 0.75rem;
        }

        .btn-danger:hover {
            background: #c0392b;
            transform: translateY(-1px);
        }

        .feature-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            color: var(--text-light);
        }

        .feature-item i {
            color: var(--accent-orange);
            width: 16px;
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

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .card-content {
                padding: 1.5rem;
            }

            .modal-content {
                margin: 0.5rem;
                padding: 1.5rem;
            }

            .page-title {
                font-size: 2rem;
            }
        }

        @media print {
            .navbar, .back-button, .modal, .btn-primary, .btn-secondary, .btn-danger {
                display: none !important;
            }
            
            .dashboard-container {
                margin-top: 0;
                padding: 1rem;
            }
            
            body {
                background: white !important;
                color: #333 !important;
            }
            
            .detail-card, .payment-summary, .service-item, .transaction-item, .notes-display {
                background: white !important;
                border: 1px solid #ddd !important;
                color: #333 !important;
            }
            
            .card-title, .detail-value, .service-name, .transaction-status, .summary-value {
                color: #333 !important;
            }
            
            .page-title, .page-subtitle {
                color: #333 !important;
                text-shadow: none !important;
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
                <a href="{{ route('bookings.manage') }}" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                    Back to Bookings
                </a>

                <h1 class="page-title">
                    <i class="fas fa-file-alt"></i> Booking Details
                </h1>
                
                <p class="page-subtitle">
                    Reference: {{ $booking->booking_reference }}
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

            <div class="content-grid">
                <!-- Main Content -->
                <div>
                    <!-- Booking Information -->
                    <div class="detail-card animate-fadeInUp">
                        <div class="card-header">
                            <h2 class="card-title">
                                <i class="fas fa-info-circle"></i>
                                Booking Information
                            </h2>
                        </div>
                        <div class="card-content">
                            <div class="detail-grid">
                                <div>
                                    <div class="detail-section">
                                        <div class="detail-label">Booking Reference</div>
                                        <div class="detail-value" style="font-size: 1.25rem; color: var(--accent-orange);">
                                            {{ $booking->booking_reference }}
                                        </div>
                                    </div>
                                    
                                    <div class="detail-section">
                                        <div class="detail-label">Package</div>
                                        <div class="detail-value">{{ $booking->package->name }}</div>
                                        <div class="detail-value secondary">{{ $booking->package->description }}</div>
                                        <div class="detail-value secondary" style="color: var(--accent-orange); font-weight: 600;">{{ $booking->package->parkStaff->park_name }}</div>
                                    </div>
                                    
                                    <div class="detail-section">
                                        <div class="detail-label">Booking Date</div>
                                        <div class="detail-value">{{ $booking->formatted_booking_date }}</div>
                                        @if($booking->formatted_preferred_time)
                                        <div class="detail-value secondary">Preferred time: {{ $booking->formatted_preferred_time }}</div>
                                        @endif
                                    </div>
                                    
                                    <div class="detail-section">
                                        <div class="detail-label">Participants</div>
                                        <div class="detail-value">{{ $booking->number_of_participants }} {{ Str::plural('person', $booking->number_of_participants) }}</div>
                                    </div>
                                </div>
                                
                                <div>
                                    <div class="detail-section">
                                        <div class="detail-label">Status</div>
                                        <div>
                                            <span class="status-badge status-{{ $booking->status }}">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="detail-section">
                                        <div class="detail-label">Payment Status</div>
                                        <div>
                                            <span class="status-badge status-{{ $booking->payment_status }}">
                                                {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="detail-section">
                                        <div class="detail-label">Created</div>
                                        <div class="detail-value">{{ $booking->created_at->format('F j, Y g:i A') }}</div>
                                    </div>
                                    
                                    @if($booking->cancelled_at)
                                    <div class="detail-section">
                                        <div class="detail-label">Cancelled</div>
                                        <div class="detail-value">{{ $booking->cancelled_at->format('F j, Y g:i A') }}</div>
                                        @if($booking->cancellation_reason)
                                        <div class="detail-value secondary">Reason: {{ $booking->cancellation_reason }}</div>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            </div>
                            
                            @if($booking->special_requirements)
                            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(132, 169, 114, 0.2);">
                                <div class="detail-label">Special Requirements</div>
                                <div class="notes-display">{{ $booking->special_requirements }}</div>
                            </div>
                            @endif
                            
                            @if($booking->staff_notes)
                            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(132, 169, 114, 0.2);">
                                <div class="detail-label">Staff Notes</div>
                                <div class="notes-display">{{ $booking->staff_notes }}</div>
                                @if($booking->status_updated_at)
                                <div class="detail-value secondary" style="margin-top: 0.5rem;">Updated: {{ $booking->status_updated_at->format('F j, Y g:i A') }}</div>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Customer Information -->
                    <div class="detail-card animate-fadeInUp" style="animation-delay: 0.1s; margin-top: 2rem;">
                        <div class="card-header">
                            <h2 class="card-title">
                                <i class="fas fa-user"></i>
                                Customer Information
                            </h2>
                        </div>
                        <div class="card-content">
                            <div class="detail-grid">
                                <div>
                                    <div class="detail-section">
                                        <div class="detail-label">Name</div>
                                        <div class="detail-value">{{ $booking->contact_name }}</div>
                                    </div>
                                    
                                    <div class="detail-section">
                                        <div class="detail-label">Email</div>
                                        <div class="detail-value">{{ $booking->contact_email }}</div>
                                    </div>
                                </div>
                                
                                <div>
                                    <div class="detail-section">
                                        <div class="detail-label">Phone</div>
                                        <div class="detail-value">{{ $booking->contact_phone }}</div>
                                    </div>
                                    
                                    @if($booking->contact_address)
                                    <div class="detail-section">
                                        <div class="detail-label">Address</div>
                                        <div class="detail-value">{{ $booking->contact_address }}</div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Services -->
                    @if($booking->additional_services && count($booking->additional_services) > 0)
                    <div class="detail-card animate-fadeInUp" style="animation-delay: 0.2s; margin-top: 2rem;">
                        <div class="card-header">
                            <h2 class="card-title">
                                <i class="fas fa-plus-circle"></i>
                                Additional Services
                            </h2>
                        </div>
                        <div class="card-content">
                            <div class="services-list">
                                @foreach($booking->additional_services as $service)
                                <div class="service-item">
                                    <span class="service-name">{{ $service['name'] }}</span>
                                    <span class="service-price">Rs. {{ number_format($service['price'], 2) }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Payment History -->
                    @if($booking->paymentTransactions->count() > 0)
                    <div class="detail-card animate-fadeInUp" style="animation-delay: 0.3s; margin-top: 2rem;">
                        <div class="card-header">
                            <h2 class="card-title">
                                <i class="fas fa-credit-card"></i>
                                Payment History
                            </h2>
                        </div>
                        <div class="card-content">
                            @foreach($booking->paymentTransactions as $transaction)
                            <div class="transaction-item">
                                <div class="transaction-header">
                                    <div>
                                        <div class="transaction-status">{{ ucfirst($transaction->status) }}</div>
                                        <div class="transaction-date">
                                            {{ $transaction->processed_at ? $transaction->processed_at->format('F j, Y g:i A') : 'Processing...' }}
                                        </div>
                                    </div>
                                    <div class="transaction-amount">Rs. {{ number_format($transaction->amount, 2) }}</div>
                                </div>
                                
                                @if($transaction->stripe_payment_intent_id)
                                <div class="transaction-id">Payment Intent: {{ $transaction->stripe_payment_intent_id }}</div>
                                @endif
                                
                                @if($transaction->failure_reason)
                                <div style="color: #e74c3c; font-size: 0.875rem; margin-top: 0.5rem;">
                                    {{ $transaction->failure_reason }}
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div>
                    <!-- Payment Summary -->
                    <div class="detail-card animate-fadeInUp" style="animation-delay: 0.4s;">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-calculator"></i>
                                Payment Summary
                            </h3>
                        </div>
                        <div class="card-content">
                            <div class="payment-summary">
                                <div class="summary-row">
                                    <span class="summary-label">Base Price ({{ $booking->number_of_participants }} × Rs. {{ number_format($booking->base_price / $booking->number_of_participants, 2) }}):</span>
                                    <span class="summary-value">Rs. {{ number_format($booking->base_price, 2) }}</span>
                                </div>
                                
                                @if($booking->additional_services_cost > 0)
                                <div class="summary-row">
                                    <span class="summary-label">Additional Services:</span>
                                    <span class="summary-value">Rs. {{ number_format($booking->additional_services_cost, 2) }}</span>
                                </div>
                                @endif
                                
                                <div class="summary-row">
                                    <span class="summary-label">Tax (10%):</span>
                                    <span class="summary-value">Rs. {{ number_format($booking->tax_amount, 2) }}</span>
                                </div>
                                
                                <div class="summary-row total">
                                    <span class="summary-label">Total Amount:</span>
                                    <span class="summary-value highlight">Rs. {{ number_format($booking->total_amount, 2) }}</span>
                                </div>
                            </div>
                            
                            @if($booking->payment_reference)
                            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(132, 169, 114, 0.2);">
                                <div class="detail-label">Payment Reference:</div>
                                <div class="transaction-id" style="margin-top: 0.25rem;">{{ $booking->payment_reference }}</div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="detail-card animate-fadeInUp" style="animation-delay: 0.5s; margin-top: 2rem;">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-cogs"></i>
                                Actions
                            </h3>
                        </div>
                        <div class="card-content">
                            @hasrole('customer')
                                @if($booking->can_be_cancelled)
                                <button onclick="confirmCancellation('{{ $booking->id }}', '{{ $booking->booking_reference }}')"
                                        class="btn-danger">
                                    <i class="fas fa-times"></i>
                                    Cancel Booking
                                </button>
                                @endif
                                
                                @if($booking->payment_status === 'paid')
                                <button onclick="window.print()" class="btn-secondary">
                                    <i class="fas fa-print"></i>
                                    Print Receipt
                                </button>
                                @endif
                            @endhasrole
                            
                            @hasrole('park_staff')
                            <button onclick="openStatusModal('{{ $booking->id }}', '{{ $booking->status }}', '{{ $booking->staff_notes ?? '' }}')"
                                    class="btn-primary">
                                <i class="fas fa-edit"></i>
                                Update Status
                            </button>
                            @endhasrole
                        </div>
                    </div>

                    <!-- Package Information -->
                    <div class="detail-card animate-fadeInUp" style="animation-delay: 0.6s; margin-top: 2rem;">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-map"></i>
                                Package Details
                            </h3>
                        </div>
                        <div class="card-content">
                            <div class="detail-section">
                                <div class="detail-label">Duration</div>
                                <div class="detail-value">{{ $booking->package->duration_value }} {{ $booking->package->duration_type }}</div>
                            </div>
                            
                            <div class="detail-section">
                                <div class="detail-label">Difficulty</div>
                                <div class="detail-value">{{ ucfirst($booking->package->difficulty_level) }}</div>
                            </div>
                            
                            <div class="detail-section">
                                <div class="detail-label">Max Participants</div>
                                <div class="detail-value">{{ $booking->package->max_participants }} people</div>
                            </div>
                            
                            @if($booking->package->features)
                            <div class="detail-section">
                                <div class="detail-label">Features</div>
                                <ul class="feature-list">
                                    @foreach($booking->package->features as $feature)
                                    <li class="feature-item">
                                        <i class="fas fa-check"></i>
                                        {{ $feature }}
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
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

        // Smooth animation on page load
        window.addEventListener('load', function() {
            const cards = document.querySelectorAll('.detail-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(30px)';
                    card.style.transition = 'all 0.6s ease-out';
                    
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 100);
            });
        });

        console.log('Booking details loaded successfully!');
    </script>
</body>
</html>