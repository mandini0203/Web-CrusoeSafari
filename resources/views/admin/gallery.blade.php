<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Management - Crusoe Safari Admin</title>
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

        .card-title i {
            color: var(--accent-orange);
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

        .btn-success {
            background: #27ae60;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            background: #229954;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .gallery-item {
            background: rgba(18, 51, 50, 0.7);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(132, 169, 114, 0.2);
            transition: all 0.3s ease;
            position: relative;
        }

        .gallery-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        .gallery-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .gallery-content {
            padding: 1rem;
        }

        .gallery-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 0.5rem;
        }

        .gallery-description {
            color: var(--text-light);
            opacity: 0.8;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            line-height: 1.4;
        }

        .gallery-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .category-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .category-wildlife {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .category-safari {
            background: rgba(249, 115, 22, 0.2);
            color: #f97316;
            border: 1px solid rgba(249, 115, 22, 0.3);
        }

        .category-nature {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .category-park {
            background: rgba(168, 85, 247, 0.2);
            color: #a855f7;
            border: 1px solid rgba(168, 85, 247, 0.3);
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

        .featured-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background: var(--accent-orange);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .gallery-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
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

            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .gallery-actions {
                justify-content: center;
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
            <a href="{{ route('admin.bookings') }}" class="nav-link">Bookings</a>
            <a href="{{ route('admin.gallery') }}" class="nav-link active">Gallery</a>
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
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 class="welcome-title">
                        <i class="fas fa-images"></i> Gallery Management
                    </h1>
                    <p class="welcome-subtitle">Manage photos and images for the public gallery</p>
                </div>
                <a href="{{ route('admin.gallery.create') }}" class="btn-primary">
                    <i class="fas fa-plus"></i> Upload New Image
                </a>
            </div>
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
            <form method="GET" action="{{ route('admin.gallery') }}">
                <div class="filter-grid">
                    <div class="form-group">
                        <label>Search Images</label>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Search by title or description..."
                               class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" class="form-control">
                            <option value="">All Categories</option>
                            @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>
                                {{ $label }}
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
                        Filter Images
                    </button>
                    <a href="{{ route('admin.gallery') }}" class="btn-secondary">
                        <i class="fas fa-times"></i>
                        Clear Filters
                    </a>
                </div>
            </form>
        </div>

        <!-- Gallery Grid -->
        @if($images->count() > 0)
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-image"></i>
                        Gallery Images ({{ $images->total() }} total)
                    </h3>
                </div>
                <div class="card-content">
                    <div class="gallery-grid">
                        @foreach($images as $image)
                        <div class="gallery-item">
                            @if($image->is_featured)
                            <div class="featured-badge">Featured</div>
                            @endif
                            
                            <img src="{{ $image->image_url }}" alt="{{ $image->title }}" class="gallery-image">
                            
                            <div class="gallery-content">
                                <h4 class="gallery-title">{{ $image->title }}</h4>
                                
                                @if($image->description)
                                <p class="gallery-description">{{ Str::limit($image->description, 80) }}</p>
                                @endif
                                
                                <div class="gallery-meta">
                                    <span class="category-badge category-{{ $image->category }}">
                                        {{ $categories[$image->category] ?? $image->category }}
                                    </span>
                                    <span class="status-badge status-{{ $image->is_active ? 'active' : 'inactive' }}">
                                        {{ $image->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                                
                                <div style="font-size: 0.75rem; opacity: 0.7; margin-bottom: 1rem;">
                                    Uploaded: {{ $image->created_at->format('M j, Y') }} by {{ $image->uploadedBy->name }}
                                </div>
                                
                                <div class="gallery-actions">
                                    <a href="{{ route('admin.gallery.edit', $image) }}" class="btn-secondary" style="font-size: 0.75rem; padding: 0.375rem 0.75rem;">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    
                                    <form method="POST" action="{{ route('admin.gallery.toggle-status', $image) }}" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-{{ $image->is_active ? 'secondary' : 'success' }}" 
                                                style="font-size: 0.75rem; padding: 0.375rem 0.75rem;">
                                            <i class="fas fa-{{ $image->is_active ? 'eye-slash' : 'eye' }}"></i>
                                            {{ $image->is_active ? 'Hide' : 'Show' }}
                                        </button>
                                    </form>
                                    
                                    <form method="POST" action="{{ route('admin.gallery.toggle-featured', $image) }}" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-{{ $image->is_featured ? 'secondary' : 'primary' }}" 
                                                style="font-size: 0.75rem; padding: 0.375rem 0.75rem;">
                                            <i class="fas fa-star"></i>
                                            {{ $image->is_featured ? 'Unfeature' : 'Feature' }}
                                        </button>
                                    </form>
                                    
                                    <form method="POST" action="{{ route('admin.gallery.destroy', $image) }}" 
                                          style="display: inline;" 
                                          onsubmit="return confirm('Are you sure you want to delete this image?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger" style="font-size: 0.75rem; padding: 0.375rem 0.75rem;">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div style="margin-top: 2rem; display: flex; justify-content: center;">
                        {{ $images->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-images"></i>
                </div>
                <h3 class="empty-title">No Images Found</h3>
                <p class="empty-text">
                    @if(request()->has('search') || request()->has('category') || request()->has('status'))
                        No images match your current filters. Try adjusting your search criteria.
                    @else
                        No images have been uploaded to the gallery yet. Start by uploading your first image!
                    @endif
                </p>
                <a href="{{ route('admin.gallery.create') }}" class="btn-primary">
                    <i class="fas fa-plus"></i>
                    Upload First Image
                </a>
            </div>
        @endif
    </div>

    <script>
        // Add entrance animation
        document.addEventListener('DOMContentLoaded', function() {
            const galleryItems = document.querySelectorAll('.gallery-item');
            galleryItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                item.style.transition = 'all 0.6s ease-out';
                
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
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

        console.log('Gallery management loaded successfully!');
    </script>
</body>
</html>