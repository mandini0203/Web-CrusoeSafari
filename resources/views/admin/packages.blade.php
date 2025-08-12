<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package Overview - Crusoe Safari Admin</title>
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

        .content-card {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            border: 1px solid rgba(132, 169, 114, 0.2);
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

        .card-content {
            padding: 2rem;
        }

        .filters-section {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(132, 169, 114, 0.2);
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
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

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-orange) 0%, #6d8a5e 100%);
            color: var(--light-cream);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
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

        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .package-card {
            background: rgba(18, 51, 50, 0.7);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(132, 169, 114, 0.2);
            transition: all 0.3s ease;
        }

        .package-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        .package-header {
            background: linear-gradient(135deg, var(--accent-orange), #6d8a5e);
            padding: 1.5rem;
            color: white;
        }

        .package-name {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .package-park {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .package-content {
            padding: 1.5rem;
        }

        .package-description {
            color: var(--text-light);
            opacity: 0.9;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .package-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
        }

        .meta-item i {
            color: var(--accent-orange);
            width: 16px;
        }

        .package-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent-orange);
            text-align: center;
            margin-bottom: 1rem;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-active {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .status-inactive {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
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

            .packages-grid {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .package-meta {
                grid-template-columns: 1fr;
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
            <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('admin.users') }}" class="nav-link">Users</a>
            <a href="{{ route('admin.packages') }}" class="nav-link active">Packages</a>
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
        <!-- Page Header -->
        <div class="dashboard-header">
            <h1 class="welcome-title">
                <i class="fas fa-box"></i> Package Overview
            </h1>
            <p class="welcome-subtitle">View all safari packages across different parks (Read-only)</p>
        </div>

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

        <!-- Filters -->
        <div class="filters-section">
            <form method="GET" action="{{ route('admin.packages') }}">
                <div class="filter-grid">
                    <div class="form-group">
                        <label>Search Packages</label>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Search by package name or description..."
                               class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label>Park/Staff</label>
                        <select name="park_staff" class="form-control">
                            <option value="">All Parks</option>
                            @foreach($parkStaff as $staff)
                            <option value="{{ $staff->user_id }}" {{ request('park_staff') == $staff->user_id ? 'selected' : '' }}>
                                {{ $staff->park_name }} ({{ $staff->user->name }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-search"></i>
                        Filter Packages
                    </button>
                    <a href="{{ route('admin.packages') }}" class="btn-secondary">
                        <i class="fas fa-times"></i>
                        Clear Filters
                    </a>
                </div>
            </form>
        </div>

        <!-- Packages Grid -->
        @if($packages->count() > 0)
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-box"></i>
                        Safari Packages ({{ $packages->total() }} total)
                    </h3>
                </div>
                <div class="card-content">
                    <div class="packages-grid">
                        @foreach($packages as $package)
                        <div class="package-card">
                            <div class="package-header">
                                <h4 class="package-name">{{ $package->name }}</h4>
                                <div class="package-park">{{ $package->parkStaff->park_name ?? 'Unknown Park' }}</div>
                            </div>
                            
                            <div class="package-content">
                                <div class="package-price">Rs. {{ number_format($package->price, 2) }}</div>
                                
                                <p class="package-description">{{ Str::limit($package->description, 120) }}</p>
                                
                                <div class="package-meta">
                                    <div class="meta-item">
                                        <i class="fas fa-clock"></i>
                                        <span>{{ $package->duration_value }} {{ $package->duration_type }}</span>
                                    </div>
                                    
                                    <div class="meta-item">
                                        <i class="fas fa-users"></i>
                                        <span>Max {{ $package->max_participants }}</span>
                                    </div>
                                    
                                    <div class="meta-item">
                                        <i class="fas fa-signal"></i>
                                        <span>{{ ucfirst($package->difficulty_level) }}</span>
                                    </div>
                                    
                                    <div class="meta-item">
                                        <i class="fas fa-calendar"></i>
                                        <span>{{ $package->created_at->format('M Y') }}</span>
                                    </div>
                                </div>
                                
                                @if($package->features)
                                <div style="margin-bottom: 1rem;">
                                    <div style="font-weight: 600; color: var(--light-cream); margin-bottom: 0.5rem; font-size: 0.875rem;">Features:</div>
                                    <div style="display: flex; flex-wrap: wrap; gap: 0.25rem;">
                                        @foreach(array_slice($package->features, 0, 3) as $feature)
                                        <span style="background: rgba(132, 169, 114, 0.2); color: var(--accent-orange); padding: 0.25rem 0.5rem; border-radius: 8px; font-size: 0.75rem;">
                                            {{ $feature }}
                                        </span>
                                        @endforeach
                                        @if(count($package->features) > 3)
                                        <span style="background: rgba(132, 169, 114, 0.2); color: var(--accent-orange); padding: 0.25rem 0.5rem; border-radius: 8px; font-size: 0.75rem;">
                                            +{{ count($package->features) - 3 }} more
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                @endif
                                
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span class="status-badge status-{{ $package->is_active ? 'active' : 'inactive' }}">
                                        {{ $package->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                    
                                    <div style="font-size: 0.75rem; opacity: 0.7;">
                                        Staff: {{ $package->parkStaff->user->name ?? 'Unknown' }}
                                    </div>
                                </div>
                                
                                @if($package->start_time && $package->end_time)
                                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(132, 169, 114, 0.2);">
                                    <div class="meta-item">
                                        <i class="fas fa-clock"></i>
                                        <span>
                                            {{ \Carbon\Carbon::parse($package->start_time)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($package->end_time)->format('H:i') }}
                                        </span>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div style="margin-top: 2rem; display: flex; justify-content: center;">
                        {{ $packages->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h3 class="empty-title">No Packages Found</h3>
                <p class="empty-text">
                    @if(request()->has('search') || request()->has('park_staff') || request()->has('status'))
                        No packages match your current filters. Try adjusting your search criteria.
                    @else
                        No safari packages have been created yet. Park staff can create packages from their dashboard.
                    @endif
                </p>
                @if(request()->has('search') || request()->has('park_staff') || request()->has('status'))
                <a href="{{ route('admin.packages') }}" class="btn-primary">
                    <i class="fas fa-eye"></i>
                    View All Packages
                </a>
                @endif
            </div>
        @endif
    </div>

    <script>
        // Add entrance animation
        document.addEventListener('DOMContentLoaded', function() {
            const packageCards = document.querySelectorAll('.package-card');
            packageCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.6s ease-out';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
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

        console.log('Package overview loaded successfully!');
    </script>
</body>
</html>