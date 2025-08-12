<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crusoe Safari - Tours</title>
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
            font-weight: 400;
            font-style: normal;
            background: linear-gradient(110deg, rgba(21, 39, 30, 0.95), rgba(18, 39, 28, 0.9)), url('{{ asset("images/bg10.png") }}');
            background-size: cover;
            background-attachment: fixed;
            color: var(--text-light);
            line-height: 1.6;
            min-height: 100vh;
        }
        
        /* Navigation */
        .navbar {
            background: transparent;
            backdrop-filter: blur(20px) !important;
            border-bottom: 1px solid rgba(132, 169, 114, 0.2);
            padding: 0.5rem 0;
            transition: all 0.3s ease;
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

        /* Page Header */
        .page-header {
            padding: 150px 0 100px 0;
            text-align: center;
            background: linear-gradient(135deg, rgba(48, 43, 44, 0.556), rgba(18, 39, 28, 0.9)), url('{{ asset("images/bg3.jpg") }}');
            background-size: cover;
            background-position: center;
        }

        .page-title {
            font-size: 4rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 1rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
        }

        .page-subtitle {
            font-size: 1.3rem;
            color: var(--text-light);
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Park Selection */
        .forest-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .forest-card {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.4s ease;
            border: 2px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
            cursor: pointer;
            position: relative;
        }

        .forest-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border-color: var(--accent-orange);
        }

        .forest-card.selected {
            border-color: var(--accent-orange);
            box-shadow: 0 0 20px rgba(132, 169, 114, 0.5);
        }

        .forest-image {
            position: relative;
            overflow: hidden;
            height: 200px;
        }

        .forest-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .forest-card:hover .forest-image img {
            transform: scale(1.1);
        }

        .forest-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(18, 51, 50, 0.6), rgba(132, 169, 114, 0.4));
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .forest-card:hover .forest-overlay {
            opacity: 1;
        }

        .forest-content {
            padding: 2rem;
        }

        .forest-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 1rem;
        }

        .forest-location {
            color: var(--accent-orange);
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .forest-description {
            color: var(--text-light);
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .forest-features {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .feature-tag {
            background: rgba(132, 169, 114, 0.2);
            color: var(--accent-orange);
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid rgba(132, 169, 114, 0.3);
        }

        /* Package Section */
        .packages-section {
            display: none;
            margin-top: 4rem;
            padding: 3rem 0;
            border-top: 1px solid rgba(132, 169, 114, 0.3);
        }

        .packages-section.active {
            display: block;
            animation: fadeInUp 0.6s ease-out;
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

        .selected-forest-info {
            text-align: center;
            margin-bottom: 3rem;
        }

        .selected-forest-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 1rem;
        }

        .selected-forest-description {
            font-size: 1.1rem;
            color: var(--text-light);
            opacity: 0.9;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.7;
        }

        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .package-card {
            background: rgba(18, 51, 50, 0.95);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.4s ease;
            border: 1px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
            position: relative;
        }

        .package-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            border-color: var(--accent-orange);
        }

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

        /* Back Button */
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

        /* No Parks Message */
        .no-parks-message {
            background: rgba(18, 51, 50, 0.95);
            border-radius: 20px;
            padding: 4rem;
            text-align: center;
            border: 1px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
        }

        .no-parks-icon {
            font-size: 4rem;
            color: var(--accent-orange);
            margin-bottom: 2rem;
            opacity: 0.7;
        }

        .no-parks-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 1rem;
        }

        .no-parks-text {
            color: var(--text-light);
            opacity: 0.8;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        /* Loading Animation */
        .loading {
            text-align: center;
            padding: 2rem;
            color: var(--accent-orange);
        }

        .loading i {
            font-size: 2rem;
            animation: spin 1s linear infinite;
        }

        
        .footer-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 1.5rem;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: var(--text-light);
            opacity: 0.8;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer-links a:hover {
            color: var(--accent-orange);
            opacity: 1;
            transform: translateX(5px);
        }

        .footer-social-link {
            width: 40px;
            height: 40px;
            background: rgba(132, 169, 114, 0.2);
            border: 1px solid rgba(132, 169, 114, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-orange);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-social-link:hover {
            background: var(--accent-orange);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(132, 169, 114, 0.3);
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1rem;
            color: var(--text-light);
            opacity: 0.9;
        }

        .contact-item i {
            color: var(--accent-orange);
            width: 20px;
            margin-top: 2px;
        }

        .newsletter-input {
            flex: 1;
            padding: 0.75rem 1rem;
            background: rgba(245, 243, 240, 0.1);
            border: 2px solid rgba(132, 169, 114, 0.3);
            border-radius: 8px 0 0 8px;
            color: var(--text-light);
            outline: none;
            transition: border-color 0.3s ease;
        }

        .newsletter-input:focus {
            border-color: var(--accent-orange);
        }

        .newsletter-input::placeholder {
            color: rgba(232, 230, 227, 0.6);
        }

        .newsletter-btn {
            padding: 0.75rem 1.5rem;
            background: var(--accent-orange);
            color: white;
            border: none;
            border-radius: 0 8px 8px 0;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .newsletter-btn:hover {
            background: #6d8a5e;
            transform: translateY(-2px);
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar fixed top-0 w-full z-50">
        <div class="container mx-auto px-4">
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
                        <li><a class="nav-link active" href="#tours">Tours</a></li>
                        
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
                
                <!-- Mobile Navigation -->
                <div id="navbarNav" class="hidden absolute top-full left-0 w-full bg-primary-green lg:hidden">
                    <ul class="navbar-nav flex flex-col">
                        <li><a class="nav-link block px-4 py-3" href="{{ route('customer.dashboard') }}">Home</a></li>
                        <li><a class="nav-link block px-4 py-3" href="{{ route('bookings.manage') }}">Bookings</a></li>
                        <li><a class="nav-link active block px-4 py-3" href="#tours">Tours</a></li>
                        <li><a class="nav-link block px-4 py-3" href="{{ route('gallery.index') }}">Gallery</a></li>
                        <li><a class="nav-link block px-4 py-3" href="#about">About</a></li>
                        <li><a class="nav-link block px-4 py-3" href="{{ route('customer.profile.edit') }}">Profile</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container mx-auto px-4">
            <h1 class="page-title">Book your Safari
            </h1>
            <p class="page-subtitle">
                Welcome {{ $customer->name }}! Discover the magnificent wildlife of Sri Lanka's pristine forests. Choose your preferred destination and embark on an unforgettable safari adventure.
            </p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-16">
        <!-- Park Selection Section -->
        <div id="forestSelection">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4" style="color: var(--light-cream);">Choose Your Safari Destination</h2>
                <p class="text-lg opacity-90" style="color: var(--text-light);">
                    Select from our available safari parks managed by expert staff
                </p>
            </div>

            @if($availableParks->count() > 0)
                <div class="forest-grid">
                    @foreach($availableParks as $index => $parkUser)
                        <div class="forest-card" data-park-id="{{ $parkUser->id }}" data-park-name="{{ $parkUser->parkStaff->park_name }}">
                            
                            <div class="forest-content">
                                <h3 class="forest-title">{{ $parkUser->parkStaff->park_name }}</h3>
                                <div class="forest-location">
                                    <i class="fas fa-phone"></i>
                                    {{ $parkUser->parkStaff->contact_number }}
                                </div>
                                <p class="forest-description">
                                    Experience authentic wildlife adventures at {{ $parkUser->parkStaff->park_name }}. Our expert guides will take you through pristine forest areas where you can encounter diverse wildlife species in their natural habitat.
                                </p>
                                <div class="forest-features">
                                    <span class="feature-tag">Wildlife Viewing</span>
                                    <span class="feature-tag">Expert Guides</span>
                                    <span class="feature-tag">Photo Opportunities</span>
                                    <span class="feature-tag">Safe Tours</span>
                                </div>
                            </div>
                            
                        </div>
                    @endforeach
                </div>
            @else
                <!-- No Parks Available -->
                <div class="no-parks-message">
                    <div class="no-parks-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3 class="no-parks-title">No Parks Available</h3>
                    <p class="no-parks-text">
                        Currently, no safari parks are available for booking. Please check back later or contact our support team for assistance.
                    </p>
                </div>
            @endif
        </div>
    </div>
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


    <script>
       

        function showForestSelection() {
            document.getElementById('packagesSection').classList.remove('active');
            setTimeout(() => {
                document.getElementById('forestSelection').style.display = 'block';
                document.getElementById('packagesSection').style.display = 'none';
                
                // Scroll to park selection
                document.getElementById('forestSelection').scrollIntoView({ 
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 300);
        }

        

        // Profile dropdown functionality
        function toggleProfileMenu() {
            const dropdown = document.getElementById('profileDropdown');
            dropdown.classList.toggle('active');
        }

        document.querySelectorAll('.forest-card').forEach(card => {
            card.addEventListener('click', function() {
                const parkId = this.dataset.parkId;
                window.location.href = `/packages?park_id=${parkId}`;
            });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const profileDropdown = document.getElementById('profileDropdown');
            const profileAvatar = document.querySelector('.profile-avatar');
            
            if (!profileDropdown.contains(event.target) && !profileAvatar.contains(event.target)) {
                profileDropdown.classList.remove('active');
            }
        });

        // Mobile menu toggle
        function toggleMobileMenu() {
            const navbar = document.getElementById('navbarNav');
            navbar.classList.toggle('hidden');
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Enhanced park card selection with visual feedback
        document.querySelectorAll('.forest-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Add entrance animations
        window.addEventListener('load', function() {
            const forestCards = document.querySelectorAll('.forest-card');
            forestCards.forEach((card, index) => {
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

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (document.getElementById('packagesSection').classList.contains('active')) {
                    showForestSelection();
                }
            }
        });

        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(18, 39, 28, 0.98)';
            } else {
                navbar.style.background = 'rgba(18, 39, 28, 0.95)';
            }
        });

        // Welcome message with customer name
        console.log('Welcome to Safari Tours, {{ $customer->name }}!');
    </script>
</body>
</html>