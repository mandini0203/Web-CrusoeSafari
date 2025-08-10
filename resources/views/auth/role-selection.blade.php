<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crusoe Safari - Select Role</title>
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
            max-width: 500px;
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

        .role-card {
            background: rgba(245, 243, 240, 0.1);
            border: 2px solid rgba(132, 169, 114, 0.3);
            border-radius: 15px;
            padding: 2rem;
            margin: 1rem 0;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: block;
            color: var(--text-light);
        }

        .role-card:hover {
            background: rgba(132, 169, 114, 0.2);
            border-color: var(--accent-orange);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(132, 169, 114, 0.3);
            color: var(--text-light);
            text-decoration: none;
        }

        .role-icon {
            font-size: 3rem;
            color: var(--accent-orange);
            margin-bottom: 1rem;
        }

        .role-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 0.5rem;
        }

        .role-description {
            color: var(--text-light);
            opacity: 0.8;
            font-size: 0.95rem;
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
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <img src="{{ asset('images/logo.png') }}" class="auth-logo" alt="Crusoe Safari">
                <h1 class="auth-title">Join Crusoe Safari</h1>
                <p class="auth-subtitle">Choose your role to get started with your safari adventure</p>
            </div>

            <div class="role-selection">
                <a href="{{ route('register', ['role' => 'customer']) }}" class="role-card">
                    <div class="role-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3 class="role-title">Customer</h3>
                    <p class="role-description">Book safari tours and explore the wilderness with us</p>
                </a>

                <a href="{{ route('register', ['role' => 'park_staff']) }}" class="role-card">
                    <div class="role-icon">
                        <i class="fas fa-tree"></i>
                    </div>
                    <h3 class="role-title">Park Staff</h3>
                    <p class="role-description">Manage park operations and safari experiences</p>
                </a>
            </div>

            <div class="text-center mt-3">
                <p style="color: var(--text-light); opacity: 0.8;">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="auth-link">Sign in here</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>