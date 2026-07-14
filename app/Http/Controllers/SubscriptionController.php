<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Plan;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class SubscriptionController extends Controller
{
    /**
     * Show the billing page
     */
    public function billing()
    {
        return view('subscription.billing');
    }

    /**
     * Start the checkout process using Stripe
     */
    public function checkout(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $company = $user->company;

        if (!$company) {
            return redirect()->route('dashboard')->with('error', 'You do not have a company associated with your account.');
        }

        $planSlug = $request->input('plan', 'essential'); // updated default
        $plan = Plan::where('slug', $planSlug)->first();

        if (!$plan) {
            return back()->with('error', 'Invalid plan selected.');
        }

        // Get Currency from Session or Default
        $currency = \Illuminate\Support\Facades\Session::get('currency', 'EGP');
        $billing = $request->input('billing', 'monthly');

        // Calculate quantity (active users)
        $quantity = max(1, $company->active_users_count);
        
        // Price array handling
        $priceData = $billing === 'yearly' ? $plan->price_yearly : $plan->price_monthly;
        $priceArray = is_array($priceData) ? $priceData : (is_string($priceData) ? json_decode($priceData, true) : []);
        $unitPrice = $priceArray[$currency] ?? $priceArray['EGP'] ?? 0;
        
        $amountCents = intval($unitPrice * 100);

        Stripe::setApiKey(config('services.stripe.secret'));

        $checkoutSession = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => strtolower($currency),
                    'product_data' => [
                        'name' => 'CoreWise - ' . ucfirst($plan->name) . ' Plan',
                    ],
                    'unit_amount' => $amountCents,
                ],
                'quantity' => $quantity,
            ]],
            'mode' => 'payment',
            'success_url' => route('subscription.success'),
            'cancel_url' => route('subscription.cancel'),
            'client_reference_id' => (string) $company->id,
            'metadata' => [
                'company_id' => (string) $company->id,
                'plan_id' => (string) $plan->id,
                'billing' => (string) $billing,
            ]
        ]);

        return redirect()->away($checkoutSession->url);
    }

    /**
     * Webhook Callback from Stripe
     */
    public function stripeWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook.secret');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload, $sigHeader, $endpointSecret
            );
        } catch (\UnexpectedValueException $e) {
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            
            $companyId = $session->metadata->company_id ?? null;
            $planId = $session->metadata->plan_id ?? null;
            $billing = $session->metadata->billing ?? 'monthly';

            if ($companyId) {
                $company = Company::find($companyId);
                if ($company) {
                    $company->update([
                        'subscription_status' => 'active',
                        'plan_id' => $planId,
                        'subscription_ends_at' => $billing === 'yearly' ? now()->addYear() : now()->addMonth(),
                        'trial_ends_at' => null, // Remove trial upon payment
                    ]);
                }
            }
        }

        return response()->json(['success' => true]);
    }

    /**
     * Successful payment (Return URL)
     */
    public function success(Request $request)
    {
        return view('subscription.success');
    }

    /**
     * Cancelled payment (Return URL)
     */
    public function cancel(Request $request)
    {
        return redirect()->route('pricing')->with('error', 'Payment was cancelled or failed.');
    }
}
