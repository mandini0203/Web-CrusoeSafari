<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings Management - Crusoe Safari Admin</title>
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

        .main-container {
            padding: 2rem;
            min-height: calc(100vh - 80px);
        }

        .page-header {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(132, 169, 114, 0.2);
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: var(--accent-orange);
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .content-card {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            padding: 2rem;
            border: 1px solid rgba(132, 169, 114, 0.2);
            margin-bottom: 2rem;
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

        .filter-section {
            background: rgba(132, 169, 114, 0.1);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-label {
            color: var(--text-light);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-input, .form-select {
            background: rgba(18, 51, 50, 0.8);
            border: 1px solid rgba(132, 169, 114, 0.3);
            border-radius: 8px;
            padding: 0.75rem;
            color: var(--text-light);
            transition: all 0.3s ease;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 2px rgba(132, 169, 114, 0.2);
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-orange) 0%, #6d8a5e 100%);
            color: var(--light-cream);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(132, 169, 114, 0.4);
        }

        .btn-secondary {
            background: rgba(132, 169, 114, 0.2);
            color: var(--text-light);
            border: 1px solid rgba(132, 169, 114, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(132, 169, 114, 0.3);
        }

        .bookings-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .bookings-table th {
            background: rgba(132, 169, 114, 0.2);
            color: var(--text-light);
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid rgba(132, 169, 114, 0.3);
        }

        .bookings-table td {
            padding: 1rem;
            border-bottom: 1px solid rgba(132, 169, 114, 0.1);
            color: var(--text-light);
        }

        .bookings-table tr:hover {
            background: rgba(132, 169, 114, 0.1);
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
        }

        .status-confirmed {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
        }

        .status-cancelled {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
        }

        .status-completed {
            background: rgba(23, 162, 184, 0.2);
            color: #17a2b8;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-sm {
            padding: 0.5rem;
            font-size: 0.8rem;
            min-width: auto;
        }

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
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

            .main-container {
                padding: 1rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .bookings-table {
                font-size: 0.9rem;
            }

            .bookings-table th,
            .bookings-table td {
                padding: 0.5rem;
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
            <a href="{{ route('admin.packages') }}" class="nav-link">Packages</a>
            <a href="{{ route('admin.bookings') }}" class="nav-link active">Bookings</a>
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

    <!-- Main Content -->
    <div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-calendar-check"></i> Bookings Management
            </h1>
            <p class="page-subtitle">Monitor and manage all safari bookings</p>
        </div>

        <!-- Statistics Overview -->
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-number">{{ $bookings->count() }}</span>
                <div class="stat-label">Total Bookings</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $bookings->where('status', 'pending')->count() }}</span>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $bookings->where('status', 'confirmed')->count() }}</span>
                <div class="stat-label">Confirmed</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">Rs. {{ number_format($bookings->sum('total_amount'), 0) }}</span>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="content-card">
            <div class="filter-section">
                <form method="GET" action="{{ route('admin.bookings') }}">
                    <div class="filter-grid">
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Date From</label>
                            <input type="date" name="date_from" class="form-input" value="{{ request('date_from') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Date To</label>
                            <input type="date" name="date_to" class="form-input" value="{{ request('date_to') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-input" placeholder="Booking reference, name..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div style="margin-top: 1rem; display: flex; gap: 1rem;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Apply Filters
                        </button>
                        <a href="{{ route('admin.bookings') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    </div>
                </form>
            </div>

            <!-- Bookings Table -->
            <div style="overflow-x: auto;">
                <table class="bookings-table">
                    <thead>
                        <tr>
                            <th>Booking Reference</th>
                            <th>Customer</th>
                            <th>Package</th>
                            <th>Date</th>
                            <th>Guests</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td>
                                <strong>{{ $booking->booking_reference }}</strong>
                                <div style="font-size: 0.8rem; opacity: 0.8;">
                                    {{ $booking->created_at->format('M j, Y H:i') }}
                                </div>
                            </td>
                            <td>
                                <div>{{ $booking->contact_name }}</div>
                                <div style="font-size: 0.8rem; opacity: 0.8;">{{ $booking->contact_email }}</div>
                                <div style="font-size: 0.8rem; opacity: 0.8;">{{ $booking->contact_phone }}</div>
                            </td>
                            <td>
                                <strong>{{ $booking->package->name }}</strong>
                                <div style="font-size: 0.8rem; opacity: 0.8;">{{ $booking->package->park_name }}</div>
                            </td>
                            <td>
                                <div>{{ \Carbon\Carbon::parse($booking->booking_date)->format('M j, Y') }}</div>
                                <div style="font-size: 0.8rem; opacity: 0.8;">{{ $booking->time_slot }}</div>
                            </td>
                            <td>
                                <div>Adults: {{ $booking->adults }}</div>
                                <div>Children: {{ $booking->children }}</div>
                            </td>
                            <td>
                                <strong>Rs. {{ number_format($booking->total_amount, 2) }}</strong>
                            </td>
                            <td>
                                <span class="status-badge status-{{ $booking->status }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-primary btn-sm" onclick="viewBooking('{{ $booking->id }}')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if($booking->status === 'pending')
                                    <button class="btn btn-secondary btn-sm" onclick="updateStatus('{{ $booking->id }}', 'confirmed')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 2rem; opacity: 0.7;">
                                <i class="fas fa-calendar-times" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                                <div>No bookings found</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($bookings instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="pagination">
                {{ $bookings->links() }}
            </div>
            @endif
        </div>
    </div>

    <script>
        function viewBooking(bookingId) {
            // You can implement a modal or redirect to detailed view
            alert('View booking details for ID: ' + bookingId);
        }

        function updateStatus(bookingId, status) {
            if (confirm('Are you sure you want to update this booking status?')) {
                // You can implement AJAX call here
                alert('Update status to: ' + status + ' for booking: ' + bookingId);
            }
        }

        // Add entrance animation
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.stat-card, .content-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.6s ease-out';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>