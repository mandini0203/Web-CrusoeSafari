<!-- File: resources/views/bookings/success.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed - Crusoe Safari</title>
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

        .navbar {
            background: transparent;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(132, 169, 114, 0.2);
            padding: 0.5rem 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .success-container {
            max-width: 800px;
            margin: 100px auto 2rem;
            padding: 0 2rem;
        }

        .success-card {
            background: rgba(18, 51, 50, 0.95);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .success-header {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            padding: 3rem 2rem;
            color: white;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2.5rem;
        }

        .success-content {
            padding: 2rem;
        }

        .booking-details {
            background: rgba(132, 169, 114, 0.1);
            border: 1px solid rgba(132, 169, 114, 0.3);
            border-radius: 12px;
            padding: 1.5rem;
            margin: 2rem 0;
            text-align: left;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(132, 169, 114, 0.2);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-orange) 0%, #6d8a5e 100%);
            color: white;
            padding: 1rem 2rem;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(132, 169, 114, 0.4);
        }

        .btn-secondary {
            background: rgba(132, 169, 114, 0.2);
            color: var(--accent-orange);
            border: 2px solid var(--accent-orange);
            padding: 1rem 2rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0.5rem;
        }

        .btn-secondary:hover {
            background: var(--accent-orange);
            color: white;
        }

        .next-steps {
            background: rgba(46, 204, 113, 0.1);
            border: 1px solid rgba(46, 204, 113, 0.3);
            border-radius: 12px;
            padding: 1.5rem;
            margin: 2rem 0;
            text-align: left;
        }

        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .step-item:last-child {
            margin-bottom: 0;
        }

        .step-icon {
            width: 30px;
            height: 30px;
            background: var(--accent-orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 600;
            color: white;
            flex-shrink: 0;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }

        .animate-bounce {
            animation: bounce 2s infinite;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between">
                <a class="text-xl font-bold text-accent-orange" href="{{ route('customer.dashboard') }}">
                    <img src="{{ asset('images/logo.png') }}" class="w-44 h-20" alt="Crusoe Safari">
                </a>
                <div class="text-light-cream">
                    <i class="fas fa-user"></i> {{ $booking->customer->customer->name }}
                </div>
            </div>
        </div>
    </nav>

    <!-- Success Container -->
    <div class="success-container">
        <div class="success-card animate-fadeInUp">
            <!-- Success Header -->
            <div class="success-header">
                <div class="success-icon animate-bounce">
                    <i class="fas fa-check"></i>
                </div>
                <h1 class="text-3xl font-bold mb-2">Booking Confirmed!</h1>
                <p class="text-lg">Your safari adventure is all set</p>
            </div>

            <!-- Success Content -->
            <div class="success-content">
                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-light-cream mb-2">Thank you for choosing Crusoe Safari!</h2>
                    <p class="text-text-light">We've sent a confirmation email to <strong>{{ $booking->contact_email }}</strong> with all the details.</p>
                </div>

                <!-- Booking Details -->
                <div class="booking-details">
                    <h3 class="text-lg font-semibold text-accent-orange mb-3">
                        <i class="fas fa-ticket-alt mr-2"></i>Booking Information
                    </h3>
                    
                    <div class="detail-row">
                        <span class="font-medium">Booking Reference:</span>
                        <span class="font-bold text-accent-orange">{{ $booking->booking_reference }}</span>
                    </div>
                    
                    <div class="detail-row">
                        <span>Package:</span>
                        <span>{{ $booking->package->name }}</span>
                    </div>
                    
                    <div class="detail-row">
                        <span>Date & Time:</span>
                        <span>
                            {{ $booking->booking_date->format('F d, Y') }}
                            @if($booking->preferred_time)
                                at {{ \Carbon\Carbon::parse($booking->preferred_time)->format('H:i A') }}
                            @endif
                        </span>
                    </div>
                    
                    <div class="detail-row">
                        <span>Participants:</span>
                        <span>{{ $booking->number_of_participants }} {{ $booking->number_of_participants == 1 ? 'person' : 'people' }}</span>
                    </div>
                    
                    <div class="detail-row">
                        <span>Total Paid:</span>
                        <span class="font-bold text-xl text-accent-orange">{{ $booking->formatted_total }}</span>
                    </div>
                    
                    <div class="detail-row">
                        <span>Payment Status:</span>
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                            <i class="fas fa-check-circle mr-1"></i>Paid
                        </span>
                    </div>
                </div>

                <!-- Next Steps -->
                <div class="next-steps">
                    <h3 class="text-lg font-semibold text-accent-orange mb-3">
                        <i class="fas fa-list-check mr-2"></i>What's Next?
                    </h3>
                    
                    <div class="step-item">
                        <div class="step-icon">1</div>
                        <div>
                            <h4 class="font-semibold text-light-cream">Check Your Email</h4>
                            <p class="text-sm text-text-light opacity-80">We've sent detailed instructions and contact information to your email.</p>
                        </div>
                    </div>
                    
                    <div class="step-item">
                        <div class="step-icon">2</div>
                        <div>
                            <h4 class="font-semibold text-light-cream">Prepare for Your Safari</h4>
                            <p class="text-sm text-text-light opacity-80">Bring comfortable clothing, camera, and follow our preparation guide.</p>
                        </div>
                    </div>
                    
                    <div class="step-item">
                        <div class="step-icon">3</div>
                        <div>
                            <h4 class="font-semibold text-light-cream">Meet at the Designated Point</h4>
                            <p class="text-sm text-text-light opacity-80">Arrive 15 minutes early at the meeting point specified in your email.</p>
                        </div>
                    </div>
                    
                    <div class="step-item">
                        <div class="step-icon">4</div>
                        <div>
                            <h4 class="font-semibold text-light-cream">Enjoy Your Adventure!</h4>
                            <p class="text-sm text-text-light opacity-80">Have an amazing time exploring Sri Lanka's beautiful wildlife.</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap justify-center mt-6">
                    <a href="{{ route('customer.dashboard') }}" class="btn-primary">
                        <i class="fas fa-home"></i>
                        Go to Dashboard
                    </a>
                    
                    <a href="{{ route('customer.safari.tours') }}" class="btn-secondary">
                        <i class="fas fa-binoculars"></i>
                        Book Another Tour
                    </a>
                    
                    <button onclick="window.print()" class="btn-secondary">
                        <i class="fas fa-print"></i>
                        Print Confirmation
                    </button>
                </div>

                <!-- Contact Information -->
                <div class="mt-6 p-4 bg-rgba(132, 169, 114, 0.1) rounded-lg">
                    <h3 class="font-semibold text-accent-orange mb-2">
                        <i class="fas fa-phone mr-2"></i>Need Help?
                    </h3>
                    <p class="text-sm text-text-light">
                        If you have any questions about your booking, please contact us at:
                        <br>
                        <strong>Email:</strong> bookings@crusoesafari.lk
                        <br>
                        <strong>Phone:</strong> +94 77 123 4567
                        <br>
                        <strong>WhatsApp:</strong> +94 77 123 4567
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Confetti animation (optional)
        function createConfetti() {
            const colors = ['#84a972', '#2ecc71', '#f39c12', '#e74c3c'];
            
            for (let i = 0; i < 50; i++) {
                setTimeout(() => {
                    const confetti = document.createElement('div');
                    confetti.style.position = 'fixed';
                    confetti.style.left = Math.random() * 100 + 'vw';
                    confetti.style.top = '-10px';
                    confetti.style.width = '10px';
                    confetti.style.height = '10px';
                    confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                    confetti.style.borderRadius = '50%';
                    confetti.style.pointerEvents = 'none';
                    confetti.style.zIndex = '9999';
                    confetti.style.animation = `fall ${Math.random() * 3 + 2}s linear forwards`;
                    
                    document.body.appendChild(confetti);
                    
                    setTimeout(() => {
                        confetti.remove();
                    }, 5000);
                }, i * 100);
            }
        }

        // Add CSS for falling animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fall {
                0% {
                    transform: translateY(-100vh) rotate(0deg);
                    opacity: 1;
                }
                100% {
                    transform: translateY(100vh) rotate(360deg);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

        // Trigger confetti on page load
        window.addEventListener('load', () => {
            setTimeout(createConfetti, 500);
        });

        // Print functionality
        window.addEventListener('beforeprint', () => {
            document.body.style.background = '#fff';
            document.body.style.color = '#000';
        });

        window.addEventListener('afterprint', () => {
            document.body.style.background = '';
            document.body.style.color = '';
        });

        console.log('Booking confirmed successfully! Reference: {{ $booking->booking_reference }}');
    </script>
</body>
</html>