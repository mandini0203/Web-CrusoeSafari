<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Crusoe Safari</title>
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
        :root {
            --primary-green: #123332;
            --dark-green: #12271c;
            --accent-orange: #84a972;
            --light-cream: #f0f5f0;
            --text-light: #E8E6E3;
        }
        
        body {
            font-family: "Quattrocento", serif;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            min-height: 100vh;
            color: var(--text-light);
        }

        .dashboard-container {
            min-height: 100vh;
            padding: 2rem;
        }

        .dashboard-header {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(132, 169, 114, 0.2);
        }

        .welcome-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 0.5rem;
        }

        .welcome-subtitle {
            color: var(--accent-orange);
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .park-info {
            background: rgba(132, 169, 114, 0.2);
            padding: 1rem;
            border-radius: 10px;
            margin-top: 1rem;
        }

        .dashboard-card {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            padding: 2rem;
            border: 1px solid rgba(132, 169, 114, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(132, 169, 114, 0.3);
        }

        .dashboard-card.featured {
            border: 2px solid var(--accent-orange);
        }

        .dashboard-card.featured::before {
            content: 'NEW';
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--accent-orange);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 1rem;
        }

        .card-content {
            color: var(--text-light);
            opacity: 0.9;
            margin-bottom: 1.5rem;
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
            display: inline-block;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(132, 169, 114, 0.4);
        }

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
            position: relative;
        }

        .nav-link:hover {
            color: var(--accent-orange);
        }

        .nav-link.active {
            color: var(--accent-orange);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--accent-orange);
            border-radius: 1px;
        }

        .user-info {
            background: rgba(132, 169, 114, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .stat-badge {
            background: linear-gradient(135deg, var(--accent-orange) 0%, #6d8a5e 100%);
            color: var(--light-cream);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-right: 1rem;
            margin-bottom: 0.5rem;
        }

        .card-icon {
            font-size: 2rem;
            color: var(--accent-orange);
            margin-bottom: 1rem;
            display: block;
        }

        .grid-responsive {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }

            .navbar-nav {
                flex-wrap: wrap;
                justify-content: center;
            }

            .dashboard-container {
                padding: 1rem;
            }

            .dashboard-header {
                padding: 1.5rem;
            }

            .welcome-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-tree"></i> Crusoe Safari Staff
        </div>
        <div class="navbar-nav">
            <a href="{{ route('staff.dashboard') }}" class="nav-link active">Dashboard</a>
            <a href="#" class="nav-link">Tours</a>
            <a href="{{ route('packages.index') }}" class="nav-link">Packages</a>
            <a href="#" class="nav-link">Bookings</a>
            <a href="#" class="nav-link">Wildlife</a>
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

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <!-- Welcome Header -->
        <div class="dashboard-header">
            <h1 class="welcome-title">
                <i class="fas fa-user-tie"></i> Staff Dashboard
            </h1>
            <p class="welcome-subtitle">Managing {{ $staff->park_name }}</p>
            
            <div class="park-info">
                <div class="stat-badge">
                    <i class="fas fa-phone"></i> {{ $staff->contact_number }}
                </div>
                <div class="stat-badge">
                    <i class="fas fa-envelope"></i> {{ $user->email }}
                </div>
                <div class="stat-badge">
                    <i class="fas fa-calendar"></i> {{ now()->format('M d, Y') }}
                </div>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="grid-responsive">
            <!-- Safari Packages Card - Featured -->
            <div class="dashboard-card featured">
                <div class="card-icon">
                    <i class="fas fa-box"></i>
                </div>
                <h3 class="card-title">Safari Packages</h3>
                <p class="card-content">Create and manage safari tour packages for your park visitors. Set pricing, duration, features and more.</p>
                <a href="{{ route('packages.index') }}" class="btn-primary">
                    <i class="fas fa-cog"></i> Manage Packages
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="card-title">Visitors</h3>
                <p class="card-content">Monitor visitor flow, check-ins, and visitor safety protocols throughout the park.</p>
                <a href="#" class="btn-primary">
                    <i class="fas fa-eye"></i> Visitor Management
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-route"></i>
                </div>
                <h3 class="card-title">Safari Tours</h3>
                <p class="card-content">Schedule and manage safari tours, assign guides, and track tour activities.</p>
                <a href="#" class="btn-primary">
                    <i class="fas fa-compass"></i> Tour Management
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3 class="card-title">Bookings</h3>
                <p class="card-content">View and manage customer bookings, confirm reservations, and handle cancellations.</p>
                <a href="#" class="btn-primary">
                    <i class="fas fa-list"></i> View Bookings
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-tools"></i>
                </div>
                <h3 class="card-title">Park Maintenance</h3>
                <p class="card-content">Schedule and track maintenance activities for park facilities and equipment.</p>
                <a href="#" class="btn-primary">
                    <i class="fas fa-wrench"></i> Maintenance Log
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="card-title">Safety & Security</h3>
                <p class="card-content">Monitor safety protocols and security measures throughout the park premises.</p>
                <a href="#" class="btn-primary">
                    <i class="fas fa-shield"></i> Safety Dashboard
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <h3 class="card-title">Photo Gallery</h3>
                <p class="card-content">Manage and upload photos from safari tours and wildlife sightings for marketing.</p>
                <a href="#" class="btn-primary">
                    <i class="fas fa-images"></i> Manage Photos
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-paw"></i>
                </div>
                <h3 class="card-title">Wildlife Tracking</h3>
                <p class="card-content">Log wildlife sightings, track animal behavior, and maintain wildlife records.</p>
                <a href="#" class="btn-primary">
                    <i class="fas fa-binoculars"></i> Wildlife Log
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h3 class="card-title">Reports & Analytics</h3>
                <p class="card-content">Generate reports on visitor statistics, revenue, bookings, and park performance.</p>
                <a href="#" class="btn-primary">
                    <i class="fas fa-chart-line"></i> View Reports
                </a>
            </div>
        </div>
    </div>

    <script>
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Add entrance animation to cards
            const cards = document.querySelectorAll('.dashboard-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.6s ease-out';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Add click feedback
            cards.forEach(card => {
                card.addEventListener('click', function(e) {
                    if (e.target.tagName !== 'A') {
                        const link = this.querySelector('.btn-primary');
                        if (link && link.href) {
                            window.location.href = link.href;
                        }
                    }
                });
            });

            // Update current time periodically
            setInterval(() => {
                const dateElement = document.querySelector('.stat-badge:last-child');
                if (dateElement) {
                    const now = new Date();
                    dateElement.innerHTML = `<i class="fas fa-calendar"></i> ${now.toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'})}`;
                }
            }, 60000); // Update every minute
        });

        // Add some console information for debugging
        console.log('Staff Dashboard loaded for:', '{{ $staff->park_name }}');
        console.log('Package management available at:', '{{ route("packages.index") }}');
    </script>
</body>
</html>