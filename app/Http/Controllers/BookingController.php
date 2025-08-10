<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use App\Models\AdditionalService;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmation;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class BookingController extends Controller
{
    public function __construct()
    {
        // Only set Stripe key if it exists in config
        if (config('services.stripe.secret_key')) {
            Stripe::setApiKey(config('services.stripe.secret_key'));
        }
    }

    // Step 1: Show booking form
    public function create(Package $package)
    {
        if (!Auth::check() || !Auth::user()->hasRole('customer')) {
            abort(403, 'Unauthorized access');
        }

        $customer = Auth::user()->customer;
        
        // Get additional services, or create empty collection if none exist
        $additionalServices = AdditionalService::where('is_active', true)->get()->groupBy('category');
        
        // If no additional services exist, create an empty collection
        if ($additionalServices->isEmpty()) {
            $additionalServices = collect();
        }

        return view('bookings.create', compact('package', 'customer', 'additionalServices'));
    }

    // Step 2: Process booking details and show billing
    public function store(Request $request, Package $package)
    {
        if (!Auth::check() || !Auth::user()->hasRole('customer')) {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'number_of_participants' => 'required|integer|min:1|max:' . $package->max_participants,
            'booking_date' => 'required|date|after:today',
            'preferred_time' => 'nullable|date_format:H:i',
            'special_requirements' => 'nullable|string|max:1000',
            'additional_services' => 'array',
            'contact_name' => 'required|string|max:255',
            'contact_email' => 'required|email',
            'contact_phone' => 'required|string|max:20',
            'contact_address' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            // Calculate costs
            $additionalServicesCost = 0;
            $selectedServices = [];

            if ($request->has('additional_services') && is_array($request->additional_services)) {
                $services = AdditionalService::whereIn('id', $request->additional_services)->get();
                foreach ($services as $service) {
                    $additionalServicesCost += $service->price;
                    $selectedServices[] = [
                        'id' => $service->id,
                        'name' => $service->name,
                        'price' => $service->price,
                    ];
                }
            }

            // Create booking with explicit values
            $booking = new Booking([
                'booking_reference' => Booking::generateBookingReference(),
                'customer_user_id' => Auth::id(),
                'package_id' => $package->id,
                'number_of_participants' => $request->number_of_participants,
                'booking_date' => $request->booking_date,
                'preferred_time' => $request->preferred_time,
                'special_requirements' => $request->special_requirements,
                'additional_services' => $selectedServices,
                'additional_services_cost' => $additionalServicesCost,
                'contact_name' => $request->contact_name,
                'contact_email' => $request->contact_email,
                'contact_phone' => $request->contact_phone,
                'contact_address' => $request->contact_address,
                'status' => 'pending',
                'payment_status' => 'pending',
            ]);

            // Calculate totals before saving
            $booking->base_price = $package->price * $request->number_of_participants;
            $booking->tax_amount = $booking->base_price * 0.1; // 10% tax
            $booking->total_amount = $booking->base_price + $additionalServicesCost + $booking->tax_amount;
            
            $booking->save();

            // Load relationships for the view
            $booking->load(['package', 'customer']);

            DB::commit();

            return redirect()->route('bookings.billing', $booking);
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Booking creation failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to create booking: ' . $e->getMessage()])->withInput();
        }
    }

    // Step 3: Show billing summary
    public function billing(Booking $booking)
    {
        if (!Auth::check() || $booking->customer_user_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        // Load all necessary relationships
        $booking->load(['package', 'customer']);

        return view('bookings.billing', compact('booking'));
    }

    // Step 4: Process payment
    public function payment(Booking $booking)
    {
        if (!Auth::check() || $booking->customer_user_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        if ($booking->payment_status === 'paid') {
            return redirect()->route('bookings.success', $booking);
        }

        // Load relationships
        $booking->load(['package', 'customer']);

        // Check if Stripe is configured
        if (!config('services.stripe.secret_key')) {
            return back()->withErrors(['error' => 'Payment system not configured.']);
        }

        // Create Stripe Payment Intent
        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => $booking->total_amount * 100, // Convert to cents
                'currency' => 'usd', // Use USD for testing
                'automatic_payment_methods' => [
                    'enabled' => true,
                    'allow_redirects' => 'never'
                ],
                'metadata' => [
                    'booking_id' => $booking->id,
                    'booking_reference' => $booking->booking_reference,
                ],
            ]);

            // Store payment transaction
            PaymentTransaction::create([
                'booking_id' => $booking->id,
                'stripe_payment_intent_id' => $paymentIntent->id,
                'amount' => $booking->total_amount,
                'currency' => 'usd',
                'status' => 'pending',
            ]);

            return view('bookings.payment', compact('booking', 'paymentIntent'));
        } catch (\Exception $e) {
            \Log::error('Payment initialization failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to initialize payment: ' . $e->getMessage()]);
        }
    }

    // Handle successful payment
    public function success(Booking $booking)
    {
        if (!Auth::check() || $booking->customer_user_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        // Load relationships
        $booking->load(['package', 'customer']);

        return view('bookings.success', compact('booking'));
    }

    // Handle payment processing - FIXED VERSION
    public function processPayment(Request $request, Booking $booking)
    {
        $request->validate([
            'payment_method_id' => 'required|string',
        ]);

        if (!config('services.stripe.secret_key')) {
            return response()->json(['error' => 'Payment system not configured'], 500);
        }

        DB::beginTransaction();
        try {
            $transaction = PaymentTransaction::where('booking_id', $booking->id)
                ->where('status', 'pending')
                ->first();

            if (!$transaction) {
                return response()->json(['error' => 'Payment transaction not found'], 404);
            }

            // Retrieve and confirm the payment intent
            $paymentIntent = PaymentIntent::retrieve($transaction->stripe_payment_intent_id);
            
            $confirmedIntent = $paymentIntent->confirm([
                'payment_method' => $request->payment_method_id,
                'return_url' => route('bookings.success', $booking), // Required for some payment methods
            ]);

            // Check the payment status
            if ($confirmedIntent->status === 'succeeded') {
                // Update transaction status
                $transaction->update([
                    'stripe_payment_method_id' => $request->payment_method_id,
                    'stripe_charge_id' => $confirmedIntent->charges->data[0]->id ?? null,
                    'status' => 'succeeded',
                    'stripe_response' => $confirmedIntent->toArray(),
                    'processed_at' => now(),
                ]);

                // Update booking status
                $booking->update([
                    'payment_status' => 'paid',
                    'status' => 'confirmed',
                    'payment_method' => 'stripe',
                    'payment_reference' => $confirmedIntent->id,
                    'payment_date' => now(),
                ]);

                DB::commit();

                // Send confirmation email
                try {
                    $this->sendBookingConfirmationEmail($booking);
                } catch (\Exception $e) {
                    \Log::error('Email sending failed: ' . $e->getMessage());
                    // Don't fail the payment if email fails
                }

                return response()->json([
                    'success' => true, 
                    'redirect' => route('bookings.success', $booking)
                ]);

            } elseif ($confirmedIntent->status === 'requires_action') {
                // 3D Secure or other authentication required
                return response()->json([
                    'requires_action' => true,
                    'payment_intent' => [
                        'id' => $confirmedIntent->id,
                        'client_secret' => $confirmedIntent->client_secret
                    ]
                ]);
            } else {
                // Payment failed
                $transaction->update([
                    'status' => 'failed',
                    'failure_reason' => $confirmedIntent->last_payment_error->message ?? 'Payment failed',
                    'stripe_response' => $confirmedIntent->toArray(),
                ]);

                DB::commit();

                return response()->json([
                    'error' => $confirmedIntent->last_payment_error->message ?? 'Payment failed'
                ], 400);
            }

        } catch (\Stripe\Exception\CardException $e) {
            DB::rollback();
            \Log::error('Stripe Card Exception: ' . $e->getMessage());
            return response()->json(['error' => $e->getError()->message], 400);
            
        } catch (\Stripe\Exception\InvalidRequestException $e) {
            DB::rollback();
            \Log::error('Stripe Invalid Request: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid payment request'], 400);
            
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Payment processing failed: ' . $e->getMessage());
            return response()->json(['error' => 'Payment processing failed. Please try again.'], 500);
        }
    }

    // Send booking confirmation email
    private function sendBookingConfirmationEmail(Booking $booking)
    {
        // Load all necessary relationships
        $booking->load(['package', 'customer', 'paymentTransactions']);
        
        // Send email to customer
        Mail::to($booking->contact_email)->send(new BookingConfirmation($booking));
        
        \Log::info('Booking confirmation email sent to: ' . $booking->contact_email);
    }
}