<!-- Booking Step 2: Billing Summary -->
<!-- File: resources/views/bookings/billing.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing Summary - Crusoe Safari</title>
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

        .booking-container {
            max-width: 1200px;
            margin: 100px auto 2rem;
            padding: 0 2rem;
        }

        .progress-bar {
            display: flex;
            justify-content: center;
            margin-bottom: 3rem;
        }

        .progress-step {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(132, 169, 114, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--text-light);
        }

        .step-circle.active {
            background: var(--accent-orange);
            color: white;
        }

        .step-circle.completed {
            background: #2ecc71;
            color: white;
        }

        .step-line {
            width: 80px;
            height: 2px;
            background: rgba(132, 169, 114, 0.3);
        }

        .step-line.completed {
            background: #2ecc71;
        }

        .billing-card {
            background: rgba(18, 51, 50, 0.95);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
        }

        .booking-header {
            background: linear-gradient(135deg, var(--accent-orange), #6d8a5e);
            padding: 2rem;
            color: white;
            text-align: center;
        }

        .summary-section {
            padding: 2rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(132, 169, 114, 0.2);
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-row.total {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--accent-orange);
            border-top: 2px solid rgba(132, 169, 114, 0.3);
            margin-top: 1rem;
            padding-top: 1rem;
        }

        .info-card {
            background: rgba(132, 169, 114, 0.1);
            border: 1px solid rgba(132, 169, 114, 0.3);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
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
        }

        .btn-secondary:hover {
            background: var(--accent-orange);
            color: white;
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

    <!-- Booking Container -->
    <div class="booking-container">
        <!-- Progress Bar -->
        <div class="progress-bar">
            <div class="progress-step">
                <div class="step-circle completed">✓</div>
                <span class="hidden md:block text-light-cream">Booking Details</span>
            </div>
            <div class="step-line completed"></div>
            <div class="progress-step">
                <div class="step-circle active">2</div>
                <span class="hidden md:block text-light-cream">Billing Summary</span>
            </div>
            <div class="step-line"></div>
            <div class="progress-step">
                <div class="step-circle">3</div>
                <span class="hidden md:block text-light-cream">Payment</span>
            </div>
        </div>

        <!-- Billing Card -->
        <div class="billing-card">
            <!-- Booking Header -->
            <div class="booking-header">
                <h1 class="text-2xl font-bold mb-2">Booking Summary</h1>
                <p class="text-lg">Booking Reference: <strong>{{ $booking->booking_reference }}</strong></p>
            </div>

            <!-- Booking Details -->
            <div class="summary-section">
                <h2 class="text-xl font-bold text-light-cream mb-4">
                    <i class="fas fa-info-circle"></i> Booking Details
                </h2>
                
                <div class="info-card">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <h3 class="font-semibold text-accent-orange mb-2">Package Information</h3>
                            <p><strong>Package:</strong> {{ $booking->package->name }}</p>
                            <p><strong>Date:</strong> {{ $booking->booking_date->format('F d, Y') }}</p>
                            @if($booking->preferred_time)
                            <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($booking->preferred_time)->format('H:i A') }}</p>
                            @endif
                            <p><strong>Participants:</strong> {{ $booking->number_of_participants }} {{ $booking->number_of_participants == 1 ? 'person' : 'people' }}</p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-accent-orange mb-2">Contact Information</h3>
                            <p><strong>Name:</strong> {{ $booking->contact_name }}</p>
                            <p><strong>Email:</strong> {{ $booking->contact_email }}</p>
                            <p><strong>Phone:</strong> {{ $booking->contact_phone }}</p>
                            @if($booking->contact_address)
                            <p><strong>Address:</strong> {{ $booking->contact_address }}</p>
                            @endif
                        </div>
                    </div>
                    
                    @if($booking->special_requirements)
                    <div class="mt-4">
                        <h3 class="font-semibold text-accent-orange mb-2">Special Requirements</h3>
                        <p class="text-sm bg-rgba(132, 169, 114, 0.1) p-2 rounded">{{ $booking->special_requirements }}</p>
                    </div>
                    @endif
                </div>

                <!-- Price Breakdown -->
                <h2 class="text-xl font-bold text-light-cream mb-4">
                    <i class="fas fa-calculator"></i> Price Breakdown
                </h2>
                
                <div class="info-card">
                    <div class="summary-row">
                        <span>{{ $booking->package->name }} ({{ $booking->number_of_participants }} × Rs. {{ number_format($booking->package->price, 2) }})</span>
                        <span>Rs. {{ number_format($booking->base_price, 2) }}</span>
                    </div>
                    
                    @if($booking->additional_services && count($booking->additional_services) > 0)
                        @foreach($booking->additional_services as $service)
                        <div class="summary-row">
                            <span>{{ $service['name'] }}</span>
                            <span>Rs. {{ number_format($service['price'], 2) }}</span>
                        </div>
                        @endforeach
                    @endif
                    
                    @if($booking->tax_amount > 0)
                    <div class="summary-row">
                        <span>Tax (10%)</span>
                        <span>Rs. {{ number_format($booking->tax_amount, 2) }}</span>
                    </div>
                    @endif
                    
                    <div class="summary-row total">
                        <span>Total Amount</span>
                        <span>Rs. {{ number_format($booking->total_amount, 2) }}</span>
                    </div>
                </div>

                <!-- Policies -->
                <h2 class="text-xl font-bold text-light-cream mb-4">
                    <i class="fas fa-file-contract"></i> Terms & Policies
                </h2>
                
                <div class="info-card">
                    <div class="space-y-3 text-sm">
                        <div>
                            <h4 class="font-semibold text-accent-orange">Cancellation Policy:</h4>
                            <p>• Free cancellation up to 48 hours before the tour</p>
                            <p>• 50% refund for cancellations 24-48 hours before</p>
                            <p>• No refund for cancellations less than 24 hours</p>
                        </div>
                        
                        <div>
                            <h4 class="font-semibold text-accent-orange">Weather Policy:</h4>
                            <p>• Tours operate in most weather conditions</p>
                            <p>• In case of extreme weather, we offer rescheduling or full refund</p>
                        </div>
                        
                        <div>
                            <h4 class="font-semibold text-accent-orange">Safety Guidelines:</h4>
                            <p>• Follow guide instructions at all times</p>
                            <p>• Maintain safe distance from wildlife</p>
                            <p>• Children must be supervised by adults</p>
                        </div>
                        
                        <div>
                            <h4 class="font-semibold text-accent-orange">Payment Terms:</h4>
                            <p>• Secure payment processing via Stripe</p>
                            <p>• Full payment required to confirm booking</p>
                            <p>• Confirmation email sent upon successful payment</p>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-between mt-6">
                    <a href="{{ route('bookings.create', $booking->package) }}" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Back to Details
                    </a>
                    <a href="{{ route('bookings.payment', $booking) }}" class="btn-primary">
                        <i class="fas fa-credit-card"></i>
                        Proceed to Payment
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>