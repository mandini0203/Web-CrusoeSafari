<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Crusoe Safari</title>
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
            background: linear-gradient(110deg, rgba(21, 39, 30, 0.95), rgba(18, 39, 28, 0.9)), url('{{ asset("images/bg10.png") }}');
            background-size: cover;
            background-attachment: fixed;
            color: var(--text-light);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Customer Navigation */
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .gallery-container {
            padding: 2rem;
            margin-top: 80px;
        }

        .page-header {
            background: linear-gradient(135deg, rgba(48, 43, 44, 0.556), rgba(18, 39, 28, 0.9)), url('{{ asset("images/bg3.jpg") }}');
            background-size: cover;
            background-position: center;
            padding: 4rem 2rem;
            margin-bottom: 2rem;
            text-align: center;
            border-radius: 15px;
        }

        .page-title {
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
        }

        .page-subtitle {
            color: var(--accent-orange);
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 800px;
            margin: 0 auto;
        }

        .featured-section {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(132, 169, 114, 0.2);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title i {
            color: var(--accent-orange);
        }

        .featured-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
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

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .gallery-item {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid rgba(132, 169, 114, 0.2);
            transition: all 0.3s ease;
            position: relative;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            border-color: var(--accent-orange);
        }

        .gallery-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: all 0.3s ease;
        }

        .gallery-item:hover .gallery-image {
            transform: scale(1.05);
        }

        .gallery-content {
            padding: 1.5rem;
        }

        .gallery-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 0.5rem;
        }

        .gallery-description {
            color: var(--text-light);
            opacity: 0.9;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .gallery-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .featured-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--accent-orange);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .lightbox {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        }

        .lightbox.active {
            display: flex;
        }

        .lightbox-content {
            max-width: 90%;
            max-height: 90%;
            position: relative;
        }

        .lightbox-image {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .lightbox-close {
            position: absolute;
            top: -40px;
            right: 0;
            color: white;
            font-size: 2rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .lightbox-close:hover {
            color: var(--accent-orange);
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

        /* Footer */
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

        @media (max-width: 768px) {
            .gallery-container {
                padding: 1rem;
            }

            .page-title {
                font-size: 2.5rem;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .featured-grid {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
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
                        <li><a class="nav-link" href="{{ route('customer.safari.tours') }}">Tours</a></li>
                        <li><a class="nav-link active" href="{{ route('gallery.index') }}">Gallery</a></li>
                        <li><a class="nav-link" href="#about">About</a></li>
                    </ul>
                    
                    @auth
                    <!-- Profile Dropdown -->
                    <div class="user-profile">
                        <div class="profile-avatar" onclick="toggleProfileMenu()">
                            {{ strtoupper(substr(Auth::user()->customer->name ?? Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="btn-primary">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="gallery-container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title">
                    <i class="fas fa-camera"></i> Safari Gallery
                </h1>
                <p class="page-subtitle">
                    Explore the magnificent wildlife and breathtaking landscapes of Sri Lanka's forests through our curated photo gallery
                </p>
            </div>
        </div>

        <div class="container">
            <!-- Featured Images -->
            @if($featuredImages->count() > 0)
            <div class="featured-section">
                <h2 class="section-title">
                    <i class="fas fa-star"></i>
                    Featured Photos
                </h2>
                <div class="featured-grid">
                    @foreach($featuredImages as $image)
                    <div class="gallery-item" onclick="openLightbox('{{ $image->image_url }}', '{{ $image->title }}', '{{ $image->description }}')">
                        <div class="featured-badge">Featured</div>
                        <img src="{{ $image->image_url }}" alt="{{ $image->title }}" class="gallery-image">
                        <div class="gallery-content">
                            <h3 class="gallery-title">{{ $image->title }}</h3>
                            @if($image->description)
                            <p class="gallery-description">{{ Str::limit($image->description, 100) }}</p>
                            @endif
                            <div class="gallery-meta">
                                <span class="category-badge category-{{ $image->category }}">
                                    {{ $categories[$image->category] ?? $image->category }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Filters -->
            <div class="filters-section">
                <form method="GET" action="{{ route('gallery.index') }}">
                    <div class="filter-grid">
                        <div class="form-group">
                            <label>Search Photos</label>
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
                    </div>
                    
                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-search"></i>
                            Filter Photos
                        </button>
                        <a href="{{ route('gallery.index') }}" class="btn-secondary">
                            <i class="fas fa-times"></i>
                            Clear Filters
                        </a>
                    </div>
                </form>
            </div>

            <!-- Gallery Grid -->
            @if($images->count() > 0)
                <div class="gallery-grid">
                    @foreach($images as $image)
                    <div class="gallery-item" onclick="openLightbox('{{ $image->image_url }}', '{{ $image->title }}', '{{ $image->description }}')">
                        @if($image->is_featured)
                        <div class="featured-badge">Featured</div>
                        @endif
                        <img src="{{ $image->image_url }}" alt="{{ $image->title }}" class="gallery-image">
                        <div class="gallery-content">
                            <h3 class="gallery-title">{{ $image->title }}</h3>
                            @if($image->description)
                            <p class="gallery-description">{{ Str::limit($image->description, 120) }}</p>
                            @endif
                            <div class="gallery-meta">
                                <span class="category-badge category-{{ $image->category }}">
                                    {{ $categories[$image->category] ?? $image->category }}
                                </span>
                                <span style="font-size: 0.75rem; opacity: 0.7;">
                                    {{ $image->created_at->format('M Y') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div style="margin-top: 3rem; display: flex; justify-content: center;">
                    {{ $images->appends(request()->query())->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-camera"></i>
                    </div>
                    <h3 class="empty-title">No Photos Found</h3>
                    <p class="empty-text">
                        @if(request()->has('search') || request()->has('category'))
                            No photos match your current filters. Try adjusting your search criteria.
                        @else
                            Our photo gallery is being updated with amazing wildlife shots. Check back soon!
                        @endif
                    </p>
                    @if(request()->has('search') || request()->has('category'))
                    <a href="{{ route('gallery.index') }}" class="btn-primary">
                        <i class="fas fa-eye"></i>
                        View All Photos
                    </a>
                    @endif
                </div>
            @endif
        </div>
    </div>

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
                    <p><a href="{{ route('gallery.index') }}">Gallery</a></p>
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

    <!-- Lightbox -->
    <div class="lightbox" id="lightbox" onclick="closeLightbox()">
        <div class="lightbox-content" onclick="event.stopPropagation()">
            <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
            <img id="lightbox-image" class="lightbox-image" src="" alt="">
            <div style="background: rgba(0,0,0,0.8); color: white; padding: 1rem; margin-top: 1rem; border-radius: 8px;">
                <h3 id="lightbox-title" style="margin-bottom: 0.5rem;"></h3>
                <p id="lightbox-description"></p>
            </div>
        </div>
    </div>

    <script>
        // Lightbox functionality
        function openLightbox(imageUrl, title, description) {
            document.getElementById('lightbox-image').src = imageUrl;
            document.getElementById('lightbox-title').textContent = title;
            document.getElementById('lightbox-description').textContent = description || '';
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close lightbox with escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });

        // Profile dropdown functionality
        function toggleProfileMenu() {
            console.log('Profile menu toggle');
        }

        // Mobile menu toggle
        function toggleMobileMenu() {
            console.log('Mobile menu toggle');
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

        // Add entrance animations
        document.addEventListener('DOMContentLoaded', function() {
            const galleryItems = document.querySelectorAll('.gallery-item');
            galleryItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(30px)';
                item.style.transition = 'all 0.6s ease-out';
                
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        console.log('Safari Gallery loaded successfully!');
    </script>
</body>
</html>