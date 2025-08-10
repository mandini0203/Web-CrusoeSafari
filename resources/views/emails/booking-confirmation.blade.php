<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation - {{ $booking->booking_reference }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #123332, #84a972);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .header p {
            margin: 10px 0 0 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .content {
            padding: 30px 20px;
        }
        .booking-ref {
            background: #e8f5e8;
            border: 2px solid #84a972;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin-bottom: 25px;
        }
        .booking-ref h2 {
            margin: 0;
            color: #123332;
            font-size: 24px;
        }
        .booking-ref p {
            margin: 5px 0 0 0;
            color: #666;
        }
        .section {
            margin-bottom: 25px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 20px;
        }
        .section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .section h3 {
            color: #123332;
            margin: 0 0 15px 0;
            font-size: 18px;
            border-left: 4px solid #84a972;
            padding-left: 15px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 5px 0;
        }
        .detail-label {
            font-weight: 600;
            color: #555;
        }
        .detail-value {
            color: #333;
            text-align: right;
        }
        .price-row {
            font-weight: bold;
            border-top: 2px solid #84a972;
            padding-top: 10px;
            margin-top: 10px;
        }
        .price-row .detail-value {
            color: #123332;
            font-size: 18px;
        }
        .services-list {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
        }
        .service-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .service-item:last-child {
            margin-bottom: 0;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-confirmed {
            background: #e8f5e8;
            color: #2e7d32;
        }
        .status-paid {
            background: #e3f2fd;
            color: #1565c0;
        }
        .footer {
            background: #f8f8f8;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .contact-info {
            background: #123332;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .contact-info h4 {
            margin: 0 0 10px 0;
            color: #84a972;
        }
        .contact-info p {
            margin: 5px 0;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #84a972;
            margin-bottom: 10px;
        }
        @media (max-width: 600px) {
            .detail-row {
                flex-direction: column;
            }
            .detail-value {
                text-align: left;
                margin-top: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <div class="logo">🌿 Crusoe Safari</div>
            <h1>Booking Confirmed!</h1>
            <p>Thank you for choosing Crusoe Safari for your adventure</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Booking Reference -->
            <div class="booking-ref">
                <h2>{{ $booking->booking_reference }}</h2>
                <p>Your booking reference number</p>
            </div>

            <!-- Customer Information -->
            <div class="section">
                <h3>Customer Information</h3>
                <div class="detail-row">
                    <span class="detail-label">Name:</span>
                    <span class="detail-value">{{ $booking->contact_name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value">{{ $booking->contact_email }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value">{{ $booking->contact_phone }}</span>
                </div>
                @if($booking->contact_address)
                <div class="detail-row">
                    <span class="detail-label">Address:</span>
                    <span class="detail-value">{{ $booking->contact_address }}</span>
                </div>
                @endif
            </div>

            <!-- Tour Information -->
            <div class="section">
                <h3>Tour Details</h3>
                <div class="detail-row">
                    <span class="detail-label">Package:</span>
                    <span class="detail-value">{{ $booking->package->name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date:</span>
                    <span class="detail-value">{{ $booking->booking_date->format('l, F j, Y') }}</span>
                </div>
                @if($booking->preferred_time)
                <div class="detail-row">
                    <span class="detail-label">Preferred Time:</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($booking->preferred_time)->format('g:i A') }}</span>
                </div>
                @endif
                <div class="detail-row">
                    <span class="detail-label">Participants:</span>
                    <span class="detail-value">{{ $booking->number_of_participants }} {{ Str::plural('person', $booking->number_of_participants) }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value">
                        <span class="status-badge status-confirmed">{{ ucfirst($booking->status) }}</span>
                    </span>
                </div>
                @if($booking->special_requirements)
                <div class="detail-row">
                    <span class="detail-label">Special Requirements:</span>
                    <span class="detail-value">{{ $booking->special_requirements }}</span>
                </div>
                @endif
            </div>

            <!-- Additional Services -->
            @if($booking->additional_services && count($booking->additional_services) > 0)
            <div class="section">
                <h3>Additional Services</h3>
                <div class="services-list">
                    @foreach($booking->additional_services as $service)
                    <div class="service-item">
                        <span>{{ $service['name'] }}</span>
                        <span>Rs. {{ number_format($service['price'], 2) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Payment Summary -->
            <div class="section">
                <h3>Payment Summary</h3>
                <div class="detail-row">
                    <span class="detail-label">Base Price ({{ $booking->number_of_participants }} × Rs. {{ number_format($booking->base_price / $booking->number_of_participants, 2) }}):</span>
                    <span class="detail-value">Rs. {{ number_format($booking->base_price, 2) }}</span>
                </div>
                @if($booking->additional_services_cost > 0)
                <div class="detail-row">
                    <span class="detail-label">Additional Services:</span>
                    <span class="detail-value">Rs. {{ number_format($booking->additional_services_cost, 2) }}</span>
                </div>
                @endif
                <div class="detail-row">
                    <span class="detail-label">Tax (10%):</span>
                    <span class="detail-value">Rs. {{ number_format($booking->tax_amount, 2) }}</span>
                </div>
                <div class="detail-row price-row">
                    <span class="detail-label">Total Amount:</span>
                    <span class="detail-value">Rs. {{ number_format($booking->total_amount, 2) }}</span>
                </div>
                <div class="detail-row" style="margin-top: 15px;">
                    <span class="detail-label">Payment Status:</span>
                    <span class="detail-value">
                        <span class="status-badge status-paid">{{ ucfirst($booking->payment_status) }}</span>
                    </span>
                </div>
                @if($booking->payment_reference)
                <div class="detail-row">
                    <span class="detail-label">Payment Reference:</span>
                    <span class="detail-value">{{ $booking->payment_reference }}</span>
                </div>
                @endif
                @if($booking->payment_date)
                <div class="detail-row">
                    <span class="detail-label">Payment Date:</span>
                    <span class="detail-value">{{ $booking->payment_date->format('F j, Y g:i A') }}</span>
                </div>
                @endif
            </div>

            <!-- Important Information -->
            <div class="section">
                <h3>Important Information</h3>
                <ul style="margin: 0; padding-left: 20px; color: #666;">
                    <li>Please arrive 30 minutes before your scheduled tour time</li>
                    <li>Bring a valid photo ID for verification</li>
                    <li>Wear comfortable clothing and closed-toe shoes</li>
                    <li>Tours may be rescheduled due to weather conditions</li>
                    <li>For cancellations, please contact us at least 24 hours in advance</li>
                </ul>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="contact-info">
            <h4>Need Help?</h4>
            <p>📧 Email: support@crusoe-safari.com</p>
            <p>📞 Phone: +94 11 234 5678</p>
            <p>🌐 Website: www.crusoe-safari.com</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Thank you for choosing Crusoe Safari!</p>
            <p>We look forward to providing you with an unforgettable wildlife experience.</p>
            <p style="margin-top: 15px; font-size: 12px; color: #999;">
                This is an automated email. Please do not reply directly to this message.
            </p>
        </div>
    </div>
</body>
</html>