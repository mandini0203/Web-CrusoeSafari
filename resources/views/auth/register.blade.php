<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crusoe Safari - Register</title>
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
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "Quattrocento", serif;
            font-weight: 400;
            background: url('{{ asset("images/bg10.png") }}');
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
            color: var(--text-light);
            overflow-x: hidden;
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
        
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
        }
        
        .auth-card {
            background: rgba(18, 51, 50, 0.95);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
            width: 100%;
            max-width: 450px;
            margin: 0 1rem;
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        .auth-logo {
            width: 180px;
            height: 80px;
            margin-bottom: 1.5rem;
            object-fit: contain;
        }
        
        .auth-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 0.5rem;
        }
        
        .auth-subtitle {
            color: var(--text-light);
            opacity: 0.8;
            font-size: 1rem;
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
        
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--accent-orange) 0%, #6d8a5e 100%);
            border: none;
            color: var(--light-cream);
            padding: 0.9rem 2rem;
            font-weight: 600;
            border-radius: 10px;
            width: 100%;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            font-size: 1rem;
            cursor: pointer;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(132, 169, 114, 0.4);
            background: linear-gradient(135deg, #6d8a5e 0%, var(--accent-orange) 100%);
        }

        .error-message {
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid #f44336;
            border-radius: 8px;
            padding: 0.8rem;
            margin: 0.5rem 0;
            color: #f44336;
            font-size: 0.9rem;
        }

        .auth-link {
            color: var(--accent-orange);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .auth-link:hover {
            color: #6d8a5e;
            text-decoration: underline;
        }
        
        .text-center {
            text-align: center;
        }
        
        .mt-3 {
            margin-top: 1rem;
        }

        .role-badge {
            background: linear-gradient(135deg, var(--accent-orange) 0%, #6d8a5e 100%);
            color: var(--light-cream);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .auth-card {
                padding: 2rem 1.5rem;
                margin: 0 0.5rem;
            }
            
            .auth-title {
                font-size: 1.8rem;
            }
            
            .auth-logo {
                width: 150px;
                height: 65px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <img src="{{ asset('images/logo.png') }}" class="auth-logo" alt="Crusoe Safari">
                
                <div class="role-badge">
                    <i class="fas {{ $role === 'customer' ? 'fa-user' : 'fa-tree' }}"></i>
                    {{ $role === 'customer' ? 'Customer Registration' : 'Park Staff Registration' }}
                </div>
                
                <h1 class="auth-title">Join Our Safari</h1>
                <p class="auth-subtitle">
                    {{ $role === 'customer' ? 'Create your customer account to book amazing safari adventures' : 'Join our team and help manage incredible safari experiences' }}
                </p>
            </div>

            @if ($errors->any())
                <div class="error-message">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <input type="hidden" name="role" value="{{ $role }}">

                @if($role === 'customer')
                    <!-- Customer Name -->
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}" 
                            placeholder="Enter your full name" 
                            required 
                            autofocus
                        >
                    </div>
                @else
                    <!-- Park Name -->
                    <div class="form-group">
                        <label for="park_name" class="form-label">Park Name</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="park_name" 
                            name="park_name" 
                            value="{{ old('park_name') }}" 
                            placeholder="Enter park name" 
                            required 
                            autofocus
                        >
                    </div>

                    <!-- Contact Number -->
                    <div class="form-group">
                        <label for="contact_number" class="form-label">Contact Number</label>
                        <input 
                            type="tel" 
                            class="form-control" 
                            id="contact_number" 
                            name="contact_number" 
                            value="{{ old('contact_number') }}" 
                            placeholder="Enter contact number" 
                            required
                            maxlength="12"
                        >
                    </div>
                @endif

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input 
                        type="email" 
                        class="form-control" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        placeholder="Enter your email" 
                        required 
                        autocomplete="username"
                    >
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-toggle">
                        <input 
                            type="password" 
                            class="form-control" 
                            id="password" 
                            name="password" 
                            placeholder="Enter your password" 
                            required 
                            autocomplete="new-password"
                        >
                        <button type="button" class="password-toggle-btn" onclick="togglePassword('password')">
                            <i class="fas fa-eye" id="passwordIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <div class="password-toggle">
                        <input 
                            type="password" 
                            class="form-control" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            placeholder="Confirm your password" 
                            required 
                            autocomplete="new-password"
                        >
                        <button type="button" class="password-toggle-btn" onclick="togglePassword('password_confirmation')">
                            <i class="fas fa-eye" id="password_confirmationIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-primary-custom">
                    Create Account
                </button>
            </form>

            <!-- Navigation Links -->
            <div class="text-center mt-3">
                <p style="color: var(--text-light); opacity: 0.8;">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="auth-link">Sign in here</a>
                </p>
                <p style="color: var(--text-light); opacity: 0.8; margin-top: 0.5rem;">
                    <a href="{{ route('role.selection') }}" class="auth-link">
                        <i class="fas fa-arrow-left"></i> Choose different role
                    </a>
                </p>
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

        // Form submission with loading state
        document.querySelector('form').addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = 'Creating Account...';
            submitBtn.disabled = true;
            
            // Re-enable button after 10 seconds as fallback
            setTimeout(() => {
                submitBtn.innerHTML = 'Create Account';
                submitBtn.disabled = false;
            }, 10000);
        });

        document.getElementById('contact_number').addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, ''); // remove non-digits
            if (value.length > 10) value = value.slice(0, 10); // limit to 10 digits

            if (value.length > 6) {
                value = value.replace(/(\d{3})(\d{3})(\d{1,4})/, '$1-$2-$3');
            } else if (value.length > 3) {
                value = value.replace(/(\d{3})(\d{1,3})/, '$1-$2');
            }

            e.target.value = value;
        });

        
    </script>
</body>
</html>