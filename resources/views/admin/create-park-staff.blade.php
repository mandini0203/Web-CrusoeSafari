<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Park Staff - Crusoe Safari Admin</title>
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
                        'primary-green': '#12271c',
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
            --primary-green: #12271c;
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
            background: var(--primary-green);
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
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 1.5rem;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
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

        .form-input::placeholder {
            color: rgba(232, 230, 227, 0.5);
        }

        .error-message {
            color: #dc3545;
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }

        .success-message {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .info-section {
            background: rgba(132, 169, 114, 0.1);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border: 1px solid rgba(132, 169, 114, 0.2);
        }

        .info-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--accent-orange);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-list {
            list-style: none;
            padding: 0;
        }

        .info-list li {
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(132, 169, 114, 0.1);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-list li:last-child {
            border-bottom: none;
        }

        .info-list li i {
            color: var(--accent-orange);
            width: 1rem;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            opacity: 0.8;
        }

        .breadcrumb a {
            color: var(--accent-orange);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .password-strength {
            margin-top: 0.5rem;
            padding: 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
            display: none;
        }

        .strength-weak {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
        }

        .strength-medium {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
        }

        .strength-strong {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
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

            .page-header {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .form-grid {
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
            <a href="{{ route('admin.users') }}" class="nav-link active">Users</a>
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

    <!-- Main Content -->
    <div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <div>
                <div class="breadcrumb">
                    <a href="{{ route('admin.users') }}">
                        <i class="fas fa-users"></i> Users
                    </a>
                    <i class="fas fa-chevron-right"></i>
                    <span>Create Park Staff</span>
                </div>
                <h1 class="page-title">
                    <i class="fas fa-tree"></i> Register New Park
                </h1>
                <p class="page-subtitle">Add new park to the system with shared account credentials</p>
            </div>
            <div>
                <a href="{{ route('admin.users') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Users
                </a>
            </div>
        </div>

        <!-- Info Section -->
        <div class="info-section">
            <div class="info-title">
                <i class="fas fa-info-circle"></i>
                Park Account Information
            </div>
            <ul class="info-list">
                <li>
                    <i class="fas fa-check"></i>
                    Each park has one shared account that all park managers use to login
                </li>
                <li>
                    <i class="fas fa-check"></i>
                    Park managers can manage packages, bookings, and gallery for their park
                </li>
                <li>
                    <i class="fas fa-check"></i>
                    Multiple staff members can use the same park credentials to access the system
                </li>
                <li>
                    <i class="fas fa-check"></i>
                    Contact number will be used for official park communications
                </li>
            </ul>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div class="success-message">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
        @endif

        <!-- Form Content -->
        <div class="content-card">
            <form method="POST" action="{{ route('admin.store-park-staff') }}" id="staffForm">
                @csrf
                
                <div class="form-grid">
                    <!-- Personal Information -->
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name *</label>
                        <input type="text" id="name" name="name" class="form-input" value="{{ old('name') }}" required placeholder="Enter full name">
                        @error('name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" required placeholder="Enter email address">
                        @error('email')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="contact_number" class="form-label">Contact Number *</label>
                        <input type="tel" id="contact_number" name="contact_number" class="form-input" value="{{ old('contact_number') }}" required placeholder="Enter contact number">
                        @error('contact_number')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="position" class="form-label">Position/Role</label>
                        <input type="text" id="position" name="position" class="form-input" value="{{ old('position') }}" placeholder="e.g., Park Manager, Guide Supervisor">
                        @error('position')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Park Assignment -->
                    <div class="form-group">
                        <label for="park_name" class="form-label">Assigned Park *</label>
                        <select id="park_name" name="park_name" class="form-select" required>
                            <option value="">Select Park</option>
                            <option value="Yala National Park" {{ old('park_name') == 'Yala National Park' ? 'selected' : '' }}>Yala National Park</option>
                            <option value="Udawalawe National Park" {{ old('park_name') == 'Udawalawe National Park' ? 'selected' : '' }}>Udawalawe National Park</option>
                            <option value="Wilpattu National Park" {{ old('park_name') == 'Wilpattu National Park' ? 'selected' : '' }}>Wilpattu National Park</option>
                            <option value="Minneriya National Park" {{ old('park_name') == 'Minneriya National Park' ? 'selected' : '' }}>Minneriya National Park</option>
                            <option value="Kaudulla National Park" {{ old('park_name') == 'Kaudulla National Park' ? 'selected' : '' }}>Kaudulla National Park</option>
                            <option value="Bundala National Park" {{ old('park_name') == 'Bundala National Park' ? 'selected' : '' }}>Bundala National Park</option>
                            <option value="Horton Plains National Park" {{ old('park_name') == 'Horton Plains National Park' ? 'selected' : '' }}>Horton Plains National Park</option>
                            <option value="Kumana National Park" {{ old('park_name') == 'Kumana National Park' ? 'selected' : '' }}>Kumana National Park</option>
                        </select>
                        @error('park_name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="position" class="form-label">Position/Role</label>
                        <input type="text" id="position" name="position" class="form-input" value="{{ old('position') }}" placeholder="e.g., Park Manager, Guide Supervisor">
                        @error('position')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Account Security -->
                    <div class="form-group">
                        <label for="password" class="form-label">Password *</label>
                        <input type="password" id="password" name="password" class="form-input" required placeholder="Enter secure password" onkeyup="checkPasswordStrength()">
                        <div id="password-strength" class="password-strength"></div>
                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirm Password *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" required placeholder="Confirm password">
                        @error('password_confirmation')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="form-group full-width">
                    <label for="description" class="form-label">Park Description</label>
                    <textarea id="description" name="description" class="form-input" rows="4" placeholder="Brief description about the park (optional)" style="resize: vertical; min-height: 100px;">{{ old('description') }}</textarea>
                    <div style="font-size: 0.8rem; opacity: 0.7; margin-top: 0.25rem;">
                        This will help identify the park in the admin dashboard
                    </div>
                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
                    <a href="{{ route('admin.users') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-tree"></i> Register Park
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Password strength checker
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthDiv = document.getElementById('password-strength');
            
            if (password.length === 0) {
                strengthDiv.style.display = 'none';
                return;
            }
            
            let strength = 0;
            let feedback = [];
            
            // Length check
            if (password.length >= 8) strength++;
            else feedback.push('At least 8 characters');
            
            // Uppercase check
            if (/[A-Z]/.test(password)) strength++;
            else feedback.push('One uppercase letter');
            
            // Lowercase check
            if (/[a-z]/.test(password)) strength++;
            else feedback.push('One lowercase letter');
            
            // Number check
            if (/[0-9]/.test(password)) strength++;
            else feedback.push('One number');
            
            // Special character check
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            else feedback.push('One special character');
            
            strengthDiv.style.display = 'block';
            
            if (strength <= 2) {
                strengthDiv.className = 'password-strength strength-weak';
                strengthDiv.innerHTML = `<i class="fas fa-times-circle"></i> Weak password. Missing: ${feedback.join(', ')}`;
            } else if (strength <= 3) {
                strengthDiv.className = 'password-strength strength-medium';
                strengthDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> Medium strength. Consider adding: ${feedback.join(', ')}`;
            } else {
                strengthDiv.className = 'password-strength strength-strong';
                strengthDiv.innerHTML = '<i class="fas fa-check-circle"></i> Strong password!';
            }
        }

        // Form validation
        document.getElementById('staffForm').addEventListener('submit', function(e) {
            const parkName = document.getElementById('park_name').value.trim();
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const contactNumber = document.getElementById('contact_number').value.trim();
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;

            // Basic validation
            if (!parkName) {
                e.preventDefault();
                alert('Please enter the park name');
                document.getElementById('park_name').focus();
                return;
            }

            if (!name) {
                e.preventDefault();
                alert('Please enter a display name for the park account');
                document.getElementById('name').focus();
                return;
            }

            if (!email) {
                e.preventDefault();
                alert('Please enter a valid email address for the park account');
                document.getElementById('email').focus();
                return;
            }

            if (!contactNumber) {
                e.preventDefault();
                alert('Please enter the park contact number');
                document.getElementById('contact_number').focus();
                return;
            }

            if (password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long');
                document.getElementById('password').focus();
                return;
            }

            if (password !== passwordConfirmation) {
                e.preventDefault();
                alert('Passwords do not match');
                document.getElementById('password_confirmation').focus();
                return;
            }

            // Email format validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address');
                document.getElementById('email').focus();
                return;
            }

            // Contact number validation (should contain at least 10 digits)
            const phoneDigits = contactNumber.replace(/\D/g, '');
            if (phoneDigits.length < 10) {
                e.preventDefault();
                alert('Please enter a valid contact number with at least 10 digits');
                document.getElementById('contact_number').focus();
                return;
            }

            // Confirm submission
            if (!confirm('Are you sure you want to register this park? A shared account will be created for all park staff to use.')) {
                e.preventDefault();
            }
        });

        // Real-time email validation
        document.getElementById('email').addEventListener('blur', function() {
            const email = this.value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (email && !emailRegex.test(email)) {
                this.style.borderColor = '#dc3545';
                if (!this.nextElementSibling || !this.nextElementSibling.classList.contains('error-message')) {
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'error-message';
                    errorDiv.textContent = 'Please enter a valid email address';
                    this.parentNode.insertBefore(errorDiv, this.nextSibling);
                }
            } else {
                this.style.borderColor = '';
                const errorDiv = this.parentNode.querySelector('.error-message');
                if (errorDiv && errorDiv.textContent === 'Please enter a valid email address') {
                    errorDiv.remove();
                }
            }
        });

        // Password confirmation validation
        document.getElementById('password_confirmation').addEventListener('keyup', function() {
            const password = document.getElementById('password').value;
            const confirmation = this.value;
            
            if (confirmation && password !== confirmation) {
                this.style.borderColor = '#dc3545';
            } else {
                this.style.borderColor = '';
            }
        });

        // Auto-generate display name from park name
        document.getElementById('park_name').addEventListener('blur', function() {
            const nameField = document.getElementById('name');
            if (!nameField.value && this.value) {
                // Generate display name like "Yala Park Account"
                let displayName = this.value.replace('National Park', 'Park Account');
                nameField.value = displayName;
            }
        });

        // Auto-format contact number
        document.getElementById('contact_number').addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (value.length <= 3) {
                    value = value;
                } else if (value.length <= 6) {
                    value = value.slice(0, 3) + '-' + value.slice(3);
                } else if (value.length <= 10) {
                    value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 10);
                } else {
                    value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 10);
                }
            }
            this.value = value;
        });

        // Add entrance animation
        document.addEventListener('DOMContentLoaded', function() {
            const contentCards = document.querySelectorAll('.content-card, .info-section');
            contentCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.6s ease-out';
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 200);
            });
        });

        // Prevent form submission on Enter key (except in submit button)
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.target.type !== 'submit') {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>