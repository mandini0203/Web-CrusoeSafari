<!-- Booking Step 3: Payment -->
<!-- File: resources/views/bookings/payment.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Crusoe Safari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quattrocento:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Stripe.js -->
    <script src="https://js.stripe.com/v3/"></script>
    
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

        .payment-container {
            max-width: 800px;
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

        .payment-card {
            background: rgba(18, 51, 50, 0.95);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
        }

        .payment-header {
            background: linear-gradient(135deg, var(--accent-orange), #6d8a5e);
            padding: 2rem;
            color: white;
            text-align: center;
        }

        .payment-section {
            padding: 2rem;
        }

        .payment-summary {
            background: rgba(132, 169, 114, 0.1);
            border: 1px solid rgba(132, 169, 114, 0.3);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .StripeElement {
            background: rgba(18, 51, 50, 0.7);
            border: 2px solid rgba(132, 169, 114, 0.3);
            border-radius: 8px;
            padding: 1rem;
            color: var(--text-light);
            transition: border-color 0.3s ease;
        }

        .StripeElement:focus {
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 3px rgba(132, 169, 114, 0.2);
        }

        .StripeElement--invalid {
            border-color: #e74c3c;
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
            width: 100%;
            justify-content: center;
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(132, 169, 114, 0.4);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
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

        .security-info {
            background: rgba(46, 204, 113, 0.1);
            border: 1px solid rgba(46, 204, 113, 0.3);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            text-align: center;
        }

        .test-cards {
            background: rgba(255, 193, 7, 0.1);
            border: 1px solid rgba(255, 193, 7, 0.3);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .error-message {
            background: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.3);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            display: none;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        }

        .loading-content {
            background: rgba(18, 51, 50, 0.95);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            border: 1px solid rgba(132, 169, 114, 0.3);
        }

        .input-field {
            width: 100%;
            padding: 0.75rem;
            background: rgba(18, 51, 50, 0.7);
            border: 2px solid rgba(132, 169, 114, 0.3);
            border-radius: 8px;
            color: var(--text-light);
            transition: border-color 0.3s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 3px rgba(132, 169, 114, 0.2);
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

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-content">
            <i class="fas fa-spinner fa-spin text-3xl text-accent-orange mb-4"></i>
            <h3 class="text-lg font-semibold text-light-cream">Processing Payment...</h3>
            <p class="text-text-light">Please wait while we process your payment securely.</p>
        </div>
    </div>

    <!-- Payment Container -->
    <div class="payment-container">
        <!-- Progress Bar -->
        <div class="progress-bar">
            <div class="progress-step">
                <div class="step-circle completed">✓</div>
                <span class="hidden md:block text-light-cream">Booking Details</span>
            </div>
            <div class="step-line completed"></div>
            <div class="progress-step">
                <div class="step-circle completed">✓</div>
                <span class="hidden md:block text-light-cream">Billing Summary</span>
            </div>
            <div class="step-line completed"></div>
            <div class="progress-step">
                <div class="step-circle active">3</div>
                <span class="hidden md:block text-light-cream">Payment</span>
            </div>
        </div>

        <!-- Payment Card -->
        <div class="payment-card">
            <!-- Payment Header -->
            <div class="payment-header">
                <h1 class="text-2xl font-bold mb-2">Secure Payment</h1>
                <p class="text-lg">Complete your booking for {{ $booking->package->name }}</p>
            </div>

            <!-- Payment Section -->
            <div class="payment-section">
                <!-- Payment Summary -->
                <div class="payment-summary">
                    <h3 class="text-lg font-semibold text-accent-orange mb-3">Payment Summary</h3>
                    <div class="flex justify-between items-center mb-2">
                        <span>Booking Reference:</span>
                        <span class="font-semibold">{{ $booking->booking_reference }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-2">
                        <span>Total Amount:</span>
                        <span class="font-bold text-xl text-accent-orange">{{ $booking->formatted_total }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm opacity-80">
                        <span>Payment Method:</span>
                        <span>Credit/Debit Card</span>
                    </div>
                </div>

                <!-- Security Info -->
                <div class="security-info">
                    <i class="fas fa-shield-alt text-green-400 mr-2"></i>
                    <span class="text-sm">Your payment is secured by Stripe's industry-leading encryption</span>
                </div>

                <!-- Test Cards Info (Remove in production) -->
                <div class="test-cards">
                    <h4 class="font-semibold text-yellow-400 mb-2">
                        <i class="fas fa-info-circle"></i> Test Mode - Use Test Cards
                    </h4>
                    <div class="text-sm space-y-1">
                        <p><strong>Success:</strong> 4242 4242 4242 4242</p>
                        <p><strong>Declined:</strong> 4000 0000 0000 0002</p>
                        <p><strong>Insufficient Funds:</strong> 4000 0000 0000 9995</p>
                        <p class="text-xs opacity-80">Use any future expiry date and any 3-digit CVC</p>
                    </div>
                </div>

                <!-- Error Message -->
                <div class="error-message" id="card-errors">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <span id="error-text"></span>
                </div>

                <!-- Payment Form -->
                <form id="payment-form">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-light-cream font-semibold mb-2">
                                <i class="fas fa-credit-card mr-2"></i>Card Information
                            </label>
                            <div id="card-element" class="StripeElement">
                                <!-- Stripe Elements will create form elements here -->
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-light-cream font-semibold mb-2">Cardholder Name</label>
                                <input type="text" id="cardholder-name" class="input-field"
                                       value="{{ $booking->contact_name }}" required>
                            </div>
                            <div>
                                <label class="block text-light-cream font-semibold mb-2">Email Address</label>
                                <input type="email" id="email" class="input-field"
                                       value="{{ $booking->contact_email }}" required>
                            </div>
                        </div>

                        <button type="submit" id="submit-button" class="btn-primary">
                            <i class="fas fa-lock mr-2"></i>
                            <span id="button-text">Pay {{ $booking->formatted_total }}</span>
                        </button>
                    </div>
                </form>

                <!-- Back Button -->
                <div class="mt-4">
                    <a href="{{ route('bookings.billing', $booking) }}" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Back to Summary
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize Stripe
        const stripe = Stripe('{{ config('services.stripe.publishable_key') }}');
        const elements = stripe.elements();

        // Create card element
        const cardElement = elements.create('card', {
            style: {
                base: {
                    color: '#E8E6E3',
                    fontFamily: '"Quattrocento", serif',
                    fontSmoothing: 'antialiased',
                    fontSize: '16px',
                    '::placeholder': {
                        color: '#84a972'
                    }
                },
                invalid: {
                    color: '#e74c3c',
                    iconColor: '#e74c3c'
                }
            }
        });

        cardElement.mount('#card-element');

        // Handle real-time validation errors from the card Element
        cardElement.on('change', ({error}) => {
            const displayError = document.getElementById('card-errors');
            const errorText = document.getElementById('error-text');
            
            if (error) {
                displayError.style.display = 'block';
                errorText.textContent = error.message;
            } else {
                displayError.style.display = 'none';
                errorText.textContent = '';
            }
        });

        // Handle form submission
        const form = document.getElementById('payment-form');
        const submitButton = document.getElementById('submit-button');
        const buttonText = document.getElementById('button-text');
        const loadingOverlay = document.getElementById('loadingOverlay');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            // Disable submit button and show loading
            submitButton.disabled = true;
            buttonText.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
            loadingOverlay.style.display = 'flex';

            // Create payment method
            const {error, paymentMethod} = await stripe.createPaymentMethod({
                type: 'card',
                card: cardElement,
                billing_details: {
                    name: document.getElementById('cardholder-name').value,
                    email: document.getElementById('email').value,
                },
            });

            if (error) {
                // Show error to customer
                showError(error.message);
                resetButton();
                loadingOverlay.style.display = 'none';
            } else {
                // Send payment method to server
                processPayment(paymentMethod.id);
            }
        });

        async function processPayment(paymentMethodId) {
            try {
                const response = await fetch('{{ route('bookings.process-payment', $booking) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    },
                    body: JSON.stringify({
                        payment_method_id: paymentMethodId,
                    }),
                });

                const result = await response.json();

                if (result.success) {
                    // Redirect to success page
                    window.location.href = result.redirect;
                } else if (result.requires_action) {
                    // Handle 3D Secure authentication
                    handleNextAction(result.payment_intent);
                } else {
                    showError(result.error || 'Payment failed. Please try again.');
                    resetButton();
                    loadingOverlay.style.display = 'none';
                }
            } catch (error) {
                console.error('Payment error:', error);
                showError('Network error. Please check your connection and try again.');
                resetButton();
                loadingOverlay.style.display = 'none';
            }
        }

        async function handleNextAction(paymentIntent) {
            const {error, paymentIntent: confirmedIntent} = await stripe.confirmCardPayment(
                paymentIntent.client_secret
            );

            if (error) {
                showError(error.message);
                resetButton();
                loadingOverlay.style.display = 'none';
            } else if (confirmedIntent.status === 'succeeded') {
                // Payment succeeded after authentication
                window.location.href = '{{ route('bookings.success', $booking) }}';
            } else {
                showError('Payment authentication failed. Please try again.');
                resetButton();
                loadingOverlay.style.display = 'none';
            }
        }

        function showError(message) {
            const displayError = document.getElementById('card-errors');
            const errorText = document.getElementById('error-text');
            
            displayError.style.display = 'block';
            errorText.textContent = message;
            
            // Scroll to error
            displayError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function resetButton() {
            submitButton.disabled = false;
            buttonText.innerHTML = '<i class="fas fa-lock mr-2"></i>Pay {{ $booking->formatted_total }}';
        }

        // Auto-hide errors when user starts typing
        document.getElementById('cardholder-name').addEventListener('input', () => {
            document.getElementById('card-errors').style.display = 'none';
        });

        document.getElementById('email').addEventListener('input', () => {
            document.getElementById('card-errors').style.display = 'none';
        });
    </script>
</body>
</html>