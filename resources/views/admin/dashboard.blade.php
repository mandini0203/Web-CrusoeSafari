<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Crusoe Safari</title>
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

        .admin-info {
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
            content: 'PRIORITY';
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid rgba(132, 169, 114, 0.2);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--accent-orange);
            display: block;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .recent-activity {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            padding: 2rem;
            border: 1px solid rgba(132, 169, 114, 0.2);
            margin-top: 2rem;
        }

        .activity-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid rgba(132, 169, 114, 0.1);
        }

        .activity-item:last-child {
            border-bottom: none;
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

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-shield-alt"></i> Crusoe Safari Admin
        </div>
        <div class="navbar-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-link active">Dashboard</a>
            <a href="{{ route('admin.users') }}" class="nav-link">Users</a>
            <a href="{{ route('admin.packages') }}" class="nav-link">Packages</a>
            <a href="{{ route('admin.bookings') }}" class="nav-link">Bookings</a>
            <a href="{{ route('admin.gallery') }}" class="nav-link">Gallery</a>
            <div class="user-info">
                <i class="fas fa-user-shield"></i> {{ Auth::user()->name }}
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
                <i class="fas fa-tachometer-alt"></i> Admin Dashboard
            </h1>
            <p class="welcome-subtitle">System Administration & Management</p>
            
            <div class="admin-info">
                <div class="stat-badge">
                    <i class="fas fa-envelope"></i> {{ Auth::user()->email }}
                </div>
                <div class="stat-badge">
                    <i class="fas fa-calendar"></i> {{ now()->format('M d, Y') }}
                </div>
                <div class="stat-badge">
                    <i class="fas fa-clock"></i> {{ now()->format('H:i A') }}
                </div>
            </div>
        </div>

        <!-- Statistics Overview -->
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-number">{{ $stats['total_users'] }}</span>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $stats['customers'] }}</span>
                <div class="stat-label">Customers</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $stats['park_staff'] }}</span>
                <div class="stat-label">Park Staff</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $stats['packages'] }}</span>
                <div class="stat-label">Packages</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $stats['bookings'] }}</span>
                <div class="stat-label">Total Bookings</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $stats['pending_bookings'] }}</span>
                <div class="stat-label">Pending Bookings</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $stats['gallery_images'] }}</span>
                <div class="stat-label">Gallery Images</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">Rs. {{ number_format($stats['total_revenue'], 0) }}</span>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="grid-responsive">
            <!-- User Management Card - Featured -->
            <div class="dashboard-card featured">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="card-title">User Management</h3>
                <p class="card-content">Manage customers, park staff, create new staff accounts, and view user details across the platform.</p>
                <a href="{{ route('admin.users') }}" class="btn-primary">
                    <i class="fas fa-users-cog"></i> Manage Users
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-box"></i>
                </div>
                <h3 class="card-title">Package Overview</h3>
                <p class="card-content">View all safari packages across different parks. Monitor package performance and availability.</p>
                <a href="{{ route('admin.packages') }}" class="btn-primary">
                    <i class="fas fa-eye"></i> View Packages
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3 class="card-title">Booking Management</h3>
                <p class="card-content">Monitor all customer bookings, track payment status, and oversee booking operations.</p>
                <a href="{{ route('admin.bookings') }}" class="btn-primary">
                    <i class="fas fa-list"></i> View Bookings
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-images"></i>
                </div>
                <h3 class="card-title">Gallery Management</h3>
                <p class="card-content">Upload and manage gallery images, organize photos by category, and feature the best shots.</p>
                <a href="{{ route('admin.gallery') }}" class="btn-primary">
                    <i class="fas fa-camera"></i> Manage Gallery
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h3 class="card-title">Create Park Staff</h3>
                <p class="card-content">Add new park staff members to the system and manage their access permissions.</p>
                <a href="{{ route('admin.create-park-staff') }}" class="btn-primary">
                    <i class="fas fa-plus"></i> Add Staff
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h3 class="card-title">Analytics & Reports</h3>
                <p class="card-content">View detailed analytics about bookings, revenue, user activity, and system performance.</p>
                <a href="#" class="btn-primary">
                    <i class="fas fa-chart-line"></i> View Analytics
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="recent-activity">
            <h3 class="card-title">Recent Activity</h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <!-- Recent Bookings -->
                <div>
                    <h4 style="color: var(--accent-orange); margin-bottom: 1rem; font-weight: 600;">Latest Bookings</h4>
                    @forelse($recentBookings as $booking)
                    <div class="activity-item">
                        <div>
                            <div style="font-weight: 600; color: var(--light-cream);">{{ $booking->booking_reference }}</div>
                            <div style="font-size: 0.875rem; opacity: 0.8;">{{ $booking->contact_name }} - {{ $booking->package->name }}</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="color: var(--accent-orange); font-weight: 600;">{{ $booking->formatted_total }}</div>
                            <div style="font-size: 0.875rem; opacity: 0.8;">{{ $booking->created_at->format('M j, Y') }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="activity-item">
                        <div style="text-align: center; width: 100%; opacity: 0.7;">No recent bookings</div>
                    </div>
                    @endforelse
                </div>

                <!-- Recent Users -->
                <div>
                    <h4 style="color: var(--accent-orange); margin-bottom: 1rem; font-weight: 600;">New Users</h4>
                    @forelse($recentUsers as $user)
                    <div class="activity-item">
                        <div>
                            <div style="font-weight: 600; color: var(--light-cream);">{{ $user->name }}</div>
                            <div style="font-size: 0.875rem; opacity: 0.8;">
                                {{ $user->getRoleNames()->first() ?? 'No Role' }} - {{ $user->email }}
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 0.875rem; opacity: 0.8;">{{ $user->created_at->format('M j, Y') }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="activity-item">
                        <div style="text-align: center; width: 100%; opacity: 0.7;">No recent users</div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Add entrance animation to cards
            const cards = document.querySelectorAll('.dashboard-card, .stat-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.6s ease-out';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Add click feedback to dashboard cards
            const dashboardCards = document.querySelectorAll('.dashboard-card');
            dashboardCards.forEach(card => {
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
                const timeElement = document.querySelector('.admin-info .stat-badge:last-child');
                if (timeElement) {
                    const now = new Date();
                    timeElement.innerHTML = `<i class="fas fa-clock"></i> ${now.toLocaleTimeString('en-US', {hour: '2-digit', minute: '2-digit'})}`;
                }
            }, 60000); // Update every minute
        });

        // Add some console information for debugging
        console.log('Admin Dashboard loaded for:', '{{ Auth::user()->name }}');
        console.log('Total system users:', {{ $stats['total_users'] }});
        console.log('Total revenue:', 'Rs. {{ number_format($stats['total_revenue'], 2) }}');
    </script>
</body>
</html>