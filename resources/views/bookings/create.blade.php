<!-- Booking Step 1: Create Booking -->
<!-- File: resources/views/bookings/create.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Safari Package - Crusoe Safari</title>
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

        .step-line {
            width: 80px;
            height: 2px;
            background: rgba(132, 169, 114, 0.3);
        }

        .booking-card {
            background: rgba(18, 51, 50, 0.95);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(132, 169, 114, 0.2);
            backdrop-filter: blur(10px);
        }

        .package-summary {
            background: linear-gradient(135deg, var(--accent-orange), #6d8a5e);
            padding: 2rem;
            color: white;
            text-align: center;
        }

        .form-section {
            padding: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            color: var(--light-cream);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid rgba(132, 169, 114, 0.3);
            border-radius: 8px;
            background: rgba(18, 51, 50, 0.7);
            color: var(--text-light);
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--accent-orange);
        }

        .form-textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid rgba(132, 169, 114, 0.3);
            border-radius: 8px;
            background: rgba(18, 51, 50, 0.7);
            color: var(--text-light);
            resize: vertical;
            min-height: 80px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
        }

        .service-card {
            background: rgba(132, 169, 114, 0.1);
            border: 2px solid rgba(132, 169, 114, 0.3);
            border-radius: 12px;
            padding: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .service-card:hover {
            border-color: var(--accent-orange);
        }

        .service-card.selected {
            border-color: var(--accent-orange);
            background: rgba(132, 169, 114, 0.2);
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

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-error {
            background: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.3);
        }

        .error-text {
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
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
                    <i class="fas fa-user"></i> {{ $customer->name }}
                </div>
            </div>
        </div>
    </nav>

    <!-- Booking Container -->
    <div class="booking-container">
        <!-- Progress Bar -->
        <div class="progress-bar">
            <div class="progress-step">
                <div class="step-circle active">1</div>
                <span class="hidden md:block text-light-cream">Booking Details</span>
            </div>
            <div class="step-line"></div>
            <div class="progress-step">
                <div class="step-circle">2</div>
                <span class="hidden md:block text-light-cream">Billing Summary</span>
            </div>
            <div class="step-line"></div>
            <div class="progress-step">
                <div class="step-circle">3</div>
                <span class="hidden md:block text-light-cream">Payment</span>
            </div>
        </div>

        <!-- Error Messages -->
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <ul style="margin: 0; padding-left: 1rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Booking Card -->
        <div class="booking-card">
            <!-- Package Summary -->
            <div class="package-summary">
                <h1 class="text-2xl font-bold mb-2">{{ $package->name }}</h1>
                <p class="text-lg mb-4">{{ $package->formatted_duration }} • {{ $package->difficulty_level }} Level</p>
                <div class="text-3xl font-bold">Rs. {{ number_format($package->price, 0) }}</div>
                <div class="text-sm opacity-90">per person</div>
            </div>

            <!-- Booking Form -->
            <form method="POST" action="{{ route('bookings.store', $package) }}" id="bookingForm">
                @csrf
                
                <div class="form-section">
                    <h2 class="text-xl font-bold text-light-cream mb-4">
                        <i class="fas fa-calendar-alt"></i> Booking Information
                    </h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="number_of_participants" class="form-label">Number of Participants *</label>
                            <select id="number_of_participants" name="number_of_participants" class="form-input" required>
                                <option value="">Select participants</option>
                                @for($i = 1; $i <= $package->max_participants; $i++)
                                    <option value="{{ $i }}" {{ old('number_of_participants') == $i ? 'selected' : '' }}>
                                        {{ $i }} {{ $i == 1 ? 'Person' : 'People' }}
                                    </option>
                                @endfor
                            </select>
                            @error('number_of_participants')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="booking_date" class="form-label">Preferred Date *</label>
                            <input type="date" id="booking_date" name="booking_date" class="form-input" 
                                   value="{{ old('booking_date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                            @error('booking_date')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @if($package->start_time)
                    <div class="form-group">
                        <label for="preferred_time" class="form-label">Preferred Time (Optional)</label>
                        <input type="time" id="preferred_time" name="preferred_time" class="form-input" 
                               value="{{ old('preferred_time', \Carbon\Carbon::parse($package->start_time)->format('H:i')) }}">
                        <small class="text-sm text-text-light opacity-70">
                            Suggested time: {{ \Carbon\Carbon::parse($package->start_time)->format('H:i') }}
                            @if($package->end_time)
                                - {{ \Carbon\Carbon::parse($package->end_time)->format('H:i') }}
                            @endif
                        </small>
                        @error('preferred_time')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif

                    <div class="form-group">
                        <label for="special_requirements" class="form-label">Special Requirements (Optional)</label>
                        <textarea id="special_requirements" name="special_requirements" class="form-textarea" 
                                  placeholder="Any dietary restrictions, accessibility needs, or special requests...">{{ old('special_requirements') }}</textarea>
                        @error('special_requirements')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Additional Services -->
                @if($additionalServices->count() > 0)
                <div class="form-section">
                    <h2 class="text-xl font-bold text-light-cream mb-4">
                        <i class="fas fa-plus-circle"></i> Additional Services (Optional)
                    </h2>
                    
                    @foreach($additionalServices as $category => $services)
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-accent-orange mb-3 capitalize">{{ $category }}</h3>
                            <div class="service-grid">
                                @foreach($services as $service)
                                    <div class="service-card" onclick="toggleService({{ $service->id }})">
                                        <input type="checkbox" id="service_{{ $service->id }}" 
                                               name="additional_services[]" value="{{ $service->id }}" 
                                               class="hidden" {{ in_array($service->id, old('additional_services', [])) ? 'checked' : '' }}>
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-semibold text-light-cream">{{ $service->name }}</h4>
                                                <p class="text-sm text-text-light opacity-80 mt-1">{{ $service->description }}</p>
                                            </div>
                                            <div class="text-accent-orange font-bold">{{ $service->formatted_price }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif

                <!-- Contact Information -->
                <div class="form-section">
                    <h2 class="text-xl font-bold text-light-cream mb-4">
                        <i class="fas fa-user"></i> Contact Information
                    </h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_name" class="form-label">Full Name *</label>
                            <input type="text" id="contact_name" name="contact_name" class="form-input" 
                                   value="{{ old('contact_name', $customer->name) }}" required>
                            @error('contact_name')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="contact_email" class="form-label">Email Address *</label>
                            <input type="email" id="contact_email" name="contact_email" class="form-input" 
                                   value="{{ old('contact_email', Auth::user()->email) }}" required>
                            @error('contact_email')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_phone" class="form-label">Phone Number *</label>
                            <input type="tel" id="contact_phone" name="contact_phone" class="form-input" 
                             value="{{ old('contact_phone') }}" placeholder="123-456-7890" required maxlength="12">

                            @error('contact_phone')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="contact_address" class="form-label">Address (Optional)</label>
                            <input type="text" id="contact_address" name="contact_address" class="form-input" 
                                   value="{{ old('contact_address') }}" placeholder="Your address">
                            @error('contact_address')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-section">
                    <div class="flex justify-between">
                        <a href="{{ route('packages.index', ['park_id' => $package->park_staff_user_id]) }}" class="btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Back to Packages
                        </a>
                        <button type="submit" class="btn-primary" id="submitBtn">
                            <i class="fas fa-arrow-right"></i>
                            Continue to Billing
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleService(serviceId) {
            const checkbox = document.getElementById(`service_${serviceId}`);
            const card = checkbox.closest('.service-card');
            
            checkbox.checked = !checkbox.checked;
            
            if (checkbox.checked) {
                card.classList.add('selected');
            } else {
                card.classList.remove('selected');
            }
            
            updateTotalEstimate();
        }

        function updateTotalEstimate() {
            const participants = document.getElementById('number_of_participants').value || 0;
            const basePrice = {{ $package->price }};
            const selectedServices = document.querySelectorAll('input[name="additional_services[]"]:checked');
            
            let additionalCost = 0;
            selectedServices.forEach(service => {
                const serviceCard = service.closest('.service-card');
                const priceText = serviceCard.querySelector('.text-accent-orange').textContent;
                const price = parseFloat(priceText.replace(/[^0-9.]/g, ''));
                additionalCost += price;
            });
            
            const total = (basePrice * participants) + additionalCost;
            
            // Update estimate display if you want to show it
            console.log('Estimated Total: Rs.', total.toFixed(2));
        }

        const phoneInput = document.getElementById('contact_phone');
        function formatPhone(v) {
            let value = v.replace(/\D/g, '').slice(0, 10);
            if (value.length > 6) return value.replace(/(\d{3})(\d{3})(\d{1,4})/, '$1-$2-$3');
            if (value.length > 3) return value.replace(/(\d{3})(\d{1,3})/, '$1-$2');
            return value;
        }
        if (phoneInput) {
            phoneInput.value = formatPhone(phoneInput.value || '');
            phoneInput.addEventListener('input', (e) => {
                e.target.value = formatPhone(e.target.value);
            });
        }

        // Initialize selected services on page load
        document.addEventListener('DOMContentLoaded', function() {
            const selectedServices = document.querySelectorAll('input[name="additional_services[]"]:checked');
            selectedServices.forEach(checkbox => {
                checkbox.closest('.service-card').classList.add('selected');
            });

            // Add event listeners
            document.getElementById('number_of_participants').addEventListener('change', updateTotalEstimate);
            
            // Form validation
            document.getElementById('bookingForm').addEventListener('submit', function(e) {
                const participants = document.getElementById('number_of_participants').value;
                const bookingDate = document.getElementById('booking_date').value;
                const contactName = document.getElementById('contact_name').value;
                const contactEmail = document.getElementById('contact_email').value;
                const contactPhone = document.getElementById('contact_phone').value;
                
                if (!participants || !bookingDate || !contactName || !contactEmail || !contactPhone) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                    return false;
                }
                
                // Show loading state
                const submitBtn = document.getElementById('submitBtn');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                submitBtn.disabled = true;
            });
        });
    </script>
</body>
</html>

