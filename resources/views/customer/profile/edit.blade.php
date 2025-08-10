<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings - Crusoe Safari</title>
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
            background: url('{{ asset("images/bg10.png") }}');
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
            color: var(--text-light);
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(26, 48, 34, 0.8);
            z-index: -1;
            pointer-events: none;
        }

        .profile-container {
            min-height: 100vh;
            padding: 2rem 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-card {
            background: rgba(18, 51, 50, 0.95);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
            width: 100%;
            max-width: 800px;
            margin: 0 1rem;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid rgba(132, 169, 114, 0.2);
        }

        .profile-avatar-large {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--accent-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0 auto 1rem;
            border: 3px solid rgba(132, 169, 114, 0.3);
        }

        .profile-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 0.5rem;
        }

        .profile-subtitle {
            color: var(--accent-orange);
            font-size: 1rem;
            opacity: 0.9;
        }

        .form-section {
            margin-bottom: 3rem;
            padding: 2rem;
            background: rgba(245, 243, 240, 0.05);
            border-radius: 15px;
            border: 1px solid rgba(132, 169, 114, 0.1);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            color: var(--light-cream);
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            display: block;
        }

        .form-control {
            background: rgba(245, 243, 240, 0.1);
            border: 2px solid rgba(132, 169, 114, 0.3);
            border-radius: 10px;
            padding: 0.8rem 1rem;
            color: var(--text-light);
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 100%;
            display: block;
        }

        .form-control:focus {
            background: rgba(245, 243, 240, 0.15);
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 0.2rem rgba(132, 169, 114, 0.25);
            color: var(--text-light);
            outline: none;
        }

        .form-control::placeholder {
            color: rgba(232, 230, 227, 0.6);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--accent-orange) 0%, #6d8a5e 100%);
            border: none;
            color: var(--light-cream);
            padding: 0.9rem 2rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 1rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(132, 169, 114, 0.4);
            background: linear-gradient(135deg, #6d8a5e 0%, var(--accent-orange) 100%);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            color: white;
            padding: 0.9rem 2rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 1rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
            background: linear-gradient(135deg, #c82333 0%, #dc3545 100%);
        }

        .btn-back {
            background: transparent;
            color: var(--accent-orange);
            border: 2px solid var(--accent-orange);
            padding: 0.9rem 2rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 1rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-back:hover {
            background: var(--accent-orange);
            color: white;
            transform: translateY(-2px);
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            border: 1px solid #28a745;
            color: #28a745;
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid #dc3545;
            color: #dc3545;
        }

        .delete-warning {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.3);
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .delete-warning h4 {
            color: #dc3545;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .delete-warning p {
            color: var(--text-light);
            opacity: 0.9;
            margin-bottom: 0;
        }

        .password-toggle {
            position: relative;
        }
        
        .password-toggle-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--accent-orange);
            cursor: pointer;
            font-size: 1.1rem;
        }

        @media (max-width: 768px) {
            .profile-card {
                padding: 2rem 1.5rem;
                margin: 0 0.5rem;
            }
            
            .profile-title {
                font-size: 1.8rem;
            }

            .form-section {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-card">
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="profile-avatar-large">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>
                <h1 class="profile-title">Profile Settings</h1>
                <p class="profile-subtitle">Manage your account information and preferences</p>
            </div>

            <!-- Success/Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div><i class="fas fa-exclamation-circle"></i> {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Profile Information Section -->
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-user"></i>
                    Profile Information
                </h3>
                
                <form method="POST" action="{{ route('customer.profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="name" 
                            value="{{ old('name', $customer->name) }}" 
                            placeholder="Enter your full name" 
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input 
                            type="email" 
                            class="form-control" 
                            id="email" 
                            name="email" 
                            value="{{ old('email', $user->email) }}" 
                            placeholder="Enter your email" 
                            required
                        >
                    </div>

                    <button type="submit" class="btn-primary-custom">
                        <i class="fas fa-save"></i>
                        Update Profile
                    </button>
                </form>
            </div>

            <!-- Password Change Section -->
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-lock"></i>
                    Change Password
                </h3>
                
                <form method="POST" action="{{ route('customer.password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="current_password" class="form-label">Current Password</label>
                        <div class="password-toggle">
                            <input 
                                type="password" 
                                class="form-control" 
                                id="current_password" 
                                name="current_password" 
                                placeholder="Enter current password" 
                                required
                            >
                            <button type="button" class="password-toggle-btn" onclick="togglePassword('current_password')">
                                <i class="fas fa-eye" id="current_passwordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">New Password</label>
                        <div class="password-toggle">
                            <input 
                                type="password" 
                                class="form-control" 
                                id="password" 
                                name="password" 
                                placeholder="Enter new password" 
                                required
                            >
                            <button type="button" class="password-toggle-btn" onclick="togglePassword('password')">
                                <i class="fas fa-eye" id="passwordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <div class="password-toggle">
                            <input 
                                type="password" 
                                class="form-control" 
                                id="password_confirmation" 
                                name="password_confirmation" 
                                placeholder="Confirm new password" 
                                required
                            >
                            <button type="button" class="password-toggle-btn" onclick="togglePassword('password_confirmation')">
                                <i class="fas fa-eye" id="password_confirmationIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary-custom">
                        <i class="fas fa-key"></i>
                        Update Password
                    </button>
                </form>
            </div>

            <!-- Delete Account Section -->
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-trash-alt"></i>
                    Delete Account
                </h3>
                
                <div class="delete-warning">
                    <h4><i class="fas fa-exclamation-triangle"></i> Warning</h4>
                    <p>Once your account is deleted, all of your data will be permanently removed. This action cannot be undone.</p>
                </div>
                
                <form method="POST" action="{{ route('customer.profile.destroy') }}" onsubmit="return confirmDelete()">
                    @csrf
                    @method('DELETE')

                    <div class="form-group">
                        <label for="delete_password" class="form-label">Enter Password to Confirm</label>
                        <div class="password-toggle">
                            <input 
                                type="password" 
                                class="form-control" 
                                id="delete_password" 
                                name="password" 
                                placeholder="Enter your password to confirm deletion" 
                                required
                            >
                            <button type="button" class="password-toggle-btn" onclick="togglePassword('delete_password')">
                                <i class="fas fa-eye" id="delete_passwordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-danger">
                        <i class="fas fa-trash-alt"></i>
                        Delete Account
                    </button>
                </form>
            </div>

            <!-- Back Button -->
            <div class="text-center">
                <a href="{{ route('customer.dashboard') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + 'Icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Confirm account deletion
        function confirmDelete() {
            return confirm('Are you absolutely sure you want to delete your account? This action cannot be undone and all your data will be permanently lost.');
        }

        // Auto-hide success/error messages after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        alert.remove();
                    }, 300);
                }, 5000);
            });
        });

        // Form submission loading states
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                submitBtn.disabled = true;
                
                // Re-enable button after 10 seconds as fallback
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 10000);
            });
        });
    </script>
</body>
</html>